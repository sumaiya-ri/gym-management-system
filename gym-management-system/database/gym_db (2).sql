-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 02, 2026 at 09:43 AM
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
-- Database: `gym_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `timeslot_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `status` enum('booked','cancelled','completed') NOT NULL DEFAULT 'booked'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `service_id`, `timeslot_id`, `booking_date`, `status`) VALUES
(1, 4, 1, 1, '2026-01-25', 'cancelled'),
(2, 5, 1, 2, '2026-01-25', 'booked'),
(3, 5, 2, 3, '2026-01-25', 'booked'),
(4, 4, 1, 2, '2026-01-25', 'booked'),
(5, 4, 2, 3, '2026-01-25', 'cancelled'),
(6, 6, 2, 3, '2026-01-25', 'booked'),
(11, 6, 1, 2, '2026-01-25', 'booked'),
(12, 8, 1, 2, '2026-01-25', 'booked'),
(13, 8, 2, 5, '2026-01-25', 'booked'),
(14, 8, 3, 4, '2026-01-25', 'booked'),
(15, 10, 1, 2, '2026-01-26', 'cancelled'),
(16, 10, 2, 3, '2026-01-26', 'booked'),
(17, 10, 3, 4, '2026-01-26', 'booked'),
(20, 4, 2, 5, '2026-01-28', 'booked'),
(21, 4, 3, 4, '2026-01-28', 'booked'),
(22, 5, 3, 4, '2026-02-01', 'booked'),
(23, 4, 1, 6, '2026-02-01', 'cancelled'),
(25, 6, 3, 4, '2026-02-01', 'booked'),
(26, 6, 2, 5, '2026-02-01', 'booked'),
(27, 6, 1, 6, '2026-02-01', 'booked'),
(28, 11, 2, 5, '2026-02-01', 'booked'),
(29, 4, 4, 7, '2026-02-01', 'cancelled'),
(30, 5, 4, 7, '2026-02-01', 'cancelled'),
(31, 4, 4, 8, '2026-02-01', 'booked'),
(32, 15, 2, 5, '2026-02-02', 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `gym`
--

CREATE TABLE `gym` (
  `gym_id` int(11) NOT NULL,
  `gym_name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gym`
--

INSERT INTO `gym` (`gym_id`, `gym_name`, `address`, `city`, `phone`, `email`, `created_at`) VALUES
(1, 'Glow Gym', '456 Oak Ave', 'San Jose', '011 3458342', 'contact@glowgym.com', '2026-01-25 18:29:58');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `service_id` int(11) NOT NULL,
  `gym_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) NOT NULL,
  `status` enum('active','archived') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`service_id`, `gym_id`, `service_name`, `description`, `duration`, `status`) VALUES
(1, 1, 'HIIT', 'High Intensity Interval Training for strength and endurance.', 60, 'active'),
(2, 1, 'Yoga', 'Mindful yoga sessions focusing on flexibility and balance.', 60, 'active'),
(3, 1, 'Pilates', 'low-impact, mind-body exercise', 60, 'active'),
(4, 1, 'Fitness Training', 'structured approach to improving strength, endurance, and overall well-being', 30, 'active'),
(5, 1, '<script>alert(\'XSS\')</script>', '<img src=x onerror=alert(\'XSS\')>', 60, 'archived');

-- --------------------------------------------------------

--
-- Table structure for table `timeslot`
--

CREATE TABLE `timeslot` (
  `timeslot_id` int(11) NOT NULL,
  `gym_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `trainer_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `capacity` int(11) NOT NULL,
  `status` enum('active','cancelled') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `timeslot`
--

INSERT INTO `timeslot` (`timeslot_id`, `gym_id`, `service_id`, `trainer_id`, `date`, `start_time`, `end_time`, `capacity`, `status`) VALUES
(1, 1, 1, NULL, '2026-03-27', '10:00:00', '11:00:00', 12, 'cancelled'),
(2, 1, 1, 1, '2026-02-20', '12:00:00', '14:00:00', 20, 'active'),
(3, 1, 2, 2, '2026-03-05', '09:00:00', '11:00:00', 20, 'active'),
(4, 1, 3, 4, '2026-03-14', '15:00:00', '16:15:00', 10, 'active'),
(5, 1, 2, 2, '2026-03-13', '13:00:00', '14:00:00', 10, 'active'),
(6, 1, 1, 1, '2026-04-01', '12:00:00', '14:00:00', 20, 'active'),
(7, 1, 4, 5, '2026-04-18', '07:00:00', '09:00:00', 20, 'cancelled'),
(8, 1, 4, 5, '2026-04-11', '10:00:00', '11:00:00', 7, 'cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `trainer`
--

CREATE TABLE `trainer` (
  `trainer_id` int(11) NOT NULL,
  `gym_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `hourly_rate` decimal(10,2) DEFAULT NULL,
  `status` enum('active','archived') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainer`
--

INSERT INTO `trainer` (`trainer_id`, `gym_id`, `user_id`, `service_id`, `specialization`, `hourly_rate`, `status`) VALUES
(1, 1, 2, 1, 'HIIT Conditioning', 15.00, 'active'),
(2, 1, 3, 2, 'Yoga & Flexibility', 20.00, 'active'),
(3, 1, 7, 3, 'Pilates', 15.00, 'archived'),
(4, 1, 9, 3, 'Pilates', 24.00, 'active'),
(5, 1, 12, 4, 'Fitness Training', 15.00, 'archived'),
(6, 1, 13, 4, 'fitness training', 20.00, 'archived');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('member','trainer','admin') NOT NULL DEFAULT 'member',
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `phone`, `address`, `role`, `status`, `created_at`) VALUES
(1, 'Jane Admin', 'admin@gmail.com', '$2y$10$lFsFrtrLIznMD22uEnBn0.c.EzecxcE9dDeltUOLSGzfdrTzoHNne', '555-0000', 'Glow Gym HQ', 'admin', 'active', '2026-01-25 18:38:23'),
(2, 'Aisha Khan', 'aisha.trainer@gmail.com', '$2y$10$Mnvh5jhZ1zu2e34.n/rZXO1nLGhOHE2EftQk1xiAO4faxH19LVO4W', '0777618367', 'Downtown Street', 'trainer', 'active', '2026-01-25 18:52:13'),
(3, 'Sara Teena', 'sara.trainer@gmail.com', '$2y$10$rlW5tSU3avok5/R5hFJmJ.wk2MUzGCj.UbzvG9lT.8Phr3WFFjb0a', '077763643', 'Uptown Avenue', 'trainer', 'active', '2026-01-25 18:52:13'),
(4, 'Alisha Hendrick', 'alishahendrick@gmail.com', '$2y$10$F.mBNcjpROC7RXL4WCHQaOAXJXNnxM54pD7nFmgbEEWjv.JOXEVZO', '0773468997', 'Rose Street', 'member', 'active', '2026-01-25 18:57:17'),
(5, 'Rita Suresh', 'ritasuresh@gmail.com', '$2y$10$V9psmTT9QWNDRRPl9kbHSed2ZHALfA8ypcHuYIQaKHTkZGdvhiAXm', '0777345789', 'Lake View Road', 'member', 'active', '2026-01-25 18:57:17'),
(6, 'Anaya Razik', 'anaya@gmail.com', '$2y$10$9aGpbW0N0ZFf3Y7UCSW46uKxj7bTaYDqmyhg.1Qb2GxXuodYgs1jm', '0777654734', '31 Anderson Road', 'member', 'active', '2026-01-25 19:46:36'),
(7, 'Maryam deen', 'maryam.trainer@gmail.com', '$2y$10$VYop0KVhV8A654g4AAMRLu534Zql2xtbVzg/1QisvUrY2bBZdsaFS', '0777654634', '12 Iron Street', 'trainer', 'archived', '2026-01-25 20:05:14'),
(8, 'Saheli Perera', 'saheliperera@gmail.com', '$2y$10$sdXCbm.1zc/fBbtbpCuzUedO2whaW1ubpFIWC7yzQileCxs.lc/36', '0777567456', '23 Rosewood Road', 'member', 'active', '2026-01-25 21:26:31'),
(9, 'Sama Rizan', 'samarizan@gmail.com', '$2y$10$9Vao8RgCkV72UWjOouWS2eFlPQYM1g5bCWCH7XQEKuUSxdexbxTNy', '0112237834', 'Francis Road, Col-8', 'trainer', 'active', '2026-01-25 22:41:18'),
(10, 'Athiyah Rifkan', 'athiyah@gmail.com', '$2y$10$1YFcA5SJ9NKeW3.twjQ6Su7ItQfiC9nPMtUbrrb5BPnUMaphgRave', '0776345638', '23 Rosewood Road', 'member', 'active', '2026-01-26 10:08:36'),
(11, 'Amaya Perera', 'amaya@gmail.com', '$2y$10$II.YUilh.fGbt8U4V5U24eqoUY.8ohT5bd76xVTgghGJsGDoZYmN6', '0777654568', '20 Joseph Lane , Col 06', 'member', 'active', '2026-02-01 14:24:16'),
(12, 'Suvini Perera', 'suvini@gmail.cm', '$2y$10$JcoGjgVzSz9VWgK86HcISO0T8ZnBcW/4pGHj0iIjuUEwGm2aGJ/SC', '01122338872', '17 Collingwood Place', 'trainer', 'archived', '2026-02-01 15:16:00'),
(13, '<script>alert(\'XSS\')</script>', 'niketha@gmail.com', '$2y$10$VeJwO4qE57a2AlS5KmbRm.iNX3ba5M.raGpnmKnj4yqpeDeJlVO9e', '077 761 8359', '456 Sea Lane', 'trainer', 'archived', '2026-02-02 11:27:43'),
(14, 'Nikita Johnson', 'nikita@gmail.com', '$2y$10$7Tmkjsyox6tii4fq7xaKIONR0jahSqKlniIQAJWr1RGNPET9FLYsy', '0777567456', '2 reading place', 'member', 'active', '2026-02-02 11:52:16'),
(15, 'Radhika Rafa', 'radhika@gmail.com', '$2y$10$3uczsjkJMPZQr9vxuxUIaug0wrUg9vNuhw97Gb9qSm/jGn7sQBCNi', '0777656734', '123 wellness street', 'member', 'active', '2026-02-02 12:01:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD UNIQUE KEY `uniq_user_timeslot` (`user_id`,`timeslot_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `idx_booking_timeslot_status` (`timeslot_id`,`status`);

--
-- Indexes for table `gym`
--
ALTER TABLE `gym`
  ADD PRIMARY KEY (`gym_id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `gym_id` (`gym_id`);

--
-- Indexes for table `timeslot`
--
ALTER TABLE `timeslot`
  ADD PRIMARY KEY (`timeslot_id`),
  ADD KEY `gym_id` (`gym_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `trainer_id` (`trainer_id`),
  ADD KEY `idx_timeslot_date_status` (`date`,`status`);

--
-- Indexes for table `trainer`
--
ALTER TABLE `trainer`
  ADD PRIMARY KEY (`trainer_id`),
  ADD KEY `gym_id` (`gym_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `gym`
--
ALTER TABLE `gym`
  MODIFY `gym_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `timeslot`
--
ALTER TABLE `timeslot`
  MODIFY `timeslot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trainer`
--
ALTER TABLE `trainer`
  MODIFY `trainer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `booking_ibfk_3` FOREIGN KEY (`timeslot_id`) REFERENCES `timeslot` (`timeslot_id`) ON DELETE CASCADE;

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`gym_id`) REFERENCES `gym` (`gym_id`) ON DELETE CASCADE;

--
-- Constraints for table `timeslot`
--
ALTER TABLE `timeslot`
  ADD CONSTRAINT `timeslot_ibfk_1` FOREIGN KEY (`gym_id`) REFERENCES `gym` (`gym_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `timeslot_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `timeslot_ibfk_3` FOREIGN KEY (`trainer_id`) REFERENCES `trainer` (`trainer_id`) ON DELETE SET NULL;

--
-- Constraints for table `trainer`
--
ALTER TABLE `trainer`
  ADD CONSTRAINT `trainer_ibfk_1` FOREIGN KEY (`gym_id`) REFERENCES `gym` (`gym_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trainer_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trainer_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
