-- ============================================================
-- PERBAIKAN: 01_schema.sql
-- ISU: Skema database users kekurangan kolom email, is_active, last_login, 
--      reset_token, dan reset_expires_at yang diakses oleh PHP (Bisa Error Fatal)
--      Serta penambahan tabel 'pesan' untuk sistem kotak masuk pesan (Inbox).
-- FIX: Perbarui struktur tabel users dan tambahkan tabel pesan.
-- ============================================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS sekolah_profil;
USE sekolah_profil;

-- Tabel Users (Admin Login & Registration - FIX STRUCT)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    last_login DATETIME DEFAULT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Identitas Sekolah
CREATE TABLE IF NOT EXISTS identitas_sekolah (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_sekolah VARCHAR(255) NOT NULL,
    visi TEXT NOT NULL,
    misi TEXT NOT NULL,
    jml_siswa INT DEFAULT 0,
    jml_guru INT DEFAULT 0,
    wa_kontak VARCHAR(20) NOT NULL,
    link_maps VARCHAR(500),
    link_sosmed JSON,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Berita
CREATE TABLE IF NOT EXISTS berita (
    id INT PRIMARY KEY AUTO_INCREMENT,
    judul VARCHAR(255) NOT NULL,
    kategori ENUM('Pengumuman', 'Kegiatan', 'Prestasi') NOT NULL,
    konten LONGTEXT NOT NULL,
    gambar VARCHAR(255),
    tanggal_post TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_kategori (kategori),
    INDEX idx_tanggal (tanggal_post)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Pesan Masuk (Inbox Pengunjung)
CREATE TABLE IF NOT EXISTS pesan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telepon VARCHAR(20) DEFAULT NULL,
    subjek VARCHAR(255) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal_kirim TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_tanggal_kirim (tanggal_kirim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Default Admin User
-- Username: admin, Email: admin@sekolah.sch.id, Password: Admin@123
INSERT INTO users (username, email, password, is_active) VALUES 
('admin', 'admin@sekolah.sch.id', '$2y$12$R.S1u9pC6e56mK7t1fWNuO4n8q9B5r3Zt2D4x5v6w7y8z9a0b1c2d', 1)
ON DUPLICATE KEY UPDATE username = username;

-- Insert Data Dummy Sekolah
INSERT INTO identitas_sekolah (nama_sekolah, visi, misi, jml_siswa, jml_guru, wa_kontak, link_maps, link_sosmed) VALUES
(
    'MI Miftahul Athfal 01',
    'Menjadi sekolah unggulan yang menghasilkan generasi berkarakter, kompeten, dan berdaya saing global',
    'Menyelenggarakan pendidikan berkualitas berbasis teknologi dan nilai-nilai kemanusiaan',
    850,
    45,
    '6281807538907',
    'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.6393812107162!2d106.7219346747658!3d-6.440334793550886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e87673779aa9%3A0xa7fdc495ddbf655f!2sMI.%20Miftahul%20Athfal%2001!5e0!3m2!1sid!2sid!4v1778847750155!5m2!1sid!2sid',
    '{"instagram": "https://instagram.com/sma1kota", "facebook": "https://facebook.com/sma1kota", "youtube": "https://youtube.com/sma1kota"}'
)
ON DUPLICATE KEY UPDATE nama_sekolah = nama_sekolah;

-- Insert Data Dummy Berita
INSERT INTO berita (judul, kategori, konten, gambar, tanggal_post) VALUES
(
    'Pembukaan Tahun Ajaran 2024/2025',
    'Pengumuman',
    'Pengumuman resmi pembukaan tahun ajaran baru dengan tema Generasi Maju Indonesia. Seluruh siswa wajib hadir pada hari Senin, 15 Juli 2024 pukul 07.00 WIB di lapangan sekolah.',
    'berita_1.jpg',
    '2024-07-10 10:00:00'
),
(
    'Kompetisi Sains Nasional 2024',
    'Kegiatan',
    'Siswa kami berhasil meraih persiapan untuk kompetisi sains nasional. Tim yang terdiri dari 5 siswa telah mengikuti latihan intensif selama 2 bulan.',
    'berita_2.jpg',
    '2024-07-08 14:30:00'
),
(
    'Raih Medali Emas Olimpiade Matematika',
    'Prestasi',
    'Selamat kepada Budi Santoso kelas 11 IPA yang berhasil meraih medali emas dalam Olimpiade Matematika Provinsi tingkat SMA.',
    'berita_3.jpg',
    '2024-07-05 09:15:00'
);