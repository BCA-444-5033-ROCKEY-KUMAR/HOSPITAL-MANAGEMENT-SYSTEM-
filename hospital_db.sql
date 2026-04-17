-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Feb 15, 2026 at 12:04 PM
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
-- Database: `hospital_db`
--
CREATE DATABASE IF NOT EXISTS `hospital_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hospital_db`;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--
-- Creation: Feb 15, 2026 at 09:34 AM
-- Last update: Feb 15, 2026 at 10:20 AM
--

CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','approved','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `appointments`:
--   `patient_id`
--       `users` -> `id`
--   `doctor_id`
--       `users` -> `id`
--

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`, `created_at`) VALUES
(1, 3, 2, '2026-02-15', '16:06:00', 'completed', '2026-02-15 09:35:54'),
(2, 5, 2, '2026-02-16', '17:52:00', 'pending', '2026-02-15 10:20:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
-- Creation: Feb 15, 2026 at 09:32 AM
-- Last update: Feb 15, 2026 at 10:15 AM
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','doctor','receptionist','patient') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `specialization` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- RELATIONSHIPS FOR TABLE `users`:
--

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `specialization`, `phone`, `address`) VALUES
(1, 'Sumit Swastik', 'sumit@gmail.com', '$2y$10$ca7.uMM4veTVtkULw94Z4ue80jN/eU59eG5Bj7KPsVd7RlVk6.eBC', 'admin', '2026-02-15 08:58:46', NULL, NULL, NULL),
(2, 'Krrish Soni', 'krrish@gmail.com', '$2y$10$IxQEBiq9VSAxMn1aTrE.De4e2cS5c8mZhxEJuOLnAGYV59vt/R7G.', 'doctor', '2026-02-15 09:16:51', 'Neurologists', '7079786849', NULL),
(3, 'Ritesh Kumar', 'ritesh@gmail.com', '$2y$10$w4ckZVIoQLkvXSkWNtdBcOpt1HAG4DFrJPqKyHyDvvaD70.Hqu/O2', 'patient', '2026-02-15 09:32:50', NULL, '7870315835', 'Patna Bihar'),
(4, 'Sonam Kumari', 'sonam@gmail.com', '$2y$10$WmpQ4jL4mJ9SPqtHrefw2.AJmeeqvfQBHEPND/RCR7/cQh5P1KvnG', 'receptionist', '2026-02-15 09:40:30', NULL, '9870315835', NULL),
(5, 'Vivek Kumar', 'vivek@gmail.com', '$2y$10$/dKyN/fgQR8h2SpMTJfjd.ciAIJLgAPTyLwNksnuaehXATgS7uylm', 'patient', '2026-02-15 10:15:11', NULL, NULL, NULL);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;


--
-- Metadata
--
USE `phpmyadmin`;

--
-- Metadata for table appointments
--

--
-- Metadata for table users
--

--
-- Metadata for database hospital_db
--
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
