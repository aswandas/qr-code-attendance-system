-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 02:19 PM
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
-- Database: `attendance_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'Aswan', '$2y$10$sE0nTKI1IxDqc9ImSoWnmeEM6r73ZafUiPuc1/kj2OiaCoIN8SYNq', '2026-02-15 13:32:26'),
(2, 'Xebec', '$2y$10$n81fnz.hPGt5r5heJmtkVOgbweVVCYonUcGOD0ob.jDVGO9oA5UVm', '2026-03-09 04:32:21');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `marked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `session_id`, `marked_at`) VALUES
(4, 1, 6, '2025-11-28 15:32:42'),
(8, 4, 15, '2026-03-08 05:32:05'),
(9, 1, 17, '2026-03-08 05:41:12'),
(10, 3, 20, '2026-03-08 06:13:43');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_code` varchar(100) NOT NULL,
  `class_name` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `class_code` varchar(100) DEFAULT NULL,
  `session_time` datetime DEFAULT NULL,
  `token` varchar(128) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `duration_minutes` int(11) DEFAULT 15,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `teacher_id`, `class_id`, `class_code`, `session_time`, `token`, `expires_at`, `duration_minutes`, `created_at`) VALUES
(2, 1, NULL, 'Computer Network', '2025-11-28 19:30:23', '05a2fac9', '2025-11-28 19:40:23', 10, '2025-11-28 14:00:23'),
(3, 1, NULL, 'Computer Network', '2025-11-28 19:43:43', '1fffafb9', '2025-11-28 19:53:43', 10, '2025-11-28 14:13:43'),
(4, 1, NULL, 'Computer Network', '2025-11-28 19:50:43', 'd6f4cba9', '2025-11-28 20:00:43', 10, '2025-11-28 14:20:43'),
(5, 1, NULL, 'Computer Network', '2025-11-28 20:52:10', '93b2c22a', '2025-11-28 21:02:10', 10, '2025-11-28 15:22:10'),
(6, 1, NULL, 'Operating system', '2025-11-28 21:02:00', '02e53068', '2025-11-28 21:12:00', 10, '2025-11-28 15:32:00'),
(15, 1, NULL, 'Computer Network', '2026-03-08 11:01:09', '3ca867bf', '2026-03-08 11:11:09', 10, '2026-03-08 05:31:09'),
(16, 1, NULL, 'Computer Network', '2026-03-08 11:08:36', 'e93661e3', '2026-03-08 11:09:36', 1, '2026-03-08 05:38:36'),
(17, 1, NULL, 'Computer Network', '2026-03-08 11:10:33', '07f2761d', '2026-03-08 11:20:33', 10, '2026-03-08 05:40:33'),
(18, 1, NULL, 'Computer Network', '2026-03-08 11:34:36', 'e52ccb94', '2026-03-08 11:39:36', 5, '2026-03-08 06:04:36'),
(19, 1, NULL, 'pt', '2026-03-08 11:42:45', '1ecab4e7', '2026-03-08 11:43:45', 1, '2026-03-08 06:12:45'),
(20, 1, NULL, 'pt', '2026-03-08 11:42:47', '2407d261', '2026-03-08 11:43:47', 1, '2026-03-08 06:12:47'),
(21, 2, NULL, 'Computer Network', '2026-03-09 11:53:03', '065af0a2', '2026-03-09 11:58:03', 5, '2026-03-09 06:23:03'),
(22, 1, NULL, 'Computer Network', '2026-03-09 13:03:39', '15e1c776', '2026-03-09 13:13:39', 10, '2026-03-09 07:33:39'),
(23, 1, NULL, 'Computer Network', '2026-03-09 13:16:48', 'ed9403a8', '2026-03-09 13:26:48', 10, '2026-03-09 07:46:48');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `reg_no` varchar(50) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `dept` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `reg_no`, `name`, `email`, `dept`, `password_hash`, `created_at`) VALUES
(1, 'VVAXSCS022', 'Aswandas.G', 'aswandas773@gmail.com', 'computer science', '$2y$10$st1.AeAmQn2EXHarJbus/.6M38Da3LSTkp6esJKFcP8z4kJ.gdZjm', '2025-11-24 01:12:49'),
(2, 'VVAXSCS021', 'Arun.K', '', 'computer science', '$2y$10$x4oA4FpZ0HYyqQGWV5aiweP9FN8XoBokuPhXOlL5m8fzrIqG3wS2i', '2025-11-25 00:50:21'),
(3, 'VVAXSCS019', 'Ajeesh', '', 'computer science', '$2y$10$DafmAGusBN9GFpaDSckc5.nvXVJP/O/Vzzf/nIYpfGSQcn4QWAz8m', '2025-12-08 08:27:04'),
(4, 'VVAXSCS005', 'Athul krishna', '', 'computer science', '$2y$10$I.vWaA/pnUyzOF5y7H1fM.urfgmBkpkV3CxBz2QLVpSZAbxaSwtz6', '2026-03-08 05:19:11');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `teacher_name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teacher_name`, `email`, `password_hash`, `created_at`) VALUES
(1, 'Surabila', 'surabila@gmail.com', '$2y$10$LMDOqExJpKLpK4uhTBDtKuFpFGMLZkP95Ya6GzlH.by5z2pKHrqSy', '2025-11-28 06:08:23'),
(2, 'Meena', 'meena@gmail.com', '$2y$10$akQFCk9JAsxSHDTrigjTU.fioVHW9XbVG2FrOOCnxcZS/S1ZFesPi', '2026-03-09 04:26:37'),
(4, 'Xebec', 'deadlove283@gmail.com', '$2y$10$7yKf0z6rOwe7uWkCbpn9Z.iicqiCCS6H9/lHiNREXX41FwaBSK1RG', '2026-02-15 14:29:23'),
(6, 'Vismaya', 'vismaya@gmail.com', '$2y$10$QeXhGgKpfdtJYW0b3AuCzeTORKGAjB3oD7u0/SS4s0HYILcX4J46a', '2026-03-09 04:33:41');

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
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_student_session` (`student_id`,`session_id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_teacher_class` (`teacher_id`,`class_code`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `teacher_id` (`teacher_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reg_no` (`reg_no`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_name` (`teacher_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sessions_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
