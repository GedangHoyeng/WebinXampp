-- File: database.sql
-- Struktur database untuk website sekolah

-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS `sekolah_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sekolah_db`;

-- Tabel untuk berita/pengumuman
CREATE TABLE `news` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `content` text NOT NULL,
    `author` varchar(100) NOT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    `status` enum('draft','published') DEFAULT 'published',
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk guru
CREATE TABLE `teachers` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(100) NOT NULL,
    `subject` varchar(100) NOT NULL,
    `education` varchar(200) DEFAULT NULL,
    `photo` varchar(255) DEFAULT NULL,
    `bio` text DEFAULT NULL,
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk galeri
CREATE TABLE `gallery` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `description` text DEFAULT NULL,
    `image_path` varchar(255) NOT NULL,
    `category` enum('kegiatan','fasilitas','prestasi') DEFAULT 'kegiatan',
    `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk pengaturan website
CREATE TABLE `settings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `setting_key` varchar(100) NOT NULL,
    `setting_value` text NOT NULL,
    `description` varchar(255) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert data awal pengaturan
INSERT INTO `settings` (`setting_key`, `setting_value`, `description`) VALUES
('school_name', 'SMK Negeri 1 Coding', 'Nama sekolah'),
('school_address', 'Jl. Pendidikan No. 123, Jakarta', 'Alamat sekolah'),
('school_phone', '(021) 1234-5678', 'Nomor telepon'),
('school_email', 'info@smkn1coding.sch.id', 'Email sekolah'),
('established_year', '1985', 'Tahun berdiri');

-- Insert contoh data berita
INSERT INTO `news` (`title`, `content`, `author`) VALUES
('Penerimaan Siswa Baru 2024', 'Pendaftaran siswa baru untuk tahun ajaran 2024/2025 telah dibuka. Silakan kunjungi website resmi untuk informasi lebih lanjut.', 'Admin'),
('Prestasi Olimpiade Matematika', 'Siswa kami berhasil meraih juara 1 dalam Olimpiade Matematika tingkat provinsi. Selamat untuk tim yang telah berjuang keras.', 'Admin');

-- Insert contoh data guru
INSERT INTO `teachers` (`name`, `subject`, `education`, `bio`) VALUES
('Dr. Ahmad Wijaya, S.Pd', 'Matematika', 'S2 Pendidikan Matematika', 'Guru matematika berpengalaman 15 tahun'),
('Siti Nurhaliza, S.S', 'Bahasa Indonesia', 'S1 Sastra Indonesia', 'Guru bahasa Indonesia yang kreatif dan inovatif');
