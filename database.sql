-- ============================================================
-- FutsalGo Booking System - Database Schema
-- CodeIgniter 4.6+ | PHP 8.2+ | MySQL 8.0+
-- Jalankan di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_futsal`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `db_futsal`;

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE `users` (
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)     NOT NULL,
    `email`      VARCHAR(150)     NOT NULL,
    `phone`      VARCHAR(20)      NOT NULL,
    `password`   VARCHAR(255)     NOT NULL,
    `role`       ENUM('admin','customer') NOT NULL DEFAULT 'customer',
    `avatar`     VARCHAR(255)     DEFAULT NULL,
    `is_active`  TINYINT(1)       NOT NULL DEFAULT 1,
    `created_at` DATETIME         DEFAULT NULL,
    `updated_at` DATETIME         DEFAULT NULL,
    `deleted_at` DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: fields
-- ============================================================
CREATE TABLE `fields` (
    `id`             INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`           VARCHAR(100)     NOT NULL,
    `description`    TEXT             DEFAULT NULL,
    `type`           ENUM('indoor','outdoor') NOT NULL DEFAULT 'indoor',
    `price_per_hour` DECIMAL(10,2)    NOT NULL,
    `image`          VARCHAR(255)     DEFAULT NULL,
    `is_active`      TINYINT(1)       NOT NULL DEFAULT 1,
    `open_time`      TIME             NOT NULL DEFAULT '08:00:00',
    `close_time`     TIME             NOT NULL DEFAULT '22:00:00',
    `created_at`     DATETIME         DEFAULT NULL,
    `updated_at`     DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: bookings
-- ============================================================
CREATE TABLE `bookings` (
    `id`             INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_code`   VARCHAR(30)      NOT NULL,
    `user_id`        INT(11) UNSIGNED DEFAULT NULL,
    `field_id`       INT(11) UNSIGNED NOT NULL,
    `customer_name`  VARCHAR(100)     NOT NULL,
    `customer_phone` VARCHAR(20)      NOT NULL,
    `booking_date`   DATE             NOT NULL,
    `start_time`     TIME             NOT NULL,
    `end_time`       TIME             NOT NULL,
    `duration`       INT(3)           NOT NULL COMMENT 'in hours',
    `total_price`    DECIMAL(10,2)    NOT NULL,
    `booking_type`   ENUM('online','walkin') NOT NULL DEFAULT 'online',
    `status`         ENUM('pending','confirmed','checkin','checkout','noshow','cancelled','expired') NOT NULL DEFAULT 'pending',
    `notes`          TEXT             DEFAULT NULL,
    `checkin_at`     DATETIME         DEFAULT NULL,
    `checkout_at`    DATETIME         DEFAULT NULL,
    `expired_at`     DATETIME         DEFAULT NULL,
    `created_by`     INT(11) UNSIGNED DEFAULT NULL,
    `created_at`     DATETIME         DEFAULT NULL,
    `updated_at`     DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `booking_code` (`booking_code`),
    KEY `field_id` (`field_id`),
    KEY `booking_date` (`booking_date`),
    KEY `status` (`status`),
    CONSTRAINT `fk_bookings_field` FOREIGN KEY (`field_id`) REFERENCES `fields` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: payments
-- ============================================================
CREATE TABLE `payments` (
    `id`             INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id`     INT(11) UNSIGNED NOT NULL,
    `payment_method` ENUM('transfer','qris','cash') NOT NULL DEFAULT 'transfer',
    `amount`         DECIMAL(10,2)    NOT NULL,
    `proof_image`    VARCHAR(255)     DEFAULT NULL,
    `bank_name`      VARCHAR(50)      DEFAULT NULL,
    `account_number` VARCHAR(50)      DEFAULT NULL,
    `status`         ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
    `verified_by`    INT(11) UNSIGNED DEFAULT NULL,
    `verified_at`    DATETIME         DEFAULT NULL,
    `notes`          TEXT             DEFAULT NULL,
    `created_at`     DATETIME         DEFAULT NULL,
    `updated_at`     DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `booking_id` (`booking_id`),
    CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: activity_logs
-- ============================================================
CREATE TABLE `activity_logs` (
    `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     INT(11) UNSIGNED DEFAULT NULL,
    `action`      VARCHAR(100)     NOT NULL,
    `description` TEXT             NOT NULL,
    `ip_address`  VARCHAR(45)      DEFAULT NULL,
    `user_agent`  VARCHAR(255)     DEFAULT NULL,
    `created_at`  DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`),
    KEY `action` (`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: settings
-- ============================================================
CREATE TABLE `settings` (
    `id`         INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `key`        VARCHAR(100)     NOT NULL,
    `value`      TEXT             NOT NULL,
    `created_at` DATETIME         DEFAULT NULL,
    `updated_at` DATETIME         DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin: admin@futsal.com / admin123
-- Customer: customer@futsal.com / customer123
-- INSERT INTO `users` (`name`, `email`, `phone`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
-- ('Super Admin',    'admin@futsal.com',    '08111111111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin',    1, NOW(), NOW()),
-- ('John Customer',  'customer@futsal.com', '08222222222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 1, NOW(), NOW()),
-- ('Budi Santoso',   'budi@example.com',    '08333333333', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 1, NOW(), NOW());

-- INSERT INTO `fields` (`name`, `description`, `type`, `price_per_hour`, `is_active`, `open_time`, `close_time`, `created_at`, `updated_at`) VALUES
-- ('Lapangan A', 'Lapangan indoor premium dengan rumput sintetis berkualitas tinggi, pencahayaan LED, dan tribun penonton.', 'indoor',  80000, 1, '08:00:00', '22:00:00', NOW(), NOW()),
-- ('Lapangan B', 'Lapangan indoor standar dengan rumput sintetis dan sistem ventilasi yang baik. Cocok untuk latihan.',       'indoor',  80000, 1, '08:00:00', '22:00:00', NOW(), NOW()),
-- ('Lapangan C', 'Lapangan outdoor dengan rumput sintetis, dilengkapi atap transparan dan penerangan malam hari.',           'outdoor', 60000, 1, '08:00:00', '22:00:00', NOW(), NOW()),
-- ('Lapangan D', 'Lapangan indoor VIP dengan fasilitas ganti dan loker eksklusif. Tersedia kamera CCTV.',                   'indoor',  80000, 1, '08:00:00', '22:00:00', NOW(), NOW()),
-- ('Lapangan E', 'Lapangan outdoor dengan view terbuka, ideal untuk bermain sore hari dan pertandingan malam.',              'outdoor', 60000, 1, '08:00:00', '22:00:00', NOW(), NOW());

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('app_name',              'FutsalGo Booking System',                                                                                                                     NOW(), NOW()),
('app_phone',             '6281234567890',                                                                                                                               NOW(), NOW()),
('app_address',           'Jl. Raya Futsal No. 1, Kota',                                                                                                                NOW(), NOW()),
('bank_name',             'BCA',                                                                                                                                         NOW(), NOW()),
('bank_account',          '1234567890',                                                                                                                                  NOW(), NOW()),
('bank_holder',           'FutsalGo Arena',                                                                                                                              NOW(), NOW()),
('qris_image',            'qris.png',                                                                                                                                    NOW(), NOW()),
('booking_expired_hours', '24',                                                                                                                                          NOW(), NOW()),
('whatsapp_template',     'Halo {nama}, konfirmasi booking #{kode} Lapangan {lapangan} tanggal {tanggal} jam {jam}. Total: Rp {total}. Terima kasih! - FutsalGo',       NOW(), NOW());
