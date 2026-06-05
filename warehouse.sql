-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 04, 2026 at 11:49 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `warehouse`
--

-- --------------------------------------------------------

--
-- Table structure for table `app_permissions`
--

CREATE TABLE `app_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permission_code` varchar(100) NOT NULL,
  `permission_name` varchar(150) NOT NULL,
  `module_name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_permissions`
--

INSERT INTO `app_permissions` (`id`, `permission_code`, `permission_name`, `module_name`, `created_at`) VALUES
(1, 'dashboard.view', 'View Dashboard', 'Dashboard', '2026-06-04 14:01:49'),
(2, 'master.item.manage', 'Manage Item', 'Master', '2026-06-04 14:01:49'),
(3, 'master.customer.manage', 'Manage Customer', 'Master', '2026-06-04 14:01:49'),
(4, 'transaction.in.create', 'Create Barang Masuk', 'Transaction', '2026-06-04 14:01:49'),
(5, 'transaction.out.create', 'Create Barang Keluar', 'Transaction', '2026-06-04 14:01:49'),
(6, 'transaction.used_pickup.create', 'Create Pengambilan Barang Bekas', 'Transaction', '2026-06-04 14:01:49'),
(7, 'transaction.cancel', 'Cancel Transaction', 'Transaction', '2026-06-04 14:01:49'),
(8, 'stock.card.view', 'View Stock Card', 'Inventory', '2026-06-04 14:01:49'),
(9, 'report.view', 'View Report', 'Report', '2026-06-04 14:01:49'),
(10, 'report.export', 'Export Report', 'Report', '2026-06-04 14:01:49'),
(11, 'auth.login', 'Login System', 'Auth', '2026-06-04 14:31:00'),
(12, 'auth.logout', 'Logout System', 'Auth', '2026-06-04 14:31:00'),
(13, 'user.manage', 'Manage Users', 'Administration', '2026-06-04 14:31:00'),
(14, 'role.manage', 'Manage Roles', 'Administration', '2026-06-04 14:31:00'),
(15, 'master.category.manage', 'Manage Kategori Barang', 'Master', '2026-06-04 14:38:55'),
(16, 'master.unit.manage', 'Manage Satuan Barang', 'Master', '2026-06-04 14:38:55'),
(17, 'master.location.manage', 'Manage Lokasi Warehouse', 'Master', '2026-06-04 14:38:55'),
(18, 'admin.user.manage', 'Manage User', 'Administration', '2026-06-04 14:38:55'),
(19, 'admin.role.manage', 'Manage Role Permission', 'Administration', '2026-06-04 14:38:55'),
(20, 'inventory.stock_on_hand.view', 'View Stock On Hand', 'Inventory', '2026-06-04 15:01:06'),
(21, 'inventory.low_stock.view', 'View Low Stock Warning', 'Inventory', '2026-06-04 15:01:06'),
(22, 'inventory.export', 'Export Inventory', 'Inventory', '2026-06-04 15:01:06'),
(23, 'dashboard.realtime.view', 'View Dashboard Realtime', 'Dashboard', '2026-06-04 15:01:06'),
(24, 'transaction.attachment.download', 'Download Transaction Attachment', 'Transaction', '2026-06-04 15:23:05'),
(25, 'transaction.print', 'Print Transaction Note', 'Transaction', '2026-06-04 15:23:05'),
(27, 'stock.opname.view', 'View Stock Opname', 'Inventory', '2026-06-04 15:25:24'),
(28, 'stock.opname.create', 'Create Stock Opname', 'Inventory', '2026-06-04 15:25:24'),
(29, 'stock.adjustment.view', 'View Stock Adjustment', 'Inventory', '2026-06-04 15:25:24'),
(30, 'stock.adjustment.create', 'Create Stock Adjustment', 'Inventory', '2026-06-04 15:25:24'),
(31, 'report.weekly.view', 'View Weekly Customer Report', 'Report', '2026-06-04 15:26:32'),
(32, 'report.friday_pickup.view', 'View Friday Used Pickup Report', 'Report', '2026-06-04 15:26:32'),
(33, 'report.weekly.export', 'Export Weekly Customer Report', 'Report', '2026-06-04 15:26:32'),
(34, 'report.friday_pickup.export', 'Export Friday Used Pickup Report', 'Report', '2026-06-04 15:26:32'),
(35, 'system.health.view', 'View System Health', 'System', '2026-06-04 15:28:00'),
(36, 'stock.adjustment.approve_internal', 'Approve Adjustment Internal', 'Inventory', '2026-06-05 00:00:00'),
(37, 'stock.adjustment.approve_owner', 'Approve Adjustment Owner', 'Inventory', '2026-06-05 00:00:00'),
(38, 'stock.opname.approve_internal', 'Approve Opname Internal', 'Inventory', '2026-06-05 00:00:00'),
(39, 'stock.opname.approve_owner', 'Approve Opname Owner', 'Inventory', '2026-06-05 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `app_roles`
--

CREATE TABLE `app_roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_code` varchar(50) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_roles`
--

INSERT INTO `app_roles` (`id`, `role_code`, `role_name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'SUPERADMIN', 'Super Admin', 'Akses penuh sistem', 1, '2026-06-04 14:01:49', NULL),
(2, 'ADMIN_WAREHOUSE', 'Admin Warehouse', 'Mengelola transaksi warehouse', 1, '2026-06-04 14:01:49', NULL),
(3, 'VIEWER', 'Viewer', 'Hanya melihat laporan', 1, '2026-06-04 14:01:49', NULL),
(4, 'WAREHOUSE_SUPERVISOR', 'Warehouse Supervisor', 'Approval internal adjustment/opname dan supervisi operasional warehouse', 1, '2026-06-05 00:00:00', NULL),
(5, 'WAREHOUSE_OPERATOR', 'Warehouse Admin / Operator', 'Petugas operasional keluar masuk barang dan request koreksi stok', 1, '2026-06-05 00:00:00', NULL),
(6, 'TECHNICIAN', 'Technician', 'Pengguna barang dari sisi pengelola', 1, '2026-06-05 00:00:00', NULL),
(7, 'CUSTOMER_SUPERVISOR', 'Customer Supervisor', 'Approval owner untuk koreksi stok pihak pemilik barang', 1, '2026-06-05 00:00:00', NULL),
(8, 'CUSTOMER_SUPERINTENDENT', 'Customer Superintendent', 'Approval owner level superintendent untuk koreksi besar/opname resmi', 1, '2026-06-05 00:00:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `app_role_permissions`
--

CREATE TABLE `app_role_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_role_permissions`
--

INSERT INTO `app_role_permissions` (`id`, `role_id`, `permission_id`, `created_at`) VALUES
(1, 1, 1, '2026-06-04 14:01:49'),
(2, 1, 3, '2026-06-04 14:01:49'),
(3, 1, 2, '2026-06-04 14:01:49'),
(4, 1, 10, '2026-06-04 14:01:49'),
(5, 1, 9, '2026-06-04 14:01:49'),
(6, 1, 8, '2026-06-04 14:01:49'),
(7, 1, 7, '2026-06-04 14:01:49'),
(8, 1, 4, '2026-06-04 14:01:49'),
(9, 1, 5, '2026-06-04 14:01:49'),
(10, 1, 6, '2026-06-04 14:01:49'),
(16, 1, 11, '2026-06-04 14:31:00'),
(17, 1, 12, '2026-06-04 14:31:00'),
(18, 1, 14, '2026-06-04 14:31:00'),
(19, 1, 13, '2026-06-04 14:31:00'),
(23, 1, 19, '2026-06-04 14:38:55'),
(24, 1, 18, '2026-06-04 14:38:55'),
(25, 1, 15, '2026-06-04 14:38:55'),
(26, 1, 17, '2026-06-04 14:38:55'),
(27, 1, 16, '2026-06-04 14:38:55'),
(30, 2, 1, '2026-06-04 14:38:55'),
(31, 2, 15, '2026-06-04 14:38:55'),
(32, 2, 3, '2026-06-04 14:38:55'),
(33, 2, 2, '2026-06-04 14:38:55'),
(34, 2, 17, '2026-06-04 14:38:55'),
(35, 2, 16, '2026-06-04 14:38:55'),
(36, 2, 10, '2026-06-04 14:38:55'),
(37, 2, 9, '2026-06-04 14:38:55'),
(38, 2, 8, '2026-06-04 14:38:55'),
(39, 2, 4, '2026-06-04 14:38:55'),
(40, 2, 5, '2026-06-04 14:38:55'),
(41, 2, 6, '2026-06-04 14:38:55'),
(45, 2, 23, '2026-06-04 15:01:06'),
(46, 1, 23, '2026-06-04 15:01:06'),
(47, 2, 22, '2026-06-04 15:01:06'),
(48, 1, 22, '2026-06-04 15:01:06'),
(49, 2, 21, '2026-06-04 15:01:06'),
(50, 1, 21, '2026-06-04 15:01:06'),
(51, 2, 20, '2026-06-04 15:01:06'),
(52, 1, 20, '2026-06-04 15:01:06'),
(60, 3, 23, '2026-06-04 15:01:06'),
(61, 3, 21, '2026-06-04 15:01:06'),
(62, 3, 20, '2026-06-04 15:01:06'),
(63, 2, 24, '2026-06-04 15:23:05'),
(64, 2, 25, '2026-06-04 15:23:05'),
(65, 1, 24, '2026-06-04 15:23:05'),
(66, 1, 25, '2026-06-04 15:23:05'),
(70, 2, 7, '2026-06-04 15:24:28'),
(73, 2, 30, '2026-06-04 15:25:24'),
(74, 1, 30, '2026-06-04 15:25:24'),
(75, 2, 29, '2026-06-04 15:25:24'),
(76, 1, 29, '2026-06-04 15:25:24'),
(77, 2, 28, '2026-06-04 15:25:24'),
(78, 1, 28, '2026-06-04 15:25:24'),
(79, 2, 27, '2026-06-04 15:25:24'),
(80, 1, 27, '2026-06-04 15:25:24'),
(88, 2, 34, '2026-06-04 15:26:32'),
(89, 1, 34, '2026-06-04 15:26:32'),
(90, 3, 34, '2026-06-04 15:26:32'),
(91, 2, 32, '2026-06-04 15:26:32'),
(92, 1, 32, '2026-06-04 15:26:32'),
(93, 3, 32, '2026-06-04 15:26:32'),
(94, 2, 33, '2026-06-04 15:26:32'),
(95, 1, 33, '2026-06-04 15:26:32'),
(96, 3, 33, '2026-06-04 15:26:32'),
(97, 2, 31, '2026-06-04 15:26:32'),
(98, 1, 31, '2026-06-04 15:26:32'),
(99, 3, 31, '2026-06-04 15:26:32'),
(103, 1, 35, '2026-06-04 15:28:00'),
(104, 1, 36, '2026-06-05 00:00:00'),
(105, 1, 37, '2026-06-05 00:00:00'),
(106, 1, 38, '2026-06-05 00:00:00'),
(107, 1, 39, '2026-06-05 00:00:00'),
(108, 4, 8, '2026-06-05 00:00:00'),
(109, 4, 9, '2026-06-05 00:00:00'),
(110, 4, 20, '2026-06-05 00:00:00'),
(111, 4, 21, '2026-06-05 00:00:00'),
(112, 4, 27, '2026-06-05 00:00:00'),
(113, 4, 28, '2026-06-05 00:00:00'),
(114, 4, 29, '2026-06-05 00:00:00'),
(115, 4, 30, '2026-06-05 00:00:00'),
(116, 4, 36, '2026-06-05 00:00:00'),
(117, 4, 38, '2026-06-05 00:00:00'),
(118, 5, 4, '2026-06-05 00:00:00'),
(119, 5, 5, '2026-06-05 00:00:00'),
(120, 5, 6, '2026-06-05 00:00:00'),
(121, 5, 8, '2026-06-05 00:00:00'),
(122, 5, 20, '2026-06-05 00:00:00'),
(123, 5, 27, '2026-06-05 00:00:00'),
(124, 5, 28, '2026-06-05 00:00:00'),
(125, 5, 29, '2026-06-05 00:00:00'),
(126, 5, 30, '2026-06-05 00:00:00'),
(127, 6, 8, '2026-06-05 00:00:00'),
(128, 6, 20, '2026-06-05 00:00:00'),
(129, 7, 8, '2026-06-05 00:00:00'),
(130, 7, 9, '2026-06-05 00:00:00'),
(131, 7, 20, '2026-06-05 00:00:00'),
(132, 7, 27, '2026-06-05 00:00:00'),
(133, 7, 29, '2026-06-05 00:00:00'),
(134, 7, 37, '2026-06-05 00:00:00'),
(135, 7, 39, '2026-06-05 00:00:00'),
(136, 8, 8, '2026-06-05 00:00:00'),
(137, 8, 9, '2026-06-05 00:00:00'),
(138, 8, 20, '2026-06-05 00:00:00'),
(139, 8, 27, '2026-06-05 00:00:00'),
(140, 8, 29, '2026-06-05 00:00:00'),
(141, 8, 37, '2026-06-05 00:00:00'),
(142, 8, 39, '2026-06-05 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `app_settings`
--

CREATE TABLE `app_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_group` varchar(100) NOT NULL DEFAULT 'general',
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_settings`
--

INSERT INTO `app_settings` (`id`, `setting_key`, `setting_value`, `setting_group`, `description`, `created_at`, `updated_at`) VALUES
(1, 'app.name', 'Warehouse Mini ERP', 'general', 'Nama aplikasi', '2026-06-04 15:28:00', NULL),
(2, 'report.weekly.default_day', 'monday', 'report', 'Hari default pengecekan laporan mingguan', '2026-06-04 15:28:00', NULL),
(3, 'report.used_pickup.default_day', 'friday', 'report', 'Hari default pengambilan barang bekas', '2026-06-04 15:28:00', NULL),
(4, 'upload.max_file_size_mb', '5', 'upload', 'Maksimal ukuran file upload per file', '2026-06-04 15:28:00', NULL),
(5, 'security.require_https', '0', 'security', 'Set 1 jika production sudah HTTPS', '2026-06-04 15:28:00', NULL),
(6, 'backup.enabled', '1', 'backup', 'Penanda backup aktif secara operasional', '2026-06-04 15:28:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `app_users`
--

CREATE TABLE `app_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `company_side` enum('MANAGER','OWNER') NOT NULL DEFAULT 'MANAGER',
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `position_title` varchar(100) DEFAULT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status` enum('active','inactive','locked') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `app_users`
--

INSERT INTO `app_users` (`id`, `role_id`, `company_side`, `customer_id`, `position_title`, `full_name`, `username`, `email`, `password_hash`, `phone`, `status`, `last_login_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'MANAGER', NULL, 'Super Admin', 'System Administrator', 'admin', 'admin@warehouse.local', '$2y$12$jhbIWCEdys5HQpK9cnx/6OlXuukJH8r17LvdYNSwnmWlGyohfTt/.', NULL, 'active', '2026-06-04 11:10:12', '2026-06-04 14:01:49', '2026-06-04 11:10:12', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `module_name` varchar(100) NOT NULL,
  `action_name` varchar(100) NOT NULL,
  `reference_table` varchar(100) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_data`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `document_counters`
--

CREATE TABLE `document_counters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `doc_type` varchar(50) NOT NULL,
  `doc_date` date NOT NULL,
  `running_number` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_code` varchar(80) NOT NULL,
  `item_name` varchar(200) NOT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `default_location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_serialized` tinyint(1) NOT NULL DEFAULT 0,
  `allow_mac_address` tinyint(1) NOT NULL DEFAULT 0,
  `minimum_stock` decimal(18,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `item_code`, `item_name`, `category_id`, `unit_id`, `default_location_id`, `is_serialized`, `allow_mac_address`, `minimum_stock`, `description`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'ITEM-001', 'Barang Sample', 1, 1, 1, 0, 0, '10.00', NULL, 'active', NULL, NULL, '2026-06-04 14:01:49', NULL, NULL),
(2, 'DEVICE-001', 'Device Sample SN/MAC', 2, 2, 1, 1, 1, '1.00', NULL, 'active', NULL, NULL, '2026-06-04 14:01:49', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `item_categories`
--

CREATE TABLE `item_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_code` varchar(50) NOT NULL,
  `category_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_categories`
--

INSERT INTO `item_categories` (`id`, `category_code`, `category_name`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'GENERAL', 'General', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(2, 'DEVICE', 'Device', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(3, 'CABLE', 'Cable', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(4, 'SPAREPART', 'Sparepart', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(5, 'USED', 'Barang Bekas', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(6, 'CONSUMABLE', 'Consumable', NULL, 'active', '2026-06-04 14:30:50', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `item_units`
--

CREATE TABLE `item_units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unit_code` varchar(30) NOT NULL,
  `unit_name` varchar(80) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_units`
--

INSERT INTO `item_units` (`id`, `unit_code`, `unit_name`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PCS', 'Pieces', 'active', '2026-06-04 14:01:49', NULL, NULL),
(2, 'UNIT', 'Unit', 'active', '2026-06-04 14:01:49', NULL, NULL),
(3, 'BOX', 'Box', 'active', '2026-06-04 14:01:49', NULL, NULL),
(4, 'ROLL', 'Roll', 'active', '2026-06-04 14:01:49', NULL, NULL),
(5, 'MTR', 'Meter', 'active', '2026-06-04 14:01:49', NULL, NULL),
(6, 'KG', 'Kilogram', 'active', '2026-06-04 14:30:50', NULL, NULL),
(7, 'LTR', 'Liter', 'active', '2026-06-04 14:30:50', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `low_stock_notification_logs`
--

CREATE TABLE `low_stock_notification_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `item_id` int(10) UNSIGNED NOT NULL,
  `total_qty` decimal(18,2) NOT NULL DEFAULT 0.00,
  `minimum_stock` decimal(18,2) NOT NULL DEFAULT 0.00,
  `stock_gap` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'SENT',
  `recipient_emails` text DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `context` varchar(255) DEFAULT NULL,
  `notified_at` datetime DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `low_stock_notification_logs`
--

INSERT INTO `low_stock_notification_logs` (`id`, `item_id`, `total_qty`, `minimum_stock`, `stock_gap`, `status`, `recipient_emails`, `subject`, `message`, `error_message`, `context`, `notified_at`, `resolved_at`, `created_at`, `updated_at`) VALUES
(1, 1, '0.00', '10.00', '10.00', 'FAILED', 'daniel.triono@mkncorp.com', '[Warehouse] Low Stock Warning - 2 Barang', '<h2>Low Stock Warning</h2><p>Beberapa barang sudah berada pada atau di bawah minimum stock.</p><p><strong>Konteks:</strong> Manual test dari halaman setting notifikasi</p><table border=\"1\" cellpadding=\"8\" cellspacing=\"0\" style=\"border-collapse:collapse;width:100%;font-family:Arial,sans-serif;font-size:13px\"><thead><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th>Total Qty</th><th>Minimum</th><th>Gap</th></tr></thead><tbody><tr><td>ITEM-001</td><td>Barang Sample</td><td>General</td><td>0.00 PCS</td><td>10.00</td><td>10.00</td></tr><tr><td>DEVICE-001</td><td>Device Sample SN/MAC</td><td>Device</td><td>0.00 UNIT</td><td>1.00</td><td>1.00</td></tr></tbody></table><p>Silakan cek menu Inventory &gt; Low Stock Warning untuk detail terbaru.</p>', 'Unable to send email using PHP mail(). Your server might not be configured to send mail using this method.Date: Thu, 4 Jun 2026 11:11:54 +0200\r\nFrom: &quot;Warehouse Notification&quot; &lt;daniel.triono@mkncorp.com&gt;\r\nReturn-Path: &lt;daniel.triono@mkncorp.com&gt;\r\nReply-To: &lt;daniel.triono@mkncorp.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: daniel.triono@mkncorp.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6a21415a8ae31@mkncorp.com&gt;\r\nMime-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=&quot;B_ALT_6a21415a8ae49&quot;\n', 'Manual test dari halaman setting notifikasi', '2026-06-04 11:11:56', NULL, '2026-06-04 11:11:56', NULL),
(2, 2, '0.00', '1.00', '1.00', 'FAILED', 'daniel.triono@mkncorp.com', '[Warehouse] Low Stock Warning - 2 Barang', '<h2>Low Stock Warning</h2><p>Beberapa barang sudah berada pada atau di bawah minimum stock.</p><p><strong>Konteks:</strong> Manual test dari halaman setting notifikasi</p><table border=\"1\" cellpadding=\"8\" cellspacing=\"0\" style=\"border-collapse:collapse;width:100%;font-family:Arial,sans-serif;font-size:13px\"><thead><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th>Total Qty</th><th>Minimum</th><th>Gap</th></tr></thead><tbody><tr><td>ITEM-001</td><td>Barang Sample</td><td>General</td><td>0.00 PCS</td><td>10.00</td><td>10.00</td></tr><tr><td>DEVICE-001</td><td>Device Sample SN/MAC</td><td>Device</td><td>0.00 UNIT</td><td>1.00</td><td>1.00</td></tr></tbody></table><p>Silakan cek menu Inventory &gt; Low Stock Warning untuk detail terbaru.</p>', 'Unable to send email using PHP mail(). Your server might not be configured to send mail using this method.Date: Thu, 4 Jun 2026 11:11:54 +0200\r\nFrom: &quot;Warehouse Notification&quot; &lt;daniel.triono@mkncorp.com&gt;\r\nReturn-Path: &lt;daniel.triono@mkncorp.com&gt;\r\nReply-To: &lt;daniel.triono@mkncorp.com&gt;\r\nUser-Agent: CodeIgniter\r\nX-Sender: daniel.triono@mkncorp.com\r\nX-Mailer: CodeIgniter\r\nX-Priority: 3 (Normal)\r\nMessage-ID: &lt;6a21415a8ae31@mkncorp.com&gt;\r\nMime-Version: 1.0\r\nContent-Type: multipart/alternative; boundary=&quot;B_ALT_6a21415a8ae49&quot;\n', 'Manual test dari halaman setting notifikasi', '2026-06-04 11:11:57', NULL, '2026-06-04 11:11:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stock_balances`
--

CREATE TABLE `stock_balances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `condition_status` enum('new','used','damaged','scrap','return') NOT NULL DEFAULT 'new',
  `current_qty` decimal(18,2) NOT NULL DEFAULT 0.00,
  `last_transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `last_movement_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_ledgers`
--

CREATE TABLE `stock_ledgers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_item_id` bigint(20) UNSIGNED NOT NULL,
  `trx_no` varchar(80) NOT NULL,
  `trx_type` enum('IN','OUT','USED_PICKUP','ADJUSTMENT','OPNAME','RETURN') NOT NULL,
  `trx_date` datetime NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `condition_status` enum('new','used','damaged','scrap','return') NOT NULL DEFAULT 'new',
  `qty_in` decimal(18,2) NOT NULL DEFAULT 0.00,
  `qty_out` decimal(18,2) NOT NULL DEFAULT 0.00,
  `stock_before` decimal(18,2) NOT NULL DEFAULT 0.00,
  `stock_after` decimal(18,2) NOT NULL DEFAULT 0.00,
  `movement_note` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_transactions`
--

CREATE TABLE `stock_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `trx_no` varchar(80) NOT NULL,
  `trx_type` enum('IN','OUT','USED_PICKUP','ADJUSTMENT','OPNAME','RETURN') NOT NULL,
  `trx_date` datetime NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('DRAFT','SUBMITTED','INTERNAL_APPROVED','OWNER_APPROVED','REJECTED','POSTED','CANCELLED') NOT NULL DEFAULT 'DRAFT',
  `giver_name` varchar(150) NOT NULL,
  `receiver_name` varchar(150) NOT NULL,
  `giver_signature_path` varchar(255) DEFAULT NULL,
  `receiver_signature_path` varchar(255) DEFAULT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `posted_at` datetime DEFAULT NULL,
  `posted_by` bigint(20) UNSIGNED DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `cancelled_by` bigint(20) UNSIGNED DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_transaction_items`
--

CREATE TABLE `stock_transaction_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `item_code_snapshot` varchar(80) NOT NULL,
  `item_name_snapshot` varchar(200) NOT NULL,
  `location_id` bigint(20) UNSIGNED NOT NULL,
  `condition_status` enum('new','used','damaged','scrap','return') NOT NULL DEFAULT 'new',
  `qty_in` decimal(18,2) NOT NULL DEFAULT 0.00,
  `qty_out` decimal(18,2) NOT NULL DEFAULT 0.00,
  `stock_before` decimal(18,2) NOT NULL DEFAULT 0.00,
  `stock_after` decimal(18,2) NOT NULL DEFAULT 0.00,
  `serial_no` varchar(150) DEFAULT NULL,
  `mac_address` varchar(150) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_transaction_approvals`
--

CREATE TABLE `stock_transaction_approvals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `approval_stage` enum('INTERNAL','OWNER') NOT NULL,
  `action` enum('APPROVED','REJECTED') NOT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approval_note` text DEFAULT NULL,
  `ip_address` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `approval_hash` char(64) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_attachments`
--

CREATE TABLE `transaction_attachments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `transaction_id` bigint(20) UNSIGNED NOT NULL,
  `file_type` enum('photo','document','signature','other') NOT NULL DEFAULT 'other',
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `file_size` bigint(20) UNSIGNED DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `warehouse_customers`
--

CREATE TABLE `warehouse_customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_code` varchar(50) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `contact_person` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouse_customers`
--

INSERT INTO `warehouse_customers` (`id`, `customer_code`, `customer_name`, `contact_person`, `phone`, `email`, `address`, `status`, `notes`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'CUST-001', 'Customer Default', 'PIC Customer', '080000000000', NULL, NULL, 'active', NULL, NULL, NULL, '2026-06-04 14:01:49', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warehouse_locations`
--

CREATE TABLE `warehouse_locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `location_code` varchar(50) NOT NULL,
  `location_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warehouse_locations`
--

INSERT INTO `warehouse_locations` (`id`, `location_code`, `location_name`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'MAIN', 'Gudang Utama', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(2, 'USED_AREA', 'Area Barang Bekas', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(3, 'SCRAP_AREA', 'Area Scrap', NULL, 'active', '2026-06-04 14:01:49', NULL, NULL),
(4, 'TEMP', 'Area Temporary', NULL, 'active', '2026-06-04 14:30:50', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `warehouse_notification_settings`
--

CREATE TABLE `warehouse_notification_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `sender_email` varchar(150) NOT NULL DEFAULT '',
  `sender_name` varchar(150) NOT NULL DEFAULT 'Warehouse Notification',
  `recipient_emails` text DEFAULT NULL,
  `mail_protocol` varchar(20) NOT NULL DEFAULT 'smtp',
  `smtp_host` varchar(150) NOT NULL DEFAULT '',
  `smtp_port` int(11) NOT NULL DEFAULT 587,
  `smtp_user` varchar(150) NOT NULL DEFAULT '',
  `smtp_pass` varchar(255) NOT NULL DEFAULT '',
  `smtp_crypto` varchar(10) NOT NULL DEFAULT 'tls',
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `warehouse_notification_settings`
--

INSERT INTO `warehouse_notification_settings` (`id`, `is_enabled`, `sender_email`, `sender_name`, `recipient_emails`, `mail_protocol`, `smtp_host`, `smtp_port`, `smtp_user`, `smtp_pass`, `smtp_crypto`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'daniel.triono@mkncorp.com', 'Warehouse Notification', 'daniel.triono@mkncorp.com', 'smtp', '', 587, '', '', 'tls', NULL, 1, '2026-06-04 11:11:13', '2026-06-04 11:11:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `app_permissions`
--
ALTER TABLE `app_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permission_code` (`permission_code`);

--
-- Indexes for table `app_roles`
--
ALTER TABLE `app_roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_code` (`role_code`);

--
-- Indexes for table `app_role_permissions`
--
ALTER TABLE `app_role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_role_permission` (`role_id`,`permission_id`),
  ADD KEY `fk_role_permissions_permission` (`permission_id`);

--
-- Indexes for table `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `app_users`
--
ALTER TABLE `app_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_app_users_role` (`role_id`),
  ADD KEY `idx_app_users_company_side` (`company_side`),
  ADD KEY `idx_app_users_customer` (`customer_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_user` (`user_id`),
  ADD KEY `idx_audit_module` (`module_name`),
  ADD KEY `idx_audit_reference` (`reference_table`,`reference_id`);

--
-- Indexes for table `document_counters`
--
ALTER TABLE `document_counters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_doc_counter` (`doc_type`,`doc_date`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `item_code` (`item_code`),
  ADD KEY `idx_items_name` (`item_name`),
  ADD KEY `idx_items_status` (`status`),
  ADD KEY `fk_items_category` (`category_id`),
  ADD KEY `fk_items_unit` (`unit_id`),
  ADD KEY `fk_items_default_location` (`default_location_id`),
  ADD KEY `fk_items_created_by` (`created_by`),
  ADD KEY `fk_items_updated_by` (`updated_by`);

--
-- Indexes for table `item_categories`
--
ALTER TABLE `item_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_code` (`category_code`);

--
-- Indexes for table `item_units`
--
ALTER TABLE `item_units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_code` (`unit_code`);

--
-- Indexes for table `low_stock_notification_logs`
--
ALTER TABLE `low_stock_notification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_low_stock_item_status` (`item_id`,`status`,`resolved_at`);

--
-- Indexes for table `stock_balances`
--
ALTER TABLE `stock_balances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_stock_balance_scope` (`customer_id`,`item_id`,`location_id`,`condition_status`),
  ADD KEY `idx_stock_balance_item` (`item_id`),
  ADD KEY `idx_stock_balance_customer` (`customer_id`),
  ADD KEY `idx_stock_balance_location` (`location_id`);

--
-- Indexes for table `stock_ledgers`
--
ALTER TABLE `stock_ledgers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ledgers_date` (`trx_date`),
  ADD KEY `idx_ledgers_item` (`item_id`),
  ADD KEY `idx_ledgers_customer` (`customer_id`),
  ADD KEY `idx_ledgers_transaction` (`transaction_id`),
  ADD KEY `idx_ledgers_type` (`trx_type`),
  ADD KEY `fk_ledgers_transaction_item` (`transaction_item_id`),
  ADD KEY `fk_ledgers_location` (`location_id`),
  ADD KEY `fk_ledgers_created_by` (`created_by`);

--
-- Indexes for table `stock_transactions`
--
ALTER TABLE `stock_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trx_no` (`trx_no`),
  ADD KEY `idx_stock_transactions_date` (`trx_date`),
  ADD KEY `idx_stock_transactions_type` (`trx_type`),
  ADD KEY `idx_stock_transactions_status` (`status`),
  ADD KEY `idx_stock_transactions_customer` (`customer_id`),
  ADD KEY `fk_stock_transactions_created_by` (`created_by`),
  ADD KEY `fk_stock_transactions_updated_by` (`updated_by`),
  ADD KEY `fk_stock_transactions_posted_by` (`posted_by`),
  ADD KEY `fk_stock_transactions_cancelled_by` (`cancelled_by`),
  ADD KEY `idx_stock_transactions_cancelled_at` (`cancelled_at`);

--
-- Indexes for table `stock_transaction_items`
--
ALTER TABLE `stock_transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_trx_items_transaction` (`transaction_id`),
  ADD KEY `idx_trx_items_item` (`item_id`),
  ADD KEY `idx_trx_items_serial` (`serial_no`),
  ADD KEY `idx_trx_items_mac` (`mac_address`),
  ADD KEY `fk_trx_items_location` (`location_id`);

--
-- Indexes for table `transaction_attachments`
--
ALTER TABLE `transaction_attachments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_attachments_uploaded_by` (`uploaded_by`),
  ADD KEY `idx_transaction_attachments_trx` (`transaction_id`);

--
-- Indexes for table `warehouse_customers`
--
ALTER TABLE `warehouse_customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_code` (`customer_code`),
  ADD KEY `idx_customer_name` (`customer_name`),
  ADD KEY `fk_customers_created_by` (`created_by`),
  ADD KEY `fk_customers_updated_by` (`updated_by`);

--
-- Indexes for table `warehouse_locations`
--
ALTER TABLE `warehouse_locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `location_code` (`location_code`);

--
-- Indexes for table `warehouse_notification_settings`
--
ALTER TABLE `warehouse_notification_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_transaction_approvals`
--
ALTER TABLE `stock_transaction_approvals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_stock_approval_transaction` (`transaction_id`),
  ADD KEY `idx_stock_approval_user` (`approved_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `app_permissions`
--
ALTER TABLE `app_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `app_roles`
--
ALTER TABLE `app_roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `app_role_permissions`
--
ALTER TABLE `app_role_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `app_settings`
--
ALTER TABLE `app_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `app_users`
--
ALTER TABLE `app_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_counters`
--
ALTER TABLE `document_counters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `item_categories`
--
ALTER TABLE `item_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `item_units`
--
ALTER TABLE `item_units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `low_stock_notification_logs`
--
ALTER TABLE `low_stock_notification_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock_balances`
--
ALTER TABLE `stock_balances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_transaction_approvals`
--
ALTER TABLE `stock_transaction_approvals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_ledgers`
--
ALTER TABLE `stock_ledgers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_transactions`
--
ALTER TABLE `stock_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_transaction_items`
--
ALTER TABLE `stock_transaction_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaction_attachments`
--
ALTER TABLE `transaction_attachments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warehouse_customers`
--
ALTER TABLE `warehouse_customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warehouse_locations`
--
ALTER TABLE `warehouse_locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `app_role_permissions`
--
ALTER TABLE `app_role_permissions`
  ADD CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `app_permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `app_roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `app_users`
--
ALTER TABLE `app_users`
  ADD CONSTRAINT `fk_app_users_role` FOREIGN KEY (`role_id`) REFERENCES `app_roles` (`id`);

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `app_users` (`id`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `fk_items_category` FOREIGN KEY (`category_id`) REFERENCES `item_categories` (`id`),
  ADD CONSTRAINT `fk_items_created_by` FOREIGN KEY (`created_by`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `fk_items_default_location` FOREIGN KEY (`default_location_id`) REFERENCES `warehouse_locations` (`id`),
  ADD CONSTRAINT `fk_items_unit` FOREIGN KEY (`unit_id`) REFERENCES `item_units` (`id`),
  ADD CONSTRAINT `fk_items_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `app_users` (`id`);

--
-- Constraints for table `stock_balances`
--
ALTER TABLE `stock_balances`
  ADD CONSTRAINT `fk_stock_balance_customer` FOREIGN KEY (`customer_id`) REFERENCES `warehouse_customers` (`id`),
  ADD CONSTRAINT `fk_stock_balance_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `fk_stock_balance_location` FOREIGN KEY (`location_id`) REFERENCES `warehouse_locations` (`id`);

--
-- Constraints for table `stock_ledgers`
--
ALTER TABLE `stock_ledgers`
  ADD CONSTRAINT `fk_ledgers_created_by` FOREIGN KEY (`created_by`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `fk_ledgers_customer` FOREIGN KEY (`customer_id`) REFERENCES `warehouse_customers` (`id`),
  ADD CONSTRAINT `fk_ledgers_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `fk_ledgers_location` FOREIGN KEY (`location_id`) REFERENCES `warehouse_locations` (`id`),
  ADD CONSTRAINT `fk_ledgers_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `stock_transactions` (`id`),
  ADD CONSTRAINT `fk_ledgers_transaction_item` FOREIGN KEY (`transaction_item_id`) REFERENCES `stock_transaction_items` (`id`);

--
-- Constraints for table `stock_transactions`
--
ALTER TABLE `stock_transactions`
  ADD CONSTRAINT `fk_stock_transactions_cancelled_by` FOREIGN KEY (`cancelled_by`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `fk_stock_transactions_created_by` FOREIGN KEY (`created_by`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `fk_stock_transactions_customer` FOREIGN KEY (`customer_id`) REFERENCES `warehouse_customers` (`id`),
  ADD CONSTRAINT `fk_stock_transactions_posted_by` FOREIGN KEY (`posted_by`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `fk_stock_transactions_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `app_users` (`id`);

--
-- Constraints for table `stock_transaction_items`
--
ALTER TABLE `stock_transaction_items`
  ADD CONSTRAINT `fk_trx_items_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `fk_trx_items_location` FOREIGN KEY (`location_id`) REFERENCES `warehouse_locations` (`id`),
  ADD CONSTRAINT `fk_trx_items_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `stock_transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_attachments`
--
ALTER TABLE `transaction_attachments`
  ADD CONSTRAINT `fk_attachments_transaction` FOREIGN KEY (`transaction_id`) REFERENCES `stock_transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_attachments_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `app_users` (`id`);

--
-- Constraints for table `warehouse_customers`
--
ALTER TABLE `warehouse_customers`
  ADD CONSTRAINT `fk_customers_created_by` FOREIGN KEY (`created_by`) REFERENCES `app_users` (`id`),
  ADD CONSTRAINT `fk_customers_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `app_users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
