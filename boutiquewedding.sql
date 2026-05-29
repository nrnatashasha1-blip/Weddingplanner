-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2026 at 05:16 AM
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
-- Database: `boutiquewedding`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(4, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'sha', 'nrnatashasha1@gmail.com', 'hii', '2026-03-07 08:43:23'),
(2, 'sha', 'nrnatashasha1@gmail.com', 'bbb', '2026-03-07 09:55:02'),
(3, 'ira', 'ira@gmail.com', 'hii', '2026-03-07 14:44:55'),
(4, 'ina', 'ina@gmail.com', 'hi', '2026-03-08 02:55:02'),
(5, 'mama', 'mam@gmail.com', 'hallo', '2026-03-09 03:13:20'),
(6, 'kina', 'kina@gmail.com', 'hallo', '2026-03-09 04:34:56');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `image`, `category`) VALUES
(20, 'hi', NULL, 'uploads/1780024298_57d8ad97a3acb746dfbbf20c9c3c49bb.jpg', 'Inspiration Gallery'),
(23, 'k', NULL, 'uploads/1773017449_9decd20008953483da36d953b8664b66.jpg', 'Bridal Attire'),
(24, 'jk', NULL, 'uploads/1773017334_4fedad471a6b3614612e856921d3a243.jpg', 'Consultation'),
(25, 'p', NULL, 'uploads/1773019945_dc0331991b534c114123e1163f19ab6e.jpg', 'Bridal Attire'),
(26, 'o', NULL, 'uploads/1773018733_f63eb4e8eda451232788480172df27dc.jpg', 'Bridal Attire'),
(28, 'new', NULL, 'uploads/1773031217_2c1fd2df27f35b32d0572cd1b394c7fb.jpg', 'Bridal Attire');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password`, `role`) VALUES
(7, 'Tasha', NULL, NULL, '$2y$10$9WDdeykgpr378tcQnB36SeXEeZ8Xoik20gVBl/HYfGYfMX/iGiYhq', 'user'),
(12, 'syafiq', 'syafiq@gmail.com', NULL, '$2y$10$sYqMcq19jHWaMoHKieagAO9JbrS0wBHSLtydUpXLXzsDqV6EPutMC', 'user'),
(14, 'Admin', NULL, 'admin', 'admin123', 'admin'),
(18, 'ina', 'ina@gmail.com', NULL, '$2y$10$m2jHi6aPd/DYk.5CsoFTAuKJaESi3goIew76uMh6gU/yrOyfViboC', 'user'),
(20, 'tata', 'tata@gmail.com', NULL, '$2y$10$IkP7rGEhspsFYLax2YaR9.P40yn9/OmnLkBmXYQIhFBTorQapmohO', 'user'),
(21, 'put', 'puteri@gmail.com', NULL, '$2y$10$tk2AUbI05uruTQxsW5jF2e5WnVy6dBKF.7Uo4NiAsTqY60NnJpWTW', 'user'),
(22, 'gigi', 'gigi@gmail.com', NULL, '$2y$10$SHEUPA8pJhoTrZjkYHOMp.hJ3oWqHgcgb10oLZ3fER/mD6f5Do/9u', 'user'),
(23, 'kina', 'kina@gmail.com', NULL, '$2y$10$5Yien4bQZyeellqMSODa.OK23eyxx3cfpD7hWlHs.m5RotxJJbXni', 'user'),
(24, 'natasha', 'fifi@gmail.com', NULL, '$2y$10$vUvF.b6UmI22atz6vZx.2OHPSMAJtI5P.0QYCUJ8rzh6hvrQiZIk2', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
