-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for perpus_db
CREATE DATABASE IF NOT EXISTS `perpus_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `perpus_db`;

-- Dumping structure for table perpus_db.anggotas
CREATE TABLE IF NOT EXISTS `anggotas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anggotas_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.anggotas: ~12 rows (approximately)
INSERT INTO `anggotas` (`id`, `nama`, `alamat`, `no_hp`, `email`, `created_at`, `updated_at`) VALUES
	(1, 'Andi Pratama', 'Jl. Merdeka No.10, Jakarta', '081234567890', 'andi@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(2, 'Budi Santoso', 'Jl. Sudirman No.20, Bandung', '082345678901', 'budi@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(3, 'Citra Dewi', 'Jl. Diponegoro No.5, Surabaya', '083456789012', 'citra@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(4, 'Dian Permata', 'Jl. Thamrin No.15, Medan', '084567890123', 'dian@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(5, 'Eko Wijaya', 'Jl. Gatot Subroto No.25, Semarang', '085678901234', 'eko@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(6, 'Fani Rahma', 'Jl. Ahmad Yani No.8, Yogyakarta', '086789012345', 'fani@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(7, 'Gilang Saputra', 'Jl. Pemuda No.30, Malang', '087890123456', 'gilang@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(8, 'Hana Safira', 'Jl. Veteran No.12, Palembang', '088901234567', 'hana@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(9, 'Irfan Hakim', 'Jl. MT Haryono No.18, Makassar', '089012345678', 'irfan@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(10, 'Joko Susilo', 'Jl. Urip Sumoharjo No.7, Balikpapan', '080123456789', 'joko@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(11, 'Kiki Amelia', 'Jl. Raya Bogor No.3, Depok', '081987654321', 'kiki@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(12, 'Lutfi Hasan', 'Jl. Kaliurang No.9, Sleman', '082345670912', 'lutfi@example.com', '2026-07-10 07:42:51', '2026-07-10 07:42:51');

-- Dumping structure for table perpus_db.bukus
CREATE TABLE IF NOT EXISTS `bukus` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_buku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penulis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penerbit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` int NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `cover_img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bukus_kode_buku_unique` (`kode_buku`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.bukus: ~12 rows (approximately)
INSERT INTO `bukus` (`id`, `kode_buku`, `judul`, `penulis`, `penerbit`, `tahun`, `stok`, `cover_img`, `created_at`, `updated_at`) VALUES
	(1, 'BK001', 'Belajar Laravel 11', 'John Doe', 'Gramedia', 2025, 5, '1783698811_laravel-11.png', '2026-07-10 07:42:51', '2026-07-10 11:40:39'),
	(2, 'BK002', 'Mastering Bootstrap 5', 'Jane Smith', 'Erlangga', 2024, 3, NULL, '2026-07-10 07:42:51', '2026-07-10 11:42:33'),
	(3, 'BK003', 'Panduan MySQL', 'Ahmad Fauzi', 'Andi Offset', 2023, 4, NULL, '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(4, 'BK004', 'Dasar-Dasar PHP', 'Rina Nur', 'Informatika', 2022, 1, NULL, '2026-07-10 07:42:51', '2026-07-10 10:26:32'),
	(5, 'BK005', 'Algoritma Pemrograman', 'Bambang Irawan', 'Graha Ilmu', 2021, 6, NULL, '2026-07-10 07:42:51', '2026-07-10 09:58:22'),
	(6, 'BK006', 'Framework CodeIgniter', 'Dian Sastro', 'Elex Media', 2023, 1, NULL, '2026-07-10 07:42:51', '2026-07-10 11:40:04'),
	(7, 'BK007', 'JavaScript Modern', 'Sari Dewi', 'Penerbit Andi', 2024, 7, NULL, '2026-07-10 07:42:51', '2026-07-10 07:42:51'),
	(8, 'BK008', 'CSS Grid & Flexbox', 'Rudi Hartono', 'Buku Seru', 2025, 2, NULL, '2026-07-10 07:42:51', '2026-07-10 11:16:58'),
	(9, 'BK009', 'Database PostgreSQL', 'Indah Permata', 'Informatika', 2022, 1, NULL, '2026-07-10 07:42:51', '2026-07-10 10:26:38'),
	(10, 'BK010', 'Web API dengan Laravel', 'Fahmi Idris', 'Gramedia', 2025, 4, NULL, '2026-07-10 07:42:51', '2026-07-10 11:42:13'),
	(11, 'BK011', 'Pengantar UI/UX', 'Nadia Putri', 'Erlangga', 2023, 4, NULL, '2026-07-10 07:42:51', '2026-07-10 11:15:55'),
	(12, 'BK012', 'Manajemen Proyek IT', 'Galih Pranowo', 'Graha Ilmu', 2021, 2, NULL, '2026-07-10 07:42:51', '2026-07-10 08:44:14');

-- Dumping structure for table perpus_db.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.cache: ~0 rows (approximately)

-- Dumping structure for table perpus_db.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.cache_locks: ~0 rows (approximately)

-- Dumping structure for table perpus_db.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table perpus_db.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.jobs: ~0 rows (approximately)

-- Dumping structure for table perpus_db.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.job_batches: ~0 rows (approximately)

-- Dumping structure for table perpus_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.migrations: ~1 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_07_10_132244_create_bukus_table', 1),
	(5, '2026_07_10_132259_create_anggotas_table', 1),
	(6, '2026_07_10_132338_create_peminjamans_table', 1);

-- Dumping structure for table perpus_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table perpus_db.peminjamans
CREATE TABLE IF NOT EXISTS `peminjamans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `anggota_id` bigint unsigned NOT NULL,
  `buku_id` bigint unsigned NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Dipinjam',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peminjamans_anggota_id_foreign` (`anggota_id`),
  KEY `peminjamans_buku_id_foreign` (`buku_id`),
  CONSTRAINT `peminjamans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peminjamans_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `bukus` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.peminjamans: ~10 rows (approximately)
INSERT INTO `peminjamans` (`id`, `anggota_id`, `buku_id`, `tgl_pinjam`, `tgl_kembali`, `status`, `created_at`, `updated_at`) VALUES
	(1, 2, 12, '2026-07-10', '2026-07-10', 'Dikembalikan', '2026-07-10 07:50:32', '2026-07-10 08:44:14'),
	(2, 4, 5, '2026-07-10', '2026-07-10', 'Dikembalikan', '2026-07-10 08:44:40', '2026-07-10 09:58:22'),
	(3, 9, 11, '2026-07-10', NULL, 'Dipinjam', '2026-07-10 11:15:55', '2026-07-10 11:15:55'),
	(4, 12, 8, '2026-07-10', NULL, 'Dipinjam', '2026-07-10 11:16:58', '2026-07-10 11:16:58'),
	(5, 1, 1, '2026-07-10', '2026-07-16', 'Dikembalikan', '2026-07-10 11:20:36', '2026-07-10 11:20:49'),
	(6, 7, 1, '2026-06-01', '2026-08-07', 'Dikembalikan', '2026-07-10 11:37:32', '2026-07-10 11:40:39'),
	(7, 6, 1, '2026-06-12', '2026-06-18', 'Dikembalikan', '2026-07-10 11:38:00', '2026-07-10 11:38:17'),
	(8, 10, 6, '2026-08-01', NULL, 'Dipinjam', '2026-07-10 11:40:04', '2026-07-10 11:40:04'),
	(9, 9, 2, '2026-05-15', '2026-05-31', 'Dikembalikan', '2026-07-10 11:41:34', '2026-07-10 11:42:33'),
	(10, 11, 10, '2026-04-29', '2026-04-30', 'Dikembalikan', '2026-07-10 11:41:58', '2026-07-10 11:42:13');

-- Dumping structure for table perpus_db.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.sessions: ~1 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('lHydzQNmVd9cReK24GSOOxdwpIAXr9HqTVKavcTE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJNOWxWZHRobHNCQjVlUUR4SHR0VmVSbXA4TTRpUzRIcDIwS2taV1BNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJkYXNoYm9hcmQifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1783710766);

-- Dumping structure for table perpus_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table perpus_db.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Test User', 'test@example.com', '2026-07-10 07:42:51', '$2y$12$tUkMLuRf1ptyrggAsbwcLO8gSub6yujha6ZeYO0lS4ZXhcTRcOS8K', 'v31yilr97f', '2026-07-10 07:42:51', '2026-07-10 07:42:51');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
