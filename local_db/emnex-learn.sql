-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 01:17 PM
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
-- Database: `emnex-learn`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_configurations`
--

CREATE TABLE `academic_configurations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `structure` varchar(20) NOT NULL DEFAULT 'exam',
  `subject_label` varchar(40) NOT NULL DEFAULT 'Subject',
  `programme_label` varchar(40) NOT NULL DEFAULT 'Programme',
  `level_label` varchar(40) NOT NULL DEFAULT 'Level',
  `period_label` varchar(40) NOT NULL DEFAULT 'Semester',
  `components` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`components`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_configurations`
--

INSERT INTO `academic_configurations` (`id`, `tenant_id`, `created_at`, `updated_at`, `structure`, `subject_label`, `programme_label`, `level_label`, `period_label`, `components`) VALUES
(1, 1, '2026-12-10 09:54:55', '2026-12-10 09:55:06', 'exam', 'Subject', 'Programme', 'Level', 'Semester', '[\"departments\",\"programmes\",\"academic_levels\",\"academic_sessions\",\"curriculum\"]');

-- --------------------------------------------------------

--
-- Table structure for table `academic_levels`
--

CREATE TABLE `academic_levels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_levels`
--

INSERT INTO `academic_levels` (`id`, `tenant_id`, `created_at`, `updated_at`, `code`, `name`, `status`) VALUES
(1, 1, '2026-12-10 07:32:15', '2026-12-10 07:32:15', '100', '100', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `academic_periods`
--

CREATE TABLE `academic_periods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `academic_session_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `starts_on` date NOT NULL,
  `ends_on` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `academic_sessions`
--

CREATE TABLE `academic_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `starts_on` date NOT NULL,
  `ends_on` date NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_sessions`
--

INSERT INTO `academic_sessions` (`id`, `tenant_id`, `name`, `starts_on`, `ends_on`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, '2026/2027', '2026-12-01', '2027-03-31', 'active', '2026-12-10 07:50:40', '2026-12-10 07:50:40');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `actor_membership_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `module` varchar(80) NOT NULL DEFAULT 'legacy',
  `description` text DEFAULT NULL,
  `request_id` char(36) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `outcome` varchar(20) NOT NULL DEFAULT 'success'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `tenant_id`, `actor_membership_id`, `action`, `subject_type`, `subject_id`, `metadata`, `ip_address`, `created_at`, `updated_at`, `module`, `description`, `request_id`, `user_agent`, `outcome`) VALUES
(1, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:32:50', '2026-12-09 13:32:50', 'cbt.question_bank', 'Question taxonomy saved', '072256aa-4a35-4d6b-ab18-6eaa6cdcb0b7', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(2, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"topics\",\"id\":1},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:33:07', '2026-12-09 13:33:07', 'cbt.question_bank', 'Question taxonomy saved', '8bfa5523-dd1d-47a2-9ddb-ff649f8320a8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(3, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"topics\",\"id\":2},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:33:16', '2026-12-09 13:33:16', 'cbt.question_bank', 'Question taxonomy saved', '3fea14e3-a258-4685-82a2-2efcb3bfb3f8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(4, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"topics\",\"id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:33:25', '2026-12-09 13:33:25', 'cbt.question_bank', 'Question taxonomy saved', '64874e3f-343c-4ebe-974f-7c4ba425ae8c', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(5, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"topics\",\"id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:33:36', '2026-12-09 13:33:36', 'cbt.question_bank', 'Question taxonomy saved', 'e70345a3-231a-4149-b918-77e63dfc81d5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(6, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"topics\",\"id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:33:50', '2026-12-09 13:33:50', 'cbt.question_bank', 'Question taxonomy saved', '94df0eff-7778-4b6f-b32a-ef9b08558524', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(7, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"banks\",\"id\":1},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:34:09', '2026-12-09 13:34:09', 'cbt.question_bank', 'Question taxonomy saved', 'b3be6706-22d1-4294-ac06-32b4b5b7a720', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(8, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":1,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(9, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":2,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(10, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":3,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(11, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":4,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(12, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":5,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(13, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":6,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(14, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":7,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(15, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":8,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(16, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":9,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(17, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":10,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(18, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":11,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(19, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":12,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(20, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":13,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(21, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":14,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(22, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":15,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(23, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":16,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(24, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":17,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(25, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":18,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(26, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":19,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(27, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"question_id\":20,\"version\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question version saved', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(28, 1, 1, 'imported', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"count\":20},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:35:05', '2026-12-09 13:35:05', 'cbt.question_bank', 'Question batch imported', '1aa8ef9f-59f9-4a17-8a2c-926edde33ae6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(29, 1, 1, 'repository_lock', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":1,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:50:31', '2026-12-09 13:50:31', 'cbt.question_bank', 'Question repository operation', 'a9e97d38-49af-4cdf-b52a-8491f0ba9940', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(30, 1, 1, 'repository_unlock', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":1,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:51:50', '2026-12-09 13:51:50', 'cbt.question_bank', 'Question repository operation', '6d5256bc-308c-4a10-a8b9-2854f80f7149', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(31, 1, 1, 'repository_mode', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":1,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-09 13:53:47', '2026-12-09 13:53:47', 'cbt.question_bank', 'Question repository operation', '3e929495-44ac-4315-b1d9-f26864fec9df', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(32, 2, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":2}', '127.0.0.1', '2026-12-09 14:12:21', '2026-12-09 14:12:21', 'oversight', '[Platform support] Platform support accessed organisation module', 'cd440d67-92c9-42a0-ad80-dc0f78f3aff8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(33, 1, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '127.0.0.1', '2026-12-09 14:12:35', '2026-12-09 14:12:35', 'oversight', '[Platform support] Platform support accessed organisation module', '0d8382a3-7f82-4c71-9072-a934883dcbce', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(34, 1, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '127.0.0.1', '2026-12-09 14:12:49', '2026-12-09 14:12:49', 'oversight', '[Platform support] Platform support accessed organisation module', '3567991f-5b63-4fbf-94c5-462bea2b60a7', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(35, 1, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '127.0.0.1', '2026-12-09 14:13:01', '2026-12-09 14:13:01', 'oversight', '[Platform support] Platform support accessed organisation module', '74b156d2-ee25-4812-9eb2-934ef1983941', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(36, 1, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '127.0.0.1', '2026-12-09 14:13:06', '2026-12-09 14:13:06', 'oversight', '[Platform support] Platform support accessed organisation module', '05de534d-d9e9-40a2-ba0c-9653e789ded1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(37, 1, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '127.0.0.1', '2026-12-09 14:13:18', '2026-12-09 14:13:18', 'oversight', '[Platform support] Platform support accessed organisation module', '0c0415e5-64c3-43ec-a8be-12e1ebca1ddd', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(38, 1, NULL, 'operational_view', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '127.0.0.1', '2026-12-09 14:25:37', '2026-12-09 14:25:37', 'oversight', '[Platform support] Platform support accessed organisation module', '9b6ee59e-e81c-4eb3-a802-a30973e4c39a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(39, 1, 1, 'group_created', 'candidate_groups', 1, '{\"subject_type\":\"candidate_groups\",\"subject_id\":1,\"old\":[],\"new\":{\"name\":\"Batch1-Stream1\",\"code\":\"B1S1\",\"description\":\"2026-December batch\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 06:19:52', '2026-12-10 06:19:52', 'cbt.candidates', 'Candidate group created', '91f235fd-b8a4-48da-ae69-2802dd8455bd', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(40, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"programmes\",\"id\":1,\"code\":\"Cosc211\",\"name\":\"Digital and Logic Design\",\"status\":\"active\",\"department_id\":null},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 06:37:14', '2026-12-10 06:37:14', 'academic', 'Academic record saved', '0f7eab2d-164e-4a0a-81b8-64ecc745b99f', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(41, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"departments\",\"id\":1,\"code\":\"CSC\",\"name\":\"Computer Science\",\"status\":\"active\",\"faculty_id\":null},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:31:52', '2026-12-10 07:31:52', 'academic', 'Academic record saved', '3ade9cb6-9b99-4a33-88d9-8cf8eb146b54', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(42, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"programmes\",\"id\":2,\"code\":\"CSC\",\"name\":\"Computer Science\",\"status\":\"active\",\"department_id\":\"1\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:32:04', '2026-12-10 07:32:04', 'academic', 'Academic record saved', '9d516b95-9c79-4395-a8ab-8f00ac606950', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(43, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"academic_levels\",\"id\":1,\"code\":\"100\",\"name\":\"100\",\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:32:15', '2026-12-10 07:32:15', 'academic', 'Academic record saved', '4cd140c0-bed9-42b1-8908-08f1da41d276', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(44, 1, 1, 'created', 'candidate_profiles', 1, '{\"subject_type\":\"candidate_profiles\",\"subject_id\":1,\"old\":[],\"new\":{\"candidate_number\":\"EDTEST001\",\"membership_id\":3,\"groups\":[1]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:49:31', '2026-12-10 07:49:31', 'cbt.candidates', 'Candidate imported', '3e7711c4-565c-4696-8978-352c9f708184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(45, 1, 1, 'created', 'candidate_profiles', 2, '{\"subject_type\":\"candidate_profiles\",\"subject_id\":2,\"old\":[],\"new\":{\"candidate_number\":\"EDTEST002\",\"membership_id\":4,\"groups\":[1]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:49:32', '2026-12-10 07:49:32', 'cbt.candidates', 'Candidate imported', '3e7711c4-565c-4696-8978-352c9f708184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(46, 1, 1, 'created', 'candidate_profiles', 3, '{\"subject_type\":\"candidate_profiles\",\"subject_id\":3,\"old\":[],\"new\":{\"candidate_number\":\"EDTEST003\",\"membership_id\":5,\"groups\":[1]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:49:32', '2026-12-10 07:49:32', 'cbt.candidates', 'Candidate imported', '3e7711c4-565c-4696-8978-352c9f708184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(47, 1, 1, 'created', 'candidate_profiles', 4, '{\"subject_type\":\"candidate_profiles\",\"subject_id\":4,\"old\":[],\"new\":{\"candidate_number\":\"EDTEST004\",\"membership_id\":6,\"groups\":[1]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:49:32', '2026-12-10 07:49:32', 'cbt.candidates', 'Candidate imported', '3e7711c4-565c-4696-8978-352c9f708184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(48, 1, 1, 'created', 'candidate_profiles', 5, '{\"subject_type\":\"candidate_profiles\",\"subject_id\":5,\"old\":[],\"new\":{\"candidate_number\":\"EDTEST005\",\"membership_id\":7,\"groups\":[1]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:49:33', '2026-12-10 07:49:33', 'cbt.candidates', 'Candidate imported', '3e7711c4-565c-4696-8978-352c9f708184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(49, 1, 1, 'imported', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"imported\":5,\"rejected\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:49:33', '2026-12-10 07:49:33', 'cbt.candidates', 'Candidate bulk import completed', '3e7711c4-565c-4696-8978-352c9f708184', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(50, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"academic_sessions\",\"id\":1,\"name\":\"2026\\/2027\",\"starts_on\":\"2026-12-01\",\"ends_on\":\"2027-03-31\",\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 07:50:40', '2026-12-10 07:50:40', 'academic', 'Academic record saved', 'c9dd28d8-6b4a-41c2-b315-28f3d79ae2ae', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(51, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"candidate_academic_enrolments\",\"id\":1,\"candidate_profile_id\":1,\"programme_id\":2,\"level_id\":1,\"academic_session_id\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 08:21:37', '2026-12-10 08:21:37', 'academic', 'Academic record saved', '97c0dd15-f274-446b-b564-e5faafd44b3b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(52, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"candidate_academic_enrolments\",\"id\":2,\"candidate_profile_id\":2,\"programme_id\":2,\"level_id\":1,\"academic_session_id\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 08:21:37', '2026-12-10 08:21:37', 'academic', 'Academic record saved', '97c0dd15-f274-446b-b564-e5faafd44b3b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(53, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"candidate_academic_enrolments\",\"id\":3,\"candidate_profile_id\":3,\"programme_id\":2,\"level_id\":1,\"academic_session_id\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 08:21:37', '2026-12-10 08:21:37', 'academic', 'Academic record saved', '97c0dd15-f274-446b-b564-e5faafd44b3b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(54, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"candidate_academic_enrolments\",\"id\":4,\"candidate_profile_id\":4,\"programme_id\":2,\"level_id\":1,\"academic_session_id\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 08:21:38', '2026-12-10 08:21:38', 'academic', 'Academic record saved', '97c0dd15-f274-446b-b564-e5faafd44b3b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(55, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"candidate_academic_enrolments\",\"id\":5,\"candidate_profile_id\":5,\"programme_id\":2,\"level_id\":1,\"academic_session_id\":1,\"status\":\"active\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 08:21:38', '2026-12-10 08:21:38', 'academic', 'Academic record saved', '97c0dd15-f274-446b-b564-e5faafd44b3b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(56, 1, 1, 'created', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"table\":\"academic_configurations\",\"id\":1,\"structure\":\"exam\",\"subject_label\":\"Subject\",\"programme_label\":\"Programme\",\"level_label\":\"Level\",\"period_label\":\"Semester\",\"components\":\"[\\\"departments\\\",\\\"programmes\\\",\\\"academic_levels\\\",\\\"academic_sessions\\\",\\\"academic_periods\\\",\\\"curriculum\\\"]\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 09:54:55', '2026-12-10 09:54:55', 'academic', 'Academic record saved', 'fa664d1f-4445-401b-bf13-059a01a0df42', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(57, 1, 1, 'updated', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"structure\":\"exam\",\"subject_label\":\"Subject\",\"programme_label\":\"Programme\",\"level_label\":\"Level\",\"period_label\":\"Semester\",\"components\":\"[\\\"departments\\\",\\\"programmes\\\",\\\"academic_levels\\\",\\\"academic_sessions\\\",\\\"academic_periods\\\",\\\"curriculum\\\"]\"},\"new\":{\"table\":\"academic_configurations\",\"id\":1,\"structure\":\"exam\",\"subject_label\":\"Subject\",\"programme_label\":\"Programme\",\"level_label\":\"Level\",\"period_label\":\"Semester\",\"components\":\"[\\\"departments\\\",\\\"programmes\\\",\\\"academic_levels\\\",\\\"academic_sessions\\\",\\\"curriculum\\\"]\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 09:55:06', '2026-12-10 09:55:06', 'academic', 'Academic record saved', 'f61967d4-f5b5-44b8-9451-9ed868090088', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(58, 1, 1, 'saved', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":1},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 09:57:32', '2026-12-10 09:57:32', 'examinations', 'Examination saved', 'e8c468dc-2ae1-4ea5-aef0-88b6fda1ecd9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(59, 1, 1, 'saved', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":2,\"assigned\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:33:37', '2026-12-10 12:33:37', 'practice_tests', 'Practice test saved', 'dd95e984-9127-4263-a853-0f97e232953d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(60, 1, 1, 'saved', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":3,\"assigned\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:34:45', '2026-12-10 12:34:45', 'practice_tests', 'Practice test saved', '595f532a-646a-4db9-bc77-c19b1871b7a2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(61, 1, 1, 'repository_lock', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":20,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:48:08', '2026-12-10 12:48:08', 'cbt.question_bank', 'Question repository operation', '063a6add-df32-4d50-9c98-1f9f7c97c0bd', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(62, 1, 1, 'repository_lock', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":20,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:50:10', '2026-12-10 12:50:10', 'cbt.question_bank', 'Question repository operation', 'a781181f-6e33-4ca7-ae2b-a7544f06a23d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(63, 1, 1, 'repository_mode', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":20,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:51:50', '2026-12-10 12:51:50', 'cbt.question_bank', 'Question repository operation', '48a60236-2a45-4f5c-8f63-3ba69c7837fe', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(64, 1, 1, 'publish', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:52:14', '2026-12-10 12:52:14', 'practice_tests', 'Practice test publish', '58c14a09-6e9b-4486-a32e-1a4e7a82ac66', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(65, 1, 1, 'publish', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":2},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 12:52:22', '2026-12-10 12:52:22', 'practice_tests', 'Practice test publish', '102a4962-7f4a-44a5-b0e6-b7197f859768', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(66, 1, 1, 'saved', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 13:17:36', '2026-12-10 13:17:36', 'examinations', 'Examination saved', '1e476f1d-2ea1-4dfd-bba0-b463a022f818', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(67, 1, 1, 'section_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 13:18:08', '2026-12-10 13:18:08', 'examinations', 'Examination section_added', 'be5a445c-778a-42d4-8252-919e62a204ba', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(68, 1, 1, 'disable', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 13:19:39', '2026-12-10 13:19:39', 'practice_tests', 'Practice test disable', '8fe23d88-79ab-43ea-8df6-44eca68510a1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(69, 1, 1, 'enable', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-10 13:19:56', '2026-12-10 13:19:56', 'practice_tests', 'Practice test enable', '5fcfd79d-ca3c-4c68-9494-a59ca75cdcf5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(70, 1, 1, 'repository_mode', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"kind\":\"subjects\",\"id\":1,\"changed\":1,\"skipped\":0},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 05:54:37', '2026-12-11 05:54:37', 'cbt.question_bank', 'Question repository operation', '83230c9f-2bfc-49a7-afeb-cc5d80ed2850', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(71, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:07:46', '2026-12-11 06:07:46', 'examinations', 'Examination question_added', '5c2ee601-0d3e-463a-beda-bacd9d2aece0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(72, 1, 1, 'selection_removed', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:09:13', '2026-12-11 06:09:13', 'examinations', 'Examination selection_removed', '4f6356db-3bd6-4aad-8071-fb8de17f9af7', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(73, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:28:09', '2026-12-11 06:28:09', 'examinations', 'Examination question_added', '3057a746-fd23-40e4-b496-4e2f64fb1d11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(74, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:28:09', '2026-12-11 06:28:09', 'examinations', 'Examination question_added', '3057a746-fd23-40e4-b496-4e2f64fb1d11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(75, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:28:09', '2026-12-11 06:28:09', 'examinations', 'Examination question_added', '3057a746-fd23-40e4-b496-4e2f64fb1d11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(76, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:28:09', '2026-12-11 06:28:09', 'examinations', 'Examination question_added', '3057a746-fd23-40e4-b496-4e2f64fb1d11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(77, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:28:09', '2026-12-11 06:28:09', 'examinations', 'Examination question_added', '3057a746-fd23-40e4-b496-4e2f64fb1d11', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(78, 1, 1, 'marks_updated', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4,\"section_id\":3,\"kind\":\"manual\",\"count\":1,\"allocations\":[{\"id\":2,\"previous_marks\":\"1.0000\",\"previous_negative_marks\":null,\"marks\":\"2.0000\",\"negative_marks\":null}]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:29:05', '2026-12-11 06:29:05', 'examinations', 'Examination marks_updated', 'c740681e-80d3-414a-a262-08efea9a1a25', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(79, 1, 1, 'marks_updated', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4,\"section_id\":3,\"kind\":\"manual\",\"count\":1,\"allocations\":[{\"id\":3,\"previous_marks\":\"1.0000\",\"previous_negative_marks\":null,\"marks\":\"2.0000\",\"negative_marks\":null}]},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:29:31', '2026-12-11 06:29:31', 'examinations', 'Examination marks_updated', 'bd21568d-bcf5-499a-8222-faf7d6e4ed27', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(80, 1, 1, 'schedule_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:34:01', '2026-12-11 06:34:01', 'examinations', 'Examination schedule_added', 'c2d16871-b053-4c65-a72d-032ed7a63b38', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(81, 1, 1, 'assigned', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4,\"count\":5,\"schedule_id\":1},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:34:55', '2026-12-11 06:34:55', 'examinations', 'Examination assigned', '2d002913-15c7-4fd2-9cd2-295c996921df', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(82, 1, 1, 'published', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":4,\"question_count\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:35:10', '2026-12-11 06:35:10', 'examinations', 'Examination published', '5cfe6886-608e-4f79-af0e-b7912a9430b6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(83, 1, 1, 'administrative_password_reset', 'users', 8, '{\"subject_type\":\"users\",\"subject_id\":8,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:41:22', '2026-12-11 06:41:22', 'authentication', 'Administrator generated a temporary password', '2981ba00-3d26-4168-a1cc-25c717cd3339', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(84, 1, 1, 'administrative_password_reset', 'users', 8, '{\"subject_type\":\"users\",\"subject_id\":8,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:50:03', '2026-12-11 06:50:03', 'authentication', 'Administrator generated a temporary password', 'd2a440b2-104e-4420-b922-a19a2b0cfe68', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(85, 1, 1, 'administrative_password_reset', 'users', 8, '{\"subject_type\":\"users\",\"subject_id\":8,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 06:51:19', '2026-12-11 06:51:19', 'authentication', 'Administrator generated a temporary password', 'ccfddf78-973c-44ed-b3f9-5de2509b9f49', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(86, 1, 1, 'schedule_rescheduled', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"examination_id\":4,\"schedule_id\":1,\"opens_at\":\"2026-12-11 07:28:00\",\"closes_at\":\"2026-12-11 08:33:00\"},\"new\":{\"examination_id\":4,\"schedule_id\":1,\"reason\":\"Network issues delayed the exam from commencing at the scheduled time\",\"existing_attempts_preserved\":true,\"opens_at\":\"2026-12-11 07:28:00\",\"closes_at\":\"2026-12-11 11:00:00\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 08:48:38', '2026-12-11 08:48:38', 'examinations', 'Examination schedule rescheduled', '3e99eca6-fbe8-4a5f-9557-be23e0366d4e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(87, 1, 7, 'started', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":1,\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 08:49:21', '2026-12-11 08:49:21', 'candidate_assessments', 'Candidate started examination', '39404900-9227-4b03-a640-cf6cd2083fba', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(88, 1, 7, 'started', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":2,\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 09:03:08', '2026-12-11 09:03:08', 'candidate_assessments', 'Candidate started examination', 'ed0cc2d1-8225-4821-a705-8c5c9eccd80a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(89, 1, 7, 'submitted', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":2},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 09:04:09', '2026-12-11 09:04:09', 'candidate_assessments', 'Candidate submitted examination', '9ad563d0-3093-4d79-a158-b0f6d42c962b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(90, 1, 1, 'visibility_changed', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"examination_id\":4,\"policy\":{\"immediate\":false,\"breakdown\":true,\"review\":false}},\"new\":{\"examination_id\":4,\"policy\":{\"immediate\":true,\"breakdown\":true,\"review\":true},\"affected_results\":2,\"reason\":\"Decision made by management\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 09:37:08', '2026-12-11 09:37:08', 'assessment_results', 'Assessment result visibility changed', 'aa218533-9795-404b-8309-b0c5dcda1f73', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(91, 1, 1, 'visibility_changed', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"examination_id\":4,\"policy\":{\"immediate\":true,\"breakdown\":true,\"review\":true}},\"new\":{\"examination_id\":4,\"policy\":{\"immediate\":false,\"breakdown\":true,\"review\":false},\"affected_results\":2,\"reason\":\"Decision by the management\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 09:39:05', '2026-12-11 09:39:05', 'assessment_results', 'Assessment result visibility changed', '974af103-8f5c-4a1b-b93f-5879c668bd3e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(92, 1, 1, 'visibility_changed', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"examination_id\":2,\"policy\":{\"immediate\":false,\"breakdown\":true,\"review\":false}},\"new\":{\"examination_id\":2,\"policy\":{\"immediate\":true,\"breakdown\":true,\"review\":false},\"affected_results\":0,\"reason\":\"Management Decision\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 10:05:48', '2026-12-11 10:05:48', 'assessment_results', 'Assessment result visibility changed', '3aa96fd4-61a4-4568-8cd5-9cd1aa39c2dc', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(93, 1, 7, 'started', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":3,\"examination_id\":2},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 10:06:18', '2026-12-11 10:06:18', 'candidate_assessments', 'Candidate started examination', 'd6c738b8-1c67-47b3-aede-39ad19471feb', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(94, 1, 7, 'submitted', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 10:08:26', '2026-12-11 10:08:26', 'candidate_assessments', 'Candidate submitted examination', '3ef378f5-f77e-40de-92c4-8caab156f251', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(95, 1, 1, 'document_logo_changed', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"has_logo\":false},\"new\":{\"has_logo\":true},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 10:57:19', '2026-12-11 10:57:19', 'branding', 'Institution document logo updated', 'f8d1367e-d53d-4180-97b8-845eaebfe627', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(96, 1, 7, 'started', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":4,\"examination_id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-11 11:19:48', '2026-12-11 11:19:48', 'candidate_assessments', 'Candidate started examination', '26dc88f8-5daf-4716-8516-0cf07cd04168', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(97, 1, 7, 'started', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":5,\"examination_id\":3},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 09:01:35', '2026-12-12 09:01:35', 'candidate_assessments', 'Candidate started examination', '357ca35c-86b1-453d-88c9-7736945cd5db', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(98, 1, 7, 'submitted', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 09:12:20', '2026-12-12 09:12:20', 'candidate_assessments', 'Candidate submitted examination', 'ea26f32f-680c-417c-ba19-66edfa1a9dda', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(99, 1, 1, 'administrative_password_reset', 'users', 7, '{\"subject_type\":\"users\",\"subject_id\":7,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 09:32:57', '2026-12-12 09:32:57', 'authentication', 'Administrator generated a temporary password', '29615560-b675-4f7e-a023-3e5d8f061c1a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(100, 1, 1, 'schedule_rescheduled', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"examination_id\":4,\"schedule_id\":1,\"opens_at\":\"2026-12-11 07:28:00\",\"closes_at\":\"2026-12-11 11:00:00\"},\"new\":{\"examination_id\":4,\"schedule_id\":1,\"reason\":\"Technical issues\",\"existing_attempts_preserved\":true,\"opens_at\":\"2026-12-11 07:28:00\",\"closes_at\":\"2026-12-13 16:00:00\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 09:35:50', '2026-12-12 09:35:50', 'examinations', 'Examination schedule rescheduled', '46603917-a763-467b-a375-68be043641cc', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(101, 1, 6, 'started', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"attempt_id\":6,\"examination_id\":4},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 09:36:01', '2026-12-12 09:36:01', 'candidate_assessments', 'Candidate started examination', 'ab171947-fe68-42a3-822f-d3101c0a5481', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(102, 1, 1, 'submit', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":{\"status\":\"in_progress\"},\"new\":{\"attempt_id\":6,\"examination_id\":4,\"reason\":\"flout istructions\",\"old_expiry\":\"2026-12-12 10:41:01\",\"new_expiry\":\"2026-12-12 10:41:01\",\"status\":\"submitted\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 09:38:00', '2026-12-12 09:38:00', 'exam_monitoring', 'Invigilator action: submit', 'bf61c60a-d907-40b0-b69b-01e45dc81c23', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success');
INSERT INTO `activity_logs` (`id`, `tenant_id`, `actor_membership_id`, `action`, `subject_type`, `subject_id`, `metadata`, `ip_address`, `created_at`, `updated_at`, `module`, `description`, `request_id`, `user_agent`, `outcome`) VALUES
(103, 1, 1, 'saved', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:13:18', '2026-12-12 10:13:18', 'examinations', 'Examination saved', '62d44e02-a755-46d5-9539-87471dda3c51', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(104, 1, 1, 'section_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:15:04', '2026-12-12 10:15:04', 'examinations', 'Examination section_added', 'b90dc884-34c0-479c-a322-799a681c9139', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(105, 1, 1, 'section_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:15:33', '2026-12-12 10:15:33', 'examinations', 'Examination section_added', '9886b7b1-5149-4881-a0f5-114a52b75ffb', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(106, 1, 1, 'saved', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:16:44', '2026-12-12 10:16:44', 'examinations', 'Examination saved', 'b0eae73b-5579-4c1c-bf08-55583c541e5c', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(107, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:45:20', '2026-12-12 10:45:20', 'examinations', 'Examination question_added', '1e5608b7-2cd7-4041-933e-013139a0d93e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(108, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:45:20', '2026-12-12 10:45:20', 'examinations', 'Examination question_added', '1e5608b7-2cd7-4041-933e-013139a0d93e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(109, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:45:20', '2026-12-12 10:45:20', 'examinations', 'Examination question_added', '1e5608b7-2cd7-4041-933e-013139a0d93e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(110, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:51:44', '2026-12-12 10:51:44', 'examinations', 'Examination question_added', '6bb4fa49-5fa3-4589-b7b3-1a2522b41801', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(111, 1, 1, 'question_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:51:44', '2026-12-12 10:51:44', 'examinations', 'Examination question_added', '6bb4fa49-5fa3-4589-b7b3-1a2522b41801', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(112, 1, 1, 'schedule_added', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5,\"schedule_id\":2,\"reason\":\"Draft setup\",\"opens_at\":\"2026-12-12 11:52:00\",\"closes_at\":\"2026-12-13 10:59:00\"},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:54:27', '2026-12-12 10:54:27', 'examinations', 'Examination schedule_added', '91238a08-36c2-4221-b21a-290ed00832da', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(113, 1, 1, 'assigned', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5,\"count\":5,\"schedule_id\":2},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:56:03', '2026-12-12 10:56:03', 'examinations', 'Examination assigned', '47af5f89-5b78-466a-b63b-1b61b22063aa', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(114, 1, 1, 'published', NULL, NULL, '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"examination_id\":5,\"question_count\":5},\"ip\":\"127.0.0.1\"}', '127.0.0.1', '2026-12-12 10:56:20', '2026-12-12 10:56:20', 'examinations', 'Examination published', '0e67c95a-f315-4692-883b-492d644b526d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success');

-- --------------------------------------------------------

--
-- Table structure for table `ai_grading_requests`
--

CREATE TABLE `ai_grading_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `attempt_question_id` bigint(20) UNSIGNED NOT NULL,
  `actor_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL,
  `model` varchar(100) NOT NULL,
  `suggested_score` decimal(12,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `audience` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`audience`)),
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `instructions` longtext NOT NULL,
  `max_score` decimal(12,4) NOT NULL,
  `due_at` datetime DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignment_feedback`
--

CREATE TABLE `assignment_feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `assignment_submission_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `assignment_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `body` longtext DEFAULT NULL,
  `media_file_id` bigint(20) UNSIGNED DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `score` decimal(12,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attempt_answers`
--

CREATE TABLE `attempt_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `attempt_question_id` bigint(20) UNSIGNED NOT NULL,
  `response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`response`)),
  `revision` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `saved_at` datetime DEFAULT NULL,
  `score` decimal(12,4) DEFAULT NULL,
  `graded_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `graded_at` datetime DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attempt_answers`
--

INSERT INTO `attempt_answers` (`id`, `tenant_id`, `attempt_question_id`, `response`, `revision`, `saved_at`, `score`, `graded_by_id`, `graded_at`, `feedback`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 0, NULL, 0.0000, NULL, '2026-12-11 09:55:00', NULL, '2026-12-11 08:55:00', '2026-12-11 08:55:00'),
(2, 1, 2, NULL, 0, NULL, 0.0000, NULL, '2026-12-11 09:55:00', NULL, '2026-12-11 08:55:00', '2026-12-11 08:55:00'),
(3, 1, 3, NULL, 0, NULL, 0.0000, NULL, '2026-12-11 09:55:00', NULL, '2026-12-11 08:55:00', '2026-12-11 08:55:00'),
(4, 1, 4, NULL, 0, NULL, 0.0000, NULL, '2026-12-11 09:55:00', NULL, '2026-12-11 08:55:00', '2026-12-11 08:55:00'),
(5, 1, 5, NULL, 0, NULL, 0.0000, NULL, '2026-12-11 09:55:00', NULL, '2026-12-11 08:55:00', '2026-12-11 08:55:00'),
(6, 1, 6, '{\"value\":[13]}', 2, '2026-12-11 10:03:16', 2.0000, NULL, '2026-12-11 10:04:09', NULL, '2026-12-11 09:03:12', '2026-12-11 09:04:09'),
(7, 1, 7, '{\"value\":[2]}', 2, '2026-12-11 10:03:27', 2.0000, NULL, '2026-12-11 10:04:09', NULL, '2026-12-11 09:03:26', '2026-12-11 09:04:09'),
(8, 1, 8, '{\"value\":[9]}', 2, '2026-12-11 10:03:33', 2.0000, NULL, '2026-12-11 10:04:09', NULL, '2026-12-11 09:03:32', '2026-12-11 09:04:09'),
(9, 1, 9, '{\"value\":[25]}', 2, '2026-12-11 10:03:41', 2.0000, NULL, '2026-12-11 10:04:09', NULL, '2026-12-11 09:03:40', '2026-12-11 09:04:09'),
(10, 1, 10, '{\"value\":[17]}', 2, '2026-12-11 10:03:55', 0.0000, NULL, '2026-12-11 10:04:09', NULL, '2026-12-11 09:03:52', '2026-12-11 09:04:09'),
(11, 1, 11, '{\"value\":[13]}', 2, '2026-12-11 11:06:40', 2.0000, NULL, '2026-12-11 11:08:26', NULL, '2026-12-11 10:06:36', '2026-12-11 10:08:26'),
(12, 1, 12, '{\"value\":\"90\"}', 2, '2026-12-11 11:06:49', 2.0000, NULL, '2026-12-11 11:08:26', NULL, '2026-12-11 10:06:48', '2026-12-11 10:08:26'),
(13, 1, 13, '{\"value\":[31]}', 5, '2026-12-11 11:07:21', 2.0000, NULL, '2026-12-11 11:08:26', NULL, '2026-12-11 10:06:58', '2026-12-11 10:08:26'),
(14, 1, 14, '{\"value\":[17]}', 2, '2026-12-11 11:07:28', 0.0000, NULL, '2026-12-11 11:08:26', NULL, '2026-12-11 10:07:26', '2026-12-11 10:08:26'),
(15, 1, 15, '{\"value\":\"35.5\"}', 4, '2026-12-11 11:08:22', 0.0000, NULL, '2026-12-11 11:08:26', NULL, '2026-12-11 10:08:15', '2026-12-11 10:08:26'),
(16, 1, 16, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(17, 1, 17, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(18, 1, 18, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(19, 1, 19, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(20, 1, 20, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(21, 1, 21, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(22, 1, 22, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(23, 1, 23, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(24, 1, 24, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(25, 1, 25, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:01:34', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(26, 1, 26, '{\"value\":\"54\"}', 2, '2026-12-12 10:10:18', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:10:17', '2026-12-12 09:12:20'),
(27, 1, 27, '{\"value\":[2]}', 2, '2026-12-12 10:10:36', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:10:34', '2026-12-12 09:12:20'),
(28, 1, 28, '{\"value\":[44]}', 2, '2026-12-12 10:10:44', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:10:43', '2026-12-12 09:12:20'),
(29, 1, 29, '{\"value\":[38]}', 2, '2026-12-12 10:10:51', 0.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:10:50', '2026-12-12 09:12:20'),
(30, 1, 30, '{\"value\":[28]}', 2, '2026-12-12 10:10:56', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:10:55', '2026-12-12 09:12:20'),
(31, 1, 31, '{\"value\":\"90\"}', 3, '2026-12-12 10:11:02', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:11:01', '2026-12-12 09:12:20'),
(32, 1, 32, '{\"value\":[40]}', 2, '2026-12-12 10:11:53', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:11:51', '2026-12-12 09:12:20'),
(33, 1, 33, '{\"value\":[15]}', 2, '2026-12-12 10:12:03', 0.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:12:03', '2026-12-12 09:12:20'),
(34, 1, 34, '{\"value\":[13]}', 2, '2026-12-12 10:12:13', 1.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:12:12', '2026-12-12 09:12:20'),
(35, 1, 35, '{\"value\":[8]}', 1, '2026-12-12 10:12:17', 0.0000, NULL, '2026-12-12 10:12:20', NULL, '2026-12-12 09:12:17', '2026-12-12 09:12:20'),
(36, 1, 36, '{\"value\":[9]}', 2, '2026-12-12 10:37:12', 2.0000, NULL, '2026-12-12 10:38:00', NULL, '2026-12-12 09:37:11', '2026-12-12 09:38:00'),
(37, 1, 37, '{\"value\":[15]}', 2, '2026-12-12 10:37:16', 0.0000, NULL, '2026-12-12 10:38:00', NULL, '2026-12-12 09:37:15', '2026-12-12 09:38:00'),
(38, 1, 38, '{\"value\":[25]}', 2, '2026-12-12 10:37:24', 2.0000, NULL, '2026-12-12 10:38:00', NULL, '2026-12-12 09:37:22', '2026-12-12 09:38:00'),
(39, 1, 39, '{\"value\":[13]}', 1, '2026-12-12 10:37:29', 2.0000, NULL, '2026-12-12 10:38:00', NULL, '2026-12-12 09:37:29', '2026-12-12 09:38:00'),
(40, 1, 40, NULL, 0, NULL, 0.0000, NULL, '2026-12-12 10:38:00', NULL, '2026-12-12 09:38:00', '2026-12-12 09:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `attempt_events`
--

CREATE TABLE `attempt_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_attempt_id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(255) NOT NULL,
  `occurred_at` datetime NOT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attempt_events`
--

INSERT INTO `attempt_events` (`id`, `tenant_id`, `exam_attempt_id`, `event_type`, `occurred_at`, `metadata`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'started', '2026-12-11 09:49:21', '[]', '2026-12-11 08:49:21', '2026-12-11 08:49:21'),
(2, 1, 1, 'submitted', '2026-12-11 09:55:00', '{\"reason\":\"expired\",\"manual_grading\":false}', '2026-12-11 08:55:00', '2026-12-11 08:55:00'),
(3, 1, 2, 'started', '2026-12-11 10:03:08', '[]', '2026-12-11 09:03:08', '2026-12-11 09:03:08'),
(4, 1, 2, 'submitted', '2026-12-11 10:04:09', '{\"reason\":\"candidate\",\"manual_grading\":false}', '2026-12-11 09:04:09', '2026-12-11 09:04:09'),
(5, 1, 3, 'started', '2026-12-11 11:06:18', '[]', '2026-12-11 10:06:18', '2026-12-11 10:06:18'),
(6, 1, 3, 'submitted', '2026-12-11 11:08:26', '{\"reason\":\"candidate\",\"manual_grading\":false}', '2026-12-11 10:08:26', '2026-12-11 10:08:26'),
(7, 1, 4, 'started', '2026-12-11 12:19:48', '[]', '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(8, 1, 4, 'submitted', '2026-12-12 10:01:34', '{\"reason\":\"expired\",\"manual_grading\":false}', '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(9, 1, 5, 'started', '2026-12-12 10:01:35', '[]', '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(10, 1, 5, 'submitted', '2026-12-12 10:12:20', '{\"reason\":\"candidate\",\"manual_grading\":false}', '2026-12-12 09:12:20', '2026-12-12 09:12:20'),
(11, 1, 6, 'started', '2026-12-12 10:36:01', '[]', '2026-12-12 09:36:01', '2026-12-12 09:36:01'),
(12, 1, 6, 'submitted', '2026-12-12 10:38:00', '{\"reason\":\"invigilator\",\"manual_grading\":false}', '2026-12-12 09:38:00', '2026-12-12 09:38:00'),
(13, 1, 6, 'invigilator_submission', '2026-12-12 10:38:00', '{\"reason\":\"flout istructions\",\"actor_id\":2,\"minutes\":0,\"old_expiry\":\"2026-12-12 10:41:01\",\"new_expiry\":\"2026-12-12 10:41:01\"}', '2026-12-12 09:38:00', '2026-12-12 09:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `attempt_questions`
--

CREATE TABLE `attempt_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_attempt_id` bigint(20) UNSIGNED NOT NULL,
  `question_version_id` bigint(20) UNSIGNED NOT NULL,
  `exam_section_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `question_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`question_snapshot`)),
  `grading_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`grading_snapshot`)),
  `marks` decimal(12,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attempt_questions`
--

INSERT INTO `attempt_questions` (`id`, `tenant_id`, `exam_attempt_id`, `question_version_id`, `exam_section_id`, `position`, `question_snapshot`, `grading_snapshot`, `marks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 5, 3, 1, '{\"type\":\"single_choice\",\"body\":\"Solve \\\\(2x+4=10\\\\).\",\"options\":[{\"id\":12,\"body\":\"2\"},{\"id\":11,\"body\":\"1\"},{\"id\":13,\"body\":\"3\"},{\"id\":14,\"body\":\"4\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[13],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Subtract 4 and divide by 2.\"}', 2.0000, '2026-12-11 08:49:21', '2026-12-11 08:49:21'),
(2, 1, 1, 6, 3, 2, '{\"type\":\"multiple_choice\",\"body\":\"Which values satisfy \\\\(x^2=9\\\\)?\",\"options\":[{\"id\":18,\"body\":\"9\"},{\"id\":17,\"body\":\"3\"},{\"id\":16,\"body\":\"0\"},{\"id\":15,\"body\":\"-3\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[15,17],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Both -3 and 3 square to 9.\"}', 2.0000, '2026-12-11 08:49:21', '2026-12-11 08:49:21'),
(3, 1, 1, 1, 3, 3, '{\"type\":\"single_choice\",\"body\":\"What is 15 + 27?\",\"options\":[{\"id\":3,\"body\":\"45\"},{\"id\":1,\"body\":\"32\"},{\"id\":4,\"body\":\"52\"},{\"id\":2,\"body\":\"42\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[2],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"15 + 27 = 42.\"}', 2.0000, '2026-12-11 08:49:21', '2026-12-11 08:49:21'),
(4, 1, 1, 9, 3, 4, '{\"type\":\"single_choice\",\"body\":\"Find the area of a rectangle with length 8 cm and width 5 cm.\",\"options\":[{\"id\":26,\"body\":\"80\"},{\"id\":23,\"body\":\"13\"},{\"id\":25,\"body\":\"40\"},{\"id\":24,\"body\":\"26\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[25],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Area = length \\u00d7 width = 40 square cm.\"}', 2.0000, '2026-12-11 08:49:21', '2026-12-11 08:49:21'),
(5, 1, 1, 3, 3, 5, '{\"type\":\"true_false\",\"body\":\"Every even number is divisible by 2.\",\"options\":[{\"id\":9,\"body\":\"True\"},{\"id\":10,\"body\":\"False\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[9],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"True.\"}', 2.0000, '2026-12-11 08:49:21', '2026-12-11 08:49:21'),
(6, 1, 2, 5, 3, 1, '{\"type\":\"single_choice\",\"body\":\"Solve \\\\(2x+4=10\\\\).\",\"options\":[{\"id\":12,\"body\":\"2\"},{\"id\":13,\"body\":\"3\"},{\"id\":11,\"body\":\"1\"},{\"id\":14,\"body\":\"4\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[13],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Subtract 4 and divide by 2.\"}', 2.0000, '2026-12-11 09:03:08', '2026-12-11 09:03:08'),
(7, 1, 2, 1, 3, 2, '{\"type\":\"single_choice\",\"body\":\"What is 15 + 27?\",\"options\":[{\"id\":4,\"body\":\"52\"},{\"id\":2,\"body\":\"42\"},{\"id\":3,\"body\":\"45\"},{\"id\":1,\"body\":\"32\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[2],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"15 + 27 = 42.\"}', 2.0000, '2026-12-11 09:03:08', '2026-12-11 09:03:08'),
(8, 1, 2, 3, 3, 3, '{\"type\":\"true_false\",\"body\":\"Every even number is divisible by 2.\",\"options\":[{\"id\":9,\"body\":\"True\"},{\"id\":10,\"body\":\"False\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[9],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"True.\"}', 2.0000, '2026-12-11 09:03:08', '2026-12-11 09:03:08'),
(9, 1, 2, 9, 3, 4, '{\"type\":\"single_choice\",\"body\":\"Find the area of a rectangle with length 8 cm and width 5 cm.\",\"options\":[{\"id\":26,\"body\":\"80\"},{\"id\":24,\"body\":\"26\"},{\"id\":25,\"body\":\"40\"},{\"id\":23,\"body\":\"13\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[25],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Area = length \\u00d7 width = 40 square cm.\"}', 2.0000, '2026-12-11 09:03:08', '2026-12-11 09:03:08'),
(10, 1, 2, 6, 3, 5, '{\"type\":\"multiple_choice\",\"body\":\"Which values satisfy \\\\(x^2=9\\\\)?\",\"options\":[{\"id\":16,\"body\":\"0\"},{\"id\":15,\"body\":\"-3\"},{\"id\":18,\"body\":\"9\"},{\"id\":17,\"body\":\"3\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[15,17],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Both -3 and 3 square to 9.\"}', 2.0000, '2026-12-11 09:03:08', '2026-12-11 09:03:08'),
(11, 1, 3, 5, 1, 1, '{\"type\":\"single_choice\",\"body\":\"Solve \\\\(2x+4=10\\\\).\",\"options\":[{\"id\":14,\"body\":\"4\"},{\"id\":12,\"body\":\"2\"},{\"id\":13,\"body\":\"3\"},{\"id\":11,\"body\":\"1\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[13],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Subtract 4 and divide by 2.\"}', 2.0000, '2026-12-11 10:06:18', '2026-12-11 10:06:18'),
(12, 1, 3, 11, 1, 2, '{\"type\":\"fill_blank\",\"body\":\"How many degrees are in a right angle?\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"90\",\"90 degrees\"],\"negative_marks\":\"0.0000\",\"explanation\":\"A right angle measures 90 degrees.\"}', 2.0000, '2026-12-11 10:06:18', '2026-12-11 10:06:18'),
(13, 1, 3, 13, 1, 3, '{\"type\":\"single_choice\",\"body\":\"Calculate \\\\(\\\\frac{1}{2}+\\\\frac{1}{4}\\\\).\",\"options\":[{\"id\":31,\"body\":\"\\\\(\\\\frac{3}{4}\\\\)\"},{\"id\":29,\"body\":\"\\\\(\\\\frac{1}{6}\\\\)\"},{\"id\":32,\"body\":\"\\\\(\\\\frac{1}{8}\\\\)\"},{\"id\":30,\"body\":\"\\\\(\\\\frac{2}{6}\\\\)\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[31],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Convert one half to two quarters.\"}', 2.0000, '2026-12-11 10:06:18', '2026-12-11 10:06:18'),
(14, 1, 3, 6, 1, 4, '{\"type\":\"multiple_choice\",\"body\":\"Which values satisfy \\\\(x^2=9\\\\)?\",\"options\":[{\"id\":18,\"body\":\"9\"},{\"id\":15,\"body\":\"-3\"},{\"id\":17,\"body\":\"3\"},{\"id\":16,\"body\":\"0\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[15,17],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Both -3 and 3 square to 9.\"}', 2.0000, '2026-12-11 10:06:18', '2026-12-11 10:06:18'),
(15, 1, 3, 18, 1, 5, '{\"type\":\"fill_blank\",\"body\":\"Find the median of 2, 5, 9, 12 and 15.\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"9\",\"nine\"],\"negative_marks\":\"0.0000\",\"explanation\":\"The middle value is 9.\"}', 2.0000, '2026-12-11 10:06:18', '2026-12-11 10:06:18'),
(16, 1, 4, 18, 2, 1, '{\"type\":\"fill_blank\",\"body\":\"Find the median of 2, 5, 9, 12 and 15.\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"9\",\"nine\"],\"negative_marks\":\"0.0000\",\"explanation\":\"The middle value is 9.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(17, 1, 4, 4, 2, 2, '{\"type\":\"fill_blank\",\"body\":\"What is 9 multiplied by 6?\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"54\",\"fifty-four\"],\"negative_marks\":\"0.0000\",\"explanation\":\"9 \\u00d7 6 = 54.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(18, 1, 4, 3, 2, 3, '{\"type\":\"true_false\",\"body\":\"Every even number is divisible by 2.\",\"options\":[{\"id\":9,\"body\":\"True\"},{\"id\":10,\"body\":\"False\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[9],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"True.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(19, 1, 4, 14, 2, 4, '{\"type\":\"multiple_choice\",\"body\":\"Which fractions are equivalent to \\\\(\\\\frac{1}{2}\\\\)?\",\"options\":[{\"id\":33,\"body\":\"2\\/4\"},{\"id\":34,\"body\":\"3\\/5\"},{\"id\":36,\"body\":\"5\\/8\"},{\"id\":35,\"body\":\"4\\/8\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[33,35],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"2\\/4 and 4\\/8 simplify to 1\\/2.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(20, 1, 4, 9, 2, 5, '{\"type\":\"single_choice\",\"body\":\"Find the area of a rectangle with length 8 cm and width 5 cm.\",\"options\":[{\"id\":23,\"body\":\"13\"},{\"id\":25,\"body\":\"40\"},{\"id\":24,\"body\":\"26\"},{\"id\":26,\"body\":\"80\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[25],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Area = length \\u00d7 width = 40 square cm.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(21, 1, 4, 11, 2, 6, '{\"type\":\"fill_blank\",\"body\":\"How many degrees are in a right angle?\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"90\",\"90 degrees\"],\"negative_marks\":\"0.0000\",\"explanation\":\"A right angle measures 90 degrees.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(22, 1, 4, 8, 2, 7, '{\"type\":\"single_choice\",\"body\":\"What is the positive solution of \\\\(x^2=49\\\\)?\",\"options\":[{\"id\":20,\"body\":\"6\"},{\"id\":22,\"body\":\"8\"},{\"id\":21,\"body\":\"7\"},{\"id\":19,\"body\":\"5\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[21],\"accepted\":[],\"negative_marks\":\"0.5000\",\"explanation\":\"The positive square root is 7.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(23, 1, 4, 2, 2, 8, '{\"type\":\"multiple_choice\",\"body\":\"Which of these numbers are prime?\",\"options\":[{\"id\":6,\"body\":\"4\"},{\"id\":7,\"body\":\"7\"},{\"id\":8,\"body\":\"9\"},{\"id\":5,\"body\":\"2\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[5,7],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"2 and 7 are prime.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(24, 1, 4, 10, 2, 9, '{\"type\":\"true_false\",\"body\":\"A triangle has four sides.\",\"options\":[{\"id\":28,\"body\":\"False\"},{\"id\":27,\"body\":\"True\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[28],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"False. A triangle has three sides.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(25, 1, 4, 1, 2, 10, '{\"type\":\"single_choice\",\"body\":\"What is 15 + 27?\",\"options\":[{\"id\":3,\"body\":\"45\"},{\"id\":4,\"body\":\"52\"},{\"id\":2,\"body\":\"42\"},{\"id\":1,\"body\":\"32\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[2],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"15 + 27 = 42.\"}', 1.0000, '2026-12-11 11:19:48', '2026-12-11 11:19:48'),
(26, 1, 5, 4, 2, 1, '{\"type\":\"fill_blank\",\"body\":\"What is 9 multiplied by 6?\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"54\",\"fifty-four\"],\"negative_marks\":\"0.0000\",\"explanation\":\"9 \\u00d7 6 = 54.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(27, 1, 5, 1, 2, 2, '{\"type\":\"single_choice\",\"body\":\"What is 15 + 27?\",\"options\":[{\"id\":4,\"body\":\"52\"},{\"id\":2,\"body\":\"42\"},{\"id\":3,\"body\":\"45\"},{\"id\":1,\"body\":\"32\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[2],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"15 + 27 = 42.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(28, 1, 5, 19, 2, 3, '{\"type\":\"single_choice\",\"body\":\"Find the mode of 3, 4, 4, 5 and 6.\",\"options\":[{\"id\":45,\"body\":\"5\"},{\"id\":46,\"body\":\"6\"},{\"id\":44,\"body\":\"4\"},{\"id\":43,\"body\":\"3\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[44],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"4 occurs most frequently.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(29, 1, 5, 15, 2, 4, '{\"type\":\"true_false\",\"body\":\"\\\\(\\\\frac{3}{4}>\\\\frac{1}{2}\\\\).\",\"options\":[{\"id\":37,\"body\":\"True\"},{\"id\":38,\"body\":\"False\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[37],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Three quarters is greater than one half.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(30, 1, 5, 10, 2, 5, '{\"type\":\"true_false\",\"body\":\"A triangle has four sides.\",\"options\":[{\"id\":28,\"body\":\"False\"},{\"id\":27,\"body\":\"True\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[28],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"False. A triangle has three sides.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(31, 1, 5, 11, 2, 6, '{\"type\":\"fill_blank\",\"body\":\"How many degrees are in a right angle?\",\"options\":[],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[],\"accepted\":[\"90\",\"90 degrees\"],\"negative_marks\":\"0.0000\",\"explanation\":\"A right angle measures 90 degrees.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(32, 1, 5, 17, 2, 7, '{\"type\":\"single_choice\",\"body\":\"Find the mean of 4, 6, 8 and 10.\",\"options\":[{\"id\":40,\"body\":\"7\"},{\"id\":42,\"body\":\"9\"},{\"id\":39,\"body\":\"6\"},{\"id\":41,\"body\":\"8\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[40],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"28 divided by 4 equals 7.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(33, 1, 5, 6, 2, 8, '{\"type\":\"multiple_choice\",\"body\":\"Which values satisfy \\\\(x^2=9\\\\)?\",\"options\":[{\"id\":17,\"body\":\"3\"},{\"id\":15,\"body\":\"-3\"},{\"id\":16,\"body\":\"0\"},{\"id\":18,\"body\":\"9\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[15,17],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Both -3 and 3 square to 9.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(34, 1, 5, 5, 2, 9, '{\"type\":\"single_choice\",\"body\":\"Solve \\\\(2x+4=10\\\\).\",\"options\":[{\"id\":13,\"body\":\"3\"},{\"id\":14,\"body\":\"4\"},{\"id\":12,\"body\":\"2\"},{\"id\":11,\"body\":\"1\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[13],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Subtract 4 and divide by 2.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(35, 1, 5, 2, 2, 10, '{\"type\":\"multiple_choice\",\"body\":\"Which of these numbers are prime?\",\"options\":[{\"id\":5,\"body\":\"2\"},{\"id\":8,\"body\":\"9\"},{\"id\":7,\"body\":\"7\"},{\"id\":6,\"body\":\"4\"}],\"section\":\"Practice questions\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[5,7],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"2 and 7 are prime.\"}', 1.0000, '2026-12-12 09:01:35', '2026-12-12 09:01:35'),
(36, 1, 6, 3, 3, 1, '{\"type\":\"true_false\",\"body\":\"Every even number is divisible by 2.\",\"options\":[{\"id\":10,\"body\":\"False\"},{\"id\":9,\"body\":\"True\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[9],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"True.\"}', 2.0000, '2026-12-12 09:36:01', '2026-12-12 09:36:01'),
(37, 1, 6, 6, 3, 2, '{\"type\":\"multiple_choice\",\"body\":\"Which values satisfy \\\\(x^2=9\\\\)?\",\"options\":[{\"id\":18,\"body\":\"9\"},{\"id\":15,\"body\":\"-3\"},{\"id\":17,\"body\":\"3\"},{\"id\":16,\"body\":\"0\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[15,17],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Both -3 and 3 square to 9.\"}', 2.0000, '2026-12-12 09:36:01', '2026-12-12 09:36:01'),
(38, 1, 6, 9, 3, 3, '{\"type\":\"single_choice\",\"body\":\"Find the area of a rectangle with length 8 cm and width 5 cm.\",\"options\":[{\"id\":26,\"body\":\"80\"},{\"id\":25,\"body\":\"40\"},{\"id\":23,\"body\":\"13\"},{\"id\":24,\"body\":\"26\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[25],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Area = length \\u00d7 width = 40 square cm.\"}', 2.0000, '2026-12-12 09:36:01', '2026-12-12 09:36:01'),
(39, 1, 6, 5, 3, 4, '{\"type\":\"single_choice\",\"body\":\"Solve \\\\(2x+4=10\\\\).\",\"options\":[{\"id\":11,\"body\":\"1\"},{\"id\":12,\"body\":\"2\"},{\"id\":14,\"body\":\"4\"},{\"id\":13,\"body\":\"3\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[13],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"Subtract 4 and divide by 2.\"}', 2.0000, '2026-12-12 09:36:01', '2026-12-12 09:36:01'),
(40, 1, 6, 1, 3, 5, '{\"type\":\"single_choice\",\"body\":\"What is 15 + 27?\",\"options\":[{\"id\":4,\"body\":\"52\"},{\"id\":1,\"body\":\"32\"},{\"id\":2,\"body\":\"42\"},{\"id\":3,\"body\":\"45\"}],\"section\":\"Section A \\u2014 Mathematics\",\"section_instructions\":\"\",\"attachments\":[]}', '{\"correct\":[2],\"accepted\":[],\"negative_marks\":\"0.0000\",\"explanation\":\"15 + 27 = 42.\"}', 2.0000, '2026-12-12 09:36:01', '2026-12-12 09:36:01');

-- --------------------------------------------------------

--
-- Table structure for table `bundle_items`
--

CREATE TABLE `bundle_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `product_bundle_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `candidate_academic_enrolments`
--

CREATE TABLE `candidate_academic_enrolments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `candidate_profile_id` bigint(20) UNSIGNED NOT NULL,
  `programme_id` bigint(20) UNSIGNED DEFAULT NULL,
  `level_id` bigint(20) UNSIGNED DEFAULT NULL,
  `academic_session_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `norm_programme_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`programme_id`,0)) STORED,
  `norm_level_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`level_id`,0)) STORED,
  `norm_academic_session_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`academic_session_id`,0)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_academic_enrolments`
--

INSERT INTO `candidate_academic_enrolments` (`id`, `tenant_id`, `created_at`, `updated_at`, `candidate_profile_id`, `programme_id`, `level_id`, `academic_session_id`, `status`) VALUES
(1, 1, '2026-12-10 08:21:37', '2026-12-10 08:21:37', 1, 2, 1, 1, 'active'),
(2, 1, '2026-12-10 08:21:37', '2026-12-10 08:21:37', 2, 2, 1, 1, 'active'),
(3, 1, '2026-12-10 08:21:37', '2026-12-10 08:21:37', 3, 2, 1, 1, 'active'),
(4, 1, '2026-12-10 08:21:38', '2026-12-10 08:21:38', 4, 2, 1, 1, 'active'),
(5, 1, '2026-12-10 08:21:38', '2026-12-10 08:21:38', 5, 2, 1, 1, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_groups`
--

CREATE TABLE `candidate_groups` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_groups`
--

INSERT INTO `candidate_groups` (`id`, `tenant_id`, `name`, `code`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Batch1-Stream1', 'B1S1', '2026-December batch', '2026-12-10 06:19:52', '2026-12-10 06:19:52');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_group_members`
--

CREATE TABLE `candidate_group_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_group_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_profile_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_group_members`
--

INSERT INTO `candidate_group_members` (`id`, `tenant_id`, `candidate_group_id`, `candidate_profile_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-12-10 07:49:31', '2026-12-10 07:49:31'),
(2, 1, 1, 2, '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(3, 1, 1, 3, '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(4, 1, 1, 4, '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(5, 1, 1, 5, '2026-12-10 07:49:33', '2026-12-10 07:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_profiles`
--

CREATE TABLE `candidate_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_number` varchar(255) NOT NULL,
  `photo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `extra` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra`)),
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `candidate_profiles`
--

INSERT INTO `candidate_profiles` (`id`, `tenant_id`, `membership_id`, `candidate_number`, `photo_id`, `extra`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'EDTEST001', NULL, NULL, 'active', '2026-12-10 07:49:31', '2026-12-10 07:49:31'),
(2, 1, 4, 'EDTEST002', NULL, NULL, 'active', '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(3, 1, 5, 'EDTEST003', NULL, NULL, 'active', '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(4, 1, 6, 'EDTEST004', NULL, NULL, 'active', '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(5, 1, 7, 'EDTEST005', NULL, NULL, 'active', '2026-12-10 07:49:33', '2026-12-10 07:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `candidate_subject_registrations`
--

CREATE TABLE `candidate_subject_registrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `enrolment_id` bigint(20) UNSIGNED NOT NULL,
  `programme_subject_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `currency` char(3) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `certificate_template_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `exam_result_id` bigint(20) UNSIGNED DEFAULT NULL,
  `serial` varchar(255) NOT NULL,
  `verification_token` varchar(255) NOT NULL,
  `recipient_name` varchar(255) NOT NULL,
  `issued_at` datetime NOT NULL,
  `snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`snapshot`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificate_revocations`
--

CREATE TABLE `certificate_revocations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `certificate_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `reason` text NOT NULL,
  `revoked_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificate_rules`
--

CREATE TABLE `certificate_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `certificate_template_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `examination_id` bigint(20) UNSIGNED DEFAULT NULL,
  `conditions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`conditions`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificate_templates`
--

CREATE TABLE `certificate_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `background_id` bigint(20) UNSIGNED DEFAULT NULL,
  `layout` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`layout`)),
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cohorts`
--

CREATE TABLE `cohorts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime DEFAULT NULL,
  `capacity` int(10) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cohort_members`
--

CREATE TABLE `cohort_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `cohort_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `commissions`
--

CREATE TABLE `commissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `amount_minor` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'direct',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversation_members`
--

CREATE TABLE `conversation_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `last_read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `amount_minor` bigint(20) UNSIGNED DEFAULT NULL,
  `percentage` decimal(12,4) DEFAULT NULL,
  `currency` char(3) DEFAULT NULL,
  `max_uses` int(10) UNSIGNED DEFAULT NULL,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_usages`
--

CREATE TABLE `coupon_usages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `coupon_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `thumbnail_id` bigint(20) UNSIGNED DEFAULT NULL,
  `access_days` int(10) UNSIGNED DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_announcements`
--

CREATE TABLE `course_announcements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_assessments`
--

CREATE TABLE `course_assessments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED DEFAULT NULL,
  `examination_id` bigint(20) UNSIGNED NOT NULL,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_categories`
--

CREATE TABLE `course_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_instructors`
--

CREATE TABLE `course_instructors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `instructor_profile_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_prerequisites`
--

CREATE TABLE `course_prerequisites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `required_course_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_reviews`
--

CREATE TABLE `course_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `rating` int(10) UNSIGNED NOT NULL,
  `body` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `faculty_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `tenant_id`, `created_at`, `updated_at`, `code`, `name`, `status`, `faculty_id`) VALUES
(1, 1, '2026-12-10 07:31:52', '2026-12-10 07:31:52', 'CSC', 'Computer Science', 'active', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `discounts`
--

CREATE TABLE `discounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `amount_minor` bigint(20) UNSIGNED DEFAULT NULL,
  `percentage` decimal(12,4) DEFAULT NULL,
  `currency` char(3) DEFAULT NULL,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discussions`
--

CREATE TABLE `discussions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `discussion_replies`
--

CREATE TABLE `discussion_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `discussion_id` bigint(20) UNSIGNED NOT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `body` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_templates`
--

CREATE TABLE `email_templates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `enrolled_at` datetime NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `examinations`
--

CREATE TABLE `examinations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `academic_period_id` bigint(20) UNSIGNED DEFAULT NULL,
  `grading_scale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `instructions` longtext DEFAULT NULL,
  `mode` varchar(255) NOT NULL DEFAULT 'scheduled',
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `duration_seconds` int(10) UNSIGNED NOT NULL,
  `max_attempts` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `pass_mark` decimal(12,4) NOT NULL DEFAULT 50.0000,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(80) DEFAULT NULL,
  `programme_subject_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `examinations`
--

INSERT INTO `examinations` (`id`, `tenant_id`, `academic_period_id`, `grading_scale_id`, `title`, `description`, `instructions`, `mode`, `status`, `duration_seconds`, `max_attempts`, `pass_mark`, `settings`, `created_by_id`, `published_at`, `created_at`, `updated_at`, `code`, `programme_subject_id`) VALUES
(1, 1, NULL, NULL, 'MATH', 'Math - Batch 1', 'Read carefully the questions and select the answer correctly.', 'scheduled', 'draft', 600, 2, 70.0000, '{\"type\":\"assessment\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false}', 1, NULL, '2026-12-10 09:57:32', '2026-12-10 09:57:32', 'MATH101', NULL),
(2, 1, NULL, NULL, 'General Mathematics Practice', NULL, NULL, 'practice', 'published', 0, 0, 50.0000, '{\"practice_mode\":\"learning\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"feedback\":\"immediate\",\"show_explanations\":true,\"opens_at\":null,\"closes_at\":null,\"audience\":\"all\",\"result_visibility\":{\"immediate\":true,\"breakdown\":true,\"review\":false}}', 1, '2026-12-10 13:52:22', '2026-12-10 12:33:36', '2026-12-11 10:05:48', 'MATH-PRACTICE-01', NULL),
(3, 1, NULL, NULL, 'Mathematics Mock Examination', NULL, NULL, 'practice', 'published', 900, 3, 60.0000, '{\"practice_mode\":\"mock\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"feedback\":\"after_submission\",\"show_explanations\":true,\"opens_at\":null,\"closes_at\":null,\"audience\":\"all\"}', 1, '2026-12-10 13:52:14', '2026-12-10 12:34:45', '2026-12-10 13:19:56', 'MATH-MOCK-01', NULL),
(4, 1, NULL, NULL, 'First Live CBT Test', NULL, NULL, 'scheduled', 'published', 300, 2, 50.0000, '{\"type\":\"assessment\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"result_visibility\":{\"immediate\":false,\"breakdown\":true,\"review\":false}}', 1, '2026-12-11 07:35:10', '2026-12-10 13:17:36', '2026-12-11 09:39:05', 'CBT-LIVE-001', NULL),
(5, 1, NULL, NULL, 'Mixed Question Grading Test', 'This examination assesses candidates\' mathematical knowledge through objective, short-answer and essay questions. It combines automatic and manual grading.', '1. Answer all five questions.\r\n2. Select the appropriate answers for objective questions.\r\n3. Provide clear and detailed responses to short-answer and essay questions.\r\n4. You have 10 minutes to complete this examination.\r\n5. Your answers are saved automatically.\r\n6. Your final result will become available after manual grading is completed and the result is released.\r\n7. Remain in fullscreen mode throughout the examination.', 'scheduled', 'published', 600, 2, 50.0000, '{\"type\":\"academic\",\"shuffle_questions\":false,\"shuffle_options\":false,\"allow_backtracking\":true,\"negative_marking\":false,\"result_visibility\":{\"immediate\":false,\"breakdown\":true,\"review\":true}}', 1, '2026-12-12 11:56:20', '2026-12-12 10:13:18', '2026-12-12 10:56:20', 'CBT-GRADE-001', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `exam_access_codes`
--

CREATE TABLE `exam_access_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_assignment_id` bigint(20) UNSIGNED NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_assignments`
--

CREATE TABLE `exam_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `examination_id` bigint(20) UNSIGNED NOT NULL,
  `candidate_profile_id` bigint(20) UNSIGNED DEFAULT NULL,
  `candidate_group_id` bigint(20) UNSIGNED DEFAULT NULL,
  `exam_schedule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `exam_batch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `extra_seconds` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_assignments`
--

INSERT INTO `exam_assignments` (`id`, `tenant_id`, `examination_id`, `candidate_profile_id`, `candidate_group_id`, `exam_schedule_id`, `exam_batch_id`, `extra_seconds`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, NULL, NULL, NULL, 0, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(2, 1, 2, 2, NULL, NULL, NULL, 0, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(3, 1, 2, 3, NULL, NULL, NULL, 0, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(4, 1, 2, 4, NULL, NULL, NULL, 0, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(5, 1, 2, 5, NULL, NULL, NULL, 0, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(6, 1, 3, 1, NULL, NULL, NULL, 0, '2026-12-10 12:34:45', '2026-12-10 12:34:45'),
(7, 1, 3, 2, NULL, NULL, NULL, 0, '2026-12-10 12:34:45', '2026-12-10 12:34:45'),
(8, 1, 3, 3, NULL, NULL, NULL, 0, '2026-12-10 12:34:45', '2026-12-10 12:34:45'),
(9, 1, 3, 4, NULL, NULL, NULL, 0, '2026-12-10 12:34:45', '2026-12-10 12:34:45'),
(10, 1, 3, 5, NULL, NULL, NULL, 0, '2026-12-10 12:34:45', '2026-12-10 12:34:45'),
(11, 1, 4, 1, NULL, 1, NULL, 0, '2026-12-11 06:34:55', '2026-12-11 06:34:55'),
(12, 1, 4, 2, NULL, 1, NULL, 0, '2026-12-11 06:34:55', '2026-12-11 06:34:55'),
(13, 1, 4, 3, NULL, 1, NULL, 0, '2026-12-11 06:34:55', '2026-12-11 06:34:55'),
(14, 1, 4, 4, NULL, 1, NULL, 0, '2026-12-11 06:34:55', '2026-12-11 06:34:55'),
(15, 1, 4, 5, NULL, 1, NULL, 0, '2026-12-11 06:34:55', '2026-12-11 06:34:55'),
(16, 1, 5, 1, NULL, 2, NULL, 0, '2026-12-12 10:56:03', '2026-12-12 10:56:03'),
(17, 1, 5, 2, NULL, 2, NULL, 0, '2026-12-12 10:56:03', '2026-12-12 10:56:03'),
(18, 1, 5, 3, NULL, 2, NULL, 0, '2026-12-12 10:56:03', '2026-12-12 10:56:03'),
(19, 1, 5, 4, NULL, 2, NULL, 0, '2026-12-12 10:56:03', '2026-12-12 10:56:03'),
(20, 1, 5, 5, NULL, 2, NULL, 0, '2026-12-12 10:56:03', '2026-12-12 10:56:03');

-- --------------------------------------------------------

--
-- Table structure for table `exam_attempts`
--

CREATE TABLE `exam_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `examination_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `exam_schedule_id` bigint(20) UNSIGNED DEFAULT NULL,
  `exam_assignment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `attempt_number` int(10) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'in_progress',
  `started_at` datetime NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `last_seen_at` datetime DEFAULT NULL,
  `settings_snapshot` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`settings_snapshot`)),
  `total_marks` decimal(12,4) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_attempts`
--

INSERT INTO `exam_attempts` (`id`, `tenant_id`, `examination_id`, `membership_id`, `exam_schedule_id`, `exam_assignment_id`, `attempt_number`, `status`, `started_at`, `expires_at`, `submitted_at`, `last_seen_at`, `settings_snapshot`, `total_marks`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 7, 1, 15, 1, 'submitted', '2026-12-11 09:49:21', '2026-12-11 09:54:21', '2026-12-11 09:55:00', '2026-12-11 09:52:37', '{\"type\":\"assessment\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"pass_mark\":50,\"cursor\":1,\"flags\":[],\"title\":\"First Live CBT Test\",\"instructions\":null,\"mode\":\"scheduled\"}', 10.0000, '2026-12-11 08:49:21', '2026-12-11 08:55:00'),
(2, 1, 4, 7, 1, 15, 2, 'submitted', '2026-12-11 10:03:08', '2026-12-11 10:08:08', '2026-12-11 10:04:09', '2026-12-11 10:03:56', '{\"type\":\"assessment\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"pass_mark\":50,\"cursor\":4,\"flags\":{\"6\":false,\"7\":false,\"8\":false,\"9\":false,\"10\":false},\"title\":\"First Live CBT Test\",\"instructions\":null,\"mode\":\"scheduled\"}', 10.0000, '2026-12-11 09:03:08', '2026-12-11 09:04:09'),
(3, 1, 2, 7, NULL, 5, 1, 'submitted', '2026-12-11 11:06:18', NULL, '2026-12-11 11:08:26', '2026-12-11 11:08:22', '{\"practice_mode\":\"learning\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"feedback\":\"immediate\",\"show_explanations\":true,\"opens_at\":null,\"closes_at\":null,\"audience\":\"all\",\"result_visibility\":{\"immediate\":true,\"breakdown\":true,\"review\":false},\"pass_mark\":50,\"cursor\":4,\"flags\":{\"11\":false,\"12\":false,\"13\":false,\"14\":false,\"15\":false},\"title\":\"General Mathematics Practice\",\"instructions\":null,\"mode\":\"practice\",\"checked\":[]}', 10.0000, '2026-12-11 10:06:18', '2026-12-11 10:08:26'),
(4, 1, 3, 7, NULL, 10, 1, 'submitted', '2026-12-11 12:19:48', '2026-12-11 12:34:48', '2026-12-12 10:01:34', '2026-12-11 12:20:06', '{\"practice_mode\":\"mock\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"feedback\":\"after_submission\",\"show_explanations\":true,\"opens_at\":null,\"closes_at\":null,\"audience\":\"all\",\"pass_mark\":60,\"cursor\":1,\"flags\":[],\"title\":\"Mathematics Mock Examination\",\"instructions\":null,\"mode\":\"practice\",\"checked\":[]}', 10.0000, '2026-12-11 11:19:48', '2026-12-12 09:01:34'),
(5, 1, 3, 7, NULL, 10, 2, 'submitted', '2026-12-12 10:01:35', '2026-12-12 10:16:35', '2026-12-12 10:12:20', '2026-12-12 10:12:17', '{\"practice_mode\":\"mock\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"feedback\":\"after_submission\",\"show_explanations\":true,\"opens_at\":null,\"closes_at\":null,\"audience\":\"all\",\"pass_mark\":60,\"cursor\":10,\"flags\":{\"26\":false,\"27\":false,\"28\":false,\"29\":false,\"30\":false,\"31\":false,\"32\":false,\"33\":false,\"34\":false,\"35\":false},\"title\":\"Mathematics Mock Examination\",\"instructions\":null,\"mode\":\"practice\",\"checked\":[],\"start_request_ids\":[\"93bb576c-c049-47c5-a888-4abdd285bc16\"],\"last_save_request\":{\"id\":\"49940c85-9b98-4cb1-b1ad-3a3fc326a97a\",\"fingerprint\":\"c14f051f924c26abb3c3a2322da1bb68d9c209c5b2ec9bf6e5c9d194a3113ad6\",\"revision\":1,\"position\":10}}', 10.0000, '2026-12-12 09:01:35', '2026-12-12 09:12:20'),
(6, 1, 4, 6, 1, 14, 1, 'submitted', '2026-12-12 10:36:01', '2026-12-12 10:41:01', '2026-12-12 10:38:00', '2026-12-12 10:37:48', '{\"type\":\"assessment\",\"shuffle_questions\":true,\"shuffle_options\":true,\"allow_backtracking\":true,\"negative_marking\":false,\"result_visibility\":{\"immediate\":false,\"breakdown\":true,\"review\":false},\"pass_mark\":50,\"cursor\":4,\"flags\":{\"36\":false,\"37\":false,\"38\":false,\"39\":false},\"title\":\"First Live CBT Test\",\"instructions\":null,\"mode\":\"scheduled\",\"checked\":[],\"start_request_ids\":[\"5adfff4d-4d0b-409d-bee0-127c381e2ec4\"],\"last_save_request\":{\"id\":\"6f98b144-7fee-45af-af5a-852cc6eccd38\",\"fingerprint\":\"047e30bf22ff5a574796a0d34d803e760e20b1e47f4edde1d23bdb0ec2528cbc\",\"revision\":1,\"position\":4}}', 10.0000, '2026-12-12 09:36:01', '2026-12-12 09:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `exam_batches`
--

CREATE TABLE `exam_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_schedule_id` bigint(20) UNSIGNED NOT NULL,
  `exam_hall_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `capacity` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_centres`
--

CREATE TABLE `exam_centres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_halls`
--

CREATE TABLE `exam_halls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_centre_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `capacity` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_incidents`
--

CREATE TABLE `exam_incidents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_attempt_id` bigint(20) UNSIGNED NOT NULL,
  `reported_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `resolved_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_pool_versions`
--

CREATE TABLE `exam_pool_versions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `pool_id` bigint(20) UNSIGNED NOT NULL,
  `question_version_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_pool_versions`
--

INSERT INTO `exam_pool_versions` (`id`, `tenant_id`, `pool_id`, `question_version_id`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(2, 1, 2, 2, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(3, 1, 2, 3, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(4, 1, 2, 4, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(5, 1, 2, 5, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(6, 1, 2, 6, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(7, 1, 2, 8, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(8, 1, 2, 9, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(9, 1, 2, 10, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(10, 1, 2, 11, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(11, 1, 2, 13, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(12, 1, 2, 14, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(13, 1, 2, 15, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(14, 1, 2, 17, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(15, 1, 2, 18, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(16, 1, 2, 19, '2026-12-10 12:52:14', '2026-12-10 12:52:14'),
(17, 1, 1, 1, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(18, 1, 1, 2, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(19, 1, 1, 3, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(20, 1, 1, 4, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(21, 1, 1, 5, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(22, 1, 1, 6, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(23, 1, 1, 8, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(24, 1, 1, 9, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(25, 1, 1, 10, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(26, 1, 1, 11, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(27, 1, 1, 13, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(28, 1, 1, 14, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(29, 1, 1, 15, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(30, 1, 1, 17, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(31, 1, 1, 18, '2026-12-10 12:52:22', '2026-12-10 12:52:22'),
(32, 1, 1, 19, '2026-12-10 12:52:22', '2026-12-10 12:52:22');

-- --------------------------------------------------------

--
-- Table structure for table `exam_questions`
--

CREATE TABLE `exam_questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_section_id` bigint(20) UNSIGNED NOT NULL,
  `question_version_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `marks` decimal(12,4) NOT NULL,
  `negative_marks` decimal(12,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_questions`
--

INSERT INTO `exam_questions` (`id`, `tenant_id`, `exam_section_id`, `question_version_id`, `position`, `marks`, `negative_marks`, `created_at`, `updated_at`) VALUES
(2, 1, 3, 1, 1, 2.0000, NULL, '2026-12-11 06:28:09', '2026-12-11 06:29:05'),
(3, 1, 3, 3, 2, 2.0000, NULL, '2026-12-11 06:28:09', '2026-12-11 06:29:31'),
(4, 1, 3, 5, 3, 2.0000, NULL, '2026-12-11 06:28:09', '2026-12-11 06:28:09'),
(5, 1, 3, 6, 4, 2.0000, NULL, '2026-12-11 06:28:09', '2026-12-11 06:28:09'),
(6, 1, 3, 9, 5, 2.0000, NULL, '2026-12-11 06:28:09', '2026-12-11 06:28:09'),
(7, 1, 4, 2, 1, 2.0000, NULL, '2026-12-12 10:45:20', '2026-12-12 10:45:20'),
(8, 1, 4, 5, 2, 2.0000, NULL, '2026-12-12 10:45:20', '2026-12-12 10:45:20'),
(9, 1, 4, 6, 3, 2.0000, NULL, '2026-12-12 10:45:20', '2026-12-12 10:45:20'),
(10, 1, 5, 12, 1, 5.0000, NULL, '2026-12-12 10:51:44', '2026-12-12 10:51:44'),
(11, 1, 5, 16, 2, 5.0000, NULL, '2026-12-12 10:51:44', '2026-12-12 10:51:44');

-- --------------------------------------------------------

--
-- Table structure for table `exam_question_pools`
--

CREATE TABLE `exam_question_pools` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_section_id` bigint(20) UNSIGNED NOT NULL,
  `question_bank_id` bigint(20) UNSIGNED NOT NULL,
  `topic_id` bigint(20) UNSIGNED DEFAULT NULL,
  `difficulty` varchar(255) DEFAULT NULL,
  `question_count` int(10) UNSIGNED NOT NULL,
  `marks` decimal(12,4) NOT NULL,
  `negative_marks` decimal(12,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_question_pools`
--

INSERT INTO `exam_question_pools` (`id`, `tenant_id`, `exam_section_id`, `question_bank_id`, `topic_id`, `difficulty`, `question_count`, `marks`, `negative_marks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, NULL, NULL, 5, 2.0000, NULL, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(2, 1, 2, 1, NULL, NULL, 10, 1.0000, NULL, '2026-12-10 12:34:45', '2026-12-10 12:34:45');

-- --------------------------------------------------------

--
-- Table structure for table `exam_results`
--

CREATE TABLE `exam_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_attempt_id` bigint(20) UNSIGNED NOT NULL,
  `score` decimal(12,4) NOT NULL,
  `max_score` decimal(12,4) NOT NULL,
  `percentage` decimal(12,4) NOT NULL,
  `grade` varchar(255) DEFAULT NULL,
  `passed` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_results`
--

INSERT INTO `exam_results` (`id`, `tenant_id`, `exam_attempt_id`, `score`, `max_score`, `percentage`, `grade`, `passed`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0.0000, 10.0000, 0.0000, NULL, 0, 'graded', NULL, '2026-12-11 08:55:00', '2026-12-11 09:39:05'),
(2, 1, 2, 8.0000, 10.0000, 80.0000, NULL, 1, 'graded', NULL, '2026-12-11 09:04:09', '2026-12-11 09:39:05'),
(3, 1, 3, 6.0000, 10.0000, 60.0000, NULL, 1, 'graded', '2026-12-11 11:08:26', '2026-12-11 10:08:26', '2026-12-11 10:08:26'),
(4, 1, 4, 0.0000, 10.0000, 0.0000, NULL, 0, 'graded', NULL, '2026-12-12 09:01:34', '2026-12-12 09:01:34'),
(5, 1, 5, 7.0000, 10.0000, 70.0000, NULL, 1, 'graded', NULL, '2026-12-12 09:12:20', '2026-12-12 09:12:20'),
(6, 1, 6, 6.0000, 10.0000, 60.0000, NULL, 1, 'graded', NULL, '2026-12-12 09:38:00', '2026-12-12 09:38:00');

-- --------------------------------------------------------

--
-- Table structure for table `exam_result_adjustments`
--

CREATE TABLE `exam_result_adjustments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_result_id` bigint(20) UNSIGNED NOT NULL,
  `adjusted_by_id` bigint(20) UNSIGNED NOT NULL,
  `previous_score` decimal(12,4) NOT NULL,
  `new_score` decimal(12,4) NOT NULL,
  `reason` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedules`
--

CREATE TABLE `exam_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `examination_id` bigint(20) UNSIGNED NOT NULL,
  `opens_at` datetime NOT NULL,
  `closes_at` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_schedules`
--

INSERT INTO `exam_schedules` (`id`, `tenant_id`, `examination_id`, `opens_at`, `closes_at`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, '2026-12-11 07:28:00', '2026-12-13 16:00:00', 'scheduled', '2026-12-11 06:34:01', '2026-12-12 09:35:50'),
(2, 1, 5, '2026-12-12 11:52:00', '2026-12-13 10:59:00', 'scheduled', '2026-12-12 10:54:27', '2026-12-12 10:54:27');

-- --------------------------------------------------------

--
-- Table structure for table `exam_sections`
--

CREATE TABLE `exam_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `examination_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `duration_seconds` int(10) UNSIGNED DEFAULT NULL,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_sections`
--

INSERT INTO `exam_sections` (`id`, `tenant_id`, `examination_id`, `subject_id`, `title`, `position`, `duration_seconds`, `settings`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 'Practice questions', 1, NULL, NULL, '2026-12-10 12:33:36', '2026-12-10 12:33:36'),
(2, 1, 3, 1, 'Practice questions', 1, NULL, NULL, '2026-12-10 12:34:45', '2026-12-10 12:34:45'),
(3, 1, 4, 1, 'Section A — Mathematics', 1, NULL, '{\"instructions\":\"\"}', '2026-12-10 13:18:08', '2026-12-10 13:18:08'),
(4, 1, 5, 1, 'A — Objective Questions', 1, NULL, '{\"instructions\":\"Answer all questions in this section by selecting the correct option.\"}', '2026-12-12 10:15:04', '2026-12-12 10:15:04'),
(5, 1, 5, 1, 'B — Theory Questions', 2, NULL, '{\"instructions\":\"Answer all questions in this section. Provide clear explanations and show your workings where applicable.\"}', '2026-12-12 10:15:33', '2026-12-12 10:15:33');

-- --------------------------------------------------------

--
-- Table structure for table `faculties`
--

CREATE TABLE `faculties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active'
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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `position` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `module_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_required` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `icon` varchar(255) DEFAULT NULL,
  `unit` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `default_limit` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `module_id`, `code`, `name`, `description`, `is_active`, `is_required`, `sort_order`, `icon`, `unit`, `created_at`, `updated_at`, `default_limit`) VALUES
(1, 1, 'cbt.core', 'Core CBT engine', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(2, 1, 'cbt.candidates', 'Candidate management', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(3, 1, 'cbt.question_bank', 'Question bank', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(4, 1, 'cbt.question_import', 'Bulk question import', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(5, 1, 'cbt.scheduled_exams', 'Scheduled examinations', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(6, 1, 'cbt.practice_tests', 'Practice tests', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(7, 1, 'cbt.exam_monitoring', 'Live examination monitoring', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(8, 1, 'cbt.exam_centres', 'Examination centres', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(9, 1, 'cbt.advanced_results', 'Advanced result analytics', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(10, 2, 'elearning.core', 'Core e-learning', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(11, 2, 'elearning.courses', 'Course management', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(12, 2, 'elearning.video_lessons', 'Hosted video lessons', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(13, 2, 'elearning.assignments', 'Assignments', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(14, 2, 'elearning.course_assessments', 'Course assessments', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(15, 2, 'elearning.cohorts', 'Cohorts', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(16, 2, 'elearning.live_classes', 'Live classes', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(17, 2, 'elearning.learning_paths', 'Learning paths', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(18, 3, 'commerce.storefront', 'Public storefront', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(19, 3, 'commerce.course_sales', 'Course sales', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(20, 3, 'commerce.digital_products', 'Digital products', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(21, 3, 'commerce.payment_collection', 'Payment collection', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(22, 4, 'certification.generator', 'Certificate generation', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(23, 4, 'certification.verification', 'Certificate verification', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(24, 5, 'community.discussions', 'Discussion boards', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(25, 5, 'community.messaging', 'Messaging', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(26, 6, 'branding.custom_domain', 'Custom domain', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(27, 6, 'branding.white_label', 'White-label branding', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(28, 7, 'analytics.advanced', 'Advanced analytics', NULL, 1, 0, 0, NULL, NULL, '2026-12-09 08:46:05', '2026-12-09 08:46:05', NULL),
(29, 1, 'cbt.ai_grading', 'AI-assisted grading', 'Optional examiner-requested grading suggestions. Human approval required.', 1, 0, 0, NULL, 'requests/day', '2026-12-12 11:16:53', '2026-12-12 11:16:53', 20);

-- --------------------------------------------------------

--
-- Table structure for table `feature_dependencies`
--

CREATE TABLE `feature_dependencies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `feature_id` bigint(20) UNSIGNED NOT NULL,
  `required_feature_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feature_dependencies`
--

INSERT INTO `feature_dependencies` (`id`, `feature_id`, `required_feature_id`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(2, 3, 1, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(3, 4, 3, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(4, 5, 1, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(5, 5, 2, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(6, 5, 3, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(7, 6, 1, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(8, 6, 3, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(9, 7, 5, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(10, 8, 5, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(11, 9, 1, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(12, 11, 10, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(13, 12, 11, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(14, 13, 11, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(15, 14, 11, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(16, 15, 11, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(17, 16, 15, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(18, 17, 11, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(19, 19, 18, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(20, 19, 11, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(21, 19, 21, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(22, 20, 18, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(23, 20, 21, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(24, 23, 22, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(25, 29, 1, '2026-12-12 11:16:53', '2026-12-12 11:16:53');

-- --------------------------------------------------------

--
-- Table structure for table `feature_prices`
--

CREATE TABLE `feature_prices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `feature_id` bigint(20) UNSIGNED NOT NULL,
  `currency` char(3) NOT NULL,
  `billing_cycle` varchar(255) NOT NULL,
  `recurring_minor` bigint(20) UNSIGNED NOT NULL,
  `setup_minor` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `effective_at` datetime NOT NULL,
  `retired_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `feature_prices`
--

INSERT INTO `feature_prices` (`id`, `feature_id`, `currency`, `billing_cycle`, `recurring_minor`, `setup_minor`, `effective_at`, `retired_at`, `created_at`, `updated_at`) VALUES
(1, 9, 'NGN', 'monthly', 250000, 0, '2026-12-09 10:51:11', NULL, '2026-12-09 09:51:11', '2026-12-09 09:51:11'),
(2, 4, 'NGN', 'monthly', 250000, 0, '2026-12-09 11:59:44', NULL, '2026-12-09 10:59:44', '2026-12-09 10:59:44'),
(3, 2, 'NGN', 'monthly', 100000, 0, '2026-12-09 11:59:56', NULL, '2026-12-09 10:59:56', '2026-12-09 10:59:56'),
(4, 1, 'NGN', 'monthly', 300000, 0, '2026-12-09 12:00:05', NULL, '2026-12-09 11:00:05', '2026-12-09 11:00:05'),
(5, 8, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:00:14', NULL, '2026-12-09 11:00:14', '2026-12-09 11:00:14'),
(6, 7, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:00:23', NULL, '2026-12-09 11:00:23', '2026-12-09 11:00:23'),
(7, 6, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:00:47', NULL, '2026-12-09 11:00:47', '2026-12-09 11:00:47'),
(8, 3, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:00:56', NULL, '2026-12-09 11:00:56', '2026-12-09 11:00:56'),
(9, 5, 'NGN', 'monthly', 300000, 0, '2026-12-09 12:01:05', NULL, '2026-12-09 11:01:05', '2026-12-09 11:01:05'),
(10, 13, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:01:22', NULL, '2026-12-09 11:01:22', '2026-12-09 11:01:22'),
(11, 15, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:01:45', NULL, '2026-12-09 11:01:45', '2026-12-09 11:01:45'),
(12, 10, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:01:55', NULL, '2026-12-09 11:01:55', '2026-12-09 11:01:55'),
(13, 14, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:02:04', NULL, '2026-12-09 11:02:04', '2026-12-09 11:02:04'),
(14, 11, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:02:22', NULL, '2026-12-09 11:02:22', '2026-12-09 11:02:22'),
(15, 12, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:02:31', NULL, '2026-12-09 11:02:31', '2026-12-09 11:02:31'),
(16, 17, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:02:44', NULL, '2026-12-09 11:02:44', '2026-12-09 11:02:44'),
(17, 16, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:02:52', NULL, '2026-12-09 11:02:52', '2026-12-09 11:02:52'),
(18, 19, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:02:59', NULL, '2026-12-09 11:02:59', '2026-12-09 11:02:59'),
(19, 20, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:03:07', NULL, '2026-12-09 11:03:07', '2026-12-09 11:03:07'),
(20, 21, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:03:15', NULL, '2026-12-09 11:03:15', '2026-12-09 11:03:15'),
(21, 18, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:06:07', NULL, '2026-12-09 11:06:07', '2026-12-09 11:06:07'),
(22, 22, 'NGN', 'monthly', 250000, 0, '2026-12-09 12:06:20', NULL, '2026-12-09 11:06:20', '2026-12-09 11:06:20'),
(23, 23, 'NGN', 'monthly', 300000, 0, '2026-12-09 12:06:30', NULL, '2026-12-09 11:06:30', '2026-12-09 11:06:30'),
(24, 24, 'NGN', 'monthly', 300000, 0, '2026-12-09 12:06:41', NULL, '2026-12-09 11:06:41', '2026-12-09 11:06:41'),
(25, 25, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:06:54', NULL, '2026-12-09 11:06:54', '2026-12-09 11:06:54'),
(26, 26, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:07:02', NULL, '2026-12-09 11:07:02', '2026-12-09 11:07:02'),
(27, 27, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:07:14', NULL, '2026-12-09 11:07:14', '2026-12-09 11:07:14'),
(28, 28, 'NGN', 'monthly', 500000, 0, '2026-12-09 12:07:27', NULL, '2026-12-09 11:07:27', '2026-12-09 11:07:27');

-- --------------------------------------------------------

--
-- Table structure for table `grading_scales`
--

CREATE TABLE `grading_scales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `bands` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`bands`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_profiles`
--

CREATE TABLE `instructor_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `bio` text DEFAULT NULL,
  `photo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invigilator_assignments`
--

CREATE TABLE `invigilator_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `exam_schedule_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `exam_hall_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED DEFAULT NULL,
  `number` varchar(255) NOT NULL,
  `currency` char(3) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `subtotal_minor` bigint(20) UNSIGNED NOT NULL,
  `discount_minor` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `tax_minor` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `total_minor` bigint(20) UNSIGNED NOT NULL,
  `due_at` datetime DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `unit_minor` bigint(20) UNSIGNED NOT NULL,
  `total_minor` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `learning_paths`
--

CREATE TABLE `learning_paths` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `learning_path_courses`
--

CREATE TABLE `learning_path_courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `learning_path_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ledger_entries`
--

CREATE TABLE `ledger_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `settlement_id` bigint(20) UNSIGNED DEFAULT NULL,
  `currency` char(3) NOT NULL,
  `amount_minor` bigint(20) UNSIGNED NOT NULL,
  `direction` varchar(255) NOT NULL,
  `account` varchar(255) NOT NULL,
  `reference` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `course_section_id` bigint(20) UNSIGNED NOT NULL,
  `video_asset_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `body` longtext DEFAULT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `duration_seconds` int(10) UNSIGNED DEFAULT NULL,
  `is_preview` tinyint(1) NOT NULL DEFAULT 0,
  `drip_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_bookmarks`
--

CREATE TABLE `lesson_bookmarks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_notes`
--

CREATE TABLE `lesson_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `body` text NOT NULL,
  `position_seconds` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_progress`
--

CREATE TABLE `lesson_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `position_seconds` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `completed_at` datetime DEFAULT NULL,
  `last_viewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_resources`
--

CREATE TABLE `lesson_resources` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` bigint(20) UNSIGNED NOT NULL,
  `media_file_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `live_sessions`
--

CREATE TABLE `live_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `cohort_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `provider` varchar(255) DEFAULT NULL,
  `join_url` text DEFAULT NULL,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `media_files`
--

CREATE TABLE `media_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `uploaded_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `disk` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `mime_type` varchar(255) NOT NULL,
  `size_bytes` bigint(20) UNSIGNED NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `checksum` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` bigint(20) UNSIGNED NOT NULL,
  `body` longtext NOT NULL,
  `media_file_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(4, '2026_12_09_100001_create_emnex_core_tables', 2),
(5, '2026_12_09_100002_create_emnex_billing_tables', 2),
(6, '2026_12_09_100003_create_emnex_cbt_tables', 2),
(7, '2026_12_09_100004_create_emnex_learning_tables', 2),
(8, '2026_12_09_100005_create_emnex_live_tables', 2),
(9, '2026_12_09_100006_create_emnex_commerce_tables', 2),
(10, '2026_12_09_100007_create_emnex_certification_tables', 2),
(11, '2026_12_09_100008_create_emnex_communication_tables', 2),
(12, '2026_12_09_100009_create_emnex_storefront_tables', 2),
(13, '2026_12_09_100010_create_emnex_support_tables', 2),
(14, '2026_12_09_100011_add_default_limit_to_features', 3),
(15, '2026_12_09_100012_add_security_fields', 4),
(16, '2026_12_09_100013_add_permission_registry_metadata', 5),
(17, '2026_12_09_130000_add_password_management_to_users', 6),
(18, '2026_12_09_140000_create_question_import_receipts', 7),
(19, '2026_12_09_150000_add_question_repository_controls', 8),
(20, '2026_12_09_160000_create_institutional_academic_structure', 9),
(21, '2026_12_09_170000_add_exam_management_fields', 10),
(22, '2026_12_10_100000_flexible_academic_structure', 11),
(23, '2026_12_11_080000_add_exam_negative_marks_overrides', 12),
(24, '2026_12_11_090000_allow_email_less_student_accounts', 13),
(25, '2026_12_11_110000_add_student_login_ids', 14),
(26, '2026_12_11_120000_allow_untimed_practice_attempts', 15),
(27, '2026_12_12_130000_create_ai_grading_requests', 16);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `code`, `name`, `description`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'cbt', 'Cbt', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(2, 'elearning', 'Elearning', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(3, 'commerce', 'Commerce', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(4, 'certification', 'Certification', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(5, 'community', 'Community', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(6, 'branding', 'Branding', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05'),
(7, 'analytics', 'Analytics', NULL, 1, 0, '2026-12-09 08:46:05', '2026-12-09 08:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `navigation_items`
--

CREATE TABLE `navigation_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `feature_id` bigint(20) UNSIGNED DEFAULT NULL,
  `permission_id` bigint(20) UNSIGNED DEFAULT NULL,
  `area` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `route_name` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_preferences`
--

CREATE TABLE `notification_preferences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `channel` varchar(255) NOT NULL,
  `event` varchar(255) NOT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `number` varchar(255) NOT NULL,
  `currency` char(3) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `subtotal_minor` bigint(20) UNSIGNED NOT NULL,
  `discount_minor` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `tax_minor` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `total_minor` bigint(20) UNSIGNED NOT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_minor` bigint(20) UNSIGNED NOT NULL,
  `total_minor` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

CREATE TABLE `order_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `reference` varchar(255) NOT NULL,
  `currency` char(3) NOT NULL,
  `amount_minor` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `reference` varchar(255) NOT NULL,
  `amount_minor` bigint(20) UNSIGNED NOT NULL,
  `currency` char(3) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_methods`
--

CREATE TABLE `payment_methods` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `provider_reference` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `scope` varchar(20) NOT NULL DEFAULT 'tenant',
  `module_code` varchar(100) DEFAULT NULL,
  `feature_code` varchar(255) DEFAULT NULL,
  `action_code` varchar(100) DEFAULT NULL,
  `is_implemented` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `code`, `name`, `created_at`, `updated_at`, `scope`, `module_code`, `feature_code`, `action_code`, `is_implemented`) VALUES
(1, 'admin.dashboard', 'Dashboard — tenant admin', '2026-12-09 08:57:55', '2026-12-09 10:38:35', 'tenant', 'tenant_admin', NULL, 'dashboard', 1),
(2, 'dashboard.view', 'View — dashboard', NULL, '2026-12-09 10:38:35', 'platform', 'dashboard', NULL, 'view', 1),
(3, 'users.view', 'View — users', NULL, '2026-12-09 10:38:35', 'platform', 'users', NULL, 'view', 1),
(4, 'roles.view', 'View — roles', NULL, '2026-12-09 10:38:35', 'platform', 'roles', NULL, 'view', 1),
(5, 'permissions.view', 'View — permissions', NULL, '2026-12-09 10:38:35', 'platform', 'permissions', NULL, 'view', 1),
(6, 'modules.view', 'View — modules', NULL, '2026-12-09 10:38:35', 'platform', 'modules', NULL, 'view', 1),
(7, 'modules.create', 'Create — modules', NULL, '2026-12-09 10:38:35', 'platform', 'modules', NULL, 'create', 1),
(8, 'modules.edit', 'Edit — modules', NULL, '2026-12-09 10:38:35', 'platform', 'modules', NULL, 'edit', 1),
(9, 'modules.toggle_status', 'Toggle status — modules', NULL, '2026-12-09 10:38:35', 'platform', 'modules', NULL, 'toggle_status', 1),
(10, 'features.view', 'View — features', NULL, '2026-12-09 10:38:35', 'platform', 'features', NULL, 'view', 1),
(11, 'features.create', 'Create — features', NULL, '2026-12-09 10:38:35', 'platform', 'features', NULL, 'create', 1),
(12, 'features.edit', 'Edit — features', NULL, '2026-12-09 10:38:35', 'platform', 'features', NULL, 'edit', 1),
(13, 'features.dependencies', 'Dependencies — features', NULL, '2026-12-09 10:38:35', 'platform', 'features', NULL, 'dependencies', 1),
(14, 'features.toggle_status', 'Toggle status — features', NULL, '2026-12-09 10:38:35', 'platform', 'features', NULL, 'toggle_status', 1),
(15, 'pricing.view', 'View — pricing', NULL, '2026-12-09 10:38:35', 'platform', 'pricing', NULL, 'view', 1),
(16, 'pricing.create', 'Create — pricing', NULL, '2026-12-09 10:38:35', 'platform', 'pricing', NULL, 'create', 1),
(17, 'activity.view', 'View — activity', NULL, '2026-12-09 10:38:35', 'platform', 'activity', NULL, 'view', 1),
(18, 'activity.details', 'Details — activity', NULL, '2026-12-09 10:38:35', 'platform', 'activity', NULL, 'details', 1),
(19, 'activity.export', 'Export — activity', NULL, '2026-12-09 10:38:35', 'platform', 'activity', NULL, 'export', 1),
(20, 'clients.view', 'View — clients', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'clients', NULL, 'view', 1),
(21, 'clients.create', 'Create — clients', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'clients', NULL, 'create', 1),
(22, 'clients.edit', 'Edit — clients', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'clients', NULL, 'edit', 1),
(23, 'clients.suspend', 'Suspend — clients', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'clients', NULL, 'suspend', 1),
(24, 'clients.memberships', 'Memberships — clients', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'clients', NULL, 'memberships', 1),
(25, 'subscriptions.view', 'View — subscriptions', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'subscriptions', NULL, 'view', 1),
(26, 'subscriptions.create', 'Create — subscriptions', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'subscriptions', NULL, 'create', 1),
(27, 'subscriptions.modify', 'Modify — subscriptions', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'platform', 'subscriptions', NULL, 'modify', 1),
(28, 'subscriptions.cancel', 'Cancel — subscriptions', '2026-12-09 10:38:35', '2026-12-09 10:54:02', 'platform', 'subscriptions', NULL, 'cancel', 1),
(29, 'invoices.view', 'View — invoices', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'invoices', NULL, 'view', 0),
(30, 'invoices.create', 'Create — invoices', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'invoices', NULL, 'create', 0),
(31, 'invoices.export', 'Export — invoices', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'invoices', NULL, 'export', 0),
(32, 'payments.view', 'View — payments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'payments', NULL, 'view', 0),
(33, 'payments.record', 'Record — payments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'payments', NULL, 'record', 0),
(34, 'payments.refund', 'Refund — payments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'payments', NULL, 'refund', 0),
(35, 'payments.export', 'Export — payments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'platform', 'payments', NULL, 'export', 0),
(36, 'settings.view', 'View — settings', '2026-12-09 10:38:35', '2026-12-09 12:58:15', 'platform', 'settings', NULL, 'view', 1),
(37, 'settings.edit', 'Edit — settings', '2026-12-09 10:38:35', '2026-12-09 12:58:15', 'platform', 'settings', NULL, 'edit', 1),
(38, 'tenant.users.view', 'View — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'view', 1),
(39, 'tenant.users.create', 'Create — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'create', 1),
(40, 'tenant.users.edit', 'Edit — tenant admin', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'tenant_admin', NULL, 'edit', 0),
(41, 'tenant.users.suspend', 'Suspend — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'suspend', 1),
(42, 'tenant.users.assign_roles', 'Assign roles — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'assign_roles', 1),
(43, 'tenant.roles.view', 'View — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'view', 1),
(44, 'tenant.roles.create', 'Create — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'create', 1),
(45, 'tenant.roles.edit', 'Edit — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'edit', 1),
(46, 'tenant.roles.assign_permissions', 'Assign permissions — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'assign_permissions', 1),
(47, 'tenant.activity.view', 'View — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'view', 1),
(48, 'tenant.activity.details', 'Details — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'details', 1),
(49, 'tenant.activity.export', 'Export — tenant admin', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'tenant_admin', NULL, 'export', 0),
(50, 'tenant.settings.edit', 'Edit — tenant admin', '2026-12-09 10:38:35', '2026-12-09 11:20:20', 'tenant', 'tenant_admin', NULL, 'edit', 1),
(51, 'cbt.core.access', 'Access — cbt core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.core', 'access', 0),
(52, 'cbt.core.view', 'View — cbt core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.core', 'view', 0),
(53, 'cbt.core.attempt', 'Attempt — cbt core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.core', 'attempt', 0),
(54, 'cbt.core.submit', 'Submit — cbt core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.core', 'submit', 0),
(55, 'cbt.core.results_view', 'Results view — cbt core', '2026-12-09 10:38:35', '2026-12-11 09:35:41', 'tenant', 'cbt', 'cbt.core', 'results_view', 1),
(56, 'cbt.core.results_release', 'Results release — cbt core', '2026-12-09 10:38:35', '2026-12-11 09:35:41', 'tenant', 'cbt', 'cbt.core', 'results_release', 1),
(57, 'cbt.candidates.access', 'Access — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.candidates', 'access', 0),
(58, 'cbt.candidates.view', 'View — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'view', 1),
(59, 'cbt.candidates.create', 'Create — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'create', 1),
(60, 'cbt.candidates.edit', 'Edit — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'edit', 1),
(61, 'cbt.candidates.deactivate', 'Deactivate — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'deactivate', 1),
(62, 'cbt.candidates.import', 'Import — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'import', 1),
(63, 'cbt.candidates.export', 'Export — cbt candidates', '2026-12-09 10:38:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'export', 1),
(64, 'cbt.question_bank.access', 'Access — cbt question bank', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.question_bank', 'access', 0),
(65, 'cbt.question_bank.view', 'View — cbt question bank', '2026-12-09 10:38:35', '2026-12-09 13:19:31', 'tenant', 'cbt', 'cbt.question_bank', 'view', 1),
(66, 'cbt.question_bank.create', 'Create — cbt question bank', '2026-12-09 10:38:35', '2026-12-09 13:19:31', 'tenant', 'cbt', 'cbt.question_bank', 'create', 1),
(67, 'cbt.question_bank.edit', 'Edit — cbt question bank', '2026-12-09 10:38:35', '2026-12-09 13:19:31', 'tenant', 'cbt', 'cbt.question_bank', 'edit', 1),
(68, 'cbt.question_bank.delete', 'Delete — cbt question bank', '2026-12-09 10:38:35', '2026-12-09 13:19:31', 'tenant', 'cbt', 'cbt.question_bank', 'delete', 1),
(69, 'cbt.question_bank.export', 'Export — cbt question bank', '2026-12-09 10:38:35', '2026-12-09 13:19:31', 'tenant', 'cbt', 'cbt.question_bank', 'export', 1),
(70, 'cbt.question_import.access', 'Access — cbt question import', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.question_import', 'access', 0),
(71, 'cbt.question_import.import', 'Import — cbt question import', '2026-12-09 10:38:35', '2026-12-09 13:19:31', 'tenant', 'cbt', 'cbt.question_import', 'import', 1),
(72, 'cbt.scheduled_exams.access', 'Access — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.scheduled_exams', 'access', 0),
(73, 'cbt.scheduled_exams.view', 'View — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'view', 1),
(74, 'cbt.scheduled_exams.create', 'Create — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'create', 1),
(75, 'cbt.scheduled_exams.edit', 'Edit — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'edit', 1),
(76, 'cbt.scheduled_exams.delete', 'Delete — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'delete', 1),
(77, 'cbt.scheduled_exams.publish', 'Publish — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'publish', 1),
(78, 'cbt.scheduled_exams.schedule', 'Schedule — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'schedule', 1),
(79, 'cbt.scheduled_exams.cancel', 'Cancel — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'cancel', 1),
(80, 'cbt.scheduled_exams.assign', 'Assign — cbt scheduled exams', '2026-12-09 10:38:35', '2026-12-09 14:25:29', 'tenant', 'cbt', 'cbt.scheduled_exams', 'assign', 1),
(81, 'cbt.practice_tests.access', 'Access — cbt practice tests', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.practice_tests', 'access', 0),
(82, 'cbt.practice_tests.view', 'View — cbt practice tests', '2026-12-09 10:38:35', '2026-12-10 12:29:52', 'tenant', 'cbt', 'cbt.practice_tests', 'view', 1),
(83, 'cbt.practice_tests.create', 'Create — cbt practice tests', '2026-12-09 10:38:35', '2026-12-10 12:29:52', 'tenant', 'cbt', 'cbt.practice_tests', 'create', 1),
(84, 'cbt.practice_tests.edit', 'Edit — cbt practice tests', '2026-12-09 10:38:35', '2026-12-10 12:29:52', 'tenant', 'cbt', 'cbt.practice_tests', 'edit', 1),
(85, 'cbt.practice_tests.publish', 'Publish — cbt practice tests', '2026-12-09 10:38:35', '2026-12-10 12:29:52', 'tenant', 'cbt', 'cbt.practice_tests', 'publish', 1),
(86, 'cbt.practice_tests.attempt', 'Attempt — cbt practice tests', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.practice_tests', 'attempt', 0),
(87, 'cbt.practice_tests.submit', 'Submit — cbt practice tests', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.practice_tests', 'submit', 0),
(88, 'cbt.exam_monitoring.access', 'Access — cbt exam monitoring', '2026-12-09 10:38:35', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'access', 1),
(89, 'cbt.exam_monitoring.monitor', 'Monitor — cbt exam monitoring', '2026-12-09 10:38:35', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'monitor', 1),
(90, 'cbt.exam_monitoring.flag', 'Flag — cbt exam monitoring', '2026-12-09 10:38:35', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'flag', 1),
(91, 'cbt.exam_monitoring.terminate_attempt', 'Terminate attempt — cbt exam monitoring', '2026-12-09 10:38:35', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'terminate_attempt', 1),
(92, 'cbt.exam_centres.access', 'Access — cbt exam centres', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.exam_centres', 'access', 0),
(93, 'cbt.exam_centres.view', 'View — cbt exam centres', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.exam_centres', 'view', 0),
(94, 'cbt.exam_centres.create', 'Create — cbt exam centres', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.exam_centres', 'create', 0),
(95, 'cbt.exam_centres.edit', 'Edit — cbt exam centres', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.exam_centres', 'edit', 0),
(96, 'cbt.exam_centres.deactivate', 'Deactivate — cbt exam centres', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.exam_centres', 'deactivate', 0),
(97, 'cbt.exam_centres.assign', 'Assign — cbt exam centres', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.exam_centres', 'assign', 0),
(98, 'cbt.advanced_results.access', 'Access — cbt advanced results', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.advanced_results', 'access', 0),
(99, 'cbt.advanced_results.view', 'View — cbt advanced results', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'cbt', 'cbt.advanced_results', 'view', 0),
(100, 'cbt.advanced_results.generate', 'Generate — cbt advanced results', '2026-12-09 10:38:35', '2026-12-12 10:00:08', 'tenant', 'cbt', 'cbt.advanced_results', 'generate', 1),
(101, 'cbt.advanced_results.export', 'Export — cbt advanced results', '2026-12-09 10:38:35', '2026-12-11 09:35:41', 'tenant', 'cbt', 'cbt.advanced_results', 'export', 1),
(102, 'elearning.core.access', 'Access — elearning core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.core', 'access', 0),
(103, 'elearning.core.view', 'View — elearning core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.core', 'view', 0),
(104, 'elearning.core.enroll', 'Enroll — elearning core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.core', 'enroll', 0),
(105, 'elearning.core.learn', 'Learn — elearning core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.core', 'learn', 0),
(106, 'elearning.core.progress_view', 'Progress view — elearning core', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.core', 'progress_view', 0),
(107, 'elearning.courses.access', 'Access — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'access', 0),
(108, 'elearning.courses.view', 'View — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'view', 0),
(109, 'elearning.courses.create', 'Create — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'create', 0),
(110, 'elearning.courses.edit', 'Edit — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'edit', 0),
(111, 'elearning.courses.delete', 'Delete — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'delete', 0),
(112, 'elearning.courses.publish', 'Publish — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'publish', 0),
(113, 'elearning.courses.manage_lessons', 'Manage lessons — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'manage_lessons', 0),
(114, 'elearning.courses.manage_students', 'Manage students — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'manage_students', 0),
(115, 'elearning.courses.manage_instructors', 'Manage instructors — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'manage_instructors', 0),
(116, 'elearning.courses.enroll', 'Enroll — elearning courses', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.courses', 'enroll', 0),
(117, 'elearning.video_lessons.access', 'Access — elearning video lessons', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.video_lessons', 'access', 0),
(118, 'elearning.video_lessons.view', 'View — elearning video lessons', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.video_lessons', 'view', 0),
(119, 'elearning.video_lessons.upload', 'Upload — elearning video lessons', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.video_lessons', 'upload', 0),
(120, 'elearning.video_lessons.edit', 'Edit — elearning video lessons', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.video_lessons', 'edit', 0),
(121, 'elearning.video_lessons.delete', 'Delete — elearning video lessons', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.video_lessons', 'delete', 0),
(122, 'elearning.assignments.access', 'Access — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'access', 0),
(123, 'elearning.assignments.view', 'View — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'view', 0),
(124, 'elearning.assignments.create', 'Create — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'create', 0),
(125, 'elearning.assignments.edit', 'Edit — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'edit', 0),
(126, 'elearning.assignments.delete', 'Delete — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'delete', 0),
(127, 'elearning.assignments.submit', 'Submit — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'submit', 0),
(128, 'elearning.assignments.grade', 'Grade — elearning assignments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.assignments', 'grade', 0),
(129, 'elearning.course_assessments.access', 'Access — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'access', 0),
(130, 'elearning.course_assessments.view', 'View — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'view', 0),
(131, 'elearning.course_assessments.create', 'Create — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'create', 0),
(132, 'elearning.course_assessments.edit', 'Edit — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'edit', 0),
(133, 'elearning.course_assessments.publish', 'Publish — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'publish', 0),
(134, 'elearning.course_assessments.attempt', 'Attempt — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'attempt', 0),
(135, 'elearning.course_assessments.grade', 'Grade — elearning course assessments', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.course_assessments', 'grade', 0),
(136, 'elearning.cohorts.access', 'Access — elearning cohorts', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.cohorts', 'access', 0),
(137, 'elearning.cohorts.view', 'View — elearning cohorts', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.cohorts', 'view', 0),
(138, 'elearning.cohorts.create', 'Create — elearning cohorts', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.cohorts', 'create', 0),
(139, 'elearning.cohorts.edit', 'Edit — elearning cohorts', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.cohorts', 'edit', 0),
(140, 'elearning.cohorts.archive', 'Archive — elearning cohorts', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.cohorts', 'archive', 0),
(141, 'elearning.cohorts.manage_members', 'Manage members — elearning cohorts', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.cohorts', 'manage_members', 0),
(142, 'elearning.live_classes.access', 'Access — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'access', 0),
(143, 'elearning.live_classes.view', 'View — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'view', 0),
(144, 'elearning.live_classes.schedule', 'Schedule — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'schedule', 0),
(145, 'elearning.live_classes.edit', 'Edit — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'edit', 0),
(146, 'elearning.live_classes.cancel', 'Cancel — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'cancel', 0),
(147, 'elearning.live_classes.join', 'Join — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'join', 0),
(148, 'elearning.live_classes.host', 'Host — elearning live classes', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.live_classes', 'host', 0),
(149, 'elearning.learning_paths.access', 'Access — elearning learning paths', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.learning_paths', 'access', 0),
(150, 'elearning.learning_paths.view', 'View — elearning learning paths', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.learning_paths', 'view', 0),
(151, 'elearning.learning_paths.create', 'Create — elearning learning paths', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.learning_paths', 'create', 0),
(152, 'elearning.learning_paths.edit', 'Edit — elearning learning paths', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.learning_paths', 'edit', 0),
(153, 'elearning.learning_paths.publish', 'Publish — elearning learning paths', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.learning_paths', 'publish', 0),
(154, 'elearning.learning_paths.assign', 'Assign — elearning learning paths', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'elearning', 'elearning.learning_paths', 'assign', 0),
(155, 'commerce.storefront.access', 'Access — commerce storefront', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.storefront', 'access', 0),
(156, 'commerce.storefront.view', 'View — commerce storefront', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.storefront', 'view', 0),
(157, 'commerce.storefront.edit', 'Edit — commerce storefront', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.storefront', 'edit', 0),
(158, 'commerce.storefront.publish', 'Publish — commerce storefront', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.storefront', 'publish', 0),
(159, 'commerce.course_sales.access', 'Access — commerce course sales', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.course_sales', 'access', 0),
(160, 'commerce.course_sales.view', 'View — commerce course sales', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.course_sales', 'view', 0),
(161, 'commerce.course_sales.manage_offers', 'Manage offers — commerce course sales', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.course_sales', 'manage_offers', 0),
(162, 'commerce.course_sales.manage_orders', 'Manage orders — commerce course sales', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.course_sales', 'manage_orders', 0),
(163, 'commerce.course_sales.export', 'Export — commerce course sales', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.course_sales', 'export', 0),
(164, 'commerce.digital_products.access', 'Access — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'access', 0),
(165, 'commerce.digital_products.view', 'View — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'view', 0),
(166, 'commerce.digital_products.create', 'Create — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'create', 0),
(167, 'commerce.digital_products.edit', 'Edit — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'edit', 0),
(168, 'commerce.digital_products.publish', 'Publish — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'publish', 0),
(169, 'commerce.digital_products.delete', 'Delete — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'delete', 0),
(170, 'commerce.digital_products.manage_orders', 'Manage orders — commerce digital products', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.digital_products', 'manage_orders', 0),
(171, 'commerce.payment_collection.access', 'Access — commerce payment collection', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.payment_collection', 'access', 0),
(172, 'commerce.payment_collection.view', 'View — commerce payment collection', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.payment_collection', 'view', 0),
(173, 'commerce.payment_collection.configure', 'Configure — commerce payment collection', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.payment_collection', 'configure', 0),
(174, 'commerce.payment_collection.record', 'Record — commerce payment collection', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.payment_collection', 'record', 0),
(175, 'commerce.payment_collection.refund', 'Refund — commerce payment collection', '2026-12-09 10:38:35', '2026-12-09 10:38:35', 'tenant', 'commerce', 'commerce.payment_collection', 'refund', 0),
(176, 'commerce.payment_collection.export', 'Export — commerce payment collection', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'commerce', 'commerce.payment_collection', 'export', 0),
(177, 'certification.generator.access', 'Access — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'access', 0),
(178, 'certification.generator.view', 'View — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'view', 0),
(179, 'certification.generator.create_template', 'Create template — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'create_template', 0),
(180, 'certification.generator.edit_template', 'Edit template — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'edit_template', 0),
(181, 'certification.generator.issue', 'Issue — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'issue', 0),
(182, 'certification.generator.revoke', 'Revoke — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'revoke', 0),
(183, 'certification.generator.download', 'Download — certification generator', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.generator', 'download', 0),
(184, 'certification.verification.access', 'Access — certification verification', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.verification', 'access', 0),
(185, 'certification.verification.view', 'View — certification verification', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.verification', 'view', 0),
(186, 'certification.verification.verify', 'Verify — certification verification', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'certification', 'certification.verification', 'verify', 0),
(187, 'community.discussions.access', 'Access — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'access', 0),
(188, 'community.discussions.view', 'View — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'view', 0),
(189, 'community.discussions.create', 'Create — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'create', 0),
(190, 'community.discussions.reply', 'Reply — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'reply', 0),
(191, 'community.discussions.edit', 'Edit — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'edit', 0),
(192, 'community.discussions.moderate', 'Moderate — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'moderate', 0),
(193, 'community.discussions.delete', 'Delete — community discussions', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.discussions', 'delete', 0),
(194, 'community.messaging.access', 'Access — community messaging', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.messaging', 'access', 0),
(195, 'community.messaging.view', 'View — community messaging', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.messaging', 'view', 0),
(196, 'community.messaging.send', 'Send — community messaging', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.messaging', 'send', 0),
(197, 'community.messaging.moderate', 'Moderate — community messaging', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'community', 'community.messaging', 'moderate', 0),
(198, 'branding.custom_domain.access', 'Access — branding custom domain', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.custom_domain', 'access', 0),
(199, 'branding.custom_domain.view', 'View — branding custom domain', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.custom_domain', 'view', 0),
(200, 'branding.custom_domain.configure', 'Configure — branding custom domain', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.custom_domain', 'configure', 0),
(201, 'branding.custom_domain.verify', 'Verify — branding custom domain', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.custom_domain', 'verify', 0),
(202, 'branding.custom_domain.remove', 'Remove — branding custom domain', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.custom_domain', 'remove', 0),
(203, 'branding.white_label.access', 'Access — branding white label', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.white_label', 'access', 0),
(204, 'branding.white_label.view', 'View — branding white label', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.white_label', 'view', 0),
(205, 'branding.white_label.edit', 'Edit — branding white label', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.white_label', 'edit', 0),
(206, 'branding.white_label.publish', 'Publish — branding white label', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'branding', 'branding.white_label', 'publish', 0),
(207, 'analytics.advanced.access', 'Access — analytics advanced', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'analytics', 'analytics.advanced', 'access', 0),
(208, 'analytics.advanced.view', 'View — analytics advanced', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'analytics', 'analytics.advanced', 'view', 0),
(209, 'analytics.advanced.generate', 'Generate — analytics advanced', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'analytics', 'analytics.advanced', 'generate', 0),
(210, 'analytics.advanced.export', 'Export — analytics advanced', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'tenant', 'analytics', 'analytics.advanced', 'export', 0),
(211, 'subscriptions.renew', 'Renew — subscriptions', '2026-12-09 11:20:20', '2026-12-09 11:20:20', 'platform', 'subscriptions', NULL, 'renew', 1),
(212, 'cbt.candidates.groups_manage', 'Groups manage — cbt candidates', '2026-12-09 12:02:35', '2026-12-09 12:02:35', 'tenant', 'cbt', 'cbt.candidates', 'groups_manage', 1),
(213, 'users.reset_password', 'Reset password — users', '2026-12-09 12:19:40', '2026-12-09 12:19:40', 'platform', 'users', NULL, 'reset_password', 1),
(214, 'clients.reset_password', 'Reset password — clients', '2026-12-09 12:19:40', '2026-12-09 12:19:40', 'platform', 'clients', NULL, 'reset_password', 1),
(215, 'tenant.users.reset_password', 'Reset password — tenant admin', '2026-12-09 12:19:40', '2026-12-09 12:19:40', 'tenant', 'tenant_admin', NULL, 'reset_password', 1),
(216, 'cbt.candidates.reset_password', 'Reset password — cbt candidates', '2026-12-09 12:19:40', '2026-12-09 12:19:40', 'tenant', 'cbt', 'cbt.candidates', 'reset_password', 1),
(217, 'oversight.view', 'View — oversight', '2026-12-09 12:58:15', '2026-12-09 12:58:15', 'platform', 'oversight', NULL, 'view', 1),
(218, 'oversight.candidates_view', 'Candidates view — oversight', '2026-12-09 12:58:15', '2026-12-09 12:58:15', 'platform', 'oversight', NULL, 'candidates_view', 1),
(219, 'oversight.operate', 'Operate — oversight', '2026-12-09 12:58:15', '2026-12-09 12:58:15', 'platform', 'oversight', NULL, 'operate', 1),
(220, 'oversight.questions_view', 'Questions view — oversight', '2026-12-09 13:19:31', '2026-12-09 13:19:31', 'platform', 'oversight', NULL, 'questions_view', 1),
(221, 'cbt.question_bank.lock', 'Lock — cbt question bank', '2026-12-09 13:50:06', '2026-12-09 13:50:06', 'tenant', 'cbt', 'cbt.question_bank', 'lock', 1),
(222, 'cbt.question_bank.availability', 'Availability — cbt question bank', '2026-12-09 13:50:06', '2026-12-09 13:50:06', 'tenant', 'cbt', 'cbt.question_bank', 'availability', 1),
(223, 'cbt.question_bank.purge', 'Purge — cbt question bank', '2026-12-09 13:50:06', '2026-12-09 13:50:06', 'tenant', 'cbt', 'cbt.question_bank', 'purge', 1),
(224, 'tenant.academic.view', 'View — tenant admin', '2026-12-09 14:10:59', '2026-12-09 14:10:59', 'tenant', 'tenant_admin', NULL, 'view', 1),
(225, 'tenant.academic.configure', 'Configure — tenant admin', '2026-12-09 14:10:59', '2026-12-09 14:10:59', 'tenant', 'tenant_admin', NULL, 'configure', 1),
(226, 'tenant.academic.manage', 'Manage — tenant admin', '2026-12-09 14:10:59', '2026-12-09 14:10:59', 'tenant', 'tenant_admin', NULL, 'manage', 1),
(227, 'tenant.academic.enrol', 'Enrol — tenant admin', '2026-12-09 14:10:59', '2026-12-09 14:10:59', 'tenant', 'tenant_admin', NULL, 'enrol', 1),
(228, 'tenant.academic.enrol_view', 'Enrol view — tenant admin', '2026-12-09 14:10:59', '2026-12-09 14:10:59', 'tenant', 'tenant_admin', NULL, 'enrol_view', 1),
(229, 'oversight.exams_view', 'Exams view — oversight', '2026-12-09 14:25:29', '2026-12-09 14:25:29', 'platform', 'oversight', NULL, 'exams_view', 1),
(230, 'oversight.practice_view', 'Practice view — oversight', '2026-12-10 12:29:52', '2026-12-10 12:29:52', 'platform', 'oversight', NULL, 'practice_view', 1),
(231, 'cbt.practice_tests.delete', 'Delete — cbt practice tests', '2026-12-10 12:29:52', '2026-12-10 12:29:52', 'tenant', 'cbt', 'cbt.practice_tests', 'delete', 1),
(232, 'cbt.exam_monitoring.configure', 'Configure — cbt exam monitoring', '2026-12-11 11:18:20', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'configure', 1),
(233, 'cbt.exam_monitoring.grant_extra_time', 'Grant extra time — cbt exam monitoring', '2026-12-11 11:18:20', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'grant_extra_time', 1),
(234, 'cbt.exam_monitoring.export', 'Export — cbt exam monitoring', '2026-12-11 11:18:20', '2026-12-11 11:18:20', 'tenant', 'cbt', 'cbt.exam_monitoring', 'export', 1),
(235, 'cbt.core.manual_grade', 'Manual grade — cbt core', '2026-12-12 10:00:08', '2026-12-12 10:00:08', 'tenant', 'cbt', 'cbt.core', 'manual_grade', 1),
(236, 'cbt.core.manual_regrade', 'Manual regrade — cbt core', '2026-12-12 10:00:08', '2026-12-12 10:00:08', 'tenant', 'cbt', 'cbt.core', 'manual_regrade', 1),
(237, 'cbt.ai_grading.suggest', 'Suggest — cbt ai grading', '2026-12-12 11:17:08', '2026-12-12 11:17:08', 'tenant', 'cbt', 'cbt.ai_grading', 'suggest', 1);

-- --------------------------------------------------------

--
-- Table structure for table `platform_activity_logs`
--

CREATE TABLE `platform_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `actor_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `module` varchar(80) NOT NULL DEFAULT 'legacy',
  `description` text DEFAULT NULL,
  `request_id` char(36) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `outcome` varchar(20) NOT NULL DEFAULT 'success'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `platform_activity_logs`
--

INSERT INTO `platform_activity_logs` (`id`, `actor_user_id`, `action`, `metadata`, `created_at`, `updated_at`, `module`, `description`, `request_id`, `user_agent`, `outcome`) VALUES
(1, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":191,\"updated\":19,\"unchanged\":0},\"ip\":null}', '2026-12-09 10:38:36', '2026-12-09 10:38:36', 'permissions', 'Permission registry synchronised', 'f89b4b8d-daaa-4f52-8a2c-bced7f5e0a7e', '', 'success'),
(2, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":0,\"updated\":8,\"unchanged\":202},\"ip\":null}', '2026-12-09 10:54:02', '2026-12-09 10:54:02', 'permissions', 'Permission registry synchronised', '6ba6e808-23d1-47e7-be3c-f5592298edd4', '', 'success'),
(3, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":2,\"old\":[],\"new\":{\"feature_id\":4,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 11:59:44\",\"updated_at\":\"2026-12-09 11:59:44\",\"created_at\":\"2026-12-09 11:59:44\",\"id\":2},\"ip\":\"127.0.0.1\"}', '2026-12-09 10:59:44', '2026-12-09 10:59:44', 'pricing', 'Feature price published', '5b61b794-1103-433a-8890-68bf853aa227', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(4, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":3,\"old\":[],\"new\":{\"feature_id\":2,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":100000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 11:59:56\",\"updated_at\":\"2026-12-09 11:59:56\",\"created_at\":\"2026-12-09 11:59:56\",\"id\":3},\"ip\":\"127.0.0.1\"}', '2026-12-09 10:59:56', '2026-12-09 10:59:56', 'pricing', 'Feature price published', 'c7593681-6b7f-4354-a933-99175043480d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(5, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":4,\"old\":[],\"new\":{\"feature_id\":1,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":300000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:00:05\",\"updated_at\":\"2026-12-09 12:00:05\",\"created_at\":\"2026-12-09 12:00:05\",\"id\":4},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:00:05', '2026-12-09 11:00:05', 'pricing', 'Feature price published', '82d24af5-c172-486d-be6b-7f2bb5cdf0e0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(6, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":5,\"old\":[],\"new\":{\"feature_id\":8,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:00:14\",\"updated_at\":\"2026-12-09 12:00:14\",\"created_at\":\"2026-12-09 12:00:14\",\"id\":5},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:00:15', '2026-12-09 11:00:15', 'pricing', 'Feature price published', 'c1336ded-4941-4c0b-b261-de05d0960234', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(7, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":6,\"old\":[],\"new\":{\"feature_id\":7,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:00:23\",\"updated_at\":\"2026-12-09 12:00:23\",\"created_at\":\"2026-12-09 12:00:23\",\"id\":6},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:00:23', '2026-12-09 11:00:23', 'pricing', 'Feature price published', 'af631b10-1dbf-4977-a79d-0a521c786711', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(8, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":7,\"old\":[],\"new\":{\"feature_id\":6,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:00:47\",\"updated_at\":\"2026-12-09 12:00:47\",\"created_at\":\"2026-12-09 12:00:47\",\"id\":7},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:00:47', '2026-12-09 11:00:47', 'pricing', 'Feature price published', '1d103d01-21e3-471f-a206-53b0179ce591', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(9, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":8,\"old\":[],\"new\":{\"feature_id\":3,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:00:56\",\"updated_at\":\"2026-12-09 12:00:56\",\"created_at\":\"2026-12-09 12:00:56\",\"id\":8},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:00:56', '2026-12-09 11:00:56', 'pricing', 'Feature price published', 'ab2fcd9a-5448-4a84-bc55-d489287a7af9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(10, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":9,\"old\":[],\"new\":{\"feature_id\":5,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":300000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:01:05\",\"updated_at\":\"2026-12-09 12:01:05\",\"created_at\":\"2026-12-09 12:01:05\",\"id\":9},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:01:05', '2026-12-09 11:01:05', 'pricing', 'Feature price published', '9a50095b-c563-4e77-9c51-ecd222affbd2', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(11, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":10,\"old\":[],\"new\":{\"feature_id\":13,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:01:22\",\"updated_at\":\"2026-12-09 12:01:22\",\"created_at\":\"2026-12-09 12:01:22\",\"id\":10},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:01:22', '2026-12-09 11:01:22', 'pricing', 'Feature price published', 'f4564775-6bab-4db0-9854-1bf8a37152b3', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(12, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":11,\"old\":[],\"new\":{\"feature_id\":15,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:01:45\",\"updated_at\":\"2026-12-09 12:01:45\",\"created_at\":\"2026-12-09 12:01:45\",\"id\":11},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:01:45', '2026-12-09 11:01:45', 'pricing', 'Feature price published', '8c431b6d-4811-40bc-9d6d-79307749ad1d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(13, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":12,\"old\":[],\"new\":{\"feature_id\":10,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:01:55\",\"updated_at\":\"2026-12-09 12:01:55\",\"created_at\":\"2026-12-09 12:01:55\",\"id\":12},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:01:55', '2026-12-09 11:01:55', 'pricing', 'Feature price published', 'db8f6855-7b25-4564-a9ea-5b3cce114158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(14, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":13,\"old\":[],\"new\":{\"feature_id\":14,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:02:04\",\"updated_at\":\"2026-12-09 12:02:04\",\"created_at\":\"2026-12-09 12:02:04\",\"id\":13},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:02:04', '2026-12-09 11:02:04', 'pricing', 'Feature price published', '9437d1bd-6099-4cd1-abc6-bbbf203e2c6b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(15, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":14,\"old\":[],\"new\":{\"feature_id\":11,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:02:22\",\"updated_at\":\"2026-12-09 12:02:22\",\"created_at\":\"2026-12-09 12:02:22\",\"id\":14},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:02:22', '2026-12-09 11:02:22', 'pricing', 'Feature price published', '9d28f531-a443-4d37-9c74-731520575cc4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(16, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":15,\"old\":[],\"new\":{\"feature_id\":12,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:02:31\",\"updated_at\":\"2026-12-09 12:02:31\",\"created_at\":\"2026-12-09 12:02:31\",\"id\":15},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:02:31', '2026-12-09 11:02:31', 'pricing', 'Feature price published', '0c0e67ee-6592-415e-b84c-d45aa9b3eb95', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(17, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":16,\"old\":[],\"new\":{\"feature_id\":17,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:02:44\",\"updated_at\":\"2026-12-09 12:02:44\",\"created_at\":\"2026-12-09 12:02:44\",\"id\":16},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:02:44', '2026-12-09 11:02:44', 'pricing', 'Feature price published', 'fe90755b-92cd-47de-872a-e661e0ffad44', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(18, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":17,\"old\":[],\"new\":{\"feature_id\":16,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:02:52\",\"updated_at\":\"2026-12-09 12:02:52\",\"created_at\":\"2026-12-09 12:02:52\",\"id\":17},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:02:52', '2026-12-09 11:02:52', 'pricing', 'Feature price published', '5f6e0fae-0c45-4270-a576-833ffc3e8e17', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(19, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":18,\"old\":[],\"new\":{\"feature_id\":19,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:02:59\",\"updated_at\":\"2026-12-09 12:02:59\",\"created_at\":\"2026-12-09 12:02:59\",\"id\":18},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:02:59', '2026-12-09 11:02:59', 'pricing', 'Feature price published', '95f45a74-c162-4c56-8372-86460a845b70', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(20, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":19,\"old\":[],\"new\":{\"feature_id\":20,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:03:07\",\"updated_at\":\"2026-12-09 12:03:07\",\"created_at\":\"2026-12-09 12:03:07\",\"id\":19},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:03:07', '2026-12-09 11:03:07', 'pricing', 'Feature price published', '5ec57fba-9ce5-46f1-8816-e6180a55342d', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(21, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":20,\"old\":[],\"new\":{\"feature_id\":21,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:03:15\",\"updated_at\":\"2026-12-09 12:03:15\",\"created_at\":\"2026-12-09 12:03:15\",\"id\":20},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:03:15', '2026-12-09 11:03:15', 'pricing', 'Feature price published', '90e02c29-2188-4865-8ece-1e661ceaf9f9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(22, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":21,\"old\":[],\"new\":{\"feature_id\":18,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:06:07\",\"updated_at\":\"2026-12-09 12:06:07\",\"created_at\":\"2026-12-09 12:06:07\",\"id\":21},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:06:08', '2026-12-09 11:06:08', 'pricing', 'Feature price published', 'e279c862-3fa0-441a-8b35-0d9ed5db237e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(23, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":22,\"old\":[],\"new\":{\"feature_id\":22,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":250000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:06:20\",\"updated_at\":\"2026-12-09 12:06:20\",\"created_at\":\"2026-12-09 12:06:20\",\"id\":22},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:06:20', '2026-12-09 11:06:20', 'pricing', 'Feature price published', '2a9c01ac-e91a-4e33-9c8d-aed51a25387c', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(24, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":23,\"old\":[],\"new\":{\"feature_id\":23,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":300000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:06:30\",\"updated_at\":\"2026-12-09 12:06:30\",\"created_at\":\"2026-12-09 12:06:30\",\"id\":23},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:06:30', '2026-12-09 11:06:30', 'pricing', 'Feature price published', '339ef05d-2ae3-4994-aadb-dbb81f27ad1a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(25, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":24,\"old\":[],\"new\":{\"feature_id\":24,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":300000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:06:41\",\"updated_at\":\"2026-12-09 12:06:41\",\"created_at\":\"2026-12-09 12:06:41\",\"id\":24},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:06:41', '2026-12-09 11:06:41', 'pricing', 'Feature price published', '827f4666-8b83-4263-af36-c4b4bede47a5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(26, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":25,\"old\":[],\"new\":{\"feature_id\":25,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:06:54\",\"updated_at\":\"2026-12-09 12:06:54\",\"created_at\":\"2026-12-09 12:06:54\",\"id\":25},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:06:54', '2026-12-09 11:06:54', 'pricing', 'Feature price published', '790f4bf1-b946-4284-89ad-7a26c9cef7ba', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(27, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":26,\"old\":[],\"new\":{\"feature_id\":26,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:07:02\",\"updated_at\":\"2026-12-09 12:07:02\",\"created_at\":\"2026-12-09 12:07:02\",\"id\":26},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:07:02', '2026-12-09 11:07:02', 'pricing', 'Feature price published', '94862550-8949-4130-b900-decd2c720f92', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(28, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":27,\"old\":[],\"new\":{\"feature_id\":27,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:07:14\",\"updated_at\":\"2026-12-09 12:07:14\",\"created_at\":\"2026-12-09 12:07:14\",\"id\":27},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:07:14', '2026-12-09 11:07:14', 'pricing', 'Feature price published', 'a83515e2-0462-402e-8977-1180f786c6c8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(29, 1, 'published', '{\"subject_type\":\"feature_prices\",\"subject_id\":28,\"old\":[],\"new\":{\"feature_id\":28,\"currency\":\"NGN\",\"billing_cycle\":\"monthly\",\"recurring_minor\":500000,\"setup_minor\":0,\"effective_at\":\"2026-12-09 12:07:27\",\"updated_at\":\"2026-12-09 12:07:27\",\"created_at\":\"2026-12-09 12:07:27\",\"id\":28},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:07:27', '2026-12-09 11:07:27', 'pricing', 'Feature price published', 'b56a4149-3f14-494a-979f-ef97ffa54337', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(30, 1, 'created', '{\"subject_type\":\"tenants\",\"subject_id\":1,\"old\":[],\"new\":{\"name\":\"Kings Digi Hub\",\"slug\":\"kings-digi-hub\",\"owner_user_id\":2,\"membership_id\":1,\"role_id\":1},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:08:05', '2026-12-09 11:08:05', 'clients', 'Organisation and owner account provisioned', '17a0e6f7-32c6-4b98-b67e-3bfb5e81148a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(31, 1, 'created', '{\"subject_type\":\"subscriptions\",\"subject_id\":1,\"old\":[],\"new\":{\"tenant_id\":1,\"billing_cycle\":\"monthly\",\"items\":[{\"feature_id\":1,\"name\":\"Core CBT engine\",\"code\":\"cbt.core\",\"price_id\":4,\"recurring_minor\":300000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":2,\"name\":\"Candidate management\",\"code\":\"cbt.candidates\",\"price_id\":3,\"recurring_minor\":100000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":3,\"name\":\"Question bank\",\"code\":\"cbt.question_bank\",\"price_id\":8,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":4,\"name\":\"Bulk question import\",\"code\":\"cbt.question_import\",\"price_id\":2,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":5,\"name\":\"Scheduled examinations\",\"code\":\"cbt.scheduled_exams\",\"price_id\":9,\"recurring_minor\":300000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":6,\"name\":\"Practice tests\",\"code\":\"cbt.practice_tests\",\"price_id\":7,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":7,\"name\":\"Live examination monitoring\",\"code\":\"cbt.exam_monitoring\",\"price_id\":6,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":8,\"name\":\"Examination centres\",\"code\":\"cbt.exam_centres\",\"price_id\":5,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":9,\"name\":\"Advanced result analytics\",\"code\":\"cbt.advanced_results\",\"price_id\":1,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":10,\"name\":\"Core e-learning\",\"code\":\"elearning.core\",\"price_id\":12,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":11,\"name\":\"Course management\",\"code\":\"elearning.courses\",\"price_id\":14,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":12,\"name\":\"Hosted video lessons\",\"code\":\"elearning.video_lessons\",\"price_id\":15,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":13,\"name\":\"Assignments\",\"code\":\"elearning.assignments\",\"price_id\":10,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":14,\"name\":\"Course assessments\",\"code\":\"elearning.course_assessments\",\"price_id\":13,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":15,\"name\":\"Cohorts\",\"code\":\"elearning.cohorts\",\"price_id\":11,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":16,\"name\":\"Live classes\",\"code\":\"elearning.live_classes\",\"price_id\":17,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":17,\"name\":\"Learning paths\",\"code\":\"elearning.learning_paths\",\"price_id\":16,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":18,\"name\":\"Public storefront\",\"code\":\"commerce.storefront\",\"price_id\":21,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":19,\"name\":\"Course sales\",\"code\":\"commerce.course_sales\",\"price_id\":18,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":20,\"name\":\"Digital products\",\"code\":\"commerce.digital_products\",\"price_id\":19,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":21,\"name\":\"Payment collection\",\"code\":\"commerce.payment_collection\",\"price_id\":20,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":22,\"name\":\"Certificate generation\",\"code\":\"certification.generator\",\"price_id\":22,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":23,\"name\":\"Certificate verification\",\"code\":\"certification.verification\",\"price_id\":23,\"recurring_minor\":300000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":24,\"name\":\"Discussion boards\",\"code\":\"community.discussions\",\"price_id\":24,\"recurring_minor\":300000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":25,\"name\":\"Messaging\",\"code\":\"community.messaging\",\"price_id\":25,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":26,\"name\":\"Custom domain\",\"code\":\"branding.custom_domain\",\"price_id\":26,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":27,\"name\":\"White-label branding\",\"code\":\"branding.white_label\",\"price_id\":27,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":28,\"name\":\"Advanced analytics\",\"code\":\"analytics.advanced\",\"price_id\":28,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false}],\"recurring_minor\":9800000,\"setup_minor\":0,\"total_minor\":9800000},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:08:05', '2026-12-09 11:08:05', 'subscriptions', 'Initial subscription manually activated; payment not recorded', '17a0e6f7-32c6-4b98-b67e-3bfb5e81148a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(32, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":1,\"updated\":12,\"unchanged\":198},\"ip\":null}', '2026-12-09 11:20:20', '2026-12-09 11:20:20', 'permissions', 'Permission registry synchronised', 'a881db07-1fb8-4022-b8d8-435797c83612', '', 'success'),
(33, 1, 'created', '{\"subject_type\":\"tenants\",\"subject_id\":2,\"old\":[],\"new\":{\"name\":\"Eduvelis Learning Centre\",\"slug\":\"learning-centre\",\"owner_user_id\":3,\"membership_id\":2,\"role_id\":2},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:29:18', '2026-12-09 11:29:18', 'clients', 'Organisation and owner account provisioned', 'e01c673f-732b-4e44-90ee-995e499fd5ae', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(34, 1, 'created', '{\"subject_type\":\"subscriptions\",\"subject_id\":2,\"old\":[],\"new\":{\"tenant_id\":2,\"billing_cycle\":\"monthly\",\"items\":[{\"feature_id\":10,\"name\":\"Core e-learning\",\"code\":\"elearning.core\",\"price_id\":12,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":11,\"name\":\"Course management\",\"code\":\"elearning.courses\",\"price_id\":14,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":12,\"name\":\"Hosted video lessons\",\"code\":\"elearning.video_lessons\",\"price_id\":15,\"recurring_minor\":500000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false},{\"feature_id\":13,\"name\":\"Assignments\",\"code\":\"elearning.assignments\",\"price_id\":10,\"recurring_minor\":250000,\"setup_minor\":0,\"limit\":null,\"unit\":null,\"automatic\":false}],\"recurring_minor\":1500000,\"setup_minor\":0,\"total_minor\":1500000},\"ip\":\"127.0.0.1\"}', '2026-12-09 11:29:18', '2026-12-09 11:29:18', 'subscriptions', 'Initial subscription manually activated; payment not recorded', 'e01c673f-732b-4e44-90ee-995e499fd5ae', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(35, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":1,\"updated\":6,\"unchanged\":205},\"ip\":null}', '2026-12-09 12:02:35', '2026-12-09 12:02:35', 'permissions', 'Permission registry synchronised', 'cc668284-49ed-47ac-85b6-f9ad34bb0de9', '', 'success'),
(36, 1, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 12:03:11', '2026-12-09 12:03:11', 'authentication', 'User signed out', '3769f077-2053-442e-8520-eb409ef9942e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(37, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 12:08:14', '2026-12-09 12:08:14', 'authentication', 'User signed in', 'fc884f29-0933-4e0b-babb-3cba3ecfc0a5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(38, 2, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 12:09:29', '2026-12-09 12:09:29', 'authentication', 'User signed out', 'c72522ed-0162-478f-a0fc-5424c0756ec0', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(39, 1, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 12:09:45', '2026-12-09 12:09:45', 'authentication', 'User signed in', '8dbace72-a911-442d-add6-63082548749c', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(40, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":4,\"updated\":0,\"unchanged\":212},\"ip\":null}', '2026-12-09 12:19:40', '2026-12-09 12:19:40', 'permissions', 'Permission registry synchronised', '66457676-76f2-4059-b405-c60b8a33d4b7', '', 'success'),
(41, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":3,\"updated\":2,\"unchanged\":214},\"ip\":null}', '2026-12-09 12:58:15', '2026-12-09 12:58:15', 'permissions', 'Permission registry synchronised', 'fe8bca18-584e-4c44-b6a4-2231b63cd012', '', 'success'),
(42, 1, 'candidates_viewed', '{\"subject_type\":\"tenants\",\"subject_id\":2,\"old\":[],\"new\":{\"scope\":\"selected_organisation\",\"tenant_id\":2,\"page\":1,\"records_on_page\":0},\"ip\":\"127.0.0.1\"}', '2026-12-09 13:01:35', '2026-12-09 13:01:35', 'oversight', 'Client candidate directory viewed', '43ec4c4f-ed08-403a-8679-cd83fef1bf77', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(43, 1, 'viewed', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"page\":1},\"ip\":\"127.0.0.1\"}', '2026-12-09 13:01:59', '2026-12-09 13:01:59', 'oversight', 'Client oversight directory viewed', 'ca3e4a89-adb9-4908-898c-9353c43856d4', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(44, 1, 'candidates_viewed', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"scope\":\"all_organisations\",\"tenant_id\":null,\"page\":1,\"records_on_page\":0},\"ip\":\"127.0.0.1\"}', '2026-12-09 13:03:02', '2026-12-09 13:03:02', 'oversight', 'Client candidate directory viewed', '8e16b9ca-540d-4c58-a6d9-9a50b6518e6a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(45, 1, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 13:03:21', '2026-12-09 13:03:21', 'authentication', 'User signed out', '23646321-5298-4f19-8bbd-8822180b6c48', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(46, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 13:03:32', '2026-12-09 13:03:32', 'authentication', 'User signed in', 'e080d17b-6c99-4c1a-abf7-54b1f34078fd', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(47, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":1,\"updated\":6,\"unchanged\":213},\"ip\":null}', '2026-12-09 13:19:31', '2026-12-09 13:19:31', 'permissions', 'Permission registry synchronised', '139eccbe-1757-40fd-a1fb-5101b355f810', '', 'success'),
(48, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":3,\"updated\":0,\"unchanged\":220},\"ip\":null}', '2026-12-09 13:50:06', '2026-12-09 13:50:06', 'permissions', 'Permission registry synchronised', '9edf0020-984f-419e-93cb-f18edd3c32c3', '', 'success'),
(49, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":5,\"updated\":0,\"unchanged\":223},\"ip\":null}', '2026-12-09 14:10:59', '2026-12-09 14:10:59', 'permissions', 'Permission registry synchronised', '064975e8-bf27-4360-b1c4-c4d098660039', '', 'success'),
(50, 2, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 14:11:59', '2026-12-09 14:11:59', 'authentication', 'User signed out', '58df1870-9ea9-4ffe-a7e0-c7361f267371', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(51, 1, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 14:12:10', '2026-12-09 14:12:10', 'authentication', 'User signed in', '46d05051-a244-4116-b9e3-3545b1cbbea5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(52, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":2}', '2026-12-09 14:12:21', '2026-12-09 14:12:21', 'oversight', '[Platform support] Platform support accessed organisation module', 'cd440d67-92c9-42a0-ad80-dc0f78f3aff8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(53, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '2026-12-09 14:12:35', '2026-12-09 14:12:35', 'oversight', '[Platform support] Platform support accessed organisation module', '0d8382a3-7f82-4c71-9072-a934883dcbce', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(54, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '2026-12-09 14:12:49', '2026-12-09 14:12:49', 'oversight', '[Platform support] Platform support accessed organisation module', '3567991f-5b63-4fbf-94c5-462bea2b60a7', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(55, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '2026-12-09 14:13:01', '2026-12-09 14:13:01', 'oversight', '[Platform support] Platform support accessed organisation module', '74b156d2-ee25-4812-9eb2-934ef1983941', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(56, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '2026-12-09 14:13:06', '2026-12-09 14:13:06', 'oversight', '[Platform support] Platform support accessed organisation module', '05de534d-d9e9-40a2-ba0c-9653e789ded1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(57, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '2026-12-09 14:13:18', '2026-12-09 14:13:18', 'oversight', '[Platform support] Platform support accessed organisation module', '0c0415e5-64c3-43ec-a8be-12e1ebca1ddd', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(58, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":1,\"updated\":8,\"unchanged\":220},\"ip\":null}', '2026-12-09 14:25:29', '2026-12-09 14:25:29', 'permissions', 'Permission registry synchronised', '21ccd7fb-e55c-40bb-baa8-a981872e91cc', '', 'success'),
(59, 1, 'operational_view', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"route\":\"super-admin.operational.academic.index\"},\"ip\":\"127.0.0.1\",\"platform_actor_user_id\":1,\"access_scope\":\"platform_support\",\"tenant_id\":1}', '2026-12-09 14:25:37', '2026-12-09 14:25:37', 'oversight', '[Platform support] Platform support accessed organisation module', '9b6ee59e-e81c-4eb3-a802-a30973e4c39a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(60, 1, 'examinations_viewed', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"tenant_id\":null,\"count\":0},\"ip\":\"127.0.0.1\"}', '2026-12-09 14:25:39', '2026-12-09 14:25:39', 'oversight', 'Examination directory viewed', '5797a8bd-30d7-44ba-9a89-ca3841ef16da', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(61, 1, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 14:25:51', '2026-12-09 14:25:51', 'authentication', 'User signed out', '00ec09ac-37d0-4161-8ce4-f257c8e5c1f9', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(62, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-09 14:25:59', '2026-12-09 14:25:59', 'authentication', 'User signed in', 'f1e25433-5ec9-4ded-8168-8f97ab5dc18f', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(63, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-10 06:18:56', '2026-12-10 06:18:56', 'authentication', 'User signed in', '077ef512-7387-48f6-a878-f9b7d40af1d1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(64, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":2,\"updated\":4,\"unchanged\":225},\"ip\":null}', '2026-12-10 12:29:52', '2026-12-10 12:29:52', 'permissions', 'Permission registry synchronised', 'cbc1fd31-cf38-4789-9c81-04f950324472', '', 'success'),
(65, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-10 12:30:36', '2026-12-10 12:30:36', 'authentication', 'User signed in', '1039dcf6-adb1-4d18-827d-180043b04380', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(66, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 05:54:21', '2026-12-11 05:54:21', 'authentication', 'User signed in', '1562df08-40d6-40dd-8b62-c03644c38397', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(67, 8, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 06:50:39', '2026-12-11 06:50:39', 'authentication', 'User signed in', '62e521e0-ced2-4064-b0ce-0d7aa6e14e13', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(68, 8, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 06:51:04', '2026-12-11 06:51:04', 'authentication', 'User signed out', '1dc9a1ee-9e01-476d-afce-8ade5362dcdb', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(69, 8, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 06:51:50', '2026-12-11 06:51:50', 'authentication', 'User signed in', 'de36a379-00ad-42b6-a61b-3d6f19eab282', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(70, 8, 'password_changed', '{\"subject_type\":\"users\",\"subject_id\":8,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 06:52:18', '2026-12-11 06:52:18', 'authentication', 'User changed their password', '575ba5ae-fd07-46fa-aa1e-baf7ce9487e6', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(71, 8, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 07:19:41', '2026-12-11 07:19:41', 'authentication', 'User signed out', 'e64f7b23-954b-4f91-8531-de13ac040352', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(72, 2, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 08:04:55', '2026-12-11 08:04:55', 'authentication', 'User signed out', '001adcb3-7a11-468d-9665-00d5671e7311', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(73, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 08:05:27', '2026-12-11 08:05:27', 'authentication', 'User signed in', 'c98045e1-374b-48a9-b6d7-5b01e6d7154e', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(74, NULL, 'login_failed', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 08:21:16', '2026-12-11 08:21:16', 'authentication', 'Login rejected', '93a95400-cdde-488f-bd63-fa12150d3bfa', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'failed'),
(75, 8, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 08:21:53', '2026-12-11 08:21:53', 'authentication', 'User signed in', '6eefc8a0-d1ef-46f6-9257-118e9f16903b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(76, 8, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 08:52:43', '2026-12-11 08:52:43', 'authentication', 'User signed out', '3bf5c7c6-d3c4-4215-a869-ff9ce7ffa83f', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(77, 8, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-11 09:02:55', '2026-12-11 09:02:55', 'authentication', 'User signed in', '110d449a-1837-46a7-aa73-d387e7eec3cb', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(78, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":0,\"updated\":3,\"unchanged\":228},\"ip\":null}', '2026-12-11 09:35:41', '2026-12-11 09:35:41', 'permissions', 'Permission registry synchronised', '6692d93e-d6b1-45b4-bd77-165378f63b8c', '', 'success'),
(79, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":3,\"updated\":4,\"unchanged\":227},\"ip\":null}', '2026-12-11 11:18:20', '2026-12-11 11:18:20', 'permissions', 'Permission registry synchronised', 'daec0ad4-840b-45aa-bbb4-b485e819fb3f', '', 'success'),
(80, NULL, 'login_failed', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-12 08:34:23', '2026-12-12 08:34:23', 'authentication', 'Login rejected', '2ee75c89-6472-49ea-a89c-0ac45ac6bcac', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'failed'),
(81, 2, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-12 08:34:30', '2026-12-12 08:34:30', 'authentication', 'User signed in', '83a000c8-9576-45ad-8790-df8690620e56', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'success'),
(82, 8, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-12 09:01:21', '2026-12-12 09:01:21', 'authentication', 'User signed in', '26691290-fcb4-48c5-a18c-4dbbde9df56b', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(83, 8, 'logout', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-12 09:32:41', '2026-12-12 09:32:41', 'authentication', 'User signed out', 'e23c9c50-a645-4f80-9471-c295668c2962', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(84, 7, 'login', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-12 09:33:16', '2026-12-12 09:33:16', 'authentication', 'User signed in', '7b875c60-162e-477a-9959-76fd700aec0c', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(85, 7, 'password_changed', '{\"subject_type\":\"users\",\"subject_id\":7,\"old\":[],\"new\":[],\"ip\":\"127.0.0.1\"}', '2026-12-12 09:33:39', '2026-12-12 09:33:39', 'authentication', 'User changed their password', '5b4742cd-93a0-4a9a-ab38-f82f2db045b5', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'success'),
(86, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":2,\"updated\":1,\"unchanged\":233},\"ip\":null}', '2026-12-12 10:00:08', '2026-12-12 10:00:08', 'permissions', 'Permission registry synchronised', '5d7c2074-dc0b-4994-b1e6-68885ebd1ada', '', 'success'),
(87, NULL, 'synced', '{\"subject_type\":null,\"subject_id\":null,\"old\":[],\"new\":{\"created\":1,\"updated\":0,\"unchanged\":236},\"ip\":null}', '2026-12-12 11:17:08', '2026-12-12 11:17:08', 'permissions', 'Permission registry synchronised', '40f1ec28-59c1-4c9f-a560-c8c0f85c7959', '', 'success');

-- --------------------------------------------------------

--
-- Table structure for table `platform_roles`
--

CREATE TABLE `platform_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `platform_roles`
--

INSERT INTO `platform_roles` (`id`, `code`, `name`, `created_at`, `updated_at`, `is_active`, `description`) VALUES
(1, 'super_admin', 'Super Administrator', '2026-12-09 08:57:55', '2026-12-09 08:57:55', 1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `platform_role_assignments`
--

CREATE TABLE `platform_role_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `platform_role_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `platform_role_assignments`
--

INSERT INTO `platform_role_assignments` (`id`, `platform_role_id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2026-12-09 08:58:48', '2026-12-09 08:58:48');

-- --------------------------------------------------------

--
-- Table structure for table `platform_role_permissions`
--

CREATE TABLE `platform_role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `platform_role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `platform_settings`
--

CREATE TABLE `platform_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `product_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `examination_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `price_minor` bigint(20) UNSIGNED NOT NULL,
  `currency` char(3) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `description` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_bundles`
--

CREATE TABLE `product_bundles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_entitlements`
--

CREATE TABLE `product_entitlements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_item_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_files`
--

CREATE TABLE `product_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `media_file_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `programmes`
--

CREATE TABLE `programmes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `code` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `department_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `programmes`
--

INSERT INTO `programmes` (`id`, `tenant_id`, `created_at`, `updated_at`, `code`, `name`, `status`, `department_id`) VALUES
(1, 1, '2026-12-10 06:37:14', '2026-12-10 06:37:14', 'Cosc211', 'Digital and Logic Design', 'active', NULL),
(2, 1, '2026-12-10 07:32:04', '2026-12-10 07:32:04', 'CSC', 'Computer Science', 'active', 1);

-- --------------------------------------------------------

--
-- Table structure for table `programme_subjects`
--

CREATE TABLE `programme_subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `programme_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `level_id` bigint(20) UNSIGNED DEFAULT NULL,
  `academic_period_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `academic_session_id` bigint(20) UNSIGNED DEFAULT NULL,
  `norm_programme_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`programme_id`,0)) STORED,
  `norm_level_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`level_id`,0)) STORED,
  `norm_academic_session_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`academic_session_id`,0)) STORED,
  `norm_academic_period_id` bigint(20) UNSIGNED GENERATED ALWAYS AS (coalesce(`academic_period_id`,0)) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `question_bank_id` bigint(20) UNSIGNED NOT NULL,
  `topic_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `difficulty` varchar(255) NOT NULL DEFAULT 'medium',
  `created_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `access_mode` varchar(20) NOT NULL DEFAULT 'exam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `tenant_id`, `question_bank_id`, `topic_id`, `status`, `difficulty`, `created_by_id`, `created_at`, `updated_at`, `is_locked`, `is_enabled`, `access_mode`) VALUES
(1, 1, 1, 1, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(2, 1, 1, 1, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(3, 1, 1, 1, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(4, 1, 1, 1, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(5, 1, 1, 2, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(6, 1, 1, 2, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(7, 1, 1, 2, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(8, 1, 1, 2, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(9, 1, 1, 3, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(10, 1, 1, 3, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(11, 1, 1, 3, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(12, 1, 1, 3, 'active', 'hard', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(13, 1, 1, 4, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(14, 1, 1, 4, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(15, 1, 1, 4, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(16, 1, 1, 4, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(17, 1, 1, 5, 'active', 'medium', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(18, 1, 1, 5, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(19, 1, 1, 5, 'active', 'easy', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both'),
(20, 1, 1, 5, 'active', 'hard', 1, '2026-12-09 13:35:05', '2026-12-10 12:51:50', 1, 1, 'both');

-- --------------------------------------------------------

--
-- Table structure for table `question_attachments`
--

CREATE TABLE `question_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `question_version_id` bigint(20) UNSIGNED NOT NULL,
  `media_file_id` bigint(20) UNSIGNED NOT NULL,
  `position` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `question_banks`
--

CREATE TABLE `question_banks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `access_mode` varchar(20) NOT NULL DEFAULT 'both'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_banks`
--

INSERT INTO `question_banks` (`id`, `tenant_id`, `subject_id`, `name`, `description`, `created_by_id`, `status`, `created_at`, `updated_at`, `is_locked`, `is_enabled`, `access_mode`) VALUES
(1, 1, 1, 'General Mathematics', 'General mathematics questions for CBT testing, covering arithmetic, algebra, geometry, fractions and statistics.', 1, 'active', '2026-12-09 13:34:09', '2026-12-09 13:34:09', 0, 1, 'both');

-- --------------------------------------------------------

--
-- Table structure for table `question_import_receipts`
--

CREATE TABLE `question_import_receipts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `actor_user_id` bigint(20) UNSIGNED NOT NULL,
  `imported_count` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_import_receipts`
--

INSERT INTO `question_import_receipts` (`id`, `tenant_id`, `token_hash`, `actor_user_id`, `imported_count`, `created_at`, `updated_at`) VALUES
(1, 1, '154d1761a2960583f3f93370b6d8b3d232e4d562d762533ecfc39bf0b90b7636', 2, 20, '2026-12-09 13:35:05', '2026-12-09 13:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `question_options`
--

CREATE TABLE `question_options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `question_version_id` bigint(20) UNSIGNED NOT NULL,
  `body` longtext NOT NULL,
  `position` int(10) UNSIGNED NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `weight` decimal(12,4) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_options`
--

INSERT INTO `question_options` (`id`, `tenant_id`, `question_version_id`, `body`, `position`, `is_correct`, `weight`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '32', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(2, 1, 1, '42', 2, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(3, 1, 1, '45', 3, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(4, 1, 1, '52', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(5, 1, 2, '2', 1, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(6, 1, 2, '4', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(7, 1, 2, '7', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(8, 1, 2, '9', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(9, 1, 3, 'True', 1, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(10, 1, 3, 'False', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(11, 1, 5, '1', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(12, 1, 5, '2', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(13, 1, 5, '3', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(14, 1, 5, '4', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(15, 1, 6, '-3', 1, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(16, 1, 6, '0', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(17, 1, 6, '3', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(18, 1, 6, '9', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(19, 1, 8, '5', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(20, 1, 8, '6', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(21, 1, 8, '7', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(22, 1, 8, '8', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(23, 1, 9, '13', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(24, 1, 9, '26', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(25, 1, 9, '40', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(26, 1, 9, '80', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(27, 1, 10, 'True', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(28, 1, 10, 'False', 2, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(29, 1, 13, '\\(\\frac{1}{6}\\)', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(30, 1, 13, '\\(\\frac{2}{6}\\)', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(31, 1, 13, '\\(\\frac{3}{4}\\)', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(32, 1, 13, '\\(\\frac{1}{8}\\)', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(33, 1, 14, '2/4', 1, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(34, 1, 14, '3/5', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(35, 1, 14, '4/8', 3, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(36, 1, 14, '5/8', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(37, 1, 15, 'True', 1, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(38, 1, 15, 'False', 2, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(39, 1, 17, '6', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(40, 1, 17, '7', 2, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(41, 1, 17, '8', 3, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(42, 1, 17, '9', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(43, 1, 19, '3', 1, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(44, 1, 19, '4', 2, 1, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(45, 1, 19, '5', 3, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(46, 1, 19, '6', 4, 0, NULL, '2026-12-09 13:35:05', '2026-12-09 13:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `question_versions`
--

CREATE TABLE `question_versions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `body` longtext NOT NULL,
  `explanation` longtext DEFAULT NULL,
  `marks` decimal(12,4) NOT NULL,
  `answer_key` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`answer_key`)),
  `grading_config` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`grading_config`)),
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_versions`
--

INSERT INTO `question_versions` (`id`, `tenant_id`, `question_id`, `version`, `type`, `body`, `explanation`, `marks`, `answer_key`, `grading_config`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 'single_choice', 'What is 15 + 27?', '15 + 27 = 42.', 1.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(2, 1, 2, 1, 'multiple_choice', 'Which of these numbers are prime?', '2 and 7 are prime.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(3, 1, 3, 1, 'true_false', 'Every even number is divisible by 2.', 'True.', 1.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(4, 1, 4, 1, 'fill_blank', 'What is 9 multiplied by 6?', '9 × 6 = 54.', 1.0000, '{\"accepted\":[\"54\",\"fifty-four\"]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(5, 1, 5, 1, 'single_choice', 'Solve \\(2x+4=10\\).', 'Subtract 4 and divide by 2.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(6, 1, 6, 1, 'multiple_choice', 'Which values satisfy \\(x^2=9\\)?', 'Both -3 and 3 square to 9.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(7, 1, 7, 1, 'short_answer', 'Solve \\(3x-5=16\\). Show your working.', 'Add 5 to both sides, then divide by 3. x = 7.', 3.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":true,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(8, 1, 8, 1, 'single_choice', 'What is the positive solution of \\(x^2=49\\)?', 'The positive square root is 7.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0.5\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(9, 1, 9, 1, 'single_choice', 'Find the area of a rectangle with length 8 cm and width 5 cm.', 'Area = length × width = 40 square cm.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(10, 1, 10, 1, 'true_false', 'A triangle has four sides.', 'False. A triangle has three sides.', 1.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(11, 1, 11, 1, 'fill_blank', 'How many degrees are in a right angle?', 'A right angle measures 90 degrees.', 1.0000, '{\"accepted\":[\"90\",\"90 degrees\"]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(12, 1, 12, 1, 'essay', 'Explain how to calculate the perimeter and area of a rectangle, using an example.', 'Award marks for correct formulas, example dimensions, correct calculations and units.', 5.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":true,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(13, 1, 13, 1, 'single_choice', 'Calculate \\(\\frac{1}{2}+\\frac{1}{4}\\).', 'Convert one half to two quarters.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(14, 1, 14, 1, 'multiple_choice', 'Which fractions are equivalent to \\(\\frac{1}{2}\\)?', '2/4 and 4/8 simplify to 1/2.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(15, 1, 15, 1, 'true_false', '\\(\\frac{3}{4}>\\frac{1}{2}\\).', 'Three quarters is greater than one half.', 1.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(16, 1, 16, 1, 'short_answer', 'Explain how to simplify the fraction 12/18.', 'Divide numerator and denominator by their greatest common divisor, 6, to get 2/3.', 3.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":true,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(17, 1, 17, 1, 'single_choice', 'Find the mean of 4, 6, 8 and 10.', '28 divided by 4 equals 7.', 2.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(18, 1, 18, 1, 'fill_blank', 'Find the median of 2, 5, 9, 12 and 15.', 'The middle value is 9.', 1.0000, '{\"accepted\":[\"9\",\"nine\"]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(19, 1, 19, 1, 'single_choice', 'Find the mode of 3, 4, 4, 5 and 6.', '4 occurs most frequently.', 1.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":false,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05'),
(20, 1, 20, 1, 'essay', 'Explain the difference between mean, median and mode using a dataset of your choice.', 'Award marks for accurate definitions, a suitable dataset and correct calculations.', 5.0000, '{\"accepted\":[]}', '{\"negative_marks\":\"0\",\"manual\":true,\"matching\":\"case_insensitive_trimmed\",\"multiple_choice\":\"all_or_nothing\"}', '2026-12-09 14:35:05', '2026-12-09 13:35:05', '2026-12-09 13:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `refunds`
--

CREATE TABLE `refunds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `order_payment_id` bigint(20) UNSIGNED NOT NULL,
  `amount_minor` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `provider_reference` varchar(255) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `tenant_id`, `name`, `code`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Organisation Owner', 'organisation_owner', 'Initial organisation administrator', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 2, 'Organisation Owner', 'organisation_owner', 'Initial organisation administrator', '2026-12-09 11:29:18', '2026-12-09 11:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `role_assignments`
--

CREATE TABLE `role_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_assignments`
--

INSERT INTO `role_assignments` (`id`, `tenant_id`, `membership_id`, `role_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 2, 2, 2, '2026-12-09 11:29:18', '2026-12-09 11:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `tenant_id`, `role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 2, 2, 1, '2026-12-09 11:29:18', '2026-12-09 11:29:18');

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
('7V9RrbLUN6MFNoIv385De48WSJwXCbi22QxZaO2D', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiOW4yRDJ0S1pTY3NjazJ2M2ZWVDFpdW5BMlprc1VBR25QTEdDTENkVCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90L2tpbmdzLWRpZ2ktaHViL2FkbWluL2NidC9leGFtcy81IjtzOjU6InJvdXRlIjtzOjIwOiJhZG1pbi5jYnQuZXhhbXMuc2hvdyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC93b3Jrc3BhY2VzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiYzdmMjExZGQyZjhkNjc4YmM3Njk4Y2M1YWQ4MWUwM2MyNDU5MTRhMmE2M2Q5Y2FkOTcxMzU0MGU4YWU3Y2NkMCI7czoyNzoiZWR1dmVsaXNfY3JlZGVudGlhbF92ZXJzaW9uIjtpOjA7fQ==', 1797076581),
('tTci6DCOYtLlGU1kcFs9686QVKKT4i2zzJ2wvsgL', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiMUZ0Y1ZBbVlnb0lUeUpmQ2tsdXg3WTl1Y3VYVUtpd1ZvOWpwVzVjNiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90L2tpbmdzLWRpZ2ktaHViL2NhbmRpZGF0ZS9hc3Nlc3NtZW50cy81IjtzOjU6InJvdXRlIjtzOjE3OiJjYW5kaWRhdGUuZGV0YWlscyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjc7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImFlNjdhNTQwOWYzMTk3MmJhY2IzNjhlMzU3YjM3ZGNjZjFiMGIxN2FhOTExYTkzOThhNzAxYzRjOGMxYTIxNjgiO3M6Mjc6ImVkdXZlbGlzX2NyZWRlbnRpYWxfdmVyc2lvbiI7aToyO30=', 1797076615);

-- --------------------------------------------------------

--
-- Table structure for table `session_attendance`
--

CREATE TABLE `session_attendance` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `live_session_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `joined_at` datetime DEFAULT NULL,
  `left_at` datetime DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'absent',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `session_recordings`
--

CREATE TABLE `session_recordings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `live_session_id` bigint(20) UNSIGNED NOT NULL,
  `video_asset_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settlements`
--

CREATE TABLE `settlements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `currency` char(3) NOT NULL,
  `amount_minor` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `provider_reference` varchar(255) DEFAULT NULL,
  `settled_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storefront_menus`
--

CREATE TABLE `storefront_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `position` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storefront_pages`
--

CREATE TABLE `storefront_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `seo` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`seo`)),
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storefront_sections`
--

CREATE TABLE `storefront_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `storefront_page_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`content`)),
  `position` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `storefront_settings`
--

CREATE TABLE `storefront_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `theme_id` bigint(20) UNSIGNED DEFAULT NULL,
  `configuration` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`configuration`)),
  `logo_id` bigint(20) UNSIGNED DEFAULT NULL,
  `favicon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_profiles`
--

CREATE TABLE `student_profiles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `student_number` varchar(255) NOT NULL,
  `extra` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`extra`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `access_mode` varchar(20) NOT NULL DEFAULT 'both'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `tenant_id`, `code`, `name`, `status`, `created_at`, `updated_at`, `is_locked`, `is_enabled`, `access_mode`) VALUES
(1, 1, 'MATH', 'Mathematics', 'active', '2026-12-09 13:32:50', '2026-12-11 05:54:37', 0, 1, 'both');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `currency` char(3) NOT NULL,
  `billing_cycle` varchar(255) NOT NULL,
  `starts_at` datetime DEFAULT NULL,
  `current_period_start` datetime DEFAULT NULL,
  `current_period_end` datetime DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `grace_ends_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `tenant_id`, `status`, `currency`, `billing_cycle`, `starts_at`, `current_period_start`, `current_period_end`, `cancelled_at`, `grace_ends_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'active', 'NGN', 'monthly', '2026-12-09 12:08:05', '2026-12-09 12:08:05', '2027-01-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 2, 'active', 'NGN', 'monthly', '2026-12-09 12:29:18', '2026-12-09 12:29:18', '2027-01-09 12:29:18', NULL, NULL, '2026-12-09 11:29:18', '2026-12-09 11:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_changes`
--

CREATE TABLE `subscription_changes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED NOT NULL,
  `requested_by_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`changes`)),
  `effective_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subscription_items`
--

CREATE TABLE `subscription_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_id` bigint(20) UNSIGNED NOT NULL,
  `feature_id` bigint(20) UNSIGNED NOT NULL,
  `feature_price_id` bigint(20) UNSIGNED DEFAULT NULL,
  `feature_name` varchar(255) NOT NULL,
  `recurring_minor` bigint(20) UNSIGNED NOT NULL,
  `setup_minor` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `limits` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`limits`)),
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscription_items`
--

INSERT INTO `subscription_items` (`id`, `tenant_id`, `subscription_id`, `feature_id`, `feature_price_id`, `feature_name`, `recurring_minor`, `setup_minor`, `quantity`, `limits`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 4, 'Core CBT engine', 300000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 1, 1, 2, 3, 'Candidate management', 100000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(3, 1, 1, 3, 8, 'Question bank', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(4, 1, 1, 4, 2, 'Bulk question import', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(5, 1, 1, 5, 9, 'Scheduled examinations', 300000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(6, 1, 1, 6, 7, 'Practice tests', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(7, 1, 1, 7, 6, 'Live examination monitoring', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(8, 1, 1, 8, 5, 'Examination centres', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(9, 1, 1, 9, 1, 'Advanced result analytics', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(10, 1, 1, 10, 12, 'Core e-learning', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(11, 1, 1, 11, 14, 'Course management', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(12, 1, 1, 12, 15, 'Hosted video lessons', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(13, 1, 1, 13, 10, 'Assignments', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(14, 1, 1, 14, 13, 'Course assessments', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(15, 1, 1, 15, 11, 'Cohorts', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(16, 1, 1, 16, 17, 'Live classes', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(17, 1, 1, 17, 16, 'Learning paths', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(18, 1, 1, 18, 21, 'Public storefront', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(19, 1, 1, 19, 18, 'Course sales', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(20, 1, 1, 20, 19, 'Digital products', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(21, 1, 1, 21, 20, 'Payment collection', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(22, 1, 1, 22, 22, 'Certificate generation', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(23, 1, 1, 23, 23, 'Certificate verification', 300000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(24, 1, 1, 24, 24, 'Discussion boards', 300000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(25, 1, 1, 25, 25, 'Messaging', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(26, 1, 1, 26, 26, 'Custom domain', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(27, 1, 1, 27, 27, 'White-label branding', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(28, 1, 1, 28, 28, 'Advanced analytics', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:08:05', '2027-01-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(29, 2, 2, 10, 12, 'Core e-learning', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:29:18', '2027-01-09 12:29:18', '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(30, 2, 2, 11, 14, 'Course management', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:29:18', '2027-01-09 12:29:18', '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(31, 2, 2, 12, 15, 'Hosted video lessons', 500000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:29:18', '2027-01-09 12:29:18', '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(32, 2, 2, 13, 10, 'Assignments', 250000, 0, 1, '{\"unit\":null,\"limit\":null}', '2026-12-09 12:29:18', '2027-01-09 12:29:18', '2026-12-09 11:29:18', '2026-12-09 11:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `support_categories`
--

CREATE TABLE `support_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `support_category_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `priority` varchar(255) NOT NULL DEFAULT 'normal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenants`
--

CREATE TABLE `tenants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `timezone` varchar(255) NOT NULL DEFAULT 'UTC',
  `currency` char(3) NOT NULL DEFAULT 'NGN',
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenants`
--

INSERT INTO `tenants` (`id`, `name`, `slug`, `status`, `timezone`, `currency`, `settings`, `created_at`, `updated_at`) VALUES
(1, 'Kings Digi Hub', 'kings-digi-hub', 'active', 'Africa/Lagos', 'NGN', '{\"organisation_type\":\"academy\",\"contact_email\":\"kingsdigihub@gmail.com\",\"contact_phone\":\"234 916 988 6500\",\"address\":\"Ibadan\"}', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 'Eduvelis Learning Centre', 'learning-centre', 'active', 'Africa/Lagos', 'NGN', '{\"organisation_type\":\"training_centre\",\"contact_email\":\"eduvelis-centre@gmail.com\",\"contact_phone\":\"07085892329\",\"address\":\"lagos\"}', '2026-12-09 11:29:17', '2026-12-09 11:29:17');

-- --------------------------------------------------------

--
-- Table structure for table `tenant_domains`
--

CREATE TABLE `tenant_domains` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `domain` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `verified_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_features`
--

CREATE TABLE `tenant_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `feature_id` bigint(20) UNSIGNED NOT NULL,
  `subscription_item_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `enabled_at` datetime DEFAULT NULL,
  `disabled_at` datetime DEFAULT NULL,
  `configuration` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`configuration`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenant_features`
--

INSERT INTO `tenant_features` (`id`, `tenant_id`, `feature_id`, `subscription_item_id`, `is_enabled`, `enabled_at`, `disabled_at`, `configuration`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 1, 2, 2, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(3, 1, 3, 3, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(4, 1, 4, 4, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(5, 1, 5, 5, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(6, 1, 6, 6, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(7, 1, 7, 7, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(8, 1, 8, 8, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(9, 1, 9, 9, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(10, 1, 10, 10, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(11, 1, 11, 11, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(12, 1, 12, 12, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(13, 1, 13, 13, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(14, 1, 14, 14, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(15, 1, 15, 15, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(16, 1, 16, 16, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(17, 1, 17, 17, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(18, 1, 18, 18, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(19, 1, 19, 19, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(20, 1, 20, 20, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(21, 1, 21, 21, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(22, 1, 22, 22, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(23, 1, 23, 23, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(24, 1, 24, 24, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(25, 1, 25, 25, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(26, 1, 26, 26, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(27, 1, 27, 27, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(28, 1, 28, 28, 1, '2026-12-09 12:08:05', NULL, NULL, '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(29, 2, 10, 29, 1, '2026-12-09 12:29:18', NULL, NULL, '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(30, 2, 11, 30, 1, '2026-12-09 12:29:18', NULL, NULL, '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(31, 2, 12, 31, 1, '2026-12-09 12:29:18', NULL, NULL, '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(32, 2, 13, 32, 1, '2026-12-09 12:29:18', NULL, NULL, '2026-12-09 11:29:18', '2026-12-09 11:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `tenant_memberships`
--

CREATE TABLE `tenant_memberships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `joined_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenant_memberships`
--

INSERT INTO `tenant_memberships` (`id`, `tenant_id`, `user_id`, `status`, `joined_at`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'active', '2026-12-09 12:08:05', '2026-12-09 11:08:05', '2026-12-09 11:08:05'),
(2, 2, 3, 'active', '2026-12-09 12:29:18', '2026-12-09 11:29:18', '2026-12-09 11:29:18'),
(3, 1, 4, 'active', '2026-12-10 08:49:31', '2026-12-10 07:49:31', '2026-12-10 07:49:31'),
(4, 1, 5, 'active', '2026-12-10 08:49:32', '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(5, 1, 6, 'active', '2026-12-10 08:49:32', '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(6, 1, 7, 'active', '2026-12-10 08:49:32', '2026-12-10 07:49:32', '2026-12-10 07:49:32'),
(7, 1, 8, 'active', '2026-12-10 08:49:33', '2026-12-10 07:49:33', '2026-12-10 07:49:33');

-- --------------------------------------------------------

--
-- Table structure for table `tenant_notifications`
--

CREATE TABLE `tenant_notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`data`)),
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tenant_settings`
--

CREATE TABLE `tenant_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`value`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tenant_settings`
--

INSERT INTO `tenant_settings` (`id`, `tenant_id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 1, 'document_branding', '{\"path\":\"institution-logos\\/1\\/92574761-e8ed-40b3-97f7-2531ebb5a9d1.png\",\"mime\":\"image\\/png\"}', '2026-12-11 10:57:19', '2026-12-11 10:57:19');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `themes`
--

CREATE TABLE `themes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `configuration` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`configuration`)),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_attachments`
--

CREATE TABLE `ticket_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_reply_id` bigint(20) UNSIGNED NOT NULL,
  `media_file_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ticket_replies`
--

CREATE TABLE `ticket_replies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `support_ticket_id` bigint(20) UNSIGNED NOT NULL,
  `membership_id` bigint(20) UNSIGNED DEFAULT NULL,
  `platform_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `body` longtext NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `access_mode` varchar(20) NOT NULL DEFAULT 'both'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `tenant_id`, `subject_id`, `parent_id`, `name`, `created_at`, `updated_at`, `is_locked`, `is_enabled`, `access_mode`) VALUES
(1, 1, 1, NULL, 'Arithmetic', '2026-12-09 13:33:07', '2026-12-09 13:33:07', 0, 1, 'both'),
(2, 1, 1, NULL, 'Algebra', '2026-12-09 13:33:16', '2026-12-09 13:33:16', 0, 1, 'both'),
(3, 1, 1, NULL, 'Geometry', '2026-12-09 13:33:25', '2026-12-09 13:33:25', 0, 1, 'both'),
(4, 1, 1, NULL, 'Fractions', '2026-12-09 13:33:36', '2026-12-09 13:33:36', 0, 1, 'both'),
(5, 1, 1, NULL, 'Statistics', '2026-12-09 13:33:50', '2026-12-09 13:33:50', 0, 1, 'both');

-- --------------------------------------------------------

--
-- Table structure for table `usage_records`
--

CREATE TABLE `usage_records` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `feature_id` bigint(20) UNSIGNED NOT NULL,
  `metric` varchar(255) NOT NULL,
  `period_start` datetime NOT NULL,
  `period_end` datetime NOT NULL,
  `quantity` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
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
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `credential_version` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `student_login_id` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `status`, `must_change_password`, `credential_version`, `student_login_id`) VALUES
(1, 'emnexadmin', 'admin@eduvelis.com', NULL, '$2y$12$yaYmtnwOqQH7SAxS15RpMeKCQjLE1Vs76JEI4fMgytwB50wK1unVC', NULL, '2026-12-09 08:58:48', '2026-12-09 08:58:48', 'active', 0, 0, NULL),
(2, 'Miracle Peter', 'miracle.kingsbranding@gmail.com', NULL, '$2y$12$JWmD1jA2GzSGkM.7C/PKNuIFLKIEDhxXwPvpDNfhz9Wl2MasEeNnG', NULL, '2026-12-09 11:08:05', '2026-12-09 12:06:57', 'active', 0, 0, NULL),
(3, 'Edu Owner', 'eduvelis-centreadmin@gmail.com', NULL, '$2y$12$oXast9MZLxi1XUBMAoUlY.yyK0ebLPSRV4DfPXTFTGYvM/PpE.WeO', NULL, '2026-12-09 11:29:18', '2026-12-09 12:07:08', 'active', 0, 0, NULL),
(4, 'Daniel Adewale', 'eduvelis.demo1@example.com', NULL, '$2y$12$SQ2CelcTMmYbuIXnS6VzM.7KBerqmQKtSIF2z8PC9PUJmxlGvF7RC', NULL, '2026-12-10 07:49:31', '2026-12-11 08:19:59', 'active', 0, 0, 'EDTEST001'),
(5, 'Esther Okafor', 'eduvelis.demo2@example.com', NULL, '$2y$12$AAQkDDMTQoLNlIsHQOAdfuxo27TRPmZKYvfaBPDgksLbefSj1LCJa', NULL, '2026-12-10 07:49:32', '2026-12-11 08:19:59', 'active', 0, 0, 'EDTEST002'),
(6, 'Samuel Ibrahim', 'eduvelis.demo3@example.com', NULL, '$2y$12$jEZ3ZjOHdtSLzns0uAEAB.K8QfMQSAKa0yVEpytStvZ7l02zKDL/e', NULL, '2026-12-10 07:49:32', '2026-12-11 08:19:59', 'active', 0, 0, 'EDTEST003'),
(7, 'Grace Eze', 'eduvelis.demo4@example.com', NULL, '$2y$12$Z8LJ4IcHhD8mxi.wJPpBpebDd2X2xcysn1iyrHRzRaR8cDPi/.WoG', 'v9QAfPrf8vIR36HLopq2NlCqak6GzHw7VroQrkYjfK5Hli0UWnKcvM8NnxjB', '2026-12-10 07:49:32', '2026-12-12 09:33:39', 'active', 0, 2, 'EDTEST004'),
(8, 'David Bello', 'eduvelis.demo5@example.com', NULL, '$2y$12$mybCMAWdK5jJ0SImUJ8jP.QJo94dwIsozKytJRI/LABPJYrkJIJDi', 'WoWwkEcd99hnyq0LPVJ213NMC08T1iQojqhcgrlnfsdyuz7gG5v6MJKYHQaq', '2026-12-10 07:49:33', '2026-12-11 08:19:59', 'active', 0, 4, 'EDTEST005');

-- --------------------------------------------------------

--
-- Table structure for table `video_assets`
--

CREATE TABLE `video_assets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tenant_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `external_id` varchar(255) NOT NULL,
  `duration_seconds` int(10) UNSIGNED DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `webhook_events`
--

CREATE TABLE `webhook_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(255) NOT NULL,
  `event_key` varchar(255) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_configurations`
--
ALTER TABLE `academic_configurations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_b5cfc869ce9f03d29f5d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `academic_config_tenant_unique` (`tenant_id`);

--
-- Indexes for table `academic_levels`
--
ALTER TABLE `academic_levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_9f530ec6717f931f1abb` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_acad_d61b3a22104c391b186f` (`tenant_id`,`code`);

--
-- Indexes for table `academic_periods`
--
ALTER TABLE `academic_periods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_04bef83e45f169a242f7` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_fc41dc7fb83f039d3bb3` (`tenant_id`,`academic_session_id`,`name`);

--
-- Indexes for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ba2c34de145080f0daec` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_8ef182ae8c11cc1b9a8d` (`tenant_id`,`name`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_265ed6a4a69693023c44` (`tenant_id`,`id`),
  ADD KEY `fk_e034d0446d4d27a2ae62` (`tenant_id`,`actor_membership_id`),
  ADD KEY `activity_logs_module_created_at_index` (`module`,`created_at`);

--
-- Indexes for table `ai_grading_requests`
--
ALTER TABLE `ai_grading_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ai_grade_tenant_date` (`tenant_id`,`created_at`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ff742db2f62be8748326` (`tenant_id`,`id`),
  ADD KEY `fk_1cc5305f147b4c0b3d8d` (`tenant_id`,`author_id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c71f8462f965ac0abd15` (`tenant_id`,`id`),
  ADD KEY `fk_8601222eb9d51e5183b1` (`tenant_id`,`course_id`),
  ADD KEY `fk_a9904b88c9a5eb5317be` (`tenant_id`,`lesson_id`);

--
-- Indexes for table `assignment_feedback`
--
ALTER TABLE `assignment_feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4ce82ee088c7bda81341` (`tenant_id`,`id`),
  ADD KEY `fk_5116878ea8b49207cf34` (`tenant_id`,`assignment_submission_id`),
  ADD KEY `fk_33e78f4a5b9300feec17` (`tenant_id`,`membership_id`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_d42c36739e7249a07665` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_6b0b708c9edd43ef0363` (`tenant_id`,`assignment_id`,`enrollment_id`),
  ADD KEY `fk_021d9105ee5a1337075e` (`tenant_id`,`enrollment_id`),
  ADD KEY `fk_b19f2c71f07c989bede0` (`tenant_id`,`media_file_id`);

--
-- Indexes for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_3252f708e7eeca35ff1f` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_61f22437c6f92b28ccf6` (`tenant_id`,`attempt_question_id`),
  ADD KEY `fk_0af0d4db4744b3659983` (`tenant_id`,`graded_by_id`);

--
-- Indexes for table `attempt_events`
--
ALTER TABLE `attempt_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fe6780a16cfc961bc6f4` (`tenant_id`,`id`),
  ADD KEY `ix_3e9c013baa59a321c235` (`tenant_id`,`exam_attempt_id`,`occurred_at`);

--
-- Indexes for table `attempt_questions`
--
ALTER TABLE `attempt_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_91ed5118c01d76e39904` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_cd9aa9ea9afa31f6bd33` (`tenant_id`,`exam_attempt_id`,`position`),
  ADD KEY `fk_c657862983d8c9769a51` (`tenant_id`,`question_version_id`),
  ADD KEY `fk_f78085d18039db43319b` (`tenant_id`,`exam_section_id`);

--
-- Indexes for table `bundle_items`
--
ALTER TABLE `bundle_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_94666ed791c1ffd14b42` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_b1f628bb86f4c98f7a1f` (`tenant_id`,`product_bundle_id`,`product_id`),
  ADD KEY `fk_f31bb00d132773207687` (`tenant_id`,`product_id`);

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
-- Indexes for table `candidate_academic_enrolments`
--
ALTER TABLE `candidate_academic_enrolments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_5c0834738c13b1aa2733` (`tenant_id`,`id`),
  ADD UNIQUE KEY `academic_enrolment_unique` (`tenant_id`,`candidate_profile_id`,`academic_session_id`,`programme_id`,`level_id`),
  ADD UNIQUE KEY `uq_acad_enr_nullable` (`tenant_id`,`candidate_profile_id`,`norm_programme_id`,`norm_level_id`,`norm_academic_session_id`),
  ADD KEY `fk_flex_91b1e97f1c79574a9557` (`tenant_id`,`programme_id`),
  ADD KEY `fk_flex_1d4a399768128e3212cc` (`tenant_id`,`level_id`),
  ADD KEY `fk_flex_d305f77d03cf3cb99ea6` (`tenant_id`,`academic_session_id`);

--
-- Indexes for table `candidate_groups`
--
ALTER TABLE `candidate_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_a17616d0a8aa82949ff0` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_dbc6feb6079a3c07c124` (`tenant_id`,`code`);

--
-- Indexes for table `candidate_group_members`
--
ALTER TABLE `candidate_group_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_7eb59d4d99ff95c79fcd` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_1461375871634ade7adb` (`tenant_id`,`candidate_group_id`,`candidate_profile_id`),
  ADD KEY `fk_298d24b8e3b6736f871d` (`tenant_id`,`candidate_profile_id`);

--
-- Indexes for table `candidate_profiles`
--
ALTER TABLE `candidate_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_45e6221de75f9b7dd198` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_01f99b8a12f86ef1cbde` (`tenant_id`,`membership_id`),
  ADD UNIQUE KEY `uq_11882d8cd8a294790bf8` (`tenant_id`,`candidate_number`),
  ADD KEY `fk_95f47d37a8a148e4f614` (`tenant_id`,`photo_id`);

--
-- Indexes for table `candidate_subject_registrations`
--
ALTER TABLE `candidate_subject_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_622b3a5eba65d9605110` (`tenant_id`,`id`),
  ADD UNIQUE KEY `academic_registration_unique` (`tenant_id`,`enrolment_id`,`programme_subject_id`),
  ADD KEY `fk_acad_762daea7a8905e46ae34` (`tenant_id`,`programme_subject_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_dba251e48a716d8bd41a` (`tenant_id`,`id`),
  ADD KEY `fk_b9a150d58720de9f3274` (`tenant_id`,`membership_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_805123c9067b552633e0` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_9944a8f9b7735aa52de4` (`tenant_id`,`cart_id`,`product_id`),
  ADD KEY `fk_19512970470ae3907fef` (`tenant_id`,`product_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1e54e0bc7f0a65da32f2` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_036acc5de3ec95260f51` (`serial`),
  ADD UNIQUE KEY `uq_ecdc9f16d559dc2c24aa` (`verification_token`),
  ADD KEY `fk_332bded251302fa23929` (`tenant_id`,`certificate_template_id`),
  ADD KEY `fk_ff2cee0ed499ac191ac2` (`tenant_id`,`membership_id`),
  ADD KEY `fk_aa45e500f0658b143e89` (`tenant_id`,`enrollment_id`),
  ADD KEY `fk_5c9855f0175729a4a6f2` (`tenant_id`,`exam_result_id`);

--
-- Indexes for table `certificate_revocations`
--
ALTER TABLE `certificate_revocations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9d47534865e3a1e4de4d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_e24f04d6b14da182fa0f` (`tenant_id`,`certificate_id`),
  ADD KEY `fk_52bb92a226a63b5eb1dd` (`tenant_id`,`membership_id`);

--
-- Indexes for table `certificate_rules`
--
ALTER TABLE `certificate_rules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_93357baedddf1695194d` (`tenant_id`,`id`),
  ADD KEY `fk_df674a5a811515565946` (`tenant_id`,`certificate_template_id`),
  ADD KEY `fk_891ba609936d4198f71d` (`tenant_id`,`course_id`),
  ADD KEY `fk_6a37ac0eaae1ac3db9e4` (`tenant_id`,`examination_id`);

--
-- Indexes for table `certificate_templates`
--
ALTER TABLE `certificate_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_401d1e238f76f7a2a8f1` (`tenant_id`,`id`),
  ADD KEY `fk_5b8d624cae7483b64c28` (`tenant_id`,`background_id`);

--
-- Indexes for table `cohorts`
--
ALTER TABLE `cohorts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bf8bc3bbe23f07e5af18` (`tenant_id`,`id`),
  ADD KEY `fk_f8df03533a704b91f6f4` (`tenant_id`,`course_id`);

--
-- Indexes for table `cohort_members`
--
ALTER TABLE `cohort_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9a972f0f3cb7fafa25cf` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_cc148b040c68a3a4dadb` (`tenant_id`,`cohort_id`,`enrollment_id`),
  ADD KEY `fk_9506d1589a5f17f24e3e` (`tenant_id`,`enrollment_id`);

--
-- Indexes for table `commissions`
--
ALTER TABLE `commissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ffb150f13ae30a24ec83` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_32abe538d733f255362a` (`tenant_id`,`order_id`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c69a73f31447bc763678` (`tenant_id`,`id`);

--
-- Indexes for table `conversation_members`
--
ALTER TABLE `conversation_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ee69aaa71471296b4b4c` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_583dd3b4746393083853` (`tenant_id`,`conversation_id`,`membership_id`),
  ADD KEY `fk_f9a6e82581ca0c9a3c40` (`tenant_id`,`membership_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_aa85ab923f7d21c981b7` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_660ebb7b6e1c03b79864` (`tenant_id`,`code`);

--
-- Indexes for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bc6a5c368de6d9621228` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_eb51d88e68255e3af6b9` (`tenant_id`,`coupon_id`,`order_id`),
  ADD KEY `fk_714531fc861d51be6d7d` (`tenant_id`,`order_id`),
  ADD KEY `fk_dd64286c80df1cced764` (`tenant_id`,`membership_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_497dbb93c6670337aea9` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_47c205ab85840eba1a3b` (`tenant_id`,`slug`),
  ADD KEY `fk_7c5e4a4d3fded28b0d8a` (`tenant_id`,`course_category_id`),
  ADD KEY `fk_a7485f0ada3dc795d208` (`tenant_id`,`thumbnail_id`),
  ADD KEY `ix_7bd8a011d0ab060fe12f` (`tenant_id`,`status`);

--
-- Indexes for table `course_announcements`
--
ALTER TABLE `course_announcements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_2109f7969a149e6732ac` (`tenant_id`,`id`),
  ADD KEY `fk_b00b1dd9b23aef3ce1cf` (`tenant_id`,`course_id`),
  ADD KEY `fk_f760e1370cd2b9077a1a` (`tenant_id`,`author_id`);

--
-- Indexes for table `course_assessments`
--
ALTER TABLE `course_assessments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_24350611c2a131bf6b25` (`tenant_id`,`id`),
  ADD KEY `fk_1ee6bbab403b65390498` (`tenant_id`,`course_id`),
  ADD KEY `fk_fb46b684670358570ef3` (`tenant_id`,`lesson_id`),
  ADD KEY `fk_6c96cbe6aec5360151df` (`tenant_id`,`examination_id`);

--
-- Indexes for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_2af3e999b8f1fbfd16d2` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_678a7252ad9a4d087d38` (`tenant_id`,`slug`),
  ADD KEY `fk_d33f6022c314c00b2f3f` (`tenant_id`,`parent_id`);

--
-- Indexes for table `course_instructors`
--
ALTER TABLE `course_instructors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4a5f02e441ff8be5b81d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_7024665e2430a59e49cb` (`tenant_id`,`course_id`,`instructor_profile_id`),
  ADD KEY `fk_8c16260ab122ae685f35` (`tenant_id`,`instructor_profile_id`);

--
-- Indexes for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4b3617d99606347a8bc9` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_d017a8ee65eb5ce2846b` (`tenant_id`,`course_id`,`required_course_id`),
  ADD KEY `fk_22213137b6127c97414d` (`tenant_id`,`required_course_id`);

--
-- Indexes for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1ac849a4111e8572e360` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_0e3e31d073375e0cf245` (`tenant_id`,`course_id`,`membership_id`),
  ADD KEY `fk_e3f32a46410786c8e817` (`tenant_id`,`membership_id`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_b7c7f342e2a387939db7` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_48790aed45aeb57e4cb3` (`tenant_id`,`course_id`,`position`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_b568f6c4ad4bfb0c0b64` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_acad_8337aadfc0ea3cd3526a` (`tenant_id`,`code`),
  ADD KEY `fk_acad_4929f3c00b3494dfc284` (`tenant_id`,`faculty_id`);

--
-- Indexes for table `discounts`
--
ALTER TABLE `discounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_010e800ce763ae76fcf4` (`code`);

--
-- Indexes for table `discussions`
--
ALTER TABLE `discussions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_859cd8621ba9ba6a6a23` (`tenant_id`,`id`),
  ADD KEY `fk_e3dcc59268f0f8792147` (`tenant_id`,`course_id`),
  ADD KEY `fk_08a8a372b8b490de3eea` (`tenant_id`,`author_id`);

--
-- Indexes for table `discussion_replies`
--
ALTER TABLE `discussion_replies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_0bb9278a4a724259b6f7` (`tenant_id`,`id`),
  ADD KEY `fk_dc72c38b3a61a00468d7` (`tenant_id`,`discussion_id`),
  ADD KEY `fk_79f44fc39aa845f7ae05` (`tenant_id`,`author_id`),
  ADD KEY `fk_acadf073c87a3139a022` (`tenant_id`,`parent_id`);

--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ab5c6c707010ad6fe985` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_1387521e7f93540dc40d` (`tenant_id`,`code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c7bfadf7aeb191f1855e` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_63dd98d93395c77bd8c3` (`tenant_id`,`course_id`,`membership_id`),
  ADD KEY `fk_af1bf775d807a08a7666` (`tenant_id`,`membership_id`);

--
-- Indexes for table `examinations`
--
ALTER TABLE `examinations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_373be819004a54f8995e` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_exam_code` (`tenant_id`,`code`),
  ADD KEY `fk_7e03935a986572d53d18` (`tenant_id`,`academic_period_id`),
  ADD KEY `fk_08280fae34bd23df6b9f` (`tenant_id`,`grading_scale_id`),
  ADD KEY `fk_58150cbed7b6e9984647` (`tenant_id`,`created_by_id`),
  ADD KEY `ix_1ca3e68c13c277e88d5b` (`tenant_id`,`status`),
  ADD KEY `fk_exam_curriculum` (`tenant_id`,`programme_subject_id`);

--
-- Indexes for table `exam_access_codes`
--
ALTER TABLE `exam_access_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_2778b4a39684863e9e30` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_86f112922a457ec9f295` (`tenant_id`,`code_hash`),
  ADD KEY `fk_687677e8f25682c8e075` (`tenant_id`,`exam_assignment_id`);

--
-- Indexes for table `exam_assignments`
--
ALTER TABLE `exam_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_3d0170bf1fa2e5c858a8` (`tenant_id`,`id`),
  ADD KEY `fk_8fc3e9d5ff29f73e69a1` (`tenant_id`,`examination_id`),
  ADD KEY `fk_fdd77efafb54ffd8b736` (`tenant_id`,`candidate_profile_id`),
  ADD KEY `fk_07e5e9026f61e3241238` (`tenant_id`,`candidate_group_id`),
  ADD KEY `fk_ed36a19ec66906f61547` (`tenant_id`,`exam_schedule_id`),
  ADD KEY `fk_cba65573d48f05a9adbf` (`tenant_id`,`exam_batch_id`);

--
-- Indexes for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1af6a5c235ebfccb6e93` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_ae39f76086223eaa98d9` (`tenant_id`,`examination_id`,`membership_id`,`attempt_number`),
  ADD KEY `fk_9eb4eb112c8a4066c7e9` (`tenant_id`,`membership_id`),
  ADD KEY `fk_4bd5ab47ccb6507d50e2` (`tenant_id`,`exam_schedule_id`),
  ADD KEY `fk_d1c6973caabd09a71c20` (`tenant_id`,`exam_assignment_id`),
  ADD KEY `ix_6b7d32aaa4055cf416c6` (`tenant_id`,`status`,`expires_at`);

--
-- Indexes for table `exam_batches`
--
ALTER TABLE `exam_batches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_318dcdeadbe01ed93983` (`tenant_id`,`id`),
  ADD KEY `fk_7598d97e515d2c03b7d9` (`tenant_id`,`exam_schedule_id`),
  ADD KEY `fk_78cf6e228786925b9380` (`tenant_id`,`exam_hall_id`);

--
-- Indexes for table `exam_centres`
--
ALTER TABLE `exam_centres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_78b5d2638dbc6b166cd6` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_87ec86c1b6146ca54486` (`tenant_id`,`code`);

--
-- Indexes for table `exam_halls`
--
ALTER TABLE `exam_halls`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1e61a298fb3881793282` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_f4e514edeb679b842faf` (`tenant_id`,`exam_centre_id`,`name`);

--
-- Indexes for table `exam_incidents`
--
ALTER TABLE `exam_incidents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_25784b524145f7e718b3` (`tenant_id`,`id`),
  ADD KEY `fk_61fe2f3ce309e1596541` (`tenant_id`,`exam_attempt_id`),
  ADD KEY `fk_21d4c4e805cae119ae6d` (`tenant_id`,`reported_by_id`);

--
-- Indexes for table `exam_pool_versions`
--
ALTER TABLE `exam_pool_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_epv_version` (`tenant_id`,`pool_id`,`question_version_id`),
  ADD KEY `fk_epv_version` (`tenant_id`,`question_version_id`);

--
-- Indexes for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_52c15089d2d37a699d56` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_763863078c8bc3f18f36` (`tenant_id`,`exam_section_id`,`position`),
  ADD UNIQUE KEY `uq_d3f06a19ab102df578a9` (`tenant_id`,`exam_section_id`,`question_version_id`),
  ADD KEY `fk_0d7d729d1e28982de5dc` (`tenant_id`,`question_version_id`);

--
-- Indexes for table `exam_question_pools`
--
ALTER TABLE `exam_question_pools`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9d928c3feeddfef87c02` (`tenant_id`,`id`),
  ADD KEY `fk_e1bfa3a8608cccad3249` (`tenant_id`,`exam_section_id`),
  ADD KEY `fk_3b76f968fa67ee169456` (`tenant_id`,`question_bank_id`),
  ADD KEY `fk_4b2649fe605491438a82` (`tenant_id`,`topic_id`);

--
-- Indexes for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_791aad11fec838838566` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_7ca7afe5752e4fb2362b` (`tenant_id`,`exam_attempt_id`);

--
-- Indexes for table `exam_result_adjustments`
--
ALTER TABLE `exam_result_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_5acbcec40af4b352c3ba` (`tenant_id`,`id`),
  ADD KEY `fk_d2024808a097b9681267` (`tenant_id`,`exam_result_id`),
  ADD KEY `fk_b5ba4c7caeb4d0496981` (`tenant_id`,`adjusted_by_id`);

--
-- Indexes for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_3556c1c6eabc44983c4c` (`tenant_id`,`id`),
  ADD KEY `fk_6598455d43702b939aad` (`tenant_id`,`examination_id`),
  ADD KEY `ix_4fab178044a215f58038` (`tenant_id`,`opens_at`,`closes_at`);

--
-- Indexes for table `exam_sections`
--
ALTER TABLE `exam_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_f1682207ae575572cbe5` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_4066e6ec59773b104105` (`tenant_id`,`examination_id`,`position`),
  ADD KEY `fk_714ebe57b86b6d584adf` (`tenant_id`,`subject_id`);

--
-- Indexes for table `faculties`
--
ALTER TABLE `faculties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_e8101db5dbe27ac2ce1c` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_acad_a0a450f0d5963f3b8bb1` (`tenant_id`,`code`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1cde4f8dc5473943ff11` (`tenant_id`,`id`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4ec39bda21f9b3d46788` (`code`),
  ADD KEY `fk_4b20931dfb7b9e901e6f` (`module_id`);

--
-- Indexes for table `feature_dependencies`
--
ALTER TABLE `feature_dependencies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_28840c28739765bb746b` (`feature_id`,`required_feature_id`),
  ADD KEY `fk_1a3155ab4b0ec2951d35` (`required_feature_id`);

--
-- Indexes for table `feature_prices`
--
ALTER TABLE `feature_prices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_f37c4e769fbfab48ef23` (`feature_id`,`currency`,`billing_cycle`,`effective_at`);

--
-- Indexes for table `grading_scales`
--
ALTER TABLE `grading_scales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_59992dd3e58e1783c09f` (`tenant_id`,`id`);

--
-- Indexes for table `instructor_profiles`
--
ALTER TABLE `instructor_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bb804d57282f8619b1fd` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_69b55dff1cef26772f19` (`tenant_id`,`membership_id`),
  ADD KEY `fk_1f5d60e7d0eeb56d988f` (`tenant_id`,`photo_id`);

--
-- Indexes for table `invigilator_assignments`
--
ALTER TABLE `invigilator_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_6d38088ee08c207406bf` (`tenant_id`,`id`),
  ADD KEY `fk_470534e0b0fcbdefaac6` (`tenant_id`,`exam_schedule_id`),
  ADD KEY `fk_e0eda58296003d19c224` (`tenant_id`,`membership_id`),
  ADD KEY `fk_2c7216c2addef4c2d0a5` (`tenant_id`,`exam_hall_id`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1d1f9f4ebc3b61cdc83c` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_e890b754e5c7ccf21250` (`tenant_id`,`number`),
  ADD KEY `fk_478ca4163346871cbabb` (`tenant_id`,`subscription_id`),
  ADD KEY `ix_c1ee97f79a7b4dc4ed07` (`tenant_id`,`status`,`due_at`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4eb1d8aec1e135afdd45` (`tenant_id`,`id`),
  ADD KEY `fk_b2c24880d15f14bb8042` (`tenant_id`,`invoice_id`),
  ADD KEY `fk_4167cdcb164c9c92cab2` (`tenant_id`,`subscription_item_id`);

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
-- Indexes for table `learning_paths`
--
ALTER TABLE `learning_paths`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_8ac03a6127e3e851aa29` (`tenant_id`,`id`);

--
-- Indexes for table `learning_path_courses`
--
ALTER TABLE `learning_path_courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_6166e8f03874257fc5c0` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_98ac88181080e265474a` (`tenant_id`,`learning_path_id`,`position`),
  ADD UNIQUE KEY `uq_be9715b45638a23f209a` (`tenant_id`,`learning_path_id`,`course_id`),
  ADD KEY `fk_633291f58148e4ae252d` (`tenant_id`,`course_id`);

--
-- Indexes for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c6616fd1964e16620525` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_49f48ea60accb4744b7f` (`tenant_id`,`reference`),
  ADD KEY `fk_54adaec87715f9f5fce1` (`tenant_id`,`order_id`),
  ADD KEY `fk_0d4f9a80952f22025ec9` (`tenant_id`,`settlement_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_357342935e30bdceec79` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_3fa39c2e1784759e4a3c` (`tenant_id`,`course_section_id`,`position`),
  ADD KEY `fk_f8467fd574b7830f2397` (`tenant_id`,`video_asset_id`);

--
-- Indexes for table `lesson_bookmarks`
--
ALTER TABLE `lesson_bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_6c512772be3e413f6c1a` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_2a66fccdb0a915fbfaa7` (`tenant_id`,`enrollment_id`,`lesson_id`),
  ADD KEY `fk_1b761e790f706d82143b` (`tenant_id`,`lesson_id`);

--
-- Indexes for table `lesson_notes`
--
ALTER TABLE `lesson_notes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_d0a988e3bf446c0b0fa5` (`tenant_id`,`id`),
  ADD KEY `fk_c57c02daf0e0a9edcac0` (`tenant_id`,`enrollment_id`),
  ADD KEY `fk_4ccf23f833ff663ad010` (`tenant_id`,`lesson_id`);

--
-- Indexes for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_e4d6fd7f9616c678d0e4` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_713e9be4d98129f18e89` (`tenant_id`,`enrollment_id`,`lesson_id`),
  ADD KEY `fk_4048dc85a8065766a3dd` (`tenant_id`,`lesson_id`);

--
-- Indexes for table `lesson_resources`
--
ALTER TABLE `lesson_resources`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_a9b515b4a4c36e3c042b` (`tenant_id`,`id`),
  ADD KEY `fk_92e40e141fde2c52644e` (`tenant_id`,`lesson_id`),
  ADD KEY `fk_8f9dd5dd7999c81f2bfc` (`tenant_id`,`media_file_id`);

--
-- Indexes for table `live_sessions`
--
ALTER TABLE `live_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_d76b92d6466ca9c15f4f` (`tenant_id`,`id`),
  ADD KEY `fk_ffa3cb753dac01779693` (`tenant_id`,`cohort_id`);

--
-- Indexes for table `media_files`
--
ALTER TABLE `media_files`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_738139a07e19e8c699d8` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_24dc80942a8ba781fa76` (`tenant_id`,`disk`,`path`),
  ADD KEY `fk_bd7f61aff42edd2140f9` (`tenant_id`,`uploaded_by_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_eb2e5960bbb8e9f86fa9` (`tenant_id`,`id`),
  ADD KEY `fk_53064aeab5d014c62edc` (`tenant_id`,`conversation_id`),
  ADD KEY `fk_5de15a0b65282ef5b0a5` (`tenant_id`,`sender_id`),
  ADD KEY `fk_0d60a60fb44925eb6b1f` (`tenant_id`,`media_file_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_16e999c481115ba9478f` (`code`);

--
-- Indexes for table `navigation_items`
--
ALTER TABLE `navigation_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_32dcfc63467089034b9a` (`code`),
  ADD KEY `fk_626351f6964a72742b15` (`parent_id`),
  ADD KEY `fk_b94439963b27ff832b37` (`feature_id`),
  ADD KEY `fk_65fe6f550216f74c0e01` (`permission_id`);

--
-- Indexes for table `notification_preferences`
--
ALTER TABLE `notification_preferences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9b0345834b288728f1fe` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_ab50a0c7251392c88061` (`tenant_id`,`membership_id`,`channel`,`event`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_82fa5d8562d5e24ff14c` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_0216e66688ddbae92f6d` (`tenant_id`,`number`),
  ADD KEY `fk_e11f7857f4b7c7265ad6` (`tenant_id`,`membership_id`),
  ADD KEY `fk_d2a5c88615c54fa18874` (`tenant_id`,`coupon_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c48cd3086f8f7bc5bb88` (`tenant_id`,`id`),
  ADD KEY `fk_41fcf6da6de5c2bad79a` (`tenant_id`,`order_id`),
  ADD KEY `fk_d47d5edc2c1bc8f87505` (`tenant_id`,`product_id`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_0539f50923aa5dcc90ba` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_0f08c9d1bd03d25ef06a` (`tenant_id`,`provider`,`reference`),
  ADD KEY `fk_1cdf022ef8f8bf8d42b9` (`tenant_id`,`order_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_e935e0452ca964c770a6` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_263ca898dcb02c3c4cb3` (`tenant_id`,`provider`,`reference`),
  ADD KEY `fk_e7305f93cf66a39fcd2d` (`tenant_id`,`invoice_id`);

--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_96cd16c38933635e2e82` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_1c5360f0d1601a938c8d` (`tenant_id`,`provider`,`provider_reference`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4bbd588a96515ba0d6b2` (`code`),
  ADD KEY `permissions_scope_module_code_index` (`scope`,`module_code`);

--
-- Indexes for table `platform_activity_logs`
--
ALTER TABLE `platform_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_c5d0036994153b2716a7` (`actor_user_id`),
  ADD KEY `platform_activity_logs_module_created_at_index` (`module`,`created_at`);

--
-- Indexes for table `platform_roles`
--
ALTER TABLE `platform_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_49388e21f375ef301c29` (`code`);

--
-- Indexes for table `platform_role_assignments`
--
ALTER TABLE `platform_role_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fc0bcced0287552af531` (`platform_role_id`,`user_id`),
  ADD KEY `fk_c74010eab02cfbf602af` (`user_id`);

--
-- Indexes for table `platform_role_permissions`
--
ALTER TABLE `platform_role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ba302deebabadcaa6bf7` (`platform_role_id`,`permission_id`),
  ADD KEY `fk_8d22fce04db1ad16f088` (`permission_id`);

--
-- Indexes for table `platform_settings`
--
ALTER TABLE `platform_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_e81da82c6e22189ac9f5` (`key`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_3717fd3d1fefaaa6dfe5` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_4b84c8a5fbd36657b12a` (`tenant_id`,`slug`),
  ADD KEY `fk_fff0f6e765a89c66eca5` (`tenant_id`,`product_category_id`),
  ADD KEY `fk_754ee2dd212846c82aed` (`tenant_id`,`course_id`),
  ADD KEY `fk_9f76db1ba7ccc25ed5e9` (`tenant_id`,`examination_id`);

--
-- Indexes for table `product_bundles`
--
ALTER TABLE `product_bundles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_3b75ae6bbfd3d7811e1c` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_33465d20a9b0ff2ce1e3` (`tenant_id`,`product_id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_21555fe6b9e2eabedb8d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_001e779a813a2848c90d` (`tenant_id`,`slug`);

--
-- Indexes for table `product_entitlements`
--
ALTER TABLE `product_entitlements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c6cae445e638a0de5636` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_854ab60ead94fba1183a` (`tenant_id`,`order_item_id`,`membership_id`,`product_id`),
  ADD KEY `fk_f550c5210fc3c07d8fb4` (`tenant_id`,`membership_id`),
  ADD KEY `fk_a11e67862763ef9791bf` (`tenant_id`,`product_id`);

--
-- Indexes for table `product_files`
--
ALTER TABLE `product_files`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_8cb886cf1ff3c5aa982d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_bbea10c56083e1dc33bf` (`tenant_id`,`product_id`,`media_file_id`),
  ADD KEY `fk_5ad9e72f562a17d89cd9` (`tenant_id`,`media_file_id`);

--
-- Indexes for table `programmes`
--
ALTER TABLE `programmes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_5f1571c43ac17ee8934a` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_acad_589f7eb570e2301ffe0e` (`tenant_id`,`code`),
  ADD KEY `fk_acad_dc78f9ea3896661dc3a5` (`tenant_id`,`department_id`);

--
-- Indexes for table `programme_subjects`
--
ALTER TABLE `programme_subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_acad_424a77010a5914c3b9d5` (`tenant_id`,`id`),
  ADD UNIQUE KEY `academic_curriculum_unique` (`tenant_id`,`programme_id`,`subject_id`,`level_id`,`academic_period_id`),
  ADD UNIQUE KEY `uq_acad_map_nullable` (`tenant_id`,`subject_id`,`norm_programme_id`,`norm_level_id`,`norm_academic_session_id`,`norm_academic_period_id`),
  ADD KEY `fk_acad_map_session` (`tenant_id`,`academic_session_id`),
  ADD KEY `fk_flex_7da5cd1735fe1077c7f4` (`tenant_id`,`level_id`),
  ADD KEY `fk_flex_1f25765b9d8c3bbf95e7` (`tenant_id`,`academic_period_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_011d8244f417a9a8f568` (`tenant_id`,`id`),
  ADD KEY `fk_83f9a8536649bb4dcd08` (`tenant_id`,`question_bank_id`),
  ADD KEY `fk_9a2775fa0612f94c98ae` (`tenant_id`,`topic_id`),
  ADD KEY `fk_76a4947eab075341e253` (`tenant_id`,`created_by_id`),
  ADD KEY `ix_81af9f27d5f6479afed6` (`tenant_id`,`status`);

--
-- Indexes for table `question_attachments`
--
ALTER TABLE `question_attachments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_966c068fd0d5c5e95f3d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_3954009616c4e5ca604c` (`tenant_id`,`question_version_id`,`media_file_id`),
  ADD KEY `fk_09f86f5b80b2f21cdba6` (`tenant_id`,`media_file_id`);

--
-- Indexes for table `question_banks`
--
ALTER TABLE `question_banks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_763450cd398080f92f74` (`tenant_id`,`id`),
  ADD KEY `fk_9f2caf7c64127362cbec` (`tenant_id`,`subject_id`),
  ADD KEY `fk_0cc861a55b3096eff9ed` (`tenant_id`,`created_by_id`);

--
-- Indexes for table `question_import_receipts`
--
ALTER TABLE `question_import_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `question_import_receipts_token_hash_unique` (`token_hash`),
  ADD KEY `question_import_receipts_tenant_id_foreign` (`tenant_id`),
  ADD KEY `question_import_receipts_actor_user_id_foreign` (`actor_user_id`);

--
-- Indexes for table `question_options`
--
ALTER TABLE `question_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9eea289fd61518283d51` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_70efa5d640f03e0007c3` (`tenant_id`,`question_version_id`,`position`);

--
-- Indexes for table `question_versions`
--
ALTER TABLE `question_versions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_7517bf38835b40aad175` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_c1f2a3d29e328a8a6c80` (`tenant_id`,`question_id`,`version`);

--
-- Indexes for table `refunds`
--
ALTER TABLE `refunds`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_5a1080197b2393fd46e7` (`tenant_id`,`id`),
  ADD KEY `fk_59f8cd072c96c8df4855` (`tenant_id`,`order_payment_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_87dd13061d26a026947d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_14e282c67558af48b507` (`tenant_id`,`code`);

--
-- Indexes for table `role_assignments`
--
ALTER TABLE `role_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_087f2b031730b72cd746` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_13deb734bb4d42d3ee2c` (`tenant_id`,`membership_id`,`role_id`),
  ADD KEY `fk_b6530032a7a2e4cfa02f` (`tenant_id`,`role_id`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_80d8ca402049aafd0099` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_768e9ab4f2b4c7cd6246` (`tenant_id`,`role_id`,`permission_id`),
  ADD KEY `fk_d1dbde1f9f8fb397021a` (`permission_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `session_attendance`
--
ALTER TABLE `session_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_07a40f1514fde84a6886` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_04cb1aecaa99f6e8e0c0` (`tenant_id`,`live_session_id`,`membership_id`),
  ADD KEY `fk_97fc18d958019a5fded3` (`tenant_id`,`membership_id`);

--
-- Indexes for table `session_recordings`
--
ALTER TABLE `session_recordings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_e7a6bf9e106f0610b96e` (`tenant_id`,`id`),
  ADD KEY `fk_5a44f2f97fe05e275aaa` (`tenant_id`,`live_session_id`),
  ADD KEY `fk_e6d13ec2652154b95d83` (`tenant_id`,`video_asset_id`);

--
-- Indexes for table `settlements`
--
ALTER TABLE `settlements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_98f572f37c82b3ae850e` (`tenant_id`,`id`);

--
-- Indexes for table `storefront_menus`
--
ALTER TABLE `storefront_menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_94c88c3bab8e15e70a51` (`tenant_id`,`id`),
  ADD KEY `fk_994d3e7f0f3738a301ae` (`tenant_id`,`parent_id`);

--
-- Indexes for table `storefront_pages`
--
ALTER TABLE `storefront_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_04c4155d252589ca03c3` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_f7cb8b506849d90669c4` (`tenant_id`,`slug`);

--
-- Indexes for table `storefront_sections`
--
ALTER TABLE `storefront_sections`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_3cedf95fa14d2257a6fc` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_99403e4032135081aa05` (`tenant_id`,`storefront_page_id`,`position`);

--
-- Indexes for table `storefront_settings`
--
ALTER TABLE `storefront_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9ea291375a2ff319a9d8` (`tenant_id`,`id`),
  ADD UNIQUE KEY `storefront_settings_tenant_id_unique` (`tenant_id`),
  ADD KEY `fk_828bf81d35176ce87c2d` (`theme_id`),
  ADD KEY `fk_c1b589dbf1fe7db5756e` (`tenant_id`,`logo_id`),
  ADD KEY `fk_864ed6e2384e1621a2d0` (`tenant_id`,`favicon_id`);

--
-- Indexes for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_1ec931025efdf94e3e55` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_9543eb2b2da7c65618eb` (`tenant_id`,`membership_id`),
  ADD UNIQUE KEY `uq_806b6a8f55fa4f883c0c` (`tenant_id`,`student_number`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c34ffd34533c783a1741` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_e34a233bf131b7af4d95` (`tenant_id`,`code`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fc4c245ba8582914c661` (`tenant_id`,`id`),
  ADD KEY `ix_44b08d455270b91de2da` (`tenant_id`,`status`,`current_period_end`);

--
-- Indexes for table `subscription_changes`
--
ALTER TABLE `subscription_changes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_6963530892efec442712` (`tenant_id`,`id`),
  ADD KEY `fk_4c80124f3f84433acb4d` (`tenant_id`,`subscription_id`),
  ADD KEY `fk_803bf727030960dd9c92` (`tenant_id`,`requested_by_id`);

--
-- Indexes for table `subscription_items`
--
ALTER TABLE `subscription_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_a32ff28573c9ee0366cd` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_062d0e9d520254e9de36` (`tenant_id`,`subscription_id`,`feature_id`),
  ADD KEY `fk_84418cfc8fa58be67ffc` (`feature_id`),
  ADD KEY `fk_8d60291d738ff2b3a804` (`feature_price_id`);

--
-- Indexes for table `support_categories`
--
ALTER TABLE `support_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_bac2592f08291d4edb34` (`code`);

--
-- Indexes for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_a187a30e1b46e4a12a59` (`tenant_id`,`id`),
  ADD KEY `fk_70ddc116b027d78c63bc` (`support_category_id`),
  ADD KEY `fk_40d4bdc7285f8770513e` (`tenant_id`,`membership_id`),
  ADD KEY `fk_e053ee21dd0f36822cff` (`assigned_user_id`);

--
-- Indexes for table `tenants`
--
ALTER TABLE `tenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_c30834577265085b66a7` (`slug`);

--
-- Indexes for table `tenant_domains`
--
ALTER TABLE `tenant_domains`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ba111f2f8a5c59f5566d` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_b65d7816bc6841c60e92` (`tenant_id`,`domain`);

--
-- Indexes for table `tenant_features`
--
ALTER TABLE `tenant_features`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_4d67320482cd5c016d20` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_c3450f96c3808c18f687` (`tenant_id`,`feature_id`),
  ADD KEY `fk_d5b0cf2f336ae5ef1025` (`feature_id`),
  ADD KEY `fk_09ceea52a5dabd11cd95` (`tenant_id`,`subscription_item_id`);

--
-- Indexes for table `tenant_memberships`
--
ALTER TABLE `tenant_memberships`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_f3a19fdb6da544089fce` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_90b2f6cf72f4c780f433` (`tenant_id`,`user_id`),
  ADD KEY `fk_2dce724aa98e3fa0a6be` (`user_id`);

--
-- Indexes for table `tenant_notifications`
--
ALTER TABLE `tenant_notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_d5781333dc3284c6cca6` (`tenant_id`,`id`),
  ADD KEY `ix_084b8b135c84e2914ab0` (`tenant_id`,`membership_id`,`read_at`);

--
-- Indexes for table `tenant_settings`
--
ALTER TABLE `tenant_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_2ba510b2487265aaaee1` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_1e7f1aa1d3cd70c2c965` (`tenant_id`,`key`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_dbd9a86da10ebcc8d0df` (`tenant_id`,`id`);

--
-- Indexes for table `themes`
--
ALTER TABLE `themes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_d77e7e027926996e8c28` (`code`);

--
-- Indexes for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_8930948e9c8c2ad379da` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_dc6a8fb79b73895a1f36` (`tenant_id`,`ticket_reply_id`,`media_file_id`),
  ADD KEY `fk_9f1331464c7b92cf1a85` (`tenant_id`,`media_file_id`);

--
-- Indexes for table `ticket_replies`
--
ALTER TABLE `ticket_replies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_36dc3e24404c041b5c81` (`tenant_id`,`id`),
  ADD KEY `fk_41fca7ef1c8bdbb04c03` (`tenant_id`,`support_ticket_id`),
  ADD KEY `fk_ca51ea22bea517f54b62` (`tenant_id`,`membership_id`),
  ADD KEY `fk_84def3fb2128b70f8589` (`platform_user_id`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_9bf7149a1e85b77369a3` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_8eda0dcc6f89903f79e8` (`tenant_id`,`subject_id`,`name`),
  ADD KEY `fk_1f0133b9b669c4800914` (`tenant_id`,`parent_id`);

--
-- Indexes for table `usage_records`
--
ALTER TABLE `usage_records`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_6e986c3f30c79a6790ae` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_7508ecfba5e66e44cdef` (`tenant_id`,`feature_id`,`metric`,`period_start`),
  ADD KEY `fk_f7778cde8196096b54d0` (`feature_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_student_login_id_uq` (`student_login_id`),
  ADD KEY `users_status_index` (`status`);

--
-- Indexes for table `video_assets`
--
ALTER TABLE `video_assets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_176ce25d32fedf33c779` (`tenant_id`,`id`),
  ADD UNIQUE KEY `uq_5b8f8fc1af36647c51a3` (`tenant_id`,`provider`,`external_id`);

--
-- Indexes for table `webhook_events`
--
ALTER TABLE `webhook_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_413b6d94dee1b29853d1` (`provider`,`event_key`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_configurations`
--
ALTER TABLE `academic_configurations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `academic_levels`
--
ALTER TABLE `academic_levels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `academic_periods`
--
ALTER TABLE `academic_periods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `ai_grading_requests`
--
ALTER TABLE `ai_grading_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignment_feedback`
--
ALTER TABLE `assignment_feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `attempt_events`
--
ALTER TABLE `attempt_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `attempt_questions`
--
ALTER TABLE `attempt_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `bundle_items`
--
ALTER TABLE `bundle_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `candidate_academic_enrolments`
--
ALTER TABLE `candidate_academic_enrolments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `candidate_groups`
--
ALTER TABLE `candidate_groups`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `candidate_group_members`
--
ALTER TABLE `candidate_group_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `candidate_profiles`
--
ALTER TABLE `candidate_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `candidate_subject_registrations`
--
ALTER TABLE `candidate_subject_registrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificate_revocations`
--
ALTER TABLE `certificate_revocations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificate_rules`
--
ALTER TABLE `certificate_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificate_templates`
--
ALTER TABLE `certificate_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cohorts`
--
ALTER TABLE `cohorts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cohort_members`
--
ALTER TABLE `cohort_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `commissions`
--
ALTER TABLE `commissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversation_members`
--
ALTER TABLE `conversation_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_announcements`
--
ALTER TABLE `course_announcements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_assessments`
--
ALTER TABLE `course_assessments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_categories`
--
ALTER TABLE `course_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_instructors`
--
ALTER TABLE `course_instructors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_reviews`
--
ALTER TABLE `course_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `discounts`
--
ALTER TABLE `discounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `discussions`
--
ALTER TABLE `discussions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `discussion_replies`
--
ALTER TABLE `discussion_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `examinations`
--
ALTER TABLE `examinations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `exam_access_codes`
--
ALTER TABLE `exam_access_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_assignments`
--
ALTER TABLE `exam_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exam_batches`
--
ALTER TABLE `exam_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_centres`
--
ALTER TABLE `exam_centres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_halls`
--
ALTER TABLE `exam_halls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_incidents`
--
ALTER TABLE `exam_incidents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_pool_versions`
--
ALTER TABLE `exam_pool_versions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `exam_questions`
--
ALTER TABLE `exam_questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `exam_question_pools`
--
ALTER TABLE `exam_question_pools`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam_results`
--
ALTER TABLE `exam_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `exam_result_adjustments`
--
ALTER TABLE `exam_result_adjustments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam_sections`
--
ALTER TABLE `exam_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculties`
--
ALTER TABLE `faculties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `feature_dependencies`
--
ALTER TABLE `feature_dependencies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `feature_prices`
--
ALTER TABLE `feature_prices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `grading_scales`
--
ALTER TABLE `grading_scales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_profiles`
--
ALTER TABLE `instructor_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invigilator_assignments`
--
ALTER TABLE `invigilator_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `learning_paths`
--
ALTER TABLE `learning_paths`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `learning_path_courses`
--
ALTER TABLE `learning_path_courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_bookmarks`
--
ALTER TABLE `lesson_bookmarks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_notes`
--
ALTER TABLE `lesson_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_resources`
--
ALTER TABLE `lesson_resources`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `live_sessions`
--
ALTER TABLE `live_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media_files`
--
ALTER TABLE `media_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `navigation_items`
--
ALTER TABLE `navigation_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_preferences`
--
ALTER TABLE `notification_preferences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_payments`
--
ALTER TABLE `order_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=238;

--
-- AUTO_INCREMENT for table `platform_activity_logs`
--
ALTER TABLE `platform_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `platform_roles`
--
ALTER TABLE `platform_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `platform_role_assignments`
--
ALTER TABLE `platform_role_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `platform_role_permissions`
--
ALTER TABLE `platform_role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `platform_settings`
--
ALTER TABLE `platform_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_bundles`
--
ALTER TABLE `product_bundles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_entitlements`
--
ALTER TABLE `product_entitlements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_files`
--
ALTER TABLE `product_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `programmes`
--
ALTER TABLE `programmes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `programme_subjects`
--
ALTER TABLE `programme_subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `question_attachments`
--
ALTER TABLE `question_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `question_banks`
--
ALTER TABLE `question_banks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `question_import_receipts`
--
ALTER TABLE `question_import_receipts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `question_options`
--
ALTER TABLE `question_options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `question_versions`
--
ALTER TABLE `question_versions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `refunds`
--
ALTER TABLE `refunds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role_assignments`
--
ALTER TABLE `role_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `session_attendance`
--
ALTER TABLE `session_attendance`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `session_recordings`
--
ALTER TABLE `session_recordings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settlements`
--
ALTER TABLE `settlements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `storefront_menus`
--
ALTER TABLE `storefront_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `storefront_pages`
--
ALTER TABLE `storefront_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `storefront_sections`
--
ALTER TABLE `storefront_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `storefront_settings`
--
ALTER TABLE `storefront_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_profiles`
--
ALTER TABLE `student_profiles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subscription_changes`
--
ALTER TABLE `subscription_changes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subscription_items`
--
ALTER TABLE `subscription_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `support_categories`
--
ALTER TABLE `support_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenants`
--
ALTER TABLE `tenants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tenant_domains`
--
ALTER TABLE `tenant_domains`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenant_features`
--
ALTER TABLE `tenant_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `tenant_memberships`
--
ALTER TABLE `tenant_memberships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tenant_notifications`
--
ALTER TABLE `tenant_notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tenant_settings`
--
ALTER TABLE `tenant_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `themes`
--
ALTER TABLE `themes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ticket_replies`
--
ALTER TABLE `ticket_replies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `usage_records`
--
ALTER TABLE `usage_records`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `video_assets`
--
ALTER TABLE `video_assets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `webhook_events`
--
ALTER TABLE `webhook_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `academic_configurations`
--
ALTER TABLE `academic_configurations`
  ADD CONSTRAINT `fk_acad_4e3131d740c47116612d` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `academic_levels`
--
ALTER TABLE `academic_levels`
  ADD CONSTRAINT `fk_acad_ad70be5dcd226b0c728e` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `academic_periods`
--
ALTER TABLE `academic_periods`
  ADD CONSTRAINT `academic_periods_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_8b69b229f90646c542eb` FOREIGN KEY (`tenant_id`,`academic_session_id`) REFERENCES `academic_sessions` (`tenant_id`, `id`);

--
-- Constraints for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  ADD CONSTRAINT `academic_sessions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_e034d0446d4d27a2ae62` FOREIGN KEY (`tenant_id`,`actor_membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `ai_grading_requests`
--
ALTER TABLE `ai_grading_requests`
  ADD CONSTRAINT `ai_grading_requests_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_1cc5305f147b4c0b3d8d` FOREIGN KEY (`tenant_id`,`author_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_8601222eb9d51e5183b1` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_a9904b88c9a5eb5317be` FOREIGN KEY (`tenant_id`,`lesson_id`) REFERENCES `lessons` (`tenant_id`, `id`);

--
-- Constraints for table `assignment_feedback`
--
ALTER TABLE `assignment_feedback`
  ADD CONSTRAINT `assignment_feedback_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_33e78f4a5b9300feec17` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_5116878ea8b49207cf34` FOREIGN KEY (`tenant_id`,`assignment_submission_id`) REFERENCES `assignment_submissions` (`tenant_id`, `id`);

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `assignment_submissions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_021d9105ee5a1337075e` FOREIGN KEY (`tenant_id`,`enrollment_id`) REFERENCES `enrollments` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_b19f2c71f07c989bede0` FOREIGN KEY (`tenant_id`,`media_file_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_d658283ef2072e821f5a` FOREIGN KEY (`tenant_id`,`assignment_id`) REFERENCES `assignments` (`tenant_id`, `id`);

--
-- Constraints for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  ADD CONSTRAINT `attempt_answers_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_0af0d4db4744b3659983` FOREIGN KEY (`tenant_id`,`graded_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_61f22437c6f92b28ccf6` FOREIGN KEY (`tenant_id`,`attempt_question_id`) REFERENCES `attempt_questions` (`tenant_id`, `id`);

--
-- Constraints for table `attempt_events`
--
ALTER TABLE `attempt_events`
  ADD CONSTRAINT `attempt_events_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_c3b234f9a042117ca63b` FOREIGN KEY (`tenant_id`,`exam_attempt_id`) REFERENCES `exam_attempts` (`tenant_id`, `id`);

--
-- Constraints for table `attempt_questions`
--
ALTER TABLE `attempt_questions`
  ADD CONSTRAINT `attempt_questions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_c657862983d8c9769a51` FOREIGN KEY (`tenant_id`,`question_version_id`) REFERENCES `question_versions` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f53ab83753d342dc3118` FOREIGN KEY (`tenant_id`,`exam_attempt_id`) REFERENCES `exam_attempts` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f78085d18039db43319b` FOREIGN KEY (`tenant_id`,`exam_section_id`) REFERENCES `exam_sections` (`tenant_id`, `id`);

--
-- Constraints for table `bundle_items`
--
ALTER TABLE `bundle_items`
  ADD CONSTRAINT `bundle_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_adb286b4501d82b41c1e` FOREIGN KEY (`tenant_id`,`product_bundle_id`) REFERENCES `product_bundles` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f31bb00d132773207687` FOREIGN KEY (`tenant_id`,`product_id`) REFERENCES `products` (`tenant_id`, `id`);

--
-- Constraints for table `candidate_academic_enrolments`
--
ALTER TABLE `candidate_academic_enrolments`
  ADD CONSTRAINT `fk_acad_9f6b10675cf633c3e304` FOREIGN KEY (`tenant_id`,`candidate_profile_id`) REFERENCES `candidate_profiles` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_acad_da03db2a159c8f8fe44e` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_flex_1d4a399768128e3212cc` FOREIGN KEY (`tenant_id`,`level_id`) REFERENCES `academic_levels` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_flex_91b1e97f1c79574a9557` FOREIGN KEY (`tenant_id`,`programme_id`) REFERENCES `programmes` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_flex_d305f77d03cf3cb99ea6` FOREIGN KEY (`tenant_id`,`academic_session_id`) REFERENCES `academic_sessions` (`tenant_id`, `id`);

--
-- Constraints for table `candidate_groups`
--
ALTER TABLE `candidate_groups`
  ADD CONSTRAINT `candidate_groups_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `candidate_group_members`
--
ALTER TABLE `candidate_group_members`
  ADD CONSTRAINT `candidate_group_members_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_298d24b8e3b6736f871d` FOREIGN KEY (`tenant_id`,`candidate_profile_id`) REFERENCES `candidate_profiles` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_832765a60c22ac4f0248` FOREIGN KEY (`tenant_id`,`candidate_group_id`) REFERENCES `candidate_groups` (`tenant_id`, `id`);

--
-- Constraints for table `candidate_profiles`
--
ALTER TABLE `candidate_profiles`
  ADD CONSTRAINT `candidate_profiles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_01f99b8a12f86ef1cbde` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_95f47d37a8a148e4f614` FOREIGN KEY (`tenant_id`,`photo_id`) REFERENCES `media_files` (`tenant_id`, `id`);

--
-- Constraints for table `candidate_subject_registrations`
--
ALTER TABLE `candidate_subject_registrations`
  ADD CONSTRAINT `fk_acad_4ac2178f5565d03f3576` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_acad_5cb683acba022009af3b` FOREIGN KEY (`tenant_id`,`enrolment_id`) REFERENCES `candidate_academic_enrolments` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_acad_762daea7a8905e46ae34` FOREIGN KEY (`tenant_id`,`programme_subject_id`) REFERENCES `programme_subjects` (`tenant_id`, `id`);

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_b9a150d58720de9f3274` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_19512970470ae3907fef` FOREIGN KEY (`tenant_id`,`product_id`) REFERENCES `products` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_33476c151de987032d79` FOREIGN KEY (`tenant_id`,`cart_id`) REFERENCES `carts` (`tenant_id`, `id`);

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `certificates_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_332bded251302fa23929` FOREIGN KEY (`tenant_id`,`certificate_template_id`) REFERENCES `certificate_templates` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_5c9855f0175729a4a6f2` FOREIGN KEY (`tenant_id`,`exam_result_id`) REFERENCES `exam_results` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_aa45e500f0658b143e89` FOREIGN KEY (`tenant_id`,`enrollment_id`) REFERENCES `enrollments` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_ff2cee0ed499ac191ac2` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `certificate_revocations`
--
ALTER TABLE `certificate_revocations`
  ADD CONSTRAINT `certificate_revocations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_52bb92a226a63b5eb1dd` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e24f04d6b14da182fa0f` FOREIGN KEY (`tenant_id`,`certificate_id`) REFERENCES `certificates` (`tenant_id`, `id`);

--
-- Constraints for table `certificate_rules`
--
ALTER TABLE `certificate_rules`
  ADD CONSTRAINT `certificate_rules_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_6a37ac0eaae1ac3db9e4` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_891ba609936d4198f71d` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_df674a5a811515565946` FOREIGN KEY (`tenant_id`,`certificate_template_id`) REFERENCES `certificate_templates` (`tenant_id`, `id`);

--
-- Constraints for table `certificate_templates`
--
ALTER TABLE `certificate_templates`
  ADD CONSTRAINT `certificate_templates_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_5b8d624cae7483b64c28` FOREIGN KEY (`tenant_id`,`background_id`) REFERENCES `media_files` (`tenant_id`, `id`);

--
-- Constraints for table `cohorts`
--
ALTER TABLE `cohorts`
  ADD CONSTRAINT `cohorts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_f8df03533a704b91f6f4` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`);

--
-- Constraints for table `cohort_members`
--
ALTER TABLE `cohort_members`
  ADD CONSTRAINT `cohort_members_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_1be44ee62ccacb6b8b3d` FOREIGN KEY (`tenant_id`,`cohort_id`) REFERENCES `cohorts` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9506d1589a5f17f24e3e` FOREIGN KEY (`tenant_id`,`enrollment_id`) REFERENCES `enrollments` (`tenant_id`, `id`);

--
-- Constraints for table `commissions`
--
ALTER TABLE `commissions`
  ADD CONSTRAINT `commissions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_32abe538d733f255362a` FOREIGN KEY (`tenant_id`,`order_id`) REFERENCES `orders` (`tenant_id`, `id`);

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `conversation_members`
--
ALTER TABLE `conversation_members`
  ADD CONSTRAINT `conversation_members_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_c263954f4cc5f3e1ded6` FOREIGN KEY (`tenant_id`,`conversation_id`) REFERENCES `conversations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f9a6e82581ca0c9a3c40` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `coupons`
--
ALTER TABLE `coupons`
  ADD CONSTRAINT `coupons_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `coupon_usages`
--
ALTER TABLE `coupon_usages`
  ADD CONSTRAINT `coupon_usages_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_0a717f3d44d2cd70dd07` FOREIGN KEY (`tenant_id`,`coupon_id`) REFERENCES `coupons` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_714531fc861d51be6d7d` FOREIGN KEY (`tenant_id`,`order_id`) REFERENCES `orders` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_dd64286c80df1cced764` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_7c5e4a4d3fded28b0d8a` FOREIGN KEY (`tenant_id`,`course_category_id`) REFERENCES `course_categories` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_a7485f0ada3dc795d208` FOREIGN KEY (`tenant_id`,`thumbnail_id`) REFERENCES `media_files` (`tenant_id`, `id`);

--
-- Constraints for table `course_announcements`
--
ALTER TABLE `course_announcements`
  ADD CONSTRAINT `course_announcements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_b00b1dd9b23aef3ce1cf` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f760e1370cd2b9077a1a` FOREIGN KEY (`tenant_id`,`author_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `course_assessments`
--
ALTER TABLE `course_assessments`
  ADD CONSTRAINT `course_assessments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_1ee6bbab403b65390498` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_6c96cbe6aec5360151df` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_fb46b684670358570ef3` FOREIGN KEY (`tenant_id`,`lesson_id`) REFERENCES `lessons` (`tenant_id`, `id`);

--
-- Constraints for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD CONSTRAINT `course_categories_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_d33f6022c314c00b2f3f` FOREIGN KEY (`tenant_id`,`parent_id`) REFERENCES `course_categories` (`tenant_id`, `id`);

--
-- Constraints for table `course_instructors`
--
ALTER TABLE `course_instructors`
  ADD CONSTRAINT `course_instructors_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_6ed54309fecb186816e5` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_8c16260ab122ae685f35` FOREIGN KEY (`tenant_id`,`instructor_profile_id`) REFERENCES `instructor_profiles` (`tenant_id`, `id`);

--
-- Constraints for table `course_prerequisites`
--
ALTER TABLE `course_prerequisites`
  ADD CONSTRAINT `course_prerequisites_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_15306b6ceea0c231bc3a` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_22213137b6127c97414d` FOREIGN KEY (`tenant_id`,`required_course_id`) REFERENCES `courses` (`tenant_id`, `id`);

--
-- Constraints for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD CONSTRAINT `course_reviews_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_66ae01ed4ac1e35dd82d` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e3f32a46410786c8e817` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `course_sections_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_22ec0a0a1bc5ba63f8b5` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`);

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `fk_acad_4929f3c00b3494dfc284` FOREIGN KEY (`tenant_id`,`faculty_id`) REFERENCES `faculties` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_acad_5f85d9dd363052e445dc` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `discussions`
--
ALTER TABLE `discussions`
  ADD CONSTRAINT `discussions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_08a8a372b8b490de3eea` FOREIGN KEY (`tenant_id`,`author_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e3dcc59268f0f8792147` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`);

--
-- Constraints for table `discussion_replies`
--
ALTER TABLE `discussion_replies`
  ADD CONSTRAINT `discussion_replies_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_79f44fc39aa845f7ae05` FOREIGN KEY (`tenant_id`,`author_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_acadf073c87a3139a022` FOREIGN KEY (`tenant_id`,`parent_id`) REFERENCES `discussion_replies` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_dc72c38b3a61a00468d7` FOREIGN KEY (`tenant_id`,`discussion_id`) REFERENCES `discussions` (`tenant_id`, `id`);

--
-- Constraints for table `email_templates`
--
ALTER TABLE `email_templates`
  ADD CONSTRAINT `email_templates_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_1466164336ddf25420a3` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_af1bf775d807a08a7666` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`);

--
-- Constraints for table `examinations`
--
ALTER TABLE `examinations`
  ADD CONSTRAINT `examinations_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_08280fae34bd23df6b9f` FOREIGN KEY (`tenant_id`,`grading_scale_id`) REFERENCES `grading_scales` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_58150cbed7b6e9984647` FOREIGN KEY (`tenant_id`,`created_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_7e03935a986572d53d18` FOREIGN KEY (`tenant_id`,`academic_period_id`) REFERENCES `academic_periods` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_exam_curriculum` FOREIGN KEY (`tenant_id`,`programme_subject_id`) REFERENCES `programme_subjects` (`tenant_id`, `id`);

--
-- Constraints for table `exam_access_codes`
--
ALTER TABLE `exam_access_codes`
  ADD CONSTRAINT `exam_access_codes_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_687677e8f25682c8e075` FOREIGN KEY (`tenant_id`,`exam_assignment_id`) REFERENCES `exam_assignments` (`tenant_id`, `id`);

--
-- Constraints for table `exam_assignments`
--
ALTER TABLE `exam_assignments`
  ADD CONSTRAINT `exam_assignments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_07e5e9026f61e3241238` FOREIGN KEY (`tenant_id`,`candidate_group_id`) REFERENCES `candidate_groups` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_8fc3e9d5ff29f73e69a1` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_cba65573d48f05a9adbf` FOREIGN KEY (`tenant_id`,`exam_batch_id`) REFERENCES `exam_batches` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_ed36a19ec66906f61547` FOREIGN KEY (`tenant_id`,`exam_schedule_id`) REFERENCES `exam_schedules` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_fdd77efafb54ffd8b736` FOREIGN KEY (`tenant_id`,`candidate_profile_id`) REFERENCES `candidate_profiles` (`tenant_id`, `id`);

--
-- Constraints for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD CONSTRAINT `exam_attempts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_4bd5ab47ccb6507d50e2` FOREIGN KEY (`tenant_id`,`exam_schedule_id`) REFERENCES `exam_schedules` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9eb4eb112c8a4066c7e9` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_c133d61b6596469e57c3` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_d1c6973caabd09a71c20` FOREIGN KEY (`tenant_id`,`exam_assignment_id`) REFERENCES `exam_assignments` (`tenant_id`, `id`);

--
-- Constraints for table `exam_batches`
--
ALTER TABLE `exam_batches`
  ADD CONSTRAINT `exam_batches_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_7598d97e515d2c03b7d9` FOREIGN KEY (`tenant_id`,`exam_schedule_id`) REFERENCES `exam_schedules` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_78cf6e228786925b9380` FOREIGN KEY (`tenant_id`,`exam_hall_id`) REFERENCES `exam_halls` (`tenant_id`, `id`);

--
-- Constraints for table `exam_centres`
--
ALTER TABLE `exam_centres`
  ADD CONSTRAINT `exam_centres_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `exam_halls`
--
ALTER TABLE `exam_halls`
  ADD CONSTRAINT `exam_halls_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_93a0e128510e92a50612` FOREIGN KEY (`tenant_id`,`exam_centre_id`) REFERENCES `exam_centres` (`tenant_id`, `id`);

--
-- Constraints for table `exam_incidents`
--
ALTER TABLE `exam_incidents`
  ADD CONSTRAINT `exam_incidents_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_21d4c4e805cae119ae6d` FOREIGN KEY (`tenant_id`,`reported_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_61fe2f3ce309e1596541` FOREIGN KEY (`tenant_id`,`exam_attempt_id`) REFERENCES `exam_attempts` (`tenant_id`, `id`);

--
-- Constraints for table `exam_pool_versions`
--
ALTER TABLE `exam_pool_versions`
  ADD CONSTRAINT `exam_pool_versions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_epv_pool` FOREIGN KEY (`tenant_id`,`pool_id`) REFERENCES `exam_question_pools` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_epv_version` FOREIGN KEY (`tenant_id`,`question_version_id`) REFERENCES `question_versions` (`tenant_id`, `id`);

--
-- Constraints for table `exam_questions`
--
ALTER TABLE `exam_questions`
  ADD CONSTRAINT `exam_questions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_0d7d729d1e28982de5dc` FOREIGN KEY (`tenant_id`,`question_version_id`) REFERENCES `question_versions` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_8b4f865398a8f6628185` FOREIGN KEY (`tenant_id`,`exam_section_id`) REFERENCES `exam_sections` (`tenant_id`, `id`);

--
-- Constraints for table `exam_question_pools`
--
ALTER TABLE `exam_question_pools`
  ADD CONSTRAINT `exam_question_pools_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_3b76f968fa67ee169456` FOREIGN KEY (`tenant_id`,`question_bank_id`) REFERENCES `question_banks` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_4b2649fe605491438a82` FOREIGN KEY (`tenant_id`,`topic_id`) REFERENCES `topics` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e1bfa3a8608cccad3249` FOREIGN KEY (`tenant_id`,`exam_section_id`) REFERENCES `exam_sections` (`tenant_id`, `id`);

--
-- Constraints for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD CONSTRAINT `exam_results_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_7ca7afe5752e4fb2362b` FOREIGN KEY (`tenant_id`,`exam_attempt_id`) REFERENCES `exam_attempts` (`tenant_id`, `id`);

--
-- Constraints for table `exam_result_adjustments`
--
ALTER TABLE `exam_result_adjustments`
  ADD CONSTRAINT `exam_result_adjustments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_b5ba4c7caeb4d0496981` FOREIGN KEY (`tenant_id`,`adjusted_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_d2024808a097b9681267` FOREIGN KEY (`tenant_id`,`exam_result_id`) REFERENCES `exam_results` (`tenant_id`, `id`);

--
-- Constraints for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD CONSTRAINT `exam_schedules_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_6598455d43702b939aad` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`);

--
-- Constraints for table `exam_sections`
--
ALTER TABLE `exam_sections`
  ADD CONSTRAINT `exam_sections_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_714ebe57b86b6d584adf` FOREIGN KEY (`tenant_id`,`subject_id`) REFERENCES `subjects` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_c84be119949895efc074` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`);

--
-- Constraints for table `faculties`
--
ALTER TABLE `faculties`
  ADD CONSTRAINT `fk_acad_0b5416e15e9365997355` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `faqs`
--
ALTER TABLE `faqs`
  ADD CONSTRAINT `faqs_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `features`
--
ALTER TABLE `features`
  ADD CONSTRAINT `fk_4b20931dfb7b9e901e6f` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`);

--
-- Constraints for table `feature_dependencies`
--
ALTER TABLE `feature_dependencies`
  ADD CONSTRAINT `fk_189e138743f31010bc36` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`),
  ADD CONSTRAINT `fk_1a3155ab4b0ec2951d35` FOREIGN KEY (`required_feature_id`) REFERENCES `features` (`id`);

--
-- Constraints for table `feature_prices`
--
ALTER TABLE `feature_prices`
  ADD CONSTRAINT `fk_67fd0672ee22067a4e57` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`);

--
-- Constraints for table `grading_scales`
--
ALTER TABLE `grading_scales`
  ADD CONSTRAINT `grading_scales_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `instructor_profiles`
--
ALTER TABLE `instructor_profiles`
  ADD CONSTRAINT `fk_1f5d60e7d0eeb56d988f` FOREIGN KEY (`tenant_id`,`photo_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_69b55dff1cef26772f19` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `instructor_profiles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `invigilator_assignments`
--
ALTER TABLE `invigilator_assignments`
  ADD CONSTRAINT `fk_2c7216c2addef4c2d0a5` FOREIGN KEY (`tenant_id`,`exam_hall_id`) REFERENCES `exam_halls` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_470534e0b0fcbdefaac6` FOREIGN KEY (`tenant_id`,`exam_schedule_id`) REFERENCES `exam_schedules` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e0eda58296003d19c224` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `invigilator_assignments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `fk_478ca4163346871cbabb` FOREIGN KEY (`tenant_id`,`subscription_id`) REFERENCES `subscriptions` (`tenant_id`, `id`),
  ADD CONSTRAINT `invoices_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `fk_4167cdcb164c9c92cab2` FOREIGN KEY (`tenant_id`,`subscription_item_id`) REFERENCES `subscription_items` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_b2c24880d15f14bb8042` FOREIGN KEY (`tenant_id`,`invoice_id`) REFERENCES `invoices` (`tenant_id`, `id`),
  ADD CONSTRAINT `invoice_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `learning_paths`
--
ALTER TABLE `learning_paths`
  ADD CONSTRAINT `learning_paths_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `learning_path_courses`
--
ALTER TABLE `learning_path_courses`
  ADD CONSTRAINT `fk_633291f58148e4ae252d` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_eb8b3b4843e68c7fe863` FOREIGN KEY (`tenant_id`,`learning_path_id`) REFERENCES `learning_paths` (`tenant_id`, `id`),
  ADD CONSTRAINT `learning_path_courses_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  ADD CONSTRAINT `fk_0d4f9a80952f22025ec9` FOREIGN KEY (`tenant_id`,`settlement_id`) REFERENCES `settlements` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_54adaec87715f9f5fce1` FOREIGN KEY (`tenant_id`,`order_id`) REFERENCES `orders` (`tenant_id`, `id`),
  ADD CONSTRAINT `ledger_entries_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_4b1c463606c84810ed59` FOREIGN KEY (`tenant_id`,`course_section_id`) REFERENCES `course_sections` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f8467fd574b7830f2397` FOREIGN KEY (`tenant_id`,`video_asset_id`) REFERENCES `video_assets` (`tenant_id`, `id`),
  ADD CONSTRAINT `lessons_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `lesson_bookmarks`
--
ALTER TABLE `lesson_bookmarks`
  ADD CONSTRAINT `fk_0d5448a0b45246f18f43` FOREIGN KEY (`tenant_id`,`enrollment_id`) REFERENCES `enrollments` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_1b761e790f706d82143b` FOREIGN KEY (`tenant_id`,`lesson_id`) REFERENCES `lessons` (`tenant_id`, `id`),
  ADD CONSTRAINT `lesson_bookmarks_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `lesson_notes`
--
ALTER TABLE `lesson_notes`
  ADD CONSTRAINT `fk_4ccf23f833ff663ad010` FOREIGN KEY (`tenant_id`,`lesson_id`) REFERENCES `lessons` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_c57c02daf0e0a9edcac0` FOREIGN KEY (`tenant_id`,`enrollment_id`) REFERENCES `enrollments` (`tenant_id`, `id`),
  ADD CONSTRAINT `lesson_notes_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD CONSTRAINT `fk_4048dc85a8065766a3dd` FOREIGN KEY (`tenant_id`,`lesson_id`) REFERENCES `lessons` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_985bba4e82453067a362` FOREIGN KEY (`tenant_id`,`enrollment_id`) REFERENCES `enrollments` (`tenant_id`, `id`),
  ADD CONSTRAINT `lesson_progress_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `lesson_resources`
--
ALTER TABLE `lesson_resources`
  ADD CONSTRAINT `fk_8f9dd5dd7999c81f2bfc` FOREIGN KEY (`tenant_id`,`media_file_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_92e40e141fde2c52644e` FOREIGN KEY (`tenant_id`,`lesson_id`) REFERENCES `lessons` (`tenant_id`, `id`),
  ADD CONSTRAINT `lesson_resources_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `live_sessions`
--
ALTER TABLE `live_sessions`
  ADD CONSTRAINT `fk_ffa3cb753dac01779693` FOREIGN KEY (`tenant_id`,`cohort_id`) REFERENCES `cohorts` (`tenant_id`, `id`),
  ADD CONSTRAINT `live_sessions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `media_files`
--
ALTER TABLE `media_files`
  ADD CONSTRAINT `fk_bd7f61aff42edd2140f9` FOREIGN KEY (`tenant_id`,`uploaded_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `media_files_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_0d60a60fb44925eb6b1f` FOREIGN KEY (`tenant_id`,`media_file_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_53064aeab5d014c62edc` FOREIGN KEY (`tenant_id`,`conversation_id`) REFERENCES `conversations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_5de15a0b65282ef5b0a5` FOREIGN KEY (`tenant_id`,`sender_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `messages_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `navigation_items`
--
ALTER TABLE `navigation_items`
  ADD CONSTRAINT `fk_626351f6964a72742b15` FOREIGN KEY (`parent_id`) REFERENCES `navigation_items` (`id`),
  ADD CONSTRAINT `fk_65fe6f550216f74c0e01` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `fk_b94439963b27ff832b37` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`);

--
-- Constraints for table `notification_preferences`
--
ALTER TABLE `notification_preferences`
  ADD CONSTRAINT `fk_4a913778dd772888c319` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `notification_preferences_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_d2a5c88615c54fa18874` FOREIGN KEY (`tenant_id`,`coupon_id`) REFERENCES `coupons` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e11f7857f4b7c7265ad6` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `orders_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_41fcf6da6de5c2bad79a` FOREIGN KEY (`tenant_id`,`order_id`) REFERENCES `orders` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_d47d5edc2c1bc8f87505` FOREIGN KEY (`tenant_id`,`product_id`) REFERENCES `products` (`tenant_id`, `id`),
  ADD CONSTRAINT `order_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD CONSTRAINT `fk_1cdf022ef8f8bf8d42b9` FOREIGN KEY (`tenant_id`,`order_id`) REFERENCES `orders` (`tenant_id`, `id`),
  ADD CONSTRAINT `order_payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_e7305f93cf66a39fcd2d` FOREIGN KEY (`tenant_id`,`invoice_id`) REFERENCES `invoices` (`tenant_id`, `id`),
  ADD CONSTRAINT `payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `payment_methods`
--
ALTER TABLE `payment_methods`
  ADD CONSTRAINT `payment_methods_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `platform_activity_logs`
--
ALTER TABLE `platform_activity_logs`
  ADD CONSTRAINT `fk_c5d0036994153b2716a7` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `platform_role_assignments`
--
ALTER TABLE `platform_role_assignments`
  ADD CONSTRAINT `fk_4c0c43ef54bd5f811ea2` FOREIGN KEY (`platform_role_id`) REFERENCES `platform_roles` (`id`),
  ADD CONSTRAINT `fk_c74010eab02cfbf602af` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `platform_role_permissions`
--
ALTER TABLE `platform_role_permissions`
  ADD CONSTRAINT `fk_8d22fce04db1ad16f088` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `fk_9847101c090c8807cf8e` FOREIGN KEY (`platform_role_id`) REFERENCES `platform_roles` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_754ee2dd212846c82aed` FOREIGN KEY (`tenant_id`,`course_id`) REFERENCES `courses` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9f76db1ba7ccc25ed5e9` FOREIGN KEY (`tenant_id`,`examination_id`) REFERENCES `examinations` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_fff0f6e765a89c66eca5` FOREIGN KEY (`tenant_id`,`product_category_id`) REFERENCES `product_categories` (`tenant_id`, `id`),
  ADD CONSTRAINT `products_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `product_bundles`
--
ALTER TABLE `product_bundles`
  ADD CONSTRAINT `fk_33465d20a9b0ff2ce1e3` FOREIGN KEY (`tenant_id`,`product_id`) REFERENCES `products` (`tenant_id`, `id`),
  ADD CONSTRAINT `product_bundles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `product_entitlements`
--
ALTER TABLE `product_entitlements`
  ADD CONSTRAINT `fk_2e1a6540142aea4aa9ae` FOREIGN KEY (`tenant_id`,`order_item_id`) REFERENCES `order_items` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_a11e67862763ef9791bf` FOREIGN KEY (`tenant_id`,`product_id`) REFERENCES `products` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_f550c5210fc3c07d8fb4` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `product_entitlements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `product_files`
--
ALTER TABLE `product_files`
  ADD CONSTRAINT `fk_06334e2ef8ff2991daaf` FOREIGN KEY (`tenant_id`,`product_id`) REFERENCES `products` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_5ad9e72f562a17d89cd9` FOREIGN KEY (`tenant_id`,`media_file_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `product_files_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `programmes`
--
ALTER TABLE `programmes`
  ADD CONSTRAINT `fk_acad_b329da83b996496fc041` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_acad_dc78f9ea3896661dc3a5` FOREIGN KEY (`tenant_id`,`department_id`) REFERENCES `departments` (`tenant_id`, `id`);

--
-- Constraints for table `programme_subjects`
--
ALTER TABLE `programme_subjects`
  ADD CONSTRAINT `fk_acad_25caf567052450ad99a8` FOREIGN KEY (`tenant_id`,`subject_id`) REFERENCES `subjects` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_acad_84858df964a57aa3e565` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`),
  ADD CONSTRAINT `fk_acad_map_session` FOREIGN KEY (`tenant_id`,`academic_session_id`) REFERENCES `academic_sessions` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_flex_1f25765b9d8c3bbf95e7` FOREIGN KEY (`tenant_id`,`academic_period_id`) REFERENCES `academic_periods` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_flex_4e1ebceb068d2a3d66c3` FOREIGN KEY (`tenant_id`,`programme_id`) REFERENCES `programmes` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_flex_7da5cd1735fe1077c7f4` FOREIGN KEY (`tenant_id`,`level_id`) REFERENCES `academic_levels` (`tenant_id`, `id`);

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_76a4947eab075341e253` FOREIGN KEY (`tenant_id`,`created_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_83f9a8536649bb4dcd08` FOREIGN KEY (`tenant_id`,`question_bank_id`) REFERENCES `question_banks` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9a2775fa0612f94c98ae` FOREIGN KEY (`tenant_id`,`topic_id`) REFERENCES `topics` (`tenant_id`, `id`),
  ADD CONSTRAINT `questions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `question_attachments`
--
ALTER TABLE `question_attachments`
  ADD CONSTRAINT `fk_09f86f5b80b2f21cdba6` FOREIGN KEY (`tenant_id`,`media_file_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_c18eb350e51785ef2476` FOREIGN KEY (`tenant_id`,`question_version_id`) REFERENCES `question_versions` (`tenant_id`, `id`),
  ADD CONSTRAINT `question_attachments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `question_banks`
--
ALTER TABLE `question_banks`
  ADD CONSTRAINT `fk_0cc861a55b3096eff9ed` FOREIGN KEY (`tenant_id`,`created_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9f2caf7c64127362cbec` FOREIGN KEY (`tenant_id`,`subject_id`) REFERENCES `subjects` (`tenant_id`, `id`),
  ADD CONSTRAINT `question_banks_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `question_import_receipts`
--
ALTER TABLE `question_import_receipts`
  ADD CONSTRAINT `question_import_receipts_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `question_import_receipts_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `question_options`
--
ALTER TABLE `question_options`
  ADD CONSTRAINT `fk_fb65d617294273236596` FOREIGN KEY (`tenant_id`,`question_version_id`) REFERENCES `question_versions` (`tenant_id`, `id`),
  ADD CONSTRAINT `question_options_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `question_versions`
--
ALTER TABLE `question_versions`
  ADD CONSTRAINT `fk_e50c46ec6937d7e77cee` FOREIGN KEY (`tenant_id`,`question_id`) REFERENCES `questions` (`tenant_id`, `id`),
  ADD CONSTRAINT `question_versions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `refunds`
--
ALTER TABLE `refunds`
  ADD CONSTRAINT `fk_59f8cd072c96c8df4855` FOREIGN KEY (`tenant_id`,`order_payment_id`) REFERENCES `order_payments` (`tenant_id`, `id`),
  ADD CONSTRAINT `refunds_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `roles`
--
ALTER TABLE `roles`
  ADD CONSTRAINT `roles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `role_assignments`
--
ALTER TABLE `role_assignments`
  ADD CONSTRAINT `fk_b6530032a7a2e4cfa02f` FOREIGN KEY (`tenant_id`,`role_id`) REFERENCES `roles` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_bd12fa4b2800374933f0` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `role_assignments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_b46630dde3ab58cb8ed2` FOREIGN KEY (`tenant_id`,`role_id`) REFERENCES `roles` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_d1dbde1f9f8fb397021a` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `role_permissions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `session_attendance`
--
ALTER TABLE `session_attendance`
  ADD CONSTRAINT `fk_97fc18d958019a5fded3` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_989181e349e323d16eed` FOREIGN KEY (`tenant_id`,`live_session_id`) REFERENCES `live_sessions` (`tenant_id`, `id`),
  ADD CONSTRAINT `session_attendance_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `session_recordings`
--
ALTER TABLE `session_recordings`
  ADD CONSTRAINT `fk_5a44f2f97fe05e275aaa` FOREIGN KEY (`tenant_id`,`live_session_id`) REFERENCES `live_sessions` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_e6d13ec2652154b95d83` FOREIGN KEY (`tenant_id`,`video_asset_id`) REFERENCES `video_assets` (`tenant_id`, `id`),
  ADD CONSTRAINT `session_recordings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `settlements`
--
ALTER TABLE `settlements`
  ADD CONSTRAINT `settlements_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `storefront_menus`
--
ALTER TABLE `storefront_menus`
  ADD CONSTRAINT `fk_994d3e7f0f3738a301ae` FOREIGN KEY (`tenant_id`,`parent_id`) REFERENCES `storefront_menus` (`tenant_id`, `id`),
  ADD CONSTRAINT `storefront_menus_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `storefront_pages`
--
ALTER TABLE `storefront_pages`
  ADD CONSTRAINT `storefront_pages_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `storefront_sections`
--
ALTER TABLE `storefront_sections`
  ADD CONSTRAINT `fk_7d13fadefac291504023` FOREIGN KEY (`tenant_id`,`storefront_page_id`) REFERENCES `storefront_pages` (`tenant_id`, `id`),
  ADD CONSTRAINT `storefront_sections_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `storefront_settings`
--
ALTER TABLE `storefront_settings`
  ADD CONSTRAINT `fk_828bf81d35176ce87c2d` FOREIGN KEY (`theme_id`) REFERENCES `themes` (`id`),
  ADD CONSTRAINT `fk_864ed6e2384e1621a2d0` FOREIGN KEY (`tenant_id`,`favicon_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_c1b589dbf1fe7db5756e` FOREIGN KEY (`tenant_id`,`logo_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `storefront_settings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD CONSTRAINT `fk_9543eb2b2da7c65618eb` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `student_profiles_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `subscription_changes`
--
ALTER TABLE `subscription_changes`
  ADD CONSTRAINT `fk_4c80124f3f84433acb4d` FOREIGN KEY (`tenant_id`,`subscription_id`) REFERENCES `subscriptions` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_803bf727030960dd9c92` FOREIGN KEY (`tenant_id`,`requested_by_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `subscription_changes_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `subscription_items`
--
ALTER TABLE `subscription_items`
  ADD CONSTRAINT `fk_84418cfc8fa58be67ffc` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`),
  ADD CONSTRAINT `fk_8d60291d738ff2b3a804` FOREIGN KEY (`feature_price_id`) REFERENCES `feature_prices` (`id`),
  ADD CONSTRAINT `fk_a76a1dd0a95129e52cce` FOREIGN KEY (`tenant_id`,`subscription_id`) REFERENCES `subscriptions` (`tenant_id`, `id`),
  ADD CONSTRAINT `subscription_items_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD CONSTRAINT `fk_40d4bdc7285f8770513e` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_70ddc116b027d78c63bc` FOREIGN KEY (`support_category_id`) REFERENCES `support_categories` (`id`),
  ADD CONSTRAINT `fk_e053ee21dd0f36822cff` FOREIGN KEY (`assigned_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `support_tickets_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `tenant_domains`
--
ALTER TABLE `tenant_domains`
  ADD CONSTRAINT `tenant_domains_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `tenant_features`
--
ALTER TABLE `tenant_features`
  ADD CONSTRAINT `fk_09ceea52a5dabd11cd95` FOREIGN KEY (`tenant_id`,`subscription_item_id`) REFERENCES `subscription_items` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_d5b0cf2f336ae5ef1025` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`),
  ADD CONSTRAINT `tenant_features_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `tenant_memberships`
--
ALTER TABLE `tenant_memberships`
  ADD CONSTRAINT `fk_2dce724aa98e3fa0a6be` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `tenant_memberships_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `tenant_notifications`
--
ALTER TABLE `tenant_notifications`
  ADD CONSTRAINT `fk_2af6d6df046a685e2602` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `tenant_notifications_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `tenant_settings`
--
ALTER TABLE `tenant_settings`
  ADD CONSTRAINT `tenant_settings_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `ticket_attachments`
--
ALTER TABLE `ticket_attachments`
  ADD CONSTRAINT `fk_7da188842f4075063a13` FOREIGN KEY (`tenant_id`,`ticket_reply_id`) REFERENCES `ticket_replies` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9f1331464c7b92cf1a85` FOREIGN KEY (`tenant_id`,`media_file_id`) REFERENCES `media_files` (`tenant_id`, `id`),
  ADD CONSTRAINT `ticket_attachments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `ticket_replies`
--
ALTER TABLE `ticket_replies`
  ADD CONSTRAINT `fk_41fca7ef1c8bdbb04c03` FOREIGN KEY (`tenant_id`,`support_ticket_id`) REFERENCES `support_tickets` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_84def3fb2128b70f8589` FOREIGN KEY (`platform_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_ca51ea22bea517f54b62` FOREIGN KEY (`tenant_id`,`membership_id`) REFERENCES `tenant_memberships` (`tenant_id`, `id`),
  ADD CONSTRAINT `ticket_replies_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `topics`
--
ALTER TABLE `topics`
  ADD CONSTRAINT `fk_1f0133b9b669c4800914` FOREIGN KEY (`tenant_id`,`parent_id`) REFERENCES `topics` (`tenant_id`, `id`),
  ADD CONSTRAINT `fk_9c29ed5789fc612ed511` FOREIGN KEY (`tenant_id`,`subject_id`) REFERENCES `subjects` (`tenant_id`, `id`),
  ADD CONSTRAINT `topics_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `usage_records`
--
ALTER TABLE `usage_records`
  ADD CONSTRAINT `fk_f7778cde8196096b54d0` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`),
  ADD CONSTRAINT `usage_records_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

--
-- Constraints for table `video_assets`
--
ALTER TABLE `video_assets`
  ADD CONSTRAINT `video_assets_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
