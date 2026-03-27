-- ============================================================
-- TTG System v2 — Migration Script
-- Run ONCE in phpMyAdmin after backing up your database
-- Database: timetable_db
-- ============================================================

-- -----------------------------------------------
-- Step 1: Add login credentials to teachers table
-- -----------------------------------------------
ALTER TABLE `teachers`
  ADD COLUMN `email`    VARCHAR(200) DEFAULT NULL AFTER `name`,
  ADD COLUMN `password` VARCHAR(255) DEFAULT NULL AFTER `email`,
  ADD COLUMN `phone`    VARCHAR(20)  DEFAULT NULL AFTER `password`;

-- -----------------------------------------------
-- Step 2: Add period number label to timeslots
-- -----------------------------------------------
ALTER TABLE `timeslots`
  ADD COLUMN `period_no` INT DEFAULT NULL AFTER `day`;

-- Update existing timeslots with period numbers (ordered by start_time per day)
-- You may adjust these manually in phpMyAdmin if needed
UPDATE `timeslots` SET `period_no` = 1 WHERE `start_time` = '09:00:00';
UPDATE `timeslots` SET `period_no` = 2 WHERE `start_time` = '10:00:00';
UPDATE `timeslots` SET `period_no` = 3 WHERE `start_time` = '11:00:00';
UPDATE `timeslots` SET `period_no` = 4 WHERE `start_time` = '12:00:00';
UPDATE `timeslots` SET `period_no` = 5 WHERE `start_time` = '13:00:00';

-- -----------------------------------------------
-- Step 3: Create leaves table
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `leaves` (
  `id`           int(11)     NOT NULL AUTO_INCREMENT,
  `teacher_id`   int(11)     NOT NULL,
  `leave_date`   date        NOT NULL,
  `reason`       text        DEFAULT NULL,
  `status`       enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_note`   text        DEFAULT NULL,
  `applied_at`   timestamp   NOT NULL DEFAULT current_timestamp(),
  `processed_at` timestamp   NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `teacher_id` (`teacher_id`),
  CONSTRAINT `leaves_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------
-- Step 4: Create substitutions table
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS `substitutions` (
  `id`                     int(11)  NOT NULL AUTO_INCREMENT,
  `leave_id`               int(11)  NOT NULL,
  `original_teacher_id`    int(11)  NOT NULL,
  `substitute_teacher_id`  int(11)  DEFAULT NULL,
  `class_id`               int(11)  NOT NULL,
  `timeslot_id`            int(11)  NOT NULL,
  `subject_id`             int(11)  NOT NULL,
  `sub_date`               date     NOT NULL,
  `status`                 enum('assigned','no_sub_available','override') DEFAULT 'assigned',
  `override_by_admin`      tinyint(1) DEFAULT 0,
  `notes`                  text     DEFAULT NULL,
  `assigned_at`            timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `leave_id`              (`leave_id`),
  KEY `original_teacher_id`   (`original_teacher_id`),
  KEY `substitute_teacher_id` (`substitute_teacher_id`),
  CONSTRAINT `subs_ibfk_1` FOREIGN KEY (`leave_id`)              REFERENCES `leaves` (`id`)   ON DELETE CASCADE,
  CONSTRAINT `subs_ibfk_2` FOREIGN KEY (`original_teacher_id`)   REFERENCES `teachers` (`id`),
  CONSTRAINT `subs_ibfk_3` FOREIGN KEY (`substitute_teacher_id`) REFERENCES `teachers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- -----------------------------------------------
-- Step 5: Unique index to prevent duplicate leaves
-- -----------------------------------------------
ALTER TABLE `leaves`
  ADD UNIQUE KEY `unique_teacher_date` (`teacher_id`, `leave_date`);

-- ============================================================
-- Migration complete. Verify by checking table structure
-- in phpMyAdmin before starting the application.
-- ============================================================
