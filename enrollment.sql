-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2025 at 06:14 AM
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
-- Database: `enrollment`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_username` varchar(100) NOT NULL,
  `admin_password` varchar(100) NOT NULL,
  `admin_profile` varchar(250) NOT NULL,
  `admin_signature` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_username`, `admin_password`, `admin_profile`, `admin_signature`) VALUES
(13, 'Ezekiel', '$2y$10$6DwZqrhAvYFLmSRJKvbFcugtLxFN60gsXAVMuhotrcWnTjBUuQZ7y', 'profile_694b7c33a98da.png', 'sign_694b7c33a9d32.jpeg'),
(14, 'Shiro12345', '$2y$10$jpDsucVQKYaAIjKMYE/xKO42Wjq0h0/iNQajm4NGrjW05zOS.fAWu', 'profile_694b7c54249db.jpg', 'sign_694b7c5424da8.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--

CREATE TABLE `administrator` (
  `admins_id` int(11) NOT NULL,
  `admins_username` varchar(200) NOT NULL,
  `admins_password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`admins_id`, `admins_username`, `admins_password`) VALUES
(2, 'admins', '$2y$10$UtuioRXZQJK3XLT0srY8E.YA/sNn8PZNUADEQ7uxw0IrE8fKWWoxS');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `enroll_no` int(11) NOT NULL,
  `stud_id` int(11) NOT NULL,
  `sub_no` int(11) NOT NULL,
  `status` varchar(250) NOT NULL DEFAULT 'Not Taken',
  `grade` double(5,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`enroll_no`, `stud_id`, `sub_no`, `status`, `grade`) VALUES
(32, 111, 221, 'Enrolled', 2.50),
(33, 111, 331, 'Completed', 2.25);

-- --------------------------------------------------------

--
-- Table structure for table `faculty`
--

CREATE TABLE `faculty` (
  `faculty_id` int(11) NOT NULL,
  `faculty_name` varchar(250) NOT NULL,
  `faculty_username` varchar(200) NOT NULL,
  `faculty_password` varchar(200) NOT NULL,
  `faculty_profile` varchar(200) NOT NULL,
  `faculty_signature` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty`
--

INSERT INTO `faculty` (`faculty_id`, `faculty_name`, `faculty_username`, `faculty_password`, `faculty_profile`, `faculty_signature`) VALUES
(111, 'Mark', 'faculty', '$2y$10$NwRGhKPpwytMlo/N/QNUfuKgMnxvXd4GqFYjHE5DKU/dvsL5PNROC', 'profile_6950bc29a2280.jpg', 'sign_6950bc29a280e.jpg'),
(222, 'John', 'Shiro123', '$2y$10$fblfehoNEcR0LKbxpzpbeevSXoC4NGhjtoePFWfw17hwa5yrViPRS', 'profile_694b89a8b98d7.jpg', 'sign_694b89a8b9d21.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `stud_no` int(11) NOT NULL,
  `stud_name` varchar(200) NOT NULL,
  `stud_password` varchar(200) NOT NULL,
  `stud_profile` varchar(200) NOT NULL,
  `stud_signature` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`stud_no`, `stud_name`, `stud_password`, `stud_profile`, `stud_signature`) VALUES
(111, 'ezekiel', '$2y$10$td0XS1Ab.5erHKRThU0EPOTayJCYolYpPrGNOpA5vYwvJDBRSMSA2', 'profile_6945770ea0f1d.png', 'sign_6945770ea1424.jpeg'),
(222, 'Shiro', '$2y$10$4XXR3MYaM4ZqFzha7cfwk.1d9o/k.qt9qEMv2re6baH/ur.nMfKc6', 'profile_694b6b2a4ba82.jpg', 'sign_694b6b2a4bf2e.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `students_status`
--

CREATE TABLE `students_status` (
  `status_no` int(11) NOT NULL,
  `stud_id` int(11) NOT NULL,
  `sub_no` int(11) NOT NULL,
  `stud_grade` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `sub_id` int(11) NOT NULL,
  `sub_name` varchar(200) NOT NULL,
  `sub_prereq` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`sub_id`, `sub_name`, `sub_prereq`) VALUES
(111, 'Math 1', NULL),
(112, 'Math 2', 'Math 1'),
(113, 'Math 3', 'Math 2'),
(221, 'English 1', NULL),
(222, 'English 2', 'English 2'),
(331, 'Science 1', NULL),
(332, 'Science 2', 'Science 3'),
(441, 'Programming 1', 'Math 1'),
(442, 'Programming 2', 'Programming 1');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`admins_id`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`enroll_no`),
  ADD UNIQUE KEY `fk_subid, fkstudno` (`stud_id`,`sub_no`),
  ADD KEY `fk_studno` (`stud_id`) USING BTREE,
  ADD KEY `fk_subid` (`sub_no`) USING BTREE;

--
-- Indexes for table `faculty`
--
ALTER TABLE `faculty`
  ADD PRIMARY KEY (`faculty_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`stud_no`);

--
-- Indexes for table `students_status`
--
ALTER TABLE `students_status`
  ADD PRIMARY KEY (`status_no`),
  ADD UNIQUE KEY `fksubid, fkstudno` (`stud_id`,`sub_no`),
  ADD KEY `fksubid` (`sub_no`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`sub_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `administrator`
--
ALTER TABLE `administrator`
  MODIFY `admins_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `enroll_no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `students_status`
--
ALTER TABLE `students_status`
  MODIFY `status_no` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD CONSTRAINT `fk_studno` FOREIGN KEY (`stud_id`) REFERENCES `students` (`stud_no`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_subid` FOREIGN KEY (`sub_no`) REFERENCES `subjects` (`sub_id`);

--
-- Constraints for table `students_status`
--
ALTER TABLE `students_status`
  ADD CONSTRAINT `fkstudno` FOREIGN KEY (`stud_id`) REFERENCES `students` (`stud_no`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fksubid` FOREIGN KEY (`sub_no`) REFERENCES `subjects` (`sub_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
