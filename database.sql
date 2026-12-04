CREATE DATABASE IF NOT EXISTS ikisei_db;
USE ikisei_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default demo user (password: 123456)
INSERT IGNORE INTO users (id, username, password) VALUES (1, 'admin', '123456');
