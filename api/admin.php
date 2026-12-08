<?php
require 'koneksi.php';
wajib_login('Admin');
$a = $_GET['aksi'] ?? '';
$in = input();

function acak() { return substr(strtr(base64_encode(random_bytes(9)), '+/=', 'xyz'), 0, 8); }
function ada($db, $sql, $p) { $s = $db->prepare($sql); $s->execute($p); return (bool)$s->fetchColumn(); }
function hitung($db, $sql) { return (int)$db->query($sql)->fetchColumn(); }

try {
  switch ($a) {
    case 'ringkas':
      $akt = $db->query("(SELECT CONCAT('Akun ', LOWER(peran), ' dibuat untuk ', nama) AS teks, created_at AS waktu FROM pengguna)
        UNION ALL (SELECT CONCAT('Data siswa ', nama_siswa, ' diperbarui'), updated_at FROM siswa)
        UNION ALL (SELECT CONCAT('Kehadiran Kelas ', k.nama_kelas, ' dicatat'), MAX(h.created_at)
          FROM kehadiran h JOIN siswa s ON s.id_siswa = h.id_siswa JOIN kelas k ON k.id_kelas = s.id_kelas
          GROUP BY k.id_kelas, DATE(h.created_at))
        ORDER BY waktu DESC LIMIT 3")->fetchAll();
      echo json_encode([
        'nama' => $_SESSION['nama'],
        'siswa' => hitung($db, 'SELECT COUNT(*) FROM siswa'),
        'guru' => hitung($db, 'SELECT COUNT(*) FROM guru'),
        'akun_aktif' => hitung($db, 'SELECT COUNT(*) FROM pengguna WHERE status_akun = 1'),
        'aktivitas' => $akt
      ]);
      break;

    case 'kelas':
      echo json_encode(['kelas' => $db->query('SELECT k.id_kelas, k.nama_kelas, k.tingkat, k.tahun_ajaran, k.id_guru, p.nama AS wali
        FROM kelas k LEFT JOIN guru g ON g.id_guru = k.id_guru LEFT JOIN pengguna p ON p.id_pengguna = g.id_pengguna ORDER BY k.nama_kelas')->fetchAll()]);
      break;

    case 'siswa':
      echo json_encode(['siswa' => $db->query('SELECT s.id_siswa, s.nis, s.nama_siswa, s.jenis_kelamin, s.tanggal_lahir, s.alamat, s.id_kelas, k.nama_kelas
        FROM siswa s LEFT JOIN kelas k ON k.id_kelas = s.id_kelas ORDER BY s.nama_siswa')->fetchAll()]);
      break;

    case 'siswa_simpan':
      $id = (int)($in['id'] ?? 0);
      $n = trim($in['nama'] ?? ''); $jk = $in['jk'] ?? ''; $tl = $in['tgl'] ?? '';
      $al = trim($in['alamat'] ?? '') ?: null; $k = (int)($in['kelas'] ?? 0) ?: null;
      if ($n === '') keluar(422, 'Nama lengkap wajib diisi.');
      if (!in_array($jk, ['L', 'P'], true)) keluar(422, 'Jenis kelamin tidak valid.');
      if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tl)) keluar(422, 'Tanggal lahir wajib diisi.');
      if ($id) {
        $db->prepare('UPDATE siswa SET nama_siswa = ?, jenis_kelamin = ?, tanggal_lahir = ?, alamat = ?, id_kelas = ? WHERE id_siswa = ?')
           ->execute([$n, $jk, $tl, $al, $k, $id]);
      } else {
        $nis = 'S' . date('y') . str_pad((string)hitung($db, 'SELECT COALESCE(MAX(id_siswa), 0) + 1 FROM siswa'), 4, '0', STR_PAD_LEFT);
        $db->prepare('INSERT INTO siswa (nis, nama_siswa, jenis_kelamin, tanggal_lahir, alamat, id_kelas) VALUES (?, ?, ?, ?, ?, ?)')
           ->execute([$nis, $n, $jk, $tl, $al, $k]);
      }
      echo json_encode(['ok' => true]);
      break;

    case 'siswa_hapus':
      $db->prepare('DELETE FROM siswa WHERE id_siswa = ?')->execute([(int)($in['id'] ?? 0)]);
      echo json_encode(['ok' => true]);
      break;

    case 'guru':
      echo json_encode(['guru' => $db->query('SELECT g.id_guru, p.nama, g.nip, g.email,
        (SELECT k.id_kelas FROM kelas k WHERE k.id_guru = g.id_guru LIMIT 1) AS id_kelas,
        (SELECT k.nama_kelas FROM kelas k WHERE k.id_guru = g.id_guru LIMIT 1) AS nama_kelas
        FROM guru g JOIN pengguna p ON p.id_pengguna = g.id_pengguna ORDER BY p.nama')->fetchAll()]);
      break;

    case 'guru_simpan':
      $id = (int)($in['id'] ?? 0);
      $n = trim($in['nama'] ?? ''); $nip = trim($in['nip'] ?? '') ?: null;
      $em = trim($in['email'] ?? ''); $k = (int)($in['kelas'] ?? 0) ?: null;
      if ($n === '') keluar(422, 'Nama lengkap wajib diisi.');
      if (!filter_var($em, FILTER_VALIDATE_EMAIL)) keluar(422, 'Email tidak valid.');
      $db->beginTransaction();
      $out = ['ok' => true];
      if ($id) {
        $s = $db->prepare('SELECT id_pengguna FROM guru WHERE id_guru = ?'); $s->execute([$id]);
        $idp = $s->fetchColumn();
        if (!$idp) keluar(404, 'Guru tidak ditemukan.');
        $db->prepare('UPDATE pengguna SET nama = ? WHERE id_pengguna = ?')->execute([$n, $idp]);
        $db->prepare('UPDATE guru SET nip = ?, email = ? WHERE id_guru = ?')->execute([$nip, $em, $id]);
      } else {
        $dasar = trim(strtolower(preg_replace('/[^a-z0-9]+/i', '.', preg_replace('/,.*$/', '', $n))), '.') ?: 'guru';
        $u = $dasar; $i = 1;
        while (ada($db, 'SELECT 1 FROM pengguna WHERE username = ?', [$u])) $u = $dasar . (++$i);
        $sandi = acak();
        $db->prepare("INSERT INTO pengguna (nama, username, password, peran) VALUES (?, ?, ?, 'Guru')")
           ->execute([$n, $u, password_hash($sandi, PASSWORD_DEFAULT)]);
        $idp = $db->lastInsertId();
        $db->prepare('INSERT INTO guru (id_pengguna, nip, email) VALUES (?, ?, ?)')->execute([$idp, $nip, $em]);
        $id = (int)$db->lastInsertId();
        $out += ['username' => $u, 'sandi' => $sandi];
      }
      $db->prepare('UPDATE kelas SET id_guru = NULL WHERE id_guru = ?')->execute([$id]);
      if ($k) $db->prepare('UPDATE kelas SET id_guru = ? WHERE id_kelas = ?')->execute([$id, $k]);
      $db->commit();
      echo json_encode($out);
      break;

    case 'guru_hapus':
      $db->prepare('DELETE p FROM pengguna p JOIN guru g ON g.id_pengguna = p.id_pengguna WHERE g.id_guru = ?')->execute([(int)($in['id'] ?? 0)]);
      echo json_encode(['ok' => true]);
      break;

    case 'akun':
      echo json_encode(['akun' => $db->query('SELECT id_pengguna, nama, username, peran, status_akun FROM pengguna ORDER BY nama')->fetchAll()]);
      break;

    case 'akun_simpan':
      $n = trim($in['nama'] ?? ''); $u = trim($in['username'] ?? ''); $p = (string)($in['sandi'] ?? '');
      $r = $in['peran'] ?? ''; $on = empty($in['aktif']) ? 0 : 1;
      if ($n === '') keluar(422, 'Nama wajib diisi.');
      if (!preg_match('/^[a-z0-9._-]{3,50}$/i', $u)) keluar(422, 'Nama pengguna 3 sampai 50 karakter: huruf, angka, titik, strip.');
      if (ada($db, 'SELECT 1 FROM pengguna WHERE username = ?', [$u])) keluar(422, 'Nama pengguna sudah dipakai.');
      if (strlen($p) < 8) keluar(422, 'Kata sandi minimal 8 karakter.');
      if (!in_array($r, ['Guru', 'Admin'], true)) keluar(422, 'Peran tidak valid.');
      $db->beginTransaction();
      $db->prepare('INSERT INTO pengguna (nama, username, password, peran, status_akun) VALUES (?, ?, ?, ?, ?)')
         ->execute([$n, $u, password_hash($p, PASSWORD_DEFAULT), $r, $on]);
      $idp = $db->lastInsertId();
      if ($r === 'Guru') $db->prepare('INSERT INTO guru (id_pengguna, email) VALUES (?, ?)')->execute([$idp, strtolower($u) . '@sipintar.sch.id']);
      $db->commit();
      echo json_encode(['ok' => true]);
      break;

    case 'akun_reset':
      $sandi = acak();
      $s = $db->prepare('UPDATE pengguna SET password = ? WHERE id_pengguna = ?');
      $s->execute([password_hash($sandi, PASSWORD_DEFAULT), (int)($in['id'] ?? 0)]);
      echo json_encode(['sandi' => $sandi]);
      break;

    case 'akun_status':
      $id = (int)($in['id'] ?? 0);
      if ($id === (int)$_SESSION['id_pengguna']) keluar(422, 'Akun yang sedang dipakai tidak bisa dinonaktifkan.');
      $db->prepare('UPDATE pengguna SET status_akun = 1 - status_akun WHERE id_pengguna = ?')->execute([$id]);
      echo json_encode(['ok' => true]);
      break;

    case 'kelas_simpan':
      $id = (int)($in['id'] ?? 0); $n = trim($in['nama'] ?? ''); $t = (int)($in['tingkat'] ?? 0);
      $th = trim($in['tahun'] ?? ''); $g = (int)($in['guru'] ?? 0) ?: null;
      if ($n === '') keluar(422, 'Nama kelas wajib diisi.');
      if ($t < 1 || $t > 6) keluar(422, 'Tingkat harus 1 sampai 6.');
      if (!preg_match('/^\d{4}\/\d{4}$/', $th)) keluar(422, 'Tahun ajaran memakai format 2026/2027.');
      if ($id) $db->prepare('UPDATE kelas SET nama_kelas = ?, tingkat = ?, tahun_ajaran = ?, id_guru = ? WHERE id_kelas = ?')->execute([$n, $t, $th, $g, $id]);
      else $db->prepare('INSERT INTO kelas (nama_kelas, tingkat, tahun_ajaran, id_guru) VALUES (?, ?, ?, ?)')->execute([$n, $t, $th, $g]);
      echo json_encode(['ok' => true]);
      break;

    case 'kelas_hapus':
      $db->prepare('DELETE FROM kelas WHERE id_kelas = ?')->execute([(int)($in['id'] ?? 0)]);
      echo json_encode(['ok' => true]);
      break;

    case 'akun_ubah':
      $id = (int)($in['id'] ?? 0); $n = trim($in['nama'] ?? ''); $u = trim($in['username'] ?? '');
      if ($n === '') keluar(422, 'Nama wajib diisi.');
      if (!preg_match('/^[a-z0-9._-]{3,50}$/i', $u)) keluar(422, 'Nama pengguna 3 sampai 50 karakter: huruf, angka, titik, strip.');
      if (ada($db, 'SELECT 1 FROM pengguna WHERE username = ? AND id_pengguna <> ?', [$u, $id])) keluar(422, 'Nama pengguna sudah dipakai.');
      $db->prepare('UPDATE pengguna SET nama = ?, username = ? WHERE id_pengguna = ?')->execute([$n, $u, $id]);
      echo json_encode(['ok' => true]);
      break;

    case 'akun_hapus':
      $id = (int)($in['id'] ?? 0);
      if ($id === (int)$_SESSION['id_pengguna']) keluar(422, 'Akun yang sedang dipakai tidak bisa dihapus.');
      $db->prepare('DELETE FROM pengguna WHERE id_pengguna = ?')->execute([$id]);
      echo json_encode(['ok' => true]);
      break;

    default:
      keluar(400, 'Aksi tidak dikenal.');
  }
} catch (PDOException $e) {
  if ($db->inTransaction()) $db->rollBack();
  $dup = $e->getCode() === '23000';
  keluar($dup ? 422 : 500, $dup ? 'NIP, email, atau nama pengguna sudah dipakai.' : 'Terjadi kesalahan database.');
}
