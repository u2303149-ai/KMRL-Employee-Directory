-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql311.infinityfree.com
-- Generation Time: May 18, 2026 at 02:06 AM
-- Server version: 11.4.10-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41886642_employee_details`
--

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `dept_id` int(11) NOT NULL,
  `dept_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`dept_id`, `dept_name`) VALUES
(7, 'Administration'),
(8, 'Customer Support'),
(3, 'Finance'),
(1, 'Human Resources'),
(2, 'Information Technology'),
(5, 'Marketing'),
(4, 'Operations'),
(6, 'Sales');

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `designation_id` int(11) NOT NULL,
  `designation_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`designation_id`, `designation_name`) VALUES
(3, 'Analyst'),
(6, 'Assistant'),
(5, 'Coordinator'),
(4, 'Executive'),
(1, 'Manager'),
(2, 'Software Engineer'),
(7, 'Supervisor'),
(8, 'Team Lead');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `emp_code` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `telephone` varchar(30) DEFAULT NULL,
  `extension_no` varchar(20) DEFAULT NULL,
  `mobile_no` varchar(30) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `designation_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`employee_id`, `emp_code`, `name`, `telephone`, `extension_no`, `mobile_no`, `dept_id`, `designation_id`) VALUES
(1, 'EMP101', 'Aarav Nair', '0484220101', '301', '9876501001', 1, 1),
(2, 'EMP102', 'Rohan Mathew', '0484220102', '306', '9876501002', 2, 2),
(3, 'EMP103', 'Akhil Thomas', '0484220103', '303', '9876501003', 3, 3),
(4, 'EMP104', 'Aditya Menon', '0484220104', '304', '9876501004', 4, 4),
(5, 'EMP105', 'Arjun Krishnan', '0484220105', '305', '9876501005', 5, 5),
(6, 'EMP106', 'Rahul Joseph', '0484220106', '306', '9876501006', 6, 6),
(7, 'EMP107', 'Kevin mathew', '0484220107', '307', '9876501007', 7, 7),
(8, 'EMP108', 'Vishnu Raj', '0484220108', '308', '9876501008', 8, 8),
(9, 'EMP109', 'Allen Mathew', '0484220109', '309', '9876501009', 1, 2),
(10, 'EMP110', 'John Paul', '0484220110', '310', '9876501010', 2, 3),
(11, 'EMP111', 'Nikhil Varghese', '0484220111', '311', '9876501011', 3, 4),
(12, 'EMP112', 'Deepak Mohan', '0484220112', '312', '9876501012', 4, 5),
(13, 'EMP113', 'Anoop Kumar', '0484220113', '313', '9876501013', 5, 6),
(14, 'EMP114', 'Riyas Ahmed', '0484220114', '314', '9876501014', 6, 7),
(15, 'EMP115', 'Joseph Thomas', '0484220115', '315', '9876501015', 7, 8),
(16, 'EMP116', 'Amal Roy', '0484220116', '316', '9876501016', 8, 1),
(17, 'EMP117', 'Midhun S', '0484220117', '317', '9876501017', 1, 3),
(18, 'EMP118', 'Ajmal K', '0484220118', '318', '9876501018', 2, 4),
(19, 'EMP119', 'Sanjay Kumar', '0484220119', '319', '9876501019', 3, 5),
(20, 'EMP120', 'Athul Krishna', '0484220120', '320', '9876501020', 4, 6),
(21, 'EMP121', 'Alan George', '0484220121', '321', '9876501021', 5, 7),
(22, 'EMP122', 'Naveen Das', '0484220122', '322', '9876501022', 6, 8),
(23, 'EMP123', 'Muhammed Shamil', '0484220123', '323', '9876501023', 7, 1),
(24, 'EMP124', 'Abhinav Raj', '0484220124', '324', '9876501024', 8, 2),
(25, 'EMP125', 'Sreehari Nair', '0484220125', '325', '9876501025', 1, 4),
(26, 'EMP285', 'Benedict', '8590324958', '301', '8075105910', 1, 1),
(27, 'EMP001', 'Allen Mathew', '0484222101', '101', '9999911111', 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','employee') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin123', 'admin'),
(2, 'allen', 'allen123', 'employee'),
(3, 'john', 'john123', 'employee');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`dept_id`),
  ADD UNIQUE KEY `dept_name` (`dept_name`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`designation_id`),
  ADD UNIQUE KEY `designation_name` (`designation_name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD KEY `dept_id` (`dept_id`),
  ADD KEY `designation_id` (`designation_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `designation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`dept_id`) REFERENCES `departments` (`dept_id`),
  ADD CONSTRAINT `employees_ibfk_2` FOREIGN KEY (`designation_id`) REFERENCES `designations` (`designation_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
