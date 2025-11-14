-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2025 at 07:38 PM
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
-- Database: `db_register`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(500) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `quantity`, `image`) VALUES
(1, 'Coca Cola', 25.00, 'drinks', 132, ''),
(2, 'Sprite', 25.00, 'drinks', 12, ''),
(3, 'Pepsi', 25.00, 'drinks', 22, ''),
(4, 'Water', 15.00, 'drinks', 148, ''),
(5, 'Chips', 30.00, 'snacks', 45, ''),
(6, 'Candy', 10.00, 'snacks', 186, ''),
(8, 'pencil', 7.00, 'stationery', 10, ''),
(9, 'Johnsons', 12.00, 'soap', 12, ''),
(12, 'Sunsilk Shampoo', 6.00, 'hair care', 18, ''),
(13, 'Cream Silk Conditioner', 8.00, 'hair care', 20, ''),
(14, 'Yellow Pad', 55.00, 'stationery', 4, ''),
(15, 'Ballpen', 15.00, 'stationery', 12, ''),
(16, 'Notebook', 22.00, 'stationery', 30, ''),
(17, 'Eraser', 5.00, 'stationery', 50, ''),
(18, 'Sharpener', 8.00, 'stationery', 40, ''),
(19, 'Glue Stick', 20.00, 'stationery', 25, ''),
(20, 'Scissors', 35.00, 'stationery', 15, ''),
(21, 'Instant Noodles', 18.00, 'food', 60, ''),
(22, 'Canned Tuna', 45.00, 'food', 30, ''),
(23, 'Canned Sardines', 28.00, 'food', 40, ''),
(24, 'Biscuits', 12.00, 'snacks', 100, ''),
(25, 'Crackers', 15.00, 'snacks', 120, ''),
(26, 'Iced Tea', 20.00, 'drinks', 70, ''),
(27, 'Orange Juice', 22.00, 'drinks', 65, ''),
(28, 'Apple Juice', 22.00, 'drinks', 65, ''),
(29, 'Toothbrush', 30.00, 'toiletries', 50, ''),
(30, 'Toothpaste', 40.00, 'toiletries', 45, ''),
(31, 'Bar Soap', 25.00, 'toiletries', 80, ''),
(32, 'Hand Sanitizer', 50.00, 'toiletries', 35, ''),
(33, 'T-shirt', 150.00, 'apparel', 20, ''),
(34, 'Shorts', 200.00, 'apparel', 15, ''),
(35, 'Socks (pair)', 50.00, 'apparel', 40, ''),
(36, 'Face Towel', 40.00, 'apparel', 30, ''),
(37, 'Coffee (3-in-1)', 8.00, 'drinks', 150, ''),
(38, 'Chocolate Bar', 35.00, 'snacks', 75, ''),
(39, 'Peanuts', 15.00, 'snacks', 90, ''),
(40, 'Lollipop', 5.00, 'snacks', 200, ''),
(41, 'Detergent Powder', 15.00, 'cleaning', 50, ''),
(42, 'Fabric Conditioner', 20.00, 'cleaning', 40, ''),
(43, 'Dishwashing Liquid', 30.00, 'cleaning', 30, ''),
(44, 'Sponge', 10.00, 'cleaning', 60, ''),
(45, 'AA Batteries (2pcs)', 40.00, 'electronics', 25, ''),
(46, 'AAA Batteries (2pcs)', 40.00, 'electronics', 25, ''),
(47, 'USB Cable', 100.00, 'electronics', 10, ''),
(48, 'Earphones', 150.00, 'electronics', 12, ''),
(49, 'Paracetamol', 5.00, 'medicine', 100, ''),
(50, 'Band-Aid', 2.00, 'medicine', 300, '');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `payment` decimal(10,2) NOT NULL,
  `change_amount` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `date`, `total`, `payment`, `change_amount`) VALUES
(1, '2025-10-11 08:04:05', 875.00, 1000.00, 125.00),
(2, '2025-10-11 09:47:52', 1100.00, 1500.00, 400.00),
(3, '2025-10-11 10:07:27', 1350.00, 1500.00, 150.00),
(8, '2025-10-11 11:06:10', 100.00, 150.00, 50.00),
(9, '2025-10-11 11:06:27', 141.00, 150.00, 9.00),
(10, '2025-10-11 11:10:41', 225.00, 300.00, 75.00),
(11, '2025-10-12 19:17:31', 102.00, 105.00, 3.00),
(12, '2025-11-12 18:16:37', 1600.00, 5000.00, 3400.00),
(13, '2025-11-12 18:22:52', 900.00, 1000.00, 100.00),
(14, '2025-11-12 18:36:49', 125.00, 150.00, 25.00);

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 3, 7, 25.00),
(2, 1, 2, 23, 25.00),
(3, 1, 1, 5, 25.00),
(4, 2, 1, 5, 25.00),
(5, 2, 2, 7, 25.00),
(6, 2, 4, 10, 15.00),
(7, 2, 5, 15, 30.00),
(8, 2, 6, 20, 10.00),
(9, 3, 2, 10, 25.00),
(10, 3, 1, 20, 25.00),
(11, 3, 4, 20, 15.00),
(12, 3, 5, 10, 30.00),
(17, 8, 1, 2, 50.00),
(18, 9, 14, 1, 55.00),
(19, 9, 8, 3, 7.00),
(20, 9, 1, 1, 25.00),
(21, 9, 15, 2, 15.00),
(22, 9, 6, 1, 10.00),
(23, 10, 1, 1, 25.00),
(24, 10, 2, 1, 25.00),
(25, 10, 3, 1, 25.00),
(26, 10, 4, 1, 15.00),
(27, 10, 5, 1, 30.00),
(28, 10, 6, 1, 10.00),
(29, 10, 8, 1, 7.00),
(30, 10, 9, 1, 12.00),
(31, 10, 12, 1, 6.00),
(32, 10, 14, 1, 55.00),
(33, 10, 15, 1, 15.00),
(34, 11, 2, 1, 25.00),
(35, 11, 14, 1, 55.00),
(36, 11, 15, 1, 15.00),
(37, 11, 8, 1, 7.00),
(38, 12, 2, 28, 25.00),
(39, 12, 3, 36, 25.00),
(40, 13, 2, 13, 25.00),
(41, 13, 3, 23, 25.00),
(42, 14, 1, 5, 25.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `email`, `PASSWORD`, `gender`, `created_at`) VALUES
(1, 'Percy Jackson', 'seaweedbrain08@gmail.com', '$2y$10$8cEnEt/Po017Z6D4nuWwAuJVFvaKmngUatIvz1yxZ2aIb6mEDP34i', 'Male', '2025-09-28 05:41:36'),
(2, 'Harry Potter', 'harrypotter@gmail.com', '$2y$10$sEtZXVbu/zZ83f4eVzPVYOJm3xhc2EgEs/H05HVvJGhUzvz14bQKm', 'Male', '2025-09-28 05:45:06'),
(3, 'Annabeth Chase', 'sunshinechase1025@gmail.com', '$2y$10$IRWyZHWEaOygmoBbHYxOkOXSmkE..sPdU11TEdbcPcMrvZasWTdcS', 'Female', '2025-09-28 05:52:40'),
(5, 'Tony Stark', 'ir0nman@gmail.com', '$2y$10$YPAjY23VUycvRVTKBtOIref7yr3SpxmUO4pjLAl0Q/DfmA.yV4xFC', 'Male', '2025-09-28 06:42:15'),
(6, 'Hermoine Granger', 'grangerhermoine@gmail.com', '$2y$10$RZhadZeUPJ.PsVk14jHeAeNzcmZmQfZjCyC0kiRI6.1TiBF1bn9Ii', 'Female', '2025-09-28 20:13:09'),
(7, 'Ron Weasley', 'ronweasley@gmail.com', '$2y$10$qYgkJGa9.R23MwMXOr3GD.bC4fCKFXoHIN2vlpt8gRvatHvWN12cu', 'Male', '2025-09-28 20:23:23'),
(8, 'Kate Russel Adonis', 'mkradonis@tip.edu.ph', '$2y$10$uyOqmYOj0GHrJ2GnlHxs7.JREn4/JTkG81pxuDhyEoeE72DHhCcAG', 'Female', '2025-09-28 20:37:53'),
(9, 'Charles White', 'moistcritical@gmail.com', '$2y$10$06d5dw3fMv3gkYxCyIQDqeZmGyOEA5SNYImI/bvhRrdy2.sftKmVO', 'Male', '2025-10-11 09:55:39'),
(10, 'Faifah Panachai', 'panachaifaifah@gmail.com', '$2y$10$K6UXImdj8ePLiC84UMOTb.wRbD6zBgkhSirUE.iRT1btB0lV8DzJO', 'Male', '2025-11-12 17:28:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`),
  ADD KEY `product_id` (`product_id`);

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
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
