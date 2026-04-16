-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 16, 2026 at 04:35 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `management-dev`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `nama_akun` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `saldo` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('cash_in','cash_out') COLLATE utf8mb4_unicode_ci NOT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `tipe`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 'Pendapatan', 'cash_in', NULL, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(2, 'Unit Rumah', 'cash_in', 1, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(3, 'Modal', 'cash_in', 1, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(4, 'Pengeluaran', 'cash_out', NULL, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(5, 'HPP', 'cash_out', 4, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(6, 'Lahan', 'cash_out', 5, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(7, 'Legalitas', 'cash_out', 5, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(8, 'Konstruksi', 'cash_out', 5, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(9, 'Overhead', 'cash_out', 4, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(10, 'Inventaris', 'cash_out', 9, '2026-04-13 20:59:43', '2026-04-13 20:59:43'),
(11, 'Operasional', 'cash_out', 9, '2026-04-13 20:59:43', '2026-04-13 20:59:43');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `header_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `header_subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pic_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `logo`, `header_title`, `header_subtitle`, `company_code`, `description`, `address`, `city`, `province`, `phone`, `email`, `website`, `pic_name`, `pic_phone`, `pic_email`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'PT. Dian Bangun Negeri', 'company_logos/hJ2GyQACmBfXpRl8SZ9qG2kuZgWgxqDQWoZ2qtgc.png', 'PT. Dian Bangun Negeri', 'Pengembang Perumahan Terpercaya', 'DBN001', 'Laporan ringkas ini disusun untuk memberikan gambaran komprehensif mengenai Proses Pembangunan Perumahan Bumi Mutiara Wangunan, sebuah proyek hunian baru yang dirancang dengan nilai prospektif tinggi di masa depan.\r\n\r\nTerdiri dari 44 unit hunian, proyek ini bukan sekadar pembangunan fisik, melainkan wujud nyata dukungan kami terhadap program pemerintah dalam penyediaan rumah subsidi yang layak dan terjangkau bagi masyarakat. Dengan lokasi yang strategis dan perencanaan yang matang, kami optimis Bumi Mutiara Wangunan akan menjadi solusi hunian sekaligus aset investasi yang menjanjikan.\r\n\r\nKami berharap laporan ini dapat memberikan informasi yang jelas bagi seluruh pemangku kepentingan mengenai potensi dan visi besar yang kami usung.\r\n\r\nCirebon 2026\r\nTEAM  DBN', 'Jl. Kemang Raya No. 88, Jakarta Selatan', 'Jakarta Selatan', 'DKI Jakarta', '021-1234567', 'info@diabangun.co.id', 'https://www.diabangun.co.id', 'Budi Santoso', '081234567890', 'budi@diabangun.co.id', NULL, '2026-03-25 05:22:36', '2026-04-14 22:13:09'),
(2, 'PT. SINARASA MULIATAMA INDONESIA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-14 22:28:15', '2026-04-14 22:28:15'),
(3, 'PT. SMI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-14 22:42:13', '2026-04-14 22:42:13'),
(4, 'SMI', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-14 23:07:10', '2026-04-14 23:07:10'),
(5, 'SINARASA MULYATAMA INDONESIA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-15 00:02:01', '2026-04-15 00:02:01'),
(6, 'SINARASA MULIATAMA INDONESIA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-04-15 00:05:47', '2026-04-15 00:05:47');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `identification_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `status` enum('active','inactive','on_leave') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `company_id`, `user_id`, `name`, `email`, `phone`, `position`, `department`, `start_date`, `identification_number`, `address`, `status`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Dulmaji', 'dulmaji@gmail.com', '089767890', 'pegawai', '-', '2026-04-13', '1234355678765645342', 'contoh', 'active', 2, '2026-04-13 06:13:11', '2026-04-13 06:13:11'),
(2, 2, NULL, 'NINGNING', 'muhammadnurrizki61@gmail.com', '08123456789', 'Admin Operator', 'operator', '2026-04-15', '1234567891234567', 'Harbin, china', 'active', NULL, '2026-04-15 00:26:13', '2026-04-15 00:26:13');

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
-- Table structure for table `finances`
--

CREATE TABLE `finances` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `type` enum('cash_in','cash_out') COLLATE utf8mb4_unicode_ci NOT NULL,
  `invoice_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `transaction_date` date NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `receipt_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `finances`
--

INSERT INTO `finances` (`id`, `project_id`, `type`, `invoice_code`, `category`, `description`, `amount`, `transaction_date`, `payment_method`, `notes`, `receipt_image`, `created_by`, `created_at`, `updated_at`) VALUES
(4, 1, 'cash_out', NULL, 'tanah', 'Pembayaran tanah', '1500000000.00', '2024-01-20', 'BTN', NULL, 'receipts/5sldmGlAenYQlLnk0b0cIt8ZqIRKrIC4gDK060bu.jpg', 2, '2026-03-25 05:22:36', '2026-04-14 10:11:13'),
(5, 1, 'cash_out', NULL, 'konstruksi', 'Biaya konstruksi fase 1', '1850000000.00', '2024-02-01', 'Transfer', NULL, NULL, 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(6, 1, 'cash_out', NULL, 'pajak', 'Pajak properti dan perizinan', '200000000.00', '2024-02-15', 'Transfer', NULL, NULL, 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(7, 1, 'cash_out', NULL, 'marketing', 'Biaya marketing dan promosi', '300000000.00', '2024-03-01', 'Transfer', NULL, NULL, 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(8, 1, 'cash_out', NULL, 'overhead', 'Biaya overhead operasional', '250853060.00', '2024-03-05', 'Transfer', NULL, NULL, 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(9, 1, 'cash_out', NULL, 'administrasi', 'Biaya administrasi dan legal', '200000000.00', '2024-03-10', 'Transfer', NULL, NULL, 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(10, 1, 'cash_in', NULL, 'modal', 'Modal Kerja', '1000000000.00', '2026-04-14', 'BCA', '-', NULL, 2, '2026-04-13 21:23:54', '2026-04-13 21:23:54'),
(11, 1, 'cash_in', NULL, 'Unit Rumah', '12', '120000.00', '2026-04-14', 'BCA', '-', NULL, 2, '2026-04-13 21:29:50', '2026-04-13 21:29:50'),
(12, 1, 'cash_in', NULL, 'Pendapatan', 'Modal', '3450404000.00', '2026-04-14', 'BCA', '-', NULL, 2, '2026-04-14 09:57:09', '2026-04-14 09:57:09'),
(13, 1, 'cash_in', NULL, 'Pendapatan', 'Modal usaha', '3450404000.00', '2026-04-14', 'BCA', '-', 'receipts/z8F1SeLOOYptAjAQrt9yThuDrts8st0khrOwyQY8.png', 2, '2026-04-14 10:01:15', '2026-04-14 10:01:15'),
(14, 1, 'cash_out', '001', 'Pengeluaran', 'klJDSN', '100000.00', '2026-04-14', 'BCA', '-', 'receipts/tOfPkRMVNHnXGYN8qNgMQdiITYotTCHjHRIiRos4.png', 2, '2026-04-14 10:03:25', '2026-04-14 10:03:25'),
(15, 1, 'cash_in', NULL, 'Modal', '-', '987666767.99', '2026-04-14', 'BSN', '-', 'receipts/aS5sJoghu3RanrntzDseHrO8L8jOU3ETTEViL1Vb.jpg', 2, '2026-04-14 10:07:17', '2026-04-14 10:07:17'),
(16, 1, 'cash_in', '001', 'Pendapatan', 'MODAL USAHA', '100000.00', '2026-04-14', 'BTN', '-', 'receipts/64v82s8ZVlAMadWg3OwVFApDSvc8ms3ucsN78uuZ.jpg', 3, '2026-04-14 10:32:43', '2026-04-14 10:32:43'),
(17, 2, 'cash_in', '001', 'Pendapatan', 'MODAL', '1000000.00', '2026-04-14', 'BCA', '-', 'receipts/IiS8Baz7WhTDH6LlQVuurj1aYcZEEGUi82JPKMdz.jpg', 3, '2026-04-14 10:39:11', '2026-04-14 10:39:11'),
(18, 2, 'cash_in', 'INV-2026-001', 'Unit Rumah', '-', '4500000.00', '2026-04-15', 'BCA', '-', 'receipts/Xth0iLo0GUamskOfPCKkydOnUSCKgDkymDKKzyx4.png', 2, '2026-04-14 21:10:38', '2026-04-14 21:10:38'),
(19, 2, 'cash_out', 'INV-2026-001', 'Lahan', '-', '2000000.00', '2026-04-15', 'BCA', '-', 'receipts/bSHto652ZqGjeQPRmquoGsKArRX9lurR8hCM3SFO.png', 2, '2026-04-14 21:12:08', '2026-04-14 21:12:08'),
(20, 2, 'cash_in', 'INV-2026-002', 'Modal', 'modal', '999999.99', '2026-04-15', 'BTN', 'modal rumah', 'receipts/twoxllSpaw2bIGscFtQMqK0ALeWU4SV3n9e8MvmU.png', 2, '2026-04-14 21:21:52', '2026-04-14 21:21:52'),
(21, 2, 'cash_in', 'INV-2026-003', 'Modal', 'modal', '500000.00', '2026-04-15', 'BSN', 'modal', 'receipts/cbtSTYPiePMjn8zMbGseFyQYiTlcT8ugpaZzHWuO.png', 2, '2026-04-15 00:54:17', '2026-04-15 00:54:17'),
(22, 2, 'cash_out', 'INV-2026-003', 'Lahan', 'modal', '500000.00', '2026-04-15', 'BSN', 'modal', 'receipts/0MO1CFd0jjODGzdv26rpCVMuWI1jfsdAY5YAjUs3.png', 2, '2026-04-15 00:55:53', '2026-04-15 00:55:53'),
(23, 1, 'cash_out', 'INV', 'Pengeluaran', '-', '1000000.00', '2026-04-15', 'BCA', '-', 'receipts/0Yi9p3eViEI7Jq5gI0fBEYbWO1chucRkuKZo8nak.png', 2, '2026-04-15 07:36:51', '2026-04-15 07:36:51'),
(24, 1, 'cash_in', 'INV', 'Modal', '-', '2000000.00', '2026-04-15', 'BSN', '-', 'receipts/wj429ycLDsHwr8e1Ady5EvUHnC4iuNjVQ12I5yLw.png', 2, '2026-04-15 07:38:12', '2026-04-15 07:38:12');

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
(4, '0001_01_01_000003_create_projects_table', 1),
(5, '0001_01_01_000004_create_units_table', 1),
(6, '0001_01_01_000005_create_sales_table', 1),
(7, '0001_01_01_000006_create_finances_table', 1),
(8, '0001_01_01_000007_create_project_progress_table', 1),
(9, '0001_01_02_000000_add_project_foreign_to_users_table', 1),
(10, '2026_03_10_000001_add_plan_fields_to_projects', 1),
(11, '2026_03_10_000008_create_project_budget_items_table', 1),
(12, '2026_03_10_000009_add_unit_columns_to_project_budget_items_table', 1),
(13, '2026_03_16_170214_create_companies_table', 1),
(14, '2026_03_16_170231_update_users_table', 1),
(15, '2026_03_16_170254_create_employees_table', 1),
(16, '2026_03_16_170540_add_company_id_to_projects_table', 1),
(17, '2026_03_17_000001_add_user_id_to_employees_table', 1),
(18, '2026_03_17_005533_add_letterhead_fields_to_companies_table', 1),
(19, '2026_04_14_035743_create_categories_table', 2),
(20, '2026_04_14_035800_create_project_finance_items_table', 2),
(21, '2026_04_14_035809_create_accounts_table', 2),
(22, '2026_04_14_035822_add_progress_percent_to_units_table', 2),
(23, '2026_04_14_042835_alter_category_column_in_finances_table', 3),
(24, '2026_04_14_050000_add_invoice_and_receipt_to_finances_table', 4),
(25, '2026_04_14_054732_add_invoice_code_and_receipt_to_finances_table', 4),
(26, '2026_04_15_000001_add_email_verification_to_users_table', 5),
(27, '2026_04_15_000001_create_project_sales_table', 6);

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
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` bigint UNSIGNED NOT NULL,
  `company_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('planning','on_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planning',
  `land_price` decimal(15,2) DEFAULT NULL,
  `construction_budget` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `planned_units` int NOT NULL DEFAULT '0',
  `planned_sales` int NOT NULL DEFAULT '0',
  `planned_construction_budget` decimal(15,2) NOT NULL DEFAULT '0.00',
  `planned_marketing_budget` decimal(15,2) NOT NULL DEFAULT '0.00',
  `planned_revenue` decimal(15,2) NOT NULL DEFAULT '0.00',
  `planned_profit` decimal(15,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `company_id`, `name`, `description`, `location`, `start_date`, `end_date`, `status`, `land_price`, `construction_budget`, `created_at`, `updated_at`, `planned_units`, `planned_sales`, `planned_construction_budget`, `planned_marketing_budget`, `planned_revenue`, `planned_profit`) VALUES
(1, 1, 'PT. Dian Bangun Negeri', 'Proyek pengembangan perumahan modern dengan 44 unit hunian', 'Jakarta Selatan', '2024-01-15', '2026-12-31', 'on_progress', '15000000000.00', '25000000000.00', '2026-03-25 05:22:36', '2026-03-25 05:22:36', 44, 80, '3000000000.00', '500000000.00', '10857364000.00', '660069700.00'),
(2, 1, 'Perumahan', '-', 'citrayasa', '2026-04-10', '2026-04-02', 'planning', NULL, NULL, '2026-04-13 06:09:15', '2026-04-13 06:09:15', 100, 100, '10000000.00', '10000000.00', '10000000.00', '10000000.00');

-- --------------------------------------------------------

--
-- Table structure for table `project_budget_items`
--

CREATE TABLE `project_budget_items` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_qty` decimal(15,2) DEFAULT NULL,
  `plan_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plan_unit_price` decimal(15,2) DEFAULT NULL,
  `plan_total` decimal(15,2) DEFAULT NULL,
  `actual_qty` decimal(15,2) DEFAULT NULL,
  `actual_unit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `actual_unit_price` decimal(15,2) DEFAULT NULL,
  `actual_total` decimal(15,2) DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_budget_items`
--

INSERT INTO `project_budget_items` (`id`, `project_id`, `category`, `sub_category`, `item_name`, `plan_qty`, `plan_unit`, `plan_unit_price`, `plan_total`, `actual_qty`, `actual_unit`, `actual_unit_price`, `actual_total`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'A. Biaya Harga Dasar Lahan', 'Pembelian Tanah', 'Lahan 10 Ha', '1.00', 'Lot', '15000000000.00', '15000000000.00', '1.00', 'Lot', '15000000000.00', '15500000000.00', 'Pembelian lahan utama lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(2, 1, 'A. Biaya Harga Dasar Lahan', 'Pajak dan Biaya Akuisisi', 'Pajak Bea Perolehan Hak atas Tanah dan Bangunan', '1.00', 'Paket', '450000000.00', '450000000.00', '1.00', 'Paket', '465000000.00', '465000000.00', 'BPHTB dan biaya legal akuisisi lahan', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(3, 1, 'B. Biaya Perijinan dan Legalitas', 'Izin dan Sertifikasi', 'Biaya Proses Izin Mendirikan Bangunan (IMB)', '1.00', 'Paket', '75000000.00', '75000000.00', '1.00', 'Paket', '85000000.00', '85000000.00', 'Konsultasi dan pengurusan IMB ke pemda', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(4, 1, 'B. Biaya Perijinan dan Legalitas', 'Survei dan Pengukuran', 'Biaya Survei dan Pengukuran Lahan', '1.00', 'Paket', '50000000.00', '50000000.00', '1.00', 'Paket', '52000000.00', '52000000.00', 'Pengukuran akurat dan peta teknis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(5, 1, 'C. Biaya Infrastruktur Dasar', 'Persiapan Lokasi', 'Pembersihan dan Pengupasan Lahan', '10.00', 'Ha', '50000000.00', '500000000.00', '10.00', 'Ha', '55000000.00', '550000000.00', 'Land clearing dan site preparation', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(6, 1, 'C. Biaya Infrastruktur Dasar', 'Jalan dan Utilitas', 'Pembangunan Jalan Akses dan Drainase', '5.00', 'km', '400000000.00', '2000000000.00', '4.50', 'km', '450000000.00', '2025000000.00', 'Jalan perumahan dan sistem drainase', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(7, 1, 'C. Biaya Infrastruktur Dasar', 'Utilitas Umum', 'Instalasi Air Bersih dan Sistem Sanitasi', '1.00', 'Paket', '800000000.00', '800000000.00', '1.00', 'Paket', '850000000.00', '850000000.00', 'Sistem utility water dan sewerage', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(8, 1, 'D. Biaya Konstruksi Bangunan', 'Rumah Tipe A', 'Konstruksi Rumah Tipe A (100m²) - 15 Unit', '15.00', 'Unit', '250000000.00', '3750000000.00', '15.00', 'Unit', '270000000.00', '4050000000.00', 'Konstruksi bangunan tipe A dengan finishing', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(9, 1, 'D. Biaya Konstruksi Bangunan', 'Rumah Tipe B', 'Konstruksi Rumah Tipe B (150m²) - 15 Unit', '15.00', 'Unit', '350000000.00', '5250000000.00', '15.00', 'Unit', '380000000.00', '5700000000.00', 'Konstruksi bangunan tipe B dengan finishing', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(10, 1, 'D. Biaya Konstruksi Bangunan', 'Rumah Tipe C', 'Konstruksi Rumah Tipe C (200m²) - 14 Unit', '14.00', 'Unit', '450000000.00', '6300000000.00', '14.00', 'Unit', '480000000.00', '6720000000.00', 'Konstruksi bangunan tipe C dengan finishing', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(11, 1, 'E. Biaya Marketing dan Penjualan', 'Kampanye Marketing', 'Iklan, Promosi, dan Branding', '1.00', 'Paket', '300000000.00', '300000000.00', '1.00', 'Paket', '280000000.00', '280000000.00', 'Digital marketing, billboard, event', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(12, 1, 'E. Biaya Marketing dan Penjualan', 'Sales Office', 'Pembangunan Sales Office dan Display Unit', '1.00', 'Paket', '150000000.00', '150000000.00', '1.00', 'Paket', '165000000.00', '165000000.00', 'Sales office dan 2 unit display', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(13, 1, 'F. Biaya Overhead dan Manajemen', 'Tim Manajemen Proyek', 'Gaji dan Tunjangan Tim Manajemen (24 bulan)', '24.00', 'Bulan', '50000000.00', '1200000000.00', '20.00', 'Bulan', '55000000.00', '1100000000.00', 'PM, QS, Arsitek, Admin staff', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(14, 1, 'F. Biaya Overhead dan Manajemen', 'Operasional Kantor', 'Biaya Operasional Kantor Proyek', '24.00', 'Bulan', '25000000.00', '600000000.00', '20.00', 'Bulan', '30000000.00', '600000000.00', 'Sewa kantor, listrik, internet, asuransi', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(16, 1, 'A. Biaya Harga Dasar Lahan', NULL, 'Baiaya Calo', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-04-13 06:10:47', '2026-04-13 06:10:47'),
(17, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'Pengukuran Lahan Tahap Awal', '1.00', 'ls', '3499999.97', '3499999.97', '1.00', 'ls', '4499999.96', '4499999.96', '-', '2026-04-14 10:31:41', '2026-04-14 21:01:25'),
(18, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'Harga Dasar Pembelian Tanah', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(19, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'Pekerjaan Land Clearing', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(20, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'BPHTB', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(21, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'Biaya Pelepasan Hak Jual Beli di Notaris', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(22, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'Biaya Pendirian PT dan Pengurusan NIB', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(23, 2, 'A. Biaya Harga Dasar Lahan', NULL, 'Rekomendasi Dirjen Pengendalian', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(24, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Izin Peil Banjir', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(25, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'UKL UPL + Ijin Lingkungan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:41', '2026-04-14 10:31:41'),
(26, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Andalalin Dishub', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(27, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Pengesahan Site Plan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(28, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Izin Rekom Desa dan Camat', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(29, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Pengesahan IMB / PBG Induk', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(30, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Konsultan PBG', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(31, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Lahan Pemakaman', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(32, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'IPPT / Pertek BPN', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(33, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Sertifikat Induk SHGB', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(34, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'IPR', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(35, 2, 'B. Biaya Perijinan dan Legalitas', NULL, 'Rekomendasi Damkar', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(36, 2, 'C. Perencanaan', NULL, 'Jasa Perencana', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(37, 2, 'C. Perencanaan', NULL, 'Operasional Proyek', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(38, 2, 'D. Biaya Prasarana', NULL, 'Pintu Gerbang Utama', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(39, 2, 'D. Biaya Prasarana', NULL, 'Jembatan dan Taman', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(40, 2, 'D. Biaya Prasarana', NULL, 'Pembangunan Jalan Batu Obrog', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(41, 2, 'D. Biaya Prasarana', NULL, 'Pembangunan Jalan Sirtu', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(42, 2, 'D. Biaya Prasarana', NULL, 'Jalan Aspal', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(43, 2, 'D. Biaya Prasarana', NULL, 'Saluran Lingkungan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(44, 2, 'D. Biaya Prasarana', NULL, 'Decker Jalan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(45, 2, 'D. Biaya Prasarana', NULL, 'Lampu Jalan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(46, 2, 'D. Biaya Prasarana', NULL, 'Sarana Ibadah', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(47, 2, 'D. Biaya Prasarana', NULL, 'Tempat Sampah', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(48, 2, 'D. Biaya Prasarana', NULL, 'Pagar Keliling', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(49, 2, 'E. Biaya Sarana', NULL, 'Instalasi Listrik', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(50, 2, 'E. Biaya Sarana', NULL, 'Sumur Bor dan Pompa', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(51, 2, 'E. Biaya Sarana', NULL, 'Jalur PLN', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(52, 2, 'E. Biaya Sarana', NULL, 'Pemecahan Sertifikat SHGB', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(53, 2, 'E. Biaya Sarana', NULL, 'Pemecahan PBB Kavling', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(54, 2, 'F. Biaya Konstruksi Rumah', NULL, 'Biaya konstruksi rumah Type 32/60', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(55, 2, 'G. Pajak Penjualan Rumah', NULL, 'PPH Penjualan Unit', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(56, 2, 'G. Pajak Penjualan Rumah', NULL, 'PPN Penjualan Unit', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(57, 2, 'G. Pajak Penjualan Rumah', NULL, 'BPHTB Penjualan Unit', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(58, 2, 'G. Pajak Penjualan Rumah', NULL, 'Biaya Proses KPR', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(59, 2, 'G. Pajak Penjualan Rumah', NULL, 'Biaya AJB Notaris', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(60, 2, 'G. Pajak Penjualan Rumah', NULL, 'Biaya LPA', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(61, 2, 'G. Pajak Penjualan Rumah', NULL, 'Sertifikat Laik Fungsi', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(62, 2, 'H. Marketing', NULL, 'Fee Marketing', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(63, 2, 'H. Marketing', NULL, 'Brosur dan Ads', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(64, 2, 'H. Marketing', NULL, 'Spanduk', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(65, 2, 'H. Marketing', NULL, 'Banner', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(66, 2, 'H. Marketing', NULL, 'Iklan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(67, 2, 'H. Marketing', NULL, 'Biaya Operasional Marketing', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(68, 2, 'I. Inventaris Kantor', NULL, 'Meja dan Kursi', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(69, 2, 'I. Inventaris Kantor', NULL, 'Komputer dan Printer', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(70, 2, 'I. Inventaris Kantor', NULL, 'CCTV', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(71, 2, 'I. Inventaris Kantor', NULL, 'Kitchen', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(72, 2, 'J. Overhead Cost', NULL, 'Overhead', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(73, 2, 'J. Overhead Cost', NULL, '1. OPERASIONAL KANTOR', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(74, 2, 'J. Overhead Cost', NULL, 'a. Alat Tulis Kantor', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(75, 2, 'J. Overhead Cost', NULL, 'b. Fotocopy Dokumen', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(76, 2, 'J. Overhead Cost', NULL, 'c. Ekspedisi', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(77, 2, 'J. Overhead Cost', NULL, 'd. Internet', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(78, 2, 'J. Overhead Cost', NULL, 'e. Listrik', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(79, 2, 'J. Overhead Cost', NULL, 'f. Sewa Kantor', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(80, 2, 'J. Overhead Cost', NULL, 'g. Rehab Kantor', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(81, 2, 'J. Overhead Cost', NULL, 'h. Rumah Tangga Kantor', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(82, 2, 'J. Overhead Cost', NULL, 'i. Iuran Pemeliharaan Lingkungan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(83, 2, 'J. Overhead Cost', NULL, 'j. Website', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(84, 2, 'J. Overhead Cost', NULL, '2. OPERASIONAL KENDARAAN', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(85, 2, 'J. Overhead Cost', NULL, 'a. Bahan Bakar', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(86, 2, 'J. Overhead Cost', NULL, 'b. Oli', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(87, 2, 'J. Overhead Cost', NULL, 'c. Service', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(88, 2, 'J. Overhead Cost', NULL, '3. GAJI/HONORARIUM KARYAWAN/THR', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(89, 2, 'J. Overhead Cost', NULL, 'a. Direktur Utama', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(90, 2, 'J. Overhead Cost', NULL, 'b. Direktur Operasional', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(91, 2, 'J. Overhead Cost', NULL, 'c. Manager Operasional', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(92, 2, 'J. Overhead Cost', NULL, 'd. Administrasi & Keuangan', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(93, 2, 'J. Overhead Cost', NULL, 'e. Marketing Officer (3 orang)', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42'),
(94, 2, 'J. Overhead Cost', NULL, 'f. Office Boy', '0.00', '', '0.00', '0.00', NULL, NULL, NULL, NULL, NULL, '2026-04-14 10:31:42', '2026-04-14 10:31:42');

-- --------------------------------------------------------

--
-- Table structure for table `project_finance_items`
--

CREATE TABLE `project_finance_items` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `nama_item` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plan_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `actual_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `progress_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `deviation` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_progress`
--

CREATE TABLE `project_progress` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `phase` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `percentage` int NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `target_date` date DEFAULT NULL,
  `actual_date` date DEFAULT NULL,
  `status` enum('planning','in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planning',
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_progress`
--

INSERT INTO `project_progress` (`id`, `project_id`, `phase`, `percentage`, `description`, `target_date`, `actual_date`, `status`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'Site Preparation', 100, 'Persiapan lokasi dan pembersihan lahan', '2024-03-31', '2024-03-30', 'completed', 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(2, 1, 'Foundation & Infrastructure', 85, 'Pembangunan fondasi dan infrastruktur', '2024-08-31', NULL, 'in_progress', 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(3, 1, 'Building Construction', 60, 'Konstruksi bangunan rumah', '2025-06-30', NULL, 'in_progress', 2, '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(4, 1, 'Finishing & Handover', 25, 'Finishing dan penyerahan unit ke pembeli', '2026-12-31', NULL, 'planning', NULL, '2026-03-25 05:22:36', '2026-03-25 05:22:36');

-- --------------------------------------------------------

--
-- Table structure for table `project_sales`
--

CREATE TABLE `project_sales` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `period` date NOT NULL,
  `plan_amount` decimal(15,2) DEFAULT NULL,
  `actual_amount` decimal(15,2) DEFAULT NULL,
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `project_sales`
--

INSERT INTO `project_sales` (`id`, `project_id`, `period`, `plan_amount`, `actual_amount`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-04-01', '6.00', '2.00', 2, '2026-04-15 01:26:39', '2026-04-15 01:30:21'),
(2, 1, '2026-09-01', '0.00', '0.00', 2, '2026-04-15 01:27:07', '2026-04-15 01:31:37'),
(3, 1, '2026-10-01', '0.00', '0.00', 2, '2026-04-15 01:27:23', '2026-04-15 01:32:04'),
(4, 1, '2026-11-01', '3.00', NULL, 2, '2026-04-15 01:28:01', '2026-04-15 01:28:01'),
(5, 1, '2026-12-01', '3.00', '3.00', 2, '2026-04-15 01:28:37', '2026-04-15 01:28:37'),
(6, 1, '2026-01-01', '4.00', '3.00', 2, '2026-04-15 01:28:53', '2026-04-15 01:28:53'),
(7, 1, '2026-02-01', '5.00', '3.00', 2, '2026-04-15 01:29:11', '2026-04-15 01:29:11'),
(8, 1, '2026-03-01', '6.00', '4.00', 2, '2026-04-15 01:29:30', '2026-04-15 01:29:30'),
(9, 1, '2026-05-01', '4.00', '0.00', 2, '2026-04-15 01:30:35', '2026-04-15 01:30:35'),
(10, 1, '2026-06-01', '4.00', '0.00', 2, '2026-04-15 01:30:54', '2026-04-15 01:30:54'),
(11, 1, '2026-07-01', '3.00', '0.00', 2, '2026-04-15 01:31:06', '2026-04-15 01:31:06'),
(12, 1, '2026-08-01', '0.00', '0.00', 2, '2026-04-15 01:31:24', '2026-04-15 01:31:24'),
(13, 1, '2025-08-01', '1.00', '4.00', 3, '2026-04-15 02:14:00', '2026-04-15 02:19:17');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `unit_id` bigint UNSIGNED NOT NULL,
  `buyer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buyer_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buyer_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sale_date` date NOT NULL,
  `sale_price` decimal(15,2) NOT NULL,
  `down_payment` decimal(15,2) DEFAULT NULL,
  `payment_status` enum('not_paid','partial','paid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_paid',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `project_id`, `unit_id`, `buyer_name`, `buyer_phone`, `buyer_email`, `sale_date`, `sale_price`, `down_payment`, `payment_status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Pembeli 1', '0852846690122', 'buyer1@email.com', '2026-03-17', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 001', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(2, 1, 2, 'Pembeli 2', '0867664266551', 'buyer2@email.com', '2025-11-11', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 002', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(3, 1, 3, 'Pembeli 3', '0863116919728', 'buyer3@email.com', '2026-02-09', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 003', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(4, 1, 4, 'Pembeli 4', '0870660358289', 'buyer4@email.com', '2026-01-05', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 004', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(5, 1, 5, 'Pembeli 5', '0888724420094', 'buyer5@email.com', '2025-10-04', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 005', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(6, 1, 6, 'Pembeli 6', '0864128065681', 'buyer6@email.com', '2026-03-13', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 006', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(7, 1, 7, 'Pembeli 7', '0826633216613', 'buyer7@email.com', '2025-11-04', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 007', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(8, 1, 8, 'Pembeli 8', '0811672840783', 'buyer8@email.com', '2025-12-15', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 008', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(9, 1, 9, 'Pembeli 9', '0825751272054', 'buyer9@email.com', '2026-01-03', '500000000.00', '150000000.00', 'partial', 'Penjualan unit Rumah Tipe A - Unit 009', '2026-03-25 05:22:36', '2026-03-25 05:22:36');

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
('a2wCiVyie4lGpYa61HbT2CCHFlJGRBvN2yBkWzgI', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidzdiUGdWa01OR3JJQUFuV3lTa1NkaGkwMEhhRllZbWNsc3ZRSmRCQyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTQ6ImRhc2hib2FyZC5tYWluIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1776244787),
('kLp76Cc6ivJpjYi4g9B48Uyo3TQ4lxm45DvKPvuy', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieDExU0ZsNlQ5ZzNXOUIxSUxFcGNaazk3WWFmV3BodGxpT3lsOUNOTiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZXBvcnRzLzEvc2FsZXMiO3M6NToicm91dGUiO3M6MTM6InJlcG9ydHMuc2FsZXMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1776252665),
('StTSlS4dYciz4awmjhBNqsjSEUKSXCVhnomMJ35t', 22, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiY3AzYTV6NTRreUc4V0pBUGUxZ1RuQmJkakpIZXhFZWNQWlB1bDg3TSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjIyO30=', 1776244621),
('tNDzfbd1n58iJwyy1SXmFzUpZ0tnqpPpr2IXeawU', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGpJa0lCcFhTZ1BQR1lYTG5tSUp1Y3laODFHSWNNU3FrbGlvVk5VSCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1776239494),
('Ze1TDp7j9ldqIop4DufbFraVElFs90mbAqnSkmLE', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiNnBsMzI5RGlsMXI5emROMk4zUW1hOFlWTnN5QUdUSk1TYm9odVBrMCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMwOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvcHJvamVjdHMiO3M6NToicm91dGUiO3M6MTQ6InByb2plY3RzLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1776269195);

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint UNSIGNED NOT NULL,
  `project_id` bigint UNSIGNED NOT NULL,
  `unit_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` decimal(8,2) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `status` enum('available','reserved','sold','on_progress') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `progress_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `project_id`, `unit_name`, `unit_type`, `area`, `price`, `status`, `progress_percent`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rumah Tipe A - Unit 001', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(2, 1, 'Rumah Tipe A - Unit 002', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(3, 1, 'Rumah Tipe A - Unit 003', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(4, 1, 'Rumah Tipe A - Unit 004', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(5, 1, 'Rumah Tipe A - Unit 005', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(6, 1, 'Rumah Tipe A - Unit 006', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(7, 1, 'Rumah Tipe A - Unit 007', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(8, 1, 'Rumah Tipe A - Unit 008', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(9, 1, 'Rumah Tipe A - Unit 009', 'Rumah Tipe A', '100.00', '500000000.00', 'sold', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(10, 1, 'Rumah Tipe A - Unit 010', 'Rumah Tipe A', '100.00', '500000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(11, 1, 'Rumah Tipe A - Unit 011', 'Rumah Tipe A', '100.00', '500000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(12, 1, 'Rumah Tipe A - Unit 012', 'Rumah Tipe A', '100.00', '500000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(13, 1, 'Rumah Tipe A - Unit 013', 'Rumah Tipe A', '100.00', '500000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(14, 1, 'Rumah Tipe A - Unit 014', 'Rumah Tipe A', '100.00', '500000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(15, 1, 'Rumah Tipe A - Unit 015', 'Rumah Tipe A', '100.00', '500000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(16, 1, 'Rumah Tipe B - Unit 016', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(17, 1, 'Rumah Tipe B - Unit 017', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(18, 1, 'Rumah Tipe B - Unit 018', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(19, 1, 'Rumah Tipe B - Unit 019', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(20, 1, 'Rumah Tipe B - Unit 020', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(21, 1, 'Rumah Tipe B - Unit 021', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(22, 1, 'Rumah Tipe B - Unit 022', 'Rumah Tipe B', '150.00', '750000000.00', 'on_progress', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(23, 1, 'Rumah Tipe B - Unit 023', 'Rumah Tipe B', '150.00', '750000000.00', 'on_progress', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(24, 1, 'Rumah Tipe B - Unit 024', 'Rumah Tipe B', '150.00', '750000000.00', 'on_progress', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(25, 1, 'Rumah Tipe B - Unit 025', 'Rumah Tipe B', '150.00', '750000000.00', 'on_progress', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(26, 1, 'Rumah Tipe B - Unit 026', 'Rumah Tipe B', '150.00', '750000000.00', 'on_progress', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(27, 1, 'Rumah Tipe B - Unit 027', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(28, 1, 'Rumah Tipe B - Unit 028', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(29, 1, 'Rumah Tipe B - Unit 029', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(30, 1, 'Rumah Tipe B - Unit 030', 'Rumah Tipe B', '150.00', '750000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(31, 1, 'Rumah Tipe C - Unit 031', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(32, 1, 'Rumah Tipe C - Unit 032', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(33, 1, 'Rumah Tipe C - Unit 033', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(34, 1, 'Rumah Tipe C - Unit 034', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(35, 1, 'Rumah Tipe C - Unit 035', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(36, 1, 'Rumah Tipe C - Unit 036', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(37, 1, 'Rumah Tipe C - Unit 037', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(38, 1, 'Rumah Tipe C - Unit 038', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(39, 1, 'Rumah Tipe C - Unit 039', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(40, 1, 'Rumah Tipe C - Unit 040', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(41, 1, 'Rumah Tipe C - Unit 041', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(42, 1, 'Rumah Tipe C - Unit 042', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(43, 1, 'Rumah Tipe C - Unit 043', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36'),
(44, 1, 'Rumah Tipe C - Unit 044', 'Rumah Tipe C', '200.00', '1000000000.00', 'available', '0.00', 'Unit berkualitas dengan lokasi strategis', '2026-03-25 05:22:36', '2026-03-25 05:22:36');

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
  `role` enum('super_admin','admin_operator','pegawai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin_operator',
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `company_id` bigint UNSIGNED DEFAULT NULL,
  `project_id` bigint UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verification_code` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verification_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `company_id`, `project_id`, `remember_token`, `email_verification_code`, `email_verification_expires_at`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'devverse2026@gmail.com', NULL, '$2y$12$uYmDk1gCgBJdtJWNK6i2zuz1RsQqX.rWqisB.t1kCt7Xz9FyJt9dy', 'super_admin', 1, NULL, NULL, NULL, NULL, NULL, '2026-03-25 05:22:36', '2026-04-14 23:00:41'),
(2, 'Admin Operator', 'akunpercobaan877@gmail.com', '2026-04-15 00:51:34', '$2y$12$tcYGk6GHKIoWa5nhip..KOHhU/OdaBN.5n7rKYwCN/Edn/HVI4H7K', 'admin_operator', 1, 1, 1, NULL, NULL, NULL, '2026-03-25 05:22:36', '2026-04-15 00:51:34'),
(3, 'Dulmaji', 'alhafizzahwan@gmail.com', '2026-04-15 02:17:01', '$2y$12$8zqBoImPmeohX8ZBh2V/z.DdUi1iGV4C3LtIVrkrqVx1Wgk76yguK', 'pegawai', 1, 1, 1, NULL, NULL, NULL, '2026-04-13 06:13:11', '2026-04-15 02:18:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `accounts_project_id_foreign` (`project_id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `companies_company_code_unique` (`company_code`),
  ADD KEY `companies_created_by_foreign` (`created_by`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employees_email_unique` (`email`),
  ADD KEY `employees_company_id_foreign` (`company_id`),
  ADD KEY `employees_created_by_foreign` (`created_by`),
  ADD KEY `employees_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `finances`
--
ALTER TABLE `finances`
  ADD PRIMARY KEY (`id`),
  ADD KEY `finances_project_id_foreign` (`project_id`),
  ADD KEY `finances_created_by_foreign` (`created_by`);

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
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `projects_company_id_foreign` (`company_id`);

--
-- Indexes for table `project_budget_items`
--
ALTER TABLE `project_budget_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_budget_items_project_id_category_index` (`project_id`,`category`);

--
-- Indexes for table `project_finance_items`
--
ALTER TABLE `project_finance_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_finance_items_project_id_foreign` (`project_id`),
  ADD KEY `project_finance_items_category_id_foreign` (`category_id`);

--
-- Indexes for table `project_progress`
--
ALTER TABLE `project_progress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_progress_project_id_foreign` (`project_id`),
  ADD KEY `project_progress_updated_by_foreign` (`updated_by`);

--
-- Indexes for table `project_sales`
--
ALTER TABLE `project_sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `project_sales_project_id_period_unique` (`project_id`,`period`),
  ADD KEY `project_sales_created_by_foreign` (`created_by`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_project_id_foreign` (`project_id`),
  ADD KEY `sales_unit_id_foreign` (`unit_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD KEY `units_project_id_foreign` (`project_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_project_id_foreign` (`project_id`),
  ADD KEY `users_company_id_foreign` (`company_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `finances`
--
ALTER TABLE `finances`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `project_budget_items`
--
ALTER TABLE `project_budget_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `project_finance_items`
--
ALTER TABLE `project_finance_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project_progress`
--
ALTER TABLE `project_progress`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `project_sales`
--
ALTER TABLE `project_sales`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accounts`
--
ALTER TABLE `accounts`
  ADD CONSTRAINT `accounts_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `companies`
--
ALTER TABLE `companies`
  ADD CONSTRAINT `companies_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `employees_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `finances`
--
ALTER TABLE `finances`
  ADD CONSTRAINT `finances_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `finances_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `project_budget_items`
--
ALTER TABLE `project_budget_items`
  ADD CONSTRAINT `project_budget_items_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_finance_items`
--
ALTER TABLE `project_finance_items`
  ADD CONSTRAINT `project_finance_items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_finance_items_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `project_progress`
--
ALTER TABLE `project_progress`
  ADD CONSTRAINT `project_progress_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `project_progress_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `project_sales`
--
ALTER TABLE `project_sales`
  ADD CONSTRAINT `project_sales_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `project_sales_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sales_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `units`
--
ALTER TABLE `units`
  ADD CONSTRAINT `units_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `users_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
