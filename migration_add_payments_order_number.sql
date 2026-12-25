-- Migration: add stored order numbers and dummy payment support
-- Safe to run against an existing populated spice_crust_db database.
-- Existing customer, menu, order, and order-item records are preserved.

USE `spice_crust_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Add orders.order_number as nullable first.
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'spice_crust_db'
      AND TABLE_NAME = 'orders'
      AND COLUMN_NAME = 'order_number'
);

SET @add_order_number_sql = IF(
    @column_exists = 0,
    'ALTER TABLE `orders` ADD COLUMN `order_number` VARCHAR(20) NULL AFTER `order_id`',
    'SELECT 1'
);

PREPARE add_order_number_stmt FROM @add_order_number_sql;
EXECUTE add_order_number_stmt;
DEALLOCATE PREPARE add_order_number_stmt;

-- 2. Backfill all existing and missing order numbers.
UPDATE `orders`
SET `order_number` = CONCAT('ORD-', LPAD(CAST(`order_id` AS CHAR), 6, '0'))
WHERE `order_number` IS NULL
   OR `order_number` = ''
   OR `order_number` <> CONCAT('ORD-', LPAD(CAST(`order_id` AS CHAR), 6, '0'));

-- 3. Add the unique constraint only if it does not already exist.
SET @unique_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = 'spice_crust_db'
      AND TABLE_NAME = 'orders'
      AND INDEX_NAME = 'uq_orders_order_number'
);

SET @add_unique_sql = IF(
    @unique_exists = 0,
    'ALTER TABLE `orders` ADD UNIQUE KEY `uq_orders_order_number` (`order_number`)',
    'SELECT 1'
);

PREPARE add_unique_stmt FROM @add_unique_sql;
EXECUTE add_unique_stmt;
DEALLOCATE PREPARE add_unique_stmt;

-- 4. Require order numbers for every newly-created order.
ALTER TABLE `orders`
    MODIFY COLUMN `order_number` VARCHAR(20) NOT NULL;

-- 5. Add the payment attempts table.
CREATE TABLE IF NOT EXISTS `payments` (
    `payment_id` INT AUTO_INCREMENT PRIMARY KEY,
    `order_id` INT NOT NULL,
    `payment_method` VARCHAR(30) NOT NULL,
    `payment_amount` DECIMAL(10,2) NOT NULL,
    `payment_status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
    `transaction_id` VARCHAR(100) DEFAULT NULL,
    `payment_reference` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `paid_at` TIMESTAMP NULL DEFAULT NULL,

    CONSTRAINT `payments_ibfk_1`
        FOREIGN KEY (`order_id`)
        REFERENCES `orders` (`order_id`)
        ON DELETE CASCADE,

    INDEX `idx_payment_order` (`order_id`),
    INDEX `idx_payment_status` (`payment_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

SET FOREIGN_KEY_CHECKS = 1;
