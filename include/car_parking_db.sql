-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2025 at 09:28 PM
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
-- Database: `car_parking`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `out_parked_cars`
--

CREATE TABLE `out_parked_cars` (
  `id` int(11) NOT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `charges` int(11) DEFAULT NULL,
  `exit_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `out_parked_cars`
--

INSERT INTO `out_parked_cars` (`id`, `registration_number`, `company`, `category`, `owner_name`, `contact`, `charges`, `exit_time`) VALUES
(35, 'MH09FK8278', 'BMW', 'Diesel', 'Sadashiv', '9893893290', 500, '2025-05-12 09:39:42'),
(36, 'Mh09839', 'Shine', 'CNG', 'Ajit', '9380209830', 500, '2025-05-12 09:41:39'),
(37, 'MK89KR8928', 'Swift', 'Petrol', 'Mahesh', '9763521878', 500, '2025-05-12 09:51:31'),
(38, 'MP08EY8903', 'TATA', 'Petrol', 'Mayur', '9048759049', 500, '2025-05-12 16:46:40');

-- --------------------------------------------------------

--
-- Table structure for table `parked_cars`
--

CREATE TABLE `parked_cars` (
  `id` int(11) NOT NULL,
  `registration_number` varchar(50) DEFAULT NULL,
  `company` varchar(100) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `owner_name` varchar(100) DEFAULT NULL,
  `contact` varchar(10) DEFAULT NULL,
  `charges` int(10) DEFAULT NULL,
  `entry_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `parked_cars`
--

INSERT INTO `parked_cars` (`id`, `registration_number`, `company`, `category`, `owner_name`, `contact`, `charges`, `entry_time`) VALUES
(48, 'MH09EJ4090', 'TATA', 'Petrol', 'Pruthviraj', '9881102200', 500, '2025-05-12 22:14:26'),
(49, 'MH10ET8930', 'TATA', 'Electric', 'Suryakant', '9881102537', 500, '2025-05-13 17:58:30'),
(50, 'MH06ER9039', 'BMW', 'Diesel', 'Akash', '9552743602', 500, '2025-05-20 23:58:59'),
(51, 'MH09EU9890', 'Scorpio', 'Diesel', 'Vishwas', '9830293893', 500, '2025-05-21 00:50:21'),
(52, 'X97943', 'Hero', 'Petrol', 'Akash', '9552733232', 500, '2025-05-21 00:50:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `phone`, `password`, `created_at`) VALUES
(1, '9893893290', '$2y$10$xDdwdb1leVtxCSoAYMSCCOzlm0aDLrgcWLynF25GCV0WA5AXrR6tO', '2025-05-12 07:57:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `out_parked_cars`
--
ALTER TABLE `out_parked_cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_number` (`registration_number`),
  ADD UNIQUE KEY `contact` (`contact`);

--
-- Indexes for table `parked_cars`
--
ALTER TABLE `parked_cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `registration_number` (`registration_number`),
  ADD UNIQUE KEY `contact` (`contact`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `out_parked_cars`
--
ALTER TABLE `out_parked_cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `parked_cars`
--
ALTER TABLE `parked_cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
