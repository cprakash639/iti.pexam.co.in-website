-- ITI Nawada Database Setup V2
-- Adds: Multiple admins, Activity logs, Test links, Trade content management
-- Run this file AFTER setup.sql or on existing database
-- Compatible with MySQL 5.7+

USE iti_nawada_db;

-- =============================================
-- ALTER admin_users: Add role and full_name
-- Run each ALTER separately (ignore errors if columns exist)
-- =============================================

-- Add full_name column
ALTER TABLE admin_users ADD COLUMN full_name VARCHAR(100) AFTER username;

-- Add role column
ALTER TABLE admin_users ADD COLUMN role ENUM('super_admin', 'admin', 'editor') DEFAULT 'editor' AFTER email;

-- Add is_active column
ALTER TABLE admin_users ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER role;

-- Update existing admin to super_admin
UPDATE admin_users SET role = 'super_admin', full_name = 'Super Admin', is_active = 1 WHERE username = 'admin';

-- =============================================
-- Table: activity_logs (90 days retention)
-- =============================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    admin_id INT NOT NULL,
    admin_username VARCHAR(50) NOT NULL,
    admin_fullname VARCHAR(100),
    action_type ENUM('create', 'update', 'delete', 'login', 'logout') NOT NULL,
    module VARCHAR(50) NOT NULL,
    item_id INT,
    item_title VARCHAR(255),
    old_value TEXT,
    new_value TEXT,
    ip_address VARCHAR(45),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_admin_id (admin_id),
    INDEX idx_created_at (created_at),
    INDEX idx_module (module)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: test_links (Trade-wise test links)
-- =============================================
CREATE TABLE IF NOT EXISTS test_links (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trade_name VARCHAR(100) NOT NULL,
    trade_slug VARCHAR(100) NOT NULL,
    year ENUM('1st', '2nd') NOT NULL,
    test_link VARCHAR(500) NOT NULL,
    description VARCHAR(255) DEFAULT 'Trade Theory & MCQ Tests',
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_trade_year (trade_slug, year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: trade_pages (Trade intro pages like ICTSM)
-- =============================================
CREATE TABLE IF NOT EXISTS trade_pages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trade_name VARCHAR(100) NOT NULL,
    trade_slug VARCHAR(100) UNIQUE NOT NULL,
    header_title VARCHAR(255) NOT NULL,
    header_subtitle VARCHAR(255),
    intro_text TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: trade_year_content (1st/2nd year sections)
-- =============================================
CREATE TABLE IF NOT EXISTS trade_year_content (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trade_page_id INT NOT NULL,
    year ENUM('1st', '2nd') NOT NULL,
    section_title VARCHAR(255) NOT NULL,
    description TEXT,
    key_topics TEXT,
    theory_link VARCHAR(500),
    practical_link VARCHAR(500),
    video_link VARCHAR(500),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trade_page_id) REFERENCES trade_pages(id) ON DELETE CASCADE,
    UNIQUE KEY unique_trade_year (trade_page_id, year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Table: trade_info_boxes (Job roles, Higher studies, etc.)
-- =============================================
CREATE TABLE IF NOT EXISTS trade_info_boxes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    trade_page_id INT NOT NULL,
    box_title VARCHAR(255) NOT NULL,
    box_content TEXT NOT NULL,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (trade_page_id) REFERENCES trade_pages(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Default Test Links Data (use IGNORE to skip duplicates)
-- =============================================
INSERT IGNORE INTO test_links (trade_name, trade_slug, year, test_link, description, display_order) VALUES
-- 1st Year
('Electrician', 'electrician', '1st', 'tests/1st-year/electrician.html', 'Trade Theory & MCQ Tests', 1),
('Wireman', 'wireman', '1st', 'tests/1st-year/wireman.html', 'Trade Theory & MCQ Tests', 2),
('Electronics Mechanic', 'electronics-mechanic', '1st', 'tests/1st-year/electronics-mechanic.html', 'Trade Theory & MCQ Tests', 3),
('ICTSM', 'ictsm', '1st', 'tests/1st-year/ictsm.html', 'Trade Theory & MCQ Tests', 4),
('Fitter', 'fitter', '1st', 'tests/1st-year/fitter.html', 'Trade Theory & MCQ Tests', 5),
('Machinist', 'machinist', '1st', 'tests/1st-year/machinist.html', 'Trade Theory & MCQ Tests', 6),
('Turner', 'turner', '1st', 'tests/1st-year/turner.html', 'Trade Theory & MCQ Tests', 7),
('MMV', 'mmv', '1st', 'tests/1st-year/mmv.html', 'Trade Theory & MCQ Tests', 8),
('RACT', 'ract', '1st', 'tests/1st-year/ract.html', 'Trade Theory & MCQ Tests', 9),
('Welder', 'welder', '1st', 'tests/1st-year/welder.html', 'Trade Theory & MCQ Tests', 10),
('Mechanic Tractor', 'mechanic-tractor', '1st', 'tests/1st-year/mechanic-tractor.html', 'Trade Theory & MCQ Tests', 11),
('Foundryman', 'foundryman', '1st', 'tests/1st-year/foundryman.html', 'Trade Theory & MCQ Tests', 12),
-- 2nd Year
('Electrician', 'electrician', '2nd', 'tests/2nd-year/electrician.html', 'Advanced CBT & Model Tests', 1),
('Wireman', 'wireman', '2nd', 'tests/2nd-year/wireman.html', 'Advanced CBT & Model Tests', 2),
('Electronics Mechanic', 'electronics-mechanic', '2nd', 'tests/2nd-year/electronics-mechanic.html', 'Advanced CBT & Model Tests', 3),
('ICTSM', 'ictsm', '2nd', 'tests/2nd-year/ictsm.html', 'Advanced CBT & Model Tests', 4),
('Fitter', 'fitter', '2nd', 'tests/2nd-year/fitter.html', 'Advanced CBT & Model Tests', 5),
('Machinist', 'machinist', '2nd', 'tests/2nd-year/machinist.html', 'Advanced CBT & Model Tests', 6),
('Turner', 'turner', '2nd', 'tests/2nd-year/turner.html', 'Advanced CBT & Model Tests', 7),
('MMV', 'mmv', '2nd', 'tests/2nd-year/mmv.html', 'Advanced CBT & Model Tests', 8),
('RACT', 'ract', '2nd', 'tests/2nd-year/ract.html', 'Advanced CBT & Model Tests', 9);

-- =============================================
-- Default ICTSM Trade Page Data
-- =============================================
INSERT IGNORE INTO trade_pages (trade_name, trade_slug, header_title, header_subtitle, intro_text) VALUES
('ICTSM', 'ictsm', 'Information & Communication Technology System Maintenance (ICTSM)', 'NCVT',
'ICTSM is a two-year NCVT trade that focuses on computer hardware, software, networking, and IT system maintenance. The course is designed to build strong technical foundations in the first year and advanced system and network skills in the second year, preparing students for IT support, hardware technician, and system maintenance roles.');

-- Get the ICTSM page ID for inserting year content
SET @ictsm_id = (SELECT id FROM trade_pages WHERE trade_slug = 'ictsm' LIMIT 1);

-- ICTSM 1st Year Content
INSERT IGNORE INTO trade_year_content (trade_page_id, year, section_title, description, key_topics, theory_link, practical_link, video_link) VALUES
(@ictsm_id, '1st', 'ICTSM – 1st Year Theory',
'The first year of ICTSM focuses on basic safety practices, electronic components, computer fundamentals, and introductory hardware skills. Students learn the theory behind computer systems and essential IT tools.',
'Safety practices and workshop discipline\nBasic electrical & electronic components\nResistors, capacitors, diodes, and transistors\nSoldering and de-soldering theory\nComputer fundamentals and hardware components\nOperating system basics\nIntroduction to digital electronics',
'https://pexam.co.in/ictsm-notes-for-1st-year/', 'https://pexam.co.in/ictsm_practical/', '#');

-- ICTSM 2nd Year Content
INSERT IGNORE INTO trade_year_content (trade_page_id, year, section_title, description, key_topics, theory_link, practical_link, video_link) VALUES
(@ictsm_id, '2nd', 'ICTSM – 2nd Year Theory',
'The second year of ICTSM builds on the basics and covers advanced system maintenance, networking concepts, data management, and IT security. Students gain deeper theoretical knowledge for professional IT roles.',
'Advanced computer hardware and peripherals\nComputer networking fundamentals\nLAN, WAN, and IP addressing concepts\nServer basics and storage devices\nData backup and recovery concepts\nCyber security fundamentals\nIT support and system maintenance management',
'https://pexam.co.in/2nd-year-theory/', 'https://pexam.co.in/ictsm_practical/', '#');

-- ICTSM Info Boxes
INSERT IGNORE INTO trade_info_boxes (trade_page_id, box_title, box_content, display_order) VALUES
(@ictsm_id, 'नौकरी के पद (Job Roles)',
'<ul>
<li>कंप्यूटर हार्डवेयर तकनीशियन: सिस्टम रिपेयर और इंस्टॉलेशन</li>
<li>नेटवर्क तकनीशियन: इंटरनेट, LAN और Wi-Fi सेटअप</li>
<li>आईटी सपोर्ट एग्जीक्यूटिव: तकनीकी सहायता (Tech Support)</li>
<li>सिस्टम एडमिनिस्ट्रेटर: सर्वर और नेटवर्क मैनेजमेंट</li>
</ul>
<h3><strong>सरकारी नौकरियां (Government Jobs)</strong></h3>
<ul>
<li>रेलवे: टेक्नीशियन और लोको पायलट (ALP)</li>
<li>DRDO और ISRO: तकनीकी सहायक</li>
<li>राज्य बिजली विभाग: कंप्यूटर ऑपरेटर / सहायक</li>
</ul>', 1),
(@ictsm_id, 'आगे की पढ़ाई (Higher Studies)',
'<ul>
<li>CITS (CTI): ITI अनुदेशक (Instructor) बनने के लिए</li>
<li>पॉलिटेक्निक (Diploma): ITI के बाद सीधे द्वितीय वर्ष में प्रवेश (Lateral Entry)</li>
</ul>', 2);

-- =============================================
-- Event: Auto-delete logs older than 90 days
-- (Only works if event_scheduler is enabled)
-- =============================================
-- To enable: SET GLOBAL event_scheduler = ON;
DROP EVENT IF EXISTS cleanup_old_activity_logs;
CREATE EVENT IF NOT EXISTS cleanup_old_activity_logs
ON SCHEDULE EVERY 1 DAY
DO DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
