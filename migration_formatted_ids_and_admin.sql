USE `spice_crust_db`;

SET FOREIGN_KEY_CHECKS = 0;

-- Persist monotonically allocated permanent identifiers so deleting a
-- highest-numbered record can never reuse an already-issued identifier.
CREATE TABLE IF NOT EXISTS `identifier_counters` (
  `prefix` varchar(20) NOT NULL,
  `last_number` bigint unsigned NOT NULL,
  PRIMARY KEY (`prefix`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `identifier_counters` (`prefix`, `last_number`)
SELECT 'ITEM', COALESCE(MAX(`item_id`), 0)
FROM `menu_items`
ON DUPLICATE KEY UPDATE `last_number` = GREATEST(`last_number`, VALUES(`last_number`));

-- Convert menu item numeric IDs to formatted ITEM- IDs while preserving
-- every existing record and every order_item relationship.
ALTER TABLE `order_items` DROP FOREIGN KEY `order_items_ibfk_2`;

ALTER TABLE `menu_items`
  ADD COLUMN `item_id_new` varchar(20) NULL AFTER `item_id`;

UPDATE `menu_items`
SET `item_id_new` = CONCAT('ITEM-', LPAD(CAST(`item_id` AS CHAR), 3, '0'));

ALTER TABLE `order_items`
  ADD COLUMN `item_id_new` varchar(20) NULL AFTER `item_id`;

UPDATE `order_items` oi
JOIN `menu_items` m ON m.item_id = oi.item_id
SET oi.item_id_new = m.item_id_new;

ALTER TABLE `menu_items`
  DROP PRIMARY KEY,
  CHANGE COLUMN `item_id` `item_id_legacy` int(11) NOT NULL,
  CHANGE COLUMN `item_id_new` `item_id` varchar(20) NOT NULL,
  ADD PRIMARY KEY (`item_id`);

ALTER TABLE `menu_items` DROP COLUMN `item_id_legacy`;

ALTER TABLE `order_items`
  CHANGE COLUMN `item_id` `item_id_legacy` int(11) NOT NULL,
  CHANGE COLUMN `item_id_new` `item_id` varchar(20) NOT NULL;

ALTER TABLE `order_items`
  DROP COLUMN `item_id_legacy`,
  ADD KEY `idx_order_items_item_id` (`item_id`);

ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_item_id`
  FOREIGN KEY (`item_id`) REFERENCES `menu_items` (`item_id`);

-- Seed order counter from existing IDs and add a stable checkout token.
INSERT INTO `identifier_counters` (`prefix`, `last_number`)
SELECT 'ORD', COALESCE(MAX(CAST(SUBSTRING(`order_id`, 5) AS UNSIGNED)), 0)
FROM `orders`
WHERE BINARY `order_id` REGEXP '^ORD-[0-9]+$'
ON DUPLICATE KEY UPDATE `last_number` = GREATEST(`last_number`, VALUES(`last_number`));

ALTER TABLE `orders`
  ADD COLUMN `checkout_token` varchar(64) NULL AFTER `order_status`,
  ADD UNIQUE KEY `uq_orders_checkout_token` (`checkout_token`);

-- Order numbers are display-only and must not be persisted.
ALTER TABLE `orders` DROP COLUMN `order_number`;

CREATE TABLE IF NOT EXISTS `admins` (
  `admin_id` varchar(20) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP(),
  PRIMARY KEY (`admin_id`),
  UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Migrate the existing hardcoded administrator without changing its
-- existing email or password hash.
INSERT INTO `admins` (`admin_id`, `full_name`, `email`, `password_hash`, `phone`)
VALUES (
  'ADMIN-001',
  'Administrator',
  'admin@gmail.com',
  '$2y$10$ZoDy1K12S4c.MhBPe/E22uXfhrFu3xGGc4A.I5EhHKZlWe0P8qzbO',
  ''
)
ON DUPLICATE KEY UPDATE `admin_id` = `admin_id`;

SET FOREIGN_KEY_CHECKS = 1;
