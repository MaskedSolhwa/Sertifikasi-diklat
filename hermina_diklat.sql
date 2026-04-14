-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 14, 2026 at 06:05 AM
-- Server version: 8.0.30
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hermina_diklat`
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
-- Table structure for table `certifications`
--

CREATE TABLE `certifications` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `certification_type_id` bigint UNSIGNED NOT NULL,
  `issue_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `cert_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `uploaded_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certifications`
--

INSERT INTO `certifications` (`id`, `user_id`, `certification_type_id`, `issue_date`, `expiry_date`, `cert_number`, `file_path`, `file_name`, `notes`, `uploaded_by`, `created_at`, `updated_at`) VALUES
(5, 3, 1, '2024-04-01', '2025-04-01', 'BHD-2024-003', NULL, NULL, NULL, 1, '2026-04-14 00:19:04', '2026-04-14 00:19:04');

-- --------------------------------------------------------

--
-- Table structure for table `certification_types`
--

CREATE TABLE `certification_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `validity_years` tinyint UNSIGNED NOT NULL DEFAULT '3',
  `is_mandatory` tinyint(1) NOT NULL DEFAULT '1',
  `applicable_departments` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certification_types`
--

INSERT INTO `certification_types` (`id`, `name`, `description`, `validity_years`, `is_mandatory`, `applicable_departments`, `created_at`, `updated_at`) VALUES
(1, 'BHD (Bantuan Hidup Dasar)', 'Pelatihan resusitasi jantung paru dasar', 1, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(2, 'ACLS (Advanced Cardiac Life Support)', 'Penanganan kegawatan jantung lanjutan', 2, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(3, 'BTCLS (Basic Trauma and Cardiac Life Support)', 'Penanganan trauma dan kegawatan jantung dasar', 2, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(4, 'STR (Surat Tanda Registrasi)', 'Surat tanda registrasi profesi', 5, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(5, 'SIP (Surat Izin Praktik)', 'Surat izin praktik dokter/perawat', 3, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(6, 'Sertifikasi PPGDON', 'Pertolongan Pertama Gawat Darurat Obstetri Neonatus', 2, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(7, 'Sertifikasi Dialisis', 'Kompetensi hemodialisis', 3, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(8, 'Manajemen Nyeri', 'Sertifikasi pengelolaan nyeri', 2, 0, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(9, 'Pelatihan K3RS', 'Keselamatan dan Kesehatan Kerja Rumah Sakit', 2, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(10, 'Kompetensi Farmasi Klinik', 'Sertifikasi farmasi klinik lanjutan', 3, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(11, 'Radiologi Proteksi Radiasi', 'Sertifikasi proteksi radiasi', 3, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(12, 'Pelatihan Analis Klinik', 'Kompetensi analis laboratorium klinik', 3, 1, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `code`, `created_at`, `updated_at`) VALUES
(1, 'Farmasi', 'FARM', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(2, 'Instalasi Gawat Darurat', 'IGD', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(3, 'Intensive Care Unit', 'ICU', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(4, 'Rawat Inap', 'RANAP', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(5, 'Rawat Jalan', 'RALAN', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(6, 'Radiologi', 'RAD', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(7, 'Laboratorium', 'LAB', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(8, 'Bedah', 'BEDAH', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(9, 'Kebidanan', 'KEB', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(10, 'Human Resources Development', 'HRD', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(11, 'Manajemen', 'MGT', '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(12, 'Gizi', 'GIZI', '2026-04-14 00:19:04', '2026-04-14 00:19:04');

-- --------------------------------------------------------

--
-- Table structure for table `hrd_notification_contacts`
--

CREATE TABLE `hrd_notification_contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_notifications` tinyint(1) DEFAULT '1',
  `sms_notifications` tinyint(1) DEFAULT '0',
  `whatsapp_notifications` tinyint(1) DEFAULT '0',
  `notify_h180` tinyint(1) DEFAULT '1',
  `notify_h90` tinyint(1) DEFAULT '1',
  `notify_h30` tinyint(1) DEFAULT '1',
  `notify_expired` tinyint(1) DEFAULT '1',
  `notify_new_upload` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hrd_notification_contacts`
--

INSERT INTO `hrd_notification_contacts` (`id`, `user_id`, `phone`, `whatsapp`, `email_notifications`, `sms_notifications`, `whatsapp_notifications`, `notify_h180`, `notify_h90`, `notify_h30`, `notify_expired`, `notify_new_upload`, `created_at`, `updated_at`) VALUES
(1, 1, '081234567890', '081234567890', 1, 0, 1, 1, 1, 1, 1, 1, '2026-04-14 00:19:05', '2026-04-14 00:19:05');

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
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `certification_id` bigint UNSIGNED NOT NULL,
  `type` enum('h180','h90','h30','kadaluarsa','baru') COLLATE utf8mb4_unicode_ci NOT NULL,
  `channel` enum('email','sms','whatsapp') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'email',
  `recipient` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('sent','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sent',
  `error_message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `training_history`
--

CREATE TABLE `training_history` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `training_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organizer` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `level` enum('dasar','menengah','lanjutan','spesialis') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dasar',
  `type` enum('wajib','opsional') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'wajib',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `duration_hours` int DEFAULT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `training_history`
--

INSERT INTO `training_history` (`id`, `user_id`, `training_name`, `organizer`, `level`, `type`, `start_date`, `end_date`, `duration_hours`, `location`, `certificate_number`, `notes`, `created_at`, `updated_at`) VALUES
(3, 3, 'BTCLS Training', 'PPNI Pusat', 'menengah', 'wajib', '2020-07-15', '2020-07-19', 40, 'Jakarta', NULL, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04'),
(4, 3, 'Manajemen Triase IGD', 'RSHS Bandung', 'menengah', 'wajib', '2022-03-01', '2022-03-03', 24, 'Bandung', NULL, NULL, '2026-04-14 00:19:04', '2026-04-14 00:19:04');

-- --------------------------------------------------------

--
-- Table structure for table `upload_logs`
--

CREATE TABLE `upload_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `uploaded_by` bigint UNSIGNED NOT NULL,
  `upload_type` enum('single','bulk') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'single',
  `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_count` int DEFAULT '1',
  `status` enum('success','partial','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'success',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `upload_logs`
--

INSERT INTO `upload_logs` (`id`, `uploaded_by`, `upload_type`, `original_filename`, `record_count`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'single', NULL, 1, 'success', NULL, '2026-04-13 22:17:09', '2026-04-13 22:17:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('hrd_admin','karyawan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'karyawan',
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department_id` bigint UNSIGNED DEFAULT NULL,
  `position` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `status` enum('aktif','resign','cuti') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `department_id`, `position`, `nip`, `join_date`, `status`, `avatar`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin HRD', 'hrd@hermina-ciputat.com', NULL, '$2y$12$thgZm4nYkERgD9zd98VII.yNQ.u2gnIqNdNQfhBI3GoRMrFyh21OG', 'hrd_admin', '081234567890', 10, 'HRD Manager', 'HRD-001', '2018-01-01', 'aktif', NULL, NULL, '2026-04-14 00:19:04', '2026-04-14 00:34:49'),
(3, 'Ns. Budi Santoso', 'budi.santoso@hermina-ciputat.com', NULL, '$2y$12$thgZm4nYkERgD9zd98VII.yNQ.u2gnIqNdNQfhBI3GoRMrFyh21OG', 'karyawan', '081312345678', 2, 'Perawat IGD', 'IGD-001', '2020-06-01', 'aktif', NULL, NULL, '2026-04-14 00:19:04', '2026-04-14 00:34:49');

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
-- Indexes for table `certifications`
--
ALTER TABLE `certifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `certifications_user_id_idx` (`user_id`),
  ADD KEY `certifications_type_id_idx` (`certification_type_id`),
  ADD KEY `certifications_expiry_date_idx` (`expiry_date`);

--
-- Indexes for table `certification_types`
--
ALTER TABLE `certification_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departments_code_unique` (`code`);

--
-- Indexes for table `hrd_notification_contacts`
--
ALTER TABLE `hrd_notification_contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hrd_contacts_user_id_unique` (`user_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notif_user_id` (`user_id`),
  ADD KEY `notif_cert_id` (`certification_id`);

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
-- Indexes for table `training_history`
--
ALTER TABLE `training_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `training_history_user_id_foreign` (`user_id`);

--
-- Indexes for table `upload_logs`
--
ALTER TABLE `upload_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `upload_logs_by` (`uploaded_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nip_unique` (`nip`),
  ADD KEY `users_department_id_foreign` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `certifications`
--
ALTER TABLE `certifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `certification_types`
--
ALTER TABLE `certification_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `hrd_notification_contacts`
--
ALTER TABLE `hrd_notification_contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_history`
--
ALTER TABLE `training_history`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `upload_logs`
--
ALTER TABLE `upload_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `certifications`
--
ALTER TABLE `certifications`
  ADD CONSTRAINT `certifications_type_id_foreign` FOREIGN KEY (`certification_type_id`) REFERENCES `certification_types` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hrd_notification_contacts`
--
ALTER TABLE `hrd_notification_contacts`
  ADD CONSTRAINT `hrd_contacts_user_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD CONSTRAINT `notif_cert_foreign` FOREIGN KEY (`certification_id`) REFERENCES `certifications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notif_user_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `training_history`
--
ALTER TABLE `training_history`
  ADD CONSTRAINT `training_history_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `upload_logs`
--
ALTER TABLE `upload_logs`
  ADD CONSTRAINT `upload_logs_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
