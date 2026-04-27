CREATE DATABASE IF NOT EXISTS book_request_system;
USE book_request_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin', 'super_admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_id VARCHAR(100) UNIQUE,
    title VARCHAR(255) NOT NULL,
    authors VARCHAR(255),
    description TEXT,
    thumbnail_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Completed', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- Insert a default super admin password is 'superadmin123'
INSERT INTO users (username, email, password_hash, role) 
VALUES ('superadmin', 'super@admin.com', '$2y$10$wTf7.r3.YjE/v.g/hD98jOU7WcMhE8X.3eGvSXXPIfO0b5K5iL36e', 'super_admin') 
ON DUPLICATE KEY UPDATE id=id;
