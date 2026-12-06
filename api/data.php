<?php
// CRUD generik untuk data harian: kehadiran, nilai, tugas, perilaku.
// Guru hanya boleh mengakses siswa di kelasnya. Admin boleh semua.
require 'koneksi.php';
wajib_login();
$adm = ($_SESSION['peran'] ?? '') === 'Admin';
$e = $_GET['e'] ?? '';
$aksi = $_GET['aksi'] ?? '';
$in = input();

$E = [
  'kehadiran' => ['pk' => 'id_kehadiran', 'urut' => 't.tanggal DESC',
    'kol' => ['id_siswa' => 'siswa', 'tanggal' => 'tgl', 'status_kehadiran' => ['Hadir', 'Izin', 'Sakit', 'Alpa'], 'keterangan' => 'teks?']],
  'nilai' => ['pk' => 'id_nilai', 'urut' => 't.created_at DESC',
    'kol' => ['id_siswa' => 'siswa', 'mata_pelajaran' => 'teks', 'semester' => ['Ganjil', 'Genap'], 'nilai_tugas' => 'angka', 'nilai_uts' => 'angka', 'nilai_uas' => 'angka']],
  'tugas' => ['pk' => 'id_tugas', 'urut' => 't.tanggal DESC',
    'kol' => ['id_siswa' => 'siswa', 'mata_pelajaran' => 'teks', 'judul_tugas' => 'teks', 'tanggal' => 'tgl', 'status_pengumpulan' => ['Sudah', 'Belum', 'Terlambat'], 'nilai' => 'angka?']],
  'perilaku' => ['pk' => 'id_perilaku', 'urut' => 't.tanggal DESC',
    'kol' => ['id_siswa' => 'siswa', 'tanggal' => 'tgl', 'jenis_perilaku' => ['Positif', 'Negatif', 'Catatan'], 'keterangan' => 'teks']],
];
if (!isset($E[$e])) keluar(400, 'Jenis data tidak dikenal.');
$pk = $E[$e]['pk'];
$kw = $adm ? '1 = 1' : 's.id_kelas = ?';
$kp = $adm ? [] : [$_SESSION['id_kelas']];

if ($aksi === 'list') {
  $s = $db->prepare("SELECT t.*, s.nama_siswa FROM $e t JOIN siswa s ON s.id_siswa = t.id_siswa WHERE $kw ORDER BY {$E[$e]['urut']}, t.$pk DESC LIMIT 200");
  $s->execute($kp);
  echo json_encode(['rows' => $s->fetchAll()]);
  exit;
}

if ($aksi === 'simpan') {
  $id = (int)($in['id'] ?? 0);
  $v = is_array($in['v'] ?? null) ? $in['v'] : [];
  $set = [];
  foreach ($E[$e]['kol'] as $k => $tp) {
    $opt = false;
    if (is_string($tp) && substr($tp, -1) === '?') { $opt = true; $tp = rtrim($tp, '?'); }
    $x = is_scalar($v[$k] ?? null) ? trim((string)$v[$k]) : '';
    if ($x === '') {
      if ($opt) { $set[$k] = null; continue; }
      keluar(422, 'Ada kolom wajib yang belum diisi.');
    }
    if ($tp === 'siswa') {
      $s = $db->prepare("SELECT 1 FROM siswa s WHERE s.id_siswa = ? AND $kw");
      $s->execute(array_merge([(int)$x], $kp));
      if (!$s->fetchColumn()) keluar(403, 'Siswa bukan di kelas Anda.');
      $x = (int)$x;
    } elseif ($tp === 'tgl') {
      if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $x)) keluar(422, 'Tanggal tidak valid.');
    } elseif ($tp === 'angka') {
      if (!is_numeric($x) || $x < 0 || $x > 100) keluar(422, 'Nilai harus 0 sampai 100.');
    } elseif (is_array($tp)) {
      if (!in_array($x, $tp, true)) keluar(422, 'Pilihan tidak valid.');
    } else {
      $x = mb_substr($x, 0, ['keterangan' => 500, 'judul_tugas' => 100][$k] ?? 50);
    }
    $set[$k] = $x;
  }
  try {
    if ($id) {
      unset($set['id_siswa']); // siswa tidak diganti saat ubah data
      $sq = implode(', ', array_map(fn($k) => "t.$k = ?", array_keys($set)));
      $st = $db->prepare("UPDATE $e t JOIN siswa s ON s.id_siswa = t.id_siswa SET $sq WHERE t.$pk = ? AND $kw");
      $st->execute(array_merge(array_values($set), [$id], $kp));
    } else {
      $cols = implode(', ', array_keys($set));
      $qs = implode(', ', array_fill(0, count($set), '?'));
      $db->prepare("INSERT INTO $e ($cols) VALUES ($qs)")->execute(array_values($set));
    }
  } catch (PDOException $ex) {
    keluar(422, $ex->getCode() === '23000' ? 'Data untuk siswa dan tanggal itu sudah ada.' : 'Gagal menyimpan data.');
  }
  echo json_encode(['ok' => true]);
  exit;
}

if ($aksi === 'hapus') {
  $st = $db->prepare("DELETE t FROM $e t JOIN siswa s ON s.id_siswa = t.id_siswa WHERE t.$pk = ? AND $kw");
  $st->execute(array_merge([(int)($in['id'] ?? 0)], $kp));
  echo json_encode(['ok' => true, 'dihapus' => $st->rowCount()]);
  exit;
}
keluar(400, 'Aksi tidak dikenal.');
