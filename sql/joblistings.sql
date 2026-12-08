-- joblistings.sql
-- Run once in phpMyAdmin: open the "SQL" tab (or Import), paste/upload this, and press Go.

CREATE DATABASE IF NOT EXISTS joblistings;
USE joblistings;

CREATE TABLE IF NOT EXISTS joblistings (
    ID             INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    JobTitle       VARCHAR(40) NOT NULL,
    Company        VARCHAR(100) NOT NULL,
    Location       VARCHAR(100) NOT NULL,
    Salary         MEDIUMTEXT NOT NULL,
    Reference_link TEXT NOT NULL,
    Description    TEXT NOT NULL,
    JobType        VARCHAR(50) NOT NULL,
    Status         ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;