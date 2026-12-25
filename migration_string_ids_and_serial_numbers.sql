-- Convert permanent customer/order IDs to prefixed strings and add
-- recalculable display numbers. This migration preserves all table rows and
-- does not alter menu_items.
-- Back up spice_crust_db before running this one-time migration.

USE `spice_crust_db`;

DELIMITER //
DROP PROCEDURE IF EXISTS `drop_referencing_foreign_keys`//
CREATE PROCEDURE `drop_referencing_foreign_keys`(
    IN p_table_name VARCHAR(64),
    IN p_column_name VARCHAR(64)
)
BEGIN
    DECLARE finished INT DEFAULT 0;
    DECLARE constraint_to_drop VARCHAR(64);
    DECLARE foreign_key_cursor CURSOR FOR
        SELECT DISTINCT `CONSTRAINT_NAME`
        FROM `information_schema`.`KEY_COLUMN_USAGE`
        WHERE `TABLE_SCHEMA` = DATABASE()
          AND `TABLE_NAME` = p_table_name
          AND `COLUMN_NAME` = p_column_name
          AND `REFERENCED_TABLE_NAME` IS NOT NULL;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

    OPEN foreign_key_cursor;
    drop_loop: LOOP
        FETCH foreign_key_cursor INTO constraint_to_drop;
        IF finished = 1 THEN
            LEAVE drop_loop;
        END IF;

        SET @drop_fk_sql = CONCAT(
            'ALTER TABLE `', REPLACE(p_table_name, '`', '``'),
            '` DROP FOREIGN KEY `', REPLACE(constraint_to_drop, '`', '``'), '`'
        );
        PREPARE drop_fk_statement FROM @drop_fk_sql;
        EXECUTE drop_fk_statement;
        DEALLOCATE PREPARE drop_fk_statement;
    END LOOP;
    CLOSE foreign_key_cursor;
END//

DROP PROCEDURE IF EXISTS `drop_nonprimary_column_indexes`//
CREATE PROCEDURE `drop_nonprimary_column_indexes`(
    IN p_table_name VARCHAR(64),
    IN p_column_name VARCHAR(64)
)
BEGIN
    DECLARE finished INT DEFAULT 0;
    DECLARE index_to_drop VARCHAR(64);
    DECLARE index_cursor CURSOR FOR
        SELECT DISTINCT `INDEX_NAME`
        FROM `information_schema`.`STATISTICS`
        WHERE `TABLE_SCHEMA` = DATABASE()
          AND `TABLE_NAME` = p_table_name
          AND `COLUMN_NAME` = p_column_name
          AND `INDEX_NAME` <> 'PRIMARY';
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET finished = 1;

    OPEN index_cursor;
    index_loop: LOOP
        FETCH index_cursor INTO index_to_drop;
        IF finished = 1 THEN
            LEAVE index_loop;
        END IF;

        SET @drop_index_sql = CONCAT(
            'ALTER TABLE `', REPLACE(p_table_name, '`', '``'),
            '` DROP INDEX `', REPLACE(index_to_drop, '`', '``'), '`'
        );
        PREPARE drop_index_statement FROM @drop_index_sql;
        EXECUTE drop_index_statement;
        DEALLOCATE PREPARE drop_index_statement;
    END LOOP;
    CLOSE index_cursor;
END//
DELIMITER ;

-- Discover and remove the current FK names rather than assuming dump names.
CALL `drop_referencing_foreign_keys`('orders', 'customer_id');
CALL `drop_referencing_foreign_keys`('order_items', 'order_id');
CALL `drop_referencing_foreign_keys`('payments', 'order_id');

CALL `drop_nonprimary_column_indexes`('orders', 'customer_id');
CALL `drop_nonprimary_column_indexes`('orders', 'order_number');
CALL `drop_nonprimary_column_indexes`('order_items', 'order_id');
CALL `drop_nonprimary_column_indexes`('payments', 'order_id');

DROP PROCEDURE `drop_referencing_foreign_keys`;
DROP PROCEDURE `drop_nonprimary_column_indexes`;

ALTER TABLE `customers`
    ADD COLUMN `customer_id_new` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
    ADD COLUMN `customer_number` INT NOT NULL DEFAULT 0;

UPDATE `customers`
SET `customer_id_new` = CONCAT(
    'CUS-',
    LPAD(CAST(`customer_id` + 10000 AS CHAR), 5, '0')
);

SET @customer_rank = 0;
UPDATE `customers`
SET `customer_number` = (@customer_rank := @customer_rank + 1)
ORDER BY `created_at` ASC, `customer_id` ASC;

ALTER TABLE `orders`
    ADD COLUMN `order_id_new` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
    ADD COLUMN `customer_id_new` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
    ADD COLUMN `order_number_new` INT NOT NULL DEFAULT 0;

UPDATE `orders`
SET
    `order_id_new` = CONCAT('ORD-', LPAD(CAST(`order_id` AS CHAR), 6, '0')),
    `customer_id_new` = CASE
        WHEN `customer_id` IS NULL THEN NULL
        ELSE CONCAT('CUS-', LPAD(CAST(`customer_id` + 10000 AS CHAR), 5, '0'))
    END;

SET @order_rank = 0;
UPDATE `orders`
SET `order_number_new` = (@order_rank := @order_rank + 1)
ORDER BY `created_at` ASC, `order_id` ASC;

ALTER TABLE `order_items`
    ADD COLUMN `order_id_new` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL;
UPDATE `order_items`
SET `order_id_new` = CONCAT('ORD-', LPAD(CAST(`order_id` AS CHAR), 6, '0'));

ALTER TABLE `payments`
    ADD COLUMN `order_id_new` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL;
UPDATE `payments`
SET `order_id_new` = CONCAT('ORD-', LPAD(CAST(`order_id` AS CHAR), 6, '0'));

ALTER TABLE `customers`
    DROP PRIMARY KEY,
    CHANGE COLUMN `customer_id` `customer_id_legacy` INT NOT NULL,
    CHANGE COLUMN `customer_id_new` `customer_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    ADD PRIMARY KEY (`customer_id`);
ALTER TABLE `customers`
    DROP COLUMN `customer_id_legacy`;

ALTER TABLE `orders`
    DROP PRIMARY KEY,
    CHANGE COLUMN `order_id` `order_id_legacy` INT NOT NULL,
    CHANGE COLUMN `order_id_new` `order_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    CHANGE COLUMN `customer_id` `customer_id_legacy` INT NULL,
    CHANGE COLUMN `customer_id_new` `customer_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL,
    CHANGE COLUMN `order_number` `order_number_legacy` VARCHAR(20) NOT NULL,
    CHANGE COLUMN `order_number_new` `order_number` INT NOT NULL,
    ADD PRIMARY KEY (`order_id`);
ALTER TABLE `orders`
    DROP COLUMN `order_id_legacy`,
    DROP COLUMN `customer_id_legacy`,
    DROP COLUMN `order_number_legacy`;

ALTER TABLE `order_items`
    CHANGE COLUMN `order_id` `order_id_legacy` INT NOT NULL,
    CHANGE COLUMN `order_id_new` `order_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    ADD KEY `idx_order_items_order_id` (`order_id`);
ALTER TABLE `order_items`
    DROP COLUMN `order_id_legacy`;

ALTER TABLE `payments`
    CHANGE COLUMN `order_id` `order_id_legacy` INT NOT NULL,
    CHANGE COLUMN `order_id_new` `order_id` VARCHAR(20)
        CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    ADD KEY `idx_payments_order_id` (`order_id`);
ALTER TABLE `payments`
    DROP COLUMN `order_id_legacy`;

ALTER TABLE `orders`
    ADD KEY `idx_orders_customer_id` (`customer_id`),
    ADD CONSTRAINT `fk_orders_customer_id`
        FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`)
        ON DELETE SET NULL;

ALTER TABLE `order_items`
    ADD CONSTRAINT `fk_order_items_order_id`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
        ON DELETE CASCADE;

ALTER TABLE `payments`
    ADD CONSTRAINT `fk_payments_order_id`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`)
        ON DELETE CASCADE;
