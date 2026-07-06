-- ============================================================
-- Employee Attendance & Leave Management System
-- Database Schema & Seed Data
-- ============================================================

CREATE DATABASE IF NOT EXISTS `attendance_system`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `attendance_system`;

-- ------------------------------------------------------------
-- Users Table
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `leaves`;
DROP TABLE IF EXISTS `attendance`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
    `id`          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `employee_id` VARCHAR(20)  NOT NULL UNIQUE,
    `full_name`   VARCHAR(100) NOT NULL,
    `email`       VARCHAR(150) NOT NULL UNIQUE,
    `password`    VARCHAR(255) NOT NULL,
    `role`        ENUM('admin', 'employee') NOT NULL DEFAULT 'employee',
    `department`  VARCHAR(100) DEFAULT NULL,
    `position`    VARCHAR(100) DEFAULT NULL,
    `phone`       VARCHAR(20)  DEFAULT NULL,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_role` (`role`),
    INDEX `idx_active` (`is_active`),
    INDEX `idx_department` (`department`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Attendance Table
-- ------------------------------------------------------------
CREATE TABLE `attendance` (
    `id`         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`    INT UNSIGNED NOT NULL,
    `date`       DATE         NOT NULL,
    `check_in`   DATETIME     DEFAULT NULL,
    `check_out`  DATETIME     DEFAULT NULL,
    `status`     ENUM('present', 'absent', 'half-day', 'late') NOT NULL DEFAULT 'present',
    `work_hours` DECIMAL(4,2) DEFAULT NULL,
    `notes`      VARCHAR(255) DEFAULT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_attendance_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uq_user_date` (`user_id`, `date`),
    INDEX `idx_date` (`date`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Leaves Table
-- ------------------------------------------------------------
CREATE TABLE `leaves` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`       INT UNSIGNED NOT NULL,
    `leave_type`    ENUM('sick', 'casual', 'annual', 'emergency', 'other') NOT NULL,
    `start_date`    DATE         NOT NULL,
    `end_date`      DATE         NOT NULL,
    `total_days`    INT UNSIGNED NOT NULL DEFAULT 1,
    `reason`        TEXT         NOT NULL,
    `status`        ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `admin_remarks` TEXT         DEFAULT NULL,
    `approved_by`   INT UNSIGNED DEFAULT NULL,
    `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_leave_user`     FOREIGN KEY (`user_id`)     REFERENCES `users`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_leave_approver` FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_leave_status` (`status`),
    INDEX `idx_leave_type` (`leave_type`),
    INDEX `idx_leave_dates` (`start_date`, `end_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Seed Data
-- ============================================================

-- Admin account: admin@company.com / Admin@123
INSERT INTO `users` (`employee_id`, `full_name`, `email`, `password`, `role`, `department`, `position`, `phone`) VALUES
('EMP-001', 'Admin User',     'admin@company.com',   '$2y$10$8tgV1LzjtSL5hjo8.k3BkeZOFPSDLbJDv6TS0pahnm/aOvDG29aYG', 'admin',    'Management',  'System Administrator', '9800000001'),
('EMP-002', 'Ramesh Sharma',   'ramesh@company.com',  '$2y$10$8tgV1LzjtSL5hjo8.k3BkeZOFPSDLbJDv6TS0pahnm/aOvDG29aYG', 'employee', 'Engineering', 'Software Engineer',    '9800000002'),
('EMP-003', 'Sita Karki',      'sita@company.com',    '$2y$10$8tgV1LzjtSL5hjo8.k3BkeZOFPSDLbJDv6TS0pahnm/aOvDG29aYG', 'employee', 'Design',      'UI/UX Designer',       '9800000003'),
('EMP-004', 'Bikash Thapa',    'bikash@company.com',  '$2y$10$8tgV1LzjtSL5hjo8.k3BkeZOFPSDLbJDv6TS0pahnm/aOvDG29aYG', 'employee', 'Marketing',   'Marketing Analyst',    '9800000004');
-- NOTE: All seed passwords are "Admin@123" (bcrypt hashed).

-- Sample attendance data (last 7 days for employee EMP-002)
INSERT INTO `attendance` (`user_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`) VALUES
(2, CURDATE() - INTERVAL 6 DAY, CONCAT(CURDATE() - INTERVAL 6 DAY, ' 09:02:00'), CONCAT(CURDATE() - INTERVAL 6 DAY, ' 17:30:00'), 'present',  8.47),
(2, CURDATE() - INTERVAL 5 DAY, CONCAT(CURDATE() - INTERVAL 5 DAY, ' 09:15:00'), CONCAT(CURDATE() - INTERVAL 5 DAY, ' 17:00:00'), 'present',  7.75),
(2, CURDATE() - INTERVAL 4 DAY, CONCAT(CURDATE() - INTERVAL 4 DAY, ' 10:05:00'), CONCAT(CURDATE() - INTERVAL 4 DAY, ' 17:30:00'), 'late',     7.42),
(2, CURDATE() - INTERVAL 3 DAY, CONCAT(CURDATE() - INTERVAL 3 DAY, ' 09:00:00'), CONCAT(CURDATE() - INTERVAL 3 DAY, ' 13:00:00'), 'half-day', 4.00),
(2, CURDATE() - INTERVAL 1 DAY, CONCAT(CURDATE() - INTERVAL 1 DAY, ' 08:55:00'), CONCAT(CURDATE() - INTERVAL 1 DAY, ' 17:35:00'), 'present',  8.67);

-- Sample attendance for EMP-003
INSERT INTO `attendance` (`user_id`, `date`, `check_in`, `check_out`, `status`, `work_hours`) VALUES
(3, CURDATE() - INTERVAL 6 DAY, CONCAT(CURDATE() - INTERVAL 6 DAY, ' 09:00:00'), CONCAT(CURDATE() - INTERVAL 6 DAY, ' 17:00:00'), 'present', 8.00),
(3, CURDATE() - INTERVAL 5 DAY, CONCAT(CURDATE() - INTERVAL 5 DAY, ' 09:10:00'), CONCAT(CURDATE() - INTERVAL 5 DAY, ' 17:15:00'), 'present', 8.08),
(3, CURDATE() - INTERVAL 1 DAY, CONCAT(CURDATE() - INTERVAL 1 DAY, ' 09:00:00'), CONCAT(CURDATE() - INTERVAL 1 DAY, ' 17:00:00'), 'present', 8.00);

-- Sample leave requests
INSERT INTO `leaves` (`user_id`, `leave_type`, `start_date`, `end_date`, `total_days`, `reason`, `status`, `admin_remarks`, `approved_by`) VALUES
(2, 'sick',   CURDATE() - INTERVAL 2 DAY, CURDATE() - INTERVAL 2 DAY, 1, 'Fever and headache, need rest.',           'approved', 'Get well soon. Approved.', 1),
(3, 'casual', CURDATE() + INTERVAL 3 DAY, CURDATE() + INTERVAL 4 DAY, 2, 'Family function at hometown.',             'pending',  NULL, NULL),
(4, 'annual', CURDATE() + INTERVAL 10 DAY, CURDATE() + INTERVAL 14 DAY, 5, 'Annual vacation trip planned in advance.', 'pending',  NULL, NULL),
(2, 'emergency', CURDATE() - INTERVAL 15 DAY, CURDATE() - INTERVAL 14 DAY, 2, 'Family emergency, had to travel urgently.', 'approved', 'Approved due to emergency.', 1);
