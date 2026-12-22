-- Update trades table
DROP PROCEDURE IF EXISTS upgrade_db_v4;
DELIMITER $$
CREATE PROCEDURE upgrade_db_v4()
BEGIN
    -- Add notes_link to trades
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'trades' AND COLUMN_NAME = 'notes_link') THEN
        ALTER TABLE trades ADD COLUMN notes_link VARCHAR(255) AFTER pdf_link;
    END IF;

    -- Add full_content to homepage_sections
    IF NOT EXISTS (SELECT * FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'homepage_sections' AND COLUMN_NAME = 'full_content') THEN
        ALTER TABLE homepage_sections ADD COLUMN full_content LONGTEXT AFTER content;
    END IF;
END $$
DELIMITER ;
CALL upgrade_db_v4();
DROP PROCEDURE upgrade_db_v4;
