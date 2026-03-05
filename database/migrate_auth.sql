-- ================================================
-- Migration: Add users table and user_id columns
-- ================================================
USE todo_app;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    avatar_color VARCHAR(7) DEFAULT '#6366f1',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Add user_id to todos (if column doesn't exist)
SET @col_exists = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'todo_app' AND TABLE_NAME = 'todos' AND COLUMN_NAME = 'user_id'
);

SET @sql = IF(@col_exists = 0,
    'ALTER TABLE todos ADD COLUMN user_id INT NULL AFTER id, ADD INDEX idx_todos_user (user_id)',
    'SELECT 1'
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Add user_id to categories (if column doesn't exist)
SET @col_exists2 = (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = 'todo_app' AND TABLE_NAME = 'categories' AND COLUMN_NAME = 'user_id'
);

SET @sql2 = IF(@col_exists2 = 0,
    'ALTER TABLE categories ADD COLUMN user_id INT NULL AFTER id, ADD INDEX idx_cats_user (user_id)',
    'SELECT 1'
);
PREPARE stmt2 FROM @sql2; EXECUTE stmt2; DEALLOCATE PREPARE stmt2;
