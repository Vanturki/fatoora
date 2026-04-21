-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Generation Time: May 08, 2025 at 04:38 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fatoora`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) NOT NULL,
  `calories` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `description`, `price`, `category`, `created_at`, `image`, `calories`) VALUES
(1, 'Classic Burger', 'Beef patty with cheese, lettuce, and tomato', 18.00, 'burger', '2025-04-08 08:08:29', 'img/Classic-Burger.png', 550),
(2, 'Spicy Chicken Burger', 'Grilled spicy chicken with special sauce', 22.00, 'burger', '2025-04-08 08:08:29', 'img/Spicy-Chicken-Burger.jpg', 480),
(3, 'French Fries', 'Crispy golden potato fries', 8.00, 'side', '2025-04-08 08:08:29', 'img/French-Fries.png', 560),
(4, 'Curly Fries', 'Seasoned curly fries with paprika', 10.00, 'side', '2025-04-08 08:08:29', 'img/Curly-Fries.png', 740),
(5, 'Pepsi', 'Chilled soft drink', 5.00, 'drink', '2025-04-08 08:08:29', 'img/Pepsi.png', 250),
(6, 'Orange Juice', 'Freshly squeezed orange juice', 6.00, 'drink', '2025-04-08 08:08:29', 'img/Orange-Juice.png', 120);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','completed','cancelled') DEFAULT 'pending',
  `order_type` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT 'محلي'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `total_amount`, `status`, `order_type`) VALUES
(1, 1, '2025-04-08 08:33:13', 18.00, 'pending', 'محلي'),
(2, 1, '2025-04-08 08:36:13', 18.00, 'pending', 'محلي'),
(3, 4, '2025-04-08 09:54:15', 18.00, 'pending', 'محلي'),
(4, 4, '2025-04-08 09:54:22', 18.00, 'pending', 'محلي'),
(5, 4, '2025-04-08 09:57:49', 18.00, 'pending', 'محلي'),
(6, 4, '2025-04-08 12:24:28', 18.00, '', 'محلي'),
(7, 1, '2025-04-08 13:21:32', 0.00, 'pending', 'محلي'),
(8, 1, '2025-04-08 13:21:37', 18.00, 'pending', 'محلي'),
(9, 1, '2025-04-08 13:21:44', 44.00, '', 'محلي'),
(10, 1, '2025-04-09 05:01:22', 0.00, 'pending', 'محلي'),
(11, 1, '2025-04-09 05:03:27', 18.00, 'pending', 'محلي'),
(12, 1, '2025-04-09 05:03:32', 18.00, '', 'محلي'),
(13, 1, '2025-04-09 05:19:54', 18.00, 'pending', 'محلي'),
(14, 1, '2025-04-09 05:20:02', 18.00, '', 'محلي'),
(15, 9, '2025-04-09 17:39:59', 18.00, 'pending', 'محلي'),
(16, 9, '2025-04-09 17:40:08', 18.00, '', 'محلي'),
(17, 11, '2025-04-13 09:51:59', 18.00, 'pending', 'محلي'),
(18, 11, '2025-04-13 09:52:12', 18.00, '', 'محلي'),
(19, 12, '2025-04-13 13:46:47', 36.00, 'pending', 'محلي'),
(20, 12, '2025-04-13 13:47:02', 18.00, '', 'محلي'),
(21, 11, '2025-04-19 10:04:54', 22.00, 'pending', 'محلي'),
(22, 11, '2025-04-19 10:05:03', 18.00, '', 'محلي'),
(23, 11, '2025-04-19 13:11:19', 18.00, 'pending', 'محلي'),
(24, 11, '2025-04-19 13:11:33', 18.00, '', 'محلي'),
(25, 11, '2025-04-20 09:06:58', 18.00, 'pending', 'محلي'),
(26, 11, '2025-04-20 09:07:04', 36.00, '', 'محلي'),
(27, 11, '2025-04-20 10:02:52', 18.00, 'pending', 'محلي'),
(28, 11, '2025-04-20 10:03:50', 18.00, '', 'محلي'),
(29, 11, '2025-04-20 14:05:20', 54.00, 'pending', 'محلي'),
(30, 11, '2025-04-20 14:06:41', 36.00, 'pending', 'محلي'),
(31, 11, '2025-04-20 14:07:11', 10.00, '', 'محلي'),
(32, 11, '2025-04-24 13:08:17', 18.00, 'pending', 'محلي'),
(33, 11, '2025-04-24 13:08:25', 18.00, '', 'محلي'),
(34, 11, '2025-04-24 13:14:57', 18.00, 'pending', 'محلي'),
(35, 11, '2025-04-24 13:15:02', 18.00, '', 'محلي'),
(36, 11, '2025-04-24 13:32:01', 18.00, '', 'محلي'),
(37, 11, '2025-04-24 13:32:13', 18.00, 'pending', 'خارجي'),
(38, 11, '2025-04-24 13:32:20', 66.00, '', 'محلي'),
(39, 11, '2025-04-24 13:33:08', 66.00, '', 'محلي'),
(40, 11, '2025-04-24 13:36:18', 66.00, '', 'محلي'),
(41, 11, '2025-04-24 13:36:31', 18.00, 'pending', 'محلي'),
(42, 11, '2025-04-24 13:36:37', 36.00, '', 'محلي'),
(43, 11, '2025-04-24 13:48:34', 36.00, '', 'محلي'),
(44, 11, '2025-04-24 14:00:42', 18.00, 'pending', 'محلي'),
(45, 11, '2025-04-26 11:10:44', 18.00, 'pending', 'محلي'),
(46, 11, '2025-04-26 11:10:51', 36.00, '', 'محلي'),
(47, 11, '2025-04-27 13:23:28', 18.00, 'pending', 'محلي'),
(48, 11, '2025-04-27 13:23:33', 36.00, '', 'محلي'),
(49, 11, '2025-04-27 13:30:29', 18.00, 'pending', 'خارجي'),
(50, 11, '2025-04-27 13:30:39', 44.00, '', 'محلي'),
(51, 11, '2025-04-29 10:14:15', 18.00, '', 'محلي'),
(52, 11, '2025-04-29 10:29:29', 18.00, '', 'محلي'),
(53, 11, '2025-04-29 10:38:24', 18.00, '', 'محلي'),
(54, 11, '2025-04-29 10:38:42', 18.00, '', 'محلي'),
(55, 11, '2025-04-29 10:38:59', 18.00, '', 'محلي'),
(56, 11, '2025-04-29 11:05:13', 18.00, '', 'محلي'),
(57, 11, '2025-05-02 10:57:51', 10.00, '', 'محلي'),
(58, 11, '2025-05-03 14:01:53', 44.00, '', 'محلي'),
(59, 11, '2025-05-03 16:05:00', 24.00, '', 'محلي'),
(60, 11, '2025-05-03 16:16:55', 12.00, '', 'محلي'),
(61, 11, '2025-05-03 16:17:19', 44.00, 'pending', 'محلي'),
(62, 11, '2025-05-03 16:38:14', 88.00, '', 'محلي'),
(63, 11, '2025-05-03 16:38:49', 24.00, '', 'محلي'),
(64, 11, '2025-05-03 16:45:23', 11.00, '', 'محلي'),
(65, 11, '2025-05-04 08:26:51', 60.00, 'pending', 'محلي'),
(66, 11, '2025-05-04 08:27:15', 60.00, '', 'خارجي'),
(67, 11, '2025-05-04 08:32:39', 0.00, 'pending', 'محلي'),
(68, 11, '2025-05-04 08:32:56', 68.00, '', 'محلي'),
(69, 11, '2025-05-04 08:38:24', 60.00, 'pending', 'محلي'),
(70, 11, '2025-05-04 08:43:32', 60.00, '', 'محلي'),
(71, 11, '2025-05-04 08:49:00', 60.00, 'pending', 'محلي'),
(72, 11, '2025-05-04 08:49:04', 60.00, 'pending', 'محلي'),
(73, 11, '2025-05-04 08:49:05', 60.00, '', 'محلي'),
(74, 11, '2025-05-04 08:49:54', 22.00, 'pending', 'خارجي'),
(75, 11, '2025-05-04 08:50:01', 22.00, 'pending', 'محلي'),
(76, 11, '2025-05-04 08:53:29', 22.00, '', 'محلي'),
(77, 11, '2025-05-04 08:53:51', 65.00, 'pending', 'محلي'),
(78, 11, '2025-05-04 08:59:27', 65.00, 'pending', 'محلي'),
(79, 11, '2025-05-04 08:59:49', 60.00, 'pending', 'محلي'),
(80, 11, '2025-05-04 09:07:13', 60.00, 'pending', 'محلي'),
(81, 11, '2025-05-04 09:18:46', 60.00, 'pending', 'محلي'),
(82, 11, '2025-05-04 09:18:55', 60.00, 'pending', 'محلي'),
(83, 11, '2025-05-04 09:19:04', 60.00, 'pending', 'محلي'),
(84, 11, '2025-05-04 09:22:56', 60.00, 'pending', 'محلي'),
(85, 11, '2025-05-04 09:25:41', 60.00, 'pending', 'محلي'),
(86, 11, '2025-05-04 09:27:12', 60.00, 'pending', 'محلي'),
(87, 11, '2025-05-04 09:36:19', 60.00, 'pending', 'محلي'),
(88, 11, '2025-05-04 09:38:52', 60.00, 'pending', 'محلي'),
(89, 11, '2025-05-04 09:40:24', 60.00, 'pending', 'محلي'),
(90, 11, '2025-05-04 09:40:51', 90.00, 'pending', 'محلي'),
(91, 11, '2025-05-04 09:54:22', 90.00, 'pending', 'محلي'),
(92, 11, '2025-05-04 09:58:10', 90.00, 'pending', 'محلي'),
(93, 11, '2025-05-04 09:59:57', 90.00, 'pending', 'محلي'),
(94, 11, '2025-05-04 10:02:15', 90.00, 'pending', 'محلي'),
(95, 11, '2025-05-04 10:04:10', 22.00, 'pending', 'محلي'),
(96, 11, '2025-05-04 10:06:19', 22.00, 'pending', 'محلي'),
(97, 11, '2025-05-04 10:09:43', 76.00, 'pending', 'محلي'),
(98, 11, '2025-05-04 10:17:51', 22.00, '', 'محلي'),
(99, 11, '2025-05-04 13:06:40', 22.00, '', 'محلي'),
(100, 11, '2025-05-04 13:26:37', 198.00, '', 'خارجي'),
(101, 11, '2025-05-05 09:50:34', 81.00, '', 'محلي'),
(102, 11, '2025-05-05 09:50:59', 54.00, '', 'محلي'),
(103, 11, '2025-05-06 13:42:44', 36.00, '', 'محلي'),
(104, 11, '2025-05-07 14:12:47', 176.00, 'pending', 'توصيل'),
(105, 11, '2025-05-07 14:12:56', 176.00, '', 'توصيل'),
(106, 11, '2025-05-07 14:39:15', 5.00, '', 'محلي'),
(107, 11, '2025-05-07 15:59:11', 6.00, '', 'محلي'),
(108, 11, '2025-05-07 16:35:24', 22.00, 'pending', 'محلي'),
(109, 11, '2025-05-08 08:46:46', 44.00, 'pending', 'محلي');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `menu_item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `meal_type` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `menu_item_id`, `quantity`, `price`, `meal_type`) VALUES
(1, 1, 1, 1, 18.00, ''),
(2, 2, 1, 1, 18.00, ''),
(3, 3, 1, 1, 18.00, ''),
(4, 4, 1, 1, 18.00, ''),
(5, 5, 1, 1, 18.00, ''),
(6, 6, 1, 1, 18.00, ''),
(7, 8, 1, 1, 18.00, ''),
(8, 9, 2, 2, 22.00, ''),
(9, 11, 1, 1, 18.00, ''),
(10, 12, 1, 1, 18.00, ''),
(11, 13, 1, 1, 18.00, ''),
(12, 14, 1, 1, 18.00, ''),
(13, 15, 1, 1, 18.00, ''),
(14, 16, 1, 1, 18.00, ''),
(15, 17, 1, 1, 18.00, ''),
(16, 18, 1, 1, 18.00, ''),
(17, 19, 1, 2, 18.00, ''),
(18, 20, 1, 1, 18.00, ''),
(19, 21, 2, 1, 22.00, ''),
(20, 22, 1, 1, 18.00, ''),
(21, 23, 1, 1, 18.00, ''),
(22, 24, 1, 1, 18.00, ''),
(23, 25, 1, 1, 18.00, ''),
(24, 26, 1, 2, 18.00, ''),
(25, 27, 1, 1, 18.00, ''),
(26, 28, 1, 1, 18.00, ''),
(27, 29, 1, 3, 18.00, ''),
(28, 30, 1, 2, 18.00, ''),
(29, 31, 4, 1, 10.00, ''),
(30, 32, 1, 1, 18.00, ''),
(31, 33, 1, 1, 18.00, ''),
(32, 34, 1, 1, 18.00, ''),
(33, 35, 1, 1, 18.00, ''),
(34, 36, 1, 1, 18.00, ''),
(35, 37, 1, 1, 18.00, ''),
(36, 38, 2, 3, 22.00, ''),
(37, 39, 2, 3, 22.00, ''),
(38, 40, 2, 3, 22.00, ''),
(39, 41, 1, 1, 18.00, ''),
(40, 42, 1, 2, 18.00, ''),
(41, 43, 1, 2, 18.00, ''),
(42, 44, 1, 1, 18.00, ''),
(43, 45, 1, 1, 18.00, ''),
(44, 46, 1, 2, 18.00, ''),
(45, 47, 1, 1, 18.00, ''),
(46, 48, 1, 2, 18.00, ''),
(47, 49, 1, 1, 18.00, ''),
(48, 50, 2, 2, 22.00, ''),
(49, 51, 1, 1, 18.00, ''),
(50, 52, 1, 1, 18.00, ''),
(51, 53, 1, 1, 18.00, ''),
(52, 54, 1, 1, 18.00, ''),
(53, 55, 1, 1, 18.00, ''),
(54, 56, 1, 1, 18.00, ''),
(55, 57, 5, 2, 5.00, ''),
(56, 58, 2, 2, 22.00, ''),
(57, 59, 3, 3, 8.00, 'sandwich'),
(58, 60, 6, 2, 6.00, 'meal'),
(59, 61, 2, 2, 22.00, 'sandwich'),
(60, 62, 2, 4, 22.00, 'sandwich'),
(61, 63, 3, 3, 8.00, 'sandwich'),
(62, 64, 6, 1, 6.00, 'sandwich'),
(63, 64, 5, 1, 5.00, 'meal'),
(64, 65, 1, 0, 18.00, 'sandwich'),
(65, 65, 2, 2, 22.00, 'sandwich'),
(66, 65, 3, 2, 8.00, 'sandwich'),
(67, 65, 4, 0, 10.00, 'sandwich'),
(68, 65, 5, 0, 5.00, 'sandwich'),
(69, 65, 6, 0, 6.00, 'sandwich'),
(70, 66, 1, 0, 18.00, 'sandwich'),
(71, 66, 2, 2, 22.00, 'sandwich'),
(72, 66, 3, 2, 8.00, 'sandwich'),
(73, 66, 4, 0, 10.00, 'sandwich'),
(74, 66, 5, 0, 5.00, 'sandwich'),
(75, 66, 6, 0, 6.00, 'sandwich'),
(76, 67, 1, 0, 18.00, 'sandwich'),
(77, 67, 2, 0, 22.00, 'sandwich'),
(78, 67, 3, 0, 8.00, 'sandwich'),
(79, 67, 4, 0, 10.00, 'sandwich'),
(80, 67, 5, 0, 5.00, 'sandwich'),
(81, 67, 6, 0, 6.00, 'sandwich'),
(82, 68, 1, 0, 18.00, 'sandwich'),
(83, 68, 2, 2, 22.00, 'sandwich'),
(84, 68, 3, 3, 8.00, 'sandwich'),
(85, 68, 4, 0, 10.00, 'sandwich'),
(86, 68, 5, 0, 5.00, 'sandwich'),
(87, 68, 6, 0, 6.00, 'sandwich'),
(88, 69, 1, 0, 18.00, 'sandwich'),
(89, 69, 2, 2, 22.00, 'sandwich'),
(90, 69, 3, 2, 8.00, 'sandwich'),
(91, 69, 4, 0, 10.00, 'sandwich'),
(92, 69, 5, 0, 5.00, 'sandwich'),
(93, 69, 6, 0, 6.00, 'sandwich'),
(94, 70, 1, 0, 18.00, 'sandwich'),
(95, 70, 2, 2, 22.00, 'sandwich'),
(96, 70, 3, 2, 8.00, 'sandwich'),
(97, 70, 4, 0, 10.00, 'sandwich'),
(98, 70, 5, 0, 5.00, 'sandwich'),
(99, 70, 6, 0, 6.00, 'sandwich'),
(100, 71, 2, 2, 22.00, 'sandwich'),
(101, 71, 3, 2, 8.00, 'sandwich'),
(102, 72, 2, 2, 22.00, 'sandwich'),
(103, 72, 3, 2, 8.00, 'sandwich'),
(104, 73, 2, 2, 22.00, 'sandwich'),
(105, 73, 3, 2, 8.00, 'sandwich'),
(106, 74, 5, 2, 5.00, 'sandwich'),
(107, 74, 6, 2, 6.00, 'sandwich'),
(108, 75, 5, 2, 5.00, 'sandwich'),
(109, 75, 6, 2, 6.00, 'sandwich'),
(110, 76, 5, 2, 5.00, 'sandwich'),
(111, 76, 6, 2, 6.00, 'sandwich'),
(112, 77, 2, 2, 22.00, 'sandwich'),
(113, 77, 3, 2, 8.00, 'sandwich'),
(114, 77, 5, 1, 5.00, 'sandwich'),
(115, 78, 2, 2, 22.00, 'sandwich'),
(116, 78, 3, 2, 8.00, 'sandwich'),
(117, 78, 5, 1, 5.00, 'sandwich'),
(118, 79, 2, 2, 22.00, 'sandwich'),
(119, 79, 3, 2, 8.00, 'sandwich'),
(120, 80, 2, 2, 22.00, 'sandwich'),
(121, 80, 3, 2, 8.00, 'sandwich'),
(122, 81, 2, 2, 22.00, 'sandwich'),
(123, 81, 3, 2, 8.00, 'sandwich'),
(124, 82, 2, 2, 22.00, 'sandwich'),
(125, 82, 3, 2, 8.00, 'sandwich'),
(126, 83, 2, 2, 22.00, 'sandwich'),
(127, 83, 3, 2, 8.00, 'sandwich'),
(128, 84, 2, 2, 22.00, 'sandwich'),
(129, 84, 3, 2, 8.00, 'sandwich'),
(130, 85, 2, 2, 22.00, 'sandwich'),
(131, 85, 3, 2, 8.00, 'sandwich'),
(132, 86, 2, 2, 22.00, 'sandwich'),
(133, 86, 3, 2, 8.00, 'sandwich'),
(134, 87, 2, 2, 22.00, 'sandwich'),
(135, 87, 3, 2, 8.00, 'sandwich'),
(136, 88, 2, 2, 22.00, 'sandwich'),
(137, 88, 3, 2, 8.00, 'sandwich'),
(138, 89, 2, 2, 22.00, 'sandwich'),
(139, 89, 3, 2, 8.00, 'sandwich'),
(140, 90, 2, 3, 22.00, 'sandwich'),
(141, 90, 3, 3, 8.00, 'sandwich'),
(142, 91, 2, 3, 22.00, 'sandwich'),
(143, 91, 3, 3, 8.00, 'sandwich'),
(144, 92, 2, 3, 22.00, 'sandwich'),
(145, 92, 3, 3, 8.00, 'sandwich'),
(146, 93, 2, 3, 22.00, 'sandwich'),
(147, 93, 3, 3, 8.00, 'sandwich'),
(148, 94, 2, 3, 22.00, 'sandwich'),
(149, 94, 3, 3, 8.00, 'sandwich'),
(150, 95, 2, 1, 22.00, 'sandwich'),
(151, 96, 2, 1, 22.00, 'sandwich'),
(152, 97, 2, 2, 22.00, 'sandwich'),
(153, 97, 3, 4, 8.00, 'sandwich'),
(154, 98, 2, 1, 22.00, 'sandwich'),
(155, 99, 2, 1, 22.00, 'sandwich'),
(156, 100, 2, 1, 22.00, 'sandwich'),
(157, 100, 3, 22, 8.00, 'sandwich'),
(158, 101, 2, 3, 27.00, 'meal'),
(159, 102, 2, 2, 27.00, 'meal'),
(160, 103, 1, 2, 18.00, 'sandwich'),
(161, 104, 2, 8, 22.00, 'sandwich'),
(162, 105, 2, 8, 22.00, 'sandwich'),
(163, 106, 5, 1, 5.00, 'sandwich'),
(164, 107, 6, 1, 6.00, 'sandwich'),
(165, 108, 2, 1, 22.00, 'sandwich'),
(166, 109, 2, 2, 22.00, 'sandwich');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','card','online') NOT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `amount`, `payment_method`, `payment_date`) VALUES
(1, 6, 18.00, 'cash', '2025-04-08 12:24:28'),
(2, 9, 44.00, 'cash', '2025-04-08 13:21:44'),
(3, 12, 18.00, 'cash', '2025-04-09 05:03:32'),
(4, 14, 18.00, 'cash', '2025-04-09 05:20:02'),
(5, 16, 18.00, 'cash', '2025-04-09 17:40:08'),
(6, 18, 18.00, 'cash', '2025-04-13 09:52:12'),
(7, 20, 18.00, 'cash', '2025-04-13 13:47:02'),
(8, 22, 18.00, 'card', '2025-04-19 10:05:03'),
(9, 24, 18.00, 'card', '2025-04-19 13:11:33'),
(10, 26, 36.00, 'cash', '2025-04-20 09:07:04'),
(11, 28, 18.00, 'card', '2025-04-20 10:03:50'),
(12, 31, 10.00, 'cash', '2025-04-20 14:07:11'),
(13, 33, 18.00, 'cash', '2025-04-24 13:08:25'),
(14, 35, 18.00, 'cash', '2025-04-24 13:15:02'),
(15, 36, 18.00, 'cash', '2025-04-24 13:32:01'),
(16, 38, 66.00, 'card', '2025-04-24 13:32:20'),
(17, 39, 66.00, 'card', '2025-04-24 13:33:08'),
(18, 40, 66.00, 'card', '2025-04-24 13:36:18'),
(19, 42, 36.00, 'card', '2025-04-24 13:36:37'),
(20, 43, 36.00, 'card', '2025-04-24 13:48:34'),
(21, 46, 36.00, 'card', '2025-04-26 11:10:51'),
(22, 48, 36.00, 'cash', '2025-04-27 13:23:33'),
(23, 50, 44.00, 'cash', '2025-04-27 13:30:39'),
(24, 51, 18.00, 'card', '2025-04-29 10:14:19'),
(25, 52, 18.00, 'cash', '2025-04-29 10:29:30'),
(26, 52, 18.00, 'cash', '2025-04-29 10:29:41'),
(27, 53, 18.00, 'cash', '2025-04-29 10:38:26'),
(28, 54, 18.00, 'cash', '2025-04-29 10:38:43'),
(29, 55, 18.00, 'cash', '2025-04-29 10:39:00'),
(30, 56, 18.00, 'cash', '2025-04-29 11:05:15'),
(31, 57, 10.00, 'cash', '2025-05-02 10:57:54'),
(32, 58, 44.00, 'cash', '2025-05-03 14:01:55'),
(33, 59, 24.00, 'cash', '2025-05-03 16:05:02'),
(34, 60, 12.00, 'cash', '2025-05-03 16:16:57'),
(35, 62, 88.00, 'cash', '2025-05-03 16:38:15'),
(36, 63, 24.00, 'cash', '2025-05-03 16:38:51'),
(37, 64, 11.00, 'cash', '2025-05-03 16:45:24'),
(38, 66, 60.00, 'cash', '2025-05-04 08:27:16'),
(39, 68, 68.00, 'cash', '2025-05-04 08:32:57'),
(40, 70, 60.00, 'cash', '2025-05-04 08:44:49'),
(41, 73, 60.00, 'cash', '2025-05-04 08:49:30'),
(42, 76, 22.00, 'cash', '2025-05-04 08:53:36'),
(43, 98, 22.00, 'cash', '2025-05-04 10:17:58'),
(44, 99, 22.00, 'cash', '2025-05-04 13:07:32'),
(45, 100, 198.00, 'cash', '2025-05-04 13:26:52'),
(46, 101, 81.00, 'cash', '2025-05-05 09:50:42'),
(47, 102, 54.00, 'cash', '2025-05-05 09:51:13'),
(48, 103, 36.00, 'cash', '2025-05-06 13:42:48'),
(49, 105, 176.00, 'card', '2025-05-07 14:13:05'),
(50, 106, 5.00, 'cash', '2025-05-07 14:40:12'),
(51, 107, 6.00, 'cash', '2025-05-07 15:59:15');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `message`, `created_at`, `rating`) VALUES
(1, 'تركي', 'موقع جميل', '2025-04-27 09:55:21', NULL),
(2, 'تركي', 'جميل', '2025-04-27 09:55:34', NULL),
(3, 'محمد', 'الموقع سهل وبسيط', '2025-04-27 10:10:29', NULL),
(4, 'عمر', 'عجبني الموقع \r\n', '2025-04-27 10:10:51', NULL),
(5, 'خالد', 'عجبني الموقع', '2025-04-27 10:13:58', NULL),
(6, 'احمد', 'الموقع بسيط ', '2025-04-27 10:17:45', NULL),
(7, 'تركي', 'موقع جميل', '2025-04-27 13:28:41', NULL),
(8, 'تركي', 'جميل\r\n', '2025-04-28 14:14:09', NULL),
(9, 'تركي', 'جميل', '2025-05-04 13:03:24', 5),
(10, 'تركي', 'ليس جيد', '2025-05-04 13:03:46', 1),
(11, 'تركي', 'الموقع جميل', '2025-05-05 09:07:50', 5);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','cashier','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone` varchar(20) NOT NULL,
  `business_name` varchar(100) NOT NULL,
  `commercial_number` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `phone`, `business_name`, `commercial_number`) VALUES
(1, 'turki', 'rocke_9@hotmail.com', '$2y$10$STDo8tPrLHuRLZznVbkg/euIfRMidLm15DTggksdaHoW0GNdmEMdu', 'customer', '2025-04-08 07:36:50', '', '', ''),
(2, 'turki', 'turkionline01@gmail.com', '$2y$10$ptCR.Lg8zANsT7vK0pCS2u5loucpE1uUKUi7Wlv5RyYE3XV1ixgNK', 'customer', '2025-04-08 09:46:11', '+966555022939', 'تركي العتيبي', '1111111'),
(4, 'turki', 'iturkiabdalziz@gmail.com', '$2y$10$f.TSt2.HWqp2zaeaLNy9E.vFEj33nwKIe4a7eJKw/SSGHmVMdteUK', 'customer', '2025-04-08 09:51:27', '+966502458792', 'تركي العتيبي', '1111111'),
(6, 'turki', '444910783@student.ksu.edu.sa', '$2y$10$3MWhIKiDda0pkz8ftJFDyeTTMIjhs0qXW8c86/LzMhuc9iMhBwAgW', 'customer', '2025-04-09 04:46:39', '+966553848727', 'تركي العتيبي', '1111111'),
(7, 'turki', 'turkionline01@hotmail.com', '$2y$10$7IWKBhYTFGfzp6fhXp7GouoDJNjVG6cjVIW3dnaSkJ62XCISOsaPi', 'customer', '2025-04-09 05:07:40', '+966555444112', 'تركي العتيبي', '1111111'),
(8, 'turki', 'rocke_10@hotmail.com', '$2y$10$42Nl.CJ1sSYD9Y1qkjg3deMk2kV8w1dLcDNK.RvBCx.hd3pgZpOyS', 'customer', '2025-04-09 14:35:52', '+966553848724', 'تركي العتيبي', '1111111'),
(9, 'turki', 'turkionline1@gmail.com', '$2y$10$ul.wxglb2Zam9FQTdU4EpOxaToSqPcPuEmJMO7.r6Of5nyGouiH5q', 'customer', '2025-04-09 17:25:55', '+966553848729', 'تركي العتيبي', '1111111'),
(10, 'turki', 'rocke_1@hotmail.com', '$2y$10$6uvJQwj6LFUR5pkNUsKnieh6hY6Vd7KgY08GCysxqTQ0u78z6BKsu', 'customer', '2025-04-10 10:17:29', '+966555022936', 'تركي العتيبي', '1111111'),
(11, 'turki', 'rocke_2@hotmail.com', '$2y$10$TPNplOVClw8K0ivQVYUJO.TPzyU.4/EznjKiq5NJIOgq3mUg.jH1K', 'customer', '2025-04-13 09:51:01', '+966555022932', 'تركي العتيبي', '1111111'),
(12, 'turki', 'rocke_5@hotmail.com', '$2y$10$DHlnz8UxjVzS5CUvNjKNV.SLQZh1uz2qxovR6fnMEm.ENf9vKeqbS', 'customer', '2025-04-13 13:46:12', '+966555022934', 'تركي العتيبي', '1111111'),
(14, 'musaad', 'musaad@hotmail.com', '$2y$10$ltrY0GfXBnu5BHDLFGQIFuH433naR2kjVM8RSSmYsQ83aieJUh7T6', 'customer', '2025-04-30 14:16:35', '+966532832725', 'musaad', '12321');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `menu_item_id` (`menu_item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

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
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=167;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
