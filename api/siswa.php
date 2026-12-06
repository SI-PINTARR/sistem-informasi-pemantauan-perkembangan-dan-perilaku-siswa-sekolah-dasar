<?php
require 'koneksi.php';
wajib_login('Guru');
echo json_encode(['siswa' => $_SESSION['id_kelas'] ? daftar_siswa($db) : []]);
