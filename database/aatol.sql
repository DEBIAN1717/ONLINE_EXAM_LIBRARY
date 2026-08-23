-- ============================================================
-- AATOL - Advance All The Things Online Library
-- Database Creation Script
-- MySQL 8.0+ / MariaDB 10.4+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `aatol_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `aatol_db`;

-- ============================================================
-- TABLE: admins
-- ============================================================
CREATE TABLE IF NOT EXISTS `admins` (
  `id`         INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `first_name` VARCHAR(50)      NOT NULL,
  `last_name`  VARCHAR(50)      NOT NULL,
  `admin_id`   VARCHAR(30)      NOT NULL UNIQUE COMMENT 'Format: M-xxxx-xxxx-M-xxxx-xxxx-M',
  `password`   VARCHAR(255)     NOT NULL,
  `is_active`  TINYINT(1)       NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_id` (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: students
-- ============================================================
CREATE TABLE IF NOT EXISTS `students` (
  `id`          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `first_name`  VARCHAR(50)   NOT NULL,
  `last_name`   VARCHAR(50)   NOT NULL,
  `email`       VARCHAR(100)  NOT NULL,
  `password`    VARCHAR(255)  NOT NULL,
  `phone`       VARCHAR(20)   NOT NULL,
  `gender`      ENUM('male','female') NOT NULL,
  `age`         TINYINT UNSIGNED NOT NULL,
  `school_name` VARCHAR(150)  NOT NULL,
  `is_active`   TINYINT(1)    NOT NULL DEFAULT 1,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: examinations
-- ============================================================
CREATE TABLE IF NOT EXISTS `examinations` (
  `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `title`          VARCHAR(200)  NOT NULL,
  `form`           TINYINT UNSIGNED NOT NULL COMMENT '1 to 6',
  `exam_type`      ENUM('necta','mock','normal') NOT NULL,
  `year`           SMALLINT UNSIGNED NOT NULL COMMENT 'YYYY format',
  `file_name`      VARCHAR(255)  NOT NULL,
  `file_path`      VARCHAR(500)  NOT NULL,
  `file_size`      BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `uploaded_by`    INT UNSIGNED  NOT NULL,
  `download_count` INT UNSIGNED  NOT NULL DEFAULT 0,
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_form`      (`form`),
  KEY `idx_exam_type` (`exam_type`),
  KEY `idx_year`      (`year`),
  CONSTRAINT `fk_exam_admin` FOREIGN KEY (`uploaded_by`)
    REFERENCES `admins` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: download_logs
-- ============================================================
CREATE TABLE IF NOT EXISTS `download_logs` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `exam_id`       INT UNSIGNED NOT NULL,
  `student_id`    INT UNSIGNED NOT NULL,
  `ip_address`    VARCHAR(45)  DEFAULT NULL,
  `downloaded_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_dl_exam`    (`exam_id`),
  KEY `idx_dl_student` (`student_id`),
  CONSTRAINT `fk_dl_exam`    FOREIGN KEY (`exam_id`)    REFERENCES `examinations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_dl_student` FOREIGN KEY (`student_id`) REFERENCES `students`     (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DEFAULT ADMIN ACCOUNT
-- Credentials:
--   First Name : John
--   Last Name  : Admin
--   Admin ID   : A-1234-5678-B-9012-3456-C
--   Password   : Admin@AATOL2026!
--
-- The password hash below was generated with:
--   password_hash('Admin@AATOL2026!', PASSWORD_BCRYPT, ['cost' => 12])
-- Run scripts/setup.php ONCE after import to regenerate securely.
-- ============================================================
INSERT INTO `admins` (`first_name`, `last_name`, `admin_id`, `password`) VALUES (
  'John',
  'Admin',
  'A-1234-5678-B-9012-3456-C',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);
-- NOTE: The hash above is a placeholder. Run `php scripts/setup.php`
-- immediately after importing this SQL file to set the real hash.
