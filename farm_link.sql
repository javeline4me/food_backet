-- XAMPP-Lite
-- version 8.4.6
-- https://xampplite.sf.net/
--
-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 06, 2026 at 12:07 PM
-- Server version: 11.4.5-MariaDB-log
-- PHP Version: 8.4.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `farm_link`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `farmer_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `unit` varchar(20) DEFAULT 'kg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `farmer_id`, `product_name`, `price`, `stock`, `unit`) VALUES
(13, 1, 'rice', 2000.00, 46, 'kg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('farmer','buyer') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'daniel victor', 'achadaniel026@icloud.com', '$2y$10$kWfmJP6v7KD9rYRr3PPqkuseZg7SvlH93o5VRV9aGPWrJ8Y7R7gWK', 'farmer'),
(2, 'acha daniel', 'achadaniel026@gmail.com', '$2y$10$cRRKEZP.1uZ7tCO6LnNY3uUTAgvcu3OAkSOSNkD5WtkLB21erXMB2', 'buyer'),
(3, 'JOhn Keneddy', 'johnkennedy@gmail.com', '$2y$10$XoVKpoOzheRgHCauvdOS..YtLQzNMFNwzTPp30NfLnSGvhT2Uh11q', 'farmer'),
(4, 'Ater Moses', 'atermoses@gmail.com', '$2y$10$RaArU8hrQcRnjlMnAuoWo.gi.io.3cdGrpn2c9ETkjl445WUEPm46', 'farmer'),
(5, 'Miracle Jairus', 'miracle@gmail.com', '$2y$10$xzjR8qtZX7u6DJ1y5S/3FeXpQ9x571Jd92PmzbROJgFE4rqLohC0a', 'buyer'),
(7, 'john sule', 'euccehxghdjhkk@gmail.com', '$2y$12$4Hl/GaFS3.EKOFrmssDeVeAZaQIjrWJtXfumx13Jwf.WkcYzb2WNq', 'farmer'),
(9, 'oti samuel', 'sgcdhhcj@gmail.com', '$2y$12$m8BYENZhbuBJ18eFoATO2O38m.PMrPRqjNNjyVZnBp3xLjdZabtI.', 'farmer'),
(10, 'faith oti', 'dcdjhkwdjkc@gmail.com', '$2y$12$JjKs4rRWz3II.gRdXlGLv.bG4nJRVg96FsFNefiBbswXepQK16fBy', 'buyer'),
(11, 'tayo aina', 'sgddhddtyt@gmail.com', '$2y$12$2j2B1Dc6LWJxDGJvIXS2He7eMMx.t/5Sk6wnA8QQ.YzD.TuaouSoq', 'farmer'),
(12, 'tayo aina', 'seshfdh@gmail.com', '$2y$12$gp38F5eWN9LHBRCIf3nCdOtUvF/h/Q2.1e/uhTvVxEoeArfGjJ.Xe', 'farmer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `farmer_id` (`farmer_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
