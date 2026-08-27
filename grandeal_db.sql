-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2024 at 10:34 AM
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
-- Database: `grandeal_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(0, 'admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `listings`
--

CREATE TABLE `listings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `body_style` varchar(55) NOT NULL,
  `make` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `fuel` varchar(55) NOT NULL,
  `transmission` varchar(50) NOT NULL,
  `engine` varchar(100) NOT NULL,
  `engine_size` varchar(5) NOT NULL,
  `horsepower` int(4) NOT NULL,
  `interior_color` varchar(50) NOT NULL,
  `exterior_color` varchar(50) NOT NULL,
  `year` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `location` varchar(255) NOT NULL,
  `municipality` varchar(255) NOT NULL,
  `mileage` int(11) NOT NULL,
  `conditions` varchar(50) NOT NULL,
  `owners` int(3) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `listings`
--

INSERT INTO `listings` (`id`, `user_id`, `body_style`, `make`, `model`, `fuel`, `transmission`, `engine`, `engine_size`, `horsepower`, `interior_color`, `exterior_color`, `year`, `price`, `location`, `municipality`, `mileage`, `conditions`, `owners`, `description`, `created_at`) VALUES
(73, 113, '', 'Honda', 'Civic', 'Diesel', 'Semi-Automatic', 'Flat-4 (Boxer-4)', '250cc', 1231, 'Blue', 'Brown', 1983, 312231.00, 'Bataan', '', 222, 'Used', 1, 'asdasd', '2024-06-16 16:09:17'),
(75, 114, 'Sedan', 'Honda', 'Civic', 'Diesel', 'Automatic', 'V4', '115cc', 1590, 'Black', 'Gray', 2019, 200000.00, 'Abra', '', 10000, 'New', 1, 'RUSH SALE \r\nWELL MAINTAINED', '2024-06-18 03:24:58'),
(81, 125, 'Sedan', 'Honda', 'Accord', 'Gasoline', 'Semi-Automatic', 'V6', '125cc', 1340, 'Black', 'Blue', 1960, 250000.00, 'Lanao del Sur', '', 3400, 'Certified Pre-Owned', 3, 'WELL MAINTAINED\r\nnew ac\r\nno issue\r\ncomplete documents', '2024-06-19 12:21:28'),
(83, 125, 'SUV', 'Nissan', 'Rogue', 'Gasoline', 'Manual', 'W8', '200cc', 4000, 'White', 'Gray', 2005, 900000.00, 'Basilan', '', 3000, 'Used', 2, 'NO ISSUE', '2024-06-19 12:38:26'),
(84, 125, 'Coupe', 'Toyota', 'Supra', 'Diesel', 'Manual', 'V6', '100cc', 4567, 'Black', 'Yellow', 2014, 950000.00, 'Tawi-Tawi', '', 56789, 'New', 1, 'MAKINIS PA', '2024-06-19 12:41:10'),
(85, 125, 'Pickup Truck', 'Ford', 'Ranger', 'Gasoline', 'Manual', 'V16', '250cc', 56789, 'Gray', 'Black', 2022, 900000.00, 'Batangas', '', 3400, 'Used', 2, 'Good for family outing\r\nlong drive tested', '2024-06-19 12:44:54'),
(87, 125, 'Hatchback', 'Hyundai', 'Veloster', 'Diesel', 'Manual', 'W16', '125cc', 5678, 'Beige', 'Red', 2010, 890000.00, 'Southern Leyte', '', 6789, 'Used', 2, 'Kunin nyo na wala na akong pang samgy', '2024-06-19 13:03:37'),
(88, 125, 'Convertible', 'Mercedes-Benz', 'SL', 'Gasoline', 'Automatic', 'V16', '450cc', 56789, 'Black', 'Blue', 2011, 1000000.00, 'Palawan', '', 456789, 'New', 3, 'Kunin niyo na to please', '2024-06-19 13:06:04'),
(89, 125, 'Wagon', 'BMW', '5 Series Touring', 'Diesel', 'Manual', 'W16', '200cc', 45678, 'Blue', 'White', 2018, 4567890.00, 'Cagayan', '', 45678, 'Used', 1, 'Pag pinasa mo kame sir, sayo na tong BMW \r\nfor free\r\nno shipping fee', '2024-06-19 13:09:11'),
(90, 114, 'SUV', 'Honda', 'CR-V', 'Diesel', 'Manual', 'W8', '200cc', 2050, 'Beige', 'Red', 1950, 250000.00, 'Southern Leyte', '', 156000, 'Used', 4, 'Good running condition', '2024-06-20 06:23:40'),
(91, 114, 'Pickup Truck', 'Chevrolet', 'Colorado', 'Diesel', 'Semi-Automatic', 'V12', '450cc', 2145, 'Brown', 'Orange', 2000, 500000.00, 'Bohol', '', 25000, 'Certified Pre-Owned', 4, 'good for traveling', '2024-06-20 06:26:40'),
(92, 114, 'Camper Van', 'Nissan', 'NV', 'Electric', 'Automatic', 'V16', '115cc', 32864, 'Blue', 'Brown', 1955, 350000.00, 'Basilan', '', 222, 'Certified Pre-Owned', 7, 'ngik', '2024-06-20 06:32:31'),
(93, 114, 'Hatchback', 'Kia', 'Rio', 'Gasoline', 'Automatic', 'Electric Motor', '300cc', 69, 'Blue', 'Silver', 2019, 4500000.00, 'Apayao', '', 222, 'New', 7, 'r', '2024-06-20 06:33:57'),
(94, 114, 'Minivan', 'Honda', 'Odyssey', 'Gasoline', 'Semi-Automatic', 'Flat-6 (Boxer-6)', '110cc', 619, 'Beige', 'Brown', 1959, 250000.00, 'Biliran', '', 100, 'Used', 16, 'd', '2024-06-20 06:36:04'),
(95, 114, 'Minivan', 'Honda', 'Odyssey', 'Diesel', 'Semi-Automatic', 'Electric Motor', '110cc', 6565, 'Brown', 'Green', 1961, 3434.00, 'Bulacan', '', 343, 'Used', 13, 'd', '2024-06-20 06:37:20'),
(96, 114, 'Hatchback', 'Mazda', '3 Hatchback', 'Gasoline', 'Manual', 'Flat-4 (Boxer-4)', '400cc', 619, 'Tan', 'Yellow', 1953, 500000.00, 'Apayao', '', 424, 'Used', 12, 's', '2024-06-20 06:38:21'),
(97, 114, 'Hatchback', 'Kia', 'Rio', 'Diesel', 'Manual', 'Hybrid', '250cc', 231, 'Tan', 'Green', 1962, 43434.00, 'Bataan', '', 12312, 'Used', 12, '1', '2024-06-20 06:38:56'),
(98, 114, 'Hatchback', 'Honda', 'Fit', 'Diesel', 'CVT', 'Flat-6 (Boxer-6)', '115cc', 29723, 'Black', 'Yellow', 1958, 434838.00, 'Aklan', '', 45837, 'Certified Pre-Owned', 12, 'e', '2024-06-20 06:42:48'),
(99, 114, 'Camper Van', 'Volkswagen', 'California', 'Gasoline', 'Automatic', 'Turbocharged I4', '400cc', 4634634, 'Blue', 'Gold', 1966, 99999999.99, 'Cavite', '', 534, 'New', 2, 'd', '2024-06-20 06:44:08'),
(100, 114, 'Minivan', 'Toyota', 'Sienna', 'Gasoline', 'Manual', 'Flat-4 (Boxer-4)', '300cc', 1231312, 'Tan', 'Brown', 1961, 43434.00, 'Batangas', '', 1243214, 'Certified Pre-Owned', 15, 'as', '2024-06-20 06:45:12'),
(101, 114, 'Hatchback', 'Mazda', '3 Hatchback', 'Diesel', 'Automatic', 'Flat-6 (Boxer-6)', '300cc', 134123, 'Green', 'Orange', 1963, 232332.00, 'Benguet', '', 41241, 'New', 14, '123', '2024-06-20 06:45:45'),
(102, 114, 'Pickup Truck', 'Nissan', 'Titan', 'Diesel', 'Manual', 'Electric Motor', '300cc', 1232112, 'Tan', 'Brown', 1963, 12312312.00, 'Benguet', '', 31231, 'Certified Pre-Owned', 15, '1', '2024-06-20 06:46:18'),
(103, 114, 'Van', 'Hyundai', 'Staria', 'Diesel', 'Semi-Automatic', 'Flat-6 (Boxer-6)', '200cc', 12412, 'White', 'Brown', 1962, 4234234.00, 'Bukidnon', '', 1241241, 'Certified Pre-Owned', 14, 'q', '2024-06-20 06:47:10'),
(104, 114, 'Coupe', 'Mercedes-Benz', 'E-Class Coupe', 'Electric', 'CVT', 'Electric Motor', '400cc', 1231, 'Red', 'Orange', 1963, 3123131.00, 'Biliran', '', 12312, 'New', 10, 'a', '2024-06-20 06:48:13'),
(105, 114, 'Micro', 'Toyota', 'Wigo', 'Hybrid', 'Semi-Automatic', 'Hybrid', '300cc', 4231432, 'Tan', 'Yellow', 1963, 43423.00, 'Benguet', '', 117, 'Used', 15, 'a', '2024-06-20 06:49:27'),
(106, 125, 'SUV', 'Mercedes-Benz', 'GLC', 'Gasoline', 'Automatic', 'W12', '115cc', 1234, 'White', 'Brown', 1962, 345435.00, 'Bulacan', '', 235523, 'Certified Pre-Owned', 17, 'A', '2024-06-20 06:55:17'),
(107, 125, 'Wagon', 'BMW', '5 Series Touring', 'Diesel', 'CVT', 'Hybrid', '300cc', 4324, 'Cream', 'Gold', 1964, 1232312.00, 'Bohol', '', 123123, 'New', 17, 'A', '2024-06-20 06:55:49'),
(108, 125, 'Pickup Truck', 'Nissan', 'Frontier', 'Diesel', 'Manual', 'W12', '400cc', 3435, 'White', 'Orange', 1962, 99999999.99, 'Bukidnon', '', 13123, 'Used', 4, 'WQEQW', '2024-06-20 06:56:35'),
(109, 125, 'Pickup Truck', 'Nissan', 'Titan', 'Hybrid', 'CVT', 'I6', '115cc', 4345, 'Gray', 'Orange', 1964, 1124124.00, 'Biliran', '', 2312312, 'New', 16, '1', '2024-06-20 06:57:17'),
(110, 125, 'Minivan', 'Honda', 'Odyssey', 'Gasoline', 'Manual', 'Hybrid', '400cc', 4124, 'Tan', 'Gold', 1955, 211241.00, 'Bulacan', '', 4124, 'Used', 3, 'Q', '2024-06-20 06:57:49'),
(111, 125, 'Camper Van', 'Mercedes-Benz', 'Sprinter', 'Diesel', 'Manual', 'Hybrid', '300cc', 2349, 'Tan', 'Gold', 1965, 2321312.00, 'Bohol', '', 13123, 'New', 16, '1', '2024-06-20 06:58:15'),
(112, 125, 'Hatchback', 'Volkswagen', 'Golf GTI', 'Diesel', 'Manual', 'Hybrid', '300cc', 4001, 'Red', 'Gold', 1951, 2312312.00, 'Albay', '', 213123, 'Used', 18, '12', '2024-06-20 06:58:43'),
(113, 125, 'Pickup Truck', 'Ford', 'Ranger', 'Diesel', 'Semi-Automatic', 'Electric Motor', '300cc', 5345, 'White', 'Orange', 1965, 2321312.00, 'Benguet', '', 123123, 'New', 16, '1', '2024-06-20 06:59:11'),
(114, 125, 'Coupe', 'Mercedes-Benz', 'E-Class Coupe', 'Gasoline', 'Manual', 'Hybrid', '400cc', 4574, 'Red', 'Gold', 1964, 13123123.00, 'Bukidnon', '', 1231231, 'Used', 3, '12', '2024-06-20 06:59:37'),
(115, 125, 'Micro', 'Hyundai', 'i10', 'Electric', 'Manual', 'Supercharged V6', '300cc', 3536, 'Red', 'Gold', 1962, 312312.00, 'Bukidnon', '', 12321, 'Certified Pre-Owned', 17, '1', '2024-06-20 07:00:09'),
(116, 125, 'Coupe', 'Audi', 'R8', 'Gasoline', 'Manual', 'W12', '250cc', 5456, 'Tan', 'Gold', 1953, 23123.00, 'Aklan', '', 12312, 'Used', 17, 'A', '2024-06-20 07:01:06'),
(117, 125, 'Camper Van', 'Ford', 'Transit', 'Diesel', 'Semi-Automatic', 'Electric Motor', '115cc', 3536, 'White', 'Yellow', 1966, 312312.00, 'Bukidnon', '', 123213, 'Used', 17, 'A', '2024-06-20 07:03:38'),
(118, 125, 'Jeep', 'Jeep', 'Grand Cherokee', 'Diesel', 'Semi-Automatic', 'Hybrid', '400cc', 3435, 'Tan', 'Brown', 1964, 2131213.00, 'Bulacan', '', 1312, 'Certified Pre-Owned', 17, 'a', '2024-06-20 07:04:50'),
(119, 125, 'SUV', 'Nissan', 'Murano', 'Diesel', 'Semi-Automatic', 'Flat-6 (Boxer-6)', '115cc', 3243, 'Green', 'Purple', 1966, 123123.00, 'Bohol', '', 231, 'Used', 18, 'a', '2024-06-20 07:05:21'),
(120, 125, 'Micro', 'Suzuki', 'Celerio', 'Diesel', 'Manual', 'W16', '110cc', 3456, 'White', 'Purple', 1966, 12312312.00, 'Benguet', '', 123123, 'Used', 13, 'qa', '2024-06-20 07:05:53'),
(121, 125, 'Camper Van', 'Ford', 'Transit', 'Diesel', 'Manual', 'W16', '200cc', 1231, 'Cream', 'Gold', 1953, 1312312.00, 'Albay', '', 23123, 'Used', 14, 'q', '2024-06-20 07:06:46'),
(122, 125, 'Camper Van', 'Ford', 'Transit', 'Gasoline', 'Manual', 'Flat-6 (Boxer-6)', '400cc', 3243, 'White', 'Orange', 1961, 23432.00, 'Bulacan', '', 23423, 'Certified Pre-Owned', 17, '24332', '2024-06-20 07:07:24'),
(123, 125, 'Hatchback', 'Mazda', '3 Hatchback', 'Diesel', 'Manual', 'Electric Motor', '115cc', 6457, 'Tan', 'Gold', 1954, 14124.00, 'Benguet', '', 12412, 'Used', 4, '1', '2024-06-20 07:08:25'),
(124, 125, 'Pickup Truck', 'Toyota', 'Tundra', 'Diesel', 'Automatic', 'Hybrid', '300cc', 1234, 'Tan', 'Gold', 1962, 21421412.00, 'Bukidnon', '', 123123, 'New', 15, '`', '2024-06-20 07:13:51'),
(125, 125, 'Hatchback', 'Kia', 'Rio', 'Gasoline', 'Automatic', 'Electric Motor', '300cc', 1231, 'Tan', 'Gold', 1952, 12213123.00, 'Agusan del Sur', '', 123213, 'Used', 1, 'QWEQW', '2024-06-20 07:14:42'),
(126, 125, 'Van', 'Mercedes-Benz', 'Metris', 'Hybrid', 'Manual', 'Flat-6 (Boxer-6)', '100cc', 2532, 'Tan', 'Orange', 1960, 2343242.00, 'Biliran', '', 32442, 'Certified Pre-Owned', 14, 'A', '2024-06-20 07:15:27'),
(127, 125, 'Hatchback', 'Kia', 'Rio', 'Diesel', 'Semi-Automatic', 'W12', '100cc', 1234, 'Tan', 'Brown', 1966, 99999999.99, 'Bukidnon', '', 1231233, 'New', 16, '12', '2024-06-20 07:15:55'),
(128, 125, 'Sedan', 'Honda', 'Insight', 'Diesel', 'Semi-Automatic', 'Flat-6 (Boxer-6)', '115cc', 1532, 'Tan', 'Brown', 1950, 99999999.99, 'Agusan del Norte', '', 123123, 'Used', 16, 'A', '2024-06-20 07:16:54'),
(129, 125, 'Camper Van', 'Nissan', 'NV', 'Gasoline', 'Manual', 'Hybrid', '300cc', 5745, 'Blue', 'Gold', 1965, 123123.00, 'Biliran', '', 3213, 'Certified Pre-Owned', 16, 'a', '2024-06-20 07:18:17'),
(130, 125, 'Wagon', 'Mercedes-Benz', 'E-Class Wagon', 'Electric', 'Automatic', 'Hybrid', '300cc', 3464, 'Tan', 'Orange', 1950, 2412321.00, 'Agusan del Norte', '', 123123, 'Certified Pre-Owned', 17, 'a', '2024-06-20 07:18:55'),
(131, 125, 'Minivan', 'Toyota', 'Sienna', 'Gasoline', 'Automatic', 'Hybrid', '300cc', 2415, 'Blue', 'Purple', 1965, 99999999.99, 'Bohol', '', 123, 'New', 16, '1', '2024-06-20 07:19:33'),
(132, 125, 'Micro', 'Kia', 'Picanto', 'Gasoline', 'Semi-Automatic', 'W12', '400cc', 1235, 'Tan', 'Brown', 1964, 14114124.00, 'Biliran', '', 1412, 'New', 5, 'asd', '2024-06-20 07:20:13'),
(133, 125, 'Sedan', 'Toyota', 'Corolla', 'Diesel', 'Semi-Automatic', 'Flat-6 (Boxer-6)', '300cc', 5312, 'Tan', 'Orange', 1964, 99999999.99, 'Benguet', '', 123, 'New', 14, '1', '2024-06-20 07:20:43'),
(134, 125, 'Camper Van', 'Ford', 'Transit', 'Gasoline', 'Manual', 'Flat-6 (Boxer-6)', '300cc', 1245, 'Tan', 'Purple', 1963, 123123.00, 'Bulacan', '', 123, 'Certified Pre-Owned', 17, '1', '2024-06-20 07:21:16'),
(135, 125, 'Minivan', 'Honda', 'Odyssey', 'Electric', 'Automatic', 'Electric Motor', '400cc', 5125, 'Gray', 'Purple', 1965, 99999999.99, 'Bohol', '', 12412, 'New', 15, '1', '2024-06-20 07:21:48'),
(136, 125, 'Micro', 'Toyota', 'Wigo', 'Hybrid', 'Automatic', 'I5', '115cc', 12312, 'Beige', 'Brown', 1968, 12313.00, 'Bulacan', '', 12312, 'New', 18, '1231', '2024-06-20 07:22:33'),
(137, 125, 'Minivan', 'Honda', 'Odyssey', 'Gasoline', 'Manual', 'Hybrid', '300cc', 4125, 'Tan', 'Brown', 1966, 4124124.00, 'Bohol', '', 12312, 'New', 18, 'a', '2024-06-20 07:23:15'),
(138, 125, 'Micro', 'Toyota', 'Wigo', 'Electric', 'Manual', 'Turbocharged I4', '400cc', 1515, 'Beige', 'Gold', 1962, 123123.00, 'Biliran', '', 12321412, 'New', 16, '1', '2024-06-20 07:23:43'),
(139, 125, 'Hatchback', 'Kia', 'Rio', 'Gasoline', 'Manual', 'Electric Motor', '200cc', 124124, 'Cream', 'Brown', 1952, 31232.00, 'Agusan del Sur', '', 13151, 'Used', 8, 'q', '2024-06-20 07:24:19'),
(140, 125, 'Wagon', 'Subaru', 'Levorg', 'Gasoline', 'Manual', 'Turbocharged I4', '300cc', 4125, 'Red', 'Brown', 1951, 412412.00, 'Agusan del Sur', '', 12412, 'Certified Pre-Owned', 16, 'ed', '2024-06-20 07:24:49'),
(141, 125, 'Hatchback', 'Honda', 'Fit', 'Electric', 'Manual', 'W16', '300cc', 2222, 'Red', 'Orange', 1962, 444444.00, 'Bohol', '', 2222, 'Certified Pre-Owned', 3, 'DASDASD', '2024-06-20 07:36:35'),
(142, 113, 'Sedan', 'Toyota', 'Corolla', 'Diesel', 'Automatic', 'W12', '300cc', 4444, 'Black', 'Green', 1999, 150000.00, 'Cavite', '', 1997, 'Used', 2, 'rush', '2024-06-20 07:44:42'),
(143, 113, 'SUV', 'Honda', 'CR-V', 'Diesel', 'Manual', 'V16', '400cc', 3855, 'Black', 'Gray', 2000, 250000.00, 'Isabela', '', 1999, 'Used', 3, 'sheesh', '2024-06-20 07:46:38'),
(144, 113, 'Pickup Truck', 'Nissan', 'Frontier', 'Gasoline', 'Manual', 'Flat-4 (Boxer-4)', '400cc', 4000, 'Black', 'Brown', 2002, 190000.00, 'Nueva Ecija', '', 1993, 'Used', 2, 'bago', '2024-06-20 07:50:23'),
(145, 113, 'Coupe', 'Hyundai', 'Genesis Coupe', 'Gasoline', 'Automatic', 'Flat-6 (Boxer-6)', '450cc', 4100, 'Green', 'Silver', 2009, 400000.00, 'Aurora', '', 2001, 'Used', 1, 'ey', '2024-06-20 07:55:07'),
(146, 113, 'Van', 'Mercedes-Benz', 'Metris', 'Diesel', 'Manual', 'W16', '400cc', 3500, 'White', 'Black', 2010, 370000.00, 'Cagayan', '', 2005, 'Used', 2, 'rush', '2024-06-20 07:57:24'),
(147, 126, 'SUV', 'Honda', 'CR-V', 'Gasoline', 'Manual', 'W16', '400cc', 4000, 'Black', 'Gray', 2005, 300000.00, 'Aurora', '', 2000, 'Used', 1, 'rush', '2024-06-20 08:16:31'),
(148, 115, 'SUV', 'Honda', 'CR-V', 'Diesel', 'Manual', 'W16', '400cc', 3000, 'Tan', 'Green', 2004, 500000.00, 'Ilocos Norte', '', 2001, 'Used', 2, 'rsh', '2024-06-20 08:28:53'),
(149, 115, 'Sedan', 'Honda', 'Accord', 'Gasoline', 'Manual', 'W16', '400cc', 3000, 'Beige', 'Orange', 2005, 400000.00, 'Bohol', '', 2001, 'Used', 1, 'h', '2024-06-20 08:29:59'),
(150, 115, 'Pickup Truck', 'Toyota', 'Tacoma', 'Gasoline', 'Manual', 'W16', '300cc', 3000, 'White', 'Gray', 2000, 500000.00, 'Aurora', '', 1998, 'Used', 1, 'a', '2024-06-20 08:30:53'),
(151, 115, 'Coupe', 'Ford', 'Mustang', 'Gasoline', 'Manual', 'Turbocharged I4', '400cc', 4000, 'Green', 'Blue', 2008, 500000.00, 'Cagayan', '', 2000, 'Used', 1, 'd', '2024-06-20 08:31:57'),
(152, 115, 'Hatchback', 'Hyundai', 'Veloster', 'Gasoline', 'Automatic', 'Turbocharged I4', '400cc', 4000, 'Green', 'Silver', 2005, 600000.00, 'Bataan', '', 2000, 'Used', 2, 'h', '2024-06-20 08:35:58'),
(153, 114, 'Camper Van', 'Mercedes-Benz', 'Sprinter', 'Hybrid', 'Semi-Automatic', 'Hybrid', '300cc', 222, 'White', 'Brown', 1961, 222222.00, 'Isabela', 'Tumauini', 2222, 'Certified Pre-Owned', 4, 'asdasd', '2024-06-23 13:03:44');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `reply_to` int(11) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `vehicle_id`, `message`, `timestamp`, `reply_to`, `parent_id`) VALUES
(30, 115, 125, 112, 'asdasdasd', '2024-06-21 13:58:10', NULL, NULL),
(31, 125, 115, 112, 'asdasd', '2024-06-21 07:58:42', 30, NULL),
(32, 125, 115, 112, 'asdasdasd', '2024-06-21 07:59:01', 30, NULL),
(36, 125, 115, 112, 'asdasd', '2024-06-21 08:38:26', 30, NULL),
(37, 125, 115, 112, 'asdasdasdasdasdasdasdasd', '2024-06-21 08:38:55', 30, NULL),
(38, 125, 115, 152, 'asdasdasdasd', '2024-06-21 14:44:58', NULL, NULL),
(39, 125, 115, 152, 'asdasdasd', '2024-06-21 14:59:48', NULL, NULL),
(43, 115, 125, 112, 'asdasd', '2024-06-21 09:43:08', 31, NULL),
(44, 115, 125, 112, 'asdasd', '2024-06-21 09:43:11', 31, NULL),
(45, 125, 115, 112, 'GADDAMN', '2024-06-21 09:52:10', 30, NULL),
(46, 125, 115, 112, 'AHSDKAJSDHJKASHJDAHJSDHJKASHJKDAS', '2024-06-21 09:54:02', 30, NULL),
(47, 114, 115, 148, 'asdasd', '2024-06-23 13:42:51', NULL, NULL),
(48, 114, 125, 129, 's', '2024-06-23 14:51:58', NULL, NULL),
(49, 114, 125, 129, 'asdasd', '2024-06-23 08:53:25', 48, NULL),
(50, 115, 114, 148, 'asdasd', '2024-06-23 08:58:20', 47, NULL),
(51, 114, 115, 148, 'asd', '2024-06-23 09:00:10', 47, NULL),
(52, 114, 115, 150, 'asdsda', '2024-06-23 15:01:44', NULL, NULL),
(53, 114, 115, 150, 'asd', '2024-06-23 09:11:27', 52, NULL),
(54, 114, 115, 150, 'asdasd', '2024-06-23 09:12:46', 52, NULL),
(55, 114, 115, 150, 'asdasd', '2024-06-23 09:19:49', 52, NULL),
(56, 114, 113, 144, 'KISS KO VU MGA 70 hehehe', '2024-06-23 15:28:19', NULL, NULL),
(57, 114, 113, 144, 'AY KAHIT 2 nalang pala tapos mahigpit na hug hehe', '2024-06-23 09:28:39', 56, NULL),
(58, 113, 114, 144, 'OKAY PO :> MISS u', '2024-06-23 09:29:03', 56, NULL),
(59, 114, 113, 144, 'asdasd', '2024-06-23 10:00:57', 56, NULL),
(60, 125, 115, 152, 'uwefwbf', '2024-06-24 07:16:19', 39, NULL),
(61, 113, 125, 81, 'hm', '2024-06-24 13:19:14', NULL, NULL),
(62, 125, 113, 81, '1M', '2024-06-24 07:22:00', 61, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `id` int(11) NOT NULL,
  `listing_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `photos`
--

INSERT INTO `photos` (`id`, `listing_id`, `file_path`, `uploaded_at`) VALUES
(72, 113, 'uploads/bg1.jpg', '2024-06-16 15:30:40'),
(72, 113, 'uploads/car.jpg', '2024-06-16 15:30:40'),
(72, 113, 'uploads/car3.jpg', '2024-06-16 15:30:40'),
(73, 113, 'uploads/car.jpg', '2024-06-16 16:09:17'),
(73, 113, 'uploads/content4.png', '2024-06-16 16:09:17'),
(74, 113, 'uploads/car3.jpg', '2024-06-17 16:55:34'),
(74, 113, 'uploads/content1.png', '2024-06-17 16:55:34'),
(75, 114, 'uploads/hondacivic.png', '2024-06-18 03:24:58'),
(76, 125, 'uploads/kkk.jpg', '2024-06-19 07:52:08'),
(76, 125, 'uploads/kk.jpg', '2024-06-19 07:52:08'),
(76, 125, 'uploads/k.jpg', '2024-06-19 07:52:08'),
(76, 125, 'uploads/greencar.jpg', '2024-06-19 07:52:08'),
(77, 125, 'uploads/kkk.jpg', '2024-06-19 07:55:05'),
(77, 125, 'uploads/k.jpg', '2024-06-19 07:55:05'),
(77, 125, 'uploads/redcar2.jpg', '2024-06-19 07:55:05'),
(78, 125, 'uploads/k.jpg', '2024-06-19 11:57:01'),
(78, 125, 'uploads/blackcar.jpg', '2024-06-19 11:57:01'),
(79, 125, 'uploads/k.jpg', '2024-06-19 12:18:50'),
(79, 125, 'uploads/redcar2.jpg', '2024-06-19 12:18:50'),
(80, 125, 'uploads/k.jpg', '2024-06-19 12:19:14'),
(80, 125, 'uploads/redcar2.jpg', '2024-06-19 12:19:14'),
(81, 125, 'uploads/home_img.png', '2024-06-19 12:21:28'),
(82, 125, 'uploads/k.jpg', '2024-06-19 12:28:25'),
(82, 125, 'uploads/blackcar.jpg', '2024-06-19 12:28:25'),
(83, 125, 'uploads/imgSUV.jpg', '2024-06-19 12:38:26'),
(83, 125, 'uploads/kk.jpg', '2024-06-19 12:38:26'),
(84, 125, 'uploads/img5.jpg', '2024-06-19 12:41:10'),
(84, 125, 'uploads/k.jpg', '2024-06-19 12:41:10'),
(85, 125, 'uploads/ford.jpg', '2024-06-19 12:44:54'),
(85, 125, 'uploads/kk.jpg', '2024-06-19 12:44:54'),
(86, 125, 'uploads/browncar.jpg', '2024-06-19 12:57:24'),
(87, 125, 'uploads/whitecae.jpg', '2024-06-19 13:03:37'),
(88, 125, 'uploads/imgBmw.jpg', '2024-06-19 13:06:04'),
(89, 125, 'uploads/browncar.jpg2.jpg', '2024-06-19 13:09:11'),
(90, 114, 'uploads/greencar.jpg', '2024-06-20 06:23:40'),
(90, 114, 'uploads/hunchback.jpg', '2024-06-20 06:23:40'),
(90, 114, 'uploads/img2.jpg', '2024-06-20 06:23:40'),
(91, 114, 'uploads/ford.jpg', '2024-06-20 06:26:40'),
(91, 114, 'uploads/img2.jpg', '2024-06-20 06:26:40'),
(91, 114, 'uploads/k.jpg', '2024-06-20 06:26:40'),
(92, 114, 'uploads/sedantype.png', '2024-06-20 06:32:31'),
(93, 114, 'uploads/suvtype.png', '2024-06-20 06:33:57'),
(94, 114, 'uploads/imgSUV.jpg', '2024-06-20 06:36:04'),
(95, 114, 'uploads/blackcar.jpg', '2024-06-20 06:37:20'),
(96, 114, 'uploads/browncar.jpg', '2024-06-20 06:38:21'),
(97, 114, 'uploads/cabriolet.png', '2024-06-20 06:38:56'),
(98, 114, 'uploads/car3.png', '2024-06-20 06:42:48'),
(99, 114, 'uploads/campvan.png', '2024-06-20 06:44:08'),
(100, 114, 'uploads/coupetype.png', '2024-06-20 06:45:12'),
(101, 114, 'uploads/car3.png', '2024-06-20 06:45:45'),
(102, 114, 'uploads/ford.jpg', '2024-06-20 06:46:18'),
(103, 114, 'uploads/greencar.jpg', '2024-06-20 06:47:10'),
(104, 114, 'uploads/cabriolet.png', '2024-06-20 06:48:13'),
(105, 114, 'uploads/electric.png', '2024-06-20 06:49:27'),
(106, 125, 'uploads/electric.png', '2024-06-20 06:55:17'),
(107, 125, 'uploads/greencar.jpg', '2024-06-20 06:55:49'),
(108, 125, 'uploads/home_img.png', '2024-06-20 06:56:35'),
(109, 125, 'uploads/campvan.png', '2024-06-20 06:57:17'),
(110, 125, 'uploads/car3.png', '2024-06-20 06:57:49'),
(111, 125, 'uploads/electric.png', '2024-06-20 06:58:15'),
(112, 125, 'uploads/car3.png', '2024-06-20 06:58:43'),
(113, 125, 'uploads/electric.png', '2024-06-20 06:59:11'),
(114, 125, 'uploads/car3.png', '2024-06-20 06:59:37'),
(115, 125, 'uploads/cabriolet.png', '2024-06-20 07:00:09'),
(116, 125, 'uploads/coupetype.png', '2024-06-20 07:01:06'),
(117, 125, 'uploads/home_img.png', '2024-06-20 07:03:38'),
(118, 125, 'uploads/browncar.jpg', '2024-06-20 07:04:50'),
(119, 125, 'uploads/greencar.jpg', '2024-06-20 07:05:21'),
(120, 125, 'uploads/electric.png', '2024-06-20 07:05:53'),
(121, 125, 'uploads/cabriolet.png', '2024-06-20 07:06:46'),
(122, 125, 'uploads/img5.jpg', '2024-06-20 07:07:24'),
(123, 125, 'uploads/hutchtype.png', '2024-06-20 07:08:25'),
(124, 125, 'uploads/car3.png', '2024-06-20 07:13:51'),
(125, 125, 'uploads/ford.jpg', '2024-06-20 07:14:42'),
(126, 125, 'uploads/cabriolet.png', '2024-06-20 07:15:27'),
(127, 125, 'uploads/electric.png', '2024-06-20 07:15:55'),
(128, 125, 'uploads/car3.png', '2024-06-20 07:16:54'),
(129, 125, 'uploads/hutchtype.png', '2024-06-20 07:18:17'),
(130, 125, 'uploads/ford.jpg', '2024-06-20 07:18:55'),
(131, 125, 'uploads/campvan.png', '2024-06-20 07:19:33'),
(132, 125, 'uploads/cabriolet.png', '2024-06-20 07:20:13'),
(133, 125, 'uploads/hutchtype.png', '2024-06-20 07:20:43'),
(134, 125, 'uploads/electric.png', '2024-06-20 07:21:16'),
(135, 125, 'uploads/greencar.jpg', '2024-06-20 07:21:48'),
(136, 125, 'uploads/greencar.jpg', '2024-06-20 07:22:33'),
(137, 125, 'uploads/greencar.jpg', '2024-06-20 07:23:15'),
(138, 125, 'uploads/ford.jpg', '2024-06-20 07:23:43'),
(139, 125, 'uploads/imgBmw.jpg', '2024-06-20 07:24:19'),
(140, 125, 'uploads/cabriolet.png', '2024-06-20 07:24:49'),
(141, 125, 'uploads/img4.jpg', '2024-06-20 07:36:35'),
(141, 125, 'uploads/img5.jpg', '2024-06-20 07:36:35'),
(141, 125, 'uploads/img6.jpg', '2024-06-20 07:36:35'),
(142, 113, 'uploads/sedantype.png', '2024-06-20 07:44:42'),
(142, 113, 'uploads/sedan.jpg', '2024-06-20 07:44:42'),
(143, 113, 'uploads/suvtype.png', '2024-06-20 07:46:38'),
(143, 113, 'uploads/suv.jpg', '2024-06-20 07:46:38'),
(144, 113, 'uploads/pickuptype.png', '2024-06-20 07:50:23'),
(145, 113, 'uploads/coupetype.png', '2024-06-20 07:55:07'),
(145, 113, 'uploads/coupe.jpg', '2024-06-20 07:55:07'),
(146, 113, 'uploads/vantype.png', '2024-06-20 07:57:24'),
(147, 126, 'uploads/suvtype.png', '2024-06-20 08:16:31'),
(147, 126, 'uploads/suv.jpg', '2024-06-20 08:16:31'),
(148, 115, 'uploads/suvtype.png', '2024-06-20 08:28:53'),
(148, 115, 'uploads/suv.jpg', '2024-06-20 08:28:53'),
(149, 115, 'uploads/sedantype.png', '2024-06-20 08:29:59'),
(149, 115, 'uploads/sedan.jpg', '2024-06-20 08:29:59'),
(150, 115, 'uploads/pickuptype.png', '2024-06-20 08:30:53'),
(151, 115, 'uploads/coupetype.png', '2024-06-20 08:31:57'),
(151, 115, 'uploads/coupe.jpg', '2024-06-20 08:31:57'),
(152, 115, 'uploads/blackcar.jpg', '2024-06-20 08:35:58'),
(152, 115, 'uploads/browncar.jpg2.jpg', '2024-06-20 08:35:58'),
(153, 114, 'uploads/blackcar.jpg', '2024-06-23 13:03:44'),
(153, 114, 'uploads/browncar.jpg', '2024-06-23 13:03:44'),
(153, 114, 'uploads/browncar.jpg2.jpg', '2024-06-23 13:03:44');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_requests`
--

CREATE TABLE `purchase_requests` (
  `id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `status` enum('Pending','In Process','Delivered','Declined') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `message` text DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `delivered_date` timestamp NULL DEFAULT NULL,
  `rejection_reason` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_requests`
--

INSERT INTO `purchase_requests` (`id`, `vehicle_id`, `buyer_id`, `status`, `created_at`, `message`, `location`, `delivered_date`, `rejection_reason`) VALUES
(3, 73, 115, 'Delivered', '2024-06-17 15:56:09', 'asdasd', 'TUMAUINI, Isabela - Shell', '2024-06-17 09:56:33', ''),
(4, 88, 113, 'Declined', '2024-06-19 16:31:53', 'Sure buyer', 'Isabela', NULL, 'Malayo, Jolo kame'),
(5, 91, 125, 'Declined', '2024-06-20 07:28:00', 'hehe', 'TUMAUINI GAR', NULL, 'ANLAYo taNGA'),
(7, 105, 125, 'Delivered', '2024-06-20 07:34:30', 'asdasdasd', 'zxcvbnm', NULL, ''),
(11, 146, 115, 'Delivered', '2024-06-22 13:50:26', 'asdasd', 'asd', '2024-06-22 07:50:57', ''),
(12, 152, 113, 'Delivered', '2024-06-22 13:59:47', 'asdasdasd', 'asdasd', '2024-06-22 08:01:08', ''),
(13, 151, 113, 'Declined', '2024-06-22 14:01:51', 'asd', 'asd', NULL, 'TANGINAKA'),
(15, 143, 115, 'Delivered', '2024-06-22 14:48:56', NULL, NULL, '2024-06-22 09:09:23', '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `verify_token` varchar(155) NOT NULL,
  `verify_status` tinyint(2) NOT NULL DEFAULT 0 COMMENT '0 = no 1= yes',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `age`, `phone`, `email`, `password`, `verify_token`, `verify_status`, `created_at`) VALUES
(113, 'sie', 'namon', 32, '+639752432696', 'vider851@gmail.com', '$2y$10$dQmD5Kiv5D0ptNl4iwEpzu5tfP2oO.ksIbtupYbivClDLa4etsyIS', '1ec50fb2bc6085bac4527b75eef88dac', 1, '2024-06-16 14:20:40'),
(114, 'eunico', 'amor', 23, '+639453360767', 'san12kaman@gmail.com', '$2y$10$2Um3S9p5IAq04pp90W1wFeCxVpHqlAblsfJyjRaEo5hUmOzr4XaVu', '4a801c7df4d2be8206de6317943c2439', 1, '2024-06-16 15:21:20'),
(115, 'shadow', 'fiend', 19, '+639999999999', 'aruammum@gmail.com', '$2y$10$qb7gZtQ39FlDNo4LeBH.YOsRo/swat1eN2mF.KScjsyfqOrRXXq0C', '', 1, '2024-06-17 13:53:50'),
(125, 'das', 'bord', 20, '+639462866429', 'manahanchelsie6@gmail.com', '$2y$10$zySdEutP6b49.5Ead4dIAemZFOXBf4bAWevSa9zK900wa6B8Pj/sC', '9c88de094bbce5d73c84dbdbe761c6b8', 1, '2024-06-19 07:41:06'),
(126, 'eman', 'az', 21, '+639172451506', 'sjaymarsebastian@gmail.com', '$2y$10$gYM8T9U7L1QHPSVBFGlMte357wxrDY5xukVqdsGeP.wd61uxQG8ky', 'dce2271d5da572570ecfbb5cf60b2604', 1, '2024-06-20 08:11:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `listings`
--
ALTER TABLE `listings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `vehicle_id` (`vehicle_id`);

--
-- Indexes for table `photos`
--
ALTER TABLE `photos`
  ADD KEY `listing_id` (`listing_id`);

--
-- Indexes for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `listings`
--
ALTER TABLE `listings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `conversations_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `listings`
--
ALTER TABLE `listings`
  ADD CONSTRAINT `listings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`vehicle_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_requests`
--
ALTER TABLE `purchase_requests`
  ADD CONSTRAINT `fk_buyer` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `fk_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `listings` (`id`),
  ADD CONSTRAINT `purchase_requests_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `listings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `purchase_requests_ibfk_2` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
