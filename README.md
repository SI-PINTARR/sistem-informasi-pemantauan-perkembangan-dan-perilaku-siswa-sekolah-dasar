# SI-PINTAR — Sistem Informasi Pemantauan Perkembangan dan Perilaku Siswa SD

**SI-PINTAR** adalah sistem informasi berbasis web untuk mendukung administrasi sekolah dasar (UPT SDN 01 Negeri Mulyo) dalam memantau kehadiran, nilai akademik, tugas, serta catatan perilaku siswa secara terstruktur, sekaligus menyediakan laporan perkembangan siswa untuk orang tua.

Proyek ini dikembangkan untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah **Administrasi Digital** (lanjutan dari mata kuliah Analisis dan Desain Sistem Informasi), Program Studi S-1 Pendidikan Teknologi Informasi, Universitas Lampung.

---

## Tautan Live Demo

Aplikasi dapat diakses secara publik melalui:
**https://sipintar-unila.rf.gd**

### Akun Demo

| Peran | Nama Pengguna / NIP | Kata Sandi |
| :--- | :--- | :--- |
| **Guru (Wali Kelas 4A)** | `bu.sari` atau `198501012010` | `guru123` |
| **Admin Sekolah** | `pak.rudi` | `adminsdn01` |

---

## Fitur Utama

### 1. Autentikasi & Hak Akses
* Login terpisah berdasarkan peran (**Guru** menggunakan username/NIP dan **Admin**).
* Manajemen sesi pengguna (`session`) dan validasi hak akses di setiap endpoint API.

### 2. Fitur Guru (Wali Kelas)
* **Beranda (Dashboard):** Ringkasan persentase kehadiran harian, rata-rata nilai kelas, daftar siswa yang perlu perhatian khusus, aktivitas tugas mendatang, dan notifikasi peringatan.
* **Data Siswa:** Melihat daftar siswa di kelasnya beserta status perkembangan (nilai rata-rata dan jumlah alpa).
* **Catat Harian (CRUD):** Tambah, lihat, ubah, dan hapus data **Kehadiran**, **Nilai** (penghitungan otomatis hasil semester), **Tugas**, dan **Perilaku** siswa lengkap dengan validasi input.
* **Grafik Perkembangan:** Visualisasi rata-rata nilai kelas per mata pelajaran.
* **Cetak Laporan:** Ringkasan nilai, kehadiran, dan perilaku per siswa yang siap dicetak untuk orang tua.

### 3. Fitur Admin Sekolah
* **Dashboard Admin:** Statistik jumlah siswa, guru, akun aktif, serta log aktivitas terakhir.
* **Kelola Data Siswa (CRUD):** Tambah, ubah, hapus, pencarian nama, dan filter per kelas.
* **Kelola Kelas (CRUD):** Tambah, ubah, dan hapus kelas beserta penugasan wali kelas.
* **Kelola Data Guru (CRUD):** Tambah, ubah, dan hapus data guru sekaligus pembuatan akun login otomatis.
* **Kelola Akun Pengguna:** Tambah akun, ubah data, hapus akun, aktif/nonaktifkan status akun, dan reset kata sandi sementara.
* **Cetak Laporan:** Akses cetak laporan perkembangan untuk seluruh siswa.

---

## Teknologi yang Digunakan

* **Frontend:** HTML5, CSS3 (Desain Responsif & dukungan Mode Gelap), JavaScript (Vanilla JS)
* **Backend:** PHP (PDO)
* **Database:** MySQL / MariaDB
* **Hosting Live Demo:** InfinityFree

---

## Struktur Folder

```text
si-pintar/
├── api/
│   ├── admin.php        # Endpoint CRUD untuk Admin
│   ├── baca.php         # Menandai notifikasi sudah dibaca
│   ├── beranda.php      # Data ringkasan dashboard Guru
│   ├── catat.php        # Pencatatan cepat kehadiran & perilaku
│   ├── data.php         # Endpoint CRUD harian (kehadiran, nilai, tugas, perilaku)
│   ├── grafik.php       # Data grafik rata-rata nilai per mapel
│   ├── koneksi.php      # Koneksi PDO MySQL & helper sesi
│   ├── laporan.php      # Generator data & log cetak laporan siswa
│   ├── login.php        # Autentikasi pengguna
│   ├── logout.php       # Keluar dari sesi
│   ├── sesi.php         # Cek sesi aktif
│   └── siswa.php        # Daftar siswa & penanda perlu perhatian
├── database/
│   ├── schema.sql       # Struktur 10 tabel database
│   └── data_contoh.sql  # Data contoh awal & akun demo
├── screenshots/         # Tangkapan layar tampilan aplikasi
├── admin.js             # Antarmuka & logika panel Admin
├── crud.js              # Antarmuka & logika CRUD harian & kelas
├── index.html           # Halaman utama aplikasi (SPA)
├── pasang.php           # Alat bantu reset akun khusus localhost
└── README.md
```

---

## Petunjuk Instalasi Lokal (XAMPP)

1. Unduh atau clone repositori ini ke dalam folder `htdocs` XAMPP (misalnya `C:\xampp\htdocs\si-pintar`).
2. Jalankan layanan **Apache** dan **MySQL** melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, lalu buat database baru bernama **`db_pemantauan_siswa`**.
4. Pilih database `db_pemantauan_siswa`, buka tab **Import**, lalu impor file berikut secara berurutan:
   * Pertama: `database/schema.sql`
   * Kedua: `database/data_contoh.sql`
5. Pastikan konfigurasi di `api/koneksi.php` sudah sesuai dengan MySQL lokal kamu (default: host `localhost`, user `root`, password kosong, database `db_pemantauan_siswa`).
6. Buka browser dan akses `http://localhost/si-pintar/`.

---

## Dokumentasi Tampilan Aplikasi

| Halaman Login | Beranda Guru |
| :---: | :---: |
|<img width="714" height="772" alt="image" src="https://github.com/user-attachments/assets/99a772d6-cfff-41f5-8bfc-09ff9d5e90de" />|<img width="1920" height="895" alt="image" src="https://github.com/user-attachments/assets/945fc0ce-d1e2-40ad-97a4-fe3ccf68bf81" />|

| Catat Harian (CRUD) | Beranda Admin |
| :---: | :---: |
|<img width="1879" height="919" alt="image" src="https://github.com/user-attachments/assets/901374e1-98c3-4a68-9973-d8ab2e908655" />|<img width="1920" height="893" alt="image" src="https://github.com/user-attachments/assets/73a43c84-3e3f-444a-88d5-df6120d096d4" />
|

| Cetak Laporan |
| :---: |
|<img width="1920" height="906" alt="image" src="https://github.com/user-attachments/assets/291f34ac-055a-4af5-943d-e68aaed24f3f" />|

---

## Tim Pengembang

Disusun Oleh : Kelompok 4 Administrasi DIgital 
1.	Rifky Ananda          2513025003
2.	Rasya Pratama         2513025031
3.	Wulan Sari            2513025033
4.	Debora Dapmy Noventri 2513025053

*Program Studi S-1 Pendidikan Teknologi Informasi — Fakultas Keguruan dan Ilmu Pendidikan, Universitas Lampung.*
