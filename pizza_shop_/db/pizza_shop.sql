-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2025 at 04:41 PM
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
-- Database: `pizza_shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(120) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `city` varchar(60) DEFAULT NULL,
  `street` varchar(80) DEFAULT NULL,
  `house_number` varchar(20) DEFAULT NULL,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `phone_number`, `city`, `street`, `house_number`, `create_at`, `modified_at`) VALUES
(1, 'Beverly', 'Bond', 'bond@gmail.com', '+1-859-555-1001', 'Highland Heights', 'Maple Ave', '12B', '2025-11-06 10:16:02', '2025-11-11 15:22:26'),
(2, 'Bob', 'Martinez', 'bob@example.com', '+1-859-555-1002', 'Newport', 'River Rd', '221', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(4, 'David', 'Kim', 'david@example.com', '+1-859-555-1004', 'Covington', 'Madison Ave', '3A', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(5, 'Ella', 'Johnson', 'ella@example.com', '+1-859-555-1005', 'Fort Thomas', 'Highland Ave', '77', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(6, 'Farid', 'Rahman', 'farid@example.com', '+1-859-555-1006', 'Bellevue', 'Fairfield Ave', '18', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(7, 'Grace', 'Lee', 'grace@example.com', '+1-859-555-1007', 'Erlanger', 'Dixie Hwy', '1420', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(8, 'Hadi', 'Abir', 'hadi@example.com', '+1-859-555-1008', 'Cold Spring', 'Alexandria Pike', '410', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(9, 'Ivy', 'Brown', 'ivy@example.com', '+1-859-555-1009', 'Florence', 'Mall Rd', '55', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(10, 'Jack', 'Owen', 'jack@example.com', '+1-859-555-1010', 'Independence', 'Madison Pike', '302', '2025-11-06 10:17:13', '2025-11-06 15:17:13'),
(11, 'John', 'Doe', 'john.doe@example.com', NULL, NULL, NULL, NULL, '2025-11-11 10:31:29', '2025-11-11 15:31:29');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(10) UNSIGNED NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(10) UNSIGNED NOT NULL,
  `customer_id` int(10) UNSIGNED NOT NULL,
  `employee_id` int(10) UNSIGNED NOT NULL,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deliver_date_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `user_name` (`user_name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_orders_customer` (`customer_id`),
  ADD KEY `fk_employee` (`employee_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`employee_id`),
  ADD CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
