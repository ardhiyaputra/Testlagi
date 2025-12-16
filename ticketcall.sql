-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 06, 2025 at 11:43 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ticketcall`
--

-- --------------------------------------------------------

--
-- Table structure for table `creators`
--

CREATE TABLE `creators` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `followers_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `creator_user`
--

CREATE TABLE `creator_user` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `creator_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `creator_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
  `event_date` datetime NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quota` int NOT NULL,
  `regular_quota` int NOT NULL DEFAULT '0',
  `regular_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `vip_quota` int NOT NULL DEFAULT '0',
  `vip_price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_methods` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Transfer Bank',
  `category` enum('featured','upcoming') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'upcoming',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `creator_id`, `title`, `description`, `image`, `is_hidden`, `event_date`, `location`, `quota`, `regular_quota`, `regular_price`, `vip_quota`, `vip_price`, `payment_methods`, `category`, `created_at`, `updated_at`) VALUES
(12, NULL, 'Bruno Mars — Leave The Door Open', 'A night that feels like warm lights and smooth rhythm. Bruno Mars brings the kind of music that makes you forget time — soft vocals, real groove, and that charm nobody else has. When the band starts playing, it’s all smiles, slow moves, and a little bit of love in the air.', 'events/7vqkeqP3VfsPTPFdCErxVVZ5fiRn4hsh09gEhDrS.jpg', 0, '2026-05-12 19:00:00', 'Gelora Bung Karno Main Stadium, Jakarta', 40000, 29998, 950000.00, 10000, 1850000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'upcoming', '2025-10-08 15:49:47', '2025-10-08 18:10:19'),
(13, NULL, 'Daniel Caesar – Case Study 01', 'Experience an unforgettable evening with the soulful sounds of Daniel Caesar. Join us for an intimate live performance featuring hits from his acclaimed albums, blending R&B, neo-soul, and contemporary vibes. This is a one-night-only event you won’t want to miss.', 'events/nRkpflXL1RGxZkfa2M469bH6pi9iraywRzqS8CzI.jpg', 0, '2025-11-25 19:30:00', 'Jakarta Convention Center (JCC), Senayan, Jakarta – Indonesia', 1500, 1200, 750000.00, 298, 1800000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-10-08 18:52:24', '2025-10-14 20:49:39'),
(14, NULL, 'Sheila on 7 – Kisah Klasik Untuk Masa Depan', 'Join Sheila on 7 for a memorable night performing hits from their classic album Kisah Klasik Untuk Masa Depan. Sing along to favorites like “Sephia” and “Dan,” and enjoy the energy and nostalgia of one of Indonesia’s most beloved bands.', 'events/QJMHMIRz5a4v0WmyssgfF00C0uvy49koF4c9J3FR.jpg', 0, '2025-12-12 19:00:00', 'Istora Senayan, Gelora Bung Karno, Jakarta – Indonesia', 2000, 1500, 600000.00, 498, 1500000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-10-08 19:05:20', '2025-11-04 21:28:18'),
(15, NULL, 'Slank – Tujuh', 'Prepare yourself for an electrifying night with Indonesia’s legendary rock band Slank! Performing hits from their celebrated album Tujuh, the band will deliver a high-energy show full of guitar riffs, powerful vocals, and anthems that have defined generations of rock fans.\r\n\r\nThe concert will feature classics like “Terlalu Manis,” “Ku Tak Bisa,” and “Balikin,” bringing together fans of all ages to sing, dance, and relive the golden era of Indonesian rock. Expect an unforgettable stage production with spectacular lighting, crowd interaction, and Slank’s trademark humor and charisma. This is more than just a concert—it’s a celebration of Indonesian music, friendship, and passion that you’ll remember for years to come.', 'events/AYWNKnm3LF8VFot0eKY09KTeMEEk3GZzPrCQV5KV.jpg', 0, '2025-12-20 20:00:00', 'Gelora Bung Karno Main Stadium, Jakarta – Indonesia', 3000, 2199, 700000.00, 1, 1700000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-10-08 19:11:32', '2025-11-05 00:26:58'),
(16, NULL, 'Weezer – Van Weezer', 'Rock fans, get ready for an unforgettable night with Weezer as they perform tracks from their high-energy album Van Weezer! Known for their infectious alternative rock sound, catchy hooks, and iconic guitar riffs, Weezer promises a live experience filled with singalong classics and fresh hits alike.\r\n\r\nFrom driving rock anthems to melodic ballads, this concert will showcase the band’s versatility and charisma on stage. Expect powerful live performances of tracks like “Hero,” “I Need Some of That,” and fan favorites from their decades-long career. With immersive lighting, dynamic stage setups, and interactive crowd moments, attendees will be transported into the world of Weezer, making it a must-attend event for any rock lover in Jakarta.', 'events/4JaZY4Dsq0B7UXxnMVBY8e0Jhv8NrryLemPyGHdZ.jpg', 0, '2026-01-05 18:00:00', 'Tennis Indoor Senayan, Jakarta – Indonesia', 1800, 1389, 650000.00, 397, 1600000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-10-08 19:14:42', '2025-11-05 00:33:57'),
(17, NULL, 'Deftones – Gore', 'Get ready for an intense night with Deftones performing tracks from their album Gore. Expect a high-energy alternative metal show with signature riffs and powerful vocals that will keep the audience on their feet.', 'events/ETYZsdmVDwDoceL9VzL0Sc5bnd4AxsIWLSslDpDQ.jpg', 0, '2025-12-15 20:00:00', 'Tennis Indoor Senayan, Jakarta – Indonesia', 2000, 1495, 900000.00, 498, 2000000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-10-08 19:20:22', '2025-11-04 18:55:12'),
(18, NULL, 'Tulus – Manusia', 'Experience the soulful and heartfelt performance of Tulus, featuring songs from his album Manusia. Enjoy smooth vocals and emotional melodies that connect deeply with the audience.', 'events/LcHGk8FmdZptBzd5Pt0tbsxHk6euowZmceRDLtxs.jpg', 0, '2025-12-28 19:30:00', 'Istora Senayan, Gelora Bung Karno, Jakarta – Indonesia', 1700, 1299, 650000.00, 400, 1500000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'upcoming', '2025-10-08 19:26:09', '2025-11-05 00:38:36'),
(19, NULL, 'Bruno Major – A Song for Every Moon', 'Enjoy an intimate night with Bruno Major performing songs from his album A Song for Every Moon. Smooth melodies, heartfelt lyrics, and warm vocals make this an unforgettable acoustic experience.', 'events/elorAqGXeZXilLnhLLCoFeoqiFVrzW9aQTXyLIrD.jpg', 0, '2026-01-22 19:30:00', 'Ciputra Artpreneur Theater, Jakarta – Indonesia', 1200, 1000, 550000.00, 198, 1300000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'upcoming', '2025-10-08 19:30:52', '2025-10-14 18:26:11'),
(20, NULL, 'Cocteau Twins – Heaven or Las Vegas', 'Experience the ethereal sounds of Cocteau Twins live, performing tracks from their iconic album Heaven or Las Vegas. Immerse yourself in dreamy vocals, lush guitar textures, and the signature atmospheric sound that has influenced generations of alternative music fans.', 'events/FJ7rJ9BnMfi4S3B7JoL27VNzCfM57OOvu3qFeEmk.jpg', 0, '2026-01-30 19:00:00', 'Ciputra Artpreneur Theater, Jakarta – Indonesia', 1500, 1200, 700000.00, 300, 1500000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'upcoming', '2025-10-08 19:35:08', '2025-10-09 18:20:14'),
(22, NULL, 'test', 'expired', 'events/pwVmT9i0a7cF37yr3Ie7F6QjnORPm5dqxcXeuCoU.jpg', 0, '2025-01-01 12:00:00', 'Braga, Bandung', 12, 10, 1000.00, 12, 10000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-11-05 01:46:36', '2025-11-05 01:46:36'),
(23, NULL, 'ISOLA', 'test', 'events/NHptymBmt382t0cF67YwHZrjyUWjd01Wm5ijFchP.jpg', 0, '2025-11-05 16:00:00', 'Bandung', 10, 4, 5000000.00, 5, 10000000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-11-05 01:59:23', '2025-11-05 02:02:25'),
(24, NULL, 'duiwagiud', 'twat', NULL, 0, '2025-11-05 12:00:00', 'njasncjn', 10, 10, 10000.00, 10, 100000.00, '[\"Transfer Bank\",\"QRIS\",\"OVO\",\"Gopay\",\"Dana\"]', 'featured', '2025-11-05 18:29:55', '2025-11-05 18:29:55');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_09_16_014311_create_events_table', 1),
(6, '2025_09_16_015544_create_tickets_table', 1),
(7, '2025_09_25_020120_add_class_to_tickets_table', 2),
(8, '2025_09_25_020301_add_class_and_quantity_to_tickets_table', 3),
(9, '2025_09_25_020601_add_quantity_and_payment_method_to_tickets_table', 4),
(10, '2025_09_25_020841_add_ticket_fields_to_tickets_table', 5),
(11, '2025_09_29_add_location_to_events_table', 6),
(12, '2025_10_06_060732_add_category_to_events_table', 7),
(13, '2025_10_08_212105_rename_payment_method_to_payment_methods_in_events_table', 8),
(14, '2025_11_05_061148_create_creators_table', 9);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `event_id` bigint UNSIGNED NOT NULL,
  `class` enum('vip','reguler') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','confirmed','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `user_id`, `event_id`, `class`, `quantity`, `payment_method`, `payment_proof`, `status`, `created_at`, `updated_at`) VALUES
(23, 10, 12, 'reguler', 1, 'Virtual Account', NULL, 'confirmed', '2025-10-08 18:10:03', '2025-10-08 18:36:09'),
(24, 10, 12, 'reguler', 1, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-08 18:10:19', '2025-10-08 18:36:06'),
(25, 10, 17, 'vip', 2, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-08 19:44:11', '2025-10-08 19:46:55'),
(26, 12, 17, 'reguler', 2, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-09 18:18:59', '2025-10-09 18:19:39'),
(27, 13, 17, 'reguler', 2, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-09 20:55:58', '2025-10-09 20:56:45'),
(28, 1, 16, 'reguler', 10, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-10 07:13:24', '2025-10-10 07:13:54'),
(29, 13, 15, 'vip', 799, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-13 01:03:50', '2025-10-13 01:04:11'),
(30, 13, 19, 'vip', 2, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-14 18:26:11', '2025-10-14 18:26:34'),
(31, 14, 13, 'vip', 2, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-10-14 20:49:39', '2025-10-14 20:49:45'),
(32, 15, 17, 'reguler', 1, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-04 18:55:12', '2025-11-04 18:55:17'),
(33, 15, 16, 'vip', 3, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-04 21:16:55', '2025-11-04 21:17:04'),
(34, 1, 14, 'vip', 2, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-04 21:28:18', '2025-11-04 21:28:31'),
(35, 15, 15, 'reguler', 1, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-05 00:26:58', '2025-11-05 00:28:33'),
(36, 15, 16, 'reguler', 1, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-05 00:33:57', '2025-11-05 00:34:11'),
(37, 15, 18, 'reguler', 1, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-05 00:38:36', '2025-11-05 00:38:55'),
(39, 16, 23, 'reguler', 1, 'QRIS/E-Wallet', NULL, 'confirmed', '2025-11-05 02:00:59', '2025-11-05 02:01:25'),
(40, 16, 23, 'vip', 3, 'QRIS/E-Wallet', NULL, 'rejected', '2025-11-05 02:02:06', '2025-11-05 02:02:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Ticketcall', 'admin@ticketcall.com', NULL, '$2y$12$YabpiVFHyADqIlx33x0I5.Kqq8ZO7y3g2JcmWK5uZKfXtT9mC.T2C', 1, NULL, '2025-09-15 20:28:17', '2025-09-15 20:28:17'),
(2, 'kaka', 'kaka@gmail.com', NULL, '$2y$12$dlc9twplxEo6tTtAk0Op7.RbalduUV9Fl415GYmpAo0SVMn7Q6eOK', 0, NULL, '2025-09-15 21:15:08', '2025-09-15 21:15:08'),
(3, 'alex', 'alex@gmail.com', NULL, '$2y$12$FaSBtqeUKesMhO4nPAr.b.jS.XjTR/gr5WomeSDY0iqsh0ioiOs5a', 0, NULL, '2025-09-16 19:31:37', '2025-09-16 19:31:37'),
(4, 'Nana', 'nana@gmail.com', NULL, '$2y$12$U3wdUWLd8Q575jg6HQS42O7Y.4j4vA24S/kDjCncRIDzkMGcMp1MC', 0, NULL, '2025-09-24 15:58:29', '2025-09-24 15:58:29'),
(5, 'Tra', 'tra@gmail.com', NULL, '$2y$12$Dz95zxSVhJJZC7NZ9FoRx.cYTdv8doT5pMf5q1W7ls.2nJ7crsdGO', 0, NULL, '2025-09-24 21:18:47', '2025-09-24 21:18:47'),
(6, 'nunu', 'nunu@gmail.com', NULL, '$2y$12$EVg17jy1IhoA2QGLbR.4YOnGp9URxZ7vwHgVjCNp0qrZ6kun65GL6', 0, NULL, '2025-09-26 00:46:11', '2025-09-26 00:46:11'),
(7, 'Luis', 'luis@gmail.com', NULL, '$2y$12$V57tWTGEwh.pnvf0wS3cau959PiCruUrKoVMBl4r39GCclFvuzTGW', 0, NULL, '2025-09-29 00:45:58', '2025-09-29 00:45:58'),
(8, 'Lucio', 'lucio@gmail.com', NULL, '$2y$12$GwkEPfcrHyl2IdjiZGDepOfDACCs/wG2d7T/93Mf8AgDfSQXkaWHq', 0, NULL, '2025-09-30 21:51:18', '2025-09-30 21:51:18'),
(9, 'jawa', 'jawa@gmail.com', NULL, '$2y$12$MBaK8OT/ZNPPJ0di1kfJc./IDQ/plIPS5pH3yDsqJmuubsGtgHFV2', 0, NULL, '2025-10-02 19:24:18', '2025-10-02 19:24:18'),
(10, 'queen', 'queen@gmail.com', NULL, '$2y$12$7s7babzAJ4nmiBVFvwv01u0oYcGbwGEO/7/Qqgo6qHxBY95AgWPma', 0, NULL, '2025-10-08 18:05:04', '2025-10-08 18:05:04'),
(11, 'king', 'king@gmail.com', NULL, '$2y$12$NLMmN85WyAdrRaQoagEHRumxrpT.GUd51xApzZxhB8teAD0RrIuvy', 0, NULL, '2025-10-09 18:16:03', '2025-10-09 18:16:03'),
(12, 'sule', 'sule@gmail.com', NULL, '$2y$12$ehwMdZomek3TCEtTNFED2ubOJ3n3i6WrIkxVU/ZroHM1wGX0BfscS', 0, NULL, '2025-10-09 18:18:19', '2025-10-09 18:18:19'),
(13, 'nopal', 'nopal@gmail.com', NULL, '$2y$12$JUtSIxXUJoj3Idh9I85YmuLclCd1SLOXd5q.U53ogR3byDB.sY8xO', 0, NULL, '2025-10-09 20:55:06', '2025-10-09 20:55:06'),
(14, 'kikey', 'kikey@gmail.com', NULL, '$2y$12$DNjVJNfP.n84gwaFsbEAGOrNpDD6yci4tDgJ1M6BzKdPf9ChkBgae', 0, NULL, '2025-10-14 20:49:04', '2025-10-14 20:49:04'),
(15, 'kiki', 'kiki@gmail.com', NULL, '$2y$12$1xIlRz5J47mbe/txTCQJk.ru7meLKHlKh0BT4LaRIh4JqeM/Pm.k.', 0, NULL, '2025-11-04 18:54:39', '2025-11-04 18:54:39'),
(16, 'gibran', 'gibran@gmail.com', NULL, '$2y$12$NPxfAGbg.lB2Bzb0vBRZpunq4zrHbAlRoTTd4oJZjoXQnGN0ZkaGG', 0, NULL, '2025-11-05 01:55:34', '2025-11-05 01:55:34'),
(17, 'gibran', 'gibran2@gmail.com', NULL, '$2y$12$FogHAEn2.Ro9oVmHwJiKTeZY40LP8J8ru3Ww0vr8dSgdmzAkBLuUC', 0, NULL, '2025-11-05 21:28:44', '2025-11-05 21:28:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `creators`
--
ALTER TABLE `creators`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `creators_slug_unique` (`slug`);

--
-- Indexes for table `creator_user`
--
ALTER TABLE `creator_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `creator_user_user_id_creator_id_unique` (`user_id`,`creator_id`),
  ADD KEY `creator_user_creator_id_foreign` (`creator_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `events_creator_id_foreign` (`creator_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tickets_user_id_foreign` (`user_id`),
  ADD KEY `tickets_event_id_foreign` (`event_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `creators`
--
ALTER TABLE `creators`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `creator_user`
--
ALTER TABLE `creator_user`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `creator_user`
--
ALTER TABLE `creator_user`
  ADD CONSTRAINT `creator_user_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `creators` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `creator_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_creator_id_foreign` FOREIGN KEY (`creator_id`) REFERENCES `creators` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tickets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
