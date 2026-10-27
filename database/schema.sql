CREATE DATABASE IF NOT EXISTS logistics_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE logistics_db;

-- 用戶表
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 運單表
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tracking_no VARCHAR(20) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    sender_name VARCHAR(50) NOT NULL,
    sender_phone VARCHAR(20) NOT NULL,
    sender_address VARCHAR(200) NOT NULL,
    receiver_name VARCHAR(50) NOT NULL,
    receiver_phone VARCHAR(20) NOT NULL,
    receiver_address VARCHAR(200) NOT NULL,
    item_desc VARCHAR(200) NOT NULL,
    status VARCHAR(30) DEFAULT 'pending',  -- pending / picked_up / in_transit / delivered
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 測試帳號（密碼是 123456）
INSERT INTO users (email, password, name) VALUES 
('test@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '測試用戶');