-- Run after deploying code that allocates customer and order IDs from records.
-- Confirm no application code depends on this table before running.

USE `spice_crust_db`;

DROP TABLE IF EXISTS `identifier_sequences`;
