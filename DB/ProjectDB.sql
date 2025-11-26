-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 04:27 AM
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
-- Database: `attendance_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(60) NOT NULL,
  `name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'kumar', '1234'),
(2, 'niraj', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `curr_date` date DEFAULT NULL,
  `attendance_month` varchar(45) DEFAULT NULL,
  `attendance_year` varchar(45) DEFAULT NULL,
  `attendance` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `curr_date`, `attendance_month`, `attendance_year`, `attendance`) VALUES
(1, 1, '2025-11-16', 'Nov', '2025', 'P'),
(2, 3, '2025-11-16', 'Nov', '2025', 'P'),
(3, 6, '2025-11-16', 'Nov', '2025', 'P'),
(4, 7, '2025-11-16', 'Nov', '2025', 'P'),
(5, 8, '2025-11-16', 'Nov', '2025', 'P'),
(6, 12, '2025-11-16', 'Nov', '2025', 'P'),
(7, 2, '2025-11-16', 'Nov', '2025', 'A'),
(8, 9, '2025-11-16', 'Nov', '2025', 'A'),
(9, 5, '2025-11-16', 'Nov', '2025', 'L'),
(10, 10, '2025-11-16', 'Nov', '2025', 'L'),
(11, 4, '2025-11-16', 'Nov', '2025', 'H'),
(12, 11, '2025-11-16', 'Nov', '2025', 'H'),
(13, 1, '2025-11-26', 'Nov', '2025', 'P'),
(14, 9, '2025-11-26', 'Nov', '2025', 'P'),
(15, 2, '2025-11-26', 'Nov', '2025', 'A'),
(16, 4, '2025-11-26', 'Nov', '2025', 'A'),
(17, 7, '2025-11-26', 'Nov', '2025', 'A'),
(18, 12, '2025-11-26', 'Nov', '2025', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_students`
--

CREATE TABLE `attendance_students` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_students`
--

INSERT INTO `attendance_students` (`id`, `student_name`) VALUES
(1, 'NIRAJ'),
(2, 'MANOJ'),
(3, 'RAVI YADAV'),
(4, 'SHASHANK YADAV'),
(5, 'K.KUMAR'),
(6, 'ARUN'),
(7, 'SURYANSH'),
(8, 'ANKIT'),
(9, 'AYUSH'),
(10, 'AJAY'),
(11, 'SONALI'),
(12, 'MOHIT'),
(13, 'mohan'),
(14, 'SHASHANK KUMAR YADAV ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_students`
--
ALTER TABLE `attendance_students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(60) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `attendance_students`
--
ALTER TABLE `attendance_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
