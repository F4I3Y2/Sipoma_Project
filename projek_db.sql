-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2025 at 01:05 PM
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
-- Database: `projek_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `merk` varchar(150) DEFAULT NULL,
  `nie` varchar(100) DEFAULT NULL,
  `pendaftar` varchar(255) DEFAULT NULL,
  `komposisi` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `catatan_admin` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `user_id`, `nama_produk`, `merk`, `nie`, `pendaftar`, `komposisi`, `status`, `catatan_admin`, `created_at`) VALUES
(3, 3, 'evolene', 'susu protein', '12342435', NULL, 'Susu Sapi 100%', 'approved', NULL, '2025-11-26 10:47:02'),
(4, 3, 'indomie', 'Mie Instan', '12232434', NULL, 'Tepung', 'approved', NULL, '2025-11-26 10:50:57'),
(5, 2, 'Milo', 'Susu', '123240008', 'Wingga', 'Susu 80%', 'rejected', NULL, '2025-11-26 12:03:39');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_pt` varchar(255) DEFAULT NULL,
  `no_telp` varchar(50) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `nama_pt`, `no_telp`, `role`, `created_at`) VALUES
(1, 'admin', 'sipoma@gmail.com', '$2y$10$kPCLHf9OBFP2r7oLztQsOeN0T6qNPKWrU6fue/EIFaFp5U95Ojy9i', 'SIPOMA', '082250093311', 'admin', '2025-11-26 10:36:23'),
(2, 'faiz', 'faaizmuhammad15@gmail.com', '$2y$10$OB08cWIaUocZ3ZwVc3TGfu3npVvD57mwXy3E0UEmJNGFvxnDhPegy', 'wwddw', '2323232', 'user', '2025-11-25 13:31:24'),
(3, 'goji', 'goji@gmail.com', '$2y$10$QA0wq2oarcFp40GiDVT28u5pNv1tR1eQkpqW3fXfHkpaG7Dv/GK5y', '-', '086442323', 'user', '2025-11-25 16:10:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
