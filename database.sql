-- Database Schema untuk Sistem Layanan RT
-- database.sql

CREATE DATABASE IF NOT EXISTS sistem_rt;
USE sistem_rt;

-- Table users (3 roles: admin, sekretaris, warga)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'sekretaris', 'warga') NOT NULL,
    warga_id INT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_deleted (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table warga (Data warga)
CREATE TABLE warga (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tempat_lahir VARCHAR(100),
    tanggal_lahir DATE,
    alamat TEXT NOT NULL,
    rt VARCHAR(10),
    rw VARCHAR(10),
    no_telepon VARCHAR(20),
    pekerjaan VARCHAR(100),
    status_perkawinan VARCHAR(50),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_nik (nik),
    INDEX idx_nama (nama),
    INDEX idx_deleted (deleted_at),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table pengumuman
CREATE TABLE pengumuman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    kategori VARCHAR(50),
    tanggal_mulai DATE NULL,
    tanggal_selesai DATE NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_created_by (created_by),
    INDEX idx_deleted (deleted_at),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table surat (Layanan pembuatan surat)
CREATE TABLE surat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_surat VARCHAR(50) UNIQUE,
    jenis_surat VARCHAR(100) NOT NULL,
    warga_id INT NOT NULL,
    pemohon_id INT NOT NULL,
    keperluan TEXT NOT NULL,
    keterangan TEXT,
    status ENUM('pending', 'proses', 'selesai', 'ditolak') DEFAULT 'pending',
    diproses_oleh INT NULL,
    catatan TEXT,
    tanggal_selesai TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX idx_warga (warga_id),
    INDEX idx_pemohon (pemohon_id),
    INDEX idx_status (status),
    INDEX idx_deleted (deleted_at),
    FOREIGN KEY (warga_id) REFERENCES warga(id) ON DELETE CASCADE,
    FOREIGN KEY (pemohon_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (diproses_oleh) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default users
INSERT INTO users (username, password, nama, role, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator RT', 'admin', 'admin@rt001.com'),
('sekretaris', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sekretaris RT 001', 'sekretaris', 'sekretaris@rt001.com'),
('warga', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Budi Santoso', 'warga', 'budi@email.com');
-- Password untuk semua: password

-- Insert sample data warga
INSERT INTO warga (nik, nama, jenis_kelamin, tempat_lahir, tanggal_lahir, alamat, rt, rw, no_telepon, pekerjaan, status_perkawinan, created_by) VALUES
('3201010101850001', 'Budi Santoso', 'L', 'Jakarta', '1985-01-01', 'Jl. Merdeka No. 10', '001', '005', '081234567890', 'Wiraswasta', 'Kawin', 1),
('3201010202900001', 'Siti Aminah', 'P', 'Bandung', '1990-02-02', 'Jl. Merdeka No. 15', '001', '005', '081234567891', 'Ibu Rumah Tangga', 'Kawin', 1),
('3201010303950001', 'Ahmad Fauzi', 'L', 'Surabaya', '1995-03-03', 'Jl. Merdeka No. 20', '001', '005', '081234567892', 'Pegawai Swasta', 'Belum Kawin', 1),
('3201010404880001', 'Dewi Kartika', 'P', 'Yogyakarta', '1988-04-04', 'Jl. Merdeka No. 25', '001', '005', '081234567893', 'Guru', 'Kawin', 1),
('3201010505920001', 'Rudi Hermawan', 'L', 'Semarang', '1992-05-05', 'Jl. Merdeka No. 30', '001', '005', '081234567894', 'PNS', 'Kawin', 1);

-- Update user warga dengan warga_id
UPDATE users SET warga_id = 1 WHERE username = 'warga';

-- Insert sample pengumuman
INSERT INTO pengumuman (judul, isi, kategori, created_by) VALUES
('Jadwal Ronda Malam', 'Dihimbau kepada seluruh warga untuk mengikuti jadwal ronda malam sesuai dengan giliran masing-masing. Jadwal ronda dapat dilihat di pos ronda.', 'Keamanan', 1),
('Kerja Bakti', 'Akan diadakan kerja bakti bersama pada hari Minggu, 15 Desember 2024 pukul 07.00 WIB. Diharapkan semua warga dapat berpartisipasi.', 'Lingkungan', 2),
('Pembayaran Iuran RT', 'Batas waktu pembayaran iuran RT bulan Desember adalah tanggal 10 Desember 2024. Mohon kerjasamanya.', 'Keuangan', 1);

-- Insert sample surat
INSERT INTO surat (jenis_surat, warga_id, pemohon_id, keperluan, status, diproses_oleh) VALUES
('Surat Keterangan Domisili', 1, 3, 'Keperluan pembuatan KTP', 'selesai', 1),
('Surat Pengantar Nikah', 2, 3, 'Keperluan pendaftaran nikah', 'proses', 2),
('Surat Keterangan Usaha', 3, 3, 'Keperluan pengajuan kredit', 'pending', NULL);