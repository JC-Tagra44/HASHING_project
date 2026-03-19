-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 19, 2026 at 04:40 AM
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
-- Database: `lab8`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$c1kLZlQkXTjmTCRNHkiQCOVBQOzkQXTv/fm3crKy0ZEgNubgnwwuu', '2026-03-19 03:13:44');

-- --------------------------------------------------------

--
-- Table structure for table `bcrypt`
--

CREATE TABLE `bcrypt` (
  `id` int(11) NOT NULL,
  `friend_id` int(11) NOT NULL,
  `email_bcrypt` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bcrypt`
--

INSERT INTO `bcrypt` (`id`, `friend_id`, `email_bcrypt`, `created_at`) VALUES
(1, 1, '$2y$10$wnhBdJ5tsnayfclF/HFD/ect5KH8eozZrTmaiZK7AoHCHtf8Z7Ynq', '2026-03-19 03:10:54'),
(2, 2, '$2y$10$WuLc1/lO6K42rLNXkp1wCepokprPk7T2VGTr.UD2DxO0Ky5rNGlQa', '2026-03-19 03:11:19'),
(3, 3, '$2y$10$OXMkQAPuKMxAtZ6os0c6MeZsHbwuJvAYQVMd0hOlKKavqpL/ziQxe', '2026-03-19 03:11:47'),
(4, 4, '$2y$10$OjHjwWDMffvXPzJXYJoAJuR0b20oqz9.fYjhX5CUGQOmAC3aCW.we', '2026-03-19 03:15:41'),
(5, 5, '$2y$10$1HM2PeCf1pXSR3oXr6DcKOR0Fb7tQzXrXzXszaUlCqGAh.LisaDda', '2026-03-19 03:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `md5`
--

CREATE TABLE `md5` (
  `id` int(11) NOT NULL,
  `friend_id` int(11) NOT NULL,
  `number_md5` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `md5`
--

INSERT INTO `md5` (`id`, `friend_id`, `number_md5`, `created_at`) VALUES
(1, 1, '898e0e6cd3d9d6dd1b057786dfc5ef8d', '2026-03-19 03:10:54'),
(2, 2, 'e06b105e206f7a4fb774656145b21c88', '2026-03-19 03:11:19'),
(3, 3, 'a892373055804722d34e079f57159c8b', '2026-03-19 03:11:47'),
(4, 4, 'b2da16f18de86a275e89c5221dfd9809', '2026-03-19 03:15:41'),
(5, 5, '9566e4df03eba3edf14e0e5546ea409c', '2026-03-19 03:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `online_friends`
--

CREATE TABLE `online_friends` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') DEFAULT 'Other',
  `age` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `online_friends`
--

INSERT INTO `online_friends` (`id`, `name`, `gender`, `age`, `created_at`) VALUES
(1, 'Zee', 'Female', 21, '2026-03-19 03:10:54'),
(2, 'Nox', 'Male', 20, '2026-03-19 03:11:19'),
(3, 'Eka', 'Female', 26, '2026-03-19 03:11:46'),
(4, 'Turps', 'Male', 21, '2026-03-19 03:15:41'),
(5, 'Mashi', 'Female', 20, '2026-03-19 03:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `sha256`
--

CREATE TABLE `sha256` (
  `id` int(11) NOT NULL,
  `friend_id` int(11) NOT NULL,
  `address_sha256` varchar(128) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sha256`
--

INSERT INTO `sha256` (`id`, `friend_id`, `address_sha256`, `created_at`) VALUES
(1, 1, '2898e16d4e4ee2ae2fa8815d719efb385f0b40ca912e06fc2940658547c30237', '2026-03-19 03:10:54'),
(2, 2, '647294383b2cbc24b18f629498fc7c6f61d3819fb42a2287e93305aaa01b74e7', '2026-03-19 03:11:19'),
(3, 3, 'f4681fd82ee3ad7c3e2887eb050aa0bd876dd0d17e676b33c0500d8ee8bd8497', '2026-03-19 03:11:47'),
(4, 4, '8437c63f77d4c4c53f390fe3328c489a22a2c704878e4b33a2c9af8042554ebf', '2026-03-19 03:15:41'),
(5, 5, 'c0dacf8f5c592f900f2259cc42167d2dde55d0fa4057e58fe989521000ed518c', '2026-03-19 03:16:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `bcrypt`
--
ALTER TABLE `bcrypt`
  ADD PRIMARY KEY (`id`),
  ADD KEY `friend_id` (`friend_id`);

--
-- Indexes for table `md5`
--
ALTER TABLE `md5`
  ADD PRIMARY KEY (`id`),
  ADD KEY `friend_id` (`friend_id`);

--
-- Indexes for table `online_friends`
--
ALTER TABLE `online_friends`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sha256`
--
ALTER TABLE `sha256`
  ADD PRIMARY KEY (`id`),
  ADD KEY `friend_id` (`friend_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bcrypt`
--
ALTER TABLE `bcrypt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `md5`
--
ALTER TABLE `md5`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `online_friends`
--
ALTER TABLE `online_friends`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sha256`
--
ALTER TABLE `sha256`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bcrypt`
--
ALTER TABLE `bcrypt`
  ADD CONSTRAINT `bcrypt_ibfk_1` FOREIGN KEY (`friend_id`) REFERENCES `online_friends` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `md5`
--
ALTER TABLE `md5`
  ADD CONSTRAINT `md5_ibfk_1` FOREIGN KEY (`friend_id`) REFERENCES `online_friends` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sha256`
--
ALTER TABLE `sha256`
  ADD CONSTRAINT `sha256_ibfk_1` FOREIGN KEY (`friend_id`) REFERENCES `online_friends` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
