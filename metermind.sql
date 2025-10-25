-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2024 at 01:30 PM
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
-- Database: `metermind`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `user_id` int(3) UNSIGNED ZEROFILL NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`user_id`, `name`, `email`, `mobile`, `address`, `pass`) VALUES
(036, 'Thembinkosi Sikakane', 'nqobanisikakane03@gmail.com', '0720927173', 'BUCHANANA', '$2y$10$HgBZve4yLaQIRyUhiNsEaOUx/gZqP4fpzKg7hBFw5VU73hAUVDIHu'),
(037, 'nqobani', 'nqobani@gmail.com', '073253194', 'twill', '$2y$10$iQ20erO9kuyLA0BHvRDGoOc/C5pduEhEeRFFL.kxQ8mb4HoOFvIfe'),
(039, 'Thembinkosi', 'thembinkosin318@gmail.com', '0720927173', 'Empangeni', '$2y$10$hhVU2Bp/tvdYQhQy/i/c9uxLVbrc/ehV9KsZT2X78yT826egHbm3.'),
(040, 'Uyanda', 'uyanda@gmail.com', '0783274508', 'Obuka', '$2y$10$PN8nPAJWee/4rM6h/opAr.YgJTz43.OPzWHX/EvuI2nhfGDErjrYS');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `msg_id` int(3) UNSIGNED ZEROFILL NOT NULL,
  `meterid` int(3) UNSIGNED ZEROFILL NOT NULL,
  `user_id` int(3) UNSIGNED ZEROFILL NOT NULL,
  `name` varchar(100) NOT NULL,
  `msg` varchar(255) NOT NULL,
  `reciept_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`msg_id`, `meterid`, `user_id`, `name`, `msg`, `reciept_time`) VALUES
(001, 011, 039, 'Thembinkosi', 'hi', '2024-05-05 23:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `meters`
--

CREATE TABLE `meters` (
  `meterID` int(3) UNSIGNED ZEROFILL NOT NULL,
  `ownerID` int(3) UNSIGNED ZEROFILL DEFAULT NULL,
  `status_wat` int(2) NOT NULL,
  `status_ele` int(2) NOT NULL,
  `topup_wat` decimal(10,2) NOT NULL,
  `topup_ele` decimal(10,2) NOT NULL,
  `bal_wat` decimal(10,2) NOT NULL,
  `bal_ele` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meters`
--

INSERT INTO `meters` (`meterID`, `ownerID`, `status_wat`, `status_ele`, `topup_wat`, `topup_ele`, `bal_wat`, `bal_ele`) VALUES
(007, 036, 0, 1, 0.00, 0.00, 100.00, 50.00),
(008, 037, 0, 0, 0.00, 0.00, 0.00, 0.00),
(011, 039, 0, 0, 0.00, 100.00, 55.00, 50.00),
(012, 040, 0, 0, 0.00, 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(3) UNSIGNED ZEROFILL NOT NULL,
  `name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` varchar(255) NOT NULL,
  `address` varchar(100) NOT NULL,
  `reciept_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `name`, `mobile`, `email`, `message`, `address`, `reciept_time`) VALUES
(003, 'Thembinkosi Sikakane', '0720927173', 'nqobanisikakane03@gmail.com', 'test1', 'BUCHANANA', '2024-04-30 11:10:06'),
(004, 'Thembinkosi Sikakane', '0720927173', 'nqobanisikakane03@gmail.com', 'test2', 'Glenmore', '2024-04-30 11:10:17'),
(005, 'Nqobani', '0763253164', 'nqobainemkay@gmail.com', 'TEST2', 'GLEENWOOD', '2024-04-30 12:33:04');

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `recordID` int(4) UNSIGNED ZEROFILL NOT NULL,
  `meterID` int(3) UNSIGNED ZEROFILL NOT NULL,
  `wat_cons` decimal(10,2) NOT NULL,
  `ele_cons` decimal(10,2) NOT NULL,
  `update_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`recordID`, `meterID`, `wat_cons`, `ele_cons`, `update_time`) VALUES
(0018, 007, 100.90, 120.90, '2024-05-07 09:48:25'),
(0019, 007, 110.90, 130.90, '2024-05-07 09:48:25'),
(0020, 007, 120.90, 149.90, '2024-05-07 09:48:25'),
(0021, 007, 130.90, 150.90, '2024-05-07 09:48:25'),
(0022, 007, 140.90, 158.90, '2024-05-07 09:48:25'),
(0023, 007, 100.90, 120.90, '2024-05-07 09:48:29'),
(0024, 007, 110.90, 130.90, '2024-05-07 09:48:29'),
(0025, 007, 120.90, 149.90, '2024-05-07 09:48:29'),
(0026, 007, 130.90, 150.90, '2024-05-07 09:48:29'),
(0027, 007, 140.90, 158.90, '2024-05-07 09:48:29'),
(0028, 007, 130.00, 120.90, '2024-05-07 10:06:06'),
(0029, 007, 130.00, 120.90, '2024-05-07 10:06:07');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `voucher_id` int(4) UNSIGNED ZEROFILL NOT NULL,
  `voucher_code` varchar(8) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` varchar(3) NOT NULL,
  `status` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`voucher_id`, `voucher_code`, `amount`, `type`, `status`) VALUES
(0015, '12345678', 55.00, 'Wat', 'Used'),
(0016, '11439008', 55.00, 'Wat', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`msg_id`),
  ADD KEY `messages_ibfk_1` (`meterid`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `meters`
--
ALTER TABLE `meters`
  ADD PRIMARY KEY (`meterID`),
  ADD KEY `meters_ibfk_1` (`ownerID`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`recordID`),
  ADD KEY `meterID` (`meterID`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`voucher_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `user_id` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `msg_id` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `meters`
--
ALTER TABLE `meters`
  MODIFY `meterID` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(3) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `records`
--
ALTER TABLE `records`
  MODIFY `recordID` int(4) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `voucher_id` int(4) UNSIGNED ZEROFILL NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`meterid`) REFERENCES `meters` (`meterID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `customers` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `meters`
--
ALTER TABLE `meters`
  ADD CONSTRAINT `meters_ibfk_1` FOREIGN KEY (`ownerID`) REFERENCES `customers` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `records`
--
ALTER TABLE `records`
  ADD CONSTRAINT `records_ibfk_1` FOREIGN KEY (`meterID`) REFERENCES `meters` (`meterID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
