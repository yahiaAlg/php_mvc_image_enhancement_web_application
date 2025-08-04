-- File: database/schema.sql
-- Database schema for Image Enhancement Application
CREATE DATABASE IF NOT EXISTS image_enhancement;

USE image_enhancement;

-- Images table
CREATE TABLE
    images (
        id INT PRIMARY KEY AUTO_INCREMENT,
        filename VARCHAR(255) NOT NULL,
        original_path VARCHAR(500) NOT NULL,
        enhanced_path VARCHAR(500) NULL,
        file_size INT NOT NULL,
        dimensions VARCHAR(50) NOT NULL,
        format VARCHAR(10) NOT NULL,
        upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM ('uploaded', 'processing', 'completed', 'failed') DEFAULT 'uploaded',
        INDEX idx_status (status),
        INDEX idx_upload_date (upload_date)
    );

-- Processing history table
CREATE TABLE
    processing_history (
        id INT PRIMARY KEY AUTO_INCREMENT,
        image_id INT NOT NULL,
        algorithm_used VARCHAR(100) NOT NULL,
        parameters JSON,
        processing_time DECIMAL(10, 3) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (image_id) REFERENCES images (id) ON DELETE CASCADE,
        INDEX idx_image_id (image_id),
        INDEX idx_algorithm (algorithm_used)
    );

-- Users table (optional for future user management)
CREATE TABLE
    users (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    );