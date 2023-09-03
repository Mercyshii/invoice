-- 7.7.2023
ALTER TABLE `company` ADD `subscription_fee` INT NOT NULL DEFAULT '300' AFTER `company_code`; 

ALTER TABLE
    `subscriptions` ADD `merchantrequestid` TEXT NULL DEFAULT NULL AFTER `status`,
    ADD `checkoutrequestid` TEXT NULL DEFAULT NULL AFTER `merchantrequestid`,
    ADD `responsecode` VARCHAR(50) NULL DEFAULT NULL AFTER `checkoutrequestid`,
    ADD `api_response_message` TEXT NULL DEFAULT NULL AFTER `responsecode`;

ALTER TABLE
    `subscriptions` ADD `phone` VARCHAR(20) NULL DEFAULT NULL AFTER `api_response_message`,
    ADD `card_number` VARCHAR(20) NULL DEFAULT NULL AFTER `phone`,
    ADD `card_expiry` VARCHAR(10) NULL DEFAULT NULL AFTER `card_number`,
    ADD `card_cvv` VARCHAR(10) NULL DEFAULT NULL AFTER `card_expiry`;

ALTER TABLE `subscriptions` ADD `plan` VARCHAR(30) NULL DEFAULT NULL AFTER `expiry`; 


CREATE TABLE `callbacks` (
  `id` int NOT NULL PRIMARY KEY AUTO_INCREMENT,
  `callback_reference` varchar(50) DEFAULT NULL,
  `response_status` varchar(50) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `message` text,
  `amount` varchar(9) DEFAULT NULL,
  `amount_captured` varchar(9) DEFAULT NULL,
  `payment_status` varchar(30) DEFAULT NULL,
  `transaction_id` varchar(50) DEFAULT NULL,
  `transaction_id2` varchar(30) DEFAULT NULL,
  `merchantrequestid` text,
  `checkoutrequestid` text,
  `resultcode` text,
  `transactiondate` text,
  `paid` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE `subscriptions` ADD `paid` BOOLEAN NOT NULL DEFAULT FALSE AFTER `status`; 

DROP TRIGGER IF EXISTS `update_payment_asap`;
delimiter $$
CREATE TRIGGER `update_payment_asap` AFTER UPDATE ON `callbacks`
 FOR EACH ROW BEGIN
    
    IF NEW.paid = 'True' THEN
            UPDATE subscriptions
            SET paid = true, status = 0
            WHERE reference = NEW.transaction_id;
    END IF;
   
END $$
delimiter ;

-- 10.07.2023
ALTER TABLE `orgs` ADD `orders_autoincrement` INT NOT NULL DEFAULT '0' AFTER `narrative`; 
ALTER TABLE `items` CHANGE `unit_id` `unit_id` INT NULL DEFAULT NULL; 

-- 13.07.2023
UPDATE `transaction_types` SET `transaction_type_name` = 'RECEIPT', `narrative` = 'Cash Sale' WHERE `transaction_types`.`transaction_type_id` = 1; 

-- 14.07.2023
UPDATE `transaction_types` SET `transaction_type_name` = 'Purchase Orders', `narrative` = 'Cash Purchase' WHERE `transaction_types`.`transaction_type_id` = 2; 
ALTER TABLE `orgs` ADD `purchase_disclaimer` VARCHAR(700) NULL DEFAULT NULL AFTER `quote_disclaimer`; 

--- 
ALTER TABLE `tax_types` ADD `org_id` INT NOT NULL AFTER `tax_type_id`; 

ALTER TABLE `orgs` CHANGE `simple_receipt` `show_tax_information` TINYINT(1) NOT NULL DEFAULT '1'; 
ALTER TABLE `orders` ADD `enable_tax_information` BOOLEAN NOT NULL DEFAULT TRUE AFTER `narrative`; 
ALTER TABLE `currencies` ADD PRIMARY KEY(`currency_id`); 
ALTER TABLE `currencies` CHANGE `currency_id` `currency_id` INT NOT NULL AUTO_INCREMENT; 
UPDATE `currencies` SET `currency_id` = '2' WHERE `currencies`.`currency_id` = 3; 
UPDATE `currencies` SET `currency_id` = '3' WHERE `currencies`.`currency_id` = 4; 
UPDATE `currencies` SET `currency_code` = 'GBP', `narrative` = 'United Kingdom Pound' WHERE `currencies`.`currency_id` = 2; 
UPDATE `currencies` SET `currency_code` = 'USD', `narrative` = 'United Stated Dollar' WHERE `currencies`.`currency_id` = 3; 
ALTER TABLE `orgs` ADD `website_url` VARCHAR(200) NULL DEFAULT NULL AFTER `show_logo`; 
ALTER TABLE `orders` ADD `currency_id` INT NOT NULL DEFAULT '1' AFTER `status_id`; 
UPDATE `status` SET `status_name` = 'Paid' WHERE `status`.`status_id` = 1; 

--17.07.2023
ALTER TABLE `orgs` ADD `defaults_ready` BOOLEAN NOT NULL DEFAULT FALSE AFTER `orders_autoincrement`; 

-- 18.07.2023
ALTER TABLE `items` CHANGE `available_qty` `available_qty` DOUBLE NULL DEFAULT '0'; 
UPDATE `countries` SET active = 1 WHERE country_id IN (116,235,222,185,38);

ALTER TABLE `items` ADD `qty_predefined` BOOLEAN NOT NULL DEFAULT TRUE AFTER `reorder_level`; 

DROP TRIGGER IF EXISTS `update_items_qty`;
delimiter $$
CREATE TRIGGER `update_items_qty` AFTER INSERT ON `order_items`
FOR EACH ROW BEGIN
    
    DECLARE qty_predefined integer;
    DECLARE avg_buying_price double;
    DECLARE recipe_code varchar(30) DEFAULT 'NA';

    SELECT items.qty_predefined INTO qty_predefined FROM items WHERE items.item_id = NEW.item_id;    

    IF qty_predefined = 1 THEN

        IF NEW.transaction_type_id IN (1,11) THEN
        
        UPDATE items SET available_qty = (available_qty - NEW.qty) WHERE item_id = NEW.item_id;
        
        ELSEIF NEW.transaction_type_id IN (2) THEN
            
        SELECT AVG(buying_price) INTO avg_buying_price FROM order_items WHERE transaction_type_id IN (2) AND item_id = NEW.item_id;
           
        UPDATE items SET available_qty = (available_qty + NEW.qty), buying_price = avg_buying_price WHERE item_id = NEW.item_id;
                
        END IF;
    END IF;
   
  END $$
delimiter ;
------------------
DROP TRIGGER IF EXISTS `restore_items_count`;
delimiter $$
CREATE TRIGGER `restore_items_count` AFTER DELETE ON `order_items`
    FOR EACH ROW BEGIN
        
        DECLARE qty_predefined integer;

        SELECT items.qty_predefined INTO qty_predefined FROM items WHERE items.item_id = OLD.item_id;    

        IF qty_predefined = 1 THEN

            IF OLD.transaction_type_id IN (1,11) THEN
            
            UPDATE items SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id;
            
            ELSEIF OLD.transaction_type_id IN (2) THEN
                            
            UPDATE items SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id;
                    
            END IF;
        END IF;

    END $$
delimiter ;

-- 19.07.2023
ALTER TABLE `orders` ADD `order_balance` DOUBLE NOT NULL DEFAULT '0' AFTER `sub_total`; 

DROP TRIGGER IF EXISTS `reduce_order_balance_trigger`;
delimiter $$
CREATE TRIGGER `reduce_order_balance_trigger` AFTER INSERT ON `order_payments`
    FOR EACH ROW BEGIN        
        UPDATE orders SET order_balance = (order_balance - NEW.payment_amount) WHERE order_id = NEW.order_id;
    END $$
delimiter ;

DROP TRIGGER IF EXISTS `add_order_balance_trigger`;
delimiter $$
CREATE TRIGGER `add_order_balance_trigger` AFTER DELETE ON `order_payments`
    FOR EACH ROW BEGIN        
        UPDATE orders SET order_balance = (order_balance + OLD.payment_amount) WHERE order_id = OLD.order_id;
    END $$
delimiter ;

-- 21.07.2023
ALTER TABLE `support` ADD PRIMARY KEY(`id`); 
ALTER TABLE `support` CHANGE `id` `id` INT NOT NULL AUTO_INCREMENT; 
UPDATE `orgs` SET `org_name` = 'Invoice SASA', `email` = 'info@invoicesasa.com', `phone` = '0748238288' WHERE `orgs`.`org_id` = 1; 

-- 23.07.2023
CREATE TABLE `invoice_templates`(
    `id` INT NOT NULL AUTO_INCREMENT,
    `template_name` VARCHAR(100) NOT NULL,
    `template_image` VARCHAR(100) NULL DEFAULT NULL,
    `time_stamp` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(`id`)
) ENGINE = InnoDB;

INSERT INTO `invoice_templates`(
    `id`,
    `template_name`,
    `template_image`,
    `time_stamp`)
VALUES(
    NULL,
    'Default Template',
    'default_template.png',
    CURRENT_TIMESTAMP
),(
    NULL,
    'Template One',
    'template_one.png',
    CURRENT_TIMESTAMP
),(
    NULL,
    'Template Two',
    'template_two.png',
    CURRENT_TIMESTAMP
),(
    NULL,
    'Template Three',
    'template_three.png',
    CURRENT_TIMESTAMP
),(
    NULL,
    'Template Four',
    'template_four.png',
    CURRENT_TIMESTAMP
),(
    NULL,
    'Template Five',
    'template_five.png',
    CURRENT_TIMESTAMP
);

ALTER TABLE
    `orgs` ADD `default_invoice_template` INT NOT NULL DEFAULT 1 AFTER `item_image`;

-- 25.07.2023
ALTER TABLE `roles` ADD PRIMARY KEY(`role_id`); 
ALTER TABLE `roles` CHANGE `role_id` `role_id` INT NOT NULL AUTO_INCREMENT; 
ALTER TABLE `roles` ADD `org_id` INT NOT NULL DEFAULT '1' AFTER `role_id`; 
DELETE FROM `roles` WHERE role_id > 1;

-- 04.08.2023
ALTER TABLE `orgs` ADD `receipt_disclaimer` VARCHAR(500) NULL DEFAULT NULL AFTER `defaults_ready`; 
ALTER TABLE `orgs` ADD `invoice_template_color` VARCHAR(100) NOT NULL DEFAULT '#f5f6fa' AFTER `default_invoice_template`; 
ALTER TABLE `orgs` ADD `text_color` VARCHAR(30) NULL DEFAULT '#666' AFTER `invoice_template_color`; 

-- 06.08.2023
CREATE TABLE `email_reminder_templates`(
    `id` INT NOT NULL AUTO_INCREMENT,
    `org_id` INT NOT NULL,
    `reference` VARCHAR(200) NULL DEFAULT NULL,
    `active` BOOLEAN NOT NULL DEFAULT TRUE,
    `number_of_days` ENUM('3','7','14','21','30','45','60','90') NOT NULL,
    `before_after` ENUM('Before', 'After') NOT NULL,
    `subject` VARCHAR(200) NOT NULL,
    `email_body` VARCHAR(1000) NOT NULL,
    `time_stamp` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(`id`)
) ENGINE = InnoDB;

ALTER TABLE `orgs` ADD `invoice_reminders` BOOLEAN NOT NULL DEFAULT FALSE AFTER `defaults_ready`; 
ALTER TABLE `sys_emailed` ADD PRIMARY KEY(`sys_emailed_id`); 
ALTER TABLE `sys_emailed` CHANGE `sys_emailed_id` `sys_emailed_id` INT NOT NULL AUTO_INCREMENT; 
ALTER TABLE `sys_emails` ADD PRIMARY KEY(`sys_email_id`); 
ALTER TABLE `sys_emails` CHANGE `sys_email_id` `sys_email_id` INT NOT NULL AUTO_INCREMENT; 
ALTER TABLE `sys_emailed` ADD `invoice_template_id` INT NULL DEFAULT NULL AFTER `sys_email_id`; 
INSERT INTO `sys_emails` (`sys_email_id`, `org_id`, `email_type`, `active`, `narrative`, `time_stamp`) VALUES (4, '0', 'INVOICE', '1', NULL, CURRENT_TIMESTAMP);
ALTER TABLE `orders` ADD `checked_today` VARCHAR(50) NOT NULL DEFAULT 'NILL' AFTER `enable_tax_information`; 

-- CRONTABS
-- */30 * * * * root /usr/bin/wget -O – https://app.invoicesasa.com/crons/reminders.php //EVERY 30 MINUTES

-- */2 * * * * root /usr/bin/wget -O – https://app.invoicesasa.com/crons/email.php  //EVERY 2 MINUTES

*/30 * * * * root /usr/bin/wget -O – https://app.invoicesasa.com/crons/reminders.php

*/2 * * * * root /usr/bin/wget -O – https://app.invoicesasa.com/crons/email.php

-- 10.08.2023
INSERT INTO `transaction_types` (`transaction_type_id`, `org_id`, `transaction_type_name`, `active`, `narrative`, `time_stamp`) VALUES ('12', '1', 'RECURRENT INVOICE', '1', NULL, CURRENT_TIMESTAMP);
ALTER TABLE `orders` ADD `recurrent_origin` VARCHAR(50) NULL DEFAULT NULL AFTER `narrative`; 

ALTER TABLE
    `orders` ADD `due_days` INT DEFAULT 0 AFTER `due_date`,
    ADD `recurrent_frequency` ENUM('Monthly', 'Annually') NULL DEFAULT NULL AFTER `due_days`,
    ADD `recurrent_day` INT NULL DEFAULT NULL AFTER `recurrent_frequency`,
    ADD `recurrent_month` INT NULL DEFAULT NULL AFTER `recurrent_day`;

-- 14.08.2023
TRUNCATE `mpesa_callbacks`;
ALTER TABLE `mpesa_callbacks` ADD PRIMARY KEY(`mpesa_callback_id`); 
ALTER TABLE `mpesa_callbacks` CHANGE `mpesa_callback_id` `mpesa_callback_id` INT NOT NULL AUTO_INCREMENT; 

-- 23.08.2023
UPDATE `company` SET `subscription_fee` = '199' WHERE `company`.`id` = 1; 

-- 30.08.2023
ALTER TABLE `clients` ADD `is_lead` BOOLEAN NOT NULL DEFAULT FALSE AFTER `client_id`; 

CREATE TABLE `follow_ups`(
    `id` INT NOT NULL AUTO_INCREMENT,
    `org_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `client_id` INT NOT NULL,
    `followup_date` DATE NOT NULL,
    `narrative` VARCHAR(300) NOT NULL,
    `date_modified` TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `time_stamp` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(`id`)
);
