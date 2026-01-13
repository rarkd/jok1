-- sql-schema.sql
CREATE DATABASE IF NOT EXISTS joki_tugas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE joki_tugas;

-- Admin users table
CREATE TABLE users_admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Customer tokens table (diperbarui dengan kolom multi-use)
CREATE TABLE customer_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token VARCHAR(100) UNIQUE NOT NULL,
    is_used BOOLEAN DEFAULT FALSE,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    max_uses INT DEFAULT 1,
    current_uses INT DEFAULT 0
);

-- Customers table
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    token_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (token_id) REFERENCES customer_tokens(id)
);

-- Tasks table (diperbarui dengan kolom preview)
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    deadline DATETIME NOT NULL,
    file_upload VARCHAR(255),
    status ENUM('Pending', 'In Progress', 'Completed') DEFAULT 'Pending',
    result_file VARCHAR(255),
    preview_link VARCHAR(255) NULL,
    preview_status ENUM('Not Started', 'In Progress', 'Ready') DEFAULT 'Not Started',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- Insert default admin user (password: admin123)
INSERT INTO users_admin (username, password_hash) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');