-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 02:12 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galeris`
--

CREATE TABLE `galeris` (
  `id` bigint UNSIGNED NOT NULL,
  `judul_galeri` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `tanggal_kegiatan` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_04_182109_create_tbl_profil_table', 2),
(5, '2026_12_04_183933_create_tbl_program_kerja_table', 3),
(6, '2026_12_04_184552_create_tbl_berita_table', 4),
(7, '2026_12_05_133602_create_galeris_table', 5),
(8, '2026_12_05_143910_create_roles_table', 6),
(9, '2026_12_05_143950_create_permissions_table', 6),
(10, '2026_12_05_144021_create_role_permissions_table', 6),
(11, '2026_12_05_144057_add_role_id_to_users_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_permission` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_menu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `nama_permission`, `nama_menu`, `aksi`, `created_at`, `updated_at`) VALUES
(1, 'dashboard.view', 'Dashboard', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(2, 'dashboard.create', 'Dashboard', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(3, 'dashboard.edit', 'Dashboard', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(4, 'dashboard.delete', 'Dashboard', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(5, 'user.view', 'Manajemen User', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(6, 'user.create', 'Manajemen User', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(7, 'user.edit', 'Manajemen User', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(8, 'user.delete', 'Manajemen User', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(9, 'programstudi.view', 'Program Studi', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(10, 'programstudi.create', 'Program Studi', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(11, 'programstudi.edit', 'Program Studi', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(12, 'programstudi.delete', 'Program Studi', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(13, 'divisi.view', 'Divisi', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(14, 'divisi.create', 'Divisi', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(15, 'divisi.edit', 'Divisi', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(16, 'divisi.delete', 'Divisi', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(17, 'jabatan.view', 'Jabatan', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(18, 'jabatan.create', 'Jabatan', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(19, 'jabatan.edit', 'Jabatan', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(20, 'jabatan.delete', 'Jabatan', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(21, 'pengurus.view', 'Pengurus', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(22, 'pengurus.create', 'Pengurus', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(23, 'pengurus.edit', 'Pengurus', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(24, 'pengurus.delete', 'Pengurus', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(25, 'program-kerja.view', 'Program Kerja', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(26, 'program-kerja.create', 'Program Kerja', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(27, 'program-kerja.edit', 'Program Kerja', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(28, 'program-kerja.delete', 'Program Kerja', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(29, 'berita.view', 'Berita', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(30, 'berita.create', 'Berita', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(31, 'berita.edit', 'Berita', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(32, 'berita.delete', 'Berita', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(33, 'header.view', 'Header', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(34, 'header.create', 'Header', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(35, 'header.edit', 'Header', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(36, 'header.delete', 'Header', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(37, 'profil-organisasi.view', 'Profil Organisasi', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(38, 'profil-organisasi.create', 'Profil Organisasi', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(39, 'profil-organisasi.edit', 'Profil Organisasi', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(40, 'profil-organisasi.delete', 'Profil Organisasi', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(41, 'galeri.view', 'Galeri', 'view', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(42, 'galeri.create', 'Galeri', 'create', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(43, 'galeri.edit', 'Galeri', 'edit', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(44, 'galeri.delete', 'Galeri', 'delete', '2026-12-05 07:46:43', '2026-12-05 07:46:43'),
(45, 'dashboard', 'Dashboard', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(46, 'user', 'Data User', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(47, 'programstudi', 'Program Studi', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(48, 'divisi', 'Data Divisi', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(49, 'jabatan', 'Data Jabatan', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(50, 'pengurus', 'Data Pengurus', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(51, 'program-kerja', 'Program Kerja', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(52, 'header', 'Header', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(53, 'berita', 'Kategori Berita', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(54, 'profil-organisasi', 'Tentang Kami', 'view', '2026-12-05 09:38:18', '2026-12-09 01:30:41'),
(55, 'galeri', 'Galeri', 'view', '2026-12-05 09:38:18', '2026-12-05 09:38:18'),
(56, 'hak-akses', 'Hak Akses', 'view', '2026-12-05 10:15:45', '2026-12-05 10:15:45'),
(57, 'laporan', 'Laporan', 'view', '2026-12-06 07:38:42', '2026-12-06 07:38:42');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `nama_role`, `keterangan`, `created_at`, `updated_at`) VALUES
(6, 'super admin', 'mengeloal semua data', '2026-12-05 10:30:36', '2026-12-05 11:50:44'),
(7, 'Admin', 'admin', '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(8, 'bendahara', 'Mengelola Keuangan', '2026-12-05 13:54:43', '2026-12-05 13:58:25');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  `permission_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(34, 6, 45, '2026-12-05 10:30:36', '2026-12-05 10:30:36'),
(35, 6, 48, '2026-12-05 10:30:36', '2026-12-05 10:30:36'),
(38, 6, 46, '2026-12-05 10:30:36', '2026-12-05 10:30:36'),
(45, 6, 56, NULL, NULL),
(46, 6, 49, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(47, 6, 50, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(48, 6, 55, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(49, 6, 52, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(50, 6, 53, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(51, 6, 54, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(52, 6, 51, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(53, 6, 47, '2026-12-05 11:50:44', '2026-12-05 11:50:44'),
(54, 7, 45, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(55, 7, 48, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(56, 7, 49, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(57, 7, 50, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(58, 7, 52, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(59, 7, 53, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(60, 7, 54, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(61, 7, 51, '2026-12-05 13:12:33', '2026-12-05 13:12:33'),
(62, 7, 46, '2026-12-05 13:14:32', '2026-12-05 13:14:32'),
(63, 7, 55, '2026-12-05 13:14:32', '2026-12-05 13:14:32'),
(64, 7, 47, '2026-12-05 13:14:32', '2026-12-05 13:14:32'),
(65, 8, 45, '2026-12-05 13:54:43', '2026-12-05 13:54:43'),
(66, 8, 48, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(67, 8, 49, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(68, 8, 50, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(70, 8, 55, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(72, 8, 52, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(73, 8, 53, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(74, 8, 54, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(75, 8, 51, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(76, 8, 47, '2026-12-05 13:54:44', '2026-12-05 13:54:44'),
(77, 6, 57, '2026-12-06 07:38:49', '2026-12-06 07:38:49');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LX58ogoWGBzXkKrcj3MAWk3Ie37zqdlqxe8m2XYp', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOTdyTHZpU241eGlLV1hoQjJHR1NBSFdCZzBYNEdpbUhtMlkyeHdVTyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6IjY5ZWQ0MzBhYzlkOGQ3ZWVhNjMyZDA4NDFlOTk3NGY4ZWQ3ZDdlZGZkZWRhMDcxMDY1NzBiYzIzOWQ5MDliODIiO30=', 1796100028),
('rAOFnNQyKKVD59I4zbQLubjF3BeWBgza1pTCjUIf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic1R2bFVQT2dXSDh4WG1xVG5RWFNXdTNiQzR2RDJTRHFLWUJsVXVrNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796096639),
('w8gRunScrwS7nkseesAxbKX3oH4WzUTkuajsyXaG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiNTFnSXN5bDBkR3JPaks1Vm9oNUpXZEZwYWpZRkVIN2xSU3ltNU1scCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796100115);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_berita`
--

CREATE TABLE `tbl_berita` (
  `id` int UNSIGNED NOT NULL,
  `judul_berita` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `isi_berita` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_publikasi` date NOT NULL,
  `status` enum('Draft','Publikasi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_berita`
--

INSERT INTO `tbl_berita` (`id`, `judul_berita`, `gambar`, `isi_berita`, `penulis`, `tanggal_publikasi`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Pelantikan Pengurus', 'gambar_berita/X5qRFQaDiZuUyPSlthOfMANqvZnqKH0Wfdfxaxnq.jpg', 'impunan Mahasiswa Program Studi (HMP) D-III Komputerisasi Akuntansi Universitas Imelda Medan telah melaksanakan kegiatan pelantikan pengurus baru. Kegiatan ini menjadi awal kepengurusan dalam menjalankan program kerja organisasi serta meningkatkan kerja sama antaranggota', 'Ketua HMP', '2026-12-12', 'Publikasi', '2026-12-05 06:15:18', '2026-12-05 06:16:02');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_divisi`
--

CREATE TABLE `tbl_divisi` (
  `id` int NOT NULL,
  `nama_divisi` varchar(200) NOT NULL,
  `deskripsi` varchar(200) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_divisi`
--

INSERT INTO `tbl_divisi` (`id`, `nama_divisi`, `deskripsi`, `created_at`, `updated_at`) VALUES
(10, 'Divisi PSDM', 'Mengembangkan potensi, karakter, dan kualitas sumber daya mahasiswa', '2026-11-21 11:13:10', '2026-11-21 11:13:10'),
(11, 'Divisi Kewirausahaan', 'Mengembangkan kreativitas, keterampilan, dan jiwa kewirausahaan mahasiswa.', '2026-11-21 11:13:45', '2026-11-21 11:13:45'),
(12, 'Divisi Agama Kristen', 'Mengkoordinasikan kegiatan kerohanian Kristen serta meningkatkan nilai spiritual dan kebersamaan mahasiswa Kristen.', '2026-11-21 11:14:36', '2026-11-21 11:14:36'),
(13, 'Divis Ilmiah', 'Mengembangkan potensi, karakter, dan kualitas sumber daya mahasiswa', '2026-11-21 11:22:07', '2026-11-21 11:22:07'),
(14, 'Pengurus Inti', '\"Pengurus yang memiliki tanggung jawab utama dalam mengoordinasikan, mengelola, dan menjalankan organisasi, meliputi Ketua Umum, Wakil Ketua, Sekretaris, dan Bendahara.\"', '2026-11-25 21:08:11', '2026-11-25 21:08:11'),
(15, 'Pengurus Inti', '\"Pengurus yang memiliki tanggung jawab utama dalam mengoordinasikan, mengelola, dan menjalankan organisasi, meliputi Ketua Umum, Wakil Ketua, Sekretaris, dan Bendahara.\"', '2026-11-25 21:09:05', '2026-11-25 21:09:05');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_header`
--

CREATE TABLE `tbl_header` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_organisasi` varchar(255) NOT NULL,
  `nama_universitas` varchar(255) NOT NULL,
  `judul_header` varchar(255) NOT NULL,
  `deskripsi_header` text,
  `gambar_header` varchar(255) DEFAULT NULL,
  `gambar_profil` varchar(255) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_header`
--

INSERT INTO `tbl_header` (`id`, `nama_organisasi`, `nama_universitas`, `judul_header`, `deskripsi_header`, `gambar_header`, `gambar_profil`, `status`, `created_at`, `updated_at`) VALUES
(6, 'ORGANISASI', 'UNIVERSITAS IMELDA MEDAN', 'HIMPUNAN MAHASISWA PROGRAM STUDI  KOMPUTERISASI AKUNTANSI', 'TEST', 'gambar_header/1LKLseMgeeJdmsuTKSPXCWgZXueMmMwK2gCOJrUz.jpg', 'gambar_profil/55uXZNVOuKyFisIkuwj3nAmEraALDrkGOrKvanNd.jpg', 'Aktif', '2026-12-06 11:14:18', '2026-12-09 03:41:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jabatan`
--

CREATE TABLE `tbl_jabatan` (
  `id` int NOT NULL,
  `nama_jabatan` varchar(100) NOT NULL,
  `keterangan` varchar(200) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_jabatan`
--

INSERT INTO `tbl_jabatan` (`id`, `nama_jabatan`, `keterangan`, `created_at`, `updated_at`) VALUES
(2, 'wakil', 'wakil sebagai ganti ketua', '2026-11-22 10:11:49', '2026-11-22 10:11:49'),
(3, 'Ketua', 'pemimpin', '2026-11-25 20:57:50', '2026-11-25 20:57:50'),
(4, 'sekretaris', 'sebagia pencatat', '2026-11-25 20:59:04', '2026-11-25 20:59:04');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengurus`
--

CREATE TABLE `tbl_pengurus` (
  `id` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nim` varchar(15) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `program_studi_id` int NOT NULL,
  `divisi_id` int NOT NULL,
  `jabatan_id` int NOT NULL,
  `angkatan` year NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_pengurus`
--

INSERT INTO `tbl_pengurus` (`id`, `nama_lengkap`, `nim`, `foto`, `no_hp`, `program_studi_id`, `divisi_id`, `jabatan_id`, `angkatan`, `status`, `created_at`, `updated_at`) VALUES
(2, 'sevka Hulu', '2357402049', 'foto-pengurus/MDsUKuD6gObvMT6MSN2FZov26RagJhrvOOlwHUp3.jpg', '08563736178', 9, 10, 2, '2024', 'Aktif', '2026-11-22 11:49:38', '2026-12-08 21:55:28'),
(6, 'ronaldo', '2448201042', 'foto-pengurus/AzM5XzQUSJxcMwpCmDzxjwEx7JBlTXvvPoxn9k0N.jpg', '082357402040', 9, 12, 3, '2024', 'Aktif', '2026-12-06 11:55:08', '2026-12-06 11:55:08');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_prodi`
--

CREATE TABLE `tbl_prodi` (
  `id` int NOT NULL,
  `program_studi` varchar(200) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_prodi`
--

INSERT INTO `tbl_prodi` (`id`, `program_studi`, `created_at`, `updated_at`) VALUES
(9, 'S1-Farmasi', '2026-11-21 10:55:02', '2026-11-21 10:55:02');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_profil`
--

CREATE TABLE `tbl_profil` (
  `id` bigint UNSIGNED NOT NULL,
  `sejarah` text COLLATE utf8mb4_unicode_ci,
  `visi` text COLLATE utf8mb4_unicode_ci,
  `misi` text COLLATE utf8mb4_unicode_ci,
  `tujuan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `foto` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_profil`
--

INSERT INTO `tbl_profil` (`id`, `sejarah`, `visi`, `misi`, `tujuan`, `created_at`, `updated_at`, `foto`) VALUES
(2, 'Himpunan Mahasiswa Program Studi (HMP) D-III Komputerisasi Akuntansi merupakan organisasi mahasiswa yang menjadi wadah bagi mahasiswa untuk mengembangkan potensi, kreativitas, serta kemampuan dalam bidang akademik maupun nonakademik.\r\n\r\nOrganisasi ini dibentuk sebagai sarana untuk mempererat hubungan antar mahasiswa, meningkatkan rasa kebersamaan, serta membangun jiwa kepemimpinan dan tanggung jawab. Melalui berbagai kegiatan dan program kerja, HMP diharapkan mampu memberikan kontribusi positif bagi mahasiswa, program studi, dan lingkungan kampus.', 'Menjadi organisasi mahasiswa yang aktif, kreatif, inovatif, dan berintegritas dalam membangun mahasiswa yang unggul serta mampu berkontribusi bagi lingkungan akademik dan masyarakat.', '1.Meningkatkan solidaritas dan kebersamaan antar mahasiswa.\r\n2.Mengembangkan potensi, kreativitas, dan kemampuan mahasiswa.\r\n3.Menyelenggarakan kegiatan yang mendukung peningkatan akademik dan nonakademik.\r\n4.Membangun komunikasi dan kerja sama yang baik antara mahasiswa, dosen, dan pihak kampus.\r\n\r\n\r\n\r\nMenumbuhkan jiwa kepemimpinan, tanggung jawab, dan profesionalisme.', 'Menjadi wadah pengembangan minat dan bakat mahasiswa.\r\n\r\n\r\n\r\nMeningkatkan rasa persaudaraan dan kepedulian antar mahasiswa.\r\nMendorong mahasiswa agar aktif dalam kegiatan organisasi.\r\nMembentuk mahasiswa yang disiplin, bertanggung jawab, dan memiliki jiwa kepemimpinan.\r\nMemberikan kontribusi positif bagi kemajuan program studi dan kampus.', '2026-12-06 19:56:20', '2026-12-09 00:58:59', 'img_tentang_kami/3lRs4mktZ9zycJyfkiRFMXQH3HwhbIpI8rTikJqh.jpg'),
(3, 'hallo', 'hallo', 'hallo', 'hallo', '2026-12-09 00:51:55', '2026-12-09 00:59:41', 'img_tentang_kami/4YVOi5jR06DMFycAOdjnmR2MvktyEs7pldk0hjBo.jpg'),
(4, 'sejarnya himak uim adalah sebuah orgnisasi yang terdiri dari', 'sejarnya himak uim adalah sebuah orgnisasi yang terdiri dari', 'sejarnya himak uim adalah sebuah orgnisasi yang terdiri dari', 'sejarnya himak uim adalah sebuah orgnisasi yang terdiri dari', '2026-12-09 00:55:18', '2026-12-09 00:55:18', 'img_tentang_kami/2PEeW4b4R8LSeQ2CrH26CgnOttqByT1mcFHZaBXH.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_program_kerja`
--

CREATE TABLE `tbl_program_kerja` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `tujuan` text COLLATE utf8mb4_unicode_ci,
  `tanggal_pelaksanaan` date DEFAULT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Direncanakan','Berlangsung','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Direncanakan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_program_kerja`
--

INSERT INTO `tbl_program_kerja` (`id`, `nama_program`, `deskripsi`, `tujuan`, `tanggal_pelaksanaan`, `lokasi`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Workshop', '<form action=\"{{ route(\'program-kerja.destroy\', $item->id) }}\" method=\"POST\" class=\"d-inline form-hapus\">\r\n    @csrf\r\n    @method(\'DELETE\')\r\n\r\n    <button type=\"button\" class=\"btn btn-danger btn-hapus\"\r\n        data-jenis=\"Program Kerja\"\r\n        data-nama=\"{{ $item->nama_program }}\">\r\n        <i class=\"fas fa-trash\"></i>\r\n    </button>\r\n</form>', '<form action=\"{{ route(\'program-kerja.destroy\', $item->id) }}\" method=\"POST\" class=\"d-inline form-hapus\">\r\n    @csrf\r\n    @method(\'DELETE\')\r\n\r\n    <button type=\"button\" class=\"btn btn-danger btn-hapus\"\r\n        data-jenis=\"Program Kerja\"\r\n        data-nama=\"{{ $item->nama_program }}\">\r\n        <i class=\"fas fa-trash\"></i>\r\n    </button>\r\n</form>', '2026-12-06', 'IGD', 'Direncanakan', '2026-12-05 06:04:39', '2026-12-05 06:04:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `role_id`, `status`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'sevka hulu', 'paskahprasetia5@gmail.com', NULL, 6, 'aktif', '$2y$12$.b/Ucw6GxJ.KGNoSmqCus.URXQVKG2OUPKZ/Vj.LJlywDF.aDbA4S', 'R7Vw59W0AfOnFOypr40fNeET5gIOcmzLGxef3rRPztRbZ8yF6o2svyZ7wWZv', '2026-12-05 13:13:25', '2026-12-05 13:20:21'),
(19, 'admin', 'admin@gmail.com', NULL, 7, 'aktif', '$2y$12$YeF3/GV/hciukjyp6dcn5OyRVkrLBCLoAXEpIVSI8v/q45lWkL08i', NULL, '2026-12-05 13:29:47', '2026-12-05 13:29:47'),
(20, 'bendahar', 'bendahara@gmail.com', NULL, 8, 'aktif', '$2y$12$adwnqt8ogw0ufwM2UUwwNO8weqR/dq5dssEZnyOKCbPxkirwON/iW', NULL, '2026-12-05 13:59:39', '2026-12-05 13:59:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galeris`
--
ALTER TABLE `galeris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_nama_permission_unique` (`nama_permission`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_nama_role_unique` (`nama_role`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_permissions_role_id_permission_id_unique` (`role_id`,`permission_id`),
  ADD KEY `role_permissions_permission_id_foreign` (`permission_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tbl_berita`
--
ALTER TABLE `tbl_berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_divisi`
--
ALTER TABLE `tbl_divisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_header`
--
ALTER TABLE `tbl_header`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_jabatan`
--
ALTER TABLE `tbl_jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_pengurus`
--
ALTER TABLE `tbl_pengurus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_prodi`
--
ALTER TABLE `tbl_prodi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_profil`
--
ALTER TABLE `tbl_profil`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_program_kerja`
--
ALTER TABLE `tbl_program_kerja`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galeris`
--
ALTER TABLE `galeris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `tbl_berita`
--
ALTER TABLE `tbl_berita`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_divisi`
--
ALTER TABLE `tbl_divisi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_header`
--
ALTER TABLE `tbl_header`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_jabatan`
--
ALTER TABLE `tbl_jabatan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_pengurus`
--
ALTER TABLE `tbl_pengurus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_prodi`
--
ALTER TABLE `tbl_prodi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_profil`
--
ALTER TABLE `tbl_profil`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_program_kerja`
--
ALTER TABLE `tbl_program_kerja`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
