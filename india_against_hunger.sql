-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 05, 2026 at 01:23 PM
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
-- Database: `india_against_hunger`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `module` varchar(255) NOT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `module`, `action`, `description`, `subject_type`, `subject_id`, `properties`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 2, 'Users', 'deleted', 'deleted Users', 'App\\Models\\User', 1, '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 02:16:26', '2026-06-04 02:16:26'),
(2, 2, 'Gallery', 'updated', 'updated Gallery', 'App\\Models\\Gallery', 1, '{\"is_featured\":true,\"sort_order\":1,\"file_path\":\"gallery\\/cIuDeRqENqY4Ln2kCbpnXy9jxxYiP1LPB0bzgrw6.jpg\",\"title\":\"Images (3)\",\"media_type\":\"image\",\"caption\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 07:10:53', '2026-06-04 07:10:53'),
(3, 2, 'Gallery', 'updated', 'updated Gallery', 'App\\Models\\Gallery', 1, '{\"is_featured\":true,\"sort_order\":1,\"file_path\":\"gallery\\/mu8ezgNpRQXVJxP1goBJvkImBY6T891r9ddkkSCG.jpg\",\"title\":\"Images\",\"media_type\":\"image\",\"caption\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 22:41:01', '2026-06-04 22:41:01'),
(4, 2, 'Gallery', 'updated', 'updated Gallery', 'App\\Models\\Gallery', 1, '{\"is_featured\":true,\"sort_order\":1,\"file_path\":\"gallery\\/m6I4DmTNmmjvarZuv798HCVuhaVKwmWlwP6u5WXV.jpg\",\"title\":\"Images\",\"media_type\":\"image\",\"caption\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 22:42:38', '2026-06-04 22:42:38'),
(5, 2, 'Gallery', 'updated', 'updated Gallery', 'App\\Models\\Gallery', 1, '{\"is_featured\":true,\"sort_order\":1,\"file_path\":\"gallery\\/F7okmAhIPUnl1at2i59fjXAYJVwml0X3lbbOBhh9.jpg\",\"title\":\"Images\",\"media_type\":\"image\",\"caption\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 22:42:53', '2026-06-04 22:42:53'),
(6, 2, 'Gallery', 'created', 'created Gallery', 'App\\Models\\Gallery', 4, '{\"title\":\"Images\",\"media_type\":\"image\",\"file_path\":\"gallery\\/nvpTwIBUmECaegig2mrkgRBFRZyYiFS9qNNJY8oS.jpg\",\"caption\":null,\"sort_order\":4,\"is_featured\":false,\"uploaded_by_user_id\":2,\"updated_at\":\"2026-06-05T04:22:13.000000Z\",\"created_at\":\"2026-06-05T04:22:13.000000Z\",\"id\":4}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 22:52:13', '2026-06-04 22:52:13'),
(7, 2, 'Gallery', 'created', 'created Gallery', 'App\\Models\\Gallery', 5, '{\"title\":\"Images (1)\",\"media_type\":\"image\",\"file_path\":\"gallery\\/zygUPDKaNEWyKeP1uZURT285sZmbXnrLMS0Bxh41.jpg\",\"caption\":null,\"sort_order\":5,\"is_featured\":false,\"uploaded_by_user_id\":2,\"updated_at\":\"2026-06-05T04:23:10.000000Z\",\"created_at\":\"2026-06-05T04:23:10.000000Z\",\"id\":5}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 22:53:10', '2026-06-04 22:53:10'),
(8, 2, 'Gallery', 'updated', 'updated Gallery', 'App\\Models\\Gallery', 1, '{\"is_featured\":true,\"sort_order\":1,\"file_path\":\"gallery\\/MBsjB1vzen1mqaqIQBKlohBqQ4WkPrYorFwmrZkl.jpg\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 23:03:50', '2026-06-04 23:03:50'),
(9, 2, 'Gallery', 'created', 'created Gallery', 'App\\Models\\Gallery', 6, '{\"title\":\"Images (4)\",\"media_type\":\"image\",\"file_path\":\"gallery\\/0D9fzt9AirDO88FjusXfUCpvHIAyJtdUEARO53JX.jpg\",\"caption\":null,\"sort_order\":6,\"is_featured\":false,\"uploaded_by_user_id\":2,\"updated_at\":\"2026-06-05T04:34:03.000000Z\",\"created_at\":\"2026-06-05T04:34:03.000000Z\",\"id\":6}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 23:04:03', '2026-06-04 23:04:03'),
(10, 2, 'Gallery', 'deleted', 'deleted Gallery', 'App\\Models\\Gallery', 3, '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 23:12:08', '2026-06-04 23:12:08'),
(11, 2, 'Success Stories', 'updated', 'updated Success Stories', 'App\\Models\\SuccessStory', 1, '{\"title\":\"Shelter meal drive reached 200 residents\",\"summary\":\"A weekend outreach effort helped deliver warm meals to multiple shelter partners across the city.\",\"story\":\"Volunteers coordinated cooking, packing, and delivery so meals arrived on time and with dignity.\",\"image_path\":\"success-stories\\/RbwDri8I40WijlJ2KZaHY8g4dekw0NM2iNh2k72D.jpg\",\"is_featured\":\"1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 23:57:47', '2026-06-04 23:57:47'),
(12, 2, 'Gallery', 'updated', 'updated Gallery', 'App\\Models\\Gallery', 1, '{\"is_featured\":true,\"sort_order\":1,\"file_path\":\"gallery\\/NX2ZAtnElrWTicyxcuG0e3cLBOz2fZrc8hwot7Al.jpg\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 23:58:12', '2026-06-04 23:58:12'),
(13, 2, 'Hero CMS', 'updated', 'updated Hero CMS', 'App\\Models\\HeroSection', 1, '{\"badge_text\":\"FOOD DISTRIBUTION & HUNGER RELIEF\",\"heading\":\"Fighting Hunger Across India\",\"highlight_word_1\":\"Hunger\",\"highlight_word_2\":\"India\",\"description\":\"Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.\",\"support_line\":\"Supporting food drives, volunteers, and community relief.\",\"image_path\":\"hero-sections\\/kkfB4w4xM0rvVBwXqW2kMzEeRj13q4KzwJk0eWTo.jpg\",\"show_badge\":\"1\",\"show_description\":\"1\",\"show_stats\":\"1\",\"is_active\":\"1\",\"sort_order\":\"0\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 23:58:49', '2026-06-04 23:58:49'),
(14, 2, 'Hero CMS', 'updated', 'updated Hero CMS', 'App\\Models\\HeroSection', 1, '{\"badge_text\":\"FOOD DISTRIBUTION & HUNGER RELIEF\",\"heading\":\"Fighting Hunger Across India\",\"highlight_word_1\":\"Hunger\",\"highlight_word_2\":\"India\",\"description\":\"Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.\",\"support_line\":\"Supporting food drives, volunteers, and community relief.\",\"image_path\":\"homepage\\/hero\\/gKI1nkQNPi55ud3HbhPyp6dKbq7goxYSr6oAYunw.jpg\",\"show_badge\":\"1\",\"show_description\":\"1\",\"show_stats\":\"1\",\"is_active\":\"1\",\"sort_order\":\"0\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 00:35:30', '2026-06-05 00:35:30'),
(15, 2, 'Success Stories', 'updated', 'updated Success Stories', 'App\\Models\\SuccessStory', 2, '{\"title\":\"Holiday food kits supported local families\",\"summary\":\"Community partners and donors came together to assemble food kits for families during a school break.\",\"story\":\"The campaign focused on practical support, clear communication, and a respectful distribution process.\",\"image_path\":\"homepage\\/success-stories\\/zxEBeyXAkElPIkOLlOeun2JFdTIdH3rDa77eEvrx.jpg\",\"is_featured\":\"1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 00:36:01', '2026-06-05 00:36:01'),
(16, 2, 'Success Stories', 'updated', 'updated Success Stories', 'App\\Models\\SuccessStory', 3, '{\"title\":\"New volunteer teams expanded outreach\",\"summary\":\"Additional volunteer groups helped strengthen distribution coverage in nearby districts.\",\"story\":\"The expanded network improved logistics, outreach, and on-the-ground response time.\",\"image_path\":\"homepage\\/success-stories\\/hgH3ZDbLrT2Cy4yJebYoOt41p6mENvGZYiECSJY9.jpg\",\"is_featured\":\"1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 00:36:29', '2026-06-05 00:36:29'),
(17, 2, 'Navbar Settings', 'updated', 'updated Navbar Settings', 'App\\Models\\NavbarSetting', 1, '{\"logo_path\":\"site\\/navbar\\/fqQodqHRRPA2sN0ALkSJklBdO5fWWasemCgE01jf.png\",\"site_name\":\"India Against Hunger\",\"is_active\":\"1\",\"sort_order\":\"0\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:29:32', '2026-06-05 01:29:32'),
(18, 2, 'Navbar Settings', 'updated', 'updated Navbar Settings', 'App\\Models\\NavbarSetting', 1, '{\"is_active\":\"1\",\"sort_order\":\"0\",\"site_name\":\"\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:58:00', '2026-06-05 01:58:00'),
(19, 2, 'Navbar Settings', 'updated', 'updated Navbar Settings', 'App\\Models\\NavbarSetting', 1, '{\"site_name\":\"India Against Hunger\",\"is_active\":\"1\",\"sort_order\":\"0\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:58:24', '2026-06-05 01:58:24'),
(20, 2, 'Origin / Press Section', 'deleted', 'deleted Origin / Press Section', 'App\\Models\\OriginPressSection', 2, '[]', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:34:53', '2026-06-05 02:34:53'),
(21, 2, 'Navbar Links', 'updated', 'updated Navbar Links', 'App\\Models\\NavbarLink', 2, '{\"label\":\"About\",\"url\":\"\\/about\",\"sort_order\":\"2\",\"is_active\":\"1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 05:18:51', '2026-06-05 05:18:51'),
(22, 2, 'Navbar Links', 'created', 'created Navbar Links', 'App\\Models\\NavbarLink', 8, '{\"label\":\"press\",\"url\":\"\\/press\",\"sort_order\":\"1\",\"is_active\":\"1\"}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 05:19:30', '2026-06-05 05:19:30');

-- --------------------------------------------------------

--
-- Table structure for table `beneficiaries`
--

CREATE TABLE `beneficiaries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `age_group` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `needs` text DEFAULT NULL,
  `family_size` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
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
-- Table structure for table `campaigns`
--

CREATE TABLE `campaigns` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `goal_amount` decimal(12,2) DEFAULT NULL,
  `collected_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `banner_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `title`, `slug`, `description`, `start_date`, `end_date`, `goal_amount`, `collected_amount`, `status`, `banner_path`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Daily Meal Distribution', 'daily-meal-distribution', 'Regular meal service for shelters, night-stay communities, and other food-insecure groups.', NULL, NULL, NULL, 0.00, 'active', NULL, NULL, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(2, 'Community Food Drives', 'community-food-drives', 'Volunteer-led drives that collect and redirect surplus food to local partners.', NULL, NULL, NULL, 0.00, 'active', NULL, NULL, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(3, 'Emergency Food Support', 'emergency-food-support', 'Rapid relief support for urgent needs after local disruptions or crises.', NULL, NULL, NULL, 0.00, 'active', NULL, NULL, '2026-06-04 05:50:00', '2026-06-04 05:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `campaign_volunteers`
--

CREATE TABLE `campaign_volunteers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED NOT NULL,
  `volunteer_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_role` varchar(255) DEFAULT NULL,
  `assignment_status` varchar(255) NOT NULL DEFAULT 'assigned',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'new',
  `replied_at` datetime DEFAULT NULL,
  `handled_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `organization_name` varchar(255) DEFAULT NULL,
  `donor_type` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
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
-- Table structure for table `food_distributions`
--

CREATE TABLE `food_distributions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `beneficiary_id` bigint(20) UNSIGNED DEFAULT NULL,
  `conducted_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `distribution_date` datetime DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `distribution_type` varchar(255) DEFAULT NULL,
  `total_beneficiaries` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `total_meals` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `food_items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`food_items`)),
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `status` varchar(255) NOT NULL DEFAULT 'planned',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_donations`
--

CREATE TABLE `food_donations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donor_id` bigint(20) UNSIGNED NOT NULL,
  `campaign_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `donation_type` varchar(255) DEFAULT NULL,
  `food_category` varchar(255) DEFAULT NULL,
  `quantity` decimal(12,2) DEFAULT NULL,
  `quantity_unit` varchar(255) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL,
  `pickup_date` datetime DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `documents` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`documents`)),
  `notes` text DEFAULT NULL,
  `received_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `footer_links`
--

CREATE TABLE `footer_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `footer_links`
--

INSERT INTO `footer_links` (`id`, `label`, `url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Home', '/', 1, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(2, 'About', '/about', 2, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(3, 'Programs', '/programs', 3, 0, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(4, 'Gallery', '/gallery', 4, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(5, 'Volunteer', '/volunteer', 5, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(6, 'Donate', '/donate', 6, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(7, 'Contact', '/contact', 7, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `footer_settings`
--

CREATE TABLE `footer_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `site_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `copyright_text` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `footer_settings`
--

INSERT INTO `footer_settings` (`id`, `logo_path`, `site_name`, `description`, `contact_email`, `contact_phone`, `address`, `copyright_text`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, NULL, 'India Against Hunger', 'Fighting hunger with dignity and care', 'info@indiaagainsthunger.org', '+91 00000 00000', 'Pan-India community outreach network', '© 2026 India Against Hunger. All rights reserved.', 1, 0, '2026-06-05 01:17:44', '2026-06-05 01:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `media_type` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `caption` text DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `uploaded_by_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `media_type`, `file_path`, `caption`, `sort_order`, `is_featured`, `uploaded_by_user_id`, `created_at`, `updated_at`) VALUES
(1, 'Images', 'image', 'gallery/NX2ZAtnElrWTicyxcuG0e3cLBOz2fZrc8hwot7Al.jpg', NULL, 1, 1, NULL, '2026-06-04 05:50:57', '2026-06-04 23:58:12'),
(2, 'Distribution convoy', 'image', 'images/homepage-hero-food-distribution.jpg', 'Meals on the way to partner shelters.', 2, 1, NULL, '2026-06-04 05:50:57', '2026-06-04 05:50:57'),
(4, 'Images', 'image', 'gallery/nvpTwIBUmECaegig2mrkgRBFRZyYiFS9qNNJY8oS.jpg', NULL, 4, 0, 2, '2026-06-04 22:52:13', '2026-06-04 22:52:13'),
(5, 'Images (1)', 'image', 'gallery/zygUPDKaNEWyKeP1uZURT285sZmbXnrLMS0Bxh41.jpg', NULL, 5, 0, 2, '2026-06-04 22:53:10', '2026-06-04 22:53:10'),
(6, 'Images (4)', 'image', 'gallery/0D9fzt9AirDO88FjusXfUCpvHIAyJtdUEARO53JX.jpg', NULL, 6, 0, 2, '2026-06-04 23:04:03', '2026-06-04 23:04:03');

-- --------------------------------------------------------

--
-- Table structure for table `hero_sections`
--

CREATE TABLE `hero_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `badge_text` varchar(255) DEFAULT NULL,
  `heading` varchar(255) NOT NULL,
  `highlight_word_1` varchar(255) DEFAULT NULL,
  `highlight_word_2` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `support_line` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `mobile_image_path` varchar(255) DEFAULT NULL,
  `show_badge` tinyint(1) NOT NULL DEFAULT 1,
  `show_description` tinyint(1) NOT NULL DEFAULT 1,
  `show_stats` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_sections`
--

INSERT INTO `hero_sections` (`id`, `badge_text`, `heading`, `highlight_word_1`, `highlight_word_2`, `description`, `support_line`, `image_path`, `mobile_image_path`, `show_badge`, `show_description`, `show_stats`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'FOOD DISTRIBUTION & HUNGER RELIEF', 'Fighting Hunger Across India', 'Hunger', 'India', 'Every meal delivered is a moment of care, dignity, and hope for communities facing hunger.', 'Supporting food drives, volunteers, and community relief.', 'homepage/hero/gKI1nkQNPi55ud3HbhPyp6dKbq7goxYSr6oAYunw.jpg', NULL, 1, 1, 1, 1, 0, '2026-06-04 05:50:00', '2026-06-05 00:35:30');

-- --------------------------------------------------------

--
-- Table structure for table `hero_statistics`
--

CREATE TABLE `hero_statistics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hero_section_id` bigint(20) UNSIGNED NOT NULL,
  `number` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_statistics`
--

INSERT INTO `hero_statistics` (`id`, `hero_section_id`, `number`, `label`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, '50K+', 'Meals Distributed', 1, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(2, 1, '1000+', 'Volunteers', 2, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(3, 1, '100+', 'Communities Served', 3, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00');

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
(4, '2026_06_03_000001_create_volunteers_table', 1),
(5, '2026_06_03_000002_create_donors_table', 1),
(6, '2026_06_03_000003_create_beneficiaries_table', 1),
(7, '2026_06_03_000004_create_campaigns_table', 1),
(8, '2026_06_03_000005_create_campaign_volunteers_table', 1),
(9, '2026_06_03_000006_create_food_donations_table', 1),
(10, '2026_06_03_000007_create_food_distributions_table', 1),
(11, '2026_06_03_000008_create_gallery_table', 1),
(12, '2026_06_03_000009_create_testimonials_table', 1),
(13, '2026_06_03_000010_create_contact_enquiries_table', 1),
(14, '2026_06_03_000011_create_site_settings_table', 1),
(15, '2026_06_03_000012_create_activity_logs_table', 1),
(16, '2026_06_03_000013_create_mission_visions_table', 1),
(17, '2026_06_03_000014_create_statistics_table', 1),
(18, '2026_06_03_000015_create_success_stories_table', 1),
(19, '2026_06_04_000001_create_hero_sections_table', 2),
(20, '2026_06_04_000002_create_hero_statistics_table', 2),
(21, '2026_06_05_000001_create_site_layout_tables', 3),
(22, '2026_06_05_000002_create_origin_press_sections_table', 4),
(23, '2026_06_05_000003_create_origin_press_links_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `mission_visions`
--

CREATE TABLE `mission_visions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mission_visions`
--

INSERT INTO `mission_visions` (`id`, `section_key`, `title`, `content`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'mission', 'Reduce hunger with dignity', 'To reduce hunger by connecting donors, volunteers, and communities through organized food distribution drives.', 'leaf', 1, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(2, 'vision', 'A hunger-free India', 'A hunger-free India where every person has access to nutritious meals and community support.', 'star', 2, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(3, 'values', 'Accountability and care', 'Every campaign, volunteer effort, and donation is handled with transparency, respect, and local partnership.', 'heart', 3, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `navbar_links`
--

CREATE TABLE `navbar_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `navbar_links`
--

INSERT INTO `navbar_links` (`id`, `label`, `url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Home', '/', 1, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(2, 'About', '/about', 2, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(3, 'Programs', '/programs', 3, 0, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(4, 'Gallery', '/gallery', 4, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(5, 'Volunteer', '/volunteer', 5, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(6, 'Donate', '/donate', 6, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(7, 'Contact', '/contact', 7, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(8, 'press', '/press', 1, 1, '2026-06-05 05:19:30', '2026-06-05 05:19:30');

-- --------------------------------------------------------

--
-- Table structure for table `navbar_settings`
--

CREATE TABLE `navbar_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `site_name` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `navbar_settings`
--

INSERT INTO `navbar_settings` (`id`, `logo_path`, `site_name`, `tagline`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'site/navbar/fqQodqHRRPA2sN0ALkSJklBdO5fWWasemCgE01jf.png', 'India Against Hunger', NULL, 1, 0, '2026-06-05 01:17:44', '2026-06-05 01:58:24');

-- --------------------------------------------------------

--
-- Table structure for table `origin_press_links`
--

CREATE TABLE `origin_press_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `origin_press_section_id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `origin_press_links`
--

INSERT INTO `origin_press_links` (`id`, `origin_press_section_id`, `label`, `url`, `icon_class`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 'Read more', 'https://www.google.com/search?q=India+Against+Hunger', NULL, 0, 1, '2026-06-05 02:53:20', '2026-06-05 02:53:20');

-- --------------------------------------------------------

--
-- Table structure for table `origin_press_sections`
--

CREATE TABLE `origin_press_sections` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_badge` varchar(255) DEFAULT NULL,
  `section_heading` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `story_title` varchar(255) NOT NULL,
  `story_details` text NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `external_link_label` varchar(255) DEFAULT NULL,
  `external_link_url` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `origin_press_sections`
--

INSERT INTO `origin_press_sections` (`id`, `section_badge`, `section_heading`, `short_description`, `story_title`, `story_details`, `image_path`, `external_link_label`, `external_link_url`, `sort_order`, `is_active`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'ORIGIN / PRESS', 'Where the story began', 'A quick look at the early story, press references, and the people who helped the mission grow.', 'Started through local food relief efforts', 'The organization began with volunteers coordinating food support for local communities, then expanded through wider partnerships and public awareness.', 'homepage/origin-press/origin-press-1.jpg', 'Read more', 'https://www.google.com/search?q=India+Against+Hunger', 1, 1, 1, '2026-06-05 02:19:41', '2026-06-05 02:19:41');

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
('0YlANP8mqfkI7SuL0mTvBaDzClsrpZaj62u8TonJ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.8521', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiajhzNW9wUkVqYkl5UDEweHQ2TzBJZ1dtS2l3YjJIOERQOTc4cWJLMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780637016),
('1ilW4kZJFEwwWt1rm8NRktitvTRZV8yBQL81GHgW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkRiWHRDd2x6MkdqQTdvRXZOSUJCbUd6NmNTckdzb25TanM1UWQ4ciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780646539),
('32qctG4HGAPPVJYN1CrEb00MmwKzU6UvGxoquZzq', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQklTRjdHT2lMZEozYnE4RGxNSTBUOUtVM0U0MlkwY1QySkFOM0pmNiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1NToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L25hdmJhci1zZXR0aW5ncyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780644687),
('40q3wu1UDqSpifv4jzIRlyrJK96ltvU9LWQyLFan', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoieFUyM1R2TTl2WlRpWUVmODVxb1prOGVlMDBRQjRoR3lCV09MazQ4UCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780643580),
('4pGUclDxTzmI64ZWO35mDRa10B677hfTmadZiyBO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTVUzNXpndGtONkk2RTBPWVpSVTBWVXJVY3dYZGZ4Q0JFNWhKS3VtNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642225),
('ahpgCNJPwpIRFssSRzVATEePB0rQXYcdliCk8ld7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSXp1YU5xZTdvTGYxdjZRMXRWTDIyYktidjdGMVNHUjNYcVlMOEJqdyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2hvbWVwYWdlL2Fib3V0LXByZXZpZXciO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2xvZ2luIjtzOjU6InJvdXRlIjtzOjExOiJhZG1pbi5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780643582),
('ALpltEDGJXS8jJEQ2SH4ApNCqoD3WhfHudKcVequ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNmJqaXNDYkhlZkNjdFM0ZEpXU3FiZjBGaUpQZEk5cE9hck5URzNBYSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780652961),
('bpdhbWNwtxMgcofZh4X3z8KMLJjAjUR3sO12eDJc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNEljOHdOOEZ4c3VSYXd5cVhlZDVXY083ejlsSWV3SHFkVG0ybEx2MSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780652932),
('bXwI3coEyhb7ov8lbhcetcvoCzfCEZCtKrmr9DfO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMW93MlVMVGRBS1l1U1pHVjRBbjNiVDdxTjR2YmNBV1NmU1pWS0s5YyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780648040),
('c7OKTVSHEti8W8ENEQtIJ89zhRhAoPPA9i5xbJT7', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibGh6VDk1c3Z1eVdmWmo5bVkxbldVQ2NMWEx4WTVOdnE2SlVPMEpKSSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780653352),
('CG6iMVKzSqlFjEJ94uETeUudUPWREWikSJBXPr70', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoid0pCTEgybE9aeTBabngzb28wWmgzNG93eTJrVzNWbGpHaEFzNHp4ZiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0OToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2hvbWVwYWdlL29yaWdpbi1wcmVzcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780646539),
('CwT8PhIANVotlxaZUIlaHSpUscyetUSPoJmrBVyu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.8521', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoib1NaVkZ6Nzc4azdhVzI5a2U3Q0tuREVtSzlIVFRJVU5yWENidDMweiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642201),
('DCGTjuQknFG1cQB0O5bfF9VrB1jBxtQaqM8NWzFG', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYkRuWDY0RmMzSVI4NlFmUm1SNm1WZlhjOXgxN00wY01WczlzbmVyNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780651777),
('dH64CExdCIIlxsU3IXDXFb5ZHXfODVJWxYlm7kHk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicnNsMFhEazYzM3Z3bUdmcG9iSzBUaFNNenYzaXJpcmNsYXlvc09jVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780637133),
('DrqMjllHH5bxTDgparq2w7qbHA7DuBOiFfC21GvT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic0JIWHV6Q3Rva0J5d3dlY2hNdzIwV0hMWElaWFhoSGZHTXUwd2ZaSyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjc6ImdhbGxlcnkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1780651777),
('dwAKtNua72YYiNOObLnsVY74FaOD9ui4uWMoOw3k', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidjhpQzUxNmVJWVlVZWxKUzBzckhlTW9GRll4QnlaNmlUY1Y4QUdWcyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642285),
('hF0AxXZApMrlCkM3XJGSc5XIGDFjwCVfhq5Y7gVv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT; Windows NT 10.0; en-IN) WindowsPowerShell/5.1.26100.8521', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidXR1TlpIZWN6MXBHSlhKSTFhNmdMNmhjY1lsRDFjU0kyN3laYXdwRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780639428),
('hPjjfp4rxAVtm6rLo9pHimxUWQJP0k7RSSI9GRM3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaWhZdlMyUm5JZFRpT0lpN2pScVV3QkNCU2JkeGE4Z081R3JyVEh6WiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L3NvY2lhbC1saW5rcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642229),
('KYHPL527rMZjpI3zPxtUcip71H6U2pBxNdeDfYWp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMEJGWEtJTmFmN0JtbXdDYmlZU1JoM2VnTnJ3bVVUUW5Cc01LemNsRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780652486),
('Lf0bzbNdtc1hBixxYGLZ8eKA9XolwnH86eTrcO3H', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOGNuUkw5Mno4c2NjakM2ZTJXUnkyQkJIQlJiNnMzenp6WHVhWmtRTSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L25hdmJhci1saW5rcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780643581),
('mE9HNZDCg5wwWzEG7s97waelvHZVwftPjNB9YnDq', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNlhZbWJTSDF3a3YxeGtrbUR6Nmptcld5Z2djQzZGYldoeXlzWUQ0cyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjc6ImdhbGxlcnkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1780652962),
('NrLRXmepPLW3BsCsMC63hm3urz4WNWRBNPVTcbYx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiNkNvMVdndnVZWmpQNkdJbXZUUUFmQ0ptZG5TWmd1Rms5N0wyS3RCTiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjc6ImdhbGxlcnkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1780652486),
('NW1scYejyn0lOGfc4Yi8xyFXC8iSvLyjB5QncdOX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaWlFb2cxWXRWMUZpZW5yVHVYTWVVSmlOSm04YkpJeFhZSUdWcFV2YSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0OToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2hvbWVwYWdlL29yaWdpbi1wcmVzcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780646164),
('NxJAp2C6EfIgPjgnYIJgZJt4ntPWpL2NHgl0KyhK', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibWhSaTNzVGxRSnVMeXR5SGxTcWZjOXFaRmFtVlFtQkZqYUdLbUxZcSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zaXRlLWxheW91dC9uYXZiYXItbGlua3MiO3M6NToicm91dGUiO3M6MjQ6ImFkbWluLm5hdmJhci1saW5rcy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1780656570),
('q0zgbzKVTlbrk6VcVsIDGYkynDTBS44KOp6JlIv0', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiN2JtbjJXdURwTUYwa2dNbGpwYW5PVnNueEtTaGNNY2ZVbk9kY1luVCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1NjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL29yaWdpbi1wcmVzcy1zZWN0aW9ucy9jcmVhdGUiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL2xvZ2luIjtzOjU6InJvdXRlIjtzOjExOiJhZG1pbi5sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1780648042),
('qi5ecShlWJT3crEkrcASGp5I8BMRtx1zuPNUeByH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWDg1WU5RTFRmb1ZuOEZBUFFNWlZjMUw2RlBPV3BaZnNvYXh2TkUzRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780646163),
('qQ0BDOsRVrTWp7M0FKqs5vmiIrgqFcJEdFq8gm3l', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicjcxeG5vb0djSVRhd3NYVlBFZGpyaGJJU04xbDNaNU9JaGM2RVRXUiI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L25hdmJhci1saW5rcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642227),
('r4i11AH7I1nNwdfQyAF4FPdARS5tdz9LMFaBf1Xx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiRks1Sm40TmZ5cmZGbnBUSHFLVm9FSWxTU1dhR24zRjVBelBqMmQzSCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1NToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L25hdmJhci1zZXR0aW5ncyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642226),
('SLC5AUMEbpMJoHmZJBaVlaLLsz4BYJkxgUMBEoW1', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiek9WNEFYSTNjMXh3dDFFOVlMQkVsY1A5N1NBeHF5SUZPQWtEa1EwTyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780644686),
('vmCkO0AX5bm4bbOb9Mw3fwwTqDFPt4cA19msHdp6', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTFlQUkRYU0J5MHBKSDczclJlZnlwS1ZLTDJlVnVKeTNmMnFrYjVjSyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1MjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L2Zvb3Rlci1saW5rcyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642228),
('wQWwfZTSaBGZUq01tDlZ4DxYbY5zdlhOOJy6JyUB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOFdYUlBnSVBIUWkyOFV3UHlseDJwaUZDSXcxODJldWNOZG1QekdsVCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo1NToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL3NpdGUtbGF5b3V0L2Zvb3Rlci1zZXR0aW5ncyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMzOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvYWRtaW4vbG9naW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780642227),
('yF0jC7ZlBVXA3SUe7osJCB9gIV0l1gaGNQie5ETE', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRnk2SkVjcFlQWmpNNURCNk5NRDBNUk9OWkV5aDhibVMyY0lJdnlVdCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780651776),
('yo7rEuFhFtp6jovGqg3Y8eRNYS9e2Ps9nmc5iJGy', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibU12ajc4emZXWTA5aklGSUtMTWtvWXI5cWdZNXRlTUtIZm9pV1FHRCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1780653850),
('YRGwQIyS7FRECFxCfnSR5LcEdrgidnMBS7VISav5', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQllDS21DMXFoWE9HOWFxOXFxeVZUMXh6bHQ3elAwdjhyMmVaWEVGSiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjc6ImdhbGxlcnkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1780652933),
('ZRUKbkK22vtKT0qSEhkthzgJrxFG8YmcXeSJdXg4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Microsoft Windows 10.0.26200; en-IN) PowerShell/7.5.5', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2xjam80Q1UwbFBFWjJacUVLYm5YdUd5eEZSRGwwM3FZeTdXdnVQciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9nYWxsZXJ5IjtzOjU6InJvdXRlIjtzOjc6ImdhbGxlcnkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1780653850);

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `is_public` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `group`, `key`, `value`, `type`, `is_public`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'footer_settings', 'copyright_text', 'India Against Hunger', 'text', 1, 1, '2026-06-03 07:26:58', '2026-06-03 07:26:58'),
(2, 'social_media_links', 'facebook', '', 'text', 1, 1, '2026-06-03 07:26:58', '2026-06-03 07:26:58'),
(3, 'social_media_links', 'instagram', '', 'text', 1, 2, '2026-06-03 07:26:58', '2026-06-03 07:26:58'),
(4, 'social_media_links', 'x', '', 'text', 1, 3, '2026-06-03 07:26:58', '2026-06-03 07:26:58'),
(5, 'homepage_hero', 'headline', 'Fighting Hunger Across India', 'text', 1, 1, '2026-06-03 07:26:58', '2026-06-03 07:26:58'),
(6, 'homepage_hero', 'subheadline', 'Food collection and distribution management for donors, volunteers, and beneficiaries.', 'textarea', 1, 2, '2026-06-03 07:26:58', '2026-06-03 07:26:58'),
(7, 'homepage_hero', 'cta_text', 'Donate Food', 'text', 1, 3, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(8, 'homepage_hero', 'cta_url', '/donate', 'text', 1, 4, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(9, 'homepage_hero', 'secondary_cta_text', 'Become a Volunteer', 'text', 1, 5, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(10, 'homepage_hero', 'secondary_cta_url', '/become-a-volunteer', 'text', 1, 6, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(11, 'homepage_hero', 'image_path', 'placeholders/content-placeholder.svg', 'text', 1, 7, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(12, 'homepage_hero', 'image_alt', 'Community food distribution activity', 'text', 1, 8, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(13, 'homepage_hero', 'signal_1_title', 'Food relief', 'text', 1, 9, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(14, 'homepage_hero', 'signal_1_text', 'Donations and distribution campaigns', 'text', 1, 10, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(15, 'homepage_hero', 'signal_2_title', 'Volunteer network', 'text', 1, 11, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(16, 'homepage_hero', 'signal_2_text', 'Community action across India', 'text', 1, 12, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(17, 'homepage_hero', 'signal_3_title', 'Live updates', 'text', 1, 13, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(18, 'homepage_hero', 'signal_3_text', 'CMS-managed public storytelling', 'text', 1, 14, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(19, 'about_section', 'intro', 'India Against Hunger is focused on reducing hunger through responsible food collection, distribution, and community partnerships across India.', 'textarea', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(20, 'about_section', 'summary', 'We organize food relief with volunteers, donors, and local partners so meals reach the communities that need support most.', 'textarea', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(21, 'about_section', 'highlight_1_text', 'Collecting and redirecting surplus food to communities that need it most.', 'textarea', 1, 3, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(22, 'about_section', 'highlight_2_text', 'Volunteer-powered outreach that keeps local response human and responsive.', 'textarea', 1, 4, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(23, 'about_section', 'highlight_3_text', 'Transparent public content that keeps the story current without changing the site structure.', 'textarea', 1, 5, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(24, 'about_preview', 'title', 'About Preview', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(25, 'about_preview', 'subtitle', 'Who We Are', 'text', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(26, 'about_preview', 'intro', 'India Against Hunger is a non-profit organization dedicated to reducing hunger by collecting food donations and distributing food to needy people living on streets, in slums, shelters, orphanages, old-age homes, and underserved communities across India.', 'textarea', 1, 3, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(27, 'about_preview', 'summary', 'The public website is designed to reflect CMS-managed content, giving administrators a simple way to update the organization’s story, mission, and impact.', 'textarea', 1, 4, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(28, 'about_preview', 'highlight_1_title', 'Food first', 'text', 1, 5, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(29, 'about_preview', 'highlight_1_text', 'Collecting and redirecting surplus food to communities that need it most.', 'textarea', 1, 6, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(30, 'about_preview', 'highlight_2_title', 'Community led', 'text', 1, 7, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(31, 'about_preview', 'highlight_2_text', 'Volunteer-powered outreach that keeps local response human and responsive.', 'textarea', 1, 8, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(32, 'about_preview', 'highlight_3_title', 'Transparent CMS', 'text', 1, 9, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(33, 'about_preview', 'highlight_3_text', 'Editable public content that keeps the story current without changing the site structure.', 'textarea', 1, 10, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(34, 'about_hero', 'title', 'About India Against Hunger', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(35, 'about_hero', 'subtitle', 'A community-led hunger relief mission.', 'textarea', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(36, 'programs_hero', 'title', 'Programs That Deliver Food Relief', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(37, 'programs_hero', 'subtitle', 'Ongoing community outreach and distribution support.', 'textarea', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(38, 'programs_preview', 'title', 'Food Distribution Programs', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(39, 'programs_preview', 'subtitle', 'Current Outreach', 'text', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(40, 'programs_preview', 'intro', 'A snapshot of ongoing outreach and relief work across communities.', 'textarea', 1, 3, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(41, 'programs_section', 'title', 'Food Distribution Programs', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(42, 'programs_section', 'subtitle', 'Current community outreach and relief work.', 'text', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(43, 'program_details', 'title', 'Program Details', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(44, 'program_details', 'description', 'Use this page to maintain detailed program copy and public information.', 'textarea', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(45, 'success_stories', 'title', 'Success Stories', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(46, 'success_stories', 'subtitle', 'Real stories from the field.', 'text', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(47, 'success_stories_preview', 'title', 'Success Stories', 'text', 1, 1, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(48, 'success_stories_preview', 'subtitle', 'Community Impact', 'text', 1, 2, '2026-06-04 06:03:54', '2026-06-04 06:03:54'),
(49, 'success_stories_preview', 'intro', 'A few recent stories that show how food relief reaches people with dignity.', 'textarea', 1, 3, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(50, 'gallery_section', 'title', 'Gallery Preview', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(51, 'gallery_section', 'subtitle', 'Moments from food relief and volunteer support.', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(52, 'gallery_hero', 'title', 'Gallery of Impact', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(53, 'gallery_hero', 'subtitle', 'Visual stories from food relief work.', 'textarea', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(54, 'volunteer_hero', 'title', 'Volunteer With Us', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(55, 'volunteer_hero', 'subtitle', 'Join the volunteer network supporting community relief.', 'textarea', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(56, 'volunteer_content', 'intro', 'Volunteers help us coordinate drives, pack meals, and reach more people with dignity.', 'textarea', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(57, 'volunteer_form_settings', 'title', 'Volunteer Form Settings', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(58, 'volunteer_form_settings', 'submit_label', 'Join as Volunteer', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(59, 'donate_hero', 'title', 'Support Food Relief', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(60, 'donate_hero', 'subtitle', 'Every donation helps deliver meals to people in need.', 'textarea', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(61, 'donation_content', 'intro', 'Donation content can be updated by the admin team without changing code.', 'textarea', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(62, 'donation_settings', 'title', 'Donation Settings', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(63, 'donation_settings', 'currency', 'INR', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(64, 'contact_hero', 'title', 'Contact India Against Hunger', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(65, 'contact_hero', 'subtitle', 'Reach out for partnerships, volunteering, or donations.', 'textarea', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(66, 'testimonials_section', 'title', 'Testimonials', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(67, 'testimonials_section', 'subtitle', 'Voices from volunteers, donors, and partners.', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(68, 'testimonials_preview', 'title', 'Testimonials', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(69, 'testimonials_preview', 'subtitle', 'Voices From the Community', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(70, 'testimonials_preview', 'intro', 'Short comments from volunteers, donors, and partners who support the mission.', 'textarea', 1, 3, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(71, 'contact_section', 'title', 'Contact Section', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(72, 'contact_section', 'subtitle', 'Reach out for partnerships, volunteering, or donations.', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(73, 'contact_information', 'email', 'info@indiaagainsthunger.org', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(74, 'contact_information', 'phone', '+91 00000 00000', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(75, 'contact_information', 'address', 'Pan-India community outreach network', 'textarea', 1, 3, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(76, 'contact_information', 'hours', 'Mon-Sat, 9:00 AM to 6:00 PM', 'text', 1, 4, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(77, 'footer_settings', 'tagline', 'Fighting hunger with dignity and care', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(78, 'footer_links', 'primary_link_label', 'Donate Food', 'text', 1, 1, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(79, 'footer_links', 'primary_link_url', '/donate', 'text', 1, 2, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(80, 'footer_links', 'secondary_link_label', 'Volunteer', 'text', 1, 3, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(81, 'footer_links', 'secondary_link_url', '/become-a-volunteer', 'text', 1, 4, '2026-06-04 06:03:55', '2026-06-04 06:03:55'),
(82, 'volunteer_cta', 'badge', 'Volunteer With Us', 'text', 1, 1, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(83, 'volunteer_cta', 'heading', 'Help us serve more meals and reach more communities.', 'textarea', 1, 2, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(84, 'volunteer_cta', 'description', 'Join our volunteer network and support food drives, collection events, and community outreach efforts.', 'textarea', 1, 3, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(85, 'volunteer_cta', 'button_text', 'Become a Volunteer', 'text', 1, 4, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(86, 'volunteer_cta', 'button_url', '/become-a-volunteer', 'text', 1, 5, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(87, 'donation_cta', 'badge', 'Donate With Purpose', 'text', 1, 1, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(88, 'donation_cta', 'heading', 'Support food collection and distribution activities across India.', 'textarea', 1, 2, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(89, 'donation_cta', 'description', 'This interface is ready for future donation workflows, but for now it keeps the public experience clear and informational.', 'textarea', 1, 3, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(90, 'donation_cta', 'button_text', 'Donate', 'text', 1, 4, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(91, 'donation_cta', 'button_url', '/donate', 'text', 1, 5, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(92, 'contact_section', 'button_text', 'Send Message', 'text', 1, 3, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(93, 'contact_section', 'email', 'info@indiaagainsthunger.org', 'text', 1, 4, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(94, 'contact_section', 'phone', '+91 00000 00000', 'text', 1, 5, '2026-06-04 23:52:25', '2026-06-04 23:52:25'),
(95, 'contact_section', 'coverage', 'Pan-India community outreach network', 'textarea', 1, 6, '2026-06-04 23:52:25', '2026-06-04 23:52:25');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `platform_name` varchar(255) NOT NULL,
  `icon_class` varchar(255) DEFAULT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `platform_name`, `icon_class`, `url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Facebook', 'facebook', 'https://facebook.com', 1, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(2, 'Instagram', 'instagram', 'https://instagram.com', 2, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44'),
(3, 'X', 'x', 'https://x.com', 3, 1, '2026-06-05 01:17:44', '2026-06-05 01:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `statistics`
--

CREATE TABLE `statistics` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `section_key` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `statistics`
--

INSERT INTO `statistics` (`id`, `section_key`, `label`, `value`, `icon`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'impact', 'Meals Distributed', '50K+', 'meal', 1, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(2, 'impact', 'Volunteers', '1000+', 'volunteer', 2, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(3, 'impact', 'Communities Served', '100+', 'distribution', 3, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(4, 'impact', 'Food Drives', '250+', 'location', 4, 1, '2026-06-04 05:50:00', '2026-06-04 05:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `success_stories`
--

CREATE TABLE `success_stories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `story` longtext NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `success_stories`
--

INSERT INTO `success_stories` (`id`, `title`, `summary`, `story`, `image_path`, `published_at`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'Shelter meal drive reached 200 residents', 'A weekend outreach effort helped deliver warm meals to multiple shelter partners across the city.', 'Volunteers coordinated cooking, packing, and delivery so meals arrived on time and with dignity.', 'homepage/success-stories/wcVuOtokwQsMEvdgN6VHMIGGPWmodAxbCBPIzsRE.jpg', '2026-05-25 11:20:00', 1, '2026-06-04 05:50:00', '2026-06-05 00:19:46'),
(2, 'Holiday food kits supported local families', 'Community partners and donors came together to assemble food kits for families during a school break.', 'The campaign focused on practical support, clear communication, and a respectful distribution process.', 'homepage/success-stories/zxEBeyXAkElPIkOLlOeun2JFdTIdH3rDa77eEvrx.jpg', '2026-05-17 11:20:00', 1, '2026-06-04 05:50:00', '2026-06-05 00:36:01'),
(3, 'New volunteer teams expanded outreach', 'Additional volunteer groups helped strengthen distribution coverage in nearby districts.', 'The expanded network improved logistics, outreach, and on-the-ground response time.', 'homepage/success-stories/hgH3ZDbLrT2Cy4yJebYoOt41p6mENvGZYiECSJY9.jpg', '2026-05-09 11:20:00', 1, '2026-06-04 05:50:00', '2026-06-05 00:36:29');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `organization` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `designation`, `organization`, `message`, `rating`, `image_path`, `is_published`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'Anita Sharma', 'Community Volunteer', 'Delhi Outreach', 'The team is organized, respectful, and deeply focused on people who need support most.', 5, NULL, 1, '2026-05-27 11:20:00', '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(2, 'Ravi Kumar', 'Local Partner', 'Shelter Network', 'They move quickly and keep the process simple for partner organizations.', 5, NULL, 1, '2026-05-20 11:20:00', '2026-06-04 05:50:00', '2026-06-04 05:50:00'),
(3, 'Meena Patel', 'Donor Supporter', 'Community Supporter', 'It feels reassuring to know donations turn into direct impact in the field.', 4, NULL, 1, '2026-05-14 11:20:00', '2026-06-04 05:50:00', '2026-06-04 05:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'admin',
  `avatar_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `avatar_path`, `status`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Deeshika Rastogi', 'deeshikarastogi.gms@gmail.com', '9634956096', 'admin', NULL, 'active', NULL, '$2y$12$UkfoOZIKzsQAr88NCFnU.OFeHaLCpWAET6EOPPhN0hYyXc/Cbm4Wm', NULL, '2026-06-04 01:55:37', '2026-06-04 01:55:37'),
(3, 'Admin', 'admin@indiaagainsthunger.org', '0000000000', 'admin', NULL, 'active', NULL, '$2y$12$6GQZ4D3RrpKxN.jJsGs.yeNpHlOotq8JecP/CC1aFjlj8qfjlkQyO', NULL, '2026-06-04 23:52:25', '2026-06-04 23:52:25');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `full_name` varchar(255) NOT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `pincode` varchar(255) DEFAULT NULL,
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`skills`)),
  `availability` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `joined_at` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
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
  ADD KEY `activity_logs_user_id_foreign` (`user_id`),
  ADD KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  ADD KEY `activity_logs_module_action_index` (`module`,`action`);

--
-- Indexes for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `beneficiaries_phone_index` (`phone`),
  ADD KEY `beneficiaries_email_index` (`email`);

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
-- Indexes for table `campaigns`
--
ALTER TABLE `campaigns`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campaigns_slug_unique` (`slug`);

--
-- Indexes for table `campaign_volunteers`
--
ALTER TABLE `campaign_volunteers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `campaign_volunteers_campaign_id_volunteer_id_unique` (`campaign_id`,`volunteer_id`),
  ADD KEY `campaign_volunteers_volunteer_id_foreign` (`volunteer_id`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `contact_enquiries_handled_by_user_id_foreign` (`handled_by_user_id`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donors_phone_index` (`phone`),
  ADD KEY `donors_email_index` (`email`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `food_distributions`
--
ALTER TABLE `food_distributions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_distributions_campaign_id_foreign` (`campaign_id`),
  ADD KEY `food_distributions_beneficiary_id_foreign` (`beneficiary_id`),
  ADD KEY `food_distributions_conducted_by_user_id_foreign` (`conducted_by_user_id`);

--
-- Indexes for table `food_donations`
--
ALTER TABLE `food_donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `food_donations_donor_id_foreign` (`donor_id`),
  ADD KEY `food_donations_campaign_id_foreign` (`campaign_id`),
  ADD KEY `food_donations_received_by_user_id_foreign` (`received_by_user_id`);

--
-- Indexes for table `footer_links`
--
ALTER TABLE `footer_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_settings`
--
ALTER TABLE `footer_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gallery_uploaded_by_user_id_foreign` (`uploaded_by_user_id`);

--
-- Indexes for table `hero_sections`
--
ALTER TABLE `hero_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hero_sections_is_active_sort_order_index` (`is_active`,`sort_order`);

--
-- Indexes for table `hero_statistics`
--
ALTER TABLE `hero_statistics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hero_statistics_hero_section_id_is_active_sort_order_index` (`hero_section_id`,`is_active`,`sort_order`);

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
-- Indexes for table `mission_visions`
--
ALTER TABLE `mission_visions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mission_visions_section_key_is_active_index` (`section_key`,`is_active`);

--
-- Indexes for table `navbar_links`
--
ALTER TABLE `navbar_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `navbar_settings`
--
ALTER TABLE `navbar_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `origin_press_links`
--
ALTER TABLE `origin_press_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `origin_press_links_origin_press_section_id_foreign` (`origin_press_section_id`);

--
-- Indexes for table `origin_press_sections`
--
ALTER TABLE `origin_press_sections`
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
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_group_key_unique` (`group`,`key`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statistics`
--
ALTER TABLE `statistics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `statistics_section_key_is_active_index` (`section_key`,`is_active`);

--
-- Indexes for table `success_stories`
--
ALTER TABLE `success_stories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `volunteers_user_id_foreign` (`user_id`),
  ADD KEY `volunteers_phone_index` (`phone`),
  ADD KEY `volunteers_email_index` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campaigns`
--
ALTER TABLE `campaigns`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `campaign_volunteers`
--
ALTER TABLE `campaign_volunteers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_distributions`
--
ALTER TABLE `food_distributions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_donations`
--
ALTER TABLE `food_donations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `footer_links`
--
ALTER TABLE `footer_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `footer_settings`
--
ALTER TABLE `footer_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hero_sections`
--
ALTER TABLE `hero_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hero_statistics`
--
ALTER TABLE `hero_statistics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `mission_visions`
--
ALTER TABLE `mission_visions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `navbar_links`
--
ALTER TABLE `navbar_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `navbar_settings`
--
ALTER TABLE `navbar_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `origin_press_links`
--
ALTER TABLE `origin_press_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `origin_press_sections`
--
ALTER TABLE `origin_press_sections`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `statistics`
--
ALTER TABLE `statistics`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `success_stories`
--
ALTER TABLE `success_stories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `campaign_volunteers`
--
ALTER TABLE `campaign_volunteers`
  ADD CONSTRAINT `campaign_volunteers_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `campaign_volunteers_volunteer_id_foreign` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD CONSTRAINT `contact_enquiries_handled_by_user_id_foreign` FOREIGN KEY (`handled_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `food_distributions`
--
ALTER TABLE `food_distributions`
  ADD CONSTRAINT `food_distributions_beneficiary_id_foreign` FOREIGN KEY (`beneficiary_id`) REFERENCES `beneficiaries` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `food_distributions_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `food_distributions_conducted_by_user_id_foreign` FOREIGN KEY (`conducted_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `food_donations`
--
ALTER TABLE `food_donations`
  ADD CONSTRAINT `food_donations_campaign_id_foreign` FOREIGN KEY (`campaign_id`) REFERENCES `campaigns` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `food_donations_donor_id_foreign` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `food_donations_received_by_user_id_foreign` FOREIGN KEY (`received_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `gallery`
--
ALTER TABLE `gallery`
  ADD CONSTRAINT `gallery_uploaded_by_user_id_foreign` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `hero_statistics`
--
ALTER TABLE `hero_statistics`
  ADD CONSTRAINT `hero_statistics_hero_section_id_foreign` FOREIGN KEY (`hero_section_id`) REFERENCES `hero_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `origin_press_links`
--
ALTER TABLE `origin_press_links`
  ADD CONSTRAINT `origin_press_links_origin_press_section_id_foreign` FOREIGN KEY (`origin_press_section_id`) REFERENCES `origin_press_sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD CONSTRAINT `volunteers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
