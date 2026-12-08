-- resume_builder.sql
-- Run once in phpMyAdmin: open the "SQL" tab, paste this, press Go.

CREATE DATABASE IF NOT EXISTS resume_builder;
USE resume_builder;

-- one row per saved resume
CREATE TABLE IF NOT EXISTS resumes (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    created_at   DATETIME NOT NULL,
    full_name    VARCHAR(200) NOT NULL,
    email        VARCHAR(200) NOT NULL,
    phone        VARCHAR(50)  NOT NULL,
    location     VARCHAR(200) NOT NULL,
    linkedin     VARCHAR(200) NOT NULL DEFAULT '',
    github       VARCHAR(200) NOT NULL DEFAULT '',
    portfolio    VARCHAR(200) NOT NULL DEFAULT '',
    template     VARCHAR(20)  NOT NULL,
    accent_color VARCHAR(7)   NOT NULL,
    font_family  VARCHAR(20)  NOT NULL,
    font_size    INT          NOT NULL,
    summary      TEXT         NOT NULL,
    skills       VARCHAR(500) NOT NULL DEFAULT ''
);

-- many schools per resume (resume_id says which resume a row belongs to)
CREATE TABLE IF NOT EXISTS education (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    resume_id   INT NOT NULL,
    school      VARCHAR(200) NOT NULL,
    degree      VARCHAR(200) NOT NULL,
    start_month VARCHAR(7)   NOT NULL,
    end_month   VARCHAR(7)   NOT NULL DEFAULT '',
    gpa         VARCHAR(10)  NOT NULL DEFAULT '',
    coursework  VARCHAR(500) NOT NULL DEFAULT '',
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- many jobs per resume
CREATE TABLE IF NOT EXISTS experience (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    resume_id   INT NOT NULL,
    company     VARCHAR(200) NOT NULL,
    role        VARCHAR(200) NOT NULL,
    start_month VARCHAR(7)   NOT NULL,
    end_month   VARCHAR(7)   NOT NULL DEFAULT '',
    bullets     TEXT         NOT NULL,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- many projects per resume
CREATE TABLE IF NOT EXISTS projects (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    resume_id   INT NOT NULL,
    name        VARCHAR(200) NOT NULL,
    link        VARCHAR(200) NOT NULL DEFAULT '',
    description TEXT         NOT NULL,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);
