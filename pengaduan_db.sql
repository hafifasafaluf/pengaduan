-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 10:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pengaduan_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `aspirasis`
--

CREATE TABLE `aspirasis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `lokasi` varchar(120) NOT NULL,
  `ket` text NOT NULL,
  `status` enum('Menunggu','Proses','Selesai') NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aspirasis`
--

INSERT INTO `aspirasis` (`id`, `user_id`, `kategori_id`, `lokasi`, `ket`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Ruang Kelas 10', 'Lampu kelas sering mati dan stop kontak rusak.', 'Menunggu', '2026-04-06 20:17:16', '2026-04-06 20:17:16'),
(2, 3, 3, 'c3', 'mengerjakan ukk', 'Menunggu', '2026-04-06 20:39:15', '2026-04-06 20:39:15'),
(3, 3, 2, 'c3', 'sdfgesa', 'Menunggu', '2026-04-06 20:40:52', '2026-04-06 20:40:52'),
(5, 5, 3, 'tkr', 'mobil', 'Menunggu', '2026-04-06 21:45:57', '2026-04-06 21:45:57'),
(6, 6, 1, 'anim', 'dsfadxh', 'Menunggu', '2026-04-07 00:21:10', '2026-04-07 00:21:10'),
(7, 8, 2, 'fjfdgj', 'fghfghfg', 'Proses', '2026-04-07 00:30:13', '2026-04-07 00:31:43'),
(8, 8, 2, 'fjfdgj', 'njfhj', 'Menunggu', '2026-04-07 00:52:22', '2026-04-07 00:52:22');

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
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `aspirasi_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `pesan` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Tanggapan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`id`, `aspirasi_id`, `user_id`, `pesan`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Terima kasih, aspirasi Anda akan segera kami tindak lanjuti.', 'Tanggapan', '2026-04-06 20:18:38', '2026-04-06 20:18:38'),
(2, 7, 7, 'hfgh', 'Balasan Admin', '2026-04-07 00:31:55', '2026-04-07 00:31:55');

-- --------------------------------------------------------

--
-- Table structure for table `kategoris`
--

CREATE TABLE `kategoris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategoris`
--

INSERT INTO `kategoris` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Kebersihan', 'Aspirasi terkait kebersihan lingkungan sekolah.', '2026-04-06 20:17:16', '2026-04-06 20:17:16'),
(2, 'Fasilitas', 'Masalah dan saran fasilitas ruang kelas, WC, laboratorium.', '2026-04-06 20:17:16', '2026-04-06 20:17:16'),
(3, 'Keamanan', 'Keluhan tentang keamanan sekolah dan sarana keamanan.', '2026-04-06 20:17:16', '2026-04-06 20:17:16');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_04_07_000000_create_kategoris_table', 1),
(6, '2026_04_07_000001_create_aspirasis_table', 1),
(7, '2026_04_07_000002_create_feedbacks_table', 1),
(8, '2026_04_07_000003_add_role_to_users_table', 2),
(9, '2026_04_07_000004_add_nis_kelas_to_users_table', 3),
(10, '2026_04_07_000005_make_email_nullable_on_users_table', 4);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `nis` varchar(255) NOT NULL,
  `kelas` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` enum('siswa','admin') NOT NULL DEFAULT 'siswa',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `nis`, `kelas`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Siswa Contoh', '', '', 'siswa@sekolah.test', 'siswa', NULL, '$2y$12$vTFAf33MDUu275r6z.z4JuA8s9v1VnUJp3Q3wXZDH0aEMx35y6U3.', NULL, '2026-04-06 20:17:16', '2026-04-06 20:17:16'),
(2, 'da', '', '', 'indahh@gmail.com', 'siswa', NULL, '$2y$12$.3uBtWtAtjEvx7aPCi0Q8e6gS/YRrvQ9zPIuvNamW279VkS30iH4S', NULL, '2026-04-06 20:20:48', '2026-04-06 20:20:48'),
(3, 'dap', '', '', 'dapa@gmail.com', 'siswa', NULL, '$2y$12$FsO6joIgNF3hcu7183Q7yekLIkSysZxU6l1ERrbcQq4JgK1pym.Nq', NULL, '2026-04-06 20:23:20', '2026-04-06 20:23:20'),
(4, 'Admin Sekolah', '', '', 'admin@sekolah.test', 'admin', NULL, '$2y$12$XObC9MwhROgLljuNzGvZpe8f2z5rh95BGWlDLR5CFMkpw1oxgul7O', NULL, '2026-04-06 20:37:22', '2026-04-06 20:37:22'),
(5, 'tosca', '', '', 'erliando@gmail.com', 'siswa', NULL, '$2y$12$qlkF6sQeNnSC/26PlSemyeaS47hV6OtcNtkS.rjU780.WQyc/SKD2', NULL, '2026-04-06 20:42:30', '2026-04-06 20:42:30'),
(6, 'erliando', '2442004', '13', NULL, 'siswa', NULL, '$2y$12$l4Xu24o40TMzprH.uA0ucePnX/RuMdv7L5jwg9qROw8nsnBIuFiLy', NULL, '2026-04-07 00:12:30', '2026-04-07 00:12:30'),
(7, 'Admin Sekolah', 'admin', 'Admin', NULL, 'admin', NULL, '$2y$12$Y3HCK2s2LlhRpqtzXsV18O0n77DUBfDA7ZwpNSO4j4nwQJW/FAbXm', NULL, '2026-04-07 00:23:28', '2026-04-07 00:23:28'),
(8, 'safa', '182004', '11', NULL, 'siswa', NULL, '$2y$12$WjYtJjYTlUOoVMFoSiA8pOn/Opvs79mnNPh8VKrHfObPqFx/Di2Ne', NULL, '2026-04-07 00:29:45', '2026-04-07 00:29:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aspirasis`
--
ALTER TABLE `aspirasis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `aspirasis_user_id_foreign` (`user_id`),
  ADD KEY `aspirasis_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `feedbacks_aspirasi_id_foreign` (`aspirasi_id`),
  ADD KEY `feedbacks_user_id_foreign` (`user_id`);

--
-- Indexes for table `kategoris`
--
ALTER TABLE `kategoris`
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
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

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
-- AUTO_INCREMENT for table `aspirasis`
--
ALTER TABLE `aspirasis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategoris`
--
ALTER TABLE `kategoris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aspirasis`
--
ALTER TABLE `aspirasis`
  ADD CONSTRAINT `aspirasis_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategoris` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aspirasis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD CONSTRAINT `feedbacks_aspirasi_id_foreign` FOREIGN KEY (`aspirasi_id`) REFERENCES `aspirasis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
