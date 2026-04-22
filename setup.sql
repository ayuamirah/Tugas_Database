-- ============================================
-- Setup Database untuk Tugas PHP + PDO
-- Jalankan di MySQL Workbench
-- ============================================

CREATE DATABASE IF NOT EXISTS db_users;
USE db_users;

CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100)  NOT NULL,
    email    VARCHAR(100)  NOT NULL UNIQUE,
    password VARCHAR(255)  NOT NULL,
    bio      TEXT,
    photo    VARCHAR(255)  DEFAULT NULL
);
