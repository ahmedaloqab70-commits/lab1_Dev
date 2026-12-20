CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','enduser') NOT NULL DEFAULT 'enduser',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    coupon DECIMAL(10,2) NOT NULL DEFAULT 0,
    remaining DECIMAL(10,2) NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- حساب المدير الافتراضي: admin / admin123
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$26FmINTDPdbidZyiO4bKpOjPM/YbCR.Y4IT2kymUZBtRPdLb/Pp3i', 'admin')
ON DUPLICATE KEY UPDATE username = username;

-- منتجات تجريبية (نفس الجدول في التكليف)
INSERT INTO products (name, price, coupon, remaining, image) VALUES
('عصير', 200, 100, 100, NULL),
('عنب', 500, 100, 400, NULL),
('تفاح', 200, 100, 100, NULL),
('جزر', 100, 100, 0, NULL);
