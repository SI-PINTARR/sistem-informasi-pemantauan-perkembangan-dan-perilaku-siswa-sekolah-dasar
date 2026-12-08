<?php
// Alat setup lokal untuk membuat atau mereset akun awal. HAPUS file ini setelah dipakai.
if (!in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) { http_response_code(403); exit('Hanya bisa dari localhost.'); }
header('Content-Type: text/html; charset=utf-8');
try {
  $db = new PDO('mysql:host=localhost;dbname=db_pemantauan_siswa;charset=utf8mb4', 'root', '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) { exit('Koneksi gagal: ' . htmlspecialchars($e->getMessage())); }

echo '<h2>Diagnosis akun (sebelum diperbaiki)</h2><table border="1" cellpadding="6" style="border-collapse:collapse"><tr><th>Username</th><th>Peran</th><th>Status</th><th>Ada data guru</th><th>Panjang hash</th><th>Cocok 12345678</th><th>Cocok guru123</th></tr>';
foreach ($db->query('SELECT p.username, p.peran, p.status_akun, p.password, (SELECT COUNT(*) FROM guru g WHERE g.id_pengguna = p.id_pengguna) AS g FROM pengguna p ORDER BY p.id_pengguna') as $r) {
  echo '<tr><td>' . htmlspecialchars($r['username']) . '</td><td>' . $r['peran'] . '</td><td>' . ($r['status_akun'] ? 'aktif' : 'NONAKTIF') . '</td><td>' . ($r['g'] ? 'ya' : 'tidak') . '</td><td>' . strlen($r['password']) . ' (benar: 60)</td><td>' . (password_verify('12345678', $r['password']) ? 'ya' : '-') . '</td><td>' . (password_verify('guru123', $r['password']) ? 'ya' : '-') . '</td></tr>';
}
echo '</table>';

$db->exec("UPDATE pengguna SET username = 'bu.sari' WHERE username = 'sari'");
$akun = [
  ['bu.sari',  'Bu Sari',  'guru123',    'Guru',  '198705122014032001', 'bu.sari@sdn01mulyo.sch.id'],
  ['pak.rudi', 'Pak Rudi', 'adminsdn01', 'Admin', null, null],
];
echo '<h2>Pemasangan akun Si Pintar</h2><ul>';
foreach ($akun as [$u, $n, $p, $r, $nip, $em]) {
  $h = password_hash($p, PASSWORD_DEFAULT);
  $s = $db->prepare('SELECT id_pengguna FROM pengguna WHERE username = ?'); $s->execute([$u]);
  $id = $s->fetchColumn();
  if ($id) {
    $db->prepare('UPDATE pengguna SET password = ?, peran = ?, status_akun = 1 WHERE id_pengguna = ?')->execute([$h, $r, $id]);
    $st = 'diperbarui';
  } else {
    $db->prepare('INSERT INTO pengguna (nama, username, password, peran) VALUES (?, ?, ?, ?)')->execute([$n, $u, $h, $r]);
    $id = $db->lastInsertId(); $st = 'dibuat';
  }
  if ($r === 'Guru') {
    $s = $db->prepare('SELECT 1 FROM guru WHERE id_pengguna = ?'); $s->execute([$id]);
    if (!$s->fetchColumn()) $db->prepare('INSERT INTO guru (id_pengguna, nip, email) VALUES (?, ?, ?)')->execute([$id, $nip, $em]);
  }
  $s = $db->prepare('SELECT password FROM pengguna WHERE id_pengguna = ?'); $s->execute([$id]);
  $ok = password_verify($p, $s->fetchColumn());
  echo '<li><b>' . $u . '</b> (' . $r . ') ' . $st . '. Uji sandi <b>' . $p . '</b>: ' . ($ok ? 'BERHASIL' : 'GAGAL') . '</li>';
}
echo '</ul><p>Selesai. <b>Hapus file pasang.php sekarang.</b></p>';
