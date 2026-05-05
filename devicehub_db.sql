-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 03:04 AM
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
-- Database: `devicehub_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_amount`, `order_date`) VALUES
(1, 1, NULL, '2026-04-28 06:41:17'),
(2, 1, NULL, '2026-04-28 06:42:04'),
(3, 1, NULL, '2026-05-02 03:04:55'),
(4, 1, 9500.00, '2026-05-02 03:15:16'),
(5, 1, 9500.00, '2026-05-02 03:15:24'),
(6, 1, 10500.00, '2026-05-02 09:16:12'),
(7, 1, 6800.00, '2026-05-02 09:18:43'),
(8, 1, 706100.00, '2026-05-02 09:40:41'),
(9, 4, 59100.00, '2026-05-05 00:38:05'),
(10, 4, 12500.00, '2026-05-05 00:43:41');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price_at_purchase` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price_at_purchase`) VALUES
(1, 1, 3, NULL, 12500.00),
(3, 3, 17, NULL, 7500.00),
(4, 4, 5, NULL, 9500.00),
(5, 5, 5, NULL, 9500.00),
(6, 6, 16, NULL, 10500.00),
(7, 7, 9, NULL, 6800.00),
(8, 8, 4, NULL, 8900.00),
(9, 8, 2, NULL, 4500.00),
(10, 8, 1, NULL, 7500.00),
(11, 8, 3, NULL, 12500.00),
(12, 8, 21, NULL, 7800.00),
(13, 8, 22, NULL, 45000.00),
(14, 8, 20, NULL, 6500.00),
(15, 8, 19, NULL, 8500.00),
(16, 8, 18, NULL, 7200.00),
(17, 8, 13, NULL, 4200.00),
(18, 8, 14, NULL, 7900.00),
(19, 8, 15, NULL, 9800.00),
(20, 8, 16, NULL, 10500.00),
(21, 8, 17, NULL, 7500.00),
(22, 8, 26, NULL, 28000.00),
(23, 8, 25, NULL, 18500.00),
(24, 8, 24, NULL, 24900.00),
(25, 8, 23, NULL, 32500.00),
(26, 8, 12, NULL, 3800.00),
(27, 8, 11, NULL, 8200.00),
(28, 8, 10, NULL, 5900.00),
(29, 8, 9, NULL, 6800.00),
(30, 8, 8, NULL, 14500.00),
(31, 8, 5, NULL, 9500.00),
(32, 8, 7, NULL, 5200.00),
(33, 9, 3, NULL, 12500.00),
(34, 9, 25, NULL, 18500.00),
(35, 9, 2, NULL, 4500.00),
(36, 9, 4, NULL, 8900.00),
(37, 9, 5, NULL, 9500.00),
(38, 9, 7, NULL, 5200.00),
(39, 10, 3, NULL, 12500.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `category` enum('Keyboard','Mouse','Monitor','Headset','Other') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_name`, `category`, `price`, `stock_quantity`, `description`, `image_path`) VALUES
(1, 'Logitech G Pro X', 'Keyboard', 7500.00, 15, 'Pro-grade mechanical gaming keyboard with swappable switches.', 'logitech g pro x.jpg'),
(2, 'Razer DeathAdder V3', 'Mouse', 4500.00, 20, 'Ultra-lightweight ergonomic esports mouse with 30K DPI sensor.', 'Razer deathadder.jpg'),
(3, 'ASUS TUF VG249Q', 'Monitor', 12500.00, 10, '24-inch Full HD IPS gaming monitor with 144Hz refresh rate.', 'asus tuf 3.jpg'),
(4, 'SteelSeries Arctis 7', 'Headset', 8900.00, 12, 'Lossless 2.4 GHz wireless audio designed for low-latency gaming.', 'SteelSeriesArctis7.jpg'),
(5, 'Elgato Facecam', 'Other', 9500.00, 5, 'Professional-grade 1080p60 webcam for streaming and conferencing.', 'elgatofacecam.jpg'),
(7, 'Keychron K2 V2', 'Keyboard', 5200.00, 25, 'Wireless mechanical keyboard with a 75% compact layout and RGB backlighting.', 'Keychron.jpg'),
(8, 'Corsair K100 RGB', 'Keyboard', 14500.00, 8, 'Optical-mechanical gaming keyboard with AXON hyper-processing technology.', 'Corsair.jpg'),
(9, 'Ducky One 3 TKL', 'Keyboard', 6800.00, 10, 'Hot-swappable mechanical keyboard featuring Quack Mechanics design.', 'ducky.jpg'),
(10, 'Razer Huntsman Mini', 'Keyboard', 5900.00, 15, '60% optical gaming keyboard with mercury white finish and clicky switches.', 'razerhuntsman.jpg'),
(11, 'Logitech G502 X Plus', 'Mouse', 8200.00, 12, 'Wireless gaming mouse with LIGHTFORCE hybrid switches and LIGHTSPEED tech.', 'logitechG502.jpg'),
(12, 'Glorious Model O 2', 'Mouse', 3800.00, 30, 'Ultra-lightweight honeycomb gaming mouse with high-performance sensor.', 'Glorious.jpg'),
(13, 'Zowie EC2-C', 'Mouse', 4200.00, 18, 'Ergonomic mouse designed specifically for competitive FPS gaming.', 'ZowieEC2.jpg'),
(14, 'Razer Viper V2 Pro', 'Mouse', 7900.00, 10, 'Symmetrical ultra-lightweight wireless esports mouse for pro players.', 'Razervipermini.jpg'),
(15, 'HyperX Cloud Alpha Wireless', 'Headset', 9800.00, 15, 'Wireless headset with 300 hours of battery life and dual-chamber drivers.', 'HyperX.jpg'),
(16, 'Razer BlackShark V2 Pro', 'Headset', 10500.00, 10, 'Wireless esports headset with titanium 50mm drivers and wideband mic.', 'Razerblackshark.jpg'),
(17, 'Sennheiser Game Zero', 'Headset', 7500.00, 5, 'Closed-back acoustic gaming headset with foldable design and noise-canceling mic.', 'Sennheiser.jpg'),
(18, 'Logitech G733 K/DA', 'Headset', 7200.00, 14, 'Lightspeed wireless RGB gaming headset with custom League of Legends skin.', 'LogitechG733.jpg'),
(19, 'Elgato Stream Deck MK.2', 'Other', 8500.00, 20, '15 customizable LCD keys to control apps, tools, and platforms.', 'Elgatostreamdeck.jpg'),
(20, 'Blue Yeti USB Mic', 'Other', 6500.00, 12, 'Multi-pattern USB microphone for recording, streaming, and podcasting.', 'Blueyeti.jpg'),
(21, 'Razer Seiren V2 Pro', 'Other', 7800.00, 8, 'Professional-grade dynamic USB microphone with high-pass filter.', 'Razerseiren.jpg'),
(22, 'Secretlab Magnus Pro', 'Other', 45000.00, 3, 'Sit-to-stand metal desk with integrated power supply and cable management.', 'magnuspro.png'),
(23, 'Samsung Odyssey G7', 'Monitor', 32500.00, 8, '32-inch QLED curved gaming monitor with 240Hz refresh rate and G-Sync.', 'Samsungodyssey.jpg'),
(24, 'LG UltraGear 27GP850', 'Monitor', 24900.00, 12, '27-inch Nano IPS QHD gaming monitor with 1ms response time and 165Hz.', 'LGUltragear.jpg'),
(25, 'Gigabyte M27Q', 'Monitor', 18500.00, 15, '27-inch 170Hz KVM gaming monitor with 1440p resolution and SuperSpeed IPS.', 'Gigabyte.jpg'),
(26, 'Dell Alienware AW2521H', 'Monitor', 28000.00, 6, '24.5-inch FHD monitor with a blazing fast 360Hz refresh rate for pros.', 'Alienware.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 1, 5, 'The Logitech G Pro X is incredibly responsive. Best keyboard I have ever used!', '2026-05-02 02:32:18'),
(2, 1, 3, 4, 'Great monitor for the price. The 144Hz is a game changer for Valorant.', '2026-05-02 02:32:18'),
(3, 1, 4, 3, 'Headset is comfortable but the mic quality could be a bit better.', '2026-05-02 02:32:18');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Customer') DEFAULT 'Customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `wallet_balance` decimal(10,2) DEFAULT 100000.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `wallet_balance`) VALUES
(1, 'rui', 'quimingtristan@gmail.com', '$2y$10$fvq5eweHicjNFGGV1mIZ/.GiNxBccOAb285b8WOR2UWIvey9zgHZS', 'Customer', '2026-04-13 10:26:33', 9326600.00),
(3, 'Tj', 'quimingtristan04@gmail.com', '$2y$10$A7/8ti/IGIVJK3qw9e6l.ORtDlMOTfXszQr/eoCKkfp0jl1whwbSG', 'Customer', '2026-05-02 03:29:38', 100000.00),
(4, 'linthon', 'linthontagalicud@gmail.com', '$2y$10$qJsGhrRkGX7yYnjB2ybioORG/t/ycqijQu8QvFrq7mbFUGJwKXAsm', 'Customer', '2026-05-05 00:37:08', 10078400.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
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
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
