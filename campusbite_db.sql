-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 29, 2026 at 03:35 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `campusbite_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `availability` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`id`, `name`, `description`, `price`, `image`, `category`, `availability`, `created_at`) VALUES
(1, 'Veg Burger', 'Fresh vegetable burger', 80.00, NULL, 'Fast Food', 1, '2026-11-28 15:32:31'),
(2, 'Cheese Pizza', 'Cheesy pizza slice', 120.00, NULL, 'Fast Food', 1, '2026-11-28 15:32:31'),
(3, 'Masala Dosa', 'Crispy dosa with chutney', 60.00, NULL, 'South Indian', 1, '2026-11-28 15:32:31'),
(4, 'Veg Sandwich', 'Fresh vegetable sandwich', 50.00, NULL, 'Snacks', 1, '2026-11-28 15:32:31'),
(5, 'Cold Coffee', 'Chilled creamy coffee', 70.00, NULL, 'Drinks', 1, '2026-11-28 15:32:31'),
(6, 'French Fries', 'Crispy salted fries', 65.00, NULL, 'Snacks', 1, '2026-11-28 15:32:31'),
(7, 'Cheese Burger', 'Loaded burger with cheese and fresh vegetables', 100.00, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd', 'Burgers', 1, '2026-11-28 16:39:46'),
(8, 'Margherita Pizza', 'Classic pizza with cheese and tomato', 140.00, 'https://images.unsplash.com/photo-1571407970349-bc81e7e96d47', 'Pizza', 1, '2026-11-28 16:39:46'),
(9, 'Farmhouse Pizza', 'Pizza loaded with fresh vegetables', 180.00, 'https://images.unsplash.com/photo-1513104890138-7c749659a591', 'Pizza', 1, '2026-11-28 16:39:46'),
(10, 'Idli Sambar', 'Soft idlis served with sambar and chutney', 40.00, 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc', 'South Indian', 1, '2026-11-28 16:39:46'),
(11, 'Pongal', 'Traditional South Indian ven pongal', 50.00, 'https://images.unsplash.com/photo-1547592180-85f173990554', 'South Indian', 1, '2026-11-28 16:39:46'),
(12, 'Veg Fried Rice', 'Vegetable fried rice with sauces', 90.00, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b', 'Rice & Meals', 1, '2026-11-28 16:39:46'),
(13, 'Paneer Rice Bowl', 'Rice bowl with delicious paneer', 120.00, 'https://images.unsplash.com/photo-1512058564366-18510be2db19', 'Rice & Meals', 1, '2026-11-28 16:39:46'),
(14, 'Veg Noodles', 'Stir-fried noodles with vegetables', 90.00, 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624', 'Rice & Meals', 1, '2026-11-28 16:39:46'),
(15, 'Paneer Wrap', 'Soft wrap filled with paneer and vegetables', 100.00, 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f', 'Snacks', 1, '2026-11-28 16:39:46'),
(16, 'Samosa', 'Crispy potato-filled samosa', 20.00, 'https://images.unsplash.com/photo-1601050690597-df0568f70950', 'Snacks', 1, '2026-11-28 16:39:46'),
(17, 'Fresh Lime Juice', 'Refreshing lime drink', 40.00, 'https://images.unsplash.com/photo-1513558161293-cdaf765edfd4', 'Drinks', 1, '2026-11-28 16:39:46'),
(18, 'Chocolate Milkshake', 'Rich chocolate milkshake', 90.00, 'https://images.unsplash.com/photo-1572490122747-3968b75cc699', 'Drinks', 1, '2026-11-28 16:39:46'),
(19, 'Chocolate Brownie', 'Soft chocolate brownie', 75.00, 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c', 'Desserts', 1, '2026-11-28 16:39:46'),
(20, 'Ice Cream', 'Delicious vanilla ice cream', 60.00, 'https://images.unsplash.com/photo-1563805042-7684c019e1cb', 'Desserts', 1, '2026-11-28 16:39:46'),
(21, 'Pasta', 'Creamy vegetable pasta', 110.00, 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601', 'Snacks', 1, '2026-11-28 16:39:46'),
(22, 'Chicken Burger', 'Juicy burger with fresh vegetables', 130.00, NULL, 'Burgers', 1, '2026-11-28 16:42:07'),
(23, 'Paneer Burger', 'Delicious burger with grilled paneer', 110.00, NULL, 'Burgers', 1, '2026-11-28 16:42:07'),
(24, 'Margherita Pizza', 'Classic pizza with cheese and tomato', 150.00, NULL, 'Pizza', 1, '2026-11-28 16:42:07'),
(25, 'Paneer Pizza', 'Pizza topped with spicy paneer', 180.00, NULL, 'Pizza', 1, '2026-11-28 16:42:07'),
(26, 'Chicken Biryani', 'Aromatic biryani with rich spices', 160.00, NULL, 'Main Course', 1, '2026-11-28 16:42:07'),
(27, 'Veg Fried Rice', 'Fried rice with fresh vegetables', 100.00, NULL, 'Main Course', 1, '2026-11-28 16:42:07'),
(28, 'Paneer Noodles', 'Noodles tossed with paneer and vegetables', 120.00, NULL, 'Main Course', 1, '2026-11-28 16:42:07'),
(29, 'Idli Sambar', 'Soft idlis served with sambar', 45.00, NULL, 'South Indian', 1, '2026-11-28 16:42:07'),
(30, 'Onion Dosa', 'Crispy dosa with onion topping', 75.00, NULL, 'South Indian', 1, '2026-11-28 16:42:07'),
(31, 'Samosa', 'Crispy pastry with potato filling', 25.00, NULL, 'Snacks', 1, '2026-11-28 16:42:07'),
(32, 'Chocolate Milkshake', 'Creamy chocolate milkshake', 90.00, NULL, 'Drinks', 1, '2026-11-28 16:42:07'),
(33, 'Vanilla Ice Cream', 'Classic vanilla ice cream', 60.00, NULL, 'Desserts', 1, '2026-11-28 16:42:07'),
(34, 'Chocolate Brownie', 'Rich chocolate brownie', 85.00, NULL, 'Desserts', 1, '2026-11-28 16:42:07'),
(35, 'Fresh Fruit Salad', 'Seasonal fresh fruit bowl', 80.00, NULL, 'Healthy', 1, '2026-11-28 16:42:07');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','preparing','ready','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `food_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `food_id` (`food_id`);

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
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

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
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food_items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
