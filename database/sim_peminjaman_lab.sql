-- ============================================================================
-- Database MySQL: sim_peminjaman_lab
-- Sistem Informasi Peminjaman Ruang Lab & Ruang Kelas Terintegrasi
-- Kompatibel dengan MySQL 8.x / MariaDB 10.4+ (XAMPP Port 3307 / 3306)
-- ============================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+07:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `sim_peminjaman_lab`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `sim_peminjaman_lab`;

-- ----------------------------------------------------------------------------
-- 1. Tabel `migrations`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_22_000001_create_rooms_table', 1),
(5, '2026_12_22_000002_create_course_schedules_table', 1),
(6, '2026_12_22_000003_create_bookings_table', 1),
(7, '2026_12_22_000004_create_user_notifications_table', 1),
(8, '2026_12_22_000005_create_activity_logs_table', 1);

-- ----------------------------------------------------------------------------
-- 2. Tabel `users`, `password_reset_tokens`, dan `sessions`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nim` varchar(255) DEFAULT NULL,
  `nidn_nip` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL,
  `department` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nim_unique` (`nim`),
  UNIQUE KEY `users_nidn_nip_unique` (`nidn_nip`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `username`, `email`, `nim`, `nidn_nip`, `role`, `department`, `phone`, `is_active`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'BAAIK (Bagian Akademik)', 'akademik', 'baaik@amikomsolo.ac.id', NULL, '198801102015041001', 'akademik', 'BAAIK STMIK AMIKOM Surakarta', '081234567801', 1, NULL, '$2y$12$o43sSPnRShtOCDuyqzTFmuIsj0aedL2sHCpRfwl8ep0TIxNYADvhu', NULL, '2026-12-24 09:05:15', '2026-12-24 09:05:15'),
(2, 'Admin Sarana & Prasarana', 'sarpras', 'sarpras@amikomsolo.ac.id', NULL, '198605152014031002', 'sarpras', 'Unit Sarpras STMIK AMIKOM Surakarta', '081234567802', 1, NULL, '$2y$12$ixiK1oD0KbfU5riJ4rrWo.Ami1NAcEyC4rYFQtFgVMjK9DTbuJUsO', NULL, '2026-12-24 09:05:16', '2026-12-24 09:05:16'),
(3, 'Rizky Pratama', '230101001', 'rizky.pratama@mhs.amikomsolo.ac.id', '230101001', NULL, 'mahasiswa', 'Informatika', '081311223344', 1, NULL, '$2y$12$u.U5Jl1ibLFc4wXO/ebhi.yvSYMyv.R18j.4nz4UN7nr8HmzsXbzC', NULL, '2026-12-24 09:05:17', '2026-12-24 09:05:17'),
(4, 'Aulia Rahmawati', '230101002', 'aulia.rahma@mhs.amikomsolo.ac.id', '230101002', NULL, 'mahasiswa', 'Informatika', '081355667788', 1, NULL, '$2y$12$feNxJxuvJpCC57MtVCM5N.X9HAvsGVRm.dLhXn19iltJJdIGnBtPu', NULL, '2026-12-24 09:05:18', '2026-12-24 09:05:18'),
(5, 'FAJAR BUDI HARTONO, M.KOM.', '0412088901', 'fajar.budi@amikomsolo.ac.id', NULL, '0412088901', 'dosen', 'STMIK AMIKOM Surakarta', '081299887766', 1, NULL, '$2y$12$3d5PbxiQj0.pRQeJWgSrTOEHqFa2gZ6sR5gbHGSNITEW7GD9KQC5C', NULL, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(6, 'ROBI WARIYANTO ABDULLAH, M.KOM.', '0615048802', 'robi.wariyanto@amikomsolo.ac.id', NULL, '0615048802', 'dosen', 'STMIK AMIKOM Surakarta', '081299887755', 1, NULL, '$2y$12$1Qu7dGzjG0ODwYAYYwFqDObiZx/Ki0jGmIFnZDo9RYRZ4JRq9QAzC', NULL, '2026-12-24 09:05:19', '2026-12-24 09:05:19');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. Tabel `cache` dan `cache_locks`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. Tabel `jobs`, `job_batches`, dan `failed_jobs`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. Tabel `rooms` (Master 12 Ruang Kelas & Ruang Lab)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `rooms`;
CREATE TABLE `rooms` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `building` varchar(255) DEFAULT NULL,
  `capacity` int(10) unsigned NOT NULL DEFAULT 30,
  `facilities` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_code_unique` (`code`),
  KEY `rooms_type_index` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rooms` (`id`, `code`, `name`, `type`, `building`, `capacity`, `facilities`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'R.1.2.1', 'Ruang Kelas R.1.2.1', 'kelas', 'Gedung 1 Lantai 2', 45, 'LCD Proyektor, Whiteboard, Sound System, AC', 'Ruang perkuliahan teori lantai 2.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(2, 'R.1.2.2', 'Ruang Kelas R.1.2.2', 'kelas', 'Gedung 1 Lantai 2', 45, 'LCD Proyektor, Whiteboard, Sound System, AC', 'Ruang perkuliahan teori lantai 2.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(3, 'R.1.4.3', 'Ruang Kelas R.1.4.3', 'kelas', 'Gedung 1 Lantai 4', 45, 'LCD Proyektor, Whiteboard, AC', 'Ruang perkuliahan teori lantai 4.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(4, 'R.1.4.4', 'Ruang Kelas R.1.4.4', 'kelas', 'Gedung 1 Lantai 4', 45, 'LCD Proyektor, Whiteboard, AC', 'Ruang perkuliahan teori lantai 4.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(5, 'R.1.4.5', 'Ruang Kelas R.1.4.5', 'kelas', 'Gedung 1 Lantai 4', 45, 'LCD Proyektor, Whiteboard, AC', 'Ruang perkuliahan teori lantai 4.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(6, 'R.1.4.6', 'Ruang Kelas R.1.4.6', 'kelas', 'Gedung 1 Lantai 4', 45, 'LCD Proyektor, Whiteboard, AC', 'Ruang perkuliahan teori lantai 4.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(7, 'R.S.C', 'Ruang SmartClass (R.S.C)', 'kelas', 'Gedung Utama', 50, 'Interactive SmartBoard, Proyektor HD, Audio Conference, AC', 'Ruang SmartClass STMIK AMIKOM Surakarta untuk perkuliahan interaktif.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(8, 'L.1.3.1', 'Laboratorium Komputer L.1.3.1', 'lab', 'Gedung 1 Lantai 3', 36, 'PC Praktikum Pemrograman, Proyektor, LAN, AC', 'Laboratorium praktikum pemrograman web, Java, dan basis data.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(9, 'L.1.3.2-1', 'Laboratorium Komputer L.1.3.2-1', 'lab', 'Gedung 1 Lantai 3', 32, 'PC Praktikum, Proyektor, LAN, AC', 'Laboratorium komputer praktikum mandiri dan perkuliahan.', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(10, 'L.1.3.2.2', 'Laboratorium Jaringan (L.1.3.2.2)', 'lab', 'Gedung 1 Lantai 3', 28, 'PC Praktikum Jaringan, Perangkat Jaringan & Forensik, Proyektor, AC', 'Lab Jaringan & Digital Forensics (kapasitas komputer terbatas sesuai catatan akademik).', 1, '2026-12-24 09:05:19', '2026-12-24 09:05:19'),
(11, 'L.1.3.3', 'Laboratorium Komputer L.1.3.3', 'lab', 'Gedung 1 Lantai 3', 36, 'PC Praktikum, Proyektor, LAN, AC', 'Laboratorium praktikum sistem operasi, cloud computing, dan mobile.', 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(12, 'L.1.3.4', 'Laboratorium Multimedia (L.1.3.4)', 'lab', 'Gedung 1 Lantai 3', 28, 'PC Grafis & Animasi 3D, Proyektor, AC', 'Lab Multimedia, Visualisasi 3D, & Animasi (kapasitas komputer terbatas sesuai catatan akademik).', 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20');

-- ----------------------------------------------------------------------------
-- 6. Tabel `course_schedules` (206 Jadwal Perkuliahan Utama)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `course_schedules`;
CREATE TABLE `course_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `room_id` bigint(20) unsigned NOT NULL,
  `course_code` varchar(255) DEFAULT NULL,
  `course_name` varchar(255) NOT NULL,
  `lecturer_name` varchar(255) NOT NULL,
  `class_group` varchar(255) NOT NULL,
  `day_of_week` tinyint(3) unsigned NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `semester_label` varchar(255) DEFAULT 'Ganjil 2026/2027',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `course_schedules_room_id_foreign` (`room_id`),
  KEY `course_schedules_day_of_week_index` (`day_of_week`),
  KEY `course_schedules_created_by_foreign` (`created_by`),
  CONSTRAINT `course_schedules_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_schedules_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `course_schedules` (`id`, `room_id`, `course_code`, `course_name`, `lecturer_name`, `class_group`, `day_of_week`, `start_time`, `end_time`, `semester_label`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.I', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(2, 2, NULL, 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.', 'VII.H', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(3, 3, NULL, 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.', 'III.H', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(4, 4, NULL, 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.', 'DD1 (VFG)', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(5, 7, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.G', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(6, 8, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.F', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(7, 10, NULL, 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.', 'I.F', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(8, 12, NULL, 'Visualisasi 3D Interaktif', 'TOMMY DWI PUTRA, M.KOM.', '3D', 1, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(9, 1, NULL, 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.H', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(10, 2, NULL, 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.', 'VII.G', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(11, 3, NULL, 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.', 'III.F', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(12, 4, NULL, 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'VII.I', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(13, 6, NULL, 'Pengembangan Berbasis Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'PBW', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(14, 7, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.H', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(15, 8, NULL, 'Pemrograman Client Server', 'SITI RIHASTUTI, M.KOM.', 'V.B', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(16, 10, NULL, 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.', 'I.F', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(17, 11, NULL, 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.', 'DD1 (VFG)', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(18, 12, NULL, 'Visualisasi 3D Interaktif', 'TOMMY DWI PUTRA, M.KOM.', '3D', 1, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(19, 1, NULL, 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.G', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(20, 2, NULL, 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.', 'VII.F', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(21, 3, NULL, 'Kewirausahaan', 'EKO HARIADI, M.KOM.', 'V.B', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(22, 4, NULL, 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'VII.G', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(23, 5, NULL, 'Perancangan Basis Data', 'SITI RIHASTUTI, M.KOM.', 'III.B', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(24, 6, NULL, 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.', 'DD2 (VH)', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(25, 7, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.I', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(26, 8, NULL, 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.', 'III.F', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(27, 10, NULL, 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.F', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(28, 11, NULL, 'Pengembangan Berbasis Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'PBW', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(29, 12, NULL, 'Teknologi Visualisasi Lanjut', 'TOMMY DWI PUTRA, M.KOM.', 'III.J', 1, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(30, 1, NULL, 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.F', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(31, 2, NULL, 'Metodologi Penelitian Bidang IT', 'INA SHOLIHAH WIDIATI, M.KOM.', 'VII.I', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(32, 3, NULL, 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.', 'III.G', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(33, 4, NULL, 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'VII.H', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(34, 5, NULL, 'Proyek E_Commerce', 'EKO HARIADI, M.KOM.', 'EC', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(35, 6, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.G', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(36, 7, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.F', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(37, 8, NULL, 'Perancangan Basis Data', 'SITI RIHASTUTI, M.KOM.', 'III.B', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(38, 10, NULL, 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.G', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(39, 11, NULL, 'Distributed Databases', 'MIFTAHURROHMAT, M.KOM.', 'DD2 (VH)', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(40, 12, NULL, 'Teknologi Visualisasi Lanjut', 'TOMMY DWI PUTRA, M.KOM.', 'III.J', 1, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(41, 1, NULL, 'Pengembangan Aplikasi Mobile', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'PAB', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(42, 2, NULL, 'Dasar-Dasar Integrasi Sistem', 'MIFTAHURROHMAT, M.KOM.', 'III.J', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(43, 3, NULL, 'Rekayasa Perangkat Lunak', 'LILIK SUGIARTO, M.KOM.', 'V.F', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(44, 4, NULL, 'Interaksi Manusia dan Komputer', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'VII.F', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(45, 5, NULL, 'Sistem Informasi Manajemen', 'SITI RIHASTUTI, M.KOM.', 'III.B', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(46, 6, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.H', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(47, 8, NULL, 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.', 'III.G', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(48, 10, NULL, 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.H', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(49, 11, NULL, 'Proyek E_Commerce', 'EKO HARIADI, M.KOM.', 'EC', 1, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(50, 1, NULL, 'UX Design', 'INA SHOLIHAH WIDIATI, M.KOM.', 'III.F', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(51, 2, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.F', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(52, 3, NULL, 'Paket Program Niaga', 'AFNAN ROSYIDI, ST, M.KOM.', 'I.B', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(53, 4, NULL, 'Rekayasa Perangkat Lunak', 'LILIK SUGIARTO, M.KOM.', 'V.H', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(54, 8, NULL, 'Pemrograman Java', 'FAJAR BUDI HARTONO, M.KOM.', 'III.H', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(55, 11, NULL, 'Pengembangan Aplikasi Mobile', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'PAB', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(56, 12, NULL, 'Pemodelan Visual Lanjut', 'TOMMY DWI PUTRA, M.KOM.', 'PVL', 2, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(57, 1, NULL, 'Kepemimpinan dan Etika Profesi', 'WIDIYANTO HADI, M.KOM.', 'III.G', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(58, 2, NULL, 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.', 'I.F', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(59, 3, NULL, 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.', 'V.G', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(60, 4, NULL, 'Statistik', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.', 'III.B', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(61, 5, NULL, 'Pendidikan Bahasa Indonesia', 'MUSTAFIAH NUR PRATIWI, M.PD.', 'VII.H', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(62, 6, NULL, 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.', 'III.H', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(63, 7, NULL, 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.', 'I.G', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(64, 8, NULL, 'UX Design', 'INA SHOLIHAH WIDIATI, M.KOM.', 'III.F', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(65, 11, NULL, 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.F', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(66, 12, NULL, 'Pemodelan Visual Lanjut', 'TOMMY DWI PUTRA, M.KOM.', 'PVL', 2, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(67, 1, NULL, 'Kepemimpinan dan Etika Profesi', 'WIDIYANTO HADI, M.KOM.', 'III.F', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(68, 2, NULL, 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.', 'I.G', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(69, 3, NULL, 'E-commerce', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.J', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(70, 4, NULL, 'Pengantar Ekonomi', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.', 'I.B', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(71, 5, NULL, 'Pendidikan Bahasa Indonesia', 'MUSTAFIAH NUR PRATIWI, M.PD.', 'VII.I', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(72, 6, NULL, 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.', 'III.G', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(73, 7, NULL, 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.', 'I.F', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(74, 8, NULL, 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.', 'V.G', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(75, 11, NULL, 'Pemrograman Berorientasi Objek', 'DEWI OKTAFIANI, M.KOM.', 'III.J', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(76, 12, NULL, 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'III.H', 2, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(77, 1, NULL, 'E-commerce', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.K', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(78, 2, NULL, 'Logika Algoritma', 'SITI RIHASTUTI, M.KOM.', 'I.B', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(79, 3, NULL, 'Pemrograman Berorientasi Objek', 'DEWI OKTAFIANI, M.KOM.', 'III.J', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(80, 4, NULL, 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'VII.H', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(81, 5, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.I', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(82, 7, NULL, 'UX Design', 'SRI WIDIYANTI, M.KOM.', 'III.H', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(83, 6, NULL, 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.', 'III.F', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(84, 8, NULL, 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.', 'V.H', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(85, 10, NULL, 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.', 'I.G', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(86, 11, NULL, 'Pemrograman Web Lanjut', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.B', 2, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(87, 1, NULL, 'UX Design', 'SRI WIDIYANTI, M.KOM.', 'III.G', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(88, 2, NULL, 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.', 'V.H', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(89, 4, NULL, 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'VII.I', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(90, 5, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.H', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(91, 8, NULL, 'Logika Algoritma', 'SITI RIHASTUTI, M.KOM.', 'I.B', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(92, 10, NULL, 'Dasar Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.', 'I.G', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(93, 12, NULL, 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'III.F', 2, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(94, 1, NULL, 'Pendidikan Bahasa Indonesia', 'NURHIDAYANTO, M.PD.', 'VII.G', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(95, 2, NULL, 'Pengenalan Teknologi Informasi', 'AFNAN ROSYIDI, ST, M.KOM.', 'I.B', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(96, 3, NULL, 'Matematika Diskrit', 'MIFTAHURROHMAT, M.KOM.', 'I.J', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(97, 4, NULL, 'Rekayasa Perangkat Lunak', 'LILIK SUGIARTO, M.KOM.', 'V.G', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(98, 5, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.F', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(99, 8, NULL, 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.', 'V.F', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(100, 11, NULL, 'Praktikum Sistem Operasi', 'TOMMY DWI PUTRA, M.KOM.', 'I.F', 3, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(101, 1, NULL, 'Kepemimpinan dan Etika Profesi', 'WIDIYANTO HADI, M.KOM.', 'III.H', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(102, 2, NULL, 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.', 'I.F', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(103, 3, NULL, 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.', 'V.J', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(104, 4, NULL, 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.', 'VII.F', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(105, 5, NULL, 'Pengembangan Aplikasi Berbasis Web', 'FAJAR BUDI HARTONO, M.KOM.', 'V.F', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(106, 6, NULL, 'Dasar Akuntansi', 'NINA DEWI LASHWATY, SE, M.SI.', 'I.B', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(107, 8, NULL, 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.', 'I.G', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(108, 10, NULL, 'Cyber Security', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.K', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(109, 11, NULL, 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.G', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(110, 12, NULL, 'Proyek Multimedia', 'ANIP MONIVA, M.KOM.', 'PM', 3, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(111, 1, NULL, 'Sistem Informasi Manajemen', 'WIDIYANTO HADI, M.KOM.', 'III.F', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(112, 2, NULL, 'Rangkaian Elektronika', 'MOCH. HARI PURWIDIANTORO, ST, MM, M.KOM.', 'I.G', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(113, 3, NULL, 'Interaksi Manusia dan Komputer', 'DEWI OKTAFIANI, M.KOM.', 'I.J', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(114, 4, NULL, 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.', 'VII.G', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(115, 5, NULL, 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'V.F', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(116, 6, NULL, 'Dasar Akuntansi', 'NINA DEWI LASHWATY, SE, M.SI.', 'I.B', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(117, 7, NULL, 'Manajemen Proyek TI', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.K', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(118, 8, NULL, 'Struktur Data', 'SITI RIHASTUTI, M.KOM.', 'III.B', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(119, 11, NULL, 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.', 'V.J', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(120, 12, NULL, 'Proyek Multimedia', 'ANIP MONIVA, M.KOM.', 'PM', 3, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(121, 1, NULL, 'Manajemen Umum', 'M. NUR JUNIADI, MM.', 'I.B', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(122, 2, NULL, 'Manajemen Pemasaran', 'NINA DEWI LASHWATY, SE, M.SI.', 'V.B', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(123, 3, NULL, 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'VII.F', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(124, 4, NULL, 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.', 'V.K', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(125, 5, NULL, 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'V.G', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(126, 6, NULL, 'Struktur Data', 'SITI RIHASTUTI, M.KOM.', 'III.B', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(127, 7, NULL, 'Manajemen Proyek TI', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.J', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(128, 8, NULL, 'Algoritma Pemrograman', 'SRI WIDIYANTI, M.KOM.', 'I.F', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(129, 11, NULL, 'Komputer Grafis', 'TOMMY DWI PUTRA, M.KOM.', 'III.J', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(130, 12, NULL, 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'III.G', 3, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(131, 1, NULL, 'Manajemen Umum', 'M. NUR JUNIADI, MM.', 'V.G', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(132, 2, NULL, 'Bahasa Inggris I', 'NURHIDAYANTO, M.PD.', 'I.J', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(133, 3, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.G', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(134, 4, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.F', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(135, 5, NULL, 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'V.H', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(136, 6, NULL, 'Metodologi Penelitian', 'SITI RIHASTUTI, M.KOM.', 'V.B', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(137, 8, NULL, 'UX Design', 'SRI WIDIYANTI, M.KOM.', 'III.G', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(138, 10, NULL, 'Cyber Security', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.J', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(139, 11, NULL, 'Cloud Computing', 'MIFTAHURROHMAT, M.KOM.', 'V.K', 3, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(140, 1, NULL, 'Pendidikan Bahasa Indonesia', 'NURHIDAYANTO, M.PD.', 'VII.F', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(141, 2, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.G', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(142, 3, NULL, 'Teknik Pengujian Sistem Informasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'VII.H', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(143, 4, NULL, 'Keamanan dan Keselamatan Kerja (K3)', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'VII.G', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(144, 8, NULL, 'Paket Program Niaga', 'AFNAN ROSYIDI, ST, M.KOM.', 'I.B', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(145, 10, NULL, 'Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.', 'III.J', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(146, 11, NULL, 'Praktikum Sistem Operasi', 'TOMMY DWI PUTRA, M.KOM.', 'I.G', 4, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(147, 1, NULL, 'Sistem Informasi Manajemen', 'WIDIYANTO HADI, M.KOM.', 'III.G', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(148, 2, NULL, 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.', 'VII.H', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(149, 3, NULL, 'Teknologi Visualisasi', 'TOMMY DWI PUTRA, M.KOM.', 'I.J', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(150, 4, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.G', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(151, 5, NULL, 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.', 'III.H', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(152, 6, NULL, 'Fotografi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.', 'I.G', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(153, 7, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.F', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(154, 8, NULL, 'Office Application', 'SRI WIDIYANTI, M.KOM.', 'I.F', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(155, 10, NULL, 'Jaringan Komputer', 'LILIK SUGIARTO, M.KOM.', 'III.J', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(156, 11, NULL, 'Data Processing for IT', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'V.H', 4, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(157, 1, NULL, 'Sistem Informasi Manajemen', 'WIDIYANTO HADI, M.KOM.', 'III.H', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(158, 2, NULL, 'Kewirausahaan', 'DIYAH ROSNA YUSTANTI TOIN, SE, AKT, M.AK.', 'VII.I', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(159, 3, NULL, 'Pengantar Teknologi Informasi', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'I.J', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(160, 4, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.H', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(161, 5, NULL, 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.', 'III.F', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(162, 6, NULL, 'Fotografi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.', 'I.F', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(163, 7, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.J', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(164, 8, NULL, 'Office Application', 'SRI WIDIYANTI, M.KOM.', 'I.G', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(165, 10, NULL, 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.H', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(166, 11, NULL, 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'V.F', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(167, 12, NULL, 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'III.G', 4, '11:10:00', '12:50:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(168, 1, NULL, 'Manajemen Umum', 'M. NUR JUNIADI, MM.', 'V.F', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(169, 2, NULL, 'Probabilitas dan Statistik', 'NINA DEWI LASHWATY, SE, M.SI.', 'III.G', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(170, 3, NULL, 'Teknologi Platform', 'RAJNAPARAMITHA KUSUMASTUTI, M.KOM.', 'III.J', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(171, 4, NULL, 'Pemodelan dan Simulasi', 'DEWI OKTAFIANI, M.KOM.', 'VII.I', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(172, 5, NULL, 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.', 'I.B', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(173, 6, NULL, 'Bahasa Inggris III', 'NURHIDAYANTO, M.PD.', 'III.B', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(174, 7, NULL, 'Pemrograman Dasar', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'I.J', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(175, 8, NULL, 'UX Design', 'SRI WIDIYANTI, M.KOM.', 'III.H', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(176, 10, NULL, 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.G', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(177, 11, NULL, 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'V.H', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(178, 12, NULL, 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'III.F', 4, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(179, 1, NULL, 'Manajemen Umum', 'M. NUR JUNIADI, MM.', 'V.H', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(180, 2, NULL, 'Big Data', 'DEWI OKTAFIANI, M.KOM.', 'V.J', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(181, 5, NULL, 'Pendidikan Kewarganegaraan', 'DR. HADIS TURMUDI, MH.', 'III.B', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(182, 6, NULL, 'Bahasa Inggris I', 'NURHIDAYANTO, M.PD.', 'I.B', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(183, 8, NULL, 'Pemrograman Dasar', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'I.J', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(184, 10, NULL, 'Digital Forensics', 'INDRAWAN ADI SAPUTRO, M.KOM.', 'V.F', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(185, 11, NULL, 'Mobile Programming', 'SYAMS KURNIAWAN HIDAYAT, M.KOM.', 'V.G', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(186, 12, NULL, 'Pengantar Desain Animasi', 'RIYAN ABDUL AZIZ, M.KOM.', 'III.H', 4, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(187, 1, NULL, 'Pengantar Teknologi Informasi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.', 'I.F', 5, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(188, 2, NULL, 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.', 'I.G', 5, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(189, 3, NULL, 'Machine Learning', 'TOMMY DWI PUTRA, M.KOM.', 'ML', 5, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(190, 4, NULL, 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.', 'V.J', 5, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(191, 8, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.G', 5, '07:30:00', '09:10:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(192, 1, NULL, 'Pengantar Teknologi Informasi', 'JOZUNA AZIZ KUSUMA MUKTI, M.PD.', 'I.G', 5, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(193, 2, NULL, 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.', 'I.F', 5, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(194, 3, NULL, 'Big Data', 'DEWI OKTAFIANI, M.KOM.', 'V.K', 5, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(195, 8, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.H', 5, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(196, 10, NULL, 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.', 'V.J', 5, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(197, 11, NULL, 'Machine Learning', 'TOMMY DWI PUTRA, M.KOM.', 'ML', 5, '09:20:00', '11:00:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(198, 1, NULL, 'Pemrograman Berorientasi Objek I', 'DEWI OKTAFIANI, M.KOM.', 'III.B', 5, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(199, 2, NULL, 'Pendidikan Kewarganegaraan', 'DR. HADIS TURMUDI, MH.', 'III.J', 5, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(200, 4, NULL, 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.', 'V.K', 5, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(201, 11, NULL, 'Teknologi Visualisasi', 'TOMMY DWI PUTRA, M.KOM.', 'I.J', 5, '13:00:00', '14:40:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(202, 1, NULL, 'Bahasa Indonesia', 'JAMALLUDIN AHMAD, M.PD.', 'V.B', 5, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(203, 2, NULL, 'Pendidikan Pancasila', 'DR. HADIS TURMUDI, MH.', 'I.J', 5, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(204, 8, NULL, 'Desain Web', 'ROBI WARIYANTO ABDULLAH, M.KOM.', 'III.J', 5, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(205, 10, NULL, 'Internet Of Things (IoT)', 'LILIK SUGIARTO, M.KOM.', 'V.K', 5, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(206, 11, NULL, 'Pemrograman Berorientasi Objek I', 'DEWI OKTAFIANI, M.KOM.', 'III.B', 5, '14:50:00', '16:30:00', 'Ganjil TA. 2026/2027', NULL, 1, '2026-12-24 09:05:20', '2026-12-24 09:05:20');

-- ----------------------------------------------------------------------------
-- 7. Tabel `bookings` (Transaksi Peminjaman Ruang Lab & Kelas)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `room_id` bigint(20) unsigned NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `purpose` text NOT NULL,
  `participants_count` int(10) unsigned DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `status_note` text DEFAULT NULL,
  `next_course_warning` text DEFAULT NULL,
  `verified_by` bigint(20) unsigned DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_booking_code_unique` (`booking_code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_room_id_foreign` (`room_id`),
  KEY `bookings_booking_date_index` (`booking_date`),
  KEY `bookings_status_index` (`status`),
  KEY `bookings_verified_by_foreign` (`verified_by`),
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bookings_verified_by_foreign` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `room_id`, `booking_date`, `start_time`, `end_time`, `purpose`, `participants_count`, `status`, `status_note`, `next_course_warning`, `verified_by`, `verified_at`, `cancelled_at`, `created_at`, `updated_at`) VALUES
(1, 'PMJ-202612-0001', 3, 9, '2026-12-28', '09:20:00', '12:50:00', 'Praktikum Mandiri & Persiapan Proyek UAS Pemrograman Web', 18, 'approved', 'Disetujui Sarpras, harap menjaga kebersihan Lab L.1.3.2-1.', NULL, 2, '2026-12-24 09:05:20', NULL, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(2, 'PMJ-202612-0002', 5, 11, '2026-12-28', '07:30:00', '09:10:00', 'Kelas Pengganti Praktikum Pemrograman Java', 30, 'pending', NULL, 'Pemberitahuan: Setelah waktu peminjaman Anda selesai (09:10), ruangan ini memiliki jadwal perkuliahan "Distributed Databases" (Kelas DD1 (VFG) — MIFTAHURROHMAT, M.KOM.) pada pukul 09:20 - 11:00. Harap selesaikan kegiatan tepat waktu.', NULL, NULL, NULL, '2026-12-24 09:05:20', '2026-12-24 09:05:20');

-- ----------------------------------------------------------------------------
-- 8. Tabel `user_notifications` (Notifikasi Lonceng In-App)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `user_notifications`;
CREATE TABLE `user_notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'info',
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_notifications_user_id_foreign` (`user_id`),
  CONSTRAINT `user_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_notifications` (`id`, `user_id`, `title`, `message`, `type`, `link`, `is_read`, `created_at`, `updated_at`) VALUES
(1, 2, 'Pengajuan Peminjaman Baru (PMJ-202612-0002)', 'FAJAR BUDI HARTONO, M.KOM. mengajukan peminjaman Laboratorium Komputer L.1.3.3 untuk tanggal 28/12/2026 (07:30 - 09:10).', 'warning', '/admin/bookings?status=pending', 0, '2026-12-24 09:05:20', '2026-12-24 09:05:20'),
(2, 3, 'Peminjaman Disetujui (PMJ-202612-0001)', 'Pengajuan peminjaman Laboratorium Komputer L.1.3.2-1 telah disetujui oleh Sarpras. Anda sudah dapat mencetak bukti PDF.', 'success', '/peminjam/riwayat', 0, '2026-12-24 09:05:20', '2026-12-24 09:05:20');

-- ----------------------------------------------------------------------------
-- 9. Tabel `activity_logs` (Audit Log Aktivitas Pengelola)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `target_type` varchar(255) DEFAULT NULL,
  `target_id` bigint(20) unsigned DEFAULT NULL,
  `confirmation_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
