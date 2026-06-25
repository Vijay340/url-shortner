-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 03:49 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `url-shortner`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Company 186', 'vbchauhan186@gmail.com', '2026-06-24 07:15:43', '2026-06-24 07:15:43'),
(2, 'Company 11', 'vbchauhan11@gmail.com', '2026-06-24 07:19:11', '2026-06-24 07:19:11'),
(6, 'Company 22', 'company22@gmail.com', '2026-06-25 00:08:12', '2026-06-25 00:08:12'),
(7, 'Company 33', 'company33@gmail.com', '2026-06-25 04:51:10', '2026-06-25 04:51:10'),
(8, 'ASP Corp.', 'client@example.com', '2026-06-25 07:02:12', '2026-06-25 07:02:12'),
(9, 'Sembark Tech', 'sembark@example.com', '2026-06-25 07:03:29', '2026-06-25 07:03:29');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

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
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_06_22_164940_create_user_roles_table', 1),
(5, '2026_06_22_171659_add_user_role_id_to_users_table', 1),
(6, '2026_06_23_005810_add_role_in_user_table', 1),
(7, '2026_06_23_165814_create_clients_table', 1),
(8, '2026_06_24_121408_add_company_id_in_users_table', 2),
(9, '2026_06_24_132027_create_short_urls_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('w6DMbtiPzeFOjWufR8WSj48T1WCQtj4BuL2Ns4Qt', 15, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTUFJZnV3TDJXcFVXcGRJNFlLdHZ6SGVUSWZPdktqdEVITUxCVUdPMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaG9ydC11cmxzP3BlcmlvZD1hbGwiO3M6NToicm91dGUiO3M6MTY6InNob3J0LXVybHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxNTt9', 1782394268);

-- --------------------------------------------------------

--
-- Table structure for table `short_urls`
--

CREATE TABLE `short_urls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `long_url` text NOT NULL,
  `hits` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `company_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `short_urls`
--

INSERT INTO `short_urls` (`id`, `code`, `long_url`, `hits`, `company_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'tiwD6h', 'http://127.0.0.1:8000/short-url/create', 1, 2, 4, '2026-06-24 08:42:35', '2026-06-25 06:33:48'),
(2, 'eGdesj', 'http://127.0.0.1:8000/short-url/s/2', 0, 2, 4, '2026-06-23 21:47:36', '2026-06-24 21:47:36'),
(3, 'EDr6yb', 'http://127.0.0.1:8000/short-url/create/s/3', 0, 2, 4, '2026-06-23 21:47:57', '2026-06-24 21:47:57'),
(4, 'XFbRGp', 'http://127.0.0.1:8000/short-url/create/88', 2, 2, 5, '2026-06-23 23:56:04', '2026-06-25 06:34:11'),
(5, 'yAEIcU', 'http://127.0.0.1:8000/short-url/create/tm22', 0, 6, 7, '2026-06-24 00:17:01', '2026-06-25 00:17:01'),
(6, 'lpBjRC', 'http://127.0.0.1:8000/short-url/create/tm221', 2, 6, 7, '2026-06-24 00:18:57', '2026-06-25 06:31:46'),
(7, 'ZuZqke', 'http://127.0.0.1:8000/short-url/ad10', 1, 6, 6, '2026-06-25 04:06:21', '2026-06-25 04:49:55'),
(8, 'WMG0FM', 'http://127.0.0.1:8000/short-url/ad20', 3, 6, 6, '2026-06-25 04:08:33', '2026-06-25 04:50:13'),
(9, '95aU2n', 'http://127.0.0.1:8000/short-url/ad33', 2, 6, 6, '2026-06-25 04:30:44', '2026-06-25 04:46:33'),
(10, 'VEfVLC', 'http://127.0.0.1:8000/short-urls/create/add33', 0, 7, 9, '2026-06-25 04:54:07', '2026-06-25 04:54:07'),
(11, 'l42n9d', 'http://127.0.0.1:8000/short-urls/create/s/sembark1', 2, 9, 15, '2026-06-25 07:16:17', '2026-06-25 07:16:43'),
(12, 'kGbx6u', 'http://127.0.0.1:8000/short-urls/create/12', 0, 7, 12, '2026-06-25 07:54:34', '2026-06-25 07:54:34'),
(13, 'LP1XZW', 'http://127.0.0.1:8000/short-urls/create/90', 0, 7, 12, '2026-06-25 07:54:44', '2026-06-25 07:54:44'),
(14, 'MS2p69', 'http://127.0.0.1:8000/short-urls/create/55', 0, 7, 12, '2026-06-25 07:54:55', '2026-06-25 07:54:55'),
(15, 'zFj9I5', 'http://127.0.0.1:8000/short-url/create/dd', 0, 7, 12, '2026-06-25 07:55:08', '2026-06-25 07:55:08'),
(16, 'AzZ4qu', 'http://127.0.0.1:8000/short-urls/create/gg', 0, 7, 12, '2026-06-25 07:55:20', '2026-06-25 07:55:20'),
(17, 'nQbIRz', 'http://127.0.0.1:8000/short-urls/create/jj', 0, 7, 12, '2026-06-25 07:55:51', '2026-06-25 07:55:51'),
(18, 'XfnmYe', 'http://127.0.0.1:8000/short-urls/create/99', 0, 7, 12, '2026-06-25 07:56:01', '2026-06-25 07:56:01'),
(19, 'Kq2OoP', 'http://127.0.0.1:8000/short-urls/create/yy', 0, 7, 12, '2026-06-25 07:56:15', '2026-06-25 07:56:15'),
(20, 'nOQYLL', 'http://127.0.0.1:8000/short-urls/create/ss', 0, 7, 12, '2026-06-25 07:56:24', '2026-06-25 07:56:24'),
(21, 'HCJxdf', 'http://127.0.0.1:8000/short-urls/create/rr', 0, 7, 12, '2026-06-25 07:56:36', '2026-06-25 07:56:36');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_role_id` bigint(20) UNSIGNED DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'member',
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `user_role_id`, `role`, `company_id`) VALUES
(1, 'Vijay Chauhan', 'vijay@gmail.com', '2026-06-24 06:42:41', '$2y$12$M/8.2SJWZyGLSnLzM2/ZBuCfcZQo1C6qOUAfB4dxjwNtVp9FRxFiu', 'uzNaXa0FAbgOs85UA2kOyBeXFSpeQbXLAaQxIIZucFGjljp72jP8JDkZOuH4', '2026-06-24 06:42:42', '2026-06-24 06:42:42', NULL, 'super_admin', NULL),
(3, 'Vijay Chauhan', 'vbchauhan186@gmail.com', NULL, '$2y$12$lklMVbM0OQuYSyf8cHEfuexMvGEKuXyEjEiAv.K2e5oZSBHmFyz8u', NULL, '2026-06-24 07:15:43', '2026-06-24 07:15:43', NULL, 'admin', 1),
(4, 'Vijay 2', 'vbchauhan11@gmail.com', NULL, '$2y$12$mMs8hYDNyBiCX7WZ8tLvoOrkMU60u8FoBrVG2w4ZV/r5gjmXg2hlG', NULL, '2026-06-24 07:19:11', '2026-06-24 07:19:11', NULL, 'admin', 2),
(5, 'Vijay Chauhan', 'vbchauhan88@gmail.com', NULL, '$2y$12$8o0DBu6G7TRHX9PwFVCKze0Kljg1MmwEtvdEkODoejm7sfPK8jYfe', NULL, '2026-06-24 23:38:00', '2026-06-24 23:38:00', NULL, 'member', 2),
(6, 'Company 22', 'company22@gmail.com', NULL, '$2y$12$825t7JFFMNVFJcB.9.IQuOy4vXfnXcM5nJReA9OrCSalrNWuhe4nm', NULL, '2026-06-25 00:08:12', '2026-06-25 00:08:12', NULL, 'admin', 6),
(7, 'company22member', 'company22member@gmail.com', NULL, '$2y$12$8pN3mUtE/Berj4kyM7sw6eBpT9pbhdSi482x2GCy9MC/mnTMP356S', NULL, '2026-06-25 00:10:53', '2026-06-25 00:10:53', NULL, 'member', 6),
(8, 'company22member2', 'company22member2@gmail.com', NULL, '$2y$12$2gim4g4JunFvh2i.F6xn4eEwEBD3VG/IeHwIQTb.XsC/NjcCa8SkO', NULL, '2026-06-25 04:09:42', '2026-06-25 04:09:42', NULL, 'member', 6),
(9, 'Company 33', 'company33@gmail.com', NULL, '$2y$12$ffZt1LMiC.a7gMQ7/bcbUOy71MPwp1RJGjWvhKI8PLeg06vGjnw5a', NULL, '2026-06-25 04:51:11', '2026-06-25 04:51:11', NULL, 'admin', 7),
(10, 'comp3memb', 'comp3member1@gmail.com', NULL, '$2y$12$1BndJHpaS1RuPaRyKh9BcevATeWBDcfr.JQjg1NdgtikoYsHjaY0a', NULL, '2026-06-25 04:54:40', '2026-06-25 04:54:40', NULL, 'member', 7),
(11, 'comp3admin2', 'comp3admin2@gmail.com', NULL, '$2y$12$knIujeFbTmQUQfO6VPL1tOTJAeHHch8UX9PhQYLvcdVzeOq46jfJ2', NULL, '2026-06-25 04:55:05', '2026-06-25 04:55:05', NULL, 'member', 7),
(12, 'comp3admin3', 'comp3admin3@gamil.com', NULL, '$2y$12$KTf1O52OzdYe1297iRFfoO7AaLUPrNi4xpE7ukfv9Bjkw3mi33D0i', NULL, '2026-06-25 04:57:13', '2026-06-25 04:57:13', NULL, 'admin', 7),
(13, 'ASP Corp.', 'client@example.com', NULL, '$2y$12$0I4vqncAzrLb0IYfspSf6uHbZrO8GxwQ2dZxeRpQ3bq8ZMcZ2EVBO', NULL, '2026-06-25 07:02:13', '2026-06-25 07:02:13', NULL, 'admin', 8),
(14, 'Sembark Tech', 'sembark@example.com', NULL, '$2y$12$8WTQw5cL8uU3QOWa.39CROP0Mfg5OZTGejPvCWBC62E1YVGpayoL2', NULL, '2026-06-25 07:03:30', '2026-06-25 07:03:30', NULL, 'admin', 9),
(15, 'Sembark mem 1', 'sembarkmem1@example.com', NULL, '$2y$12$fy3ZQSl2/5tJmMNrbbMM9u2E.3gWBo63TN5HF6mV4i6A1MGWjgYze', NULL, '2026-06-25 07:15:06', '2026-06-25 07:15:06', NULL, 'member', 9),
(16, 'TEST', 'test@gmail.com', NULL, '$2y$12$sBK94cwhQPc7CtBO5.m33ufk23Ud3j/up.d8SfeLqp7Bef8yWVbJ.', NULL, '2026-06-25 07:57:06', '2026-06-25 07:57:06', NULL, 'member', 7),
(17, 'test2', 'test2@gmail.com', NULL, '$2y$12$NLRiMgnwnKJkefz1tQtPdOwtzEOfvEbRD4laLV0O9fTCkOHBT44.K', NULL, '2026-06-25 07:57:33', '2026-06-25 07:57:33', NULL, 'member', 7);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clients_email_unique` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `short_urls`
--
ALTER TABLE `short_urls`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `short_urls_code_unique` (`code`),
  ADD KEY `short_urls_company_id_foreign` (`company_id`),
  ADD KEY `short_urls_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `1` (`user_role_id`),
  ADD KEY `users_company_id_index` (`company_id`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `short_urls`
--
ALTER TABLE `short_urls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `short_urls`
--
ALTER TABLE `short_urls`
  ADD CONSTRAINT `short_urls_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `short_urls_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `1` FOREIGN KEY (`user_role_id`) REFERENCES `user_roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
