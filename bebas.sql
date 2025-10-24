DROP DATABASE IF EXISTS absensi;
CREATE DATABASE absensi CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE absensi;

-- pastikan engine-nya InnoDB
SET default_storage_engine = INNODB;

-- 1️⃣ Buat tabel kelas dulu
CREATE TABLE kelas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(10) NOT NULL UNIQUE,
    wali_kelas_id INT UNSIGNED NULL,
    jumlah_siswa INT DEFAULT 0
) ENGINE=InnoDB;

-- 2️⃣ Buat tabel users
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    nis_nip VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('Siswa', 'Guru', 'Wali Kelas', 'Tata Usaha', 'Admin') NOT NULL,
    kelas_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3️⃣ Tabel mapel
CREATE TABLE mapel (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_mapel VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4️⃣ Tabel absensi
CREATE TABLE absensi (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT UNSIGNED NOT NULL,
    kelas_id INT UNSIGNED NOT NULL,
    mapel_id INT UNSIGNED NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('Hadir', 'Tidak Hadir', 'Izin', 'Terlambat') NOT NULL,
    waktu_absen TIME DEFAULT CURRENT_TIME,
    keterangan VARCHAR(255),
    guru_id INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (siswa_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE,
    FOREIGN KEY (mapel_id) REFERENCES mapel(id) ON DELETE CASCADE,
    FOREIGN KEY (guru_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5️⃣ Tabel siswa_detail
CREATE TABLE siswa_detail (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    tanggal_lahir DATE,
    no_telp VARCHAR(20),
    alamat TEXT,
    nama_ortu VARCHAR(100),
    telepon_ortu VARCHAR(20),
    status ENUM('aktif', 'tidak-aktif') DEFAULT 'aktif',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6️⃣ Tabel reset_password
CREATE TABLE reset_password (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token VARCHAR(255) NOT NULL,
    expired_at DATETIME NOT NULL,
    is_used BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
