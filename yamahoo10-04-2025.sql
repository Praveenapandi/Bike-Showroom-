-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 04, 2025 at 05:47 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `yamahoo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `moped`
--

DROP TABLE IF EXISTS `moped`;
CREATE TABLE IF NOT EXISTS `moped` (
  `moped_id` int NOT NULL AUTO_INCREMENT,
  `moped_code` varchar(300) NOT NULL,
  `moped_name` varchar(255) NOT NULL,
  `moped_headline` text,
  `moped_img` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`moped_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `moped`
--

INSERT INTO `moped` (`moped_id`, `moped_code`, `moped_name`, `moped_headline`, `moped_img`, `status`) VALUES
(1, 'tvs001', 'TVS XL100 Comfort', 'Comfortable ride with superior mileage', 'image.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `moped_products`
--

DROP TABLE IF EXISTS `moped_products`;
CREATE TABLE IF NOT EXISTS `moped_products` (
  `moped_product_id` int NOT NULL AUTO_INCREMENT,
  `moped_id` int NOT NULL,
  `moped_product_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `moped_product_price` decimal(10,2) NOT NULL,
  `moped_product_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `moped_product_features` json DEFAULT NULL,
  `moped_product_colors` json DEFAULT NULL,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`moped_product_id`),
  KEY `moped_id` (`moped_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `moped_products`
--

INSERT INTO `moped_products` (`moped_product_id`, `moped_id`, `moped_product_name`, `moped_product_price`, `moped_product_image`, `moped_product_features`, `moped_product_colors`, `status`, `created_at`, `updated_at`) VALUES
(2, 1, 'TVS XL100 HEAVY DUTY', 47754.00, 'uploads/products/1759049791_image.png', '[\"ETH Engine\", \"15%More Mileage\", \"Excellent Power & Pick Up\", \"Durable All Metal Body\", \"Larger Floorboard Space\", \"Synchronized Braking Technology\", \"Stylish LED DRL\"]', '[{\"name\": \"green\", \"image\": \"uploads/colors/1759049791_image.png\"}, {\"name\": \"black\", \"image\": \"uploads/colors/1759049816_image.png\"}, {\"name\": \"blue\", \"image\": \"uploads/colors/1759049816_image.png\"}]', 1, '2025-09-28 08:56:31', '2025-09-28 09:20:31'),
(3, 1, 'TVS XL100 HEAVY DUTY I-TOUCH START', 60405.00, 'uploads/products/1759051348_image.png', '[\"ETH Engine\", \"15%More Mileage\", \"Excellent Power & Pick Up\", \"Durable All Metal Body\", \"Larger Floorboard Space\", \"Synchronized Braking Technology\", \"Stylish LED DRL\"]', '[{\"name\": \"blue\", \"image\": \"uploads/colors/1759051348_image.png\"}, {\"name\": \"black\", \"image\": \"uploads/colors/1759051348_image.png\"}, {\"name\": \"green\", \"image\": \"uploads/colors/1759051348_image.png\"}, {\"name\": \"grey\", \"image\": \"uploads/colors/1759051348_image.png\"}, {\"name\": \"red\", \"image\": \"uploads/colors/1759051348_image.png\"}]', 1, '2025-09-28 09:22:28', '2025-09-29 09:34:56'),
(4, 1, 'TVS XL100 COMFORT I-TOUCH START', 63705.00, 'uploads/products/1759051407_image.png', '[\"ETH Engine\", \"15%More Mileage\", \"Excellent Power & Pick Up\", \"Durable All Metal Body\", \"Larger Floorboard Space\", \"Synchronized Braking Technology\", \"Stylish LED DRL\"]', '[{\"name\": \"yellow\", \"image\": \"uploads/colors/1759051407_image.png\"}, {\"name\": \"blue\", \"image\": \"uploads/colors/1759051407_image.png\"}]', 1, '2025-09-28 09:23:27', '2025-09-29 09:35:00'),
(5, 1, 'TVS XL100 WIN EDITION', 63347.00, 'uploads/products/1759051492_image.png', '[\"ETH Engine\", \"15%More Mileage\", \"Excellent Power & Pick Up\", \"Durable All Metal Body\", \"Larger Floorboard Space\", \"Synchronized Braking Technology\", \"Stylish LED DRL\"]', '[{\"name\": \"brown\", \"image\": \"uploads/colors/1759051492_image.png\"}, {\"name\": \"blue\", \"image\": \"uploads/colors/1759051492_image.png\"}]', 1, '2025-09-28 09:24:52', '2025-09-29 09:35:04');

-- --------------------------------------------------------

--
-- Table structure for table `motor_cycle`
--

DROP TABLE IF EXISTS `motor_cycle`;
CREATE TABLE IF NOT EXISTS `motor_cycle` (
  `motor_id` int NOT NULL AUTO_INCREMENT,
  `motor_code` varchar(50) DEFAULT NULL,
  `motor_name` varchar(100) NOT NULL,
  `motor_headline` varchar(255) NOT NULL,
  `motor_img` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`motor_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `motor_cycle`
--

INSERT INTO `motor_cycle` (`motor_id`, `motor_code`, `motor_name`, `motor_headline`, `motor_img`, `status`) VALUES
(1, 'RTR160', 'Apache RTR 160 2V', 'The streetfighter with race-track DNA', 'B 1(1).png', 1),
(3, 'RTR1604V', 'Apache RTR 160 4V', '4-Valve performance with race-inspired design', 'B 5.png', 1),
(5, 'RTR200', 'Apache RTR 200 4V', 'Track-bred performance for the streets', 'B 8(1).png', 1),
(6, 'RTR310', 'Apache RTR 310', 'Track-focused streetfighter', 'B 13.png', 1),
(7, 'RR310', 'Apache RR 310', 'Born on the track, built for the road', 'B 8.png', 1),
(8, 'RONIN', 'Tvs Ronin', 'Born on the track, built for the road', 'image.png', 1),
(9, 'Tvs Ronin', 'Apache RTR 180', 'Raw power meets aggressive styling', 'image.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `motor_products`
--

DROP TABLE IF EXISTS `motor_products`;
CREATE TABLE IF NOT EXISTS `motor_products` (
  `motor_product_id` int NOT NULL AUTO_INCREMENT,
  `motor_id` int NOT NULL,
  `motor_product_name` varchar(255) NOT NULL,
  `motor_product_price` decimal(10,2) NOT NULL,
  `motor_product_image` varchar(255) DEFAULT NULL,
  `motor_product_features` json DEFAULT NULL,
  `motor_product_colors` json DEFAULT NULL,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`motor_product_id`),
  KEY `motor_id` (`motor_id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `motor_products`
--

INSERT INTO `motor_products` (`motor_product_id`, `motor_id`, `motor_product_name`, `motor_product_price`, `motor_product_image`, `motor_product_features`, `motor_product_colors`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'APACHE RTR 160 2V RM DRUM', 120350.00, 'Accessories icon.png', '[\"SMART X CONNECT\", \"2 RIDE MODES - URBAN MODE & RAIN MODE\", \"SYNCHRONIZED STIFF CHASSIS\", \"MIG SUSPENSION\", \"BEAST INSPIRED LED HEADLAMPS\", \"DUAL CHANNEL ABS\"]', '[\"black\", \"white\", \"pink\"]', 1, '2025-09-19 22:10:44', '2025-09-19 22:51:49'),
(2, 1, 'APACHE RTR 160 2V RM DRUM (BLACK EDITION)', 110900.00, 'Scooter Spareparts icon.png', '[\"SMART X CONNECT\", \"2 RIDE MODES - URBAN MODE & RAIN MODE\"]', '[\"red\"]', 1, '2025-09-19 22:13:41', '2025-09-19 22:52:08'),
(3, 1, 'APACHE RTR 160 2V RM DISC', 129170.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"blue\", \"black\", \"red\"]', 1, '2025-09-21 16:30:49', '2025-09-22 09:07:55'),
(4, 1, 'APACHE RTR 160 2V RM DISC BT', 129290.00, 'B 7.png', '[\"SMART X CONNECT\", \"2 RIDE MODES - URBAN MODE & RAIN MODE\", \"SYNCHRONIZED STIFF CHASSIS\", \"MIG SUSPENSION\", \"BEAST INSPIRED LED HEADLAMPS\", \"DUAL CHANNEL ABS\"]', '[\"black\", \"blue\", \"white\", \"red\"]', 1, '2025-09-21 16:34:30', '2025-09-21 16:34:30'),
(5, 1, 'APACHE RTR 160 2V RACING EDITION', 130520.00, 'Moped Image.jpg', '[\"SMART X CONNECT\", \"2 RIDE MODES - URBAN MODE & RAIN MODE\", \"SYNCHRONIZED STIFF CHASSIS\", \"MIG SUSPENSION\", \"BEAST INSPIRED LED HEADLAMPS\", \"DUAL CHANNEL ABS\"]', '[\"black\"]', 1, '2025-09-21 16:35:13', '2025-09-21 16:36:01'),
(6, 1, 'APACHE RTR 160 2V DUAL CHANNEL ABS', 134320.00, 'Moped spare icon.png', '[\"SMART X CONNECT\", \"2 RIDE MODES - URBAN MODE & RAIN MODE\", \"SYNCHRONIZED STIFF CHASSIS\", \"MIG SUSPENSION\", \"BEAST INSPIRED LED HEADLAMPS\", \"DUAL CHANNEL ABS\"]', '[\"black\"]', 1, '2025-09-21 16:35:43', '2025-09-21 16:36:10'),
(7, 3, 'APACHE RTR 160 4V RM DRUM (BLACK EDITION)', 122490.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 06:57:35', '2025-09-22 06:57:35'),
(8, 3, 'APACHE RTR 160 4V RM DRUM', 125670.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"blue\", \"black\", \"red\"]', 1, '2025-09-22 06:58:55', '2025-09-29 09:52:16'),
(9, 3, 'APACHE RTR 160 4V RM DISC', 129170.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"blue\", \"black\", \"red\"]', 1, '2025-09-22 06:59:34', '2025-09-29 09:52:13'),
(10, 3, 'APACHE RTR 160 4V RM DISC BT', 132470.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"blue\", \"black\", \"red\"]', 1, '2025-09-22 07:00:09', '2025-09-29 09:52:20'),
(11, 3, 'APACHE RTR 160 4V SPECIAL EDITION', 134970.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 07:00:45', '2025-09-29 09:52:23'),
(12, 3, 'APACHE RTR 160 4V DUAL CHANNEL ABS', 136990.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"blue\", \"black\"]', 1, '2025-09-22 07:01:19', '2025-09-29 09:52:28'),
(13, 3, 'APACHE RTR 160 4V DUAL CHANNEL ABS with colour', 139990.00, 'B 1(1).png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"grey\", \"black\", \"white\"]', 1, '2025-09-22 07:02:26', '2025-09-29 09:52:31'),
(15, 9, 'APACHE RTR 180', 135020.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 09:13:57', '2025-09-29 09:52:35'),
(16, 5, 'APACHE RTR 200 4V USD', 153990.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\", \"grey\"]', 1, '2025-09-22 09:16:19', '2025-09-29 09:52:38'),
(17, 6, 'APACHE RTR 310 ARSENAL BLACK BASE WITHOUT', 239990.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 09:17:18', '2025-09-29 09:52:41'),
(18, 7, 'APACHE RR 310 BASE MODEL', 277999.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"red\"]', 1, '2025-09-22 09:18:11', '2025-09-29 09:52:44'),
(19, 7, 'APACHE RR 310 WITH QUICKSHIFTER', 294999.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"red\", \"black\"]', 1, '2025-09-22 09:19:16', '2025-09-29 09:52:47'),
(20, 6, 'APACHE RTR 310 ARSENAL BLACK BASE', 257000.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 09:22:34', '2025-09-29 09:52:51'),
(21, 6, 'APACHE RTR 310 FURY YELLOW BASE', 257000.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"yellow\"]', 1, '2025-09-22 09:24:16', '2025-09-29 09:52:54'),
(22, 6, 'APACHE RTR 310 ARSENAL BLACK BASE WITHOUT', 239990.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 09:33:44', '2025-09-29 09:52:57'),
(23, 6, 'APACHE RTR 310 FIERY RED BASE', 262000.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"RED\"]', 1, '2025-09-22 09:36:01', '2025-09-29 09:53:00'),
(24, 8, 'BASE LIGHTNING BLACK', 135990.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"black\"]', 1, '2025-09-22 09:37:56', '2025-09-29 09:53:03'),
(25, 8, 'BASE MAGMA RED', 138520.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"red\"]', 1, '2025-09-22 09:39:17', '2025-09-29 09:53:06'),
(26, 8, 'MID GLACIER SILVER', 159490.00, 'B 5.png', '[\"RACE TELEMETRY\", \"NAVIGATION FEATURE\", \"CRASH ALERT SYSTEM\", \"ADJUSTABLE LEVERS\", \"RT FI - RACE TUNNED FUEL INJECTION\", \"DOUBLE CRADLE SYNCHROSTIFF CHASSIS\", \"RACING BULLPUP EXHAUST\"]', '[\"grey\"]', 1, '2025-09-22 09:40:08', '2025-09-29 09:53:10'),
(27, 8, 'MID CHARCOAL EMBER', 160990.00, 'B 5.png', '[]', '[\"black\"]', 1, '2025-09-22 09:42:35', '2025-09-22 09:42:35'),
(28, 8, 'MID CHARCOAL EMBER', 160990.00, 'B 5.png', '[]', '[\"black\"]', 1, '2025-09-22 09:44:28', '2025-09-22 09:44:28'),
(29, 8, 'TOP NIMBUS GREY', 173720.00, 'B 5.png', '[]', '[\"grey\"]', 1, '2025-09-22 09:45:49', '2025-09-22 09:45:49'),
(30, 8, 'TOP MIDNIGHT BLUE', 173720.00, 'B 5.png', '[]', '[\"blue\"]', 1, '2025-09-22 09:46:32', '2025-09-22 09:46:32'),
(31, 7, 'sdcfvghbknk', 345678.00, 'B 5.png', '[]', '[]', 1, '2025-09-22 09:59:49', '2025-09-22 09:59:49');

-- --------------------------------------------------------

--
-- Table structure for table `scooters`
--

DROP TABLE IF EXISTS `scooters`;
CREATE TABLE IF NOT EXISTS `scooters` (
  `scooter_id` int NOT NULL AUTO_INCREMENT,
  `scooter_code` varchar(50) DEFAULT NULL,
  `scooter_name` varchar(100) NOT NULL,
  `scooter_headline` varchar(255) NOT NULL,
  `scooter_img` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`scooter_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `scooters`
--

INSERT INTO `scooters` (`scooter_id`, `scooter_code`, `scooter_name`, `scooter_headline`, `scooter_img`, `status`) VALUES
(1, 'jupiter110', 'TVS Jupiter 110', 'Premium comfort with 110cc engine', 'image.png', 1),
(2, 'jupiter125', 'TVS Jupiter 125', 'More power with 125cc engine', 'image.png', 1),
(3, 'ntorq125', 'TVS Ntorq 125', 'Sporty performance scooter', 'image.png', 1),
(4, 'zest110', 'TVS Zest 110', 'Stylish and feature-rich scooter', 'image.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `scooter_products`
--

DROP TABLE IF EXISTS `scooter_products`;
CREATE TABLE IF NOT EXISTS `scooter_products` (
  `scooter_product_id` int NOT NULL AUTO_INCREMENT,
  `scooter_id` int NOT NULL,
  `scooter_product_name` varchar(255) NOT NULL,
  `scooter_product_price` decimal(10,2) NOT NULL,
  `scooter_product_image` varchar(255) DEFAULT NULL,
  `scooter_product_features` json DEFAULT NULL,
  `scooter_product_colors` json DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`scooter_product_id`),
  KEY `scooter_id` (`scooter_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `scooter_products`
--

INSERT INTO `scooter_products` (`scooter_product_id`, `scooter_id`, `scooter_product_name`, `scooter_product_price`, `scooter_product_image`, `scooter_product_features`, `scooter_product_colors`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'TVS JUPITER DRUM', 83761.00, 'image.png', '[\"ALL NEW 113CC ENGINE\", \"1ST IN SEGMENT - TVS iGO ASSIST\", \"1ST IN SEGMENT - FOLLOW ME HEADLAMP\", \"1ST IN SEGMENT - EMERGENCY BRAKE WARNING\", \"1ST IN SEGMENT - TURN SIGNAL LAMP RESET\"]', '[\"red\", \"black\", \"white\"]', 1, '2025-09-23 11:38:50', '2025-09-23 11:38:50'),
(2, 1, 'TVS JUPITER DRUM ALLOY', 88011.00, 'image.png', '[\"ALL NEW 113CC ENGINE\", \"1ST IN SEGMENT - TVS iGO ASSIST\", \"1ST IN SEGMENT - FOLLOW ME HEADLAMP\", \"1ST IN SEGMENT - EMERGENCY BRAKE WARNING\", \"1ST IN SEGMENT - TURN SIGNAL LAMP RESET\"]', '[\"blue\", \"black\", \"purple\"]', 1, '2025-09-23 11:40:05', '2025-09-23 13:17:21'),
(3, 1, 'TVS JUPITER SMARTXCONNECT DRUM', 92161.00, 'image.png', '[\"ALL NEW 113CC ENGINE\", \"1ST IN SEGMENT - TVS iGO ASSIST\", \"1ST IN SEGMENT - FOLLOW ME HEADLAMP\", \"1ST IN SEGMENT - EMERGENCY BRAKE WARNING\", \"1ST IN SEGMENT - TURN SIGNAL LAMP RESET\"]', '[\"grey\", \"brown\", \"blue\"]', 1, '2025-09-23 11:41:03', '2025-09-23 13:17:33'),
(4, 1, 'TVS JUPITER SMARTXCONNECT DISC', 95986.00, 'image.png', '[\"ALL NEW 113CC ENGINE\", \"1ST IN SEGMENT - TVS iGO ASSIST\", \"1ST IN SEGMENT - FOLLOW ME HEADLAMP\", \"1ST IN SEGMENT - EMERGENCY BRAKE WARNING\", \"1ST IN SEGMENT - TURN SIGNAL LAMP RESET\"]', '[\"grey\", \"brown\", \"blue\"]', 1, '2025-09-23 11:41:58', '2025-09-23 13:17:38'),
(5, 2, 'TVS JUPITER 125 DRUM ALLOY', 91276.00, 'image.png', '[\"NEW POWERFUL 125CC ENGINE\", \"NOISELESS i-TOUCH START\", \"CONNECTED FEATURES\", \"BODY BALANCE TECHNOLOGY\", \"PREMIUM DUAL COLOURED INNER PANELS\", \"ALL IN ONE LOCK\"]', '[\"blue\", \"grey\", \"white\"]', 1, '2025-09-23 11:44:54', '2025-09-23 11:44:54'),
(6, 2, 'TVS JUPITER 125 DISC', 96381.00, 'image.png', '[\"NEW POWERFUL 125CC ENGINE\", \"NOISELESS i-TOUCH START\", \"CONNECTED FEATURES\", \"BODY BALANCE TECHNOLOGY\", \"PREMIUM DUAL COLOURED INNER PANELS\", \"ALL IN ONE LOCK\"]', '[\"yellow\", \"white\", \"grey\", \"blue\", \"black\"]', 1, '2025-09-23 11:45:45', '2025-09-29 09:53:36'),
(7, 2, 'TVS JUPITER 125 DT SXC', 97966.00, 'image.png', '[\"NEW POWERFUL 125CC ENGINE\", \"NOISELESS i-TOUCH START\", \"CONNECTED FEATURES\", \"BODY BALANCE TECHNOLOGY\", \"PREMIUM DUAL COLOURED INNER PANELS\", \"ALL IN ONE LOCK\"]', '[\"ivory grey\", \"ivory brown\"]', 1, '2025-09-23 11:46:43', '2025-09-29 09:53:33'),
(8, 2, 'TVS JUPITER 125 SMARTXCONNECT', 99985.00, 'image.png', '[\"NEW POWERFUL 125CC ENGINE\", \"NOISELESS i-TOUCH START\", \"CONNECTED FEATURES\", \"BODY BALANCE TECHNOLOGY\", \"PREMIUM DUAL COLOURED INNER PANELS\", \"ALL IN ONE LOCK\"]', '[\"red\", \"yellow\"]', 1, '2025-09-23 11:47:17', '2025-09-29 09:53:40'),
(9, 3, 'TVS NTORQ 125', 96371.00, 'image.png', '[\"INDIAS FIRST CONNECTED SCOTTER\", \"3 VALVE 125 CVTi - REVV ENGINE\", \"TVS RACING INSPIRED PERFORMANCE\", \"FULL DIGITAL CONSOLE WITH 60 FEATURES\"]', '[]', 1, '2025-09-23 11:48:56', '2025-09-29 09:56:42'),
(10, 3, 'TVS NTORQ 125 RACE EDITION', 100861.00, 'image.png', '[\"INDIAS FIRST CONNECTED SCOTTER\", \"3 VALVE 125 CVTi - REVV ENGINE\", \"TVS RACING INSPIRED PERFORMANCE\", \"FULL DIGITAL CONSOLE WITH 60 FEATURES\"]', '[\"red\", \"blue\"]', 1, '2025-09-23 12:03:48', '2025-09-23 12:03:48'),
(11, 3, 'TVS NTORQ 125 SUPER SQUAD EDITION', 102046.00, 'image.png', '[\"INDIAS FIRST CONNECTED SCOTTER\", \"3 VALVE 125 CVTi - REVV ENGINE\", \"TVS RACING INSPIRED PERFORMANCE\", \"FULL DIGITAL CONSOLE WITH 60 FEATURES\"]', '[\"red\", \"white\", \"black\", \"grey\"]', 1, '2025-09-23 12:04:35', '2025-09-29 09:56:46'),
(12, 3, 'TVS NTORQ 125 RACE XP', 104436.00, 'image.png', '[\"INDIAS FIRST CONNECTED SCOTTER\", \"3 VALVE 125 CVTi - REVV ENGINE\", \"TVS RACING INSPIRED PERFORMANCE\", \"FULL DIGITAL CONSOLE WITH 60 FEATURES\"]', '[\"black\", \"red\", \"brown\"]', 1, '2025-09-23 12:05:23', '2025-09-29 09:56:49'),
(13, 3, 'TVS NTORQ 125 XT', 113201.00, 'image.png', '[\"INDIAS FIRST CONNECTED SCOTTER\", \"3 VALVE 125 CVTi - REVV ENGINE\", \"TVS RACING INSPIRED PERFORMANCE\", \"FULL DIGITAL CONSOLE WITH 60 FEATURES\"]', '[\"green\"]', 1, '2025-09-23 12:06:06', '2025-09-29 09:56:53'),
(14, 3, 'TVS ZEST 110 GLOSS SERIES', 70943.00, 'image.png', '[\"ETFi ENGINE - ZEST 110 ECO THRUST ENGINE\", \"OPTIMAL SEAT HEIGHT\", \"EAZY CENTER STAND\", \"SBT BRAKING\", \"ZEST 110 SILVEROAK INTERIOR PANELS\", \"5 YEARS WARRANTY\"]', '[\"white\", \"green\"]', 1, '2025-09-23 12:07:42', '2025-09-23 12:07:42'),
(15, 4, 'TVS ZEST 110 MATTE SERIES', 74584.00, 'image.png', '[\"ETFi ENGINE - ZEST 110 ECO THRUST ENGINE\", \"OPTIMAL SEAT HEIGHT\", \"EAZY CENTER STAND\", \"SBT BRAKING\", \"ZEST 110 SILVEROAK INTERIOR PANELS\", \"5 YEARS WARRANTY\"]', '[\"black\", \"blue\", \"purple\", \"red\"]', 1, '2025-09-23 12:08:40', '2025-09-29 09:57:25');

-- --------------------------------------------------------

--
-- Table structure for table `spare_parts`
--

DROP TABLE IF EXISTS `spare_parts`;
CREATE TABLE IF NOT EXISTS `spare_parts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `part_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('motorcycle','scooter','moped') COLLATE utf8mb4_unicode_ci NOT NULL,
  `mrp` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `part_no` (`part_no`),
  KEY `idx_category` (`category`),
  KEY `idx_part_no` (`part_no`),
  KEY `idx_description` (`description`)
) ENGINE=InnoDB AUTO_INCREMENT=299 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spare_parts`
--

INSERT INTO `spare_parts` (`id`, `part_no`, `description`, `category`, `mrp`, `created_at`, `updated_at`) VALUES
(1, 'M1080330', 'GASKET CLUTCH COVER', 'motorcycle', 107.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(2, 'K3010430', 'ADJUSTER ASSY TENSIONER', 'scooter', 378.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(3, '3100218007L', 'STAY MUDGUARD MOSS GREEN', 'moped', 222.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(4, 'M1080540', 'FILTER COMP ENGINE OIL', 'motorcycle', 49.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(5, 'K3030290', 'GASKET COVER OIPUMP', 'scooter', 44.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(6, '311235000', 'HUB DRIVE', 'moped', 80.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(7, 'M1080570', 'CAP OIL STRAINER', 'motorcycle', 109.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(8, 'K3041460', 'FILTER HOLDER COMP', 'scooter', 234.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(9, 'A045580', 'REED VALVE ASSY RUBBERISED', 'moped', 208.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(10, 'M1080610', 'O-RING 60.5x2.4', 'motorcycle', 89.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(11, 'K3060060', 'MOTOR ASSY STARTER', 'scooter', 3098.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(12, 'A128730', 'BUTTON ASSLY FLOOR MAT', 'moped', 17.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(13, 'M1200300', 'BALL BEARING 12x28x8 C3 6001 RS', 'motorcycle', 178.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(14, 'K3060070', 'BENDIX DRIVE', 'scooter', 1676.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(15, 'A182390', 'SPARK PLUG PR L 11 YC (TSDS-0401)', 'moped', 96.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(16, 'M1200470', 'HEX FLANGE BOLT M6x30', 'motorcycle', 8.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(17, 'K3060470', 'COMBINED CDI CUM TCU - PEP+', 'scooter', 1962.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(18, 'B1160080', 'LAMP ASSY TURN SIGNAL RR RH--XLS/HD UPG', 'moped', 199.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(19, 'M1200510', 'HEX FLANGE BOLT M6x25', 'motorcycle', 8.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(20, 'K3060630', 'TCI CUM TCU UNIT', 'scooter', 1633.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(21, 'B1160150', 'TURN SIGNAL LAMP ASSY REAR LH-XLS/HD UPG', 'moped', 184.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(22, 'M1200660', 'CRPH SCR M5x16 ZNG', 'motorcycle', 6.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(23, 'K3060660', 'STARTER MOTOR', 'scooter', 3056.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(24, 'B1160180', 'TURN SIGNAL LAMP ASSY. FR. LH-XLS/HD UPG', 'moped', 202.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(25, 'M1200760', 'WOODRUFF KEY', 'motorcycle', 19.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(26, 'K3060680', 'IGNITION COIL ASSY', 'scooter', 677.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(27, 'B1160190', 'TURN SIGNAL LAMP ASSY FR RH XLS HD UPG', 'moped', 206.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(28, 'M1200780', 'STUD BOLT CYL HEAD', 'motorcycle', 11.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(29, 'K3070300', 'CLUTCH ASSY SHOE SET PEP/STREAK', 'scooter', 833.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(30, 'C8060020', 'SUPPRESSOR CAP ASSY', 'moped', 90.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(31, 'M7051070', 'GASKET EXH PIPE', 'motorcycle', 40.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(32, 'K3070310', 'PLATE COMP CLUTCH DRIVE', 'scooter', 147.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(33, 'P040730', 'ELEMENTAIRCLEANER', 'moped', 87.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(34, 'M7080920', 'SPROCKET 13T', 'motorcycle', 267.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(35, 'K3080670', 'FACE COMP MOVABLE DRIVEN NITRIDED', 'scooter', 603.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(36, 'P050130', 'PIPE COMP BAFFLE PAINTED', 'moped', 118.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(37, 'N1080110', 'GAUGE OIL LEVEL', 'motorcycle', 71.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(38, 'K3080690', 'SPRING MOVABLE DRIVEN', 'scooter', 90.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(39, 'P060150', 'COMBINED IGNITION COIL & CDI', 'moped', 543.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(40, 'N2081720', 'OIL SEAL GEAR SHIFT SHAFT', 'motorcycle', 26.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(41, 'K3080820', 'V-BELT DRIVE', 'scooter', 382.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(42, 'P070120', 'COVER CLUTCH MACHINED', 'moped', 1115.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(43, 'N2081740', 'RUBBER GEAR SHIFT PEDAL', 'motorcycle', 16.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(44, 'K3080900', 'DAMPER, MOVABLE DRIVE PLATE', 'scooter', 19.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(45, 'P070430', 'CLUTCH ASSY 70CC', 'moped', 517.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(46, 'N2081760', 'RUBBER KICK STARTER LEVER', 'motorcycle', 41.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(47, 'K3080970', 'SPACER MOVABLE DRIVEN PIN', 'scooter', 17.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(48, 'P070540', 'DRUM COMP CLUTCH XLN', 'moped', 486.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(49, 'N3060150', 'CAP ASSY SPARK PLUG', 'motorcycle', 128.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(50, 'K3080980', 'PIN MOVABLE DRIVEN', 'scooter', 26.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(51, 'P080410', 'STOPPER KICKSTARTER', 'moped', 16.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(52, 'N3080160', 'SPROCKET ENGINE 13T', 'motorcycle', 211.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(53, 'K3081240', 'GEAR KS DRIVENGEAR KS DRIVEN', 'scooter', 247.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(54, 'P080420', 'GASKET COVER CLUTCH', 'moped', 43.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(55, 'N3102420', 'OIL SEAL FRONT FORK', 'motorcycle', 74.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(56, 'K3081260', 'RATCHET NUT KICK STARTER', 'scooter', 129.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(57, 'P080460', 'GEAR COMP KICKSTARTER DRIVE', 'moped', 394.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(58, 'N3110990', 'AXLE FRONT 12x221 5', 'motorcycle', 198.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(59, 'K3081300', 'GEAR COMP KICKSTARTER DRIVE', 'scooter', 382.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(60, 'P080610', 'SHIM 11.2x18.5x0.5 OILED [TSDS0402]', 'moped', 5.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(61, 'N3130100', 'CUSHION', 'motorcycle', 15.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(62, 'K3081320', 'GEAR COMP KS IDLER', 'scooter', 407.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(63, 'P080950', 'SPACER ENGINE SPROCKET', 'moped', 75.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(64, 'N3150220', 'CUSHION BOTTOM', 'motorcycle', 27.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(65, 'K3081530', 'SPRING KS SHAFT', 'scooter', 45.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(66, 'P080970', 'SHAFT GEAR PRIMARY DRIVEN', 'moped', 231.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(67, 'N3150230', 'CUSHION UPPER', 'motorcycle', 27.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(68, 'K3082070', 'ROLLER COMP MOVABLE DRIVE', 'scooter', 59.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(69, 'P081100', 'SPROCKET ENGINE 13T', 'moped', 137.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(70, 'N3150280', 'SPECIAL BOLT M5', 'motorcycle', 19.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(71, 'K3082300', 'FACE COMP MOVABLE DRIVE NEW', 'scooter', 398.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(72, 'P081130', 'O RING KICK STARTER', 'moped', 14.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(73, 'N3150780', 'LOCK SET', 'motorcycle', 1094.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(74, 'K3082400', 'SHAFT COMP REAR WHEEL', 'scooter', 1418.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(75, 'P1003507L', 'FENDER FRONT MOSS GREEN', 'moped', 325.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(76, 'N3163510', 'BULB HEADLAMP', 'motorcycle', 162.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(77, 'K3082470', 'SHAFT CLUTCH NEW PEP', 'scooter', 746.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(78, 'P100360', 'SPRING FRONT FORK', 'moped', 135.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(79, 'N3170010', 'CABLE ASS BRAKE FR GX/GL/EDG/CITY/JIV/PH', 'motorcycle', 170.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(80, 'K3090230', 'SHOCK ABSORBER ASSY', 'scooter', 1306.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(81, 'P100480', 'HOSE CLIP - GAS / DIESEL', 'moped', 33.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(82, 'N3200010', 'BALL BEARING 12x37x12 C3 6301 RS1', 'motorcycle', 125.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(83, 'K3090380', 'SILENT BLOCK BUSH', 'scooter', 64.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(84, 'P100790', 'SPRING', 'moped', 92.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(85, 'N3200090', 'BALL BEARING 20x42x12 C3 6004 RS1', 'motorcycle', 142.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(86, 'K3100300', 'BRKT COMP LICENCE PLATE', 'scooter', 122.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(87, 'P1040080', 'CARBURATTOR ASSY', 'moped', 2248.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(88, 'N3322030', 'KIT VALVE', 'motorcycle', 1274.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(89, 'K3100330', 'OIL SEAL', 'scooter', 82.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(90, 'P1090200', 'CHAIN ADJUSTER SUB ASSEMBLY, L', 'moped', 41.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(91, 'N33225103C', 'KIT LEVER BR SIL', 'motorcycle', 556.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(92, 'K3101230', 'INNER TUBE FR FORK', 'scooter', 855.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(93, 'P1090210', 'CHAIN ADJUSTER SUB ASSEMBLY R', 'moped', 41.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(94, 'N5070360', 'HUB CLUTCH PHOENIX', 'motorcycle', 332.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(95, 'K3102890', 'LICENCE PLATE FRONT', 'scooter', 101.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(96, 'P110060', 'AXLE M12X1', 'moped', 128.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(97, 'N5070390', 'DISC PRESSURE CLUTCH PHOENIX', 'motorcycle', 265.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(98, 'K31102607D', 'RIM COMP WHEEL TITANIUM GREY', 'scooter', 707.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(99, 'P1160030', 'HEAD LAMP ASSY - XL SUPER', 'moped', 503.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(100, 'N5081370', 'SPRING KICK STARTER', 'motorcycle', 38.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(101, 'K3124320', 'CENTER STAND ASSY SCOOTY PEP', 'scooter', 1345.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(102, 'P1160040', 'LAMP ASSY REAR COMBI 12 V 70CC NEW', 'moped', 268.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(103, 'N5121610', 'SPRING PROP STAND', 'motorcycle', 21.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(104, 'K3140060', 'AUTO FUEL COCK ASSY', 'scooter', 503.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(105, 'P1160120', 'WIRING HARNESS', 'moped', 367.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(106, 'N5150300', 'LOCK SET ES', 'motorcycle', 1107.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(107, 'K3140120', 'CAP ASSY FUEL TANK PEP+ ZEST', 'scooter', 61.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(108, 'P1205107L', 'FENDER REAR MOSS GREEN', 'moped', 542.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(109, 'N5170120', 'CABLE THROTTLE PHOENIX', 'motorcycle', 200.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(110, 'K3140170', 'FUEL TANK COMP - PEP & PEP+', 'scooter', 796.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(111, 'P1320060', 'HANDLE BAR DAMPER KIT XL SUPER', 'moped', 98.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(112, 'N5170130', 'CABLE ASSY CHOKE 617.5 54.5 PHOENIX', 'motorcycle', 156.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(113, 'K3150250', 'BRAKE LEVER LH', 'scooter', 88.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(114, 'P1320070', 'ENGINE OIL SEAL KIT XLS XLD SPORT', 'moped', 72.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(115, 'N5170140', 'CABLE ASSY CLUTCH PHX/VIC/CITY+', 'motorcycle', 251.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(116, 'K3150260', 'BRAKE LEVER RH', 'scooter', 90.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(117, 'P1320210', 'SWINGARM KIT - XL SUPER & HD', 'moped', 1340.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(118, 'N5322240', 'SET PLATE CLUTCH DRIVE4 PHX VIC CITY', 'motorcycle', 621.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(119, 'K3160380', 'SWITCH HORN', 'scooter', 118.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(120, 'P1320280', 'CYLINDER BLOCK & PISTON KIT (VER) -XLS', 'moped', 2271.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(121, 'N5322250', 'SET PLATE CLUTCH DRIVEN-3 PHNX/VIC/CITY+', 'motorcycle', 212.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(122, 'K3160390', 'SWITCH STARTER', 'scooter', 87.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(123, 'P140320', 'FUEL TAP ASSLY -M14', 'moped', 136.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(124, 'N6150490', 'HANDLE BAR DISC', 'motorcycle', 875.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(125, 'K3160500', 'BULB HOLDER HEAD LAMP', 'scooter', 91.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(126, 'P150510', 'MIRROR ASSY XL SUPER RH & LH COMMON', 'moped', 115.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(127, 'N8030330', 'GASKET COVER CLUTCH', 'motorcycle', 98.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(128, 'K3160520', 'Bulb Position Lamp (Parking)', 'scooter', 48.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(129, 'P160160', 'HORN ASSY 12V (REG)', 'moped', 182.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(130, 'N8060170', 'SUPPRESSOR CAP ASSY', 'motorcycle', 129.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(131, 'K3160670', 'FUEL SENDER UNIT', 'scooter', 488.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(132, 'P160460', 'H L BULB 12V 3.5/35', 'moped', 64.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(133, 'N8160480', 'CONTROL LEVER ASSY RH STAR CITY ES', 'motorcycle', 427.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(134, 'K3160690', 'STARTER RELAY', 'scooter', 387.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(135, 'P160520', 'COMBINED REGULATOR', 'moped', 517.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(136, 'N8161130', 'CONTROL SWITCH ASSY LH - CITY 110', 'motorcycle', 726.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(137, 'K3160920', 'ILLUMINATING RING', 'scooter', 30.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(138, 'P170050', 'CABLE ASSY THROTTLE XL SUPER/HD', 'moped', 170.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(139, 'N8170040', 'CABLE ASSY CLUTCH STAR CITY BAS DLX CVTI', 'motorcycle', 223.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(140, 'K3170020', 'CABLE ASSY BRAKE REAR PEP STREAK', 'scooter', 274.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(141, 'P170060', 'CABLE ASSY STARTER XL SUPER/HD', 'moped', 100.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(142, 'N8170180', 'CABLE ASSY FR BRAKE STAR SPORT CVTI', 'motorcycle', 230.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(143, 'K3170030', 'CABLE ASSY BRAKE FRONT PEP/STREAK', 'scooter', 170.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(144, 'P170080', 'CABLE ASSY SPEEDOMETER XL HD BAS UPG', 'moped', 118.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(145, 'N8170190', 'CABLE ASSY CLUTCH SPORT DLX/CVTI', 'motorcycle', 207.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(146, 'K3170040', 'CABLE ASSY SPEEDO PEP/STREAK/WEGO DISC', 'scooter', 161.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(147, 'P170120', 'CABLE ASSY BRAKE FRONT XL SUPER/HD UPG', 'moped', 120.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(148, 'N8200750', 'BALL BEARING 6205 25 52 15 1', 'motorcycle', 233.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(149, 'K3170050', 'CABLE ASSY THROTTLE PEP/STREAK', 'scooter', 327.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(150, 'P180470', 'BASE GASKET', 'moped', 15.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(151, 'N8211780', 'LOCK SET', 'motorcycle', 1184.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(152, 'K3170070', 'CABLE ASSY SEAT LOCK', 'scooter', 53.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(153, 'P200110', 'OILSEAL 20X47X6 TYPE A', 'moped', 27.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(154, 'N8320060', 'FOOT REST ASSY', 'motorcycle', 697.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(155, 'K3170110', 'CABLE ASSY THROTTLE STREAK W/O TPS', 'scooter', 295.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(156, 'P200270', 'CRPH SCR M6 12 6 8 ZNG TSDS0203', 'moped', 5.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(157, 'N8320070', 'STEERING CONE KIT STAR/SPORT/CITY/APACHE', 'motorcycle', 488.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(158, 'K3200770', 'BALL BEARING 6201 RS1 C3 MTF9', 'scooter', 138.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(159, 'P3090210', 'FOOTREST LH XL SUPER', 'moped', 171.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(160, 'N8323690', 'CHN & SPKT KIT SPORT CVTI -13/39/108L', 'motorcycle', 886.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(161, 'K3200830', 'RETAINER CLIP M5', 'scooter', 17.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(162, 'P3090240', 'FOOTREST RH - XL SUPER', 'moped', 171.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(163, 'N8323700', 'CHAINCASE SET -SPORT CVTI', 'motorcycle', 549.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(164, 'K3200840', 'RETAINER CLIP NUT M6', 'scooter', 14.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(165, 'P3110080', 'WHEEL RIM WMO 1.5 -16', 'moped', 513.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(166, 'N8324120', 'KIT ENGINE OILSEAL', 'motorcycle', 250.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(167, 'K3200970', 'BALL BEARING 6005Z 25x47x12', 'scooter', 160.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(168, 'P3160020', 'BULB HOLDER ASSY', 'moped', 59.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(169, 'N8324820', 'CHN & SPKT KIT JIVE-14/40/114L', 'motorcycle', 959.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(170, 'K3200980', 'WHEEL SHAFT BALL BEARING', 'scooter', 240.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(171, 'P3210210', 'LOCK SET XL SUPER HD', 'moped', 826.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(172, 'N8325230', 'KIT VALVE INL & EXH-(STAR,VIC,CEN,JIV)AL', 'motorcycle', 510.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(173, 'K3211290', 'LOCKSET', 'scooter', 528.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(174, 'P3210220', 'LOCK SET NEW', 'moped', 721.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(175, 'N8325240', 'STEERING BALLS KIT/WEGO/APACH/MAX4R/JIVE', 'motorcycle', 50.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(176, 'K3310260', 'GASKET KIT ENGINE PEP+/STREAK', 'scooter', 549.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(177, 'P321300', 'STEERING CONE KIT(XL,CHAMP,XL SUP,SPORT)', 'moped', 425.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(178, 'N9060280', 'SUPPRESSOR CAP', 'motorcycle', 169.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(179, 'K3320100', 'KIT MOVABLE DRIVE ASSY', 'scooter', 838.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(180, 'P3320570', 'KIT KICKSTARTER XL SUPER NEW 8 T', 'moped', 387.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(181, 'N9060290', 'REGULATOR', 'motorcycle', 870.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(182, 'K3320110', 'STEERING CONE KIT STREAK/PEP/PEP+', 'scooter', 553.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(183, 'P6010050', 'PACKING SEAL, COVER CYLINDER', 'moped', 281.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(184, 'N9070260', 'CABLE ASSY CLUTCH', 'motorcycle', 326.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(185, 'K3320130', 'KIT ENGINE PEP+/STREAK', 'scooter', 364.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(186, 'P6010120', 'GASKET CYL HEAD', 'moped', 307.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(187, 'N9070280', 'CABLE ASSY CLUTCH', 'motorcycle', 254.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(188, 'K3320140', 'KIT SPACER & PIN MOVABLE DRIVEN', 'scooter', 101.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(189, 'P6010130', 'GASKET CYLINDER', 'moped', 44.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(190, 'N9091760', 'SHOCK ABSORBER RH BLACK SPRING - RTR', 'motorcycle', 1968.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(191, 'K3320320', 'NEEDLE ASSY', 'scooter', 481.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(192, 'P6010150', 'CHAIN CAMSHAFT', 'moped', 189.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(193, 'N9091770', 'SHOCK ABSORBER LH BLACK SPRING - RTR EXP', 'motorcycle', 1968.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(194, 'K3320330', 'FLOAT ASSY', 'scooter', 167.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(195, 'P6030070', 'GASKET CLUTCH COVER', 'moped', 50.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(196, 'N9100840', 'CAP LOCKNUT', 'motorcycle', 17.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(197, 'K3320360', 'SEAL FLOAT BODY', 'scooter', 67.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(198, 'P6030170', 'COVER CLUTCH', 'moped', 1089.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(199, 'N9101820', 'OIL SEAL SHOWA', 'motorcycle', 177.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(200, 'K3321460', 'SPRING FR FORK', 'scooter', 180.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(201, 'P6040030', 'CARBURETTOR', 'moped', 2277.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(202, 'N9111300', 'KIT PAD ASSY -APACHE/RTR(FRONT DISC)3040', 'motorcycle', 390.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(203, 'K3321520', 'STATOR ASSY WEGO', 'scooter', 1211.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(204, 'P6080050', 'LEVER KICKSTARTER ASSY', 'moped', 753.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(205, 'N9111340', 'DISC PLATE 200 MM REAR', 'motorcycle', 1211.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(206, 'K3321640', 'KIT VALVE INL & EXH - PEP/PEP+/STREAK', 'scooter', 700.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(207, 'P6080090', 'SPROCKET ENGN', 'moped', 129.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(208, 'N9111800', 'SPEED SENSOR APACHE RTR', 'motorcycle', 717.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(209, 'K3321650', 'STEERING BALLS KIT PEP/PEP+/STREAK', 'scooter', 42.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(210, 'P6080260', 'LIFTER RATCHET', 'moped', 53.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(211, 'N9111840', 'SHAFT COMP BRAKE PEDAL', 'motorcycle', 514.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(212, 'K3321660', 'REAR BRAKE CABEL KIT - PEP ALL/STREAK', 'scooter', 276.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(213, 'P6100100', 'SPRING FR FORK', 'moped', 143.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(214, 'N9111890', 'DISC PLATE FRONT - RTR', 'motorcycle', 1686.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(215, 'K3321940', 'KIT TENSIONER & GUIDE CAM CHAIN PEP/STRK', 'scooter', 392.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(216, 'P6110300', 'BRAKE SHOE SET', 'moped', 198.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(217, 'N9112010', 'BRAKE PEDAL ASSY', 'motorcycle', 714.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(218, 'K3322540', 'KIT CYL BLOCK & PISTON PEP+BS6', 'scooter', 2168.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(219, 'P6120810', 'RIDER FOOTREST SUB ASSY FR', 'moped', 982.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(220, 'N9112070', 'MASTER CYLINDER ASSY RR', 'motorcycle', 1596.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(221, 'K3322570', 'KIT TWELVE K SERVICE PEP+ BS6', 'scooter', 212.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(222, 'P6140080', 'FUEL COCK ASSY', 'moped', 394.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(223, 'N9114060', 'ABSORBER RR WHEEL', 'motorcycle', 217.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(224, 'K4060170', 'IGNITION COIL SUB ASSY JUPITER/ZEST BSVI', 'scooter', 645.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(225, 'P6140180', 'FUEL PUMP ASSY', 'moped', 5098.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(226, 'N9115100', 'MASTER CYL ASSY FR', 'motorcycle', 2007.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(227, 'K4080050', 'FACE MOVABLE DRIVE COMP', 'scooter', 355.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(228, 'P6150030', 'CONTROL LEVER ASSY L', 'moped', 620.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(229, 'N9121790', 'PIN PILLION FOOTREST NEW', 'motorcycle', 45.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(230, 'K4080150', 'PLUG OIL DRAIN', 'scooter', 55.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(231, 'P6150040', 'CONTROL LEVER ASSY R', 'moped', 371.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(232, 'N9123920', 'RIDER FOOTPEG ASSY RH RTR', 'motorcycle', 376.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(233, 'K4110050', 'WHEEL RIM COMP 10 90', 'scooter', 978.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(234, 'P6170010', 'CABLE THROTTLE . DRUM ASSY', 'moped', 155.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(235, 'N9123930', 'RIDER FOOTPEG ASSY LH RTR', 'motorcycle', 414.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(236, 'K4110140', 'VALVE TUBELESS TYRE JUPITER', 'scooter', 66.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(237, 'P6170020', 'CABLE ASSY CHOKE 860.0 47.0', 'moped', 78.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(238, 'N91504403C', 'LEVER ASSY CLUTCH-RTR', 'motorcycle', 413.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(239, 'K4150070', 'LOCK SET ES', 'scooter', 644.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(240, 'P6170030', 'CABLE ASSY BRAKE REAR', 'moped', 278.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(241, 'N91505203C', 'CLUTCH LEVER -RTR', 'motorcycle', 182.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(242, 'K4150100', 'SEAT LATCH ASSY', 'scooter', 123.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(243, 'P6170050', 'CABLE ASSY BRAKE FRONT', 'moped', 170.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(244, 'N9151220', 'DAMPER ASSY HANDLE BAR -RTR', 'motorcycle', 309.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(245, 'K4150130', 'CONTROL LEVER ASSY L', 'scooter', 648.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(246, 'P6170100', 'CABLE THROTTLE ASSY', 'moped', 200.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(247, 'N9151910', 'LOCK SET', 'motorcycle', 2020.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(248, 'K4160540', 'CORDSET FUEL PUMP', 'scooter', 175.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(249, 'P6220500', 'MUDFLAP REAR', 'moped', 38.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(250, 'N9160840', 'HORN RH', 'motorcycle', 332.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(251, 'K4170090', 'CABLE THROTTLE ASSY', 'scooter', 247.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(252, 'P6221860', 'MIRROR ASSY RH', 'moped', 119.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(253, 'N9160850', 'HORN LH', 'motorcycle', 332.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(254, 'K6010540', 'TENSIONER CAMCHAIN - WEGO', 'scooter', 114.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(255, 'P6320120', 'KIT OILSEAL', 'moped', 250.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(256, 'N9161260', 'RELAY PASS BY ASSY', 'motorcycle', 275.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(257, 'K6010550', 'GUIDE CAMCHAIN WEGO', 'scooter', 134.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(258, 'P6320130', 'KIT MAJOR GASKET ENGINE', 'moped', 556.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(259, 'N9170250', 'CLUTCH CABLE APACHE 160/180/EFI', 'motorcycle', 204.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(260, 'K6011090', 'SPARK PLUG BS4', 'scooter', 115.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(261, 'P6320140', 'KIT CHAIN & SPROCKET- XL 100-13/42/104L', 'moped', 1052.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(262, 'N9220490', 'NUMBER PLATE ILLUMINATOR', 'motorcycle', 224.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(263, 'K6020030', 'CRANKSHAFT ASSY WEGO', 'scooter', 4521.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(264, 'P6320320', 'FLOAT NEEDLE', 'moped', 118.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(265, 'N9221070', 'GRIP LH -RTR', 'motorcycle', 95.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(266, 'K6060120', 'IGNITION COIL - WEGO', 'scooter', 725.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(267, 'P6320640', 'KIT CHAIN & SPROCKET 110 DIA BRAKE', 'moped', 1171.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(268, 'N9321940', 'PROP STAND KIT - RTR', 'motorcycle', 272.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(269, 'K6070300', 'CLUTCH ASSY WEGO/JUPITER', 'scooter', 1633.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(270, 'P7010070', 'CAMSHAFT COMP', 'moped', 1114.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(271, 'N9322020', 'KIT LEVER RH RTR', 'motorcycle', 357.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(272, 'K6070310', 'HOUSING COMP CLUTCH WEGO', 'scooter', 778.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(273, 'P7010080', 'GUIDE CAMCHAIN PLAS', 'moped', 109.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(274, 'N9322030', 'KIT HOSE ASSY -RTR', 'motorcycle', 768.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(275, 'K6070320', 'NUT CLUTCH SHOE WEGO', 'scooter', 38.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(276, 'P7010090', 'TENSIONER CAMCHAIN PLAS', 'moped', 124.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(277, 'N9322710', 'CHN SPKT KIT-RTR REF&EFI-13/44/124L160', 'motorcycle', 1391.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(278, 'K6070460', 'V BELT', 'scooter', 854.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(279, 'P7060030', 'IGNITION COIL', 'moped', 581.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(280, 'N9322980', 'FUSE 10 A', 'motorcycle', 11.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(281, 'K6080310', 'ROLLER COMP MOVABLE DRIVE - WEGO', 'scooter', 67.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(282, 'P7080010', 'OIL FILTER', 'moped', 56.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(283, 'N9323050', 'CHN SPKT KIT RTR180 14 46 130L', 'motorcycle', 1474.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(284, 'K6080370', 'FACE COMP FIXED DRIVE - WEGO', 'scooter', 521.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(285, 'P7150010', 'CONTROL LEVER ASSY R', 'moped', 638.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(286, 'N9323800', 'KIT VALVE INL EXH APA150 EFI ALL WEG', 'motorcycle', 753.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(287, 'K6080750', 'GEAR COMP KS DRIVE - WEGO', 'scooter', 345.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(288, 'P7150030', 'LOCK SET ES', 'moped', 829.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(289, 'N9323810', 'KIT VALVE INL EXH APA 160 180 ALL', 'motorcycle', 809.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(290, 'K6080870', 'BENDIX DRIVE - WEGO', 'scooter', 1390.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(291, 'P7150090', 'CONTROL LEVER ASSY L', 'moped', 754.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(292, 'N9324370', 'KIT TENSIONER AND GUIDE CAM CHAIN APACHE', 'motorcycle', 572.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(293, 'K6081020', 'GASKET COVER BREATHER - WEGO', 'scooter', 30.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(294, 'P7150280', 'CONTROL LEVER ASSY R ES', 'moped', 851.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(295, 'N9325190', 'KIT STEERING CONE', 'motorcycle', 652.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(296, 'P7150290', 'CONTROL LEVER ASSY L', 'moped', 825.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(297, 'N9326260', 'CHN SPKT KIT 160 4V (13x138x44)', 'motorcycle', 2385.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44'),
(298, '0332275', 'SCREW CRPH M6x16 6.8 ZNK', 'moped', 6.00, '2025-09-29 12:11:44', '2025-09-29 12:11:44');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `scooter_products`
--
ALTER TABLE `scooter_products`
  ADD CONSTRAINT `scooter_products_ibfk_1` FOREIGN KEY (`scooter_id`) REFERENCES `scooters` (`scooter_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
