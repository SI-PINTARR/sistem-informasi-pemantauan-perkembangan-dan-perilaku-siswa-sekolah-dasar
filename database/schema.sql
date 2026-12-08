CREATE TABLE IF NOT EXISTS pengguna (
  id_pengguna INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  peran ENUM('Guru', 'Admin') NOT NULL,
  status_akun TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS guru (
  id_guru INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL UNIQUE,
  nip VARCHAR(30) NULL UNIQUE,
  email VARCHAR(100) NULL UNIQUE,
  CONSTRAINT fk_guru_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kelas (
  id_kelas INT AUTO_INCREMENT PRIMARY KEY,
  nama_kelas VARCHAR(50) NOT NULL,
  tingkat TINYINT NOT NULL,
  tahun_ajaran VARCHAR(9) NOT NULL,
  id_guru INT NULL,
  CONSTRAINT fk_kelas_guru FOREIGN KEY (id_guru)
    REFERENCES guru(id_guru) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS siswa (
  id_siswa INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(20) NOT NULL UNIQUE,
  nama_siswa VARCHAR(100) NOT NULL,
  jenis_kelamin ENUM('L', 'P') NOT NULL,
  tanggal_lahir DATE NOT NULL,
  alamat TEXT NULL,
  id_kelas INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_siswa_kelas FOREIGN KEY (id_kelas)
    REFERENCES kelas(id_kelas) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS nilai (
  id_nilai INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  mata_pelajaran VARCHAR(50) NOT NULL,
  semester ENUM('Ganjil', 'Genap') NOT NULL,
  nilai_tugas DECIMAL(5,2) NOT NULL,
  nilai_uts DECIMAL(5,2) NOT NULL,
  nilai_uas DECIMAL(5,2) NOT NULL,
  hasil_semester DECIMAL(5,2) GENERATED ALWAYS AS (ROUND((nilai_tugas + nilai_uts + nilai_uas) / 3, 2)) STORED,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_nilai_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kehadiran (
  id_kehadiran INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  tanggal DATE NOT NULL,
  status_kehadiran ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') NOT NULL,
  keterangan VARCHAR(500) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_kehadiran_siswa_tgl (id_siswa, tanggal),
  CONSTRAINT fk_kehadiran_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tugas (
  id_tugas INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  mata_pelajaran VARCHAR(50) NOT NULL,
  judul_tugas VARCHAR(100) NOT NULL,
  tanggal DATE NOT NULL,
  status_pengumpulan ENUM('Sudah', 'Belum', 'Terlambat') NOT NULL DEFAULT 'Belum',
  nilai DECIMAL(5,2) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tugas_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS perilaku (
  id_perilaku INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  tanggal DATE NOT NULL,
  jenis_perilaku ENUM('Positif', 'Negatif', 'Catatan') NOT NULL,
  keterangan VARCHAR(500) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_perilaku_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS notifikasi (
  id_notifikasi INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  id_pengguna INT NOT NULL,
  jenis_peringatan VARCHAR(50) NOT NULL,
  pesan VARCHAR(255) NOT NULL,
  tanggal TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status_baca TINYINT(1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_notifikasi_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE CASCADE,
  CONSTRAINT fk_notifikasi_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS laporan (
  id_laporan INT AUTO_INCREMENT PRIMARY KEY,
  id_siswa INT NOT NULL,
  id_pengguna INT NOT NULL,
  periode VARCHAR(50) NOT NULL,
  ringkasan TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_laporan_siswa FOREIGN KEY (id_siswa)
    REFERENCES siswa(id_siswa) ON DELETE CASCADE,
  CONSTRAINT fk_laporan_pengguna FOREIGN KEY (id_pengguna)
    REFERENCES pengguna(id_pengguna) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
