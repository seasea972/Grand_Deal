-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2024 at 09:25 PM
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
-- Database: `grandeal_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `vehicle_type` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `fuel` varchar(50) NOT NULL,
  `transmission` varchar(50) NOT NULL,
  `engine` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `mileage` int(11) NOT NULL,
  `price` float NOT NULL,
  `location` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `photos` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vehicle_type`, `year`, `make`, `model`, `fuel`, `transmission`, `engine`, `status`, `mileage`, `price`, `location`, `description`, `photos`, `created_at`) VALUES
(1, 'Sedan', 2017, 'Honda', 'Accord', 'Diesel', 'Manual', '4 Cylinder', 'New', 1231231, 323232, 'Isabela', '1231231232123', '[\"car.jpg\",\"car2.jpg\",\"car3.jpg\"]', '2024-05-30 18:58:55'),
(7, 'Sedan', 2014, 'Honda', 'Accord', 'Diesel', 'Automatic', '6 Cylinder', 'New', 111111, 232323, 'Cagayan', '12123123123123', '[\"sedan.jpg\",\"suv.jpg\"]', '2024-05-30 19:16:50'),
(8, 'Sedan', 2014, 'Honda', 'Accord', 'Diesel', 'Automatic', '6 Cylinder', 'New', 111111, 232323, 'Cagayan', '12123123123123', '[\"sedan.jpg\",\"suv.jpg\"]', '2024-05-30 19:18:44'),
(9, 'Sedan', 2017, 'Honda', 'Accord', 'Electric', 'Manual', '8 Cylinder', 'New', 1231231, 123123000, 'Manila', '0', '[\"content3.png\"]', '2024-05-30 19:20:29'),
(10, 'Sedan', 2017, 'Honda', 'Accord', 'Electric', 'Manual', '8 Cylinder', 'New', 1231231, 123123000, 'Manila', '0', '[\"content3.png\"]', '2024-05-30 19:20:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
