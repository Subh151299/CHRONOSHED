-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Database: `timetable_db`
-- Updated: Degree/Semester/Subject restructure (v3)
--

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Table structure for table `degrees`
-- --------------------------------------------------------
CREATE TABLE `degrees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `total_semesters` int(11) NOT NULL DEFAULT 6,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_degree_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `degrees` (`id`, `name`, `total_semesters`) VALUES
(1, 'BCA', 6),
(2, 'BCA-MCA', 10);

-- --------------------------------------------------------
-- Table structure for table `semesters`
-- --------------------------------------------------------
CREATE TABLE `semesters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `degree_id` int(11) NOT NULL,
  `semester_no` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_degree_semester` (`degree_id`, `semester_no`),
  KEY `degree_id` (`degree_id`),
  CONSTRAINT `semesters_ibfk_1` FOREIGN KEY (`degree_id`) REFERENCES `degrees` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `semesters` (`id`, `degree_id`, `semester_no`, `name`) VALUES
(1, 1, 1, 'Semester 1'),
(2, 1, 2, 'Semester 2'),
(3, 1, 3, 'Semester 3'),
(4, 1, 4, 'Semester 4'),
(5, 1, 5, 'Semester 5'),
(6, 1, 6, 'Semester 6'),
(7, 2, 1, 'Semester 1'),
(8, 2, 2, 'Semester 2'),
(9, 2, 3, 'Semester 3'),
(10, 2, 4, 'Semester 4'),
(11, 2, 5, 'Semester 5'),
(12, 2, 6, 'Semester 6'),
(13, 2, 7, 'Semester 7'),
(14, 2, 8, 'Semester 8'),
(15, 2, 9, 'Semester 9'),
(16, 2, 10, 'Semester 10');

-- --------------------------------------------------------
-- Table structure for table `subjects`
-- --------------------------------------------------------
CREATE TABLE `subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `semester_id` int(11) NOT NULL,
  `is_lab` tinyint(1) NOT NULL DEFAULT 0,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_subject_code` (`code`),
  KEY `semester_id` (`semester_id`),
  CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- BCA Semester 1
INSERT INTO `subjects` (`code`, `name`, `semester_id`, `is_lab`) VALUES
('BCA101', 'Mathematics-I', 1, 0),
('BCA102', 'Statistics', 1, 0),
('BCA103', 'Digital Electronics', 1, 0),
('BCA104', 'Fundamentals of Programming with C', 1, 0),
('BCA105', 'Communication Skills', 1, 0),
('BCA106', 'Discrete Structures & Graph Theory', 1, 0),
('BCA231', 'Lab I: Programming in C', 1, 1),
('BCA232', 'Lab II: Digital Electronics', 1, 1);

-- BCA Semester 2
INSERT INTO `subjects` (`code`, `name`, `semester_id`, `is_lab`) VALUES
('BCA107', 'Mathematics-II', 2, 0),
('BCA108', 'Database Management System', 2, 0),
('BCA109', 'Computer Organization & Architecture', 2, 0),
('BCA110', 'Data Structures', 2, 0),
('BCA111', 'Software Engineering', 2, 0),
('BCA112', 'Principles of Management', 2, 0),
('BCA233', 'Lab I: DBMS', 2, 1),
('BCA234', 'Lab II: Data Structures', 2, 1);

-- BCA Semester 3
INSERT INTO `subjects` (`code`, `name`, `semester_id`, `is_lab`) VALUES
('BCA113', 'Core Java', 3, 0),
('BCA114', 'Design & Analysis of Algorithms', 3, 0),
('BCA115', 'Introduction to System Software', 3, 0),
('BCA116', 'Principles of Programming Languages', 3, 0),
('BCA117', 'Fundamentals of Computer Networks', 3, 0),
('BCA118', 'LINUX & Shell Programming', 3, 0),
('BCA235', 'Lab I: Core Java', 3, 1),
('BCA236', 'Lab II: LINUX & Shell Programming', 3, 1);

-- BCA Semester 4
INSERT INTO `subjects` (`code`, `name`, `semester_id`, `is_lab`) VALUES
('BCA119', 'Operating Systems', 4, 0),
('BCA120', 'Machine Learning Techniques', 4, 0),
('BCA121', 'Compiler Design', 4, 0),
('BCA122', 'Introduction to Artificial Intelligence', 4, 0),
('BCA123', 'OOPS using PYTHON', 4, 0),
('BCA124', 'Principles of Cryptography and Cyber Security', 4, 0),
('BCA237', 'Lab I: Machine Learning Lab', 4, 1),
('BCA238', 'Lab II: PYTHON Programming Lab', 4, 1);

-- BCA Semester 5
INSERT INTO `subjects` (`code`, `name`, `semester_id`, `is_lab`) VALUES
('BCA125', '.Net Framework & C#', 5, 0),
('BCA126', 'Optimization Techniques', 5, 0),
('BCA127', 'Computer Graphics', 5, 0),
('BCA128', 'Fundamentals of Data Science', 5, 0),
('BCA129', 'Elective I', 5, 0),
('BCA239', 'Lab in C#', 5, 1),
('BCA240', 'Mini Project', 5, 1);

-- BCA Semester 6
INSERT INTO `subjects` (`code`, `name`, `semester_id`, `is_lab`) VALUES
('BCA130', 'Data Warehousing & Data Mining', 6, 0),
('BCA131', 'Distributed System', 6, 0),
('BCA241', 'Main Project', 6, 1);

-- --------------------------------------------------------
-- Table structure for table `classrooms`
-- --------------------------------------------------------
CREATE TABLE `classrooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_no` varchar(50) NOT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `classrooms` (`id`, `room_no`) VALUES
(1, 'A101'),
(2, 'B202'),
(4, 'C303'),
(5, 'A102'),
(7, 'A103');

-- --------------------------------------------------------
-- Table structure for table `tbladmin`
-- --------------------------------------------------------
CREATE TABLE `tbladmin` (
  `ID` int(10) NOT NULL AUTO_INCREMENT,
  `AdminName` varchar(200) DEFAULT NULL,
  `UserName` varchar(200) DEFAULT NULL,
  `MobileNumber` bigint(10) DEFAULT NULL,
  `Email` varchar(200) DEFAULT NULL,
  `Password` varchar(200) DEFAULT NULL,
  `AdminRegdate` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tbladmin` (`ID`, `AdminName`, `UserName`, `MobileNumber`, `Email`, `Password`, `AdminRegdate`) VALUES
(1, 'SuperAdmin', 'admin', 5689784592, 'admin@gmail.com', 'f925916e2754e5e03f75dd58a5733251', '2025-02-01 06:28:35');

-- --------------------------------------------------------
-- Table structure for table `teachers`
-- --------------------------------------------------------
CREATE TABLE `teachers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(200) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `teacher_subject`
-- --------------------------------------------------------
CREATE TABLE `teacher_subject` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `teacher_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `subject_id` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `timeslots`
-- --------------------------------------------------------
CREATE TABLE `timeslots` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `day` varchar(50) NOT NULL,
  `period_no` int(11) DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `timeslots` (`id`, `day`, `period_no`, `start_time`, `end_time`) VALUES
(1, 'Monday', 1, '09:00:00', '10:00:00'),
(2, 'Monday', 2, '10:00:00', '11:00:00'),
(3, 'Tuesday', 1, '09:00:00', '10:00:00'),
(4, 'Monday', 3, '13:00:00', '13:50:00'),
(6, 'Wednesday', 4, '12:00:00', '13:00:00'),
(7, 'Wednesday', 3, '11:00:00', '12:00:00'),
(8, 'Wednesday', 2, '10:00:00', '11:00:00'),
(9, 'Thursday', 1, '09:00:00', '10:59:00'),
(10, 'Thursday', 2, '11:00:00', '12:00:00'),
(11, 'Friday', 1, '09:10:00', '10:00:00');

-- --------------------------------------------------------
-- Table structure for table `timetable`
-- --------------------------------------------------------
CREATE TABLE `timetable` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `semester_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `classroom_id` int(11) NOT NULL,
  `timeslot_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `semester_id` (`semester_id`),
  KEY `subject_id` (`subject_id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `classroom_id` (`classroom_id`),
  KEY `timeslot_id` (`timeslot_id`),
  CONSTRAINT `timetable_ibfk_1` FOREIGN KEY (`semester_id`) REFERENCES `semesters` (`id`) ON DELETE CASCADE,
  CONSTRAINT `timetable_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `timetable_ibfk_3` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`),
  CONSTRAINT `timetable_ibfk_4` FOREIGN KEY (`classroom_id`) REFERENCES `classrooms` (`id`),
  CONSTRAINT `timetable_ibfk_5` FOREIGN KEY (`timeslot_id`) REFERENCES `timeslots` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `leaves`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `leaves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `teacher_id` int(11) NOT NULL,
  `leave_date` date NOT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `processed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_teacher_date` (`teacher_id`, `leave_date`),
  KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `substitutions`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `substitutions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `leave_id` int(11) NOT NULL,
  `original_teacher_id` int(11) NOT NULL,
  `substitute_teacher_id` int(11) DEFAULT NULL,
  `class_id` int(11) NOT NULL,
  `timeslot_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `sub_date` date NOT NULL,
  `status` enum('assigned','no_sub_available','override') DEFAULT 'assigned',
  `override_by_admin` tinyint(1) DEFAULT 0,
  `notes` text DEFAULT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `leave_id` (`leave_id`),
  KEY `original_teacher_id` (`original_teacher_id`),
  KEY `substitute_teacher_id` (`substitute_teacher_id`),
  CONSTRAINT `subs_ibfk_1` FOREIGN KEY (`leave_id`) REFERENCES `leaves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `subs_ibfk_2` FOREIGN KEY (`original_teacher_id`) REFERENCES `teachers` (`id`),
  CONSTRAINT `subs_ibfk_3` FOREIGN KEY (`substitute_teacher_id`) REFERENCES `teachers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
