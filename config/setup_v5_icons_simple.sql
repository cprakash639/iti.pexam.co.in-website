-- Simply try to add the columns. 
-- If they already exist, this might fail with "Duplicate column name", which is fine - just ignore that specific error.

ALTER TABLE trades ADD COLUMN icon_image VARCHAR(255) AFTER icon;

ALTER TABLE schemes ADD COLUMN icon_image VARCHAR(255) AFTER icon;

-- Ensure gallery table exists for the next part of the task
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255),
    image_path VARCHAR(255) NOT NULL,
    category_id INT DEFAULT 1,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
