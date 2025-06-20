--20.06.2025
DROP TRIGGER IF EXISTS `restore_items_count`;
DROP TRIGGER IF EXISTS `update_items_qty`;
ALTER TABLE `order_items` ADD `description` TEXT NULL DEFAULT NULL AFTER `item_name`;
