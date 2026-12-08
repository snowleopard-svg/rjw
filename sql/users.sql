-- users.sql
-- Run once in phpMyAdmin: open the "SQL" tab (or Import), paste/upload this, and press Go.

CREATE DATABASE IF NOT EXISTS joblistings;
USE joblistings;

CREATE TABLE IF NOT EXISTS users (
    id            INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(120) NOT NULL,
    email         VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;