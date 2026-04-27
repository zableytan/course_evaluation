-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 01:56 AM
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
-- Database: `course_evaluation`
--

-- --------------------------------------------------------

--
-- Table structure for table `course_evaluation_responses`
--

CREATE TABLE `course_evaluation_responses` (
  `id` int(11) NOT NULL,
  `q1` tinyint(4) NOT NULL,
  `q2` tinyint(4) NOT NULL,
  `q3` tinyint(4) NOT NULL,
  `q4` tinyint(4) NOT NULL,
  `q5` tinyint(4) NOT NULL,
  `q6` tinyint(4) NOT NULL,
  `q7` tinyint(4) NOT NULL,
  `q8` tinyint(4) NOT NULL,
  `q9` tinyint(4) NOT NULL,
  `q10` tinyint(4) NOT NULL,
  `q11` tinyint(4) NOT NULL,
  `q12` tinyint(4) NOT NULL,
  `q13` tinyint(4) NOT NULL,
  `q14` tinyint(4) NOT NULL,
  `q15` tinyint(4) NOT NULL,
  `q16` tinyint(4) NOT NULL,
  `q17` tinyint(4) NOT NULL,
  `q18` tinyint(4) NOT NULL,
  `q19` tinyint(4) NOT NULL,
  `q20` tinyint(4) NOT NULL,
  `q21` tinyint(4) NOT NULL,
  `q22` tinyint(4) NOT NULL,
  `q23` tinyint(4) NOT NULL,
  `q24` tinyint(4) NOT NULL,
  `q25` tinyint(4) NOT NULL,
  `q26` tinyint(4) NOT NULL,
  `q27` tinyint(4) NOT NULL,
  `q28` tinyint(4) NOT NULL,
  `q29` tinyint(4) NOT NULL,
  `q30` tinyint(4) NOT NULL,
  `q31` tinyint(4) NOT NULL,
  `q32` tinyint(4) NOT NULL,
  `q33` tinyint(4) NOT NULL,
  `q34` tinyint(4) NOT NULL,
  `q35` tinyint(4) NOT NULL,
  `comments_section1` text DEFAULT NULL,
  `comments_section2` text DEFAULT NULL,
  `comments_section3` text DEFAULT NULL,
  `comments_section4` text DEFAULT NULL,
  `comments_section5` text DEFAULT NULL,
  `comments_section6` text DEFAULT NULL,
  `comments_section7` text DEFAULT NULL,
  `program` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `submitted_at` datetime NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_evaluation_responses`
--

INSERT INTO `course_evaluation_responses` (`id`, `q1`, `q2`, `q3`, `q4`, `q5`, `q6`, `q7`, `q8`, `q9`, `q10`, `q11`, `q12`, `q13`, `q14`, `q15`, `q16`, `q17`, `q18`, `q19`, `q20`, `q21`, `q22`, `q23`, `q24`, `q25`, `q26`, `q27`, `q28`, `q29`, `q30`, `q31`, `q32`, `q33`, `q34`, `q35`, `comments_section1`, `comments_section2`, `comments_section3`, `comments_section4`, `comments_section5`, `comments_section6`, `comments_section7`, `program`, `role`, `submitted_at`, `user_id`, `user_role`) VALUES
(1, 5, 4, 4, 5, 4, 4, 5, 5, 3, 4, 5, 5, 5, 4, 4, 3, 5, 5, 4, 4, 4, 5, 4, 4, 4, 4, 5, 4, 5, 4, 5, 5, 4, 4, 5, 'none', 'non', 'non', 'non', 'non', NULL, 'non', '', '', '2025-10-21 11:09:17', NULL, ''),
(2, 5, 2, 3, 4, 3, 5, 4, 3, 4, 3, 4, 3, 3, 3, 3, 2, 3, 4, 3, 4, 3, 4, 3, 3, 4, 4, 3, 3, 3, 4, 5, 4, 3, 3, 4, 'asdasd', 'adasd', 'asdasd', 'asdasd', 'asdasd', NULL, 'asdasd', '', '', '2025-10-21 11:18:46', NULL, ''),
(3, 5, 2, 3, 4, 3, 5, 4, 3, 4, 3, 4, 3, 3, 3, 3, 2, 3, 4, 3, 4, 3, 4, 3, 3, 4, 4, 3, 3, 3, 4, 5, 4, 3, 3, 4, 'asdasd', 'adasd', 'asdasd', 'asdasd', 'asdasd', NULL, 'asdasd', '', '', '2025-10-21 11:26:32', NULL, ''),
(4, 4, 4, 3, 4, 4, 4, 3, 4, 4, 4, 4, 4, 3, 3, 3, 3, 3, 2, 3, 3, 3, 3, 2, 3, 3, 2, 3, 2, 2, 3, 2, 3, 3, 2, 2, 'asd', '', '', '', '', NULL, 'asd', '', '', '2025-10-21 14:37:06', NULL, ''),
(5, 5, 4, 4, 5, 4, 4, 4, 4, 5, 4, 4, 3, 4, 4, 4, 4, 4, 5, 4, 4, 5, 4, 3, 4, 3, 4, 4, 4, 5, 5, 4, 3, 4, 4, 4, 'ads', '12', '', '', 'asd', NULL, '', '', '', '2025-10-21 14:49:34', NULL, ''),
(6, 5, 4, 5, 4, 5, 5, 4, 4, 4, 5, 5, 4, 5, 4, 5, 5, 1, 4, 4, 4, 1, 1, 1, 1, 1, 2, 2, 2, 2, 3, 4, 4, 3, 4, 4, 'asdasd', 'asdasd', 'asdasd', 'asdasdsd', 'asdasd', NULL, 'asdasdasd', 'Medicine Department', '', '2025-10-29 15:04:26', NULL, ''),
(7, 4, 4, 3, 3, 4, 4, 4, 1, 3, 4, 5, 4, 4, 5, 3, 2, 2, 3, 4, 3, 2, 3, 4, 3, 3, 4, 4, 3, 3, 4, 2, 2, 4, 3, 4, 'Hello', 'Hello', 'Hi', 'Halo', 'Hiiii', 'HAHAUAHuh', 'HUEHIWUSD', 'BS Biology', '', '2025-10-29 15:09:33', NULL, ''),
(8, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 4, 3, 3, 3, 4, 3, 4, 3, 4, 2, 2, 4, 4, 3, 4, 4, 3, 4, 4, 3, 3, 4, 3, 4, 'qqqqqqqqqqqqqqqq', 'qqqqqqqqqqqqqqqqqq', 'qqqqqqqqqqqqqqqqqqqqqq', 'qqqqqqqqqqqqqqqqqqqqqq', 'qqqqqqqqqqqqqqqqqqqq', 'qqqqqqqqqqqqqqqqqq', 'qqqqqqqqqqqqqqqqqqqq', 'Medicine Department', '', '2025-10-29 15:54:39', NULL, ''),
(9, 5, 4, 4, 5, 4, 4, 4, 4, 5, 5, 5, 4, 5, 4, 5, 3, 4, 3, 4, 4, 4, 3, 4, 4, 3, 3, 4, 5, 2, 4, 3, 2, 3, 4, 4, 'bbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbbbbb', 'bbbbbbbbbbbbbbbbbb', 'Doctor of Medicine', 'Full-Time Faculty', '2025-10-30 15:14:17', NULL, ''),
(10, 5, 4, 4, 5, 4, 4, 3, 4, 4, 5, 3, 3, 4, 4, 5, 3, 4, 4, 4, 5, 4, 4, 4, 5, 4, 4, 5, 3, 5, 4, 4, 3, 5, 4, 3, 'asdddddddddddddddddddd', 'asddddddddddd', 'qwwwwwwwwwww', 'qwwwwwwwwwwwwwww', 'qweeeeeeeeee', 'qweeeeeeeeeeeeeeeee', 'wqeeeeeeeqe', 'BS Biology', 'Student', '2025-10-30 15:19:08', NULL, ''),
(11, 5, 4, 5, 4, 4, 4, 3, 5, 5, 3, 4, 3, 5, 3, 4, 3, 3, 4, 5, 4, 3, 3, 5, 3, 5, 3, 4, 5, 4, 4, 3, 5, 4, 3, 5, 'qweqweqwe', 'qweqweqwe', 'qweqweqwe', 'qweqweqwe', 'qweqwe', 'qweqweqwe', 'qweqwe', 'BS Biology', 'Student', '2025-11-06 08:42:30', 0, 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `program_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `program_name`) VALUES
(1, 'BS Biology'),
(2, 'BS Midwifery'),
(3, 'BS Nursing'),
(4, 'Doctor of Dental Medicine'),
(5, 'Doctor of Medicine');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `course_evaluation_responses`
--
ALTER TABLE `course_evaluation_responses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_name` (`program_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course_evaluation_responses`
--
ALTER TABLE `course_evaluation_responses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
