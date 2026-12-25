-- Run once after migration_string_ids_and_serial_numbers.sql.
-- Reorders display serial columns first without changing data or constraints.

USE `spice_crust_db`;

ALTER TABLE `customers`
    MODIFY COLUMN `customer_number` INT NOT NULL DEFAULT 0 FIRST,
    MODIFY COLUMN `customer_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
        AFTER `customer_number`;

ALTER TABLE `orders`
    MODIFY COLUMN `order_number` INT NOT NULL DEFAULT 0 FIRST,
    MODIFY COLUMN `order_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
        AFTER `order_number`;
