-- ============================================================
--  Glow Beauty Parlour – Database Schema
--  Run this SQL in your MySQL / MariaDB before launching
-- ============================================================

CREATE DATABASE IF NOT EXISTS glow_beauty
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE glow_beauty;

-- ── Users (login) ────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(80)  NOT NULL UNIQUE,
    email        VARCHAR(150) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,          -- bcrypt hash
    full_name    VARCHAR(120),
    phone        VARCHAR(20),
    role         ENUM('client','admin') DEFAULT 'client',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin (password: Admin@1234 – change immediately)
INSERT IGNORE INTO users (username, email, password, full_name, role)
VALUES (
    'admin',
    'admin@glowbeauty.com',
    '$2y$12$PfVJ3FsMEbXd0psDpFO40.GbKxqZ.r8N.rqLCBTekPMdN/nJFQp6C',
    'Admin',
    'admin'
);

-- ── Appointments ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS appointments (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT,
    full_name    VARCHAR(120) NOT NULL,
    phone        VARCHAR(20)  NOT NULL,
    email        VARCHAR(150),
    place        VARCHAR(120) NOT NULL,
    appt_date    DATE         NOT NULL,
    appt_time    VARCHAR(50)  NOT NULL,
    service      VARCHAR(150) NOT NULL,
    persons      VARCHAR(30)  DEFAULT '1 Person',
    special_req  TEXT,
    sms_consent  TINYINT(1)   DEFAULT 0,
    status       ENUM('pending','confirmed','cancelled','completed') DEFAULT 'pending',
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── Contact messages ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS contact_messages (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    full_name    VARCHAR(120) NOT NULL,
    phone        VARCHAR(20),
    email        VARCHAR(150) NOT NULL,
    subject      VARCHAR(120),
    message      TEXT         NOT NULL,
    is_read      TINYINT(1)   DEFAULT 0,
    created_at   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
