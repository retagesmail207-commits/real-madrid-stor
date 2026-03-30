-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 08:10 PM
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
-- Database: `real_madrid_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--
CREATE DATABASE real_madrid_store;
USE real_madrid_store;

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `details` text DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `stock` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `description`, `details`, `image_url`, `stock`, `created_at`) VALUES
(41, 'Real Madrid Home Jersey 2024/25', 89.99, 'jerseys', 'Official Real Madrid home jersey for the 2024/25 season. Features premium quality and club crest.', '100% polyester, moisture-wicking fabric, authentic club crest, Adidas logo. Perfect for match days.', 'https://images.unsplash.com/photo-1577223625816-7546f13df25d?w=400', 15, '2026-03-30 18:09:02'),
(42, 'Real Madrid Away Jersey 2024/25', 89.99, 'jerseys', 'Official Real Madrid away jersey featuring modern design in navy blue with gold accents.', 'Breathable fabric, official club branding, perfect for away matches. Premium quality materials.', 'https://images.unsplash.com/photo-1589487391730-58f20eb2c308?w=400', 12, '2026-03-30 18:09:02'),
(43, 'Vinícius Jr #7 Jersey', 109.99, 'jerseys', 'Personalized Vinícius Jr #7 jersey. Official player version with authentic printing.', 'Player version jersey with heat-sealed badges, official name and number printing. Same as worn by players.', 'https://images.unsplash.com/photo-1551958219-acbc608c6377?w=400', 8, '2026-03-30 18:09:02'),
(44, 'Jude Bellingham #5 Jersey', 109.99, 'jerseys', 'Official Jude Bellingham #5 jersey. The new sensation of Real Madrid.', 'Authentic player version with Bellingham #5 printing, UEFA Champions League badges, premium fabric.', 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?w=400', 8, '2026-03-30 18:09:02'),
(45, 'Real Madrid Training Jacket', 64.99, 'training', 'Official training jacket worn by Real Madrid players during practice sessions.', 'Full zip jacket with club crest, moisture-wicking technology, training collection design.', 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=400', 20, '2026-03-30 18:09:02'),
(46, 'Real Madrid 3rd Jersey', 89.99, 'jerseys', 'Real Madrid third jersey with unique design featuring club colors.', 'Alternative kit for special matches, premium Adidas quality, official club crest.', 'https://images.unsplash.com/photo-1522778119026-d364f97c3b9a?w=400', 10, '2026-03-30 18:09:02'),
(47, 'Real Madrid Track Pants', 54.99, 'training', 'Official Real Madrid training pants for comfortable workout sessions.', 'Elastic waistband, club logo, moisture-wicking fabric, perfect for training.', 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=400', 25, '2026-03-30 18:09:02'),
(48, 'Real Madrid Cap', 24.99, 'accessories', 'Official Real Madrid cap with embroidered club crest.', 'Adjustable strap, embroidered crest, one size fits most, premium cotton material.', 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400', 30, '2026-03-30 18:09:02'),
(49, 'Real Madrid Scarf', 19.99, 'accessories', 'Official Real Madrid scarf. Perfect for match days and cold weather.', '100% acrylic, club colors (white, gold, navy), official crest design, warm and comfortable.', 'https://images.unsplash.com/photo-1567254790684-24f57d4d84b0?w=400', 25, '2026-03-30 18:09:02'),
(50, 'Real Madrid Backpack', 49.99, 'accessories', 'Official Real Madrid backpack with multiple compartments for daily use.', 'Durable material, laptop compartment (15 inches), club branding, comfortable straps.', 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400', 10, '2026-03-30 18:09:02'),
(51, 'Real Madrid Hoodie', 69.99, 'training', 'Official Real Madrid hoodie for casual wear and training sessions.', 'Soft cotton blend, front pocket, adjustable hood, club crest embroidery.', 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400', 18, '2026-03-30 18:09:02'),
(52, 'Real Madrid Socks (3 Pack)', 14.99, 'accessories', 'Official Real Madrid socks set of 3 pairs with club logo.', 'Comfortable cotton blend, reinforced heel and toe, club colors, official branding.', 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=400', 40, '2026-03-30 18:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
