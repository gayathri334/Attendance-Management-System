-- Attendance Management System Schema
-- Compatible with MySQL 5.7+ / 8.0+ / MariaDB 10.2+

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `attendance`;
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `classes`;
DROP TABLE IF EXISTS `departments`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Departments Table
CREATE TABLE IF NOT EXISTS `departments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL UNIQUE,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Classes Table
CREATE TABLE IF NOT EXISTS `classes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `code` VARCHAR(30) NOT NULL UNIQUE,
    `department_id` INT NOT NULL,
    `schedule` VARCHAR(255) DEFAULT 'Mon-Fri 09:00 AM - 04:00 PM',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_classes_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
    `department_id` INT DEFAULT NULL,
    `class_id` INT DEFAULT NULL,
    `registration_number` VARCHAR(50) DEFAULT NULL UNIQUE,
    `profile_photo` VARCHAR(255) DEFAULT 'default-avatar.png',
    `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_users_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_users_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Attendance Table
CREATE TABLE IF NOT EXISTS `attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `class_id` INT DEFAULT NULL,
    `date` DATE NOT NULL,
    `status` ENUM('present', 'absent', 'late', 'leave') NOT NULL DEFAULT 'absent',
    `marked_by` INT DEFAULT NULL,
    `remarks` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT `fk_attendance_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_attendance_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_attendance_marker` FOREIGN KEY (`marked_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    UNIQUE KEY `unique_user_date` (`user_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Password Resets Table
CREATE TABLE IF NOT EXISTS `password_resets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(120) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indexes for performance
CREATE INDEX idx_attendance_date ON attendance(date);
CREATE INDEX idx_attendance_status ON attendance(status);
CREATE INDEX idx_users_role ON users(role);

-- Seed Initial Data
-- Default password for seeded accounts: password123 ($2y$10$e.wFvS.G6yYj7X0m65.dse5YcE/cTlyxU52t5Y.E35eLq.K27tP2S)
INSERT INTO `departments` (`id`, `name`, `code`) VALUES
(1, 'Computer Science & Engineering', 'CSE'),
(2, 'Information Technology', 'IT'),
(3, 'Electrical Engineering', 'EE');

INSERT INTO `classes` (`id`, `name`, `code`, `department_id`, `schedule`) VALUES
(1, 'CSE Final Year - Sec A', 'CSE-4A', 1, 'Mon-Fri 09:00 AM - 04:00 PM'),
(2, 'IT Third Year - Sec B', 'IT-3B', 2, 'Mon-Fri 10:00 AM - 05:00 PM');

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `department_id`, `class_id`, `registration_number`, `profile_photo`, `status`) VALUES
(1, 'System Administrator', 'admin@institution.edu', '$2y$10$e.wFvS.G6yYj7X0m65.dse5YcE/cTlyxU52t5Y.E35eLq.K27tP2S', 'admin', 1, NULL, 'ADM-001', 'default-avatar.png', 'active'),
(2, 'Prof. Robert Langdon', 'teacher@institution.edu', '$2y$10$e.wFvS.G6yYj7X0m65.dse5YcE/cTlyxU52t5Y.E35eLq.K27tP2S', 'teacher', 1, 1, 'TCH-101', 'default-avatar.png', 'active'),
(3, 'Alice Johnson', 'student@institution.edu', '$2y$10$e.wFvS.G6yYj7X0m65.dse5YcE/cTlyxU52t5Y.E35eLq.K27tP2S', 'student', 1, 1, 'STU-2024-001', 'default-avatar.png', 'active'),
(4, 'Bob Smith', 'bob@institution.edu', '$2y$10$e.wFvS.G6yYj7X0m65.dse5YcE/cTlyxU52t5Y.E35eLq.K27tP2S', 'student', 1, 1, 'STU-2024-002', 'default-avatar.png', 'active'),
(5, 'Charlie Davis', 'charlie@institution.edu', '$2y$10$e.wFvS.G6yYj7X0m65.dse5YcE/cTlyxU52t5Y.E35eLq.K27tP2S', 'student', 2, 2, 'STU-2024-003', 'default-avatar.png', 'active');

-- Insert sample attendance records for current month
INSERT INTO `attendance` (`user_id`, `class_id`, `date`, `status`, `marked_by`, `remarks`) VALUES
(3, 1, CURRENT_DATE(), 'present', 2, 'On time'),
(4, 1, CURRENT_DATE(), 'late', 2, '10 mins late'),
(5, 2, CURRENT_DATE(), 'absent', 2, 'Medical leave requested');
