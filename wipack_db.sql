-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for wipack_db
CREATE DATABASE IF NOT EXISTS `wipack_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `wipack_db`;

-- Dumping structure for table wipack_db.abouts
CREATE TABLE IF NOT EXISTS `abouts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wipack_db.abouts: ~2 rows (approximately)
INSERT INTO `abouts` (`id`, `title`, `description`, `image`, `created_at`, `updated_at`) VALUES
	(3, 'Berpengalaman di Industri Kemasan Kertas', 'Dengan pengalaman bertahun-tahun di industri pengemasan, kami menyediakan solusi paperbag dan kemasan kertas yang rapi, fungsional, dan ramah lingkungan untuk mendukung pertumbuhan bisnis serta citra merek Anda.\r\n\r\nMulai dari ketersediaan produk siap pakai hingga diskusi kebutuhan ukuran, bahan, dan cetak khusus, tim kami siap membantu secara langsung.', NULL, '2026-12-10 23:05:34', '2026-12-10 23:05:34'),
	(4, 'Detail Pabrik & Kontak', 'Produk: Paper bag, satchel, dan kemasan kertas (custom maupun ready stock)\r\nJam Operasional: Senin–Sabtu (Buka 24 jam)\r\nTelepon / WhatsApp: 0812-9159-5816 (William) atau 0815-1929-8078 (Cindy)', 'images/abouts/1796969473_6b1b9401d0908.jpg', '2026-12-10 23:08:03', '2026-12-10 23:33:04');

-- Dumping structure for table wipack_db.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wipack_db.cache: ~0 rows (approximately)

-- Dumping structure for table wipack_db.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wipack_db.cache_locks: ~0 rows (approximately)

-- Dumping structure for table wipack_db.failed_jobs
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

-- Dumping data for table wipack_db.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table wipack_db.jobs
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

-- Dumping data for table wipack_db.jobs: ~0 rows (approximately)

-- Dumping structure for table wipack_db.job_batches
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

-- Dumping data for table wipack_db.job_batches: ~0 rows (approximately)

-- Dumping structure for table wipack_db.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wipack_db.migrations: ~1 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_10_13_083012_create_products_table', 1),
	(6, '2026_12_11_045727_create_abouts_table', 2);

-- Dumping structure for table wipack_db.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wipack_db.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table wipack_db.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table wipack_db.products: ~9 rows (approximately)
INSERT INTO `products` (`id`, `nama_produk`, `kategori`, `ukuran`, `bahan`, `harga`, `stok`, `gambar`, `created_at`, `updated_at`) VALUES
	(1, 'Paperbag Kraft Tali Pilin Medium', 'Tali Pilin & Pipih', '22 x 10 x 25 cm', 'Kraft Cokelat 150 gsm', 1100, 2000, '1796370299_6b126f7b51337.png', '2026-10-13 22:02:27', '2026-12-10 01:28:49'),
	(2, 'Paperbag Kraft Tali Pilin Large', 'Tali Pilin & Pipih', '30 x 12 x 40 cm', 'Kraft Cokelat 150 gsm', 2500, 350, '1796370324_6b126f946b791.png', '2026-10-13 22:02:27', '2026-12-04 00:45:24'),
	(3, 'Paperbag White Kraft Tali Pipih', 'Tali Pilin & Pipih', '20 x 10 x 20 cm', 'White Kraft 120 gsm', 1200, 600, '1796370350_6b126fae6d1d6.png', '2026-10-13 22:02:27', '2026-12-04 00:45:50'),
	(4, 'Paperbag Butik Laminasi Doff', 'Tali Pilin & Pipih', '25 x 10 x 35 cm', 'Art Paper 210 gsm', 3000, 800, '1796370378_6b126fcac7a2a.png', '2026-10-13 22:02:27', '2026-12-10 01:16:45'),
	(5, 'Paperbag Tas Belanja Kraft Polos', 'Tali Pilin & Pipih', '18 x 8 x 24 cm', 'Kraft Cokelat 125 gsm', 1000, 1000, '1796370461_6b12701d90046.png', '2026-10-13 22:02:27', '2026-12-04 00:47:41'),
	(6, 'Paperbag Tas Oleh-oleh Jumbo', 'Tali Pilin & Pipih', '35 x 15 x 45 cm', 'Kraft Cokelat 200 gsm', 3000, 300, '1796370500_6b127044c94e7.png', '2026-10-13 22:02:27', '2026-12-10 01:23:50'),
	(7, 'Paperbag Box Makanan Small', 'Tanpa Tali / Box', '15 x 15 x 10 cm', 'Duplex Coated 310 gsm', 800, 800, '1796370525_6b12705d75a36.png', '2026-10-13 22:02:27', '2026-12-04 00:48:45'),
	(8, 'Paperbag Box Kue Medium', 'Tanpa Tali / Box', '20 x 20 x 12 cm', 'Kraft Cokelat 250 gsm', 1500, 400, '1796370551_6b127077aaeb5.png', '2026-10-13 22:02:27', '2026-12-04 00:49:11'),
	(9, 'Paperbag Goodie Bag Polos', 'Tanpa Tali / Box', '25 x 10 x 30 cm', 'Kraft Cokelat 150 gsm', 600, 5000, '1796370575_6b12708fa743a.png', '2026-10-13 22:02:27', '2026-12-10 01:30:33');

-- Dumping structure for table wipack_db.sessions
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

-- Dumping data for table wipack_db.sessions: ~4 rows (approximately)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('AAZcqIhO0kmJ9UI79z8b0dLfxoj3qKNygO42bY5o', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJsU0p2NWwzUHdJMVlLMkNpNkNJTVdPNnpIM1dIVktvR21NN0dYc2lUIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Fib3V0Iiwicm91dGUiOiJhYm91dCJ9fQ==', 1796976251),
	('CAqeuFil0dK5fY59rmkjeaF5CbwXpJqTGoYlbNYQ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJWdHozZ25CekxBRUZxZWNPRjk4V2hReVpyQ3QwZnptVHJGOUVXVlJIIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifX0=', 1796971968),
	('uRkO4tjAhdJ6VCxG589AL5oshhqNT1xgQVtwddUf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJiYVpZNTRuQTVLN1YyS3c5bVBpb1YzYmh1T1VZcVJhQ2dqaVBKS01uIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifX0=', 1796975966),
	('VJWr37mC4dD3QEPVj4Sq0YmVmQxKje5yOKcQZp8N', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJkWFFtZGlqQVlobEdWUmpOa1BMRVN6Y24zY3BrY0pCTXZFTG5TOHRjIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifX0=', 1796973830);

-- Dumping structure for table wipack_db.users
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

-- Dumping data for table wipack_db.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'Admin', 'admin@wipack.com', NULL, '$2y$12$rfDiiwTTg8p6oqJLcqE.Y..IaS3drNI1ZgduB8IakfcUvL.INqbIS', NULL, '2026-12-03 01:44:57', '2026-12-03 01:44:57');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
