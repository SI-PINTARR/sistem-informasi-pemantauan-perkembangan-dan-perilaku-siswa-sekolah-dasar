<?php
require 'koneksi.php';
wajib_login();
echo json_encode(['peran' => $_SESSION['peran'], 'nama' => $_SESSION['nama']]);
