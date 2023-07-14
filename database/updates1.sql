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


