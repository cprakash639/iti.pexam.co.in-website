-- ITI Nawada Database Setup V3
-- Adds: Editor Permissions, Gallery Video Support, Site Settings, Homepage Sliders
-- Run this file AFTER setup_v2.sql or on existing database
-- Compatible with MySQL 5.7+

USE iti_nawada_db;

-- =============================================
-- Table: editor_permissions
-- Controls what editors can edit vs view only
-- =============================================
CREATE TABLE IF NOT EXISTS editor_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    module VARCHAR(50) NOT NULL,          -- 'gallery', 'notices', 'test_links', 'trade_pages', 'categories'
    can_view TINYINT(1) DEFAULT 1,        -- 1 = can view
    can_edit TINYINT(1) DEFAULT 0,        -- 1 = can edit
    can_delete TINYINT(1) DEFAULT 0,      -- 1 = can delete
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES admin_users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_permission (admin_id, module),
    INDEX idx_admin_id (admin_id),
    INDEX idx_module (module)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- ALTER gallery_images: Add video support
-- =============================================
-- Safely add columns using a stored procedure
DROP PROCEDURE IF EXISTS upgrade_gallery_v3;
DELIMITER $$
CREATE PROCEDURE upgrade_gallery_v3()
BEGIN
    -- Add media_type if not exists
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gallery_images' AND COLUMN_NAME = 'media_type') THEN
        ALTER TABLE gallery_images ADD COLUMN media_type ENUM('image', 'video') DEFAULT 'image' AFTER category_id;
    END IF;

    -- Add video_url if not exists
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gallery_images' AND COLUMN_NAME = 'video_url') THEN
        ALTER TABLE gallery_images ADD COLUMN video_url VARCHAR(500) NULL AFTER image_path;
    END IF;

    -- Add video_thumbnail if not exists
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gallery_images' AND COLUMN_NAME = 'video_thumbnail') THEN
        ALTER TABLE gallery_images ADD COLUMN video_thumbnail VARCHAR(255) NULL AFTER video_url;
    END IF;
END $$
DELIMITER ;
CALL upgrade_gallery_v3();
DROP PROCEDURE upgrade_gallery_v3;

-- =============================================
-- Table: site_settings
-- Key-value store for dynamic site content
-- =============================================
CREATE TABLE IF NOT EXISTS site_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('text', 'textarea', 'image', 'json', 'boolean') DEFAULT 'text',
    category VARCHAR(50) DEFAULT 'general',
    label VARCHAR(100),
    description VARCHAR(255),
    display_order INT DEFAULT 0,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: homepage_sliders
-- Manage homepage banner/slider images
-- =============================================
CREATE TABLE IF NOT EXISTS homepage_sliders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    subtitle VARCHAR(255),
    image_path VARCHAR(255) NOT NULL,
    button_text VARCHAR(100),
    button_link VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active_order (is_active, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: homepage_sections
-- Dynamic homepage content sections
-- =============================================
CREATE TABLE IF NOT EXISTS homepage_sections (
    id INT PRIMARY KEY AUTO_INCREMENT,
    section_key VARCHAR(50) UNIQUE NOT NULL,  -- 'about', 'principal_message', etc.
    title VARCHAR(255) NOT NULL,
    content TEXT,
    image_path VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: trades (for dynamic trade cards on homepage)
-- =============================================
CREATE TABLE IF NOT EXISTS trades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    short_name VARCHAR(50),
    description TEXT,
    duration VARCHAR(50) DEFAULT '2 Years',
    intake INT DEFAULT 0,
    icon VARCHAR(50) DEFAULT 'fa-cogs',
    category ENUM('engineering', 'non-engineering') DEFAULT 'engineering',
    page_link VARCHAR(255),
    pdf_link VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active_order (is_active, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: schemes (Government initiatives)
-- =============================================
CREATE TABLE IF NOT EXISTS schemes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(50) DEFAULT 'fa-check-circle',
    eligibility TEXT,
    benefits TEXT,
    link VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Default Site Settings
-- =============================================
INSERT IGNORE INTO site_settings (setting_key, setting_value, setting_type, category, label, description, display_order) VALUES
-- General Settings
('site_name', 'Govt. ITI Nawada', 'text', 'general', 'Site Name', 'Main website name', 1),
('site_tagline', 'Industrial Training Institute', 'text', 'general', 'Tagline', 'Website tagline/subtitle', 2),
('site_logo', '', 'image', 'general', 'Logo', 'Website logo image', 3),
('site_favicon', '', 'image', 'general', 'Favicon', 'Browser favicon', 4),

-- Contact Information
('contact_email', 'iti.nawada@gov.in', 'text', 'contact', 'Email', 'Contact email address', 1),
('contact_phone', '+91-XXXXXXXXXX', 'text', 'contact', 'Phone', 'Contact phone number', 2),
('contact_phone_alt', '', 'text', 'contact', 'Alternate Phone', 'Secondary phone number', 3),
('contact_address', 'Government ITI, Nawada, Bihar - 805110', 'textarea', 'contact', 'Address', 'Full postal address', 4),
('contact_map_embed', '', 'textarea', 'contact', 'Map Embed', 'Google Maps embed code', 5),

-- Social Media
('social_facebook', '', 'text', 'social', 'Facebook', 'Facebook page URL', 1),
('social_twitter', '', 'text', 'social', 'Twitter', 'Twitter profile URL', 2),
('social_youtube', '', 'text', 'social', 'YouTube', 'YouTube channel URL', 3),
('social_instagram', '', 'text', 'social', 'Instagram', 'Instagram profile URL', 4),
('social_linkedin', '', 'text', 'social', 'LinkedIn', 'LinkedIn page URL', 5),

-- Footer
('footer_copyright', '© 2025 Govt. ITI Nawada. All rights reserved.', 'text', 'footer', 'Copyright Text', 'Footer copyright text', 1),
('footer_disclaimer', '', 'textarea', 'footer', 'Disclaimer', 'Footer disclaimer text', 2),

-- SEO
('meta_description', 'Government Industrial Training Institute (ITI) Nawada, Bihar - Providing quality technical education and skill development.', 'textarea', 'seo', 'Meta Description', 'Default meta description for SEO', 1),
('meta_keywords', 'ITI Nawada, Government ITI, Technical Education, Bihar ITI, Skill Development', 'text', 'seo', 'Meta Keywords', 'Default meta keywords', 2);

-- =============================================
-- Default Homepage Sections
-- =============================================
INSERT IGNORE INTO homepage_sections (section_key, title, content, display_order) VALUES
('about', 'About ITI Nawada', 'Government Industrial Training Institute (ITI) Nawada is a premier technical training institution under the Directorate of Technical Education, Bihar. Established with the aim of providing quality skill-based education, we offer various trades approved by NCVT (National Council for Vocational Training).

Our institution is committed to developing skilled manpower for the industrial sector through practical training and theoretical knowledge. With experienced instructors and well-equipped workshops, we prepare students for successful careers in their chosen trades.', 1),

('principal_message', 'Principal''s Message', 'Welcome to Government ITI Nawada. Our mission is to provide quality technical education and create skilled workforce for nation building. We focus on practical training and industry-ready skills.', 2),

('vision', 'Our Vision', 'To be a center of excellence in technical education, producing skilled professionals who contribute to the industrial growth of the nation.', 3),

('mission', 'Our Mission', 'To provide quality skill-based training, foster innovation, and develop industry-ready professionals through practical education and modern infrastructure.', 4);

-- =============================================
-- Default Trades Data
-- =============================================
INSERT IGNORE INTO trades (name, slug, short_name, description, duration, intake, icon, category, display_order) VALUES
('Electrician', 'electrician', 'ELEC', 'Installation, maintenance and repair of electrical systems', '2 Years', 40, 'fa-bolt', 'engineering', 1),
('Wireman', 'wireman', 'WM', 'Electrical wiring and installation', '2 Years', 20, 'fa-plug', 'engineering', 2),
('Electronics Mechanic', 'electronics-mechanic', 'EM', 'Repair and maintenance of electronic equipment', '2 Years', 24, 'fa-microchip', 'engineering', 3),
('ICTSM', 'ictsm', 'ICTSM', 'IT and Computer System Maintenance', '2 Years', 24, 'fa-laptop', 'engineering', 4),
('Fitter', 'fitter', 'FTR', 'Fitting and assembly of mechanical parts', '2 Years', 40, 'fa-wrench', 'engineering', 5),
('Turner', 'turner', 'TRN', 'Operation of lathe machines', '2 Years', 20, 'fa-cog', 'engineering', 6),
('Machinist', 'machinist', 'MCH', 'Operation of various machine tools', '2 Years', 20, 'fa-industry', 'engineering', 7),
('Welder', 'welder', 'WLD', 'Welding and fabrication', '1 Year', 20, 'fa-fire', 'engineering', 8),
('MMV', 'mmv', 'MMV', 'Mechanic Motor Vehicle', '2 Years', 24, 'fa-car', 'engineering', 9),
('RACT', 'ract', 'RACT', 'Refrigeration and Air Conditioning Technician', '2 Years', 24, 'fa-snowflake', 'engineering', 10),
('Mechanic Tractor', 'mechanic-tractor', 'MT', 'Tractor maintenance and repair', '1 Year', 20, 'fa-tractor', 'engineering', 11),
('Foundryman', 'foundryman', 'FDM', 'Metal casting and foundry work', '1 Year', 20, 'fa-fire-alt', 'engineering', 12);

-- =============================================
-- Default Schemes Data
-- =============================================
INSERT IGNORE INTO schemes (name, description, icon, eligibility, benefits, display_order) VALUES
('Craftsmen Training Scheme (CTS)', 'Regular 1-2 year ITI training courses under NCVT', 'fa-graduation-cap', 'Passed 8th/10th class depending on trade', 'NCVT Certificate, Employment opportunities', 1),
('Apprenticeship Training', 'On-the-job training in industries under Apprentices Act', 'fa-briefcase', 'ITI pass-outs or 10+2 with science', 'Stipend during training, Industry experience', 2),
('Dual System of Training (DST)', 'Combined training at ITI and industry', 'fa-handshake', 'ITI trainees', 'Practical industry exposure, Better placement', 3),
('PMKVY', 'Pradhan Mantri Kaushal Vikas Yojana - Short term skill courses', 'fa-award', 'Anyone above 15 years', 'Free training, Certification, Placement assistance', 4);

-- =============================================
-- Create indexes for better performance
-- =============================================
DROP PROCEDURE IF EXISTS upgrade_indexes_v3;
DELIMITER $$
CREATE PROCEDURE upgrade_indexes_v3()
BEGIN
    IF NOT EXISTS (SELECT * FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gallery_images' AND INDEX_NAME = 'idx_gallery_media_type') THEN
        CREATE INDEX idx_gallery_media_type ON gallery_images(media_type);
    END IF;
END $$
DELIMITER ;
CALL upgrade_indexes_v3();
DROP PROCEDURE upgrade_indexes_v3;
