-- Todo App Database Schema
CREATE DATABASE IF NOT EXISTS todo_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE todo_app;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    color VARCHAR(7) DEFAULT '#6366f1',
    icon VARCHAR(50) DEFAULT 'tag',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Todos table
CREATE TABLE IF NOT EXISTS todos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    status ENUM('active', 'completed') DEFAULT 'active',
    due_date DATE NULL,
    category_id INT NULL,
    position INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Seed default categories
INSERT INTO categories (name, color, icon) VALUES
('Work', '#6366f1', 'briefcase'),
('Personal', '#ec4899', 'user'),
('Shopping', '#f59e0b', 'shopping-cart'),
('Health', '#10b981', 'heart'),
('Learning', '#3b82f6', 'book');

-- Seed sample todos
INSERT INTO todos (title, description, priority, status, due_date, category_id, position) VALUES
('Complete project proposal', 'Write a detailed proposal for the new client project', 'high', 'active', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 1, 1),
('Buy groceries', 'Milk, eggs, bread, vegetables, and fruits', 'medium', 'active', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 3, 2),
('Morning workout', '30 minutes cardio + strength training', 'medium', 'completed', CURDATE(), 4, 3),
('Read design patterns book', 'Chapter 5: Observer pattern', 'low', 'active', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 5, 4),
('Team standup meeting', 'Daily sync at 10 AM', 'high', 'completed', CURDATE(), 1, 5);
