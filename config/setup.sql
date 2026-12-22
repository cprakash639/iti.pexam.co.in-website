-- ITI Nawada Database Setup
-- Run this file in phpMyAdmin or MySQL CLI to create the database and tables

-- Create database (if not exists)
CREATE DATABASE IF NOT EXISTS iti_nawada_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE iti_nawada_db;

-- =============================================
-- Table: admin_users
-- =============================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: gallery_categories
-- =============================================
CREATE TABLE IF NOT EXISTS gallery_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: gallery_images
-- =============================================
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(150),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES gallery_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: notices
-- =============================================
CREATE TABLE IF NOT EXISTS notices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    publish_date DATE NOT NULL,
    attachment_type ENUM('none', 'pdf', 'image') DEFAULT 'none',
    attachment_path VARCHAR(255),
    is_new TINYINT(1) DEFAULT 1,
    show_on_homepage TINYINT(1) DEFAULT 1,
    show_as_popup TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Default Data: Admin User
-- Username: admin
-- Password: admin123 (CHANGE THIS AFTER FIRST LOGIN!)
-- =============================================
INSERT INTO admin_users (username, password, email) VALUES (
    'admin',
    '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQNRWe1M9l.5h.qH.V.1N8VDrKnFpK',
    'admin@itinawada.gov.in'
);

-- =============================================
-- Default Data: Gallery Categories
-- =============================================
INSERT INTO gallery_categories (name, slug, description, display_order) VALUES
('Workshop Training', 'workshops', 'Practical training activities conducted in workshops', 1),
('Practical Laboratories', 'laboratories', 'Well-equipped labs for technical learning', 2),
('Classrooms', 'classrooms', 'Smart classrooms and learning spaces', 3),
('Institute Campus', 'campus', 'Campus infrastructure and facilities', 4),
('Events & Activities', 'events', 'Cultural events, functions, and activities', 5);

-- =============================================
-- Sample Notice (Optional - can be removed)
-- =============================================
INSERT INTO notices (title, content, publish_date, is_new, show_on_homepage, show_as_popup) VALUES
('Welcome to ITI Nawada Admin Panel', 'The new admin panel is now live. You can manage gallery images and notices from here.', CURDATE(), 1, 1, 0);
