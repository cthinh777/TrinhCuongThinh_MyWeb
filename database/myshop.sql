-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2026 at 07:27 AM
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
-- Database: `myshop`
--
CREATE DATABASE IF NOT EXISTS `myshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `myshop`;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Aula', 'aula', 'Thuong hieu AULA', NULL, 1, '2026-12-29 12:56:33', '2026-12-29 12:56:33'),
(2, 'Logitech', 'logitech', 'Thuong hieu Logitech', NULL, 1, '2026-12-29 12:56:33', '2026-12-29 12:56:33'),
(3, 'Razer', 'razer', 'Thuong hieu Razer', NULL, 1, '2026-12-29 12:56:33', '2026-12-29 12:56:33'),
(4, 'Dareu', 'dareu', 'Thuong hieu Dareu', NULL, 1, '2026-12-29 12:56:33', '2026-12-29 12:56:33'),
(5, 'Zowie', 'zowie', 'Thuong hieu Zowie', NULL, 1, '2026-12-29 12:56:33', '2026-12-29 12:56:33');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Bàn phím', 'ban-phim', 'Các loại bàn phím gaming', NULL, 1, '2026-12-29 13:04:49', '2026-12-29 13:04:49'),
(2, 'Chuột gaming', 'chuot-gaming', 'Các loại chuột gaming', NULL, 1, '2026-12-29 13:04:49', '2026-12-29 13:04:49'),
(3, 'Tai nghe', 'tai-nghe', 'Các loại tai nghe gaming', NULL, 1, '2026-12-29 13:04:49', '2026-12-29 13:04:49'),
(4, 'Lót chuột', 'lot-chuot', 'Các loại lót chuột gaming', NULL, 1, '2026-12-29 13:04:49', '2026-12-29 13:04:49'),
(5, 'Phụ kiện gaming', 'phu-kien-gaming', 'Các phụ kiện dành cho gaming', NULL, 1, '2026-12-29 13:04:49', '2026-12-29 13:04:49');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 'SP001', 'Aula F75', 'aula-f75', 1500000.00, 1350000.00, 20, NULL, 'Ban phim co Aula F75', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(2, 4, 1, 'SP002', 'Aula S75', 'aula-s75', 1800000.00, 1650000.00, 15, NULL, 'Ban phim co Aula S75', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(3, 4, 1, 'SP003', 'Aula F108', 'aula-f108', 2200000.00, 2000000.00, 10, NULL, 'Ban phim co Aula f108', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(4, 4, 1, 'SP004', 'Aula SC650', 'aula-sc650', 500000.00, 450000.00, 25, NULL, 'Chuot gaming Aula', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(5, 4, 2, 'SP005', 'Logitech G Pro X TKL', 'logitech-g-pro-x-tkl', 2500000.00, 2300000.00, 15, NULL, 'Ban phim Logitech', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(6, 4, 2, 'SP006', 'PRO X SUPERLIGHT 2 DEX', 'logitech-proxsuperlight2', 1200000.00, 1100000.00, 20, NULL, 'Chuot gaming Logitech', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(7, 4, 2, 'SP007', 'Logitech Pro X 2 LightSpeed Wireless', 'logitech-pro-x2-lightspeed', 450000.00, 400000.00, 30, NULL, 'tai nghe logitech', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(8, 4, 2, 'SP008', 'PRO X CONTROL', 'logitech-proxcontrol', 900000.00, 850000.00, 15, NULL, 'pad chuot logitech', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(9, 4, 3, 'SP009', 'Razer BlackWidow', 'razer-blackwidow', 3000000.00, 2800000.00, 10, NULL, 'Ban phim co Razer', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(10, 4, 3, 'SP010', 'Razer DeathAdder', 'razer-deathadder', 1500000.00, 1350000.00, 15, NULL, 'Chuot gaming Razer', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(11, 4, 3, 'SP011', 'Razer Viper Mini', 'razer-viper-mini', 900000.00, 800000.00, 20, NULL, 'Chuot Razer Viper Mini', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(12, 4, 3, 'SP012', 'Razer Huntsman', 'razer-huntsman', 3500000.00, 3200000.00, 8, NULL, 'Ban phim Razer Huntsman', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(13, 4, 4, 'SP013', 'Dareu EK87', 'dareu-ek87', 700000.00, 650000.00, 20, NULL, 'Ban phim Dareu EK87', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(14, 4, 4, 'SP014', 'Dareu Flex75', 'dareu-flex75', 850000.00, 800000.00, 15, NULL, 'Ban phim Dareu flex75', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(15, 4, 4, 'SP015', 'Dareu EM908', 'dareu-em908', 350000.00, 300000.00, 30, NULL, 'Chuot gaming Dareu', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(16, 4, 4, 'SP016', 'Dareu LM115G', 'dareu-lm115g', 250000.00, 220000.00, 25, NULL, 'Chuot Dareu khong day', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(17, 4, 5, 'SP017', 'Zowie EC2', 'zowie-ec2', 1800000.00, 1650000.00, 10, NULL, 'Chuot gaming Zowie EC2', 1, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(18, 4, 5, 'SP018', 'Zowie EC1', 'zowie-ec1', 1900000.00, 1750000.00, 10, NULL, 'Chuot gaming Zowie EC1', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(19, 4, 5, 'SP019', 'Zowie FK2', 'zowie-fk2', 1700000.00, 1550000.00, 12, NULL, 'Chuot gaming Zowie FK2', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58'),
(20, 4, 5, 'SP020', 'Zowie S2', 'zowie-s2', 1750000.00, 1600000.00, 12, NULL, 'Chuot gaming Zowie S2', 0, 1, '2026-12-29 13:13:58', '2026-12-29 13:13:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@gmail.com', '$2y$10$Y64IiNbrI7O6E88MMmt.nO/Tw18tNCu/T/vmoEGVXx2hBgiZxaeVa', '0901234567', 'TP Ho Chi Minh', NULL, 'admin', 1, '2026-12-29 13:26:29', '2026-12-29 13:26:29'),
(2, 'Nhan vien', 'staff', 'staff@gmail.com', '$2y$10$Y64IiNbrI7O6E88MMmt.nO/Tw18tNCu/T/vmoEGVXx2hBgiZxaeVa', '0901234568', 'TP Ho Chi Minh', NULL, 'staff', 1, '2026-12-29 13:26:29', '2026-12-29 13:26:29'),
(3, 'Khach hang', 'customer', 'customer@gmail.com', '$2y$10$Y64IiNbrI7O6E88MMmt.nO/Tw18tNCu/T/vmoEGVXx2hBgiZxaeVa', '0901234569', 'TP Ho Chi Minh', NULL, 'customer', 1, '2026-12-29 13:26:29', '2026-12-29 13:26:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
