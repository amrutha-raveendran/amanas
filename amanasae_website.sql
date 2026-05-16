-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2025 at 01:53 PM
-- Server version: 10.11.15-MariaDB
-- PHP Version: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `amanasae_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`id`, `name`, `email`, `phone`, `message`, `created_date`) VALUES
(2, 'MOHIB BULLA', 'mohibriyad@gmail.com', '1829913207', '', '2024-12-29 22:29:25'),
(3, '', '', '', '', '2025-07-30 05:00:18'),
(4, '', '', '', '', '2025-08-18 02:55:38'),
(5, '', '', '', '', '2025-09-10 16:30:24'),
(6, '', '', '', '', '2025-09-26 13:29:57'),
(7, '', '', '', '', '2025-10-08 06:45:35'),
(8, '', '', '', '', '2025-12-04 08:36:58');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `order` int(11) DEFAULT NULL,
  `status` int(10) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image`, `order`, `status`, `created_on`) VALUES
(81, 'ALUMINIUM &GLASS WORK', '', NULL, 0, '2025-12-13 09:41:11'),
(82, 'FIXED FRAME WITH DOOR', '', NULL, 0, '2025-12-13 09:41:11'),
(95, 'Aluminium Gate', '07.jpg', NULL, 0, '2025-12-13 09:41:11'),
(96, 'Aluminium Gate', '8ee7b18f-2cb4-4c26-9190-9f1769a5ae1f.jpg', NULL, 0, '2025-12-13 09:41:11'),
(97, 'GLASS WORK', '8f4d94f9-3fce-44f1-a0a2-4df3ef6b716a.jpg', NULL, 1, '2025-12-13 09:41:11'),
(102, 'Aluminium Gate', 'WhatsApp Image 2023-01-21 at 5.12.34 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(103, 'Aluminium Gate', 'WhatsApp Image 2023-01-21 at 5.12.34 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(104, 'Aluminium Gate', 'WhatsApp Image 2023-02-24 at 4.04.35 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(105, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 2.53.00 PM (2).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(106, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 2.53.01 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(107, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 6.35.19 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(108, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 6.35.19 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(109, 'Aluminium Gate', 'WhatsApp Image 2023-03-09 at 6.26.04 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(110, 'Aluminium Gate', 'WhatsApp Image 2023-06-03 at 10.12.35 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(111, 'Aluminium Gate', 'WhatsApp Image 2023-06-03 at 10.12.48 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(112, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.27 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(113, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.33 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(114, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.34 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(115, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.35 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(116, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.37 AM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(117, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.37 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(118, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.38 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(119, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.39 AM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(120, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.40 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(121, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.41.24 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(122, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.20 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(123, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.21 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(124, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.53 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(125, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.54 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(126, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.31.21 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(127, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.31.22 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(128, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.31.23 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(129, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.38.32 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(130, 'Aluminium Gate', 'WhatsApp Image 2023-06-08 at 10.14.26 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(131, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.47 AM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(132, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.47 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(133, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.48 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(134, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.49 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(135, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.51 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(136, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.52 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(137, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.53 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(138, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.54 AM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(139, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.54 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(140, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.55 AM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(141, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.55 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(142, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.56 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(143, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.57 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(144, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.58.39 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(145, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 12.02.23 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(146, 'Aluminium Gate', 'WhatsApp Image 2023-09-15 at 4.42.40 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(147, 'Aluminium Gate', 'WhatsApp Image 2023-09-18 at 2.50.55 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(148, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.53 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(149, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.55 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(150, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.56 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(151, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.56 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(152, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.58 PM (1).jpeg', NULL, 1, '2025-12-13 09:41:11'),
(153, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.59 PM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(154, 'Aluminium Gate', 'WhatsApp Image 2023-12-14 at 11.37.07 AM.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(155, 'Aluminium Gate', 'a1.jpg', NULL, 1, '2025-12-13 09:41:11'),
(156, 'Aluminium Gate', 'a2.jpg', NULL, 1, '2025-12-13 09:41:11'),
(157, 'Aluminium Gate', 'a3.jpg', NULL, 1, '2025-12-13 09:41:11'),
(159, 'Aluminium Gate', 'aluminium_door.jpg', NULL, 1, '2025-12-13 09:41:11'),
(160, 'Aluminium Gate', 'aluminium_gate.jpg', NULL, 1, '2025-12-13 09:41:11'),
(161, 'Bathtub', 'bathtub.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(162, 'Aluminium Gate', 'c1.jpg', NULL, 0, '2025-12-13 09:41:11'),
(163, 'Aluminium Gate', 'c3.jpg', NULL, 1, '2025-12-13 09:41:11'),
(164, 'Aluminium Gate', 'c4.jpg', NULL, 1, '2025-12-13 09:41:11'),
(165, 'Aluminium Gate', 'd716f81c-e122-4438-855c-7f476c1a80e2.jpg', NULL, 1, '2025-12-13 09:41:11'),
(170, 'Glass Work', 'g1.jpg', NULL, 1, '2025-12-13 09:41:11'),
(171, 'Glass Work', 'g2.jpg', NULL, 1, '2025-12-13 09:41:11'),
(172, 'Glass Work', 'g3.jpg', NULL, 1, '2025-12-13 09:41:11'),
(173, 'Aluminium Gate', 'gate.jpg', NULL, 1, '2025-12-13 09:41:11'),
(174, 'Aluminium Gate', 'gate_img.jpg', NULL, 1, '2025-12-13 09:41:11'),
(175, 'Aluminium Gate', 'gd.jpg', NULL, 1, '2025-12-13 09:41:11'),
(176, 'Glass Work', 'glass_wrk1.jpg', NULL, 1, '2025-12-13 09:41:11'),
(177, 'Glass Work', 'glass_wrk2.jpg', NULL, 1, '2025-12-13 09:41:11'),
(178, 'Glass Work', 'glass_wrk3.jpg', NULL, 1, '2025-12-13 09:41:11'),
(179, 'Glass Work', 'glassdoor.jpg', NULL, 1, '2025-12-13 09:41:11'),
(180, 'Glass Work', 'glassdoor1.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(181, 'Glass Work', 'glassdoor2.jpeg', NULL, 1, '2025-12-13 09:41:11'),
(182, 'Aluminium Gate', 'k1.jpg', NULL, 1, '2025-12-13 09:41:11'),
(183, 'Aluminium Gate', 'k3.jpg', NULL, 1, '2025-12-13 09:41:11'),
(184, 'Aluminium Gate', 'k4.jpg', NULL, 1, '2025-12-13 09:41:11'),
(185, 'Aluminium Gate', 'l1.jpg', NULL, 1, '2025-12-13 09:41:11'),
(186, 'Aluminium Gate', 'l2.jpg', NULL, 1, '2025-12-13 09:41:11'),
(187, 'Aluminium Gate', 'l6.jpg', NULL, 1, '2025-12-13 09:41:11'),
(191, 'Aluminium Gate', 'uploader.php.png', NULL, 0, '2025-12-13 09:41:11'),
(192, 'Aluminium Gate', 'wallpaperflare.com_wallpaper (1).jpg', NULL, 0, '2025-12-13 09:41:11'),
(203, 'test', '', NULL, 0, '2025-12-13 09:41:11'),
(204, 'sdswdf', '', NULL, 0, '2025-12-13 09:41:11'),
(205, 'sdswdf', '/home/amanasae/public_html/admin/uploads/Screenshot 2024-09-12 144145.png', NULL, 0, '2025-12-13 09:41:11'),
(206, 'sdswdf', 'Screenshot 2024-09-12 144145.png', NULL, 0, '2025-12-13 09:41:11');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_backup`
--

CREATE TABLE `gallery_backup` (
  `id` int(10) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `order` int(11) DEFAULT NULL,
  `status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gallery_backup`
--

INSERT INTO `gallery_backup` (`id`, `title`, `image`, `order`, `status`) VALUES
(81, 'ALUMINIUM &GLASS WORK', '', NULL, 0),
(82, 'FIXED FRAME WITH DOOR', '', NULL, 0),
(95, 'Aluminium Gate', '07.jpg', NULL, 0),
(96, 'Aluminium Gate', '8ee7b18f-2cb4-4c26-9190-9f1769a5ae1f.jpg', NULL, 0),
(97, 'GLASS WORK', '8f4d94f9-3fce-44f1-a0a2-4df3ef6b716a.jpg', NULL, 1),
(102, 'Aluminium Gate', 'WhatsApp Image 2023-01-21 at 5.12.34 PM (1).jpeg', NULL, 1),
(103, 'Aluminium Gate', 'WhatsApp Image 2023-01-21 at 5.12.34 PM.jpeg', NULL, 1),
(104, 'Aluminium Gate', 'WhatsApp Image 2023-02-24 at 4.04.35 PM.jpeg', NULL, 1),
(105, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 2.53.00 PM (2).jpeg', NULL, 1),
(106, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 2.53.01 PM (1).jpeg', NULL, 1),
(107, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 6.35.19 PM (1).jpeg', NULL, 1),
(108, 'Aluminium Gate', 'WhatsApp Image 2023-03-03 at 6.35.19 PM.jpeg', NULL, 1),
(109, 'Aluminium Gate', 'WhatsApp Image 2023-03-09 at 6.26.04 PM.jpeg', NULL, 1),
(110, 'Aluminium Gate', 'WhatsApp Image 2023-06-03 at 10.12.35 AM.jpeg', NULL, 1),
(111, 'Aluminium Gate', 'WhatsApp Image 2023-06-03 at 10.12.48 AM.jpeg', NULL, 1),
(112, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.27 AM.jpeg', NULL, 1),
(113, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.33 AM.jpeg', NULL, 1),
(114, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.34 AM.jpeg', NULL, 1),
(115, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.35 AM.jpeg', NULL, 1),
(116, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.37 AM (1).jpeg', NULL, 1),
(117, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.37 AM.jpeg', NULL, 1),
(118, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.38 AM.jpeg', NULL, 1),
(119, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.39 AM (1).jpeg', NULL, 1),
(120, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.36.40 AM.jpeg', NULL, 1),
(121, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 10.41.24 AM.jpeg', NULL, 1),
(122, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.20 AM.jpeg', NULL, 1),
(123, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.21 AM.jpeg', NULL, 1),
(124, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.53 AM.jpeg', NULL, 1),
(125, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.29.54 AM.jpeg', NULL, 1),
(126, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.31.21 AM.jpeg', NULL, 1),
(127, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.31.22 AM.jpeg', NULL, 1),
(128, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.31.23 AM.jpeg', NULL, 1),
(129, 'Aluminium Gate', 'WhatsApp Image 2023-06-07 at 11.38.32 AM.jpeg', NULL, 1),
(130, 'Aluminium Gate', 'WhatsApp Image 2023-06-08 at 10.14.26 AM.jpeg', NULL, 1),
(131, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.47 AM (1).jpeg', NULL, 1),
(132, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.47 AM.jpeg', NULL, 1),
(133, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.48 AM.jpeg', NULL, 1),
(134, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.49 AM.jpeg', NULL, 1),
(135, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.51 AM.jpeg', NULL, 1),
(136, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.52 AM.jpeg', NULL, 1),
(137, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.53 AM.jpeg', NULL, 1),
(138, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.54 AM (1).jpeg', NULL, 1),
(139, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.54 AM.jpeg', NULL, 1),
(140, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.55 AM (1).jpeg', NULL, 1),
(141, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.55 AM.jpeg', NULL, 1),
(142, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.56 AM.jpeg', NULL, 1),
(143, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.53.57 AM.jpeg', NULL, 1),
(144, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 11.58.39 AM.jpeg', NULL, 1),
(145, 'Aluminium Gate', 'WhatsApp Image 2023-09-10 at 12.02.23 PM.jpeg', NULL, 1),
(146, 'Aluminium Gate', 'WhatsApp Image 2023-09-15 at 4.42.40 PM.jpeg', NULL, 1),
(147, 'Aluminium Gate', 'WhatsApp Image 2023-09-18 at 2.50.55 PM.jpeg', NULL, 1),
(148, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.53 PM (1).jpeg', NULL, 1),
(149, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.55 PM (1).jpeg', NULL, 1),
(150, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.56 PM (1).jpeg', NULL, 1),
(151, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.56 PM.jpeg', NULL, 1),
(152, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.58 PM (1).jpeg', NULL, 1),
(153, 'Aluminium Gate', 'WhatsApp Image 2023-11-17 at 12.36.59 PM.jpeg', NULL, 1),
(154, 'Aluminium Gate', 'WhatsApp Image 2023-12-14 at 11.37.07 AM.jpeg', NULL, 1),
(155, 'Aluminium Gate', 'a1.jpg', NULL, 1),
(156, 'Aluminium Gate', 'a2.jpg', NULL, 1),
(157, 'Aluminium Gate', 'a3.jpg', NULL, 1),
(159, 'Aluminium Gate', 'aluminium_door.jpg', NULL, 1),
(160, 'Aluminium Gate', 'aluminium_gate.jpg', NULL, 1),
(161, 'Bathtub', 'bathtub.jpeg', NULL, 1),
(162, 'Aluminium Gate', 'c1.jpg', NULL, 0),
(163, 'Aluminium Gate', 'c3.jpg', NULL, 1),
(164, 'Aluminium Gate', 'c4.jpg', NULL, 1),
(165, 'Aluminium Gate', 'd716f81c-e122-4438-855c-7f476c1a80e2.jpg', NULL, 1),
(170, 'Glass Work', 'g1.jpg', NULL, 1),
(171, 'Glass Work', 'g2.jpg', NULL, 1),
(172, 'Glass Work', 'g3.jpg', NULL, 1),
(173, 'Aluminium Gate', 'gate.jpg', NULL, 1),
(174, 'Aluminium Gate', 'gate_img.jpg', NULL, 1),
(175, 'Aluminium Gate', 'gd.jpg', NULL, 1),
(176, 'Glass Work', 'glass_wrk1.jpg', NULL, 1),
(177, 'Glass Work', 'glass_wrk2.jpg', NULL, 1),
(178, 'Glass Work', 'glass_wrk3.jpg', NULL, 1),
(179, 'Glass Work', 'glassdoor.jpg', NULL, 1),
(180, 'Glass Work', 'glassdoor1.jpeg', NULL, 1),
(181, 'Glass Work', 'glassdoor2.jpeg', NULL, 1),
(182, 'Aluminium Gate', 'k1.jpg', NULL, 1),
(183, 'Aluminium Gate', 'k3.jpg', NULL, 1),
(184, 'Aluminium Gate', 'k4.jpg', NULL, 1),
(185, 'Aluminium Gate', 'l1.jpg', NULL, 1),
(186, 'Aluminium Gate', 'l2.jpg', NULL, 1),
(187, 'Aluminium Gate', 'l6.jpg', NULL, 1),
(191, 'Aluminium Gate', 'uploader.php.png', NULL, 0),
(192, 'Aluminium Gate', 'wallpaperflare.com_wallpaper (1).jpg', NULL, 0),
(203, 'test', '', NULL, 0),
(204, 'sdswdf', '', NULL, 0),
(205, 'sdswdf', '/home/amanasae/public_html/admin/uploads/Screenshot 2024-09-12 144145.png', NULL, 0),
(206, 'sdswdf', 'Screenshot 2024-09-12 144145.png', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(15) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `status` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`, `status`) VALUES
(1, 'amanas', '123456', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_backup`
--
ALTER TABLE `gallery_backup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `gallery_backup`
--
ALTER TABLE `gallery_backup`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=207;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
