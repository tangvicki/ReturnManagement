-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2025 at 06:52 AM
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
-- Database: `return_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `return_date` date NOT NULL,
  `sku_name` varchar(100) NOT NULL,
  `buyer_id` varchar(50) NOT NULL,
  `return_reason` enum('Change of mind','Wrong items','Damaged','Others') NOT NULL,
  `remarks` text DEFAULT NULL,
  `return_tracking_number` varchar(100) NOT NULL,
  `order_id` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `return_date`, `sku_name`, `buyer_id`, `return_reason`, `remarks`, `return_tracking_number`, `order_id`, `created_at`) VALUES
(1, '2025-02-14', 'Novel', 'Alex', 'Change of mind', 'Cancelled', '0000', '1111', '2025-02-14 07:57:36'),
(2, '2025-02-14', 'Keychain', 'Alex', 'Change of mind', 'Cancelled', '0000', '1111', '2025-02-14 07:57:55'),
(3, '2025-02-12', 'Flowers', 'Jane', 'Damaged', 'Cancelled', '2222', '3333', '2025-02-14 08:07:49'),
(4, '2025-02-01', 'Shoes', 'John', 'Wrong items', 'Cancelled', '0001', '0002', '2025-02-14 08:29:51');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$r/sotMufhg3DsO5L3GgKVOKB0E68PzsvQuk0qezZCSscJg2RmZ5RC', '2025-02-14 07:31:17'),
(2, 'Vicky', '$2y$10$DPc38ybftgZw0jo2xa3AR.UWQRUSvSmgNQuEwIaUdJJvlwJptCqvy', '2025-02-20 03:18:16'),
(3, 'Steven', '$2y$10$mf2CjQ2QuPMYCpMoiqEeP.Z/WT2vZQ.SPbj/q2J205y2fLF0w9kee', '2025-03-13 07:28:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
