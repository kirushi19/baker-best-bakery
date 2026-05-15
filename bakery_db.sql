-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 04, 2025 at 11:08 AM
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
-- Database: `bakery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password_hash`, `email`, `full_name`, `created_at`) VALUES
(1, 'kirushiyan', '$2a$12$O.utG3IlvSiCz5Dz.Sqj0uC6MKb0BrFCkVNhJ7LXMipkkw8rXubdC', 'kiru@email.com', 'Kirushiyan', '2025-11-03 09:18:19');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `contact_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `subject`, `message`, `contact_date`, `status`) VALUES
(2, 'kirushiyan', 'kirushiyan200418@gmail.com', 'msd cm,', 'superbb bakeyy', '2025-11-04 15:41:45', 'unread'),
(3, 'vijayan kirushiyan', 'kirushiyan200418@gmail.com', 'nooo', 'noo', '2025-11-06 05:04:10', 'unread'),
(4, 'vijayan kirushiyan', 'arathy@bcas.lk', 'msd cm,', 'jkvhvhjvgj', '2025-11-20 11:24:59', 'unread'),
(5, 'vijayan kirushiyan', 'arathy@bcas.lk', 'fvgbn', 'sffdghjk', '2025-12-03 09:35:32', 'unread');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `product_type` varchar(255) DEFAULT NULL,
  `cart_items` text,
  `quantity` int DEFAULT NULL,
  `required_date` date NOT NULL,
  `delivery_option` varchar(20) DEFAULT NULL,
  `special_requests` text,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `order_status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `order_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `phone`, `email`, `product_type`, `cart_items`, `quantity`, `required_date`, `delivery_option`, `special_requests`, `subtotal`, `delivery_fee`, `total_amount`, `order_status`, `order_date`) VALUES
(3, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'cheese-cake', NULL, 1, '2025-12-12', NULL, 'extra cheese', NULL, NULL, NULL, 'completed', '2025-11-04 06:32:50'),
(4, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Glazed Donuts', NULL, 1, '2025-12-12', NULL, 'ball', NULL, NULL, NULL, 'completed', '2025-11-06 05:01:33'),
(5, 'vijayan kjjjjj', '0773809218', 'kirushiyan200418@gmail.com', 'myyyyy', NULL, 1, '2025-12-12', NULL, 'gjgajkdgdjkkas', NULL, NULL, NULL, 'completed', '2025-11-06 05:51:15'),
(6, 'vijayan kjjjjj', '0773809218', 'kirushiyan200418@gmail.com', 'Curry Bun', NULL, 1, '2025-12-12', NULL, '', NULL, NULL, NULL, 'completed', '2025-11-06 07:53:11'),
(7, 'vijayan kjjjjj', '0773809218', 'kirushiyan200418@gmail.com', 'Birthday Cake', NULL, 1, '2025-12-12', NULL, 'vbdbg', NULL, NULL, NULL, 'completed', '2025-11-06 10:35:42'),
(8, 'vijayan kjjjjj', '0773809218', 'kirushiyan200418@gmail.com', 'Slice Bread', NULL, 1, '2025-12-12', NULL, '', NULL, NULL, NULL, 'pending', '2025-11-06 10:37:15'),
(9, 'thugi', 'akka', 'kirushiyan200418@gmail.com', 'Bread', NULL, 1, '2025-12-21', NULL, '', NULL, NULL, NULL, 'completed', '2025-11-06 10:40:55'),
(10, 'mithu', '0773809218', 'm@gmail.com', 'Slice Bread', NULL, 1, '2025-11-12', NULL, 'fast delivery', NULL, NULL, NULL, 'completed', '2025-11-10 06:56:22'),
(11, 'mathusan', '0778968191', 'mathu@gmail.com', 'Donuts', NULL, 1, '2025-11-17', NULL, 'uigGULSGDHYAjsd', NULL, NULL, NULL, 'completed', '2025-11-15 10:56:17'),
(12, 'Test Customer', '1234567890', NULL, 'Test Product', NULL, 1, '0000-00-00', NULL, NULL, NULL, NULL, NULL, 'pending', '2025-11-20 11:16:05'),
(13, 'Test Customer', '1234567890', NULL, 'Test Product', NULL, 1, '0000-00-00', NULL, NULL, NULL, NULL, NULL, 'completed', '2025-11-20 11:16:07'),
(14, 'ragiooo', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"image\":\"1762411201_galwhitebread.webp\"}}', 1, '2025-11-21', 'pickup', 'loves', 130.00, 0.00, 130.00, 'completed', '2025-11-20 11:24:00'),
(15, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":2,\"total\":260,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"},\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":2,\"total\":3000,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"},\"24\":{\"id\":24,\"name\":\"Brownie\",\"price\":150,\"quantity\":1,\"total\":150,\"image\":\"1762409920_galbrownie.webp\",\"description\":\"Melt your heart with every chocolate bite\"},\"29\":{\"id\":29,\"name\":\"Burger\",\"price\":600,\"quantity\":1,\"total\":600,\"image\":\"1762410444_galburger.jpg\",\"description\":\"A burger a day keeps the hunger away\"},\"27\":{\"id\":27,\"name\":\"Cream Bun\",\"price\":120,\"quantity\":1,\"total\":120,\"image\":\"1762410285_galcreambun.jpg\",\"description\":\"Soft, sweet, and filled with creamy delight\"},\"35\":{\"id\":35,\"name\":\"Chicken Pastries\",\"price\":140,\"quantity\":1,\"total\":140,\"image\":\"1762410989_galpastries.jpg\",\"description\":\"Crispy, and filled with chicken\"},\"42\":{\"id\":42,\"name\":\"Butter Cake\",\"price\":80,\"quantity\":1,\"total\":80,\"image\":\"1762411555_galbuttercake.webp\",\"description\":\"Every bite brings a buttery smile\"},\"25\":{\"id\":25,\"name\":\"Chip Cookies\",\"price\":50,\"quantity\":1,\"total\":50,\"image\":\"1762410020_galchipcookies.webp\",\"description\":\"Every bite loaded with choco-chip love\"}}', 1, '2025-11-24', 'delivery', 'ondum thevai illai', 4400.00, 50.00, 4450.00, 'completed', '2025-11-23 08:31:53'),
(16, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":2,\"total\":260,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-24', 'pickup', '', 260.00, 0.00, 260.00, 'pending', '2025-11-23 08:32:27'),
(17, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-25', 'delivery', 'bhjvhj', 130.00, 50.00, 180.00, 'pending', '2025-11-23 08:33:20'),
(18, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-29', 'pickup', 'n', 130.00, 0.00, 130.00, 'pending', '2025-11-23 08:40:50'),
(19, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":1,\"total\":1500,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"}}', 1, '2025-11-27', 'pickup', 'gu', 1500.00, 0.00, 1500.00, 'pending', '2025-11-23 08:42:19'),
(20, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"},\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":1,\"total\":1500,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"},\"29\":{\"id\":29,\"name\":\"Burger\",\"price\":600,\"quantity\":1,\"total\":600,\"image\":\"1762410444_galburger.jpg\",\"description\":\"A burger a day keeps the hunger away\"}}', 3, '2025-11-27', 'delivery', 'what', 2230.00, 50.00, 2280.00, 'completed', '2025-11-23 08:48:32'),
(21, 'ckch', '0771707043', 'assiment002@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-27', 'pickup', 'kjhg', 130.00, 0.00, 130.00, 'completed', '2025-11-23 08:58:01'),
(22, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"},\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":1,\"total\":1500,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"}}', 1, '2025-11-27', 'pickup', 'bh', 1630.00, 0.00, 1630.00, 'pending', '2025-11-24 15:57:17'),
(23, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":4,\"total\":520,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"},\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":2,\"total\":3000,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"},\"24\":{\"id\":24,\"name\":\"Brownie\",\"price\":150,\"quantity\":3,\"total\":450,\"image\":\"1762409920_galbrownie.webp\",\"description\":\"Melt your heart with every chocolate bite\"}}', 1, '2025-11-27', 'pickup', '-098765432456789', 3970.00, 0.00, 3970.00, 'pending', '2025-11-24 16:11:11'),
(24, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"},\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":1,\"total\":1500,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"}}', 1, '2025-11-29', 'pickup', '', 1630.00, 0.00, 1630.00, 'pending', '2025-11-24 16:17:27'),
(25, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":2,\"total\":260,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-27', 'pickup', 'kjhg', 260.00, 0.00, 260.00, 'pending', '2025-11-25 13:19:55'),
(26, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-30', 'pickup', 'kjhg', 130.00, 0.00, 130.00, 'pending', '2025-11-25 13:29:09'),
(27, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-28', 'pickup', 'kjhg', 130.00, 0.00, 130.00, 'pending', '2025-11-25 13:30:57'),
(28, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":2,\"total\":260,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-07', 'pickup', '', 260.00, 0.00, 260.00, 'pending', '2025-11-25 13:46:24'),
(29, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-05', 'pickup', '', 130.00, 0.00, 130.00, 'pending', '2025-11-25 13:48:03'),
(30, 'jenany', '0771707043', 'arathy@bcas.lk', 'Multiple Items', '{\"24\":{\"id\":24,\"name\":\"Brownie\",\"price\":150,\"quantity\":1,\"total\":150,\"image\":\"1762409920_galbrownie.webp\",\"description\":\"Melt your heart with every chocolate bite\"}}', 1, '2025-12-07', 'pickup', '', 150.00, 0.00, 150.00, 'pending', '2025-11-25 13:49:01'),
(31, 'supal', '0771707043', 'assiment002@gmail.com', 'Multiple Items', '{\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":1,\"total\":1500,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"}}', 1, '2025-12-06', 'pickup', '', 1500.00, 0.00, 1500.00, 'pending', '2025-11-25 13:53:07'),
(32, 'supal', '0771707043', 'assiment002@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-06', 'pickup', ';lkjhgfdghjkjhgfbhn', 130.00, 0.00, 130.00, 'completed', '2025-11-25 13:57:12'),
(33, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-29', 'pickup', '', 130.00, 0.00, 130.00, 'pending', '2025-11-27 11:09:23'),
(34, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-30', 'pickup', '', 130.00, 0.00, 130.00, 'pending', '2025-11-29 13:48:33'),
(35, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-11-30', 'pickup', '', 130.00, 0.00, 130.00, 'pending', '2025-11-29 13:51:24'),
(36, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"24\":{\"id\":24,\"name\":\"Brownie\",\"price\":150,\"quantity\":1,\"total\":150,\"image\":\"1762409920_galbrownie.webp\",\"description\":\"Melt your heart with every chocolate bite\"}}', 1, '2025-11-30', 'pickup', '', 150.00, 0.00, 150.00, 'pending', '2025-11-30 05:49:09'),
(37, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-20', 'pickup', '', 130.00, 0.00, 130.00, 'pending', '2025-12-02 05:25:48'),
(38, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-27', 'pickup', 'dfgh', 130.00, 0.00, 130.00, 'pending', '2025-12-03 09:18:52'),
(39, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-27', 'pickup', 'edrfgvh', 130.00, 0.00, 130.00, 'pending', '2025-12-03 09:23:49'),
(40, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"46\":{\"id\":46,\"name\":\"Birthday Cake\",\"price\":1500,\"quantity\":1,\"total\":1500,\"image\":\"1762412173_galbirthdaycake.jpg\",\"description\":\"Celebrate the moment with a slice of joy\"},\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-27', 'pickup', 'hj', 1630.00, 0.00, 1630.00, 'pending', '2025-12-03 09:31:18'),
(41, 'vijayan kirushiyan', '0773809218', 'kirushiyan200418@gmail.com', 'Multiple Items', '{\"38\":{\"id\":38,\"name\":\"Bread\",\"price\":130,\"quantity\":1,\"total\":130,\"image\":\"1762411201_galwhitebread.webp\",\"description\":\"From oven to heart\"}}', 1, '2025-12-27', 'pickup', 'werdtfghj', 130.00, 0.00, 130.00, 'pending', '2025-12-03 09:38:23');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price_range` varchar(50) NOT NULL,
  `description` text,
  `image_url` varchar(255) DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `image_filename` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price_range`, `description`, `image_url`, `is_available`, `created_at`, `image_filename`) VALUES
(37, 'Wheat Bread', 'Breads', '230', 'The perfect balance of taste and nutrition', NULL, 1, '2025-11-06 06:39:05', '1762411145_galwhole-wheat-bread-21.jpg'),
(36, 'Roast Bread', 'Breads', 'Rs40', 'Baked to golden perfection', NULL, 1, '2025-11-06 06:37:52', '1762411072_galroastbread.webp'),
(25, 'Chip Cookies', 'Cookies', 'Rs50', 'Every bite loaded with choco-chip love', NULL, 1, '2025-11-06 06:20:20', '1762410020_galchipcookies.webp'),
(24, 'Brownie', 'Cookies', 'Rs150', 'Melt your heart with every chocolate bite', NULL, 1, '2025-11-06 06:18:40', '1762409920_galbrownie.webp'),
(26, 'Chocolate Cookies', 'Cookies', 'Rs80', 'A little crunch, a lot of chocolate comfort', NULL, 1, '2025-11-06 06:23:34', '1762410214_galchcoolies.jpg'),
(27, 'Cream Bun', 'Pastries', 'Rs120', 'Soft, sweet, and filled with creamy delight', NULL, 1, '2025-11-06 06:24:45', '1762410285_galcreambun.jpg'),
(28, 'Egg Bun', 'Pastries', 'Rs200', 'Soft bun, golden egg', NULL, 1, '2025-11-06 06:26:12', '1762410372_galeggbun.jpg'),
(29, 'Burger', 'Pastries', 'Rs600', 'A burger a day keeps the hunger away', NULL, 1, '2025-11-06 06:27:24', '1762410444_galburger.jpg'),
(30, 'Curry Bun', 'Pastries', 'Rs90', 'Soft bun outside, spicy surprise inside', NULL, 1, '2025-11-06 06:29:02', '1762410542_galcurrybun.jpg'),
(31, 'Tea Bun', 'Pastries', 'Rs60', 'Your tea’s best friend in every bite', NULL, 1, '2025-11-06 06:30:30', '1762410630_galteabun.jpeg'),
(32, 'Donuts', 'Breads', 'Rs180', 'Round, soft, and full of happiness!', NULL, 1, '2025-11-06 06:32:39', '1762410759_galdonuts.webp'),
(33, 'Cinnamon Roll', 'Breads', 'Rs200', 'Sweet, soft, and swirled with love', NULL, 1, '2025-11-06 06:33:53', '1762410833_galcinnamonrolls1.jpg'),
(34, 'Egg Puffs', 'Breads', 'Rs170', 'A golden treat for your snack cravings', NULL, 1, '2025-11-06 06:34:55', '1762410895_galeggpuffs.jpg'),
(35, 'Chicken Pastries', 'Breads', 'Rs140', 'Crispy, and filled with chicken', NULL, 1, '2025-11-06 06:36:29', '1762410989_galpastries.jpg'),
(38, 'Bread', 'Breads', 'Rs130', 'From oven to heart', NULL, 1, '2025-11-06 06:40:01', '1762411201_galwhitebread.webp'),
(39, 'Slice Bread', 'Breads', 'Rs250', 'Freshly baked slices for happy faces.', NULL, 1, '2025-11-06 06:41:58', '1762411318_Galslicebread.webp'),
(40, 'Vanila Sponge Cake', 'Cakes', 'Rs160', 'Pure vanilla goodness in every bite', NULL, 1, '2025-11-06 06:43:19', '1762411399_galvanilaspongecake.jpg'),
(41, 'Chocolate Cake', 'Cakes', 'Rs300', 'A slice of heaven for every chocolate lover', NULL, 1, '2025-11-06 06:44:44', '1762411484_galchocalatecake.webp'),
(42, 'Butter Cake', 'Cakes', 'Rs80', 'Every bite brings a buttery smile', NULL, 1, '2025-11-06 06:45:55', '1762411555_galbuttercake.webp'),
(43, 'Cup Cake', 'Cakes', 'Rs200', 'A little cup of joy in every bite', NULL, 1, '2025-11-06 06:48:33', '1762411713_galcupcake.webp'),
(44, 'Cheese Cake', 'Cakes', 'Rs350', 'Creamy, dreamy, and cheesy!', NULL, 1, '2025-11-06 06:52:56', '1762411976_galcheesecake.jpg'),
(45, 'Valentines Cake', 'Cakes', 'Rs2500 - Rs7000', 'Celebrate your sweetest moments together', NULL, 1, '2025-11-06 06:54:45', '1762412085_galvalentinescake.webp'),
(46, 'Birthday Cake', 'Cakes', 'Rs1500 - Rs15000', 'Celebrate the moment with a slice of joy', NULL, 1, '2025-11-06 06:56:13', '1762412173_galbirthdaycake.jpg'),
(48, 'Wedding Cake', 'Cakes', 'Rs10000 - Rs25000', 'Make your special day sweeter with every layer', NULL, 1, '2025-11-06 06:59:23', '1762412363_galwedding.jpg');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
