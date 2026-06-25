-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 02:51 PM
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
-- Database: `user_admin`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `admin_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 3, 'created', 'Admin', 4, NULL, '{\"name\":\"Parveen N\",\"email\":\"parveenn@gmail.com\",\"phone\":\"82209268888\",\"password\":\"$2y$12$9nC6s4wmqte9nmx26JyMjuOD0n163znWsq8T1Pyir\\/Dryu3hDfvF6\",\"admin_type\":\"admin\",\"profile_picture\":\"profiles\\/1782389921_6a3d1ca1b1b35.jpg\",\"hobbies\":\"[\\\"Writing\\\",\\\"Music\\\"]\",\"documents\":\"[{\\\"path\\\":\\\"documents\\\\\\/1782389921_6a3d1ca1b5385_7.jpg\\\",\\\"type\\\":\\\"Address Proof\\\",\\\"name\\\":\\\"7.jpg\\\",\\\"size\\\":14061}]\",\"is_active\":true,\"updated_at\":\"2026-06-25 12:18:41\",\"created_at\":\"2026-06-25 12:18:41\",\"id\":4}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-25 06:48:41', '2026-06-25 06:48:41'),
(2, 3, 'updated', 'Admin', 4, '{\"id\":4,\"name\":\"Parveen N\",\"email\":\"parveenn@gmail.com\",\"phone\":\"82209268888\",\"password\":\"$2y$12$9nC6s4wmqte9nmx26JyMjuOD0n163znWsq8T1Pyir\\/Dryu3hDfvF6\",\"profile_picture\":\"profiles\\/1782389921_6a3d1ca1b1b35.jpg\",\"hobbies\":\"[\\\"Writing\\\",\\\"Music\\\"]\",\"documents\":\"[{\\\"path\\\":\\\"documents\\\\\\/1782389921_6a3d1ca1b5385_7.jpg\\\",\\\"type\\\":\\\"Address Proof\\\",\\\"name\\\":\\\"7.jpg\\\",\\\"size\\\":14061}]\",\"admin_type\":\"admin\",\"is_active\":1,\"remember_token\":null,\"created_at\":\"2026-06-25 12:18:41\",\"updated_at\":\"2026-06-25 12:18:41\"}', '{\"id\":4,\"name\":\"Parveen N\",\"email\":\"parveenn@gmail.com\",\"phone\":\"8220926999\",\"password\":\"$2y$12$9nC6s4wmqte9nmx26JyMjuOD0n163znWsq8T1Pyir\\/Dryu3hDfvF6\",\"profile_picture\":\"profiles\\/1782389921_6a3d1ca1b1b35.jpg\",\"hobbies\":\"[\\\"Reading\\\",\\\"Writing\\\",\\\"Music\\\"]\",\"documents\":\"[{\\\"path\\\":\\\"documents\\\\\\/1782389921_6a3d1ca1b5385_7.jpg\\\",\\\"type\\\":\\\"Address Proof\\\",\\\"name\\\":\\\"7.jpg\\\",\\\"size\\\":14061}]\",\"admin_type\":\"admin\",\"is_active\":true,\"remember_token\":null,\"created_at\":\"2026-06-25 12:18:41\",\"updated_at\":\"2026-06-25 12:28:10\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-25 06:58:10', '2026-06-25 06:58:10'),
(3, 2, 'updated', 'Admin', 4, '{\"id\":4,\"name\":\"Parveen N\",\"email\":\"parveenn@gmail.com\",\"phone\":\"8220926999\",\"password\":\"$2y$12$9nC6s4wmqte9nmx26JyMjuOD0n163znWsq8T1Pyir\\/Dryu3hDfvF6\",\"profile_picture\":\"profiles\\/1782389921_6a3d1ca1b1b35.jpg\",\"hobbies\":\"[\\\"Reading\\\",\\\"Writing\\\",\\\"Music\\\"]\",\"documents\":\"[{\\\"path\\\":\\\"documents\\\\\\/1782389921_6a3d1ca1b5385_7.jpg\\\",\\\"type\\\":\\\"Address Proof\\\",\\\"name\\\":\\\"7.jpg\\\",\\\"size\\\":14061}]\",\"admin_type\":\"admin\",\"is_active\":1,\"remember_token\":null,\"created_at\":\"2026-06-25 12:18:41\",\"updated_at\":\"2026-06-25 12:28:10\"}', '{\"id\":4,\"name\":\"Parveen N\",\"email\":\"parveenn@gmail.com\",\"phone\":\"8220926999\",\"password\":\"$2y$12$9nC6s4wmqte9nmx26JyMjuOD0n163znWsq8T1Pyir\\/Dryu3hDfvF6\",\"profile_picture\":\"profiles\\/1782389921_6a3d1ca1b1b35.jpg\",\"hobbies\":\"[\\\"Reading\\\",\\\"Writing\\\",\\\"Coding\\\",\\\"Music\\\",\\\"Painting\\\",\\\"Traveling\\\"]\",\"documents\":\"[{\\\"path\\\":\\\"documents\\\\\\/1782389921_6a3d1ca1b5385_7.jpg\\\",\\\"type\\\":\\\"Address Proof\\\",\\\"name\\\":\\\"7.jpg\\\",\\\"size\\\":14061}]\",\"admin_type\":\"admin\",\"is_active\":true,\"remember_token\":null,\"created_at\":\"2026-06-25 12:18:41\",\"updated_at\":\"2026-06-25 12:30:16\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-06-25 07:00:16', '2026-06-25 07:00:16');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `hobbies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`hobbies`)),
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `admin_type` varchar(255) NOT NULL DEFAULT 'admin',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `password`, `profile_picture`, `hobbies`, `documents`, `admin_type`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@example.com', '1234567890', '$2y$12$5boBBu5vnndxFTHx3qJTS.tvGZZCaEtNSLzKk5WCBv6nry6RxsB3O', NULL, NULL, NULL, 'super_admin', 1, NULL, '2026-06-25 05:59:06', '2026-06-25 05:59:06'),
(2, 'Admin One', 'admin1@example.com', '0987654321', '$2y$12$9tCjDZ9OLRA8qE6sRmhErumjlNuL1oxAEszyp86IccC6Ik2cy8SIe', NULL, NULL, NULL, 'admin', 1, NULL, '2026-06-25 05:59:06', '2026-06-25 05:59:06'),
(3, 'Admin Two', 'admin2@example.com', '1122334455', '$2y$12$y7Dp.f4JDVJ/nOsXP5fCxeFqCfTHHhpATFCXUGcMArKDbST3QNoke', NULL, NULL, NULL, 'manager', 1, NULL, '2026-06-25 05:59:06', '2026-06-25 05:59:06'),
(4, 'Parveen N', 'parveenn@gmail.com', '8220926999', '$2y$12$9nC6s4wmqte9nmx26JyMjuOD0n163znWsq8T1Pyir/Dryu3hDfvF6', 'profiles/1782389921_6a3d1ca1b1b35.jpg', '[\"Reading\",\"Writing\",\"Coding\",\"Music\",\"Painting\",\"Traveling\"]', '[{\"path\":\"documents\\/1782389921_6a3d1ca1b5385_7.jpg\",\"type\":\"Address Proof\",\"name\":\"7.jpg\",\"size\":14061}]', 'admin', 1, NULL, '2026-06-25 06:48:41', '2026-06-25 07:00:16');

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
(4, '2026_06_25_105359_create_admins_table', 2),
(5, '2026_06_25_111637_create_activity_logs_table', 3);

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
('9CIBR9sFWWgsxvvE82gw4HKXqlt1kpwZql0iPA00', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicm1FQ2ZpMnpnd0cyNzlXeGppQlZSZjloYlF2Q0E1NjNKUXRxR3FHbCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1782391640);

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `activity_logs_admin_id_index` (`admin_id`),
  ADD KEY `activity_logs_created_at_index` (`created_at`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
