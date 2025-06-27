--20.06.2025
DROP TRIGGER IF EXISTS `restore_items_count`;
DROP TRIGGER IF EXISTS `update_items_qty`;
ALTER TABLE `order_items` ADD `description` TEXT NULL DEFAULT NULL AFTER `item_name`;

--23.06.2025
DROP TRIGGER IF EXISTS `orders_autoincrement`;
DELETE FROM order_items WHERE transaction_type_id = 10;
DELETE FROM orders WHERE transaction_type_id = 10;