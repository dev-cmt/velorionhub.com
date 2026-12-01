-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2026 at 12:49 PM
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
-- Database: `sve2.0`
--

-- --------------------------------------------------------

--
-- Table structure for table `abandoned_carts`
--

CREATE TABLE `abandoned_carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `abandoned_item` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`abandoned_item`)),
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `display_type` enum('text','color','image','dropdown') NOT NULL DEFAULT 'text',
  `has_image` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`id`, `name`, `display_type`, `has_image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Color', 'color', 1, 1, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(2, 'Size', 'dropdown', 0, 1, '2026-11-15 03:29:46', '2026-11-15 03:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `attribute_items`
--

CREATE TABLE `attribute_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `value` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attribute_items`
--

INSERT INTO `attribute_items` (`id`, `attribute_id`, `name`, `value`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Red', NULL, 1, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(2, 1, 'Blue', NULL, 2, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(3, 1, 'Green', NULL, 3, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(4, 1, 'Yellow', NULL, 4, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(5, 1, 'Black', NULL, 5, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(6, 1, 'White', NULL, 6, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(7, 1, 'Orange', NULL, 7, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(8, 1, 'Purple', NULL, 8, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(9, 1, 'Pink', NULL, 9, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(10, 1, 'Brown', NULL, 10, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(11, 1, 'Gray', NULL, 11, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(12, 1, 'Cyan', NULL, 12, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(13, 2, 'S', NULL, 1, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(14, 2, 'M', NULL, 2, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(15, 2, 'L', NULL, 3, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(16, 2, 'XL', NULL, 4, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(17, 2, 'XXL', NULL, 5, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(18, 1, 'Cayn', NULL, 0, '2026-11-18 02:37:28', '2026-11-18 02:37:28');

-- --------------------------------------------------------

--
-- Table structure for table `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_post_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `author_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('published','scheduled','draft') NOT NULL DEFAULT 'draft',
  `published_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blog_post_tags`
--

CREATE TABLE `blog_post_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_post_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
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

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('velorion-hub-cache-popular_searches.weekly', 'O:29:\"Illuminate\\Support\\Collection\":2:{s:8:\"\0*\0items\";a:0:{}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1795606297),
('velorion-hub-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:87:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"view products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:15:\"create products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:13:\"edit products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:15:\"delete products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:15:\"view categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:17:\"create categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:15:\"edit categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:17:\"delete categories\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:11:\"view brands\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:13:\"create brands\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:11:\"edit brands\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:13:\"delete brands\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:9:\"view tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:11:\"create tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:9:\"edit tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:11:\"delete tags\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:10:\"view units\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:12:\"create units\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:10:\"edit units\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:12:\"delete units\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:15:\"view attributes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:17:\"create attributes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:15:\"edit attributes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:17:\"delete attributes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:15:\"view warranties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:17:\"create warranties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:15:\"edit warranties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:17:\"delete warranties\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:11:\"view orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:13:\"create orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:11:\"edit orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:13:\"delete orders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:14:\"view customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:16:\"create customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:14:\"edit customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:16:\"delete customers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:11:\"view stores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:13:\"create stores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:11:\"edit stores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:13:\"delete stores\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:40;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:14:\"view employees\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:41;a:4:{s:1:\"a\";i:42;s:1:\"b\";s:16:\"create employees\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:42;a:4:{s:1:\"a\";i:43;s:1:\"b\";s:14:\"edit employees\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:43;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:16:\"delete employees\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:44;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:12:\"view tickets\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:45;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:14:\"create tickets\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:46;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:12:\"edit tickets\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:47;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:14:\"delete tickets\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:48;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:10:\"view blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:49;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:12:\"create blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:50;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:10:\"edit blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:51;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:12:\"delete blogs\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:52;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:10:\"view users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:53;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:12:\"create users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:54;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:10:\"edit users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:55;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:12:\"delete users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:56;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:10:\"view roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:57;a:4:{s:1:\"a\";i:58;s:1:\"b\";s:12:\"create roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:58;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:10:\"edit roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:59;a:4:{s:1:\"a\";i:60;s:1:\"b\";s:12:\"delete roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:60;a:4:{s:1:\"a\";i:61;s:1:\"b\";s:14:\"view dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:61;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:21:\"view expired products\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:62;a:4:{s:1:\"a\";i:63;s:1:\"b\";s:15:\"view low stocks\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:63;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:16:\"view label print\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:64;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:21:\"view sale requisition\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:65;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:17:\"view sale approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:66;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:17:\"view stock manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:67;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:22:\"view stock adjustments\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:68;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:20:\"view stock transfers\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:69;a:4:{s:1:\"a\";i:70;s:1:\"b\";s:12:\"view sliders\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:70;a:4:{s:1:\"a\";i:71;s:1:\"b\";s:12:\"view banners\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:71;a:4:{s:1:\"a\";i:72;s:1:\"b\";s:10:\"view pages\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:72;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:8:\"view seo\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:73;a:4:{s:1:\"a\";i:74;s:1:\"b\";s:13:\"view settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:74;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:21:\"view settings website\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:75;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:20:\"view settings system\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:76;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:23:\"view settings financial\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:77;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:19:\"view settings other\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:78;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:18:\"view developer api\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:79;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:12:\"comming soon\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:80;a:4:{s:1:\"a\";i:81;s:1:\"b\";s:20:\"view parcel handling\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:81;a:4:{s:1:\"a\";i:82;s:1:\"b\";s:20:\"view return received\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:82;a:4:{s:1:\"a\";i:83;s:1:\"b\";s:12:\"view damages\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:83;a:4:{s:1:\"a\";i:84;s:1:\"b\";s:21:\"view shipping classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:84;a:4:{s:1:\"a\";i:85;s:1:\"b\";s:23:\"create shipping classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:85;a:4:{s:1:\"a\";i:86;s:1:\"b\";s:21:\"edit shipping classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:86;a:4:{s:1:\"a\";i:87;s:1:\"b\";s:23:\"delete shipping classes\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:3:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:10:\"superadmin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:8:\"employee\";s:1:\"c\";s:3:\"web\";}}}', 1795088448);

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`store_ids`)),
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_menu` tinyint(1) NOT NULL DEFAULT 0,
  `is_home` tinyint(1) NOT NULL DEFAULT 0,
  `is_section` tinyint(1) NOT NULL DEFAULT 0,
  `is_footer` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `store_ids`, `parent_id`, `name`, `slug`, `image`, `status`, `is_menu`, `is_home`, `is_section`, `is_footer`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 'Electronics', 'electronics', 'electronics.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(2, NULL, NULL, 'Fashion', 'fashion', 'fashion.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(3, NULL, NULL, 'Home & Kitchen', 'home-kitchen', 'home-kitchen.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(4, NULL, NULL, 'Beauty & Personal Care', 'beauty-personal-care', 'beauty.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(5, NULL, NULL, 'Sports & Outdoors', 'sports-outdoors', 'sports.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(6, NULL, NULL, 'Automotive', 'automotive', 'automotive.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(7, NULL, NULL, 'Books & Stationery', 'books-stationery', 'books.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(8, NULL, NULL, 'Toys & Games', 'toys-games', 'toys.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(9, NULL, NULL, 'Health & Wellness', 'health-wellness', 'health.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(10, '[1]', NULL, 'Groceries', 'groceries', 'groceries.jpg', 1, 0, 0, 0, 0, NULL, '2026-11-18 05:16:35'),
(11, NULL, 1, 'Mobile Phones', 'mobile-phones', 'mobiles.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(12, NULL, 1, 'Laptops', 'laptops', 'laptops.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(13, NULL, 2, 'Men Clothing', 'men-clothing', 'men-clothing.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(14, NULL, 2, 'Women Clothing', 'women-clothing', 'women-clothing.jpg', 1, 0, 0, 0, 0, NULL, NULL),
(15, '[1]', 3, 'Kitchen Appliances', 'kitchen-appliances', 'kitchen-appliances.jpg', 1, 0, 0, 0, 0, NULL, '2026-11-18 05:27:26');

-- --------------------------------------------------------

--
-- Table structure for table `couriers`
--

CREATE TABLE `couriers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `couriers`
--

INSERT INTO `couriers` (`id`, `name`, `slug`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Pathao', 'pathao', 1, '2026-11-16 05:15:38', '2026-11-17 04:25:04'),
(2, 'Steadfast', 'steadfast', 1, '2026-11-18 00:03:12', '2026-11-18 00:03:12'),
(3, 'CarryBee', 'carrybee', 1, '2026-11-18 00:05:27', '2026-11-18 00:05:27');

-- --------------------------------------------------------

--
-- Table structure for table `courier_settings`
--

CREATE TABLE `courier_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `courier_id` bigint(20) UNSIGNED NOT NULL,
  `store_code` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `api_key` text DEFAULT NULL,
  `secret_key` text DEFAULT NULL,
  `access_token` text DEFAULT NULL,
  `refresh_token` text DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `client_secret` varchar(255) DEFAULT NULL,
  `client_context` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courier_settings`
--

INSERT INTO `courier_settings` (`id`, `store_id`, `courier_id`, `store_code`, `phone`, `email`, `password`, `api_key`, `secret_key`, `access_token`, `refresh_token`, `client_id`, `client_secret`, `client_context`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '52', '01909302126', 'motiur.cmt@gmail.com', 'admin12345', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '2026-11-17 23:36:57', '2026-11-17 23:40:09');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `balance` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `balance`, `status`, `created_at`, `updated_at`) VALUES
(3, 'John Doe', NULL, '01712345678', 'Mirpur, Dhaka', 0.00, 1, '2026-11-18 05:00:45', '2026-11-18 05:00:45');

-- --------------------------------------------------------

--
-- Table structure for table `customer_stores`
--

CREATE TABLE `customer_stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `damages`
--

CREATE TABLE `damages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `quantity` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `handovers`
--

CREATE TABLE `handovers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_temp` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `home_slides`
--

CREATE TABLE `home_slides` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `desktop_image` varchar(255) DEFAULT NULL,
  `mobile_image` varchar(255) DEFAULT NULL,
  `offer_text` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_slides`
--

INSERT INTO `home_slides` (`id`, `desktop_image`, `mobile_image`, `offer_text`, `title`, `details`, `button_text`, `button_url`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'uploads/home-slides/desktop/vhc-6a33ef6890bf3_6af97d287f36b.webp', 'uploads/home-slides/mobile/vhph-6a33efd5afaba_6af97d28b4e1c.webp', NULL, NULL, NULL, NULL, NULL, 0, 1, '2026-11-15 03:36:41', '2026-11-15 03:36:41');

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
-- Table structure for table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `path` varchar(255) NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('image','video','document') NOT NULL DEFAULT 'image',
  `alt_text` varchar(255) DEFAULT NULL,
  `size` int(11) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `user_id` bigint(20) UNSIGNED NOT NULL,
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
(4, '0001_01_01_000003_create_permission_tables', 1),
(5, '2025_01_11_000001_create_settings_table', 1),
(6, '2025_01_11_000002_create_seos_table', 1),
(7, '2025_01_11_000003_create_pages_table', 1),
(8, '2025_01_11_000004_create_page_sections_table', 1),
(9, '2025_08_26_060807_create_tags_table', 1),
(10, '2025_08_26_060808_create_categories_table', 1),
(11, '2025_08_26_060809_create_brands_table', 1),
(12, '2025_08_26_060810_create_stores_table', 1),
(13, '2025_08_26_060811_create_units_table', 1),
(14, '2025_08_26_060812_create_warranties_table', 1),
(15, '2025_08_26_060813_create_couriers_table', 1),
(16, '2025_08_26_060814_create_courier_settings_table', 1),
(17, '2025_08_27_085848_media_table', 1),
(18, '2025_09_12_234919_create_blog_posts_table', 1),
(19, '2025_09_12_234920_create_blog_comments_table', 1),
(20, '2025_09_12_235117_create_blog_post_tags_table', 1),
(21, '2025_10_23_084214_create_attributes_table', 1),
(22, '2025_10_23_084233_create_attribute_items_table', 1),
(23, '2025_10_24_133912_create_shipping_classes_table', 1),
(24, '2025_10_26_060120_create_products_table', 1),
(25, '2025_10_26_060121_create_product_variants_table', 1),
(26, '2025_10_26_060123_create_product_variant_items_table', 1),
(27, '2025_10_26_060124_create_product_stores_table', 1),
(28, '2025_10_26_060227_create_product_discounts_table', 1),
(29, '2025_10_26_061047_create_product_shippings_table', 1),
(30, '2025_12_09_155826_create_orders_table', 1),
(31, '2025_12_09_155833_create_order_items_table', 1),
(32, '2025_12_25_154636_create_stock_transfers_table', 1),
(33, '2026_01_15_163557_create_service_tickets_table', 1),
(34, '2026_01_15_163634_create_service_ticket_products_table', 1),
(35, '2026_02_02_185626_create_product_reviews_table', 1),
(36, '2026_05_07_000001_create_home_slides_table', 1),
(37, '2026_05_07_000002_create_promotion_banners_table', 1),
(38, '2026_06_16_000001_create_search_terms_table', 1),
(39, '2026_06_18_000001_create_suppliers_table', 1),
(40, '2026_06_18_000002_create_customers_table', 1),
(41, '2026_06_18_000003_create_handovers_table', 1),
(42, '2026_06_18_000004_create_return_receiveds_table', 1),
(43, '2026_06_18_000005_create_damages_table', 1),
(44, '2026_06_18_000006_create_abandoned_carts_table', 1),
(45, '2026_06_18_000008_create_purchases_and_items_tables', 1),
(46, '2026_06_24_000002_create_order_histories_table', 1),
(47, '2026_11_16_000001_create_product_tags_table', 2),
(48, '2026_11_18_000001_add_store_ids_to_categories_table', 3),
(49, '2026_11_18_000002_add_store_id_to_product_reviews_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `is_requisition` tinyint(1) NOT NULL DEFAULT 0,
  `invoice_no` varchar(30) NOT NULL,
  `source` varchar(20) NOT NULL DEFAULT 'web',
  `customer_name` varchar(255) DEFAULT NULL,
  `customer_phone` varchar(255) DEFAULT NULL,
  `customer_address` text DEFAULT NULL,
  `customer_activity` text DEFAULT NULL,
  `sub_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `due` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_method` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=cash,1=card,2=mobile_banking,3=cod,4=bank',
  `payment_status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=pending,1=partial,2=paid,3=cancelled',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=pending,1=confirmed,2=hold,3=cancelled,4=delivered',
  `notes` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `courier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `consignment_id` varchar(50) DEFAULT NULL,
  `tracking_code` varchar(50) DEFAULT NULL,
  `tracking_url` varchar(255) DEFAULT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `is_requisition`, `invoice_no`, `source`, `customer_name`, `customer_phone`, `customer_address`, `customer_activity`, `sub_total`, `shipping_cost`, `discount`, `total`, `paid`, `due`, `payment_method`, `payment_status`, `status`, `notes`, `remarks`, `courier_id`, `consignment_id`, `tracking_code`, `tracking_url`, `store_id`, `customer_id`, `assigned_to`, `created_at`, `updated_at`) VALUES
(1, 0, 'INV-6AFC1A3E58000', 'web', 'Admin User', '01909302126', 'Mirpur 10, Dhaka, Bangladesh', NULL, 2589.00, 0.00, 0.00, 2589.00, 0.00, 2589.00, 3, 0, 0, 'test', NULL, NULL, NULL, NULL, NULL, NULL, 2, NULL, '2026-11-17 03:11:26', '2026-11-17 03:11:26'),
(3, 0, 'ST88826111858VS', 'api', 'John Doe', '01712345678', 'Mirpur, Dhaka', NULL, 1000.00, 60.00, 0.00, 1060.00, 0.00, 1060.00, 3, 0, 0, 'Deliver in afternoon', NULL, NULL, NULL, NULL, NULL, 1, NULL, 3, '2026-11-18 05:00:45', '2026-11-18 05:00:45'),
(4, 0, 'ST888261118YMJI', 'api', 'John Doe', '01712345678', 'Mirpur, Dhaka', NULL, 1000.00, 60.00, 0.00, 1060.00, 0.00, 1060.00, 3, 0, 0, 'Deliver in afternoon', NULL, NULL, NULL, NULL, NULL, 1, NULL, 3, '2026-11-18 05:03:28', '2026-11-18 05:03:28');

-- --------------------------------------------------------

--
-- Table structure for table `order_histories`
--

CREATE TABLE `order_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `old_status` tinyint(4) DEFAULT NULL,
  `new_status` tinyint(4) DEFAULT NULL,
  `changes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`changes`)),
  `reason` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_histories`
--

INSERT INTO `order_histories` (`id`, `order_id`, `user_id`, `action`, `old_status`, `new_status`, `changes`, `reason`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'created', NULL, 0, NULL, 'Order placed/created', NULL, NULL),
(3, 3, NULL, 'created', NULL, 0, NULL, 'Order placed/created', NULL, NULL),
(4, 3, NULL, 'updated', 0, 0, '{\"assigned_to\":{\"old\":null,\"new\":3}}', 'Order details updated', NULL, NULL),
(5, 4, NULL, 'created', NULL, 0, NULL, 'Order placed/created', NULL, NULL),
(6, 4, NULL, 'updated', 0, 0, '{\"assigned_to\":{\"old\":null,\"new\":3}}', 'Order details updated', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `purchase_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `attributes` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attributes`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `sku`, `quantity`, `purchase_price`, `sale_price`, `attributes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Rem aut blanditiis e', 3, 0.00, 863.00, '{\"product_id\":1,\"variant_id\":null,\"variant_key\":null,\"variant_attributes\":[],\"variant_label\":null}', '2026-11-17 03:11:26', '2026-11-17 03:11:26'),
(3, 3, 1, 'TEST-SKU-001', 2, 603.00, 500.00, '[\"1\",\"2\"]', '2026-11-18 05:00:45', '2026-11-18 05:00:45'),
(4, 4, 1, 'TEST-SKU-001', 2, 603.00, 500.00, '[\"1\",\"2\"]', '2026-11-18 05:03:28', '2026-11-18 05:03:28');

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` longtext DEFAULT NULL,
  `layout` varchar(255) NOT NULL DEFAULT 'default',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `title`, `slug`, `content`, `layout`, `status`, `order`, `created_at`, `updated_at`) VALUES
(1, 'Home Page', 'home', 'This is the home page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(2, 'About Us', 'about-us', 'This is the about us page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(3, 'Contact Us', 'contacts', 'This is the contact us page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(4, 'Shop', 'shop', 'This is the shop page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(5, 'Catalog', 'catalog', 'This is the catalog page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(6, 'Blog', 'blog', 'This is the blog page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(7, 'Cart', 'cart', 'This is the cart page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(8, 'Checkout', 'checkout', 'This is the checkout page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(9, 'Wishlist', 'wishlist', 'This is the wishlist page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(10, 'Compare', 'compare', 'This is the compare page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(11, 'FAQ', 'faq', 'This is the FAQ page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(12, 'Track Order', 'track-order', 'This is the track order page content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(13, 'Privacy Policy', 'privacy-policy', 'This is the privacy policy content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(14, 'Return Policy', 'return-policy', 'This is the return policy content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(15, 'Terms & Conditions', 'terms-conditions', 'This is the terms and conditions content.', 'default', 1, 0, '2026-11-15 03:29:46', '2026-11-15 03:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `page_sections`
--

CREATE TABLE `page_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `settings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`settings`)),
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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view products', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(2, 'create products', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(3, 'edit products', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(4, 'delete products', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(5, 'view categories', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(6, 'create categories', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(7, 'edit categories', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(8, 'delete categories', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(9, 'view brands', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(10, 'create brands', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(11, 'edit brands', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(12, 'delete brands', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(13, 'view tags', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(14, 'create tags', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(15, 'edit tags', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(16, 'delete tags', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(17, 'view units', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(18, 'create units', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(19, 'edit units', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(20, 'delete units', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(21, 'view attributes', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(22, 'create attributes', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(23, 'edit attributes', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(24, 'delete attributes', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(25, 'view warranties', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(26, 'create warranties', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(27, 'edit warranties', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(28, 'delete warranties', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(29, 'view orders', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(30, 'create orders', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(31, 'edit orders', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(32, 'delete orders', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(33, 'view customers', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(34, 'create customers', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(35, 'edit customers', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(36, 'delete customers', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(37, 'view stores', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(38, 'create stores', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(39, 'edit stores', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(40, 'delete stores', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(41, 'view employees', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(42, 'create employees', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(43, 'edit employees', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(44, 'delete employees', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(45, 'view tickets', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(46, 'create tickets', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(47, 'edit tickets', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(48, 'delete tickets', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(49, 'view blogs', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(50, 'create blogs', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(51, 'edit blogs', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(52, 'delete blogs', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(53, 'view users', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(54, 'create users', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(55, 'edit users', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(56, 'delete users', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(57, 'view roles', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(58, 'create roles', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(59, 'edit roles', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(60, 'delete roles', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(61, 'view dashboard', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(62, 'view expired products', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(63, 'view low stocks', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(64, 'view label print', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(65, 'view sale requisition', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(66, 'view sale approve', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(67, 'view stock manage', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(68, 'view stock adjustments', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(69, 'view stock transfers', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(70, 'view sliders', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(71, 'view banners', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(72, 'view pages', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(73, 'view seo', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(74, 'view settings', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(75, 'view settings website', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(76, 'view settings system', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(77, 'view settings financial', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(78, 'view settings other', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(79, 'view developer api', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(80, 'comming soon', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(81, 'view parcel handling', 'web', '2026-11-18 03:11:13', '2026-11-18 03:11:13'),
(82, 'view return received', 'web', '2026-11-18 03:11:13', '2026-11-18 03:11:13'),
(83, 'view damages', 'web', '2026-11-18 03:11:13', '2026-11-18 03:11:13'),
(84, 'view shipping classes', 'web', '2026-11-18 03:13:05', '2026-11-18 03:13:05'),
(85, 'create shipping classes', 'web', '2026-11-18 03:13:05', '2026-11-18 03:13:05'),
(86, 'edit shipping classes', 'web', '2026-11-18 03:13:05', '2026-11-18 03:13:05'),
(87, 'delete shipping classes', 'web', '2026-11-18 03:13:05', '2026-11-18 03:13:05');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `specification` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specification`)),
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `regular_price` decimal(10,2) DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `hover_image` varchar(255) DEFAULT NULL,
  `stock_status` enum('quantity','in_stock','out_of_stock','upcoming') NOT NULL DEFAULT 'quantity',
  `total_stock` int(11) NOT NULL DEFAULT 0,
  `stock_out` int(11) NOT NULL DEFAULT 1,
  `alert_quantity` int(11) DEFAULT NULL,
  `warranty_id` bigint(20) UNSIGNED DEFAULT NULL,
  `unit_id` bigint(20) UNSIGNED DEFAULT NULL,
  `manufacturer` varchar(255) DEFAULT NULL,
  `manufacturer_date` date DEFAULT NULL,
  `expire_date` date DEFAULT NULL,
  `product_type` enum('sale','hot','regular','trending') NOT NULL DEFAULT 'regular',
  `visibility` enum('public','private','schedule') NOT NULL DEFAULT 'public',
  `published_at` timestamp NULL DEFAULT NULL,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `has_variant` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `sku`, `description`, `specification`, `category_id`, `brand_id`, `sale_price`, `regular_price`, `purchase_price`, `main_image`, `hover_image`, `stock_status`, `total_stock`, `stock_out`, `alert_quantity`, `warranty_id`, `unit_id`, `manufacturer`, `manufacturer_date`, `expire_date`, `product_type`, `visibility`, `published_at`, `views`, `has_variant`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Lucius Hensley', 'lucius-hensley', 'Rem aut blanditiis e', NULL, NULL, 5, NULL, 863.00, 1000.00, 603.00, 'uploads/products/main/bra-2-6a33ea53c5138_6af97dc36e13f.webp', NULL, 'quantity', 1, 1, 396, NULL, 8, NULL, NULL, NULL, 'sale', 'private', NULL, 0, 0, 1, '2026-11-15 03:39:15', '2026-11-18 03:56:18'),
(2, 'Linda Knight', 'linda-knight', 'sdfsf', NULL, NULL, 15, NULL, 847.00, 603.00, 790.00, 'uploads/products/main/fr-01-6a33e800df07d_6af97de6d3712.webp', NULL, 'upcoming', 1, 1, 33, NULL, 1, NULL, NULL, NULL, 'sale', 'public', '2026-11-19 08:54:00', 0, 1, 1, '2026-11-15 03:39:51', '2026-11-18 03:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_discounts`
--

CREATE TABLE `product_discounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `discount_type` enum('percentage','flat') DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_discounts`
--

INSERT INTO `product_discounts` (`id`, `product_id`, `discount_type`, `amount`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, NULL, 0, '2026-11-15 03:39:15', '2026-11-18 03:56:18'),
(2, 2, NULL, NULL, NULL, NULL, 0, '2026-11-15 03:39:51', '2026-11-18 03:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE `product_reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `store_id`, `product_id`, `user_id`, `name`, `email`, `rating`, `comment`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'Happy Customer', 'customer@example.com', 5, 'Excellent quality and fast delivery!', 1, '2026-11-18 05:00:46', '2026-11-18 05:00:46'),
(2, 1, 1, NULL, 'Happy Customer', 'customer@example.com', 5, 'Excellent quality and fast delivery!', 1, '2026-11-18 05:03:28', '2026-11-18 05:03:28');

-- --------------------------------------------------------

--
-- Table structure for table `product_shippings`
--

CREATE TABLE `product_shippings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `weight` decimal(8,2) DEFAULT NULL,
  `length` decimal(8,2) DEFAULT NULL,
  `width` decimal(8,2) DEFAULT NULL,
  `height` decimal(8,2) DEFAULT NULL,
  `shipping_class_id` bigint(20) UNSIGNED DEFAULT NULL,
  `inside_city_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `outside_city_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `free_shipping` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_shippings`
--

INSERT INTO `product_shippings` (`id`, `product_id`, `weight`, `length`, `width`, `height`, `shipping_class_id`, `inside_city_rate`, `outside_city_rate`, `free_shipping`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, NULL, NULL, 1, 60.00, 120.00, 0, '2026-11-15 03:39:15', '2026-11-18 03:56:18'),
(2, 2, NULL, NULL, NULL, NULL, 3, 150.00, 300.00, 1, '2026-11-15 03:39:51', '2026-11-18 03:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `product_stores`
--

CREATE TABLE `product_stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `alert_quantity` int(11) NOT NULL DEFAULT 5,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_stores`
--

INSERT INTO `product_stores` (`id`, `product_id`, `store_id`, `quantity`, `alert_quantity`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 0, 5, '2026-11-18 04:40:21', '2026-11-18 04:40:21');

-- --------------------------------------------------------

--
-- Table structure for table `product_tags`
--

CREATE TABLE `product_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `variant_sku` varchar(255) NOT NULL,
  `variant_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `purchase_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `variant_stock` int(11) NOT NULL DEFAULT 0,
  `attribute_item_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attribute_item_ids`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `variant_sku`, `variant_price`, `purchase_cost`, `variant_stock`, `attribute_item_ids`, `created_at`, `updated_at`) VALUES
(2, 2, 'sdfsf-cayn', 847.00, 790.00, 1, '[18]', '2026-11-18 02:54:38', '2026-11-18 02:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `product_variant_items`
--

CREATE TABLE `product_variant_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_id` bigint(20) UNSIGNED NOT NULL,
  `attribute_item_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variant_items`
--

INSERT INTO `product_variant_items` (`id`, `product_variant_id`, `attribute_id`, `attribute_item_id`, `image`, `created_at`, `updated_at`) VALUES
(2, 2, 1, 18, 'uploads/variant/screenshot-5_6afd67cec1a7b.webp', '2026-11-18 02:54:38', '2026-11-18 02:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `promotion_banners`
--

CREATE TABLE `promotion_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `store_id` bigint(20) UNSIGNED DEFAULT 1,
  `memo_number` varchar(255) DEFAULT NULL,
  `purchase_date` date NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=Ordered/Pending, 1=Received/Completed, 2=Partial Receive',
  `sub_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax` decimal(12,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `due_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `supplier_id`, `store_id`, `memo_number`, `purchase_date`, `status`, `sub_total`, `discount`, `tax`, `grand_total`, `paid_amount`, `due_amount`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '556454', '2026-11-17', 1, 1393.00, 0.00, 0.00, 1393.00, 0.00, 1393.00, 'Test', '2026-11-17 02:48:12', '2026-11-17 02:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_items`
--

CREATE TABLE `purchase_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(255) NOT NULL,
  `ordered_qty` int(11) NOT NULL DEFAULT 0,
  `received_qty` int(11) NOT NULL DEFAULT 0,
  `purchase_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `purchase_items`
--

INSERT INTO `purchase_items` (`id`, `purchase_id`, `product_id`, `sku`, `ordered_qty`, `received_qty`, `purchase_cost`, `sale_price`, `total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Rem aut blanditiis e', 1, 1, 603.00, 863.00, 603.00, '2026-11-17 02:48:12', '2026-11-17 02:48:12'),
(2, 1, 2, 'Nesciunt aspernatur', 1, 1, 790.00, 847.00, 790.00, '2026-11-17 02:48:12', '2026-11-17 02:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_payments`
--

CREATE TABLE `purchase_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `payment_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `return_receiveds`
--

CREATE TABLE `return_receiveds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_temp` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(2, 'admin', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(3, 'employee', 'web', '2026-11-15 03:29:45', '2026-11-15 03:29:45');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(2, 2),
(3, 1),
(3, 2),
(4, 1),
(4, 2),
(5, 1),
(5, 2),
(6, 1),
(6, 2),
(7, 1),
(7, 2),
(8, 1),
(8, 2),
(9, 1),
(9, 2),
(10, 1),
(10, 2),
(11, 1),
(11, 2),
(12, 1),
(12, 2),
(13, 1),
(13, 2),
(14, 1),
(14, 2),
(15, 1),
(15, 2),
(16, 1),
(16, 2),
(17, 1),
(17, 2),
(18, 1),
(18, 2),
(19, 1),
(19, 2),
(20, 1),
(20, 2),
(21, 1),
(21, 2),
(22, 1),
(22, 2),
(23, 1),
(23, 2),
(24, 1),
(24, 2),
(25, 1),
(25, 2),
(26, 1),
(26, 2),
(27, 1),
(27, 2),
(28, 1),
(28, 2),
(29, 1),
(29, 2),
(30, 1),
(30, 2),
(31, 1),
(31, 2),
(32, 1),
(32, 2),
(33, 1),
(33, 2),
(34, 1),
(34, 2),
(35, 1),
(35, 2),
(36, 1),
(36, 2),
(37, 1),
(37, 2),
(38, 1),
(38, 2),
(39, 1),
(39, 2),
(40, 1),
(40, 2),
(41, 1),
(41, 2),
(42, 1),
(42, 2),
(43, 1),
(43, 2),
(44, 1),
(44, 2),
(45, 1),
(45, 2),
(46, 1),
(46, 2),
(47, 1),
(47, 2),
(48, 1),
(48, 2),
(49, 1),
(49, 2),
(50, 1),
(50, 2),
(51, 1),
(51, 2),
(52, 1),
(52, 2),
(53, 1),
(53, 2),
(54, 1),
(54, 2),
(55, 1),
(55, 2),
(56, 1),
(56, 2),
(57, 1),
(57, 2),
(58, 1),
(58, 2),
(59, 1),
(59, 2),
(60, 1),
(60, 2),
(61, 1),
(61, 2),
(61, 3),
(62, 1),
(62, 2),
(63, 1),
(63, 2),
(64, 1),
(64, 2),
(65, 1),
(65, 2),
(65, 3),
(66, 1),
(66, 2),
(67, 1),
(67, 2),
(68, 1),
(68, 2),
(69, 1),
(69, 2),
(70, 1),
(70, 2),
(71, 1),
(71, 2),
(72, 1),
(72, 2),
(73, 1),
(73, 2),
(74, 1),
(74, 2),
(75, 1),
(75, 2),
(76, 1),
(76, 2),
(77, 1),
(77, 2),
(78, 1),
(78, 2),
(79, 1),
(79, 2),
(80, 1),
(80, 2),
(81, 1),
(81, 2),
(82, 1),
(82, 2),
(83, 1),
(83, 2),
(84, 1),
(84, 2),
(85, 1),
(85, 2),
(86, 1),
(86, 2),
(87, 1),
(87, 2);

-- --------------------------------------------------------

--
-- Table structure for table `search_terms`
--

CREATE TABLE `search_terms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `term` varchar(255) NOT NULL,
  `hits` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_searched_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seos`
--

CREATE TABLE `seos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `canonical_url` varchar(255) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `twitter_card` varchar(255) DEFAULT NULL,
  `robots` varchar(255) NOT NULL DEFAULT 'index, follow',
  `seoable_type` varchar(255) NOT NULL,
  `seoable_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seos`
--

INSERT INTO `seos` (`id`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `twitter_card`, `robots`, `seoable_type`, `seoable_id`, `created_at`, `updated_at`) VALUES
(1, 'Home Page - Velorion Hub', 'Description for Home Page', 'home page, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 1, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(2, 'About Us - Velorion Hub', 'Description for About Us', 'about us, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 2, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(3, 'Contact Us - Velorion Hub', 'Description for Contact Us', 'contact us, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 3, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(4, 'Shop - Velorion Hub', 'Description for Shop', 'shop, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 4, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(5, 'Catalog - Velorion Hub', 'Description for Catalog', 'catalog, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 5, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(6, 'Blog - Velorion Hub', 'Description for Blog', 'blog, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 6, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(7, 'Cart - Velorion Hub', 'Description for Cart', 'cart, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 7, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(8, 'Checkout - Velorion Hub', 'Description for Checkout', 'checkout, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 8, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(9, 'Wishlist - Velorion Hub', 'Description for Wishlist', 'wishlist, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 9, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(10, 'Compare - Velorion Hub', 'Description for Compare', 'compare, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 10, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(11, 'FAQ - Velorion Hub', 'Description for FAQ', 'faq, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 11, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(12, 'Track Order - Velorion Hub', 'Description for Track Order', 'track order, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 12, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(13, 'Privacy Policy - Velorion Hub', 'Description for Privacy Policy', 'privacy policy, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 13, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(14, 'Return Policy - Velorion Hub', 'Description for Return Policy', 'return policy, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 14, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(15, 'Terms & Conditions - Velorion Hub', 'Description for Terms & Conditions', 'terms & conditions, keyword1, keyword2', NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Page', 15, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(16, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Product', 2, '2026-11-18 02:41:38', '2026-11-18 03:01:29'),
(17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'index, follow', 'App\\Models\\Product', 1, '2026-11-18 03:56:11', '2026-11-18 03:56:18');

-- --------------------------------------------------------

--
-- Table structure for table `service_tickets`
--

CREATE TABLE `service_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_address` text NOT NULL,
  `customer_notes` text DEFAULT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `assignment_notes` text DEFAULT NULL,
  `technician_notes` text DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `status` enum('requested','assigned','inspected','approved','completed','rejected','cancelled') NOT NULL DEFAULT 'requested',
  `requested_by` bigint(20) UNSIGNED NOT NULL,
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `visit_time` varchar(255) DEFAULT NULL,
  `estimated_hours` decimal(4,2) DEFAULT NULL,
  `required_tools` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_ticket_products`
--

CREATE TABLE `service_ticket_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_ticket_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
('jZIiUXsfQCdRzpicmRJTUXFw9kDhkPYHUpUNxnCz', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiR08wbnJBb3hYSlExRWt5SzMzU20wb2RkN252RFFXZ29BMjZUQVJWTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTE6Imh0dHA6Ly9sb2NhbGhvc3Qvc3ZlMi4wL3B1YmxpYy9zdG9yZXMvMS9tYXJrZXRwbGFjZSI7czo1OiJyb3V0ZSI7czoxODoic3RvcmVzLm1hcmtldHBsYWNlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1795002375);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `logo_dark` varchar(255) DEFAULT NULL,
  `logo_light` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `phone2` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `alert_email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `map_url` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `copyright_text` text DEFAULT NULL,
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `currency_rates` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`currency_rates`)),
  `currency_symbols` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`currency_symbols`)),
  `shipping_inside` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_outside` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_active` tinyint(1) NOT NULL DEFAULT 0,
  `fb_pixel` text DEFAULT NULL,
  `gtm_head` text DEFAULT NULL,
  `gtm_body` text DEFAULT NULL,
  `is_loading` tinyint(1) NOT NULL DEFAULT 1,
  `is_slider` tinyint(1) NOT NULL DEFAULT 0,
  `active_theme` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `company_name`, `logo`, `logo_dark`, `logo_light`, `favicon`, `phone`, `phone2`, `email`, `email2`, `alert_email`, `address`, `map_url`, `description`, `copyright_text`, `social_links`, `currency_rates`, `currency_symbols`, `shipping_inside`, `shipping_outside`, `shipping_active`, `fb_pixel`, `gtm_head`, `gtm_body`, `is_loading`, `is_slider`, `active_theme`, `created_at`, `updated_at`) VALUES
(1, 'Sky Tech Solve', 'uploads/setting/1794735119_1781274180_logo-dark.png', 'uploads/setting/1794735119_1781291785_logo-dark.png', 'uploads/setting/1794735119_1781291785_logo-light.png', 'uploads/setting/1794735119_1781194771_favicon.png', '01909302126', NULL, 'motiur.cmt@gmail.com', 'motiur.cmt@gmail.com', 'motiur.cmt@gmail.com', 'Mirpur 10, Dhaka, Bangladesh', NULL, 'Test', NULL, '[]', '{\"BDT\": 1, \"USD\": 0.012, \"EUR\": 0.011, \"GBP\": 0.0098}', '{\"BDT\": \"৳\", \"USD\": \"$\", \"EUR\": \"€\", \"GBP\": \"£\"}', 0.00, 0.00, 0, NULL, NULL, NULL, 0, 1, 'theme1', '2026-11-15 03:31:59', '2026-11-17 05:10:40');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_classes`
--

CREATE TABLE `shipping_classes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `inside_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `outside_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_classes`
--

INSERT INTO `shipping_classes` (`id`, `name`, `description`, `inside_rate`, `outside_rate`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Lightweight', 'Items under 500g', 60.00, 120.00, 1, NULL, NULL),
(2, 'Standard', 'Normal size items', 80.00, 150.00, 1, NULL, NULL),
(3, 'Bulky / Heavy', 'Large or heavy items', 150.00, 300.00, 1, NULL, NULL),
(4, 'Fragile', 'Handle with care', 120.00, 250.00, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `stock_transfers`
--

CREATE TABLE `stock_transfers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `reference_no` varchar(255) NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `from_store_id` bigint(20) UNSIGNED NOT NULL,
  `to_store_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `note` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `requested_by` bigint(20) UNSIGNED NOT NULL,
  `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `store_type` varchar(50) DEFAULT 'Custom Ecommerce',
  `code` varchar(30) NOT NULL,
  `prefix` varchar(30) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=active,0=inactive',
  `fb_pixels` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`fb_pixels`)),
  `google_trackings` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`google_trackings`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `name`, `store_type`, `code`, `prefix`, `phone`, `owner_name`, `email`, `website`, `address`, `logo`, `status`, `fb_pixels`, `google_trackings`, `created_at`, `updated_at`) VALUES
(1, 'Stitchman', 'Custom Ecommerce', 'ST888', 'ST888', '01909302126', 'Motiur Rahman', 'motiur.cmt@gmail.com', 'https://stitchman.xyz', 'Mirpur 10, Dhaka, Bangladesh', NULL, 1, '[]', '[{\"tracking_id\":\"GTM-PDGW9227\",\"status\":\"1\"}]', '2026-11-16 00:06:01', '2026-11-18 05:46:12');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `email`, `phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Motiur Rahman', 'motiur.cmt@gmail.com', '01909302126', 1, '2026-11-17 02:47:46', '2026-11-17 02:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_transactions`
--

CREATE TABLE `supplier_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(20) NOT NULL COMMENT 'debit, credit',
  `amount` decimal(12,2) NOT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplier_transactions`
--

INSERT INTO `supplier_transactions` (`id`, `supplier_id`, `type`, `amount`, `reference_type`, `reference_id`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 'debit', 1000.00, NULL, NULL, 'Initial Balance', '2026-11-17 02:47:46', '2026-11-17 02:47:46'),
(2, 1, 'debit', 1393.00, 'App\\Models\\Purchase', 1, 'Purchase #1 - Test', '2026-11-17 02:48:12', '2026-11-17 02:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `short_name` varchar(10) DEFAULT NULL,
  `unit_type` enum('weight','volume','quantity','length') NOT NULL DEFAULT 'weight',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `short_name`, `unit_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Piece', 'pcs', 'quantity', 1, NULL, NULL),
(2, 'Box', 'box', 'quantity', 1, NULL, NULL),
(3, 'Dozen', 'dz', 'quantity', 1, NULL, NULL),
(4, 'Kilogram', 'kg', 'weight', 1, NULL, NULL),
(5, 'Gram', 'g', 'weight', 1, NULL, NULL),
(6, 'Ton', 'ton', 'weight', 1, NULL, NULL),
(7, 'Meter', 'm', 'length', 1, NULL, NULL),
(8, 'Centimeter', 'cm', 'length', 1, NULL, NULL),
(9, 'Liter', 'l', 'volume', 1, NULL, NULL),
(10, 'Milliliter', 'ml', 'volume', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `api_token` text DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `photo_path`, `api_token`, `is_admin`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super@gmail.com', NULL, NULL, '$2y$12$t9hPR/7DJDWe04e6weH0ROSTHe2/yoUWo.OY7UPOUyeuc07e3/Zp.', NULL, NULL, 0, 1, NULL, '2026-11-15 03:29:45', '2026-11-15 03:29:45'),
(2, 'Admin User', 'admin@gmail.com', NULL, NULL, '$2y$12$26vHQUFzHkopapNKB5AOROxCjIrf2p.3GDGQ/RnVWxf.2.EDn5VUe', NULL, NULL, 0, 1, NULL, '2026-11-15 03:29:46', '2026-11-15 03:29:46'),
(3, 'Employee User', 'employee@gmail.com', NULL, NULL, '$2y$12$imdOGhlSUpKkVeNS6qhF7.P28vgXI7P3QIbRUuCXIz9QueLIJZORm', NULL, NULL, 0, 1, NULL, '2026-11-15 03:29:46', '2026-11-15 03:29:46');

-- --------------------------------------------------------

--
-- Table structure for table `warranties`
--

CREATE TABLE `warranties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `period` enum('day','month','year') NOT NULL DEFAULT 'month',
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warranties`
--

INSERT INTO `warranties` (`id`, `name`, `duration`, `period`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'No Warranty', 0, 'day', 'Product has no warranty', 1, NULL, NULL),
(2, '7 Days Replacement Warranty', 7, 'day', '7 days replacement warranty', 1, NULL, NULL),
(3, '1 Month Service Warranty', 1, 'month', '1 month service warranty', 1, NULL, NULL),
(4, '6 Months Warranty', 6, 'month', '6 months manufacturer warranty', 1, NULL, NULL),
(5, '1 Year Warranty', 1, 'year', '1 year official warranty', 1, NULL, NULL),
(6, '2 Years Warranty', 2, 'year', '2 years extended warranty', 1, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abandoned_carts`
--
ALTER TABLE `abandoned_carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `abandoned_carts_store_id_foreign` (`store_id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attribute_items`
--
ALTER TABLE `attribute_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attribute_items_attribute_id_foreign` (`attribute_id`);

--
-- Indexes for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_comments_blog_post_id_foreign` (`blog_post_id`),
  ADD KEY `blog_comments_user_id_foreign` (`user_id`),
  ADD KEY `blog_comments_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  ADD KEY `blog_posts_category_id_foreign` (`category_id`),
  ADD KEY `blog_posts_author_id_index` (`author_id`),
  ADD KEY `blog_posts_title_index` (`title`);

--
-- Indexes for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blog_post_tags_blog_post_id_foreign` (`blog_post_id`),
  ADD KEY `blog_post_tags_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brands_slug_unique` (`slug`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`),
  ADD KEY `categories_parent_id_foreign` (`parent_id`);

--
-- Indexes for table `couriers`
--
ALTER TABLE `couriers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `couriers_slug_unique` (`slug`);

--
-- Indexes for table `courier_settings`
--
ALTER TABLE `courier_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_store_courier` (`store_id`,`courier_id`),
  ADD KEY `courier_settings_store_id_index` (`store_id`),
  ADD KEY `courier_settings_courier_id_index` (`courier_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_stores`
--
ALTER TABLE `customer_stores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_stores_customer_id_foreign` (`customer_id`),
  ADD KEY `customer_stores_store_id_foreign` (`store_id`);

--
-- Indexes for table `damages`
--
ALTER TABLE `damages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `damages_product_id_foreign` (`product_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `handovers`
--
ALTER TABLE `handovers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home_slides`
--
ALTER TABLE `home_slides`
  ADD PRIMARY KEY (`id`),
  ADD KEY `home_slides_status_sort_order_index` (`status`,`sort_order`);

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
-- Indexes for table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_user_id_foreign` (`user_id`),
  ADD KEY `media_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `media_type_sort_order_index` (`type`,`sort_order`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_invoice_no_unique` (`invoice_no`),
  ADD KEY `orders_courier_id_foreign` (`courier_id`),
  ADD KEY `orders_store_id_foreign` (`store_id`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_assigned_to_foreign` (`assigned_to`),
  ADD KEY `orders_source_index` (`source`),
  ADD KEY `orders_status_index` (`status`),
  ADD KEY `orders_consignment_id_index` (`consignment_id`),
  ADD KEY `orders_tracking_code_index` (`tracking_code`);

--
-- Indexes for table `order_histories`
--
ALTER TABLE `order_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_histories_order_id_foreign` (`order_id`),
  ADD KEY `order_histories_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pages_slug_unique` (`slug`);

--
-- Indexes for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_sections_page_id_foreign` (`page_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`),
  ADD KEY `products_brand_id_foreign` (`brand_id`),
  ADD KEY `products_warranty_id_foreign` (`warranty_id`),
  ADD KEY `products_unit_id_foreign` (`unit_id`),
  ADD KEY `products_sku_index` (`sku`),
  ADD KEY `products_category_id_status_index` (`category_id`,`status`),
  ADD KEY `products_product_type_status_index` (`product_type`,`status`),
  ADD KEY `products_visibility_published_at_index` (`visibility`,`published_at`);

--
-- Indexes for table `product_discounts`
--
ALTER TABLE `product_discounts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_discounts_product_id_foreign` (`product_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_reviews_product_id_foreign` (`product_id`),
  ADD KEY `product_reviews_store_id_foreign` (`store_id`);

--
-- Indexes for table `product_shippings`
--
ALTER TABLE `product_shippings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_shippings_product_id_unique` (`product_id`),
  ADD KEY `product_shippings_shipping_class_id_index` (`shipping_class_id`);

--
-- Indexes for table `product_stores`
--
ALTER TABLE `product_stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_stores_product_id_store_id_unique` (`product_id`,`store_id`),
  ADD KEY `product_stores_store_id_foreign` (`store_id`);

--
-- Indexes for table `product_tags`
--
ALTER TABLE `product_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_tags_product_id_tag_id_unique` (`product_id`,`tag_id`),
  ADD KEY `product_tags_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_variants_variant_sku_unique` (`variant_sku`),
  ADD KEY `product_variants_product_id_variant_sku_index` (`product_id`,`variant_sku`);

--
-- Indexes for table `product_variant_items`
--
ALTER TABLE `product_variant_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_variant_items_attribute_item_id_foreign` (`attribute_item_id`),
  ADD KEY `product_variant_items_attribute_id_attribute_item_id_index` (`attribute_id`,`attribute_item_id`),
  ADD KEY `product_variant_items_product_variant_id_index` (`product_variant_id`);

--
-- Indexes for table `promotion_banners`
--
ALTER TABLE `promotion_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `promotion_banners_status_sort_order_index` (`status`,`sort_order`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchases_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_items_purchase_id_foreign` (`purchase_id`),
  ADD KEY `purchase_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `purchase_payments`
--
ALTER TABLE `purchase_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_payments_purchase_id_foreign` (`purchase_id`);

--
-- Indexes for table `return_receiveds`
--
ALTER TABLE `return_receiveds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `search_terms`
--
ALTER TABLE `search_terms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `search_terms_term_unique` (`term`),
  ADD KEY `search_terms_last_searched_at_index` (`last_searched_at`);

--
-- Indexes for table `seos`
--
ALTER TABLE `seos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seos_seoable_type_seoable_id_index` (`seoable_type`,`seoable_id`);

--
-- Indexes for table `service_tickets`
--
ALTER TABLE `service_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_tickets_assigned_to_foreign` (`assigned_to`),
  ADD KEY `service_tickets_approved_by_foreign` (`approved_by`),
  ADD KEY `service_tickets_requested_by_foreign` (`requested_by`);

--
-- Indexes for table `service_ticket_products`
--
ALTER TABLE `service_ticket_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_ticket_products_service_ticket_id_foreign` (`service_ticket_id`),
  ADD KEY `service_ticket_products_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shipping_classes`
--
ALTER TABLE `shipping_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stock_transfers_reference_no_unique` (`reference_no`),
  ADD KEY `stock_transfers_product_id_foreign` (`product_id`),
  ADD KEY `stock_transfers_from_store_id_foreign` (`from_store_id`),
  ADD KEY `stock_transfers_to_store_id_foreign` (`to_store_id`),
  ADD KEY `stock_transfers_requested_by_foreign` (`requested_by`),
  ADD KEY `stock_transfers_approved_by_foreign` (`approved_by`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `stores_code_unique` (`code`),
  ADD KEY `stores_status_index` (`status`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_transactions`
--
ALTER TABLE `supplier_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `supplier_transactions_supplier_id_foreign` (`supplier_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_name_unique` (`name`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warranties`
--
ALTER TABLE `warranties`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abandoned_carts`
--
ALTER TABLE `abandoned_carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attribute_items`
--
ALTER TABLE `attribute_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `couriers`
--
ALTER TABLE `couriers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `courier_settings`
--
ALTER TABLE `courier_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customer_stores`
--
ALTER TABLE `customer_stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `damages`
--
ALTER TABLE `damages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `handovers`
--
ALTER TABLE `handovers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_slides`
--
ALTER TABLE `home_slides`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_histories`
--
ALTER TABLE `order_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `page_sections`
--
ALTER TABLE `page_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_discounts`
--
ALTER TABLE `product_discounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_shippings`
--
ALTER TABLE `product_shippings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_stores`
--
ALTER TABLE `product_stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_tags`
--
ALTER TABLE `product_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_variant_items`
--
ALTER TABLE `product_variant_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `promotion_banners`
--
ALTER TABLE `promotion_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchase_items`
--
ALTER TABLE `purchase_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `purchase_payments`
--
ALTER TABLE `purchase_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `return_receiveds`
--
ALTER TABLE `return_receiveds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `search_terms`
--
ALTER TABLE `search_terms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seos`
--
ALTER TABLE `seos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `service_tickets`
--
ALTER TABLE `service_tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_ticket_products`
--
ALTER TABLE `service_ticket_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shipping_classes`
--
ALTER TABLE `shipping_classes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `supplier_transactions`
--
ALTER TABLE `supplier_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `warranties`
--
ALTER TABLE `warranties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `abandoned_carts`
--
ALTER TABLE `abandoned_carts`
  ADD CONSTRAINT `abandoned_carts_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attribute_items`
--
ALTER TABLE `attribute_items`
  ADD CONSTRAINT `attribute_items_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_blog_post_id_foreign` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `blog_comments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_posts_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_post_tags`
--
ALTER TABLE `blog_post_tags`
  ADD CONSTRAINT `blog_post_tags_blog_post_id_foreign` FOREIGN KEY (`blog_post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_post_tags_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_stores`
--
ALTER TABLE `customer_stores`
  ADD CONSTRAINT `customer_stores_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_stores_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `damages`
--
ALTER TABLE `damages`
  ADD CONSTRAINT `damages_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_courier_id_foreign` FOREIGN KEY (`courier_id`) REFERENCES `couriers` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_histories`
--
ALTER TABLE `order_histories`
  ADD CONSTRAINT `order_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `page_sections`
--
ALTER TABLE `page_sections`
  ADD CONSTRAINT `page_sections_page_id_foreign` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `products_warranty_id_foreign` FOREIGN KEY (`warranty_id`) REFERENCES `warranties` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_discounts`
--
ALTER TABLE `product_discounts`
  ADD CONSTRAINT `product_discounts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_reviews`
--
ALTER TABLE `product_reviews`
  ADD CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_reviews_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_shippings`
--
ALTER TABLE `product_shippings`
  ADD CONSTRAINT `product_shippings_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_shippings_shipping_class_id_foreign` FOREIGN KEY (`shipping_class_id`) REFERENCES `shipping_classes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `product_stores`
--
ALTER TABLE `product_stores`
  ADD CONSTRAINT `product_stores_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_stores_store_id_foreign` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_tags`
--
ALTER TABLE `product_tags`
  ADD CONSTRAINT `product_tags_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_tags_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variant_items`
--
ALTER TABLE `product_variant_items`
  ADD CONSTRAINT `product_variant_items_attribute_id_foreign` FOREIGN KEY (`attribute_id`) REFERENCES `attributes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variant_items_attribute_item_id_foreign` FOREIGN KEY (`attribute_item_id`) REFERENCES `attribute_items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_variant_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_items`
--
ALTER TABLE `purchase_items`
  ADD CONSTRAINT `purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_payments`
--
ALTER TABLE `purchase_payments`
  ADD CONSTRAINT `purchase_payments_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_tickets`
--
ALTER TABLE `service_tickets`
  ADD CONSTRAINT `service_tickets_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `service_tickets_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `service_tickets_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `service_ticket_products`
--
ALTER TABLE `service_ticket_products`
  ADD CONSTRAINT `service_ticket_products_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `service_ticket_products_service_ticket_id_foreign` FOREIGN KEY (`service_ticket_id`) REFERENCES `service_tickets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_transfers`
--
ALTER TABLE `stock_transfers`
  ADD CONSTRAINT `stock_transfers_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stock_transfers_from_store_id_foreign` FOREIGN KEY (`from_store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_transfers_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_transfers_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `stock_transfers_to_store_id_foreign` FOREIGN KEY (`to_store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `supplier_transactions`
--
ALTER TABLE `supplier_transactions`
  ADD CONSTRAINT `supplier_transactions_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
