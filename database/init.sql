-- ============================================================
--  TodoFlow - Complete Database Initialization
--  Run this once to create the database and all tables.
--  Safe to import via phpMyAdmin or via setup.php.
-- ============================================================

-- Create and select database
CREATE DATABASE IF NOT EXISTS todo_app
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE todo_app;

-- Disable FK checks so we can drop tables in any order
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS todos;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- ──────────────────────────────────────────────
--  1. USERS
-- ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id           INT          AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(255) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,
    avatar_color VARCHAR(7)   DEFAULT '#6366f1',
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────
--  2. CATEGORIES  (per user)
-- ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categories (
    id         INT          AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NULL,
    name       VARCHAR(100) NOT NULL,
    color      VARCHAR(7)   DEFAULT '#6366f1',
    icon       VARCHAR(50)  DEFAULT 'tag',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cat_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ──────────────────────────────────────────────
--  3. TODOS  (per user)
-- ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS todos (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    user_id     INT          NULL,
    title       VARCHAR(255) NOT NULL,
    description TEXT,
    priority    ENUM('low','medium','high') DEFAULT 'medium',
    status      ENUM('active','completed')  DEFAULT 'active',
    due_date    DATE         NULL,
    category_id INT          NULL,
    position    INT          DEFAULT 0,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_todo_user     (user_id),
    INDEX idx_todo_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
