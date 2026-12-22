-- Add icon_image column to trades table if it doesn't exist
-- We use a safe procedure to check for existence before adding

SELECT count(*) INTO @exist FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'trades' 
AND COLUMN_NAME = 'icon_image';

SET @stmt = IF(@exist = 0, 'ALTER TABLE trades ADD COLUMN icon_image VARCHAR(255) AFTER icon', 'SELECT "Column icon_image already exists in trades"');
PREPARE stmt FROM @stmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add icon_image column to schemes table if it doesn't exist
SELECT count(*) INTO @exist FROM information_schema.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'schemes' 
AND COLUMN_NAME = 'icon_image';

SET @stmt = IF(@exist = 0, 'ALTER TABLE schemes ADD COLUMN icon_image VARCHAR(255) AFTER icon', 'SELECT "Column icon_image already exists in schemes"');
PREPARE stmt FROM @stmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
