USE `spice_crust_db`;

SET @username_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'admins'
      AND COLUMN_NAME = 'username'
);
SET @username_column_sql = IF(
    @username_column_exists = 0,
    'ALTER TABLE `admins` ADD COLUMN `username` VARCHAR(100) NULL AFTER `admin_id`',
    'SELECT 1'
);
PREPARE username_column_statement FROM @username_column_sql;
EXECUTE username_column_statement;
DEALLOCATE PREPARE username_column_statement;

SET @password_hash_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'admins'
      AND COLUMN_NAME = 'password_hash'
);
SET @password_hash_column_sql = IF(
    @password_hash_column_exists = 0,
    'ALTER TABLE `admins` ADD COLUMN `password_hash` VARCHAR(255) NULL',
    'SELECT 1'
);
PREPARE password_hash_column_statement FROM @password_hash_column_sql;
EXECUTE password_hash_column_statement;
DEALLOCATE PREPARE password_hash_column_statement;

UPDATE `admins`
SET `username` = SUBSTRING_INDEX(`email`, '@', 1)
WHERE `username` IS NULL OR TRIM(`username`) = '';

ALTER TABLE `admins`
    MODIFY COLUMN `username` VARCHAR(100) NOT NULL;

SET @username_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'admins'
      AND INDEX_NAME = 'uq_admins_username'
);
SET @username_index_sql = IF(
    @username_index_exists = 0,
    'ALTER TABLE `admins` ADD UNIQUE KEY `uq_admins_username` (`username`)',
    'SELECT 1'
);
PREPARE username_index_statement FROM @username_index_sql;
EXECUTE username_index_statement;
DEALLOCATE PREPARE username_index_statement;
