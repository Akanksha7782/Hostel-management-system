-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2025 at 06:04 PM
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
-- Database: `hms`
--

-- --------------------------------------------------------

--
-- Table structure for table `complaint_box`
--

CREATE TABLE `complaint_box` (
  `name` varchar(50) DEFAULT NULL,
  `room` int(10) DEFAULT NULL,
  `type` varchar(30) DEFAULT NULL,
  `description` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaint_box`
--

INSERT INTO `complaint_box` (`name`, `room`, `type`, `description`) VALUES
('s', 3, 'Maintenance', 'bnb'),
('s', 3, 'Maintenance', 'vm'),
('sneha', 41, 'Maintenance', 'asf');

-- --------------------------------------------------------

--
-- Table structure for table `courier_log`
--

CREATE TABLE `courier_log` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `source` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `sender` varchar(100) NOT NULL,
  `room_no` varchar(20) NOT NULL,
  `sign` varchar(100) DEFAULT NULL,
  `class_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courier_log`
--

INSERT INTO `courier_log` (`id`, `name`, `source`, `type`, `date`, `sender`, `room_no`, `sign`, `class_id`) VALUES
(1, 'stella', 'jaipur', 'courier', '2025-04-06', 'myntra', '100', 'stella', 'ab123');

-- --------------------------------------------------------

--
-- Table structure for table `food_management`
--

CREATE TABLE `food_management` (
  `Ingredients` varchar(50) DEFAULT NULL,
  `Quantity` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_mgmt`
--

CREATE TABLE `food_mgmt` (
  `hostel` varchar(50) NOT NULL,
  `Ingredient` varchar(50) NOT NULL,
  `Quantity` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_mgmt`
--

INSERT INTO `food_mgmt` (`hostel`, `Ingredient`, `Quantity`) VALUES
('', '', ''),
('', '', ''),
('', '', ''),
('', '', ''),
('sangham', 'milk', '500ml');

-- --------------------------------------------------------

--
-- Table structure for table `health_emergency`
--

CREATE TABLE `health_emergency` (
  `name` varchar(50) DEFAULT NULL,
  `class` varchar(30) NOT NULL,
  `room` int(30) NOT NULL,
  `issue` varchar(70) DEFAULT NULL,
  `description` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hostels`
--

CREATE TABLE `hostels` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hostels`
--

INSERT INTO `hostels` (`id`, `name`) VALUES
(3, 'gangotri Hostel'),
(2, 'sadam Hostel'),
(1, 'sangam Hostel');

-- --------------------------------------------------------

--
-- Table structure for table `room_allotment`
--

CREATE TABLE `room_allotment` (
  `Room_no` int(10) DEFAULT NULL,
  `floor` int(10) DEFAULT NULL,
  `Is_alloted?` varchar(10) DEFAULT NULL,
  `Full_capacity` int(10) DEFAULT NULL,
  `Available_capacity` int(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_mgmt`
--

CREATE TABLE `staff_mgmt` (
  `Name` varchar(50) NOT NULL,
  `Occupation` varchar(50) DEFAULT NULL,
  `Hostel` varchar(50) DEFAULT NULL,
  `Mobile_no` int(10) DEFAULT NULL,
  `Is_regular` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` int(11) NOT NULL,
  `trip_date` date NOT NULL,
  `trip_time` time NOT NULL,
  `destination` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `alone` varchar(10) NOT NULL,
  `details` varchar(255) DEFAULT NULL,
  `student_sign` varchar(255) DEFAULT NULL,
  `warden_sign` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `trip_date`, `trip_time`, `destination`, `duration`, `alone`, `details`, `student_sign`, `warden_sign`, `created_at`) VALUES
(1, '0000-00-00', '00:00:00', '', '', '', '', '', '', '2025-04-09 03:59:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `smart_id` varchar(100) NOT NULL,
  `hostel_name` varchar(100) NOT NULL,
  `profile_image` varchar(255) NOT NULL,
  `role` enum('student','warden','head_warden') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `smart_id`, `hostel_name`, `profile_image`, `role`) VALUES
(1, 'sneha', '12345', 'abmca24014', 'sangam Hostel', 'sneha.jpg', 'student'),
(4, 'sita', 'abcd', 'warden24s1', 'sangam', '17.jpg', 'warden'),
(6, 'samridhi', 'mnbv', 'hwarden240s1', 'sangam', '16.jpg', 'head_warden'),
(8, 'swiss', '123', 'abmca24013', 'sangam hostel', 'uploads/1744870791_sneha.jpg', 'student');

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `relation` varchar(50) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `room` varchar(20) NOT NULL,
  `signature` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `name`, `relation`, `phone`, `visit_date`, `visit_time`, `student_name`, `class`, `room`, `signature`, `image`) VALUES
(1, 's', 's', '1', '2025-03-30', '13:05:00', 's', 'd', '3', 'd', 'visitor'),
(2, 's', 's', '1', '2025-03-30', '21:18:00', 's', 'a', '3', 'd', ''),
(3, 'abc', 'dc', '233', '2025-05-04', '10:55:00', 's', 'dc', '23', '454', 'uploads/1746160666_visitor4.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courier_log`
--
ALTER TABLE `courier_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hostels`
--
ALTER TABLE `hostels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `staff_mgmt`
--
ALTER TABLE `staff_mgmt`
  ADD PRIMARY KEY (`Name`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hostel_name` (`hostel_name`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courier_log`
--
ALTER TABLE `courier_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hostels`
--
ALTER TABLE `hostels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`hostel_name`) REFERENCES `hostels` (`name`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
