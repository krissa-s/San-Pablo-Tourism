-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 23, 2025 at 06:27 AM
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
-- Database: `sanpablo_tourism`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `booking_id` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `visitor_name` varchar(255) NOT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `attraction_name` varchar(255) NOT NULL,
  `guide_name` varchar(255) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `guest_count` int(11) NOT NULL,
  `special_requests` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `booked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `booking_id`, `email`, `visitor_name`, `contact_number`, `attraction_name`, `guide_name`, `appointment_date`, `guest_count`, `special_requests`, `status`, `booked_at`) VALUES
(1, 'APT-1761036174220', 'hehe@gmail.com', 'hehe', '09123456789', 'Lake Palakpakin', 'Bubbles', '2001-01-01', 5, 'hehe', 'Approved', '2025-10-21 08:42:54');

-- --------------------------------------------------------

--
-- Table structure for table `attractions`
--

CREATE TABLE `attractions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `history` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `opening_hours` varchar(100) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `image_file` varchar(255) DEFAULT NULL,
  `famous_for` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attractions`
--

INSERT INTO `attractions` (`id`, `name`, `category`, `description`, `history`, `location`, `contact_number`, `opening_hours`, `price`, `image_file`, `famous_for`) VALUES
(1, 'Lake Sampaloc', 'Lake', 'The largest and most popular of the Seven Lakes of San Pablo. A picturesque crater lake perfect for family picnics and water activities.', 'Lake Sampaloc is the largest of the Seven Lakes, formed from volcanic activity thousands of years ago. It has been a source of livelihood and recreation for locals for generations.', 'Barangay San Lorenzo, San Pablo City, Laguna', '+63 949 562 3456', '6:00 AM - 6:00 PM', '50', 'sampaloc.jpg', 'Boating, Fishing, Lakeside dining, Photography'),
(2, 'Lake Palakpakin', 'Lake', 'Known as the \"clapping lake\" due to the sound made by fishermen to drive fish into their nets. A serene and peaceful spot.', 'Historical background pending.', 'Barangay San BuenaVentura, San Pablo City, Laguna', 'N/A', '6:00 AM - 5:00 PM', '30', 'palakpakin.jpg', 'Fishing, Slapping Lake, Peaceful views'),
(3, 'Lake Yambo', 'Lake', 'The deepest of the Seven Lakes, surrounded by lush vegetation and offering a tranquil escape from city life.', 'Historical background pending.', 'Barangay San Lorenzo, San Pablo City, Laguna', 'N/A', '6:00 AM - 5:00 PM', '40', 'yambo.jpg', 'Tranquility, Scenic views, Hiking'),
(7, 'SM San Pablo', 'Nature Park', 'HEHE', 'ANG HIRAPPPPPP', 'San Pablo City', '09111111111', '10 AM - 10 PM', 'Free', 'uploads/attractions/1761134490_sm.jpg', 'Mall'),
(8, 'Nice', 'Cultural', 'haha', 'haha', 'San Pablo City', '09111111111', '10 AM - 10 PM', 'Free', 'uploads/attractions/1761134909_NICE.jpg', 'wala lang');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_reports`
--

CREATE TABLE `emergency_reports` (
  `id` int(11) NOT NULL,
  `reporter_name` varchar(255) NOT NULL,
  `contact_number` varchar(50) NOT NULL,
  `location` varchar(255) NOT NULL,
  `type_of_emergency` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `status` enum('New','Investigating','Resolved') DEFAULT 'New',
  `reported_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_reports`
--

INSERT INTO `emergency_reports` (`id`, `reporter_name`, `contact_number`, `location`, `type_of_emergency`, `description`, `status`, `reported_at`) VALUES
(1, 'hehe', '09123456789', 'ewan', 'Medical (Non-Life Threatening)', 'hehe', 'Resolved', '2025-10-22 02:45:28');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `rating` decimal(2,1) DEFAULT 0.0,
  `languages` varchar(255) DEFAULT NULL,
  `specializations` text DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `image_file` varchar(255) DEFAULT NULL,
  `status` enum('Verified','Pending') DEFAULT 'Verified'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`id`, `name`, `experience`, `rating`, `languages`, `specializations`, `contact_number`, `image_file`, `status`) VALUES
(1, 'Bubbles', '8 years experience', 4.8, 'EnglisH, Filipino', 'Photography Tours', '+63 917 123 4567', 'bubbles.jpg', 'Verified'),
(2, 'Blossom', '6 years experience', 4.9, 'English, Filipino', 'Historical Tours, Cultural Heritage, Church Tours', '+63 908 734 5678', 'blossom.png', 'Verified'),
(4, 'Buttercup', '8 years experience', 4.8, 'English, Filipino, Spanish', 'Seven Lakes Tour, Nature Tours, Photography Tours', '+63 917 123 4567', 'buttercup.png', 'Verified'),
(5, 'Mojo Jojo', '1 year experience', 4.9, 'English, Filipino', 'Pang gulo', '+639123456789', 'mojojojo.png', 'Verified');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`);

--
-- Indexes for table `attractions`
--
ALTER TABLE `attractions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_reports`
--
ALTER TABLE `emergency_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attractions`
--
ALTER TABLE `attractions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `emergency_reports`
--
ALTER TABLE `emergency_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
