-- database.sql - creates the database, the users table and one test user.
-- Import this file in phpMyAdmin (Import tab).

CREATE DATABASE IF NOT EXISTS `user_auth` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `user_auth`;

CREATE TABLE IF NOT EXISTS `users` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `username` (`username`)
);

-- Test user. Only the bcrypt hash of the password is stored, never the password.
INSERT IGNORE INTO `users` (`username`, `password_hash`) VALUES
('student', '$2y$12$q1IHcbQGdHcWho4aJydXIew4WhHBGSHDvRKOdgTCxMUx2pgUXwWae');
