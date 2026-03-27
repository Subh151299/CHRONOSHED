-- ============================================================
-- TTG System v3 — Degree/Semester/Subject Restructure
-- Run ONCE in phpMyAdmin after backing up your database
-- Database: timetable_db
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;

-- -----------------------------------------------
-- Step 1: Drop old tables and data
-- -----------------------------------------------
DROP TABLE IF EXISTS `timetable`;
DROP TABLE IF EXISTS `class_subject`;
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `classes`;

-- -----------------------------------------------
-- Step 2: Create degrees table
-- -----------------------------------------------
CREATE TABLE `degrees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `total_semesters` int(11) NOT NULL DEFAULT 6,
  `creationDate` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_degree_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------
-- Step 3: Create semesters table
-- -----------------------------------------------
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

-- -----------------------------------------------
-- Step 4: Create new subjects table
-- -----------------------------------------------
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

-- -----------------------------------------------
-- Step 5: Create new timetable table
-- -----------------------------------------------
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

-- -----------------------------------------------
-- Step 6: Seed BCA Degree (6 semesters)
-- -----------------------------------------------
INSERT INTO `degrees` (`id`, `name`, `total_semesters`) VALUES (1, 'BCA', 6);

INSERT INTO `semesters` (`id`, `degree_id`, `semester_no`, `name`) VALUES
(1, 1, 1, 'Semester 1'),
(2, 1, 2, 'Semester 2'),
(3, 1, 3, 'Semester 3'),
(4, 1, 4, 'Semester 4'),
(5, 1, 5, 'Semester 5'),
(6, 1, 6, 'Semester 6');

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

-- -----------------------------------------------
-- Step 7: Seed BCA-MCA Integrated Degree (10 semesters)
-- -----------------------------------------------
INSERT INTO `degrees` (`id`, `name`, `total_semesters`) VALUES (2, 'BCA-MCA', 10);

INSERT INTO `semesters` (`degree_id`, `semester_no`, `name`) VALUES
(2, 1, 'Semester 1'),
(2, 2, 'Semester 2'),
(2, 3, 'Semester 3'),
(2, 4, 'Semester 4'),
(2, 5, 'Semester 5'),
(2, 6, 'Semester 6'),
(2, 7, 'Semester 7'),
(2, 8, 'Semester 8'),
(2, 9, 'Semester 9'),
(2, 10, 'Semester 10');

-- BCA-MCA semesters 7-10 are empty — admin can add MCA subjects later

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

-- ============================================================
-- Migration complete.
-- Verify in phpMyAdmin: degrees, semesters, subjects tables.
-- ============================================================
