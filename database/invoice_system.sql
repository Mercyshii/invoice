-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2025 at 08:31 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `invoice_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `account_type_id` int(11) NOT NULL,
  `subaccount_type_id` int(11) DEFAULT NULL,
  `account_code` varchar(20) NOT NULL,
  `account_name` varchar(50) NOT NULL,
  `opening_balance` double(18,2) DEFAULT NULL,
  `is_votehead` tinyint(1) NOT NULL DEFAULT 0,
  `is_studentaccount` tinyint(1) NOT NULL DEFAULT 0,
  `is_key` tinyint(1) NOT NULL DEFAULT 0,
  `other_category` varchar(30) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `table_name` varchar(30) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`account_id`, `org_id`, `account_type_id`, `subaccount_type_id`, `account_code`, `account_name`, `opening_balance`, `is_votehead`, `is_studentaccount`, `is_key`, `other_category`, `student_id`, `table_id`, `table_name`, `active`, `narrative`, `created_by`, `time_stamp`) VALUES
(2, 1, 1, 2, '87328', 'Cash', 250.00, 0, 0, 1, '', 0, NULL, NULL, 1, 'All the cash received', 2, '2021-03-22 10:30:44'),
(3, 1, 1, 3, '9689329', 'Till 9689329', 0.00, 0, 0, 1, '', 0, NULL, NULL, 1, 'Paybill', 2, '2021-03-22 10:31:33'),
(6, 1, 1, 1, '1181575397', 'KCB ', 0.00, 0, 0, 1, '', 0, NULL, NULL, 0, '', 2, '2021-03-22 10:36:48'),
(8, 1, 3, 16, '2343423', 'Furniture Repair', 0.00, 0, 0, 1, '', 0, NULL, NULL, 0, 'Furniture Repair', 2, '2021-03-22 10:38:07'),
(32, 1, 1, 28, '300002', 'Accounts receivable', 0.00, 0, 0, 1, '', 0, NULL, NULL, 0, '', 2, '2021-03-26 06:24:19'),
(35, 1, 1, 28, '564343', 'Long-term investments', 0.00, 0, 0, 1, '', 0, NULL, NULL, 0, '', 2, '2021-03-26 06:25:58'),
(39, 1, 5, 30, '6543543', 'Accrued expenses', 0.00, 0, 0, 1, '', 0, NULL, NULL, 1, '', 2, '2021-03-26 06:29:09'),
(1971, 1, 4, 27, '700001', 'Sales Account', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, 'Sales Account', 1, '2022-03-22 20:24:31'),
(1972, 1, 3, 6, '800001', 'Purchase Account', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, 'Purchase Account', 1, '2022-03-22 20:33:47'),
(1973, 1, 1, 28, '500001', 'Inventory', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 12:40:40'),
(1974, 1, 1, 28, '500002', 'Sales Receivable', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 12:41:46'),
(1975, 1, 1, 28, '500003', 'Purchase Tax Receivable', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 12:42:40'),
(1976, 1, 5, 30, '600001', 'Pachases Payable', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 13:00:37'),
(1977, 1, 5, 30, '600002', 'Salaries Payable', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 13:01:08'),
(1978, 1, 5, 30, '600003', 'Sales Tax Payable', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 13:01:39'),
(1979, 1, 3, 32, '800002', 'Salaries', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-03-23 13:04:02'),
(1980, 1, 3, 32, '800003', 'NHIF', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-04-07 10:13:58'),
(1981, 1, 3, 32, '800004', 'NSSF', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 1, '2022-04-07 10:14:22'),
(1982, 1, 4, 27, '700002', 'Room Booking', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 2, '2022-05-29 13:00:07'),
(1983, 1, 3, 16, '800065', 'Airtime', 0.00, 0, 0, 0, '', NULL, NULL, NULL, 1, '', 2, '2022-06-09 13:48:50'),
(1984, 1, 3, 22, '800005', 'Sale Discount', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 2, '2022-06-15 03:44:20'),
(1985, 1, 3, 32, '800006', 'PAYE', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 2, '2022-06-17 14:19:17'),
(1986, 1, 3, 16, '800007', 'Complementary Orders', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 2, '2022-06-21 11:34:00'),
(1987, 1, 3, 16, '800008', 'Item Damages', 0.00, 0, 0, 1, '', NULL, NULL, NULL, 1, '', 2, '2022-06-22 10:35:26');

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE `account_types` (
  `account_type_id` int(11) NOT NULL,
  `account_type_code` varchar(5) NOT NULL,
  `account_type_name` varchar(20) NOT NULL,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `account_types`
--

INSERT INTO `account_types` (`account_type_id`, `account_type_code`, `account_type_name`, `narrative`, `time_stamp`) VALUES
(1, 'AS', 'Asset', NULL, '2021-03-22 07:32:53'),
(2, 'EQ', 'Shareholders Equity', NULL, '2021-03-22 07:32:53'),
(3, 'EX', 'Expense', NULL, '2021-03-22 07:32:53'),
(4, 'IN', 'Income', NULL, '2021-03-22 07:32:53'),
(5, 'LI', 'Liability', NULL, '2021-03-22 07:32:53');

-- --------------------------------------------------------

--
-- Table structure for table `brand_models`
--

CREATE TABLE `brand_models` (
  `brand_model_id` int(11) NOT NULL,
  `org_id` int(11) DEFAULT 1,
  `brand_id` int(11) NOT NULL,
  `model_name` varchar(50) NOT NULL,
  `reorder_level` int(11) DEFAULT NULL,
  `available_qty` int(11) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `brand_models`
--

INSERT INTO `brand_models` (`brand_model_id`, `org_id`, `brand_id`, `model_name`, `reorder_level`, `available_qty`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(2, 1, 1, 'Test Model', 0, 1, 1, '', '2025-05-20 08:21:31', '2022-08-15 10:38:42');

-- --------------------------------------------------------

--
-- Table structure for table `budgeting`
--

CREATE TABLE `budgeting` (
  `budget_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `budget_name` varchar(100) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `fiscal_year_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `budget_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `practical_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(150) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `budget_breakdown`
--

CREATE TABLE `budget_breakdown` (
  `budget_breakdown_id` int(11) NOT NULL,
  `budget_id` int(11) NOT NULL,
  `vote_head_id` int(11) NOT NULL,
  `budget_amount` double NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(50) DEFAULT NULL,
  `date_modified` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `callbacks`
--

CREATE TABLE `callbacks` (
  `id` int(11) NOT NULL,
  `callback_reference` varchar(50) DEFAULT NULL,
  `response_status` varchar(50) DEFAULT NULL,
  `payment_method` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `amount` varchar(9) DEFAULT NULL,
  `amount_captured` varchar(9) DEFAULT NULL,
  `payment_status` varchar(30) DEFAULT NULL,
  `transaction_id` varchar(50) DEFAULT NULL,
  `transaction_id2` varchar(30) DEFAULT NULL,
  `merchantrequestid` text DEFAULT NULL,
  `checkoutrequestid` text DEFAULT NULL,
  `resultcode` text DEFAULT NULL,
  `transactiondate` text DEFAULT NULL,
  `paid` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers `callbacks`
--
DELIMITER $$
CREATE TRIGGER `update_payment_asap` AFTER UPDATE ON `callbacks` FOR EACH ROW BEGIN
    
    IF NEW.paid = 'True' THEN
            UPDATE subscriptions
            SET paid = true, status = 0
            WHERE reference = NEW.transaction_id;
    END IF;
   
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `cat_name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `org_id`, `cat_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 2, 'Category 1', 1, NULL, '2025-05-20 08:21:31', '2023-07-06 06:28:54');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `is_lead` tinyint(1) NOT NULL DEFAULT 0,
  `org_id` int(11) NOT NULL,
  `contact_person_name` varchar(50) NOT NULL,
  `contact_person_phone` varchar(30) NOT NULL,
  `contact_person_email` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) NOT NULL,
  `company_phone` varchar(50) NOT NULL,
  `company_email` varchar(50) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `is_lead`, `org_id`, `contact_person_name`, `contact_person_phone`, `contact_person_email`, `company_name`, `company_phone`, `company_email`, `zip_code`, `city`, `address`, `country_id`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 0, 2, 'Reagan Omondi', '0707866137', 'reagan@gmail.com', 'Tuoshe Cleaners LTD', '075672727', 'tuoshe@gmail.com', '00100', 'Nairobi', 'GPO, Nairobi', 116, 1, '2025-05-20 08:21:31', '2023-05-30 11:41:40'),
(3, 0, 2, 'Jane Chege', '071526662', 'jane@gmail.com', 'Mali Empire', '075522562', 'info@mali.com', '00100', 'Nairobi', 'GPO Nairobi', 116, 1, '2025-05-20 08:21:31', '2023-06-20 06:13:35'),
(7, 0, 2, 'Kena Maina', '0752627332', '', 'Ken Motors', '0756272772', '', '', 'Nairobi', 'Kasarani, Nairobi ', 116, 1, '2025-05-20 08:21:31', '2023-07-14 12:45:39'),
(8, 1, 2, 'Nehemia Odhiambo', '0715626267', '', 'Nehemia Stores', '075622772', 'neh@gmail.com', '00100', 'Nairobi', 'Lornho Hse, F11, Standard Street, Nairobi', 116, 1, '2025-05-20 08:21:31', '2023-08-30 08:28:52'),
(9, 0, 2, 'Andrew Odhiambo', '072778789', '', 'Koyeyo Cyber Complex', '072778789', '', '', 'Siaya', 'Siaya Town', 116, 1, '2025-05-20 08:21:31', '2024-02-29 16:11:49'),
(10, 0, 2, 'Malcom', '0909090909', 'maclom@gmail.com', 'MAPANGA ENTERPRISE', '011111111111', 'magwanga@magwanga.co.ke', '0082', 'KAJIADO', 'KISERIAN KAJIADO', 116, 1, '2025-06-26 09:33:12', '2025-06-26 09:33:12'),
(11, 0, 2, 'Mark Mark', '5454545454', 'markmalaba@gmail.com', 'MALABA CLIENTS', '0700000000', 'malabake@outlook.com', '908', 'Paris', 'saint-denis', 76, 1, '2025-07-09 12:23:37', '2025-07-09 12:23:37'),
(12, 0, 2, 'wawa person', '313131313131', 'wawapereson@gmail.com', 'WAWAWA', '000000002', 'wawa@gmail.com', '789', 'Nairobi', 'kasaraniStadium', 116, 1, '2025-07-15 08:49:55', '2025-07-15 08:49:55');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `color_id` int(11) NOT NULL,
  `color_name` varchar(50) NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `colors`
--

INSERT INTO `colors` (`color_id`, `color_name`, `time_stamp`) VALUES
(1, 'Red', '2020-11-02 12:00:30'),
(3, 'White', '2020-11-02 12:59:01'),
(4, 'Black', '2020-11-02 12:59:05'),
(5, 'Blue', '2020-11-02 12:59:09'),
(6, 'Green', '2020-11-02 12:59:12'),
(7, 'Gold', '2021-01-10 07:16:25'),
(8, 'Silver', '2021-01-10 07:16:25'),
(9, 'Grey', '2021-01-10 07:16:25'),
(10, 'Brown', '2021-01-10 07:16:25');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

CREATE TABLE `company` (
  `id` int(11) NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(200) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `company_code` varchar(20) DEFAULT NULL,
  `subscription_fee` int(11) NOT NULL DEFAULT 300,
  `is_online` tinyint(1) NOT NULL DEFAULT 0,
  `mail_protocol` varchar(30) DEFAULT NULL,
  `smtp_host` varchar(50) DEFAULT NULL,
  `smtp_user` varchar(100) DEFAULT NULL,
  `smtp_crypto` varchar(5) NOT NULL,
  `smtp_port` varchar(5) NOT NULL DEFAULT '587',
  `smtp_pass` text DEFAULT NULL,
  `sms_api_key` text DEFAULT NULL,
  `sms_send_url` text DEFAULT NULL,
  `sms_balance_url` text DEFAULT NULL,
  `sms_email` varchar(50) DEFAULT NULL,
  `sms_sender` varchar(15) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `company_name`, `phone`, `email`, `address`, `narrative`, `date_modified`, `time_stamp`, `company_code`, `subscription_fee`, `is_online`, `mail_protocol`, `smtp_host`, `smtp_user`, `smtp_crypto`, `smtp_port`, `smtp_pass`, `sms_api_key`, `sms_send_url`, `sms_balance_url`, `sms_email`, `sms_sender`) VALUES
(1, 'Invoice SaSa', '0792308224 ', 'noreply@invoicesasa.com', '22139-00100 GPO, Nairobi', '', '2025-05-20 08:21:31', '2022-05-08 08:48:36', 'INVOICESASA', 199, 1, 'smtp', 'mail.invoicesasa.com', 'noreply@invoicesasa.com', 'ssl', '465', 'noreply@invoicesasa.com@12', '75651300BFA14E4EAA01E5776A8521C4', 'https://sms1.jiwanitech.com/api/sendmessages', 'sms1.jiwanitech.com/api/getbalance', 'info@baycomm.com', 'INVOICESASA');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `country_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `country_code` varchar(50) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `phonecode` varchar(10) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`country_id`, `name`, `country_code`, `active`, `narrative`, `phonecode`, `date_modified`, `time_stamp`) VALUES
(1, 'Afghanistan', 'AF', 0, NULL, '93', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(2, 'Åland', 'AX', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(3, 'Albania', 'AL', 0, NULL, '355', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(4, 'Algeria', 'DZ', 0, NULL, '213', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(5, 'American Samoa', 'AS', 0, NULL, '1684', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(6, 'Andorra', 'AD', 0, NULL, '376', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(7, 'Angola', 'AO', 0, NULL, '244', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(8, 'Anguilla', 'AI', 0, NULL, '1264', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(9, 'Antarctica', 'AQ', 0, NULL, '0', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(10, 'Antigua and Barbuda', 'AG', 0, NULL, '1268', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(11, 'Argentina', 'AR', 0, NULL, '54', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(12, 'Armenia', 'AM', 0, NULL, '374', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(13, 'Aruba', 'AW', 0, NULL, '297', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(14, 'Australia', 'AU', 0, NULL, '61', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(15, 'Austria', 'AT', 0, NULL, '43', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(16, 'Azerbaijan', 'AZ', 0, NULL, '994', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(17, 'Bahamas', 'BS', 0, NULL, '1242', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(18, 'Bahrain', 'BH', 0, NULL, '973', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(19, 'Bangladesh', 'BD', 0, NULL, '880', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(20, 'Barbados', 'BB', 0, NULL, '1246', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(21, 'Belarus', 'BY', 0, NULL, '375', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(22, 'Belgium', 'BE', 0, NULL, '32', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(23, 'Belize', 'BZ', 0, NULL, '501', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(24, 'Benin', 'BJ', 0, NULL, '229', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(25, 'Bermuda', 'BM', 0, NULL, '1441', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(26, 'Bhutan', 'BT', 0, NULL, '975', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(27, 'Bolivia', 'BO', 0, NULL, '591', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(28, 'Bonaire', 'BQ', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(29, 'Bosnia and Herzegovina', 'BA', 0, NULL, '387', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(30, 'Botswana', 'BW', 0, NULL, '267', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(31, 'Bouvet Island', 'BV', 0, NULL, '0', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(32, 'Brazil', 'BR', 0, NULL, '55', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(33, 'British Indian Ocean Territory', 'IO', 0, NULL, '246', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(34, 'British Virgin Islands', 'VG', 0, NULL, '1284', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(35, 'Brunei', 'BN', 0, NULL, '673', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(36, 'Bulgaria', 'BG', 0, NULL, '359', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(37, 'Burkina Faso', 'BF', 0, NULL, '226', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(38, 'Burundi', 'BI', 1, NULL, '257', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(39, 'Cambodia', 'KH', 0, NULL, '855', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(40, 'Cameroon', 'CM', 0, NULL, '237', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(41, 'Canada', 'CA', 0, NULL, '1', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(42, 'Cape Verde', 'CV', 0, NULL, '238', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(43, 'Cayman Islands', 'KY', 0, NULL, '1345', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(44, 'Central African Republic', 'CF', 0, NULL, '236', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(45, 'Chad', 'TD', 0, NULL, '235', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(46, 'Chile', 'CL', 0, NULL, '56', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(47, 'China', 'CN', 0, NULL, '86', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(48, 'Christmas Island', 'CX', 0, NULL, '61', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(49, 'Cocos [Keeling] Islands', 'CC', 0, NULL, '672', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(50, 'Colombia', 'CO', 0, NULL, '57', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(51, 'Comoros', 'KM', 0, NULL, '269', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(52, 'Cook Islands', 'CK', 0, NULL, '682', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(53, 'Costa Rica', 'CR', 0, NULL, '506', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(54, 'Croatia', 'HR', 0, NULL, '385', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(55, 'Cuba', 'CU', 0, NULL, '53', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(56, 'Curacao', 'CW', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(57, 'Cyprus', 'CY', 0, NULL, '357', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(58, 'Czech Republic', 'CZ', 0, NULL, '420', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(59, 'Democratic Republic of the Congo', 'CD', 0, NULL, '242', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(60, 'Denmark', 'DK', 0, NULL, '45', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(61, 'Djibouti', 'DJ', 0, NULL, '253', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(62, 'Dominica', 'DM', 0, NULL, '1767', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(63, 'Dominican Republic', 'DO', 0, NULL, '1809', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(64, 'East Timor', 'TL', 0, NULL, '670', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(65, 'Ecuador', 'EC', 0, NULL, '593', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(66, 'Egypt', 'EG', 0, NULL, '20', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(67, 'El Salvador', 'SV', 0, NULL, '503', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(68, 'Equatorial Guinea', 'GQ', 0, NULL, '240', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(69, 'Eritrea', 'ER', 0, NULL, '291', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(70, 'Estonia', 'EE', 0, NULL, '372', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(71, 'Ethiopia', 'ET', 0, NULL, '251', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(72, 'Falkland Islands', 'FK', 0, NULL, '500', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(73, 'Faroe Islands', 'FO', 0, NULL, '298', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(74, 'Fiji', 'FJ', 0, NULL, '679', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(75, 'Finland', 'FI', 0, NULL, '358', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(76, 'France', 'FR', 0, NULL, '33', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(77, 'French Guiana', 'GF', 0, NULL, '594', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(78, 'French Polynesia', 'PF', 0, NULL, '689', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(79, 'French Southern Territories', 'TF', 0, NULL, '0', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(80, 'Gabon', 'GA', 0, NULL, '241', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(81, 'Gambia', 'GM', 0, NULL, '220', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(82, 'Georgia', 'GE', 0, NULL, '995', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(83, 'Germany', 'DE', 0, NULL, '49', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(84, 'Ghana', 'GH', 0, NULL, '233', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(85, 'Gibraltar', 'GI', 0, NULL, '350', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(86, 'Greece', 'GR', 0, NULL, '30', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(87, 'Greenland', 'GL', 0, NULL, '299', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(88, 'Grenada', 'GD', 0, NULL, '1473', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(89, 'Guadeloupe', 'GP', 0, NULL, '590', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(90, 'Guam', 'GU', 0, NULL, '1671', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(91, 'Guatemala', 'GT', 0, NULL, '502', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(92, 'Guernsey', 'GG', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(93, 'Guinea', 'GN', 0, NULL, '224', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(94, 'Guinea-Bissau', 'GW', 0, NULL, '245', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(95, 'Guyana', 'GY', 0, NULL, '592', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(96, 'Haiti', 'HT', 0, NULL, '509', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(97, 'Heard Island and McDonald Islands', 'HM', 0, NULL, '0', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(98, 'Honduras', 'HN', 0, NULL, '504', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(99, 'Hong Kong', 'HK', 0, NULL, '852', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(100, 'Hungary', 'HU', 0, NULL, '36', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(101, 'Iceland', 'IS', 0, NULL, '354', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(102, 'India', 'IN', 0, NULL, '91', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(103, 'Indonesia', 'ID', 0, NULL, '62', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(104, 'Iran', 'IR', 0, NULL, '98', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(105, 'Iraq', 'IQ', 0, NULL, '964', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(106, 'Ireland', 'IE', 0, NULL, '353', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(107, 'Isle of Man', 'IM', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(108, 'Israel', 'IL', 0, NULL, '972', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(109, 'Italy', 'IT', 0, NULL, '39', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(110, 'Ivory Coast', 'CI', 0, NULL, '225', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(111, 'Jamaica', 'JM', 0, NULL, '1876', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(112, 'Japan', 'JP', 0, NULL, '81', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(113, 'Jersey', 'JE', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(114, 'Jordan', 'JO', 0, NULL, '962', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(115, 'Kazakhstan', 'KZ', 0, NULL, '7', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(116, 'Kenya', 'KE', 1, '', '254', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(117, 'Kiribati', 'KI', 0, NULL, '686', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(118, 'Kosovo', 'XK', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(119, 'Kuwait', 'KW', 0, NULL, '965', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(120, 'Kyrgyzstan', 'KG', 0, NULL, '996', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(121, 'Laos', 'LA', 0, NULL, '856', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(122, 'Latvia', 'LV', 0, NULL, '371', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(123, 'Lebanon', 'LB', 0, NULL, '961', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(124, 'Lesotho', 'LS', 0, NULL, '266', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(125, 'Liberia', 'LR', 0, NULL, '231', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(126, 'Libya', 'LY', 0, NULL, '218', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(127, 'Liechtenstein', 'LI', 0, NULL, '423', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(128, 'Lithuania', 'LT', 0, NULL, '370', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(129, 'Luxembourg', 'LU', 0, NULL, '352', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(130, 'Macao', 'MO', 0, NULL, '853', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(131, 'Macedonia', 'MK', 0, NULL, '389', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(132, 'Madagascar', 'MG', 0, NULL, '261', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(133, 'Malawi', 'MW', 0, NULL, '265', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(134, 'Malaysia', 'MY', 0, NULL, '60', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(135, 'Maldives', 'MV', 0, NULL, '960', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(136, 'Mali', 'ML', 0, NULL, '223', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(137, 'Malta', 'MT', 0, NULL, '356', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(138, 'Marshall Islands', 'MH', 0, NULL, '692', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(139, 'Martinique', 'MQ', 0, NULL, '596', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(140, 'Mauritania', 'MR', 0, NULL, '222', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(141, 'Mauritius', 'MU', 0, NULL, '230', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(142, 'Mayotte', 'YT', 0, NULL, '269', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(143, 'Mexico', 'MX', 0, NULL, '52', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(144, 'Micronesia', 'FM', 0, NULL, '691', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(145, 'Moldova', 'MD', 0, NULL, '373', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(146, 'Monaco', 'MC', 0, NULL, '377', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(147, 'Mongolia', 'MN', 0, NULL, '976', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(148, 'Montenegro', 'ME', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(149, 'Montserrat', 'MS', 0, NULL, '1664', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(150, 'Morocco', 'MA', 0, NULL, '212', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(151, 'Mozambique', 'MZ', 0, NULL, '258', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(152, 'Myanmar [Burma]', 'MM', 0, NULL, '95', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(153, 'Namibia', 'NA', 0, NULL, '264', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(154, 'Nauru', 'NR', 0, NULL, '674', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(155, 'Nepal', 'NP', 0, NULL, '977', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(156, 'Netherlands', 'NL', 0, NULL, '31', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(157, 'New Caledonia', 'NC', 0, NULL, '687', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(158, 'New Zealand', 'NZ', 0, NULL, '64', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(159, 'Nicaragua', 'NI', 0, NULL, '505', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(160, 'Niger', 'NE', 0, NULL, '227', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(161, 'Nigeria', 'NG', 0, NULL, '234', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(162, 'Niue', 'NU', 0, NULL, '683', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(163, 'Norfolk Island', 'NF', 0, NULL, '672', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(164, 'North Korea', 'KP', 0, NULL, '850', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(165, 'Northern Mariana Islands', 'MP', 0, NULL, '1670', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(166, 'Norway', 'NO', 0, NULL, '47', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(167, 'Oman', 'OM', 0, NULL, '968', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(168, 'Pakistan', 'PK', 0, NULL, '92', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(169, 'Palau', 'PW', 0, NULL, '680', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(170, 'Palestine', 'PS', 0, NULL, '970', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(171, 'Panama', 'PA', 0, NULL, '507', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(172, 'Papua New Guinea', 'PG', 0, NULL, '675', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(173, 'Paraguay', 'PY', 0, NULL, '595', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(174, 'Peru', 'PE', 0, NULL, '51', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(175, 'Philippines', 'PH', 0, NULL, '63', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(176, 'Pitcairn Islands', 'PN', 0, NULL, '0', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(177, 'Poland', 'PL', 0, NULL, '48', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(178, 'Portugal', 'PT', 0, NULL, '351', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(179, 'Puerto Rico', 'PR', 0, NULL, '1787', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(180, 'Qatar', 'QA', 0, NULL, '974', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(181, 'Republic of the Congo', 'CG', 0, NULL, '242', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(182, 'Réunion', 'RE', 0, NULL, '262', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(183, 'Romania', 'RO', 0, NULL, '40', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(184, 'Russia', 'RU', 0, NULL, '70', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(185, 'Rwanda', 'RW', 1, NULL, '250', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(186, 'Saint Barthélemy', 'BL', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(187, 'Saint Helena', 'SH', 0, NULL, '290', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(188, 'Saint Kitts and Nevis', 'KN', 0, NULL, '1869', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(189, 'Saint Lucia', 'LC', 0, NULL, '1758', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(190, 'Saint Martin', 'MF', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(191, 'Saint Pierre and Miquelon', 'PM', 0, NULL, '508', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(192, 'Saint Vincent and the Grenadines', 'VC', 0, NULL, '1784', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(193, 'Samoa', 'WS', 0, NULL, '684', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(194, 'San Marino', 'SM', 0, NULL, '378', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(195, 'São Tomé and Príncipe', 'ST', 0, NULL, '239', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(196, 'Saudi Arabia', 'SA', 0, NULL, '966', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(197, 'Senegal', 'SN', 0, NULL, '221', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(198, 'Serbia', 'RS', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(199, 'Seychelles', 'SC', 0, NULL, '248', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(200, 'Sierra Leone', 'SL', 0, NULL, '232', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(201, 'Singapore', 'SG', 0, NULL, '65', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(202, 'Sint Maarten', 'SX', 0, NULL, NULL, '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(203, 'Slovakia', 'SK', 0, NULL, '421', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(204, 'Slovenia', 'SI', 0, NULL, '386', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(205, 'Solomon Islands', 'SB', 0, NULL, '677', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(206, 'Somalia', 'SO', 0, NULL, '252', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(207, 'South Africa', 'ZA', 0, NULL, '27', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(208, 'South Georgia and the South Sandwich Islands', 'GS', 0, NULL, '0', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(209, 'South Korea', 'KR', 0, NULL, '82', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(210, 'South Sudan', 'SD', 0, NULL, '249', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(211, 'Spain', 'ES', 0, NULL, '34', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(212, 'Sri Lanka', 'LK', 0, NULL, '94', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(213, 'Sudan', 'SD', 0, NULL, '249', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(214, 'Suriname', 'SR', 0, NULL, '597', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(215, 'Svalbard and Jan Mayen', 'SJ', 0, NULL, '47', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(216, 'Swaziland', 'SZ', 0, NULL, '268', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(217, 'Sweden', 'SE', 0, NULL, '46', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(218, 'Switzerland', 'CH', 0, NULL, '41', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(219, 'Syria', 'SY', 0, NULL, '963', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(220, 'Taiwan', 'TW', 0, NULL, '886', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(221, 'Tajikistan', 'TJ', 0, NULL, '992', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(222, 'Tanzania', 'TZ', 1, NULL, '255', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(223, 'Thailand', 'TH', 0, NULL, '66', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(224, 'Togo', 'TG', 0, NULL, '228', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(225, 'Tokelau', 'TK', 0, NULL, '690', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(226, 'Tonga', 'TO', 0, NULL, '676', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(227, 'Trinidad and Tobago', 'TT', 0, NULL, '1868', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(228, 'Tunisia', 'TN', 0, NULL, '216', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(229, 'Turkey', 'TR', 0, NULL, '90', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(230, 'Turkmenistan', 'TM', 0, NULL, '7370', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(231, 'Turks and Caicos Islands', 'TC', 0, NULL, '1649', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(232, 'Tuvalu', 'TV', 0, NULL, '688', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(233, 'U.S. Minor Outlying Islands', 'UM', 0, NULL, '1', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(234, 'U.S. Virgin Islands', 'VI', 0, NULL, '1340', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(235, 'Uganda', 'UG', 1, NULL, '256', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(236, 'Ukraine', 'UA', 0, NULL, '380', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(237, 'United Arab Emirates', 'AE', 0, NULL, '971', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(238, 'United Kingdom', 'GB', 0, NULL, '44', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(239, 'United States', 'US', 0, NULL, '1', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(240, 'Uruguay', 'UY', 0, NULL, '598', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(241, 'Uzbekistan', 'UZ', 0, NULL, '998', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(242, 'Vanuatu', 'VU', 0, NULL, '678', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(243, 'Vatican City', 'VA', 0, NULL, '39', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(244, 'Venezuela', 'VE', 0, NULL, '58', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(245, 'Vietnam', 'VN', 0, NULL, '84', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(246, 'Wallis and Futuna', 'WF', 0, NULL, '681', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(247, 'Western Sahara', 'EH', 0, NULL, '212', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(248, 'Yemen', 'YE', 0, NULL, '967', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(249, 'Zambia', 'ZM', 0, NULL, '260', '2025-05-20 08:21:31', '2021-11-07 08:34:13'),
(250, 'Zimbabwe', 'ZW', 0, NULL, '263', '2025-05-20 08:21:31', '2021-11-07 08:34:13');

-- --------------------------------------------------------

--
-- Table structure for table `currencies`
--

CREATE TABLE `currencies` (
  `currency_id` int(11) NOT NULL,
  `currency_code` varchar(5) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(256) DEFAULT NULL,
  `exchange_rate` double DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`currency_id`, `currency_code`, `active`, `narrative`, `exchange_rate`, `date_modified`, `time_stamp`) VALUES
(1, 'KES', 1, 'Kenya Shillings', 1, '2025-05-20 08:21:31', '2019-11-18 15:23:44'),
(2, 'GBP', 0, 'United Kingdom Pound', NULL, '2025-05-20 08:21:31', '2019-11-20 05:35:53'),
(3, 'USD', 1, 'United Stated Dollar', NULL, '2025-05-20 08:21:31', '2022-02-03 15:18:30');

-- --------------------------------------------------------

--
-- Table structure for table `db_backups`
--

CREATE TABLE `db_backups` (
  `id` int(11) NOT NULL,
  `backup_name` text NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departmental_heads`
--

CREATE TABLE `departmental_heads` (
  `departmental_head_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `current` tinyint(1) NOT NULL DEFAULT 1,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `departmental_heads`
--

INSERT INTO `departmental_heads` (`departmental_head_id`, `department_id`, `entity_id`, `current`, `from_date`, `to_date`, `date_modified`, `time_stamp`) VALUES
(1, 1, 4, 0, '2020-03-14', '2020-03-16', '2025-05-20 08:21:31', '2020-03-15 05:55:10'),
(2, 1, 61, 1, '2022-03-09', '2022-04-07', '2025-05-20 08:21:31', '2022-03-18 10:41:59');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `station_id` int(11) NOT NULL,
  `department_name` varchar(156) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `org_id`, `station_id`, `department_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 1, 'Default', 1, 'Test test', '2025-05-20 08:21:31', '2020-02-16 07:21:49');

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `designation_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `designation_name` varchar(30) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(100) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`designation_id`, `org_id`, `designation_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(3, 1, 'Administrator', 1, 'Administrator', '2025-05-20 08:21:31', '2021-05-17 05:57:51'),
(4, 1, 'Director', 1, 'Director', '2025-05-20 08:21:31', '2021-05-17 05:58:12'),
(5, 1, 'Manager', 1, 'Manager', '2025-05-20 08:21:31', '2021-05-17 05:58:27'),
(6, 1, 'Clerk', 1, 'Clerk', '2025-05-20 08:21:31', '2021-05-17 05:58:40'),
(7, 1, 'Cashier', 1, 'Cashier', '2025-05-20 08:21:31', '2021-05-17 05:59:03'),
(8, 1, 'Secretary', 1, 'Secretary', '2025-05-20 08:21:31', '2021-05-17 05:59:23'),
(9, 1, 'Teacher', 1, 'Teacher', '2025-05-20 08:21:31', '2021-05-17 06:00:17'),
(10, 1, 'Other', 1, '', '2025-05-20 08:21:31', '2021-05-19 06:12:34');

-- --------------------------------------------------------

--
-- Table structure for table `email_reminder_templates`
--

CREATE TABLE `email_reminder_templates` (
  `id` int(11) NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `org_id` int(11) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `number_of_days` enum('3','7','14','21','30','45','60','90') NOT NULL,
  `before_after` enum('Before','After') NOT NULL,
  `subject` varchar(200) NOT NULL,
  `email_body` varchar(1000) NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `email_reminder_templates`
--

INSERT INTO `email_reminder_templates` (`id`, `reference`, `org_id`, `active`, `number_of_days`, `before_after`, `subject`, `email_body`, `time_stamp`) VALUES
(3, 'H8UCDV1ZRHYFBHY', 2, 1, '3', 'Before', 'Upcoming payment reminder - [bill_no]', '<p>Dear [client_name],&nbsp;<br><br>Hope you are doing well. This is just a friendly reminder that payment of <strong>[bill_amount]</strong> for your unpaid invoice <strong>[bill_no]</strong> is due on <strong>[due_date]</strong>.<br><br>Please feel free to contact me if you have any questions about the invoice, or if you’d like to arrange your payment.<br><br>Regards,&nbsp;<br>[my_business_name],&nbsp;<br>[my_fname]</p>', '2023-08-09 06:25:28');

-- --------------------------------------------------------

--
-- Table structure for table `entitys`
--

CREATE TABLE `entitys` (
  `entity_id` int(11) NOT NULL,
  `pin` int(11) DEFAULT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `sub_department_id` int(11) DEFAULT 0,
  `activation_code` text DEFAULT NULL,
  `entity_name` varchar(50) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `firstname` varchar(255) NOT NULL,
  `secondname` varchar(50) NOT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `id_passport` varchar(20) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `status_id` int(11) DEFAULT NULL,
  `system_role` int(11) NOT NULL,
  `super_user` tinyint(1) NOT NULL DEFAULT 0,
  `profile_picture` varchar(256) NOT NULL DEFAULT 'user.jpg',
  `entity_address` varchar(100) DEFAULT NULL,
  `loyalty_points` int(11) NOT NULL DEFAULT 0,
  `credit_limit` double DEFAULT NULL,
  `nationality` varchar(30) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `kra_pin` varchar(20) DEFAULT NULL,
  `default_payment_mode` enum('Card','MPesa') NOT NULL DEFAULT 'MPesa',
  `payment_phone` varchar(14) DEFAULT NULL,
  `card_number` int(11) DEFAULT NULL,
  `card_expiry` varchar(7) DEFAULT NULL,
  `card_cvv` int(11) DEFAULT NULL,
  `contact_person_name1` varchar(50) DEFAULT NULL,
  `contact_person_phone1` varchar(50) DEFAULT NULL,
  `contact_person_email1` varchar(50) DEFAULT NULL,
  `contact_person_name2` varchar(50) DEFAULT NULL,
  `contact_person_address1` varchar(100) DEFAULT NULL,
  `contact_person_phone2` varchar(50) DEFAULT NULL,
  `contact_person_email2` varchar(50) DEFAULT NULL,
  `contact_person_address2` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `entitys`
--

INSERT INTO `entitys` (`entity_id`, `pin`, `org_id`, `sub_department_id`, `activation_code`, `entity_name`, `password`, `email`, `firstname`, `secondname`, `lastname`, `phone`, `gender`, `dob`, `id_passport`, `active`, `status_id`, `system_role`, `super_user`, `profile_picture`, `entity_address`, `loyalty_points`, `credit_limit`, `nationality`, `occupation`, `country_id`, `currency_id`, `kra_pin`, `default_payment_mode`, `payment_phone`, `card_number`, `card_expiry`, `card_cvv`, `contact_person_name1`, `contact_person_phone1`, `contact_person_email1`, `contact_person_name2`, `contact_person_address1`, `contact_person_phone2`, `contact_person_email2`, `contact_person_address2`, `date_modified`, `time_stamp`) VALUES
(1, NULL, 2, 0, 'XWZBUSDDGCLSDBHWSDBY3XYJZDYYDBV6ZBBGJAX7NYSLJ1GGYY', 'User', '$2y$10$UCoxpZ3eCvs1a7R7cV0eWeB9Fj4K.gpyTRYujypogwSeNiciNJwGW', 'admin@admin.com', 'Admin', '', 'Admin', '0707866136', '', NULL, NULL, 1, 1, 1, 0, 'user.jpg', 'Nairobi', 0, NULL, NULL, '', 116, NULL, NULL, 'MPesa', '0707866136', 0, '10/23', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-20 08:57:14', '2023-07-06 06:24:41'),
(4, NULL, 5, 0, '$2y$10$ksjI1/FKgr5dNC.Fzsp/x.akt27cZtB52HC81DK.XafN2sgNqrz0y', 'User', '$2y$10$3pSjWMoon2hKP1j0Rf7X8uCNZs9hr3/j./SQrrcETQdG8lMxwbnJG', 'info@iosoftsolutions.co.ke', 'iO', 'Soft', '', '0748238288', '', '2023-02-27', NULL, 1, 1, 1, 0, 'user.jpg', 'Nairobi', 0, NULL, NULL, 'Career Lady', 116, NULL, NULL, 'MPesa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-20 08:21:31', '2023-07-09 18:29:18'),
(5, NULL, 6, 0, '$2y$10$e7uxVKWFIl75A4uVbTHc.u.ZqJTanY6a2y/7M6lRhODewCv2C6zw2', 'User', '$2y$10$eJ29oL0cSg62DHrCcWmfvegDvu.CD0pKk090BbqhZbenB9LC9Kfjq', 'reagan@iosftsolutions.co.ke', 'iOSoft', 'Solutions', '', '0739698964', NULL, NULL, NULL, 1, 0, 1, 0, 'user.jpg', NULL, 0, NULL, NULL, NULL, 116, NULL, NULL, 'MPesa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-05-20 08:21:31', '2023-10-29 20:24:14'),
(6, NULL, 7, 0, '$2y$10$u.QG.73xtcEdSpHJDVkjs.qdFvucff.m7EurAtmh2awQ.m93RdNMS', 'User', '$2y$10$L4g7URE322q1lVYlxSyiOeYoM2qjauaS.e7T0a7.5adIAiPAaRoIm', 'njungenyoro@gmail.com', 'Lincoln', 'Nyoro', 'Njunge', '0742142430', NULL, NULL, NULL, 1, 0, 1, 0, 'user.jpg', NULL, 0, NULL, NULL, NULL, 116, NULL, NULL, 'MPesa', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-06-17 08:53:39', '2025-06-17 08:53:39');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `expense_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL DEFAULT 0,
  `vote_head_id` int(11) DEFAULT NULL,
  `vote_head_code` varchar(20) DEFAULT NULL,
  `entity_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `status_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `expense_amount` decimal(10,2) NOT NULL,
  `expense_balance` double DEFAULT 0,
  `paid_to` varchar(50) DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `expense_date` date NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expense_types`
--

CREATE TABLE `expense_types` (
  `expense_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `expense_type_name` varchar(30) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fiscal_years`
--

CREATE TABLE `fiscal_years` (
  `fiscal_year_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `fiscal_year_name` varchar(30) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `fiscal_years`
--

INSERT INTO `fiscal_years` (`fiscal_year_id`, `org_id`, `fiscal_year_name`, `start_date`, `end_date`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, '2023', '2023-01-01', '2023-12-31', 0, '', '2025-05-20 08:21:31', '2022-04-07 10:58:20'),
(4, 1, '2020', '2020-01-01', '2020-12-31', 0, '', '2025-05-20 08:21:31', '2020-05-19 12:46:08'),
(6, 1, '2021', '2021-01-01', '2021-12-31', 0, '', '2025-05-20 08:21:31', '2021-03-24 12:36:28'),
(7, 1, '2022', '2022-01-01', '2022-12-31', 1, '', '2025-05-20 08:21:31', '2021-05-05 08:20:15');

-- --------------------------------------------------------

--
-- Table structure for table `follow_ups`
--

CREATE TABLE `follow_ups` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `followup_date` date NOT NULL,
  `narrative` varchar(300) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `follow_ups`
--

INSERT INTO `follow_ups` (`id`, `org_id`, `user_id`, `client_id`, `followup_date`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 2, 1, 8, '2023-09-13', 'We need to talk soon', '2025-05-20 08:21:31', '2023-08-31 03:37:40'),
(3, 2, 1, 1, '2023-09-02', 'vfdvfdfv', '2025-05-20 08:21:31', '2023-08-31 04:52:58');

-- --------------------------------------------------------

--
-- Table structure for table `incomes`
--

CREATE TABLE `incomes` (
  `income_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `account_id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `income_amount` double NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `status_id` int(11) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `income_date` date DEFAULT NULL,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income_payments`
--

CREATE TABLE `income_payments` (
  `income_payment_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `entity_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `subaccount_type_id` int(11) NOT NULL,
  `income_id` int(11) NOT NULL,
  `payment_amount` double NOT NULL,
  `reference` varchar(30) NOT NULL,
  `bill_no` varchar(30) DEFAULT NULL,
  `paid_by` varchar(50) DEFAULT NULL,
  `is_paid` tinyint(1) DEFAULT 0,
  `payment_date` date NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_templates`
--

CREATE TABLE `invoice_templates` (
  `id` int(11) NOT NULL,
  `template_name` varchar(100) NOT NULL,
  `template_image` varchar(100) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_templates`
--

INSERT INTO `invoice_templates` (`id`, `template_name`, `template_image`, `time_stamp`) VALUES
(1, 'Default Template', 'default_template.png', '2023-07-23 09:57:01'),
(2, 'Template One', 'template_one.png', '2023-07-23 09:57:01'),
(3, 'Template Two', 'template_two.png', '2023-07-23 09:57:01'),
(4, 'Template Three', 'template_three.png', '2023-07-23 09:57:01'),
(5, 'Template Four', 'template_four.png', '2023-07-23 09:57:01'),
(6, 'Template Five', 'template_five.png', '2023-07-23 09:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `category_id` text DEFAULT NULL,
  `unit_id` int(11) DEFAULT NULL,
  `tax_type_id` int(11) NOT NULL DEFAULT 2,
  `color_id` int(11) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `buying_price` decimal(10,2) NOT NULL,
  `marked_price` double NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `image` varchar(200) NOT NULL DEFAULT 'default.png',
  `narrative` text DEFAULT NULL,
  `available_qty` double DEFAULT 0,
  `reorder_level` int(11) NOT NULL DEFAULT 1,
  `qty_predefined` tinyint(1) NOT NULL DEFAULT 1,
  `barcode` varchar(256) NOT NULL,
  `hscode` varchar(50) DEFAULT NULL,
  `serial_number` varchar(20) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `reference` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `org_id`, `category_id`, `unit_id`, `tax_type_id`, `color_id`, `item_name`, `buying_price`, `marked_price`, `selling_price`, `image`, `narrative`, `available_qty`, `reorder_level`, `qty_predefined`, `barcode`, `hscode`, `serial_number`, `active`, `reference`, `date_modified`, `time_stamp`) VALUES
(1, 2, '1', 1, 2, NULL, 'Cigma UK Generator', '66000.00', 0, '59051.00', 'item3.jpeg', '', 12, 1, 1, '2dcj732872ou7d2', '', '', 1, NULL, '2025-05-20 08:58:19', '2023-07-06 06:31:46'),
(2, 2, '1', 1, 2, NULL, 'Transport', '0.00', 0, '4500.00', 'default.png', '', 189, 1, 1, 'BAL0282', '', '', 1, NULL, '2025-05-20 08:21:31', '2023-07-06 06:32:35'),
(3, 2, '', 0, 2, NULL, 'Fashion men trouser', '0.00', 0, '2400.00', 'JiPOS_Logo.png', '', -5, 1, 1, '20230711071910', '', '', 1, NULL, '2025-05-20 08:21:31', '2023-07-11 05:19:10'),
(4, 2, NULL, 1, 2, NULL, 'Bananas', '10.00', 0, '30.00', 'default.png', 'This is a banana fruit', 150, 5, 1, '20230718102403_2', NULL, '', 1, NULL, '2025-05-20 08:21:31', '2023-07-18 08:24:03'),
(5, 2, NULL, 1, 2, NULL, 'Milk 500ml', '50.00', 0, '60.00', 'default.png', 'This is the normal milk we buy', 50, 5, 1, '20230718102403_3', NULL, '', 1, NULL, '2025-05-20 08:21:31', '2023-07-18 08:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `items_store`
--

CREATE TABLE `items_store` (
  `item_store_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `store_id` int(11) NOT NULL DEFAULT 1,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `buying_price` decimal(10,2) NOT NULL,
  `marked_price` double NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `availability` tinyint(1) NOT NULL DEFAULT 1,
  `available_qty` int(11) DEFAULT 0,
  `reorder_level` int(11) NOT NULL DEFAULT 1,
  `barcode` varchar(256) DEFAULT NULL,
  `item_status_id` int(11) DEFAULT 2,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `item_status`
--

CREATE TABLE `item_status` (
  `item_status_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `item_status_name` varchar(50) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(10) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `item_status`
--

INSERT INTO `item_status` (`item_status_id`, `org_id`, `item_status_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Purchase Return', 1, NULL, '2025-05-20 08:21:31', '2022-06-22 19:26:46'),
(2, 1, 'Sale Return', 1, NULL, '2025-05-20 08:21:31', '2022-06-22 19:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `mpesa_callbacks`
--

CREATE TABLE `mpesa_callbacks` (
  `mpesa_callback_id` int(11) NOT NULL,
  `callback_data` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mpesa_payments`
--

CREATE TABLE `mpesa_payments` (
  `mpesa_payment_id` int(11) NOT NULL,
  `MerchantRequestID` varchar(50) DEFAULT NULL,
  `PhoneNumber` varchar(20) DEFAULT NULL,
  `TransID` varchar(40) DEFAULT NULL,
  `TransactionDate` varchar(40) DEFAULT NULL,
  `Amount` int(11) DEFAULT NULL,
  `BusinessShortCode` varchar(15) DEFAULT NULL,
  `BillRefNumber` varchar(40) DEFAULT NULL,
  `InvoiceNumber` varchar(40) DEFAULT NULL,
  `ThirdPartyTransID` varchar(40) DEFAULT NULL,
  `MpesaReceiptNumber` varchar(20) DEFAULT NULL,
  `CheckoutRequestID` varchar(60) DEFAULT NULL,
  `MiddleName` varchar(60) DEFAULT NULL,
  `ResultCode` varchar(60) DEFAULT NULL,
  `Balance` double DEFAULT NULL,
  `ResultDesc` text DEFAULT NULL,
  `Org_id` varchar(200) DEFAULT NULL,
  `payment_status` enum('Paid','Unpaid') NOT NULL DEFAULT 'Unpaid',
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mpesa_payments`
--

INSERT INTO `mpesa_payments` (`mpesa_payment_id`, `MerchantRequestID`, `PhoneNumber`, `TransID`, `TransactionDate`, `Amount`, `BusinessShortCode`, `BillRefNumber`, `InvoiceNumber`, `ThirdPartyTransID`, `MpesaReceiptNumber`, `CheckoutRequestID`, `MiddleName`, `ResultCode`, `Balance`, `ResultDesc`, `Org_id`, `payment_status`, `date_modified`, `time_stamp`) VALUES
(1, '14200-7475072-1', '254711232913', NULL, '20210115102614', 10000, '522123', NULL, NULL, 'J25T15K4G9', 'PAF7N03UAL', 'ws_CO_15012021102521104732', NULL, '0', NULL, 'The service request is processed successfully', NULL, 'Unpaid', '2025-05-20 08:21:31', '2022-04-26 08:54:20'),
(2, '29984-906700-1', '254707363851', NULL, '20210115110306', 2420, '522123', NULL, NULL, 'J26T164YMQ', 'PAF6N1K03O', 'ws_CO_15012021110541439385', NULL, '0', NULL, 'The service request is processed successfully', NULL, 'Paid', '2025-05-20 08:21:31', '2022-04-26 08:54:20'),
(3, NULL, NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Unpaid', '2025-05-20 08:21:31', '2022-12-09 08:57:47'),
(4, '53284-79671090-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022143935998705030613', NULL, '2001', NULL, 'The initiator information is invalid.', NULL, 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 11:39:43'),
(11, '8501-82300920-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022153731983705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', '9', 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:37:34'),
(10, '2338-81167354-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022152447662705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', '9', 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:24:49'),
(9, '6097-81121041-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022151945294705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', NULL, 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:19:47'),
(8, '115208-79739204-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022150204284705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', NULL, 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:02:06'),
(12, '59554-81127680-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022154213103705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', '5', 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:42:15'),
(13, '6088-81195829-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022154507434705030613', NULL, '8006', NULL, 'The security credential is locked.', '5', 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:45:15'),
(14, '8505-82332220-1', '254705030613', NULL, '20221214154723', 1, '208004', NULL, NULL, NULL, 'QLE05WKLJS', 'ws_CO_14122022154714244705030613', NULL, '0', NULL, 'The service request is processed successfully.', '5', 'Unpaid', '2025-05-20 08:21:31', '2022-12-14 12:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `transaction_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `currency_id` int(11) NOT NULL DEFAULT 1,
  `bill_no` varchar(50) NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `lpo_number` varchar(50) DEFAULT NULL,
  `order_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `recurrent_frequency` enum('Monthly','Annually') DEFAULT NULL,
  `recurrent_day` int(11) DEFAULT NULL,
  `recurrent_month` int(11) DEFAULT NULL,
  `due_days` int(11) DEFAULT 0,
  `sub_total` double NOT NULL DEFAULT 0,
  `order_balance` double NOT NULL DEFAULT 0,
  `tax_amount` double NOT NULL DEFAULT 0,
  `discount_amount` int(11) NOT NULL,
  `discount_type` enum('flat','percent') NOT NULL DEFAULT 'flat',
  `discount_field` double NOT NULL DEFAULT 0,
  `narrative` varchar(300) DEFAULT NULL,
  `recurrent_origin` varchar(50) DEFAULT NULL,
  `enable_tax_information` tinyint(1) NOT NULL DEFAULT 1,
  `checked_today` varchar(50) NOT NULL DEFAULT 'NILL',
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `transaction_type_id`, `org_id`, `user_id`, `client_id`, `supplier_id`, `status_id`, `currency_id`, `bill_no`, `reference`, `lpo_number`, `order_date`, `due_date`, `recurrent_frequency`, `recurrent_day`, `recurrent_month`, `due_days`, `sub_total`, `order_balance`, `tax_amount`, `discount_amount`, `discount_type`, `discount_field`, `narrative`, `recurrent_origin`, `enable_tax_information`, `checked_today`, `time_stamp`, `date_modified`) VALUES
(1, 1, 2, 1, 1, 0, 1, 1, 'JIP2307018', NULL, '', '2023-07-20', '2023-07-20', NULL, NULL, NULL, NULL, 12000, 0, 0, 0, 'flat', 0, '', NULL, 1, '20230813', '2023-07-20 10:55:47', '2025-05-20 08:21:31'),
(3, 2, 2, 1, 3, 0, 3, 1, 'JIP2307020', NULL, '', '2023-07-21', '2023-07-21', NULL, NULL, NULL, NULL, 3000, 3000, 0, 0, 'flat', 0, '', NULL, 1, '20230813', '2023-07-21 04:11:51', '2025-05-20 08:21:31'),
(8, 12, 2, 1, 3, 0, 2, 1, 'JIP2308025', NULL, NULL, '2023-08-13', NULL, 'Monthly', 13, NULL, 5, 300, 300, 0, 0, 'flat', 0, '', NULL, 1, '20230813', '2023-08-13 00:16:26', '2025-05-20 08:21:31'),
(9, 11, 2, 1, 3, 0, 2, 1, 'JIP2308026', NULL, NULL, '2023-08-13', '2023-08-18', NULL, NULL, NULL, 0, 300, 300, 0, 0, 'flat', 0, '', NULL, 1, '20230813', '2023-08-13 00:18:52', '2025-05-20 08:21:31'),
(10, 10, 2, 1, 8, 0, 3, 1, 'JIP2308027', NULL, NULL, '2023-08-31', '2023-08-31', NULL, NULL, NULL, 0, 37400, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2023-08-31 04:42:39', '2025-05-20 08:21:31'),
(11, 2, 2, 1, 7, 0, 3, 1, 'JIP2402028', NULL, '', '2024-02-09', '2024-02-09', NULL, NULL, NULL, 0, 30, 30, 4.8, 0, 'flat', 0, '', NULL, 1, 'NILL', '2024-02-09 15:27:07', '2025-05-20 08:21:31'),
(12, 11, 2, 1, 9, 0, 2, 1, 'UNQ2402029', NULL, '', '0000-00-00', '2024-02-29', NULL, NULL, NULL, 0, 63551, 73000, 9448.16, 0, 'flat', 0, '', NULL, 1, 'NILL', '2024-02-29 16:17:12', '2025-05-20 08:21:31'),
(13, 1, 2, 1, 9, 0, 1, 1, 'UNQ2402030', NULL, '', '2024-02-29', '2024-02-29', NULL, NULL, NULL, 0, 63551, -9448.160000000003, 9448.16, 0, 'flat', 0, '', NULL, 1, 'NILL', '2024-02-29 19:13:55', '2025-05-20 08:21:31'),
(14, 1, 2, 1, 1, 0, 1, 1, 'UNQ2505031', NULL, '', '2025-05-20', '2025-05-20', NULL, NULL, NULL, 0, 59051, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-05-20 08:58:19', '2025-05-20 08:58:19'),
(15, 1, 2, 1, 1, 0, 1, 1, 'UNQ2506032', NULL, '', '2025-06-23', '2025-06-23', NULL, NULL, NULL, 0, 2000, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-06-23 08:21:59', '2025-06-23 08:21:59'),
(16, 1, 2, 1, 8, 0, 1, 1, 'UNQ2506033', NULL, '', '2025-06-23', '2025-06-23', NULL, NULL, NULL, 0, 5000, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-06-23 09:40:52', '2025-06-23 09:40:53'),
(17, 1, 2, 1, 1, 0, 1, 1, 'UNQ2506034', NULL, '', '2025-06-26', '2025-06-26', NULL, NULL, NULL, 0, 1500, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-06-26 08:50:54', '2025-06-26 08:50:54'),
(18, 1, 2, 1, 10, 0, 1, 1, 'UNQ2506035', NULL, '', '2025-06-26', '2025-06-26', NULL, NULL, NULL, 0, 45000, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-06-26 09:36:16', '2025-06-26 09:36:16'),
(19, 2, 2, 1, 10, 0, 3, 1, 'UNQ2506036', NULL, '', '2025-06-26', '2025-06-26', NULL, NULL, NULL, 0, 30998, 30998, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-06-27 06:31:58', '2025-06-27 06:31:58'),
(20, 2, 2, 1, 1, 0, 3, 1, 'UNQ2506037', NULL, '', '2025-06-27', '2025-06-27', NULL, NULL, NULL, 0, 11000, 50000, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-06-27 07:28:13', '2025-06-27 08:04:08'),
(21, 1, 2, 1, 11, 0, 1, 1, 'UNQ2507336', NULL, '', '2025-07-09', '2025-07-09', NULL, NULL, NULL, 0, 9500, 0, 720, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-07-09 12:25:43', '2025-07-09 12:25:43'),
(22, 1, 2, 1, 12, 0, 1, 1, 'UNQ2507812', NULL, '', '2025-07-15', '2025-07-15', NULL, NULL, NULL, 0, 1680, 0, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-07-15 08:50:12', '2025-07-15 08:53:39'),
(23, 2, 2, 1, 12, 0, 3, 1, 'UNQ2507716', NULL, '', '2025-07-14', '2025-07-14', NULL, NULL, NULL, 0, 3500, 1750, 0, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-07-15 12:21:17', '2025-07-15 12:23:38'),
(24, 2, 2, 1, 1, 0, 3, 1, 'UNQ2507525', NULL, '', '2025-07-14', '2025-07-14', NULL, NULL, NULL, 0, 140, 69.4, 22.4, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-07-15 12:33:18', '2025-07-15 12:34:15'),
(25, 2, 2, 1, 1, 0, 3, 1, 'UNQ2507272', NULL, '', '2025-07-14', '2025-07-14', NULL, NULL, NULL, 0, 140, 87.4, 22.4, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-07-15 12:36:04', '2025-07-15 12:38:24'),
(26, 2, 2, 1, 0, 1, 3, 1, 'UNQ2507618', NULL, '', '2025-07-13', '2025-07-13', NULL, NULL, NULL, 0, 670, 670, 19.2, 0, 'flat', 0, '', NULL, 1, 'NILL', '2025-07-15 12:57:23', '2025-07-15 12:57:23'),
(27, 2, 2, 1, 0, 3, 2, 1, 'UNQ2507484', NULL, '', '2025-07-06', '2025-07-06', NULL, NULL, NULL, 0, 3050, 0, 392, 0, 'flat', 0, 'this is a note', NULL, 1, 'NILL', '2025-07-15 14:34:11', '2025-07-16 08:34:52');

--
-- Triggers `orders`
--
DELIMITER $$
CREATE TRIGGER `orders_autoincrement` AFTER INSERT ON `orders` FOR EACH ROW UPDATE orgs SET orders_autoincrement = orders_autoincrement + 1 WHERE org_id = NEW.org_id
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `transaction_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `qty` double NOT NULL DEFAULT 1,
  `tax_type_id` int(11) NOT NULL,
  `tax_amount` double NOT NULL DEFAULT 0,
  `buying_price` double NOT NULL DEFAULT 0,
  `unit_price` double NOT NULL,
  `total_amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `transaction_type_id`, `org_id`, `order_id`, `item_name`, `description`, `qty`, `tax_type_id`, `tax_amount`, `buying_price`, `unit_price`, `total_amount`) VALUES
(1, 1, 2, 15, 'Cigma UK Generator', NULL, 1, 2, 0, 0, 2000, 2000),
(2, 1, 2, 16, 'EGGS', NULL, 1, 2, 0, 0, 5000, 5000),
(3, 1, 2, 17, 'socks', NULL, 1, 2, 0, 0, 1500, 1500),
(4, 1, 2, 18, 'samsung ', NULL, 1, 2, 0, 0, 45000, 45000),
(5, 1, 2, 21, 'SUPALOAF', 'brown', 1, 1, 720, 0, 4500, 5220),
(6, 1, 2, 21, 'COOKING GAS', 'total 13kg', 1, 2, 0, 0, 5000, 5000),
(8, 1, 2, 22, 'mango', 'ripe', 1, 2, 0, 0, 120, 120),
(9, 1, 2, 22, 'waru', 'brown', 1, 2, 0, 0, 1560, 1560),
(11, 2, 2, 23, 'school bag', 'black', 1, 2, 0, 0, 3500, 3500),
(12, 1, 2, 24, 'pencils', 'bic', 1, 1, 22.4, 0, 140, 162.4),
(13, 1, 2, 25, 'pencils', 'hb', 1, 1, 22.4, 0, 140, 162.4),
(14, 2, 2, 26, 'pencils ', 'hb', 1, 1, 19.2, 0, 120, 139.2),
(15, 2, 2, 26, 'textbooks', 'CRE', 1, 2, 0, 0, 550, 550),
(20, 2, 2, 27, 'Avocado and Beans', 'ripe green', 1, 1, 392, 0, 2450, 2842),
(21, 2, 2, 27, 'Carrots', 'ripe orange', 2, 2, 0, 0, 300, 600);

-- --------------------------------------------------------

--
-- Table structure for table `order_items_old`
--

CREATE TABLE `order_items_old` (
  `order_item_id` int(11) NOT NULL,
  `transaction_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `qty` double NOT NULL DEFAULT 1,
  `tax_type_id` int(11) NOT NULL,
  `tax_amount` double NOT NULL DEFAULT 0,
  `buying_price` double NOT NULL DEFAULT 0,
  `unit_price` double NOT NULL,
  `total_amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items_old`
--

INSERT INTO `order_items_old` (`order_item_id`, `transaction_type_id`, `org_id`, `order_id`, `item_id`, `qty`, `tax_type_id`, `tax_amount`, `buying_price`, `unit_price`, `total_amount`) VALUES
(1, 11, 2, 1, 3, 5, 2, 0, 0, 2400, 12000),
(3, 2, 2, 3, 4, 100, 2, 0, 10, 30, 3000),
(13, 11, 2, 8, 2, 10, 2, 0, 15, 30, 300),
(14, 11, 2, 9, 2, 10, 2, 0, 15, 30, 300),
(15, 10, 2, 10, 1, 1, 2, 0, 30000, 35000, 35000),
(16, 10, 2, 10, 3, 1, 2, 0, 0, 2400, 2400),
(17, 2, 2, 11, 2, 1, 1, 4.8, 15, 30, 34.8),
(20, 11, 2, 12, 1, 1, 1, 9448.16, 66000, 59051, 68499.16),
(21, 11, 2, 12, 2, 1, 2, 0, 0, 4500, 4500),
(22, 11, 2, 13, 1, 1, 1, 9448.16, 66000, 59051, 68499.16),
(23, 11, 2, 13, 2, 1, 2, 0, 0, 4500, 4500),
(24, 11, 2, 14, 1, 1, 2, 0, 66000, 59051, 59051);

--
-- Triggers `order_items_old`
--
DELIMITER $$
CREATE TRIGGER `restore_items_count` AFTER DELETE ON `order_items_old` FOR EACH ROW BEGIN
        
        DECLARE qty_predefined integer;

        SELECT items.qty_predefined INTO qty_predefined FROM items WHERE items.item_id = OLD.item_id;    

        IF qty_predefined = 1 THEN

            IF OLD.transaction_type_id IN (1,11) THEN
            
            UPDATE items SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id;
            
            ELSEIF OLD.transaction_type_id IN (2) THEN
                            
            UPDATE items SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id;
                    
            END IF;
        END IF;

    END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_items_qty` AFTER INSERT ON `order_items_old` FOR EACH ROW BEGIN
    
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
   
  END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

CREATE TABLE `order_payments` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `reference` varchar(30) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_mode_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `other_reference` varchar(20) DEFAULT NULL,
  `payment_amount` double NOT NULL,
  `paid_by` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`id`, `org_id`, `reference`, `order_id`, `payment_mode_id`, `user_id`, `payment_date`, `due_date`, `other_reference`, `payment_amount`, `paid_by`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 2, '', 1, 4, 1, '2023-07-20', '2023-07-20', NULL, 10000, NULL, 'Direct sale', '2025-05-20 08:21:31', '2023-07-20 10:55:47'),
(2, 2, '', 1, 6, 1, '2023-07-20', '2023-07-20', NULL, 2000, NULL, 'Direct sale', '2025-05-20 08:21:31', '2023-07-20 10:55:47'),
(3, 2, 'hiasudc', 2, 5, 1, '2023-08-04', '0000-00-00', NULL, 2000, '', '', '2025-05-20 08:21:31', '2023-08-04 10:38:17'),
(5, 2, 'NA', 13, 8, 1, '2024-02-29', '2024-02-29', NULL, 72999.16, NULL, 'Direct sale', '2025-05-20 08:21:31', '2024-02-29 19:13:55'),
(6, 2, 'dsafaa', 14, 4, 1, '2025-05-20', '2025-05-20', NULL, 59051, NULL, 'Direct sale', '2025-05-20 08:58:19', '2025-05-20 08:58:19'),
(7, 2, '', 15, 6, 1, '2025-06-23', '2025-06-23', NULL, 2000, NULL, 'Direct sale', '2025-06-23 08:21:59', '2025-06-23 08:21:59'),
(8, 2, '', 16, 6, 1, '2025-06-23', '2025-06-23', NULL, 5000, NULL, 'Direct sale', '2025-06-23 09:40:52', '2025-06-23 09:40:52'),
(9, 2, '', 17, 6, 1, '2025-06-26', '2025-06-26', NULL, 1500, NULL, 'Direct sale', '2025-06-26 08:50:54', '2025-06-26 08:50:54'),
(10, 2, '', 18, 6, 1, '2025-06-26', '2025-06-26', NULL, 45000, NULL, 'Direct sale', '2025-06-26 09:36:16', '2025-06-26 09:36:16'),
(11, 2, '', 21, 6, 1, '2025-07-09', '2025-07-09', NULL, 10220, NULL, 'Direct sale', '2025-07-09 12:25:43', '2025-07-09 12:25:43'),
(12, 2, '', 22, 8, 1, '2025-07-15', '2025-07-15', NULL, 120, NULL, 'Direct sale', '2025-07-15 08:50:12', '2025-07-15 08:50:12'),
(13, 2, 'N/A', 22, 6, 1, '2025-07-15', '2025-07-15', NULL, 1560, 'wawa person', 'fully paid sale ', '2025-07-15 08:53:39', '2025-07-15 08:53:39'),
(14, 2, 'N/A', 23, 5, 1, '2025-07-15', '2025-07-15', NULL, 1750, 'wawa person', 'half paid', '2025-07-15 12:23:38', '2025-07-15 12:23:38'),
(15, 2, 'N/A', 24, 6, 1, '2025-07-15', '2025-07-15', NULL, 93, 'wawa person', 'not fully paid', '2025-07-15 12:34:15', '2025-07-15 12:34:15'),
(16, 2, '', 25, 6, 1, '2025-07-15', '2025-07-14', NULL, 75, '', 'not yet', '2025-07-15 12:38:24', '2025-07-15 12:38:24'),
(17, 2, 'N/A', 27, 6, 1, '2025-07-15', '2025-07-14', NULL, 3442, 'msee wa algiers', 'fully paid', '2025-07-15 14:36:07', '2025-07-15 14:36:07');

--
-- Triggers `order_payments`
--
DELIMITER $$
CREATE TRIGGER `add_order_balance_trigger` AFTER DELETE ON `order_payments` FOR EACH ROW BEGIN        
        UPDATE orders SET order_balance = (order_balance + OLD.payment_amount) WHERE order_id = OLD.order_id;
    END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `reduce_order_balance_trigger` AFTER INSERT ON `order_payments` FOR EACH ROW BEGIN        
        UPDATE orders SET order_balance = (order_balance - NEW.payment_amount) WHERE order_id = NEW.order_id;
    END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `orgs`
--

CREATE TABLE `orgs` (
  `org_id` int(11) NOT NULL,
  `parent_org` int(11) DEFAULT NULL,
  `org_name` varchar(100) NOT NULL,
  `org_initial` varchar(20) NOT NULL DEFAULT 'INV',
  `address` varchar(156) DEFAULT NULL,
  `box_number` varchar(150) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `currency_id` int(11) NOT NULL DEFAULT 1,
  `country_id` int(11) NOT NULL DEFAULT 1,
  `is_property` tinyint(1) NOT NULL DEFAULT 0,
  `pos_mode` int(11) NOT NULL DEFAULT 1,
  `default_sp` varchar(10) DEFAULT 'no',
  `mpesa_details` varchar(100) DEFAULT NULL,
  `organization_type` enum('Retail','Restaurant','Other') NOT NULL DEFAULT 'Other',
  `commission_rate` double NOT NULL DEFAULT 0,
  `kra_pin` varchar(20) DEFAULT NULL,
  `vat_no` varchar(20) DEFAULT NULL,
  `shift_start` time DEFAULT NULL,
  `shift_end` time DEFAULT NULL,
  `print_option` enum('Captain Only','Receipt Only','Both') NOT NULL DEFAULT 'Both',
  `shift_lock` tinyint(1) NOT NULL DEFAULT 0,
  `table_option` enum('Restricted','Open') NOT NULL DEFAULT 'Open',
  `default_store` enum('user_org','system_store') NOT NULL DEFAULT 'system_store',
  `logo` varchar(160) NOT NULL DEFAULT 'POS-JiPOS-logo.png',
  `show_logo` tinyint(1) NOT NULL DEFAULT 1,
  `website_url` varchar(200) DEFAULT NULL,
  `show_name` tinyint(1) NOT NULL DEFAULT 1,
  `item_image` varchar(160) NOT NULL DEFAULT 'default.png',
  `default_invoice_template` int(11) NOT NULL DEFAULT 1,
  `invoice_template_color` varchar(100) NOT NULL DEFAULT '#452B90',
  `text_color` varchar(30) DEFAULT '#222B40',
  `show_tax_information` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `orders_autoincrement` int(11) NOT NULL DEFAULT 0,
  `defaults_ready` tinyint(1) NOT NULL DEFAULT 0,
  `invoice_reminders` tinyint(1) NOT NULL DEFAULT 0,
  `receipt_disclaimer` varchar(500) DEFAULT NULL,
  `invoice_disclaimer` varchar(500) DEFAULT NULL,
  `quote_disclaimer` varchar(500) DEFAULT NULL,
  `purchase_disclaimer` varchar(700) DEFAULT NULL,
  `thermal_receipt_font` varchar(5) DEFAULT '.9rem',
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orgs`
--

INSERT INTO `orgs` (`org_id`, `parent_org`, `org_name`, `org_initial`, `address`, `box_number`, `email`, `phone`, `active`, `currency_id`, `country_id`, `is_property`, `pos_mode`, `default_sp`, `mpesa_details`, `organization_type`, `commission_rate`, `kra_pin`, `vat_no`, `shift_start`, `shift_end`, `print_option`, `shift_lock`, `table_option`, `default_store`, `logo`, `show_logo`, `website_url`, `show_name`, `item_image`, `default_invoice_template`, `invoice_template_color`, `text_color`, `show_tax_information`, `narrative`, `orders_autoincrement`, `defaults_ready`, `invoice_reminders`, `receipt_disclaimer`, `invoice_disclaimer`, `quote_disclaimer`, `purchase_disclaimer`, `thermal_receipt_font`, `date_modified`, `time_stamp`) VALUES
(1, NULL, 'Invoice SASA', 'INV', 'GPO Nairobi', 'P.O. Box-010-22139,', 'info@invoicesasa.com', '0748238288', 1, 1, 119, 0, 0, NULL, 'NA', 'Restaurant', 15, 'PIW8299JWI', 'NA', '08:00:00', '23:03:00', 'Receipt Only', 0, 'Open', 'system_store', 'JiPOS_Logo.png', 1, NULL, 1, 'default.png', 1, '#452B90', '#222B40', 1, '', 0, 0, 0, NULL, NULL, NULL, NULL, '.9rem', '2025-05-20 08:21:31', '0000-00-00 00:00:00'),
(2, NULL, 'UNIQUE IMPEX SOLUTIONS', 'UNQ', 'Industrial Area, Nairobi', 'P.O. Box 1234-00212', 'info@uniqueimpex.co.ke', '0739698964', 1, 1, 116, 0, 1, 'no', '', 'Other', 0, '', '_', NULL, NULL, 'Both', 0, 'Open', 'system_store', 'Screenshot_from_2024-02-29_19-27-31-removebg-preview.png', 1, '', 1, 'default.png', 6, '#f5f6fa', '#666666', 0, NULL, 44, 1, 0, '', '', '', '', '.9rem', '2025-07-15 14:34:11', '2023-07-06 06:24:41'),
(5, NULL, 'Beryl Homes', 'BH', 'Nairobi', 'P.O.Box 00100-92728', 'reagan.nyumbani@gmail.com', '0710422499', 1, 1, 116, 0, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 0, 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, NULL, 1, 'default.png', 1, '#452B90', '#222B40', 0, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, '.9rem', '2025-05-20 08:21:31', '2023-07-09 18:29:18'),
(6, NULL, 'James HDW', 'INV', '', '', 'jameshdw@gmail.com', '0756337377', 1, 1, 116, 0, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 0, 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, NULL, 1, 'default.png', 1, '#452B90', '#222B40', 1, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, '.9rem', '2025-05-20 08:21:31', '2023-10-29 20:24:14'),
(7, NULL, 'BIZNA', 'BZN', 'KIKUYU', '00902-964', 'vlildusty@gmail.com', '0795892787', 1, 1, 116, 0, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 0, 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, NULL, 1, 'default.png', 1, '#452B90', '#222B40', 1, NULL, 0, 0, 0, NULL, NULL, NULL, NULL, '.9rem', '2025-06-17 08:53:39', '2025-06-17 08:53:39');

-- --------------------------------------------------------

--
-- Table structure for table `package_types`
--

CREATE TABLE `package_types` (
  `package_type_id` int(11) NOT NULL,
  `package_type_name` varchar(50) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `expense_id` int(11) NOT NULL,
  `subaccount_type_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `payment_amount` double NOT NULL,
  `payment_date` date NOT NULL,
  `check_no` varchar(20) NOT NULL,
  `created_by` int(11) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(50) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_modes`
--

CREATE TABLE `payment_modes` (
  `payment_mode_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `payment_mode_name` varchar(100) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payment_modes`
--

INSERT INTO `payment_modes` (`payment_mode_id`, `org_id`, `payment_mode_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Bank', 1, NULL, '2025-05-20 08:21:31', '2020-02-16 14:34:19'),
(2, 1, 'Cash', 1, NULL, '2025-05-20 08:21:31', '2020-02-16 14:34:19'),
(3, 1, 'MPesa', 1, NULL, '2025-05-20 08:21:31', '2020-02-16 14:34:19'),
(4, 2, 'Bank', 1, NULL, '2025-05-20 08:21:31', '2023-07-04 03:19:18'),
(5, 2, 'Paypal', 1, NULL, '2025-05-20 08:21:31', '2023-07-04 03:19:26'),
(6, 2, 'Cash', 1, NULL, '2025-05-20 08:21:31', '2023-07-04 03:19:37'),
(7, 2, 'Master Card', 1, NULL, '2025-05-20 08:21:31', '2023-07-04 03:20:03'),
(8, 2, 'M-PESA', 1, NULL, '2025-05-20 08:21:31', '2023-07-04 03:20:10');

-- --------------------------------------------------------

--
-- Table structure for table `petty_cash`
--

CREATE TABLE `petty_cash` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `entity_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `pettycash_amount` decimal(10,2) DEFAULT NULL,
  `pettycash_date` date DEFAULT NULL,
  `status_id` int(11) NOT NULL,
  `paid_by` int(11) DEFAULT NULL,
  `reference` varchar(100) NOT NULL,
  `narrative` varchar(200) DEFAULT NULL,
  `date_modified` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `approvedby_one` int(11) DEFAULT NULL,
  `approvedby_two` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `loan_disbursed_by_id` text DEFAULT NULL,
  `interest_method` varchar(50) DEFAULT NULL,
  `interest_rate` decimal(10,2) DEFAULT NULL,
  `interest_period` enum('day','week','month','year') DEFAULT NULL,
  `loan_duration` int(11) DEFAULT NULL,
  `default_loan_duration` int(11) DEFAULT NULL,
  `default_loan_duration_type` enum('day','week','month','year') DEFAULT NULL,
  `repayment_cycle` enum('daily','weekly','monthly','bi_monthly','quarterly','semi_annually','annually') DEFAULT NULL,
  `loan_fees_schedule` enum('dont_include','distribute_fees_evenly','charge_fees_on_released_date','charge_fees_on_first_payment','charge_fees_on_last_payment') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `product_name`, `loan_disbursed_by_id`, `interest_method`, `interest_rate`, `interest_period`, `loan_duration`, `default_loan_duration`, `default_loan_duration_type`, `repayment_cycle`, `loan_fees_schedule`) VALUES
(1, 1, 'Normal', NULL, 'reducing_balance', '12.00', 'year', 48, 48, 'month', 'monthly', 'distribute_fees_evenly'),
(2, NULL, 'Instant', NULL, 'flat_rate', '4.00', 'year', 7, 7, 'day', 'weekly', 'distribute_fees_evenly');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `role_name` varchar(255) NOT NULL,
  `permission` text NOT NULL,
  `narrative` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `org_id`, `role_name`, `permission`, `narrative`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Administrator', '[\"dashboard_view\",\"general_add\",\"general_edit\",\"general_delete\",\"general_view\",\"roles_add\",\"roles_edit\",\"roles_delete\",\"roles_view\",\"backup_add\",\"backup_download\",\"backup_delete\",\"backup_view\",\"purchase_add\",\"purchase_edit\",\"purchase_view\",\"purchase_delete\",\"purchase_payment\",\"salesgeneral_view\",\"sale_add\",\"sale_edit\",\"sale_view\",\"sale_delete\",\"sale_payment\",\"void_sale\",\"sale_complementary\",\"returns_add\",\"returns_edit\",\"returns_view\",\"returns_delete\",\"general_product_view\",\"item_add\",\"item_edit\",\"item_view\",\"item_delete\",\"item_breakdown\",\"item_request_approve\",\"item_request_add\",\"item_request_edit\",\"item_request_view\",\"item_request_delete\",\"stock_add\",\"stock_edit\",\"stock_view\",\"stock_delete\",\"stock_reconciliation\",\"stock_move\",\"room_add\",\"room_edit\",\"room_view\",\"room_delete\",\"room_configs\",\"bookings_add\",\"bookings_edit\",\"bookings_delete\",\"bookings_view\",\"payroll_add\",\"payroll_edit\",\"payroll_view\",\"payroll_delete\",\"sms_add\",\"sms_edit\",\"sms_view\",\"sms_delete\",\"pettycash_approval\",\"pettycash_allocation\",\"pettycash_add\",\"pettycash_edit\",\"pettycash_view\",\"pettycash_delete\",\"budget_add\",\"budget_edit\",\"budget_view\",\"budget_delete\",\"expense_add\",\"expense_edit\",\"expense_view\",\"expense_delete\",\"income_add\",\"income_edit\",\"income_view\",\"income_delete\",\"journalentry_add\",\"acconfigs_add\",\"acconfigs_edit\",\"acconfigs_view\",\"acconfigs_delete\",\"accountreports_view\",\"org_add\",\"org_edit\",\"org_view\",\"org_delete\",\"users_add\",\"users_edit\",\"users_delete\",\"users_view\",\"staff_add\",\"staff_edit\",\"staff_delete\",\"staff_view\",\"customer_add\",\"customer_edit\",\"customer_delete\",\"customer_view\",\"supplier_add\",\"supplier_edit\",\"supplier_delete\",\"supplier_view\",\"reports_view\",\"debtmanagement_view\"]', '', 1, '2020-10-12 12:22:37', '2020-10-12 12:22:37');

-- --------------------------------------------------------

--
-- Table structure for table `sms`
--

CREATE TABLE `sms` (
  `sms_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `entity_id` int(11) DEFAULT NULL,
  `template_id` int(11) NOT NULL,
  `table_id` int(11) NOT NULL,
  `table_name` varchar(30) NOT NULL,
  `code` varchar(30) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text DEFAULT NULL,
  `sent` tinyint(1) NOT NULL DEFAULT 0,
  `narrative` varchar(20) DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms`
--

INSERT INTO `sms` (`sms_id`, `org_id`, `entity_id`, `template_id`, `table_id`, `table_name`, `code`, `phone`, `message`, `sent`, `narrative`, `time_stamp`) VALUES
(1, 1, 1, 1, 10, 'orders', 'J06T9MGWV7', '073536738', 'J06T9MGWV7. Order amount 50000, balance 0', 0, 'sale', '2022-10-06 12:16:21'),
(2, 1, 1, 1, 11, 'orders', 'J06T10AWL6', '0705030613', 'J06T10AWL6. Order amount 50000, balance 49998', 0, 'sale', '2022-10-06 12:17:45'),
(3, 1, 1, 1, 12, 'orders', 'J06T110YS5', '074365636', 'J06T110YS5. Order amount 50000, balance 49996', 0, 'sale', '2022-10-06 12:18:34'),
(4, 1, 1, 1, 14, 'orders', 'J07T133K4A', '073536738', 'J07T133K4A. Order amount 116000, balance -884000', 0, 'sale', '2022-10-07 11:08:09'),
(5, 1, 1, 1, 19, 'orders', 'J10T185UER', '074365636', 'J10T185UER. Order amount 50000, balance -20000', 0, 'sale', '2022-10-10 06:00:29'),
(6, 1, 1, 1, 20, 'orders', 'J10T19N2Y6', '0705030613', 'J10T19N2Y6. Order amount 50000, balance 50000', 0, 'sale', '2022-10-10 06:14:40'),
(7, 1, 1, 1, 21, 'orders', 'J10T20WLUD', '073536738', 'J10T20WLUD. Order amount 34535, balance 34535', 0, 'sale', '2022-10-10 06:49:46'),
(8, 1, 1, 1, 22, 'orders', 'J10T21YR8J', '074365636', 'J10T21YR8J. Order amount 166000, balance 166000', 0, 'sale', '2022-10-10 07:54:14'),
(9, 1, 1, 1, 23, 'orders', 'J10T225NJ3', '0705030613', 'J10T225NJ3. Order amount 80000, balance 80000', 0, 'sale', '2022-10-10 08:42:31'),
(10, 1, 1, 1, 24, 'orders', 'J19T23GX4H', '074365636', 'J19T23GX4H. Order amount 30000, balance 30000', 0, 'sale', '2022-10-19 06:32:55'),
(11, 1, 1, 1, 25, 'orders', 'J19T24VYGS', '074365636', 'J19T24VYGS. Order amount 116000, balance 116000', 0, 'sale', '2022-10-19 06:33:31'),
(12, 1, 1, 1, 26, 'orders', 'J19T256FJY', '074365636', 'J19T256FJY. Order amount 50000, balance 50000', 0, 'sale', '2022-10-19 08:46:50'),
(13, 1, 1, 1, 27, 'orders', 'J21TPBLJ02', '074365636', 'J21TPBLJ02. Order amount 50000, balance 50000', 0, 'sale', '2022-10-21 07:28:21'),
(14, 1, 1, 1, 29, 'orders', 'J21T719KUV', '074365636', 'J21T719KUV. Order amount 50000, balance 50000', 0, 'sale', '2022-10-21 07:37:17'),
(15, 1, 1, 1, 31, 'orders', 'J21T30EGMJ', '074365636', 'J21T30EGMJ. Order amount 116000, balance 116000', 0, 'sale', '2022-10-21 07:40:23'),
(16, 1, 1, 1, 32, 'orders', 'J21TQ48Y0B', '074365636', 'J21TQ48Y0B. Order amount 166000, balance 166000', 0, 'sale', '2022-10-21 08:55:44'),
(17, 1, 1, 1, 33, 'orders', 'J21T3239L7', '073536738', 'J21T3239L7. Order amount 50000, balance 50000', 0, 'sale', '2022-10-21 08:59:14'),
(18, 1, 1, 1, 34, 'orders', 'J21T333FW9', '074365636', 'J21T333FW9. Order amount 116000, balance 116000', 0, 'sale', '2022-10-21 09:00:16'),
(19, 1, 1, 1, 35, 'orders', 'J21T34B36T', '074365636', 'J21T34B36T. Order amount 50000, balance 50000', 0, 'sale', '2022-10-21 09:00:45'),
(20, 1, 1, 1, 36, 'orders', 'J21TBZWV4C', '073536738', 'J21TBZWV4C. Order amount 146000, balance 146000', 0, 'sale', '2022-10-21 09:09:15'),
(21, 1, 1, 1, 37, 'orders', 'J21T36D23G', '073536738', 'J21T36D23G. Order amount 50000, balance 50000', 0, 'sale', '2022-10-21 09:42:58'),
(22, 1, 1, 1, 38, 'orders', 'J21T3768EH', '074365636', 'J21T3768EH. Order amount 50000, balance 50000', 0, 'sale', '2022-10-21 12:11:06'),
(23, 1, 1, 1, 39, 'orders', 'J21T38D82W', '073536738', 'J21T38D82W. Order amount 262000, balance 262000', 0, 'sale', '2022-10-21 13:54:52'),
(24, 1, 1, 1, 40, 'orders', 'J24T396WCV', '074365636', 'J24T396WCV. Order amount 50000, balance 50000', 0, 'sale', '2022-10-24 06:03:08'),
(25, 1, 1, 1, 41, 'orders', 'J24T40AS5W', '073536738', 'J24T40AS5W. Order amount 50000, balance 50000', 0, 'sale', '2022-10-24 06:25:43'),
(26, 1, 1, 1, 42, 'orders', 'J24TVFCGSB', '0705030613', 'J24TVFCGSB. Order amount 166000, balance 166000', 0, 'sale', '2022-10-24 06:30:13'),
(27, 1, 1, 1, 43, 'orders', 'J24T426CN4', '074365636', 'J24T426CN4. Order amount 30000, balance 30000', 0, 'sale', '2022-10-24 06:32:30'),
(28, 1, 1, 1, 44, 'orders', 'J24T4308NU', '073536738', 'J24T4308NU. Order amount 50000, balance 50000', 0, 'sale', '2022-10-24 07:07:05'),
(29, 1, 1, 1, 45, 'orders', 'J24T44TSQ8', '073536738', 'J24T44TSQ8. Order amount 116000, balance 116000', 0, 'sale', '2022-10-24 07:07:27'),
(30, 1, 1, 1, 0, 'orders', 'J23T454Z7V', '073536738', 'J23T454Z7V. Order amount 50000, balance 50000', 0, 'sale', '2022-11-23 08:44:22'),
(31, 1, 1, 1, 51, 'orders', 'J23T46K532', '073536738', 'J23T46K532. Order amount 116000, balance 116000', 0, 'sale', '2022-11-23 08:51:23'),
(32, 2, 4, 1, 29, 'orders', 'J24T25MKD7', '0705030613', 'J24T25MKD7. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 09:53:23'),
(33, 2, 4, 1, 30, 'orders', 'J24T29PZH3', '0705030613', 'J24T29PZH3. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 09:53:43'),
(34, 2, 4, 1, 31, 'orders', 'J24T30AVMF', '0705030613', 'J24T30AVMF. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 09:54:40'),
(35, 2, 4, 1, 41, 'orders', 'J24TJM1BPE', '0705030613', 'J24TJM1BPE. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:17:58'),
(36, 2, 4, 1, 42, 'orders', 'J24T414LQG', '0705030613', 'J24T414LQG. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:18:00'),
(37, 2, 4, 1, 43, 'orders', 'J24T42Z4MG', '0705030613', 'J24T42Z4MG. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:18:00'),
(38, 2, 4, 1, 44, 'orders', 'J24T439PS3', '0705030613', 'J24T439PS3. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:18:01'),
(39, 2, 4, 1, 45, 'orders', 'J24T448GXU', '0705030613', 'J24T448GXU. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:18:02'),
(40, 2, 4, 1, 46, 'orders', 'J24T45SPGU', '0705030613', 'J24T45SPGU. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:18:02'),
(41, 2, 4, 1, 47, 'orders', 'J24T468OIJ', '75684584', 'J24T468OIJ. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:22:44'),
(42, 2, 4, 1, 48, 'orders', 'J24T47FS5K', '75684584', 'J24T47FS5K. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:22:47'),
(43, 2, 4, 1, 49, 'orders', 'J24T48XUY5', '75684584', 'J24T48XUY5. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:22:47'),
(44, 2, 4, 1, 50, 'orders', 'J24T49R3B2', '75684584', 'J24T49R3B2. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:22:50'),
(45, 2, 4, 1, 51, 'orders', 'J24T50S7TK', '0705030613', 'J24T50S7TK. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:26:45'),
(46, 2, 4, 1, 52, 'orders', 'J24T51GW0L', '0705030613', 'J24T51GW0L. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:27:42'),
(47, 2, 4, 1, 53, 'orders', 'J24T524IKG', '0705030613', 'J24T524IKG. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:28:18'),
(48, 2, 4, 1, 54, 'orders', 'J24T530EZA', '0705030613', 'J24T530EZA. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:29:19'),
(49, 2, 4, 1, 55, 'orders', 'J24T54E0F1', '0705030613', 'J24T54E0F1. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:29:34'),
(50, 2, 4, 1, 56, 'orders', 'J24T550KUD', '0705030613', 'J24T550KUD. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:29:52'),
(51, 2, 4, 1, 57, 'orders', 'J24T56B0ZU', '0705030613', 'J24T56B0ZU. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:30:08'),
(52, 2, 4, 1, 58, 'orders', 'J24T57W7B9', '0705030613', 'J24T57W7B9. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:30:36'),
(53, 2, 4, 1, 60, 'orders', 'J24TJ91MT2', '0705030613', 'J24TJ91MT2. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:37:55'),
(54, 2, 4, 1, 61, 'orders', 'J24TA125NZ', '0705030613', 'J24TA125NZ. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:39:50'),
(55, 2, 4, 1, 62, 'orders', 'J24T613D5K', '0705030613', 'J24T613D5K. Order amount 3000, balance 3000', 0, 'sale', '2022-11-24 10:41:42'),
(56, 2, 4, 1, 63, 'orders', 'J24T62YQGW', '0705030613', 'J24T62YQGW. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:47:30'),
(57, 2, 4, 1, 64, 'orders', 'J24T636M54', '0705030613', 'J24T636M54. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:47:32'),
(58, 2, 4, 1, 65, 'orders', 'J24T64YGPC', '0705030613', 'J24T64YGPC. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:47:32'),
(59, 2, 4, 1, 66, 'orders', 'J24T657TZL', '0705030613', 'J24T657TZL. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:47:33'),
(60, 2, 4, 1, 67, 'orders', 'J24T66E1QG', '0705030613', 'J24T66E1QG. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:47:33'),
(61, 2, 4, 1, 68, 'orders', 'J24T67YV5N', '0705030613', 'J24T67YV5N. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:47:33'),
(62, 2, 4, 1, 69, 'orders', 'J24T68CHFM', '0705030613', 'J24T68CHFM. Order amount 20000, balance 20000', 0, 'sale', '2022-11-24 10:48:09'),
(63, 1, 1, 1, 71, 'orders', 'J25T63DIL2', '75684584', 'J25T63DIL2. Order amount 100000, balance 100000', 0, 'sale', '2022-11-25 05:58:03'),
(64, 1, 1, 1, 72, 'orders', 'J25T71J6KE', '007657345745', 'J25T71J6KE. Order amount 100000, balance 100000', 0, 'sale', '2022-11-25 10:51:54'),
(65, 1, 1, 1, 73, 'orders', 'J02T72MBVX', '007657345745', 'J02T72MBVX. Order amount 250000, balance 250000', 0, 'sale', '2022-12-02 08:21:44'),
(66, 1, 1, 1, 74, 'orders', 'J02T73F47C', '75684584', 'J02T73F47C. Order amount 250000, balance 250000', 0, 'sale', '2022-12-02 08:23:40'),
(67, 1, 1, 1, 75, 'orders', 'Sem/74/02/', '007657345745', 'Sem/74/02/. Order amount 12000, balance 12000', 0, 'sale', '2022-12-02 08:47:22'),
(68, 1, 1, 1, 76, 'orders', 'Sem/75/02/', '75684584', 'Sem/75/02/. Order amount 12000, balance 12000', 0, 'sale', '2022-12-02 08:51:09'),
(69, 1, 1, 1, 77, 'orders', 'Sem/76/02/2022', '007657345745', 'Sem/76/02/2022. Order amount 0, balance 0', 0, 'sale', '2022-12-02 08:55:24'),
(70, 1, 1, 1, 78, 'orders', 'SEM/22/02/77', '75684584', 'SEM/22/02/77. Order amount 12000, balance 12000', 0, 'sale', '2022-12-02 09:00:10'),
(71, 1, 1, 1, 79, 'orders', 'SEM/22/02/79', '007657345745', 'SEM/22/02/79. Order amount 250000, balance 250000', 0, 'sale', '2022-12-02 09:02:16'),
(72, 9, 13, 1, 81, 'orders', 't1@/22/12/79', '0705040325', 't1@/22/12/79. Order amount 10000, balance 10000', 0, 'sale', '2022-12-12 13:46:01'),
(73, 9, 13, 1, 82, 'orders', 't1@/22/12/81', '0705040325', 't1@/22/12/81. Order amount 10000, balance 10000', 0, 'sale', '2022-12-12 13:46:42'),
(74, 9, 13, 1, 83, 'orders', 't1@/22/12/82', '0705040325', 't1@/22/12/82. Order amount 10000, balance 10000', 0, 'sale', '2022-12-12 13:50:41');

--
-- Triggers `sms`
--
DELIMITER $$
CREATE TRIGGER `credit_update_trigger` AFTER UPDATE ON `sms` FOR EACH ROW BEGIN
        IF NEW.sent = 1 THEN
    UPDATE
        sms_credit
    SET
        credit_balance = (credit_balance - 2),
        credit_consumed = (credit_consumed + 2)
    WHERE
        id = 1;
    END IF;
    
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `sms_credit`
--

CREATE TABLE `sms_credit` (
  `id` int(11) NOT NULL,
  `credit_balance` decimal(18,2) NOT NULL,
  `credit_consumed` decimal(18,2) NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms_credit`
--

INSERT INTO `sms_credit` (`id`, `credit_balance`, `credit_consumed`, `time_stamp`) VALUES
(1, '860.00', '518.00', '2021-05-31 05:50:19');

-- --------------------------------------------------------

--
-- Table structure for table `sms_in`
--

CREATE TABLE `sms_in` (
  `id` int(11) NOT NULL,
  `shift_id` int(11) NOT NULL DEFAULT 0,
  `sms_text` varchar(1600) DEFAULT NULL,
  `sender_number` varchar(50) DEFAULT NULL,
  `sent_dt` datetime DEFAULT NULL,
  `dated` date DEFAULT NULL,
  `used` int(11) NOT NULL DEFAULT 0,
  `amount` double NOT NULL DEFAULT 0,
  `exactime` varchar(100) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `cashier` varchar(100) DEFAULT NULL,
  `auto_sms` int(11) NOT NULL DEFAULT 0,
  `order_id` int(11) DEFAULT NULL,
  `balance` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sms_templates`
--

CREATE TABLE `sms_templates` (
  `template_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `template_name` text NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sms_templates`
--

INSERT INTO `sms_templates` (`template_id`, `org_id`, `template_name`, `active`, `narrative`, `time_stamp`) VALUES
(1, 1, 'Fee Payment', 1, 'For fee payment and balances', '2021-04-20 04:55:45'),
(4, 1, 'Password Reset', 1, 'For password reset', '2021-06-03 12:43:42');

-- --------------------------------------------------------

--
-- Table structure for table `stations`
--

CREATE TABLE `stations` (
  `station_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `category_id` int(11) NOT NULL DEFAULT 1,
  `station_name` varchar(156) NOT NULL,
  `active` int(11) NOT NULL,
  `narrative` varchar(256) DEFAULT NULL,
  `latitude` varchar(20) DEFAULT NULL,
  `longitude` varchar(20) DEFAULT NULL,
  `primary_phone` varchar(50) DEFAULT NULL,
  `secondary_phone` varchar(100) DEFAULT NULL,
  `other_phone` varchar(100) DEFAULT NULL,
  `primary_email` varchar(100) DEFAULT NULL,
  `secondary_email` varchar(100) DEFAULT NULL,
  `other_email` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `stations`
--

INSERT INTO `stations` (`station_id`, `org_id`, `category_id`, `station_name`, `active`, `narrative`, `latitude`, `longitude`, `primary_phone`, `secondary_phone`, `other_phone`, `primary_email`, `secondary_email`, `other_email`, `date_modified`, `time_stamp`) VALUES
(1, 1, 2, 'Nairobi Station', 0, 'Test', '', '', '+254790490000', '', '', 'onjulajared@gmail.com', 'onjulajared@gmail.com', 'onjulajared@gmail.com', '2025-05-20 08:21:31', '2020-02-16 05:49:28'),
(2, 1, 3, 'Mombasa Main Branch', 0, '', '', '', '07888858585', '25478888888', '', 'mombasa@mail.com', '', '', '2025-05-20 08:21:31', '2022-02-03 15:04:36'),
(3, 1, 8, 'Main Store A', 0, '', '', '', 'Main Store A', '07883838383', '', 'mainstore@mail.com', '', '', '2025-05-20 08:21:31', '2022-02-03 15:05:41');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `status_id` int(11) NOT NULL,
  `status_name` varchar(50) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`status_id`, `status_name`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 'Paid', 1, '2025-05-20 08:21:32', '2020-04-02 12:21:26'),
(2, 'Approved', 1, '2025-05-20 08:21:32', '2020-04-02 12:21:26'),
(3, 'Pending', 1, '2025-05-20 08:21:32', '2020-04-02 12:21:26'),
(4, 'Cancelled', 1, '2025-05-20 08:21:32', '2020-04-03 05:30:41'),
(5, 'Suspended', 1, '2025-05-20 08:21:32', '2020-04-05 14:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `subaccount_types`
--

CREATE TABLE `subaccount_types` (
  `subaccount_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `account_type_id` int(11) NOT NULL,
  `subaccount_type_code` varchar(20) DEFAULT NULL,
  `subaccount_type_name` varchar(30) NOT NULL,
  `is_paymentmode` tinyint(1) NOT NULL DEFAULT 0,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `subaccount_types`
--

INSERT INTO `subaccount_types` (`subaccount_type_id`, `org_id`, `account_type_id`, `subaccount_type_code`, `subaccount_type_name`, `is_paymentmode`, `narrative`, `time_stamp`) VALUES
(1, 1, 1, 'BA001', 'Bank', 1, '', '2021-03-22 07:32:53'),
(2, 1, 1, 'CA001', 'Cash', 1, '', '2021-03-22 07:32:53'),
(3, 1, 1, 'MP001', 'M-Pesa', 1, '', '2021-03-22 07:32:53'),
(5, 1, 3, 'SA001', 'Supplier Account', 0, 'General Supplier Account', '2021-04-02 05:32:24'),
(6, 1, 3, 'PURCHASES', 'Purchases', 0, 'Purchase Account Type', '2021-04-02 05:32:59'),
(16, 1, 3, 'GE', 'General Expenses', 0, 'General Expenses category', '2021-04-22 21:00:29'),
(17, 1, 4, 'RG001', 'Revenue generators', 0, 'General revenue generating channels', '2021-04-22 21:05:54'),
(21, 1, 4, 'UN001', 'Unallocated', 0, 'Unallocated funds', '2021-05-09 07:22:52'),
(22, 1, 3, 'DISC_001', 'Discount', 0, 'Discounts', '2021-05-18 12:55:04'),
(27, 1, 4, 'SALES', 'Sales', 0, 'Sales Account Type', '2022-03-22 20:20:35'),
(28, 1, 1, 'GA', 'General Assets', 0, 'Other Asset Accounts', '2022-03-23 11:44:39'),
(30, 1, 5, 'GL', 'General Liabilities', 0, 'General Liabilities\r\n', '2022-03-23 11:51:16'),
(31, 1, 3, 'TAXES', 'Taxes', 0, '', '2022-03-23 11:54:29'),
(32, 1, 3, 'PAYROLL', 'Payroll', 0, '', '2022-04-07 10:31:01'),
(33, 1, 1, 'TESTASTP', 'Test Asset Subtype', 0, '', '2022-06-09 13:36:49');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL,
  `org_id` varchar(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `start` varchar(200) NOT NULL,
  `expiry` varchar(200) NOT NULL,
  `plan` varchar(30) DEFAULT NULL,
  `reference` varchar(200) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `paid` tinyint(1) NOT NULL DEFAULT 0,
  `merchantrequestid` text DEFAULT NULL,
  `checkoutrequestid` text DEFAULT NULL,
  `responsecode` varchar(50) DEFAULT NULL,
  `api_response_message` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `card_number` varchar(20) DEFAULT NULL,
  `card_expiry` varchar(10) DEFAULT NULL,
  `card_cvv` varchar(10) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `org_id`, `amount`, `start`, `expiry`, `plan`, `reference`, `status`, `paid`, `merchantrequestid`, `checkoutrequestid`, `responsecode`, `api_response_message`, `phone`, `card_number`, `card_expiry`, `card_cvv`, `time_stamp`) VALUES
(4, '2', '5', '2023-07-11 05:58:24', '2025-08-05 22:24:14', '30', 'SQUJSZUYBW', 2, 1, '85861-147623024-1', 'ws_CO_11072023065825784707866136', '0', 'Success. Request accepted for processing', NULL, NULL, NULL, NULL, '2023-07-11 03:58:24'),
(5, '5', '5', '2023-07-11 05:58:24', '2025-08-05 22:24:14', '30', 'SQUJSZUYBW', 2, 1, '85861-147623024-1', 'ws_CO_11072023065825784707866136', '0', 'Success. Request accepted for processing', NULL, NULL, NULL, NULL, '2023-07-11 03:58:24'),
(6, '6', '0', '2023-10-29 10:24:14pm', '2025-08-05 22:24:14', NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-10-29 20:24:14'),
(7, '7', '0', '2025-06-17 10:53:39am', '2025-06-24 10:53:39', NULL, NULL, 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-06-17 08:53:39');

-- --------------------------------------------------------

--
-- Table structure for table `sub_departments`
--

CREATE TABLE `sub_departments` (
  `sub_department_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `department_id` int(11) NOT NULL DEFAULT 1,
  `sub_department_name` varchar(156) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(256) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sub_departments`
--

INSERT INTO `sub_departments` (`sub_department_id`, `org_id`, `department_id`, `sub_department_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 1, 'Default', 1, 'NA', '2025-05-20 08:21:32', '2020-02-16 10:24:06');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `supplier_id` int(11) NOT NULL,
  `is_lead` tinyint(1) NOT NULL DEFAULT 0,
  `org_id` int(11) NOT NULL,
  `contact_person_name` varchar(50) NOT NULL,
  `contact_person_phone` varchar(30) NOT NULL,
  `contact_person_email` varchar(50) DEFAULT NULL,
  `company_name` varchar(150) NOT NULL,
  `company_phone` varchar(50) NOT NULL,
  `company_email` varchar(50) DEFAULT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `address` varchar(150) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`supplier_id`, `is_lead`, `org_id`, `contact_person_name`, `contact_person_phone`, `contact_person_email`, `company_name`, `company_phone`, `company_email`, `zip_code`, `city`, `address`, `country_id`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 0, 2, 'Maliq wa Mali', '07010101011', 'MaliqwaMali@outlook.com', 'MALIS suppliers', '070101010111', 'MALISsuppliers@gmail.com', '003', 'Machakos', 'MuthaigaSquire', 116, 1, '2025-07-15 10:28:34', '2025-07-15 10:28:34'),
(3, 0, 2, 'joy wa MOMBASA', '0711111111', 'magoowanga@maga.co.ke', 'MOMBASA SUPPLIERS', '4040404040', 'MOMBASASUPPLIERS@gmail.com', '786', 'Mombasa', 'Bamburi Mombasa', 116, 1, '2025-07-15 14:18:15', '2025-07-15 14:18:15'),
(4, 0, 2, 'msee wa algiers', '6474647368', 'mseewaalgiers@gmail.com', 'ALG SUPPLIERS', '907563578', 'algeriasuppliers@gmail.com', '888', 'ALGIERS', 'ALGIERSCAPITAL', 4, 1, '2025-07-15 14:26:16', '2025-07-15 14:26:16');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_follow_ups`
--

CREATE TABLE `supplier_follow_ups` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `followup_date` date NOT NULL,
  `narrative` varchar(300) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `support`
--

CREATE TABLE `support` (
  `id` int(11) NOT NULL,
  `reference` varchar(20) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `subject` varchar(300) NOT NULL,
  `narrative` text NOT NULL,
  `status_id` int(11) NOT NULL DEFAULT 3,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `support`
--

INSERT INTO `support` (`id`, `reference`, `entity_id`, `subject`, `narrative`, `status_id`, `time_stamp`) VALUES
(1, 'MAPS8UEGJH_1', 1, 'Cannot create a product', 'Hello, I can\'t create a product in this and that.\r\nRegards,\r\nReagan', 3, '2023-07-21 05:33:28'),
(2, 'JOZPKRH1G9_1', 1, 'Another test', 'Lorem Ipsum,  Lorem Ipsum,  Lorem Ipsum', 3, '2023-07-21 05:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `sys_emailed`
--

CREATE TABLE `sys_emailed` (
  `sys_emailed_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `sys_email_id` int(11) NOT NULL,
  `invoice_template_id` int(11) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL COMMENT 'primary key from the table',
  `table_name` varchar(50) DEFAULT NULL COMMENT 'table name from which you get the P.K for table_id',
  `emailed` tinyint(1) NOT NULL DEFAULT 0,
  `email_recipient` text DEFAULT NULL,
  `email_cc` text DEFAULT NULL,
  `email_subject` text DEFAULT NULL,
  `email_body` text DEFAULT NULL,
  `email_attachment` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sys_emailed`
--

INSERT INTO `sys_emailed` (`sys_emailed_id`, `org_id`, `sys_email_id`, `invoice_template_id`, `table_id`, `table_name`, `emailed`, `email_recipient`, `email_cc`, `email_subject`, `email_body`, `email_attachment`, `date_modified`, `time_stamp`) VALUES
(1, 2, 4, 2, 2, 'orders', 1, 'info@jipos.com', 'reagan@gmail.com', 'Upcoming payment reminder - JIP2307019', '<p>Dear Reagan,&nbsp;<br><br>Hope you are doing well. This is just a friendly reminder that payment of 3000 for your unpaid invoice JIP2307019 is due on 2023-07-19.<br><br>Please feel free to contact me if you have any questions about the invoice, or if you’d like to arrange your payment.<br><br>Regards,&nbsp;<br>JiPOS LIMITED,&nbsp;<br>Reagan</p>', NULL, '2025-05-20 08:21:32', '2023-08-09 04:15:01'),
(2, 0, 1, NULL, 5, 'entitys', 1, 'rejianto.nyumbani@gmail.com', NULL, 'Account Details and Email Verification', 'You account has been successfully created with the Invoice Sasa.<br>\r\n                 You have received this email because you have an account created with us. If you are not aware \r\n                of this, then please ignore this email. You can click or copy and paste, into your browser, the link below to activate your account.<br><br>http://localhost/invoicing/pages/email_verification/?e=$2y$10$e7uxVKWFIl75A4uVbTHc.u.ZqJTanY6a2y/7M6lRhODewCv2C6zw2<br><p><b>You account details include</b> </p><p><b>Username: </b>rejianto.nyumbani@gmail.com </p> <p><b>Password: </b>12345 </p> <h5>Thank you</h5><small>For support, contact us via: invoice@iosoftsolutions.co | +254-74-823-8288 | Hurlingham Park, Argwings Kodhek Road, P.O. Box:22136–00100, Nairobi, Kenya. </small>', NULL, '2025-05-20 08:21:32', '2023-10-29 20:24:19'),
(3, 0, 1, NULL, 6, 'entitys', 1, 'njungenyoro@gmail.com', NULL, 'Account Details and Email Verification', 'You account has been successfully created with the Invoice Sasa.<br>\r\n                 You have received this email because you have an account created with us. If you are not aware \r\n                of this, then please ignore this email. You can click or copy and paste, into your browser, the link below to activate your account.<br><br>http://localhost/invoicing-system/pages/email_verification/?e=$2y$10$u.QG.73xtcEdSpHJDVkjs.qdFvucff.m7EurAtmh2awQ.m93RdNMS<br><p><b>You account details include</b> </p><p><b>Username: </b>njungenyoro@gmail.com </p> <p><b>Password: </b>lildusty </p> <h5>Thank you</h5><small>For support, contact us via: invoice@iosoftsolutions.co | +254-74-823-8288 | Hurlingham Park, Argwings Kodhek Road, P.O. Box:22136–00100, Nairobi, Kenya. </small>', NULL, '2025-06-17 08:53:42', '2025-06-17 08:53:42');

-- --------------------------------------------------------

--
-- Table structure for table `sys_emails`
--

CREATE TABLE `sys_emails` (
  `sys_email_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 0,
  `email_type` varchar(50) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sys_emails`
--

INSERT INTO `sys_emails` (`sys_email_id`, `org_id`, `email_type`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 0, 'Account Creation', 1, NULL, '2025-05-20 08:21:32', '2020-04-04 19:56:26'),
(2, 0, 'Password Reset', 1, NULL, '2025-05-20 08:21:32', '2020-04-04 19:56:26'),
(3, 1, 'LPO', 1, NULL, '2025-05-20 08:21:32', '2022-08-28 21:44:26'),
(4, 0, 'INVOICE', 1, NULL, '2025-05-20 08:21:32', '2023-08-07 19:46:33');

-- --------------------------------------------------------

--
-- Table structure for table `sys_logs`
--

CREATE TABLE `sys_logs` (
  `sys_log_id` int(11) NOT NULL,
  `org_id` int(11) DEFAULT NULL,
  `event_name` varchar(100) NOT NULL,
  `computer` varchar(400) NOT NULL,
  `operator` varchar(100) NOT NULL,
  `source` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `source_id` varchar(50) DEFAULT NULL,
  `execution_id` int(11) DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `task` text DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sys_logs`
--

INSERT INTO `sys_logs` (`sys_log_id`, `org_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(1, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-28 06:05:45', NULL, NULL, NULL, '2023-05-28 07:53:45'),
(2, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-28 18:05:39', NULL, NULL, NULL, '2023-05-28 19:28:39'),
(3, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 02:05:36', NULL, NULL, NULL, '2023-05-29 03:28:36'),
(4, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 07:05:13', NULL, NULL, NULL, '2023-05-29 08:54:13'),
(5, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 08:05:01', NULL, NULL, NULL, '2023-05-29 09:30:01'),
(6, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 09:05:08', NULL, NULL, NULL, '2023-05-29 10:02:08'),
(7, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 09:05:29', NULL, NULL, NULL, '2023-05-29 10:02:29'),
(8, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 11:05:23', NULL, NULL, NULL, '2023-05-29 12:20:23'),
(9, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-29 17:05:27', NULL, NULL, NULL, '2023-05-29 18:12:27'),
(10, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-30 06:05:35', NULL, NULL, NULL, '2023-05-30 07:13:35'),
(11, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-30 09:05:04', NULL, NULL, NULL, '2023-05-30 10:37:04'),
(12, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-30 13:05:49', NULL, NULL, NULL, '2023-05-30 14:55:49'),
(13, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-30 14:05:05', NULL, NULL, NULL, '2023-05-30 15:02:05'),
(14, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-31 02:05:18', NULL, NULL, NULL, '2023-05-31 03:36:18'),
(15, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-31 07:05:04', NULL, NULL, NULL, '2023-05-31 08:28:04'),
(16, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-72-generic #79~20.04.1-Ubuntu SMP Thu Apr 20 22:12:07 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-05-31 07:05:43', NULL, NULL, NULL, '2023-05-31 08:38:43'),
(17, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-19 20:06:31', NULL, NULL, NULL, '2023-06-19 21:38:31'),
(18, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 05:06:46', NULL, NULL, NULL, '2023-06-20 06:05:46'),
(19, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 05:06:48', NULL, NULL, NULL, '2023-06-20 06:11:48'),
(20, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 07:06:18', NULL, NULL, NULL, '2023-06-20 08:11:18'),
(21, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 07:06:15', NULL, NULL, NULL, '2023-06-20 08:51:15'),
(22, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 10:06:11', NULL, NULL, NULL, '2023-06-20 11:54:11'),
(23, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 14:06:10', NULL, NULL, NULL, '2023-06-20 15:51:10'),
(24, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-20 18:06:11', NULL, NULL, NULL, '2023-06-20 19:01:11'),
(25, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-73-generic #80~20.04.1-Ubuntu SMP Wed May 17 14:58:14 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-06-21 02:06:08', NULL, NULL, NULL, '2023-06-21 03:25:08'),
(26, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-03 07:07:47', NULL, NULL, NULL, '2023-07-03 08:05:47'),
(27, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-03 18:07:21', NULL, NULL, NULL, '2023-07-03 19:27:21'),
(28, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 01:07:19', NULL, NULL, NULL, '2023-07-04 02:57:19'),
(29, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 09:07:24', NULL, NULL, NULL, '2023-07-04 10:43:24'),
(30, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 09:07:14', NULL, NULL, NULL, '2023-07-04 10:44:14'),
(31, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 11:07:21', NULL, NULL, NULL, '2023-07-04 12:23:21'),
(32, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 12:07:14', NULL, NULL, NULL, '2023-07-04 13:01:14'),
(33, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 16:07:16', NULL, NULL, NULL, '2023-07-04 17:12:16'),
(34, 3, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '6', '', '', NULL, NULL, '2023-07-04 19:07:48', NULL, NULL, NULL, '2023-07-04 20:39:48'),
(35, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-06 05:07:44', NULL, NULL, NULL, '2023-07-06 06:25:44'),
(36, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-06 17:07:54', NULL, NULL, NULL, '2023-07-06 18:20:54'),
(37, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-07 04:07:51', NULL, NULL, NULL, '2023-07-07 05:40:51'),
(38, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-08 20:07:33', NULL, NULL, NULL, '2023-07-08 21:20:33'),
(39, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-08 20:07:44', NULL, NULL, NULL, '2023-07-08 21:20:44'),
(40, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-09 05:07:54', NULL, NULL, NULL, '2023-07-09 06:36:54'),
(41, 5, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '4', '', '', NULL, NULL, '2023-07-09 18:07:55', NULL, NULL, NULL, '2023-07-09 19:55:55'),
(42, 5, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '4', '', '', NULL, NULL, '2023-07-09 19:07:58', NULL, NULL, NULL, '2023-07-09 20:54:58'),
(43, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-09 20:07:33', NULL, NULL, NULL, '2023-07-09 21:04:33'),
(44, 5, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '4', '', '', NULL, NULL, '2023-07-09 20:07:13', NULL, NULL, NULL, '2023-07-09 21:05:13'),
(45, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-09 20:07:25', NULL, NULL, NULL, '2023-07-09 21:07:25'),
(46, 5, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '4', '', '', NULL, NULL, '2023-07-10 01:07:23', NULL, NULL, NULL, '2023-07-10 02:59:23'),
(47, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 01:07:51', NULL, NULL, NULL, '2023-07-10 02:59:51'),
(48, 5, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '4', '', '', NULL, NULL, '2023-07-10 03:07:30', NULL, NULL, NULL, '2023-07-10 04:30:30'),
(49, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 03:07:26', NULL, NULL, NULL, '2023-07-10 04:55:26'),
(50, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 04:07:40', NULL, NULL, NULL, '2023-07-10 05:31:40'),
(51, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 04:07:44', NULL, NULL, NULL, '2023-07-10 05:56:44'),
(52, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 04:07:52', NULL, NULL, NULL, '2023-07-10 05:56:52'),
(53, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 17:07:32', NULL, NULL, NULL, '2023-07-10 18:51:32'),
(54, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-10 18:07:13', NULL, NULL, NULL, '2023-07-10 19:16:13'),
(55, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-11 02:07:11', NULL, NULL, NULL, '2023-07-11 03:56:11'),
(56, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-12 05:07:59', NULL, NULL, NULL, '2023-07-12 06:05:59'),
(57, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-12 17:07:02', NULL, NULL, NULL, '2023-07-12 18:45:02'),
(58, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-12 19:07:00', NULL, NULL, NULL, '2023-07-12 20:19:00'),
(59, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-12 19:07:32', NULL, NULL, NULL, '2023-07-12 20:41:32'),
(60, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-13 03:07:45', NULL, NULL, NULL, '2023-07-13 04:52:45'),
(61, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-13 03:07:29', NULL, NULL, NULL, '2023-07-13 04:54:29'),
(62, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-13 04:07:40', NULL, NULL, NULL, '2023-07-13 05:01:40'),
(63, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-13 19:07:12', NULL, NULL, NULL, '2023-07-13 20:47:12'),
(64, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-14 03:07:42', NULL, NULL, NULL, '2023-07-14 04:57:42'),
(65, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-14 06:07:37', NULL, NULL, NULL, '2023-07-14 07:07:37'),
(66, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-14 10:07:22', NULL, NULL, NULL, '2023-07-14 11:44:22'),
(67, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-14 16:07:57', NULL, NULL, NULL, '2023-07-14 17:41:57'),
(68, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-15 16:07:29', NULL, NULL, NULL, '2023-07-15 17:24:29'),
(69, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-16 05:07:43', NULL, NULL, NULL, '2023-07-16 06:49:43'),
(70, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-16 19:07:31', NULL, NULL, NULL, '2023-07-16 20:01:31'),
(71, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-17 02:07:54', NULL, NULL, NULL, '2023-07-17 03:06:54'),
(72, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-17 10:07:05', NULL, NULL, NULL, '2023-07-17 11:22:05'),
(73, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-17 14:07:48', NULL, NULL, NULL, '2023-07-17 15:33:48'),
(74, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-17 17:07:50', NULL, NULL, NULL, '2023-07-17 18:46:50'),
(75, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-18 06:07:37', NULL, NULL, NULL, '2023-07-18 07:26:37'),
(76, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-19 07:07:15', NULL, NULL, NULL, '2023-07-19 08:12:15'),
(77, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-19 10:07:21', NULL, NULL, NULL, '2023-07-19 11:10:21'),
(78, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-19 11:07:23', NULL, NULL, NULL, '2023-07-19 12:16:23'),
(79, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-19 11:07:37', NULL, NULL, NULL, '2023-07-19 12:23:37'),
(80, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-19 17:07:05', NULL, NULL, NULL, '2023-07-19 18:45:05'),
(81, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-20 03:07:03', NULL, NULL, NULL, '2023-07-20 04:47:03'),
(82, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-20 09:07:14', NULL, NULL, NULL, '2023-07-20 10:54:14'),
(83, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-20 15:07:04', NULL, NULL, NULL, '2023-07-20 16:15:04'),
(84, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-20 18:07:52', NULL, NULL, NULL, '2023-07-20 19:55:52'),
(85, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-21 02:07:16', NULL, NULL, NULL, '2023-07-21 03:09:16'),
(86, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-21 02:07:41', NULL, NULL, NULL, '2023-07-21 03:53:41'),
(87, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-22 16:07:51', NULL, NULL, NULL, '2023-07-22 17:51:51'),
(88, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-22 16:07:05', NULL, NULL, NULL, '2023-07-22 17:54:05'),
(89, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-23 05:07:16', NULL, NULL, NULL, '2023-07-23 06:44:16'),
(90, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-23 08:07:07', NULL, NULL, NULL, '2023-07-23 09:17:07'),
(91, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-24 02:07:01', NULL, NULL, NULL, '2023-07-24 03:37:01'),
(92, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-24 17:07:36', NULL, NULL, NULL, '2023-07-24 18:26:36'),
(93, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-25 04:07:05', NULL, NULL, NULL, '2023-07-25 05:06:05'),
(94, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-25 16:07:32', NULL, NULL, NULL, '2023-07-25 17:14:32'),
(95, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-27 03:07:46', NULL, NULL, NULL, '2023-07-27 04:26:46'),
(96, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-07-27 08:07:43', NULL, NULL, NULL, '2023-07-27 09:32:43'),
(97, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-76-generic #83~20.04.1-Ubuntu SMP Wed Jun 21 20:23:31 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-01 03:08:51', NULL, NULL, NULL, '2023-08-01 04:13:51'),
(98, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-04 04:08:32', NULL, NULL, NULL, '2023-08-04 05:43:32'),
(99, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-04 06:08:37', NULL, NULL, NULL, '2023-08-04 07:32:37'),
(100, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-06 05:08:22', NULL, NULL, NULL, '2023-08-06 06:51:22'),
(101, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-06 11:08:48', NULL, NULL, NULL, '2023-08-06 12:18:48'),
(102, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-06 18:08:02', NULL, NULL, NULL, '2023-08-06 19:51:02'),
(103, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-07 04:08:21', NULL, NULL, NULL, '2023-08-07 05:00:21'),
(104, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-07 16:08:44', NULL, NULL, NULL, '2023-08-07 17:07:44'),
(105, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-07 17:08:06', NULL, NULL, NULL, '2023-08-07 18:41:06'),
(106, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-08 02:08:11', NULL, NULL, NULL, '2023-08-08 03:32:11'),
(107, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-08 14:08:53', NULL, NULL, NULL, '2023-08-08 15:50:53'),
(108, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-09 03:08:25', NULL, NULL, NULL, '2023-08-09 04:37:25'),
(109, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-09 03:08:08', NULL, NULL, NULL, '2023-08-09 04:49:08'),
(110, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-10 02:08:00', NULL, NULL, NULL, '2023-08-10 03:17:00'),
(111, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-10 02:08:15', NULL, NULL, NULL, '2023-08-10 03:41:15'),
(112, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-10 06:08:47', NULL, NULL, NULL, '2023-08-10 07:47:47'),
(113, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-10 09:08:57', NULL, NULL, NULL, '2023-08-10 10:19:57'),
(114, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-10 17:08:18', NULL, NULL, NULL, '2023-08-10 18:39:18'),
(115, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-12 22:08:27', NULL, NULL, NULL, '2023-08-12 23:10:27'),
(116, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-13 13:08:59', NULL, NULL, NULL, '2023-08-13 14:04:59'),
(117, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-13 17:08:19', NULL, NULL, NULL, '2023-08-13 18:23:19'),
(118, 5, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '4', '', '', NULL, NULL, '2023-08-13 17:08:27', NULL, NULL, NULL, '2023-08-13 18:54:27'),
(119, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-13 17:08:41', NULL, NULL, NULL, '2023-08-13 18:54:41'),
(120, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-13 18:08:09', NULL, NULL, NULL, '2023-08-13 19:06:09'),
(121, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-14 03:08:28', NULL, NULL, NULL, '2023-08-14 04:54:28'),
(122, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-14 03:08:16', NULL, NULL, NULL, '2023-08-14 04:57:16'),
(123, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-14 14:08:03', NULL, NULL, NULL, '2023-08-14 15:49:03'),
(124, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-17 04:08:55', NULL, NULL, NULL, '2023-08-17 05:12:55'),
(125, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-18 11:08:17', NULL, NULL, NULL, '2023-08-18 12:40:17'),
(126, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-78-generic #85~20.04.1-Ubuntu SMP Mon Jul 17 09:42:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-20 06:08:25', NULL, NULL, NULL, '2023-08-20 07:07:25'),
(127, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-79-generic #86~20.04.2-Ubuntu SMP Mon Jul 17 23:27:17 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-23 11:08:36', NULL, NULL, NULL, '2023-08-23 12:55:36'),
(128, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-79-generic #86~20.04.2-Ubuntu SMP Mon Jul 17 23:27:17 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-29 03:08:10', NULL, NULL, NULL, '2023-08-29 04:02:10'),
(129, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-79-generic #86~20.04.2-Ubuntu SMP Mon Jul 17 23:27:17 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-29 03:08:57', NULL, NULL, NULL, '2023-08-29 04:06:57'),
(130, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-79-generic #86~20.04.2-Ubuntu SMP Mon Jul 17 23:27:17 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-30 03:08:47', NULL, NULL, NULL, '2023-08-30 04:45:47'),
(131, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-79-generic #86~20.04.2-Ubuntu SMP Mon Jul 17 23:27:17 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-30 17:08:52', NULL, NULL, NULL, '2023-08-30 18:27:52'),
(132, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-79-generic #86~20.04.2-Ubuntu SMP Mon Jul 17 23:27:17 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-08-31 02:08:54', NULL, NULL, NULL, '2023-08-31 03:08:54'),
(133, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-82-generic #91~20.04.1-Ubuntu SMP Fri Aug 18 16:24:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-03 03:09:11', NULL, NULL, NULL, '2023-09-03 04:51:11'),
(134, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-82-generic #91~20.04.1-Ubuntu SMP Fri Aug 18 16:24:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-03 03:09:50', NULL, NULL, NULL, '2023-09-03 04:57:50'),
(135, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-82-generic #91~20.04.1-Ubuntu SMP Fri Aug 18 16:24:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-11 08:09:06', NULL, NULL, NULL, '2023-09-11 09:57:06'),
(136, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-82-generic #91~20.04.1-Ubuntu SMP Fri Aug 18 16:24:39 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-11 12:09:11', NULL, NULL, NULL, '2023-09-11 13:10:11'),
(137, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-16 19:09:54', NULL, NULL, NULL, '2023-09-16 20:19:54'),
(138, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-16 19:09:48', NULL, NULL, NULL, '2023-09-16 20:49:48'),
(139, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-16 19:09:12', NULL, NULL, NULL, '2023-09-16 20:57:12'),
(140, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-16 19:09:31', NULL, NULL, NULL, '2023-09-16 20:59:31'),
(141, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-17 09:09:25', NULL, NULL, NULL, '2023-09-17 10:23:25'),
(142, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-19 14:09:12', NULL, NULL, NULL, '2023-09-19 15:02:12'),
(143, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-20 03:09:19', NULL, NULL, NULL, '2023-09-20 04:10:19'),
(144, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-20 04:09:14', NULL, NULL, NULL, '2023-09-20 05:11:14'),
(145, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-83-generic #92~20.04.1-Ubuntu SMP Mon Aug 21 14:00:49 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-20 04:09:38', NULL, NULL, NULL, '2023-09-20 05:40:38'),
(146, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-84-generic #93~20.04.1-Ubuntu SMP Wed Sep 6 16:15:40 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-09-28 11:09:41', NULL, NULL, NULL, '2023-09-28 12:41:41'),
(147, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-84-generic #93~20.04.1-Ubuntu SMP Wed Sep 6 16:15:40 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-10-05 05:10:01', NULL, NULL, NULL, '2023-10-05 06:54:01'),
(148, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-86-generic #96~20.04.1-Ubuntu SMP Thu Sep 21 13:23:37 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-10-25 03:10:22', NULL, NULL, NULL, '2023-10-25 04:16:22'),
(149, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-88-generic #98~20.04.1-Ubuntu SMP Mon Oct 9 16:43:45 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-11-06 09:11:52', NULL, NULL, NULL, '2023-11-06 10:04:52'),
(150, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-91-generic #101~20.04.1-Ubuntu SMP Thu Nov 16 14:22:28 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2023-12-15 13:12:39', NULL, NULL, NULL, '2023-12-15 14:13:39'),
(151, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-91-generic #101~20.04.1-Ubuntu SMP Thu Nov 16 14:22:28 UTC 2023 x86_64\" }', '1', '', '', NULL, NULL, '2024-01-22 11:01:25', NULL, NULL, NULL, '2024-01-22 12:34:25'),
(152, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-92-generic #102~20.04.1-Ubuntu SMP Mon Jan 15 13:09:14 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-01-31 06:01:51', NULL, NULL, NULL, '2024-01-31 07:49:51'),
(153, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-92-generic #102~20.04.1-Ubuntu SMP Mon Jan 15 13:09:14 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-09 14:02:42', NULL, NULL, NULL, '2024-02-09 15:25:42'),
(154, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-92-generic #102~20.04.1-Ubuntu SMP Mon Jan 15 13:09:14 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-12 01:02:51', NULL, NULL, NULL, '2024-02-12 02:48:51'),
(155, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-92-generic #102~20.04.1-Ubuntu SMP Mon Jan 15 13:09:14 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-14 07:02:29', NULL, NULL, NULL, '2024-02-14 08:26:29'),
(156, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-94-generic #104~20.04.1-Ubuntu SMP Tue Jan 16 13:34:09 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-29 08:02:31', NULL, NULL, NULL, '2024-02-29 09:53:31'),
(157, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-94-generic #104~20.04.1-Ubuntu SMP Tue Jan 16 13:34:09 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-29 15:02:40', NULL, NULL, NULL, '2024-02-29 16:07:40'),
(158, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-94-generic #104~20.04.1-Ubuntu SMP Tue Jan 16 13:34:09 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-29 15:02:07', NULL, NULL, NULL, '2024-02-29 16:31:07'),
(159, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-94-generic #104~20.04.1-Ubuntu SMP Tue Jan 16 13:34:09 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-02-29 17:02:14', NULL, NULL, NULL, '2024-02-29 18:58:14'),
(160, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-94-generic #104~20.04.1-Ubuntu SMP Tue Jan 16 13:34:09 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-03-04 13:03:25', NULL, NULL, NULL, '2024-03-04 14:10:25'),
(161, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-100-generic #110~20.04.1-Ubuntu SMP Tue Feb 13 14:25:03 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-04-01 06:04:48', NULL, NULL, NULL, '2024-04-01 07:11:48'),
(162, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-100-generic #110~20.04.1-Ubuntu SMP Tue Feb 13 14:25:03 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-04-02 06:04:45', NULL, NULL, NULL, '2024-04-02 07:25:45'),
(163, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-100-generic #110~20.04.1-Ubuntu SMP Tue Feb 13 14:25:03 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-04-12 05:04:12', NULL, NULL, NULL, '2024-04-12 06:25:12'),
(164, 2, 'login', '{\"hostname\" : \"reagan-HP-348-G3\" , \"os\" : \"Linux reagan-HP-348-G3 5.15.0-117-generic #127~20.04.1-Ubuntu SMP Thu Jul 11 15:36:12 UTC 2024 x86_64\" }', '1', '', '', NULL, NULL, '2024-08-24 03:08:24', NULL, NULL, NULL, '2024-08-24 04:05:24'),
(165, 2, 'login', '{\"hostname\" : \"reagan-HP-EliteBook-x360-1040-G7-Notebook-PC\" , \"os\" : \"Linux reagan-HP-EliteBook-x360-1040-G7-Notebook-PC 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC Tue Apr 15 19:04:15 UTC 2025 x86_64\" }', '1', '', '', NULL, NULL, '2025-05-20 07:05:52', NULL, NULL, NULL, '2025-05-20 08:29:52'),
(166, 2, 'login', '{\"hostname\" : \"reagan-HP-EliteBook-x360-1040-G7-Notebook-PC\" , \"os\" : \"Linux reagan-HP-EliteBook-x360-1040-G7-Notebook-PC 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC Tue Apr 15 19:04:15 UTC 2025 x86_64\" }', '1', '', '', NULL, NULL, '2025-05-20 07:05:42', NULL, NULL, NULL, '2025-05-20 08:32:42'),
(167, 2, 'login', '{\"hostname\" : \"reagan-HP-EliteBook-x360-1040-G7-Notebook-PC\" , \"os\" : \"Linux reagan-HP-EliteBook-x360-1040-G7-Notebook-PC 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC Tue Apr 15 19:04:15 UTC 2025 x86_64\" }', '1', '', '', NULL, NULL, '2025-05-20 07:05:37', NULL, NULL, NULL, '2025-05-20 08:43:37'),
(168, 5, 'login', '{\"hostname\" : \"reagan-HP-EliteBook-x360-1040-G7-Notebook-PC\" , \"os\" : \"Linux reagan-HP-EliteBook-x360-1040-G7-Notebook-PC 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC Tue Apr 15 19:04:15 UTC 2025 x86_64\" }', '4', '', '', NULL, NULL, '2025-05-20 07:05:53', NULL, NULL, NULL, '2025-05-20 08:55:53'),
(169, 2, 'login', '{\"hostname\" : \"reagan-HP-EliteBook-x360-1040-G7-Notebook-PC\" , \"os\" : \"Linux reagan-HP-EliteBook-x360-1040-G7-Notebook-PC 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC Tue Apr 15 19:04:15 UTC 2025 x86_64\" }', '1', '', '', NULL, NULL, '2025-05-20 07:05:17', NULL, NULL, NULL, '2025-05-20 08:56:17'),
(170, 2, 'login', '{\"hostname\" : \"reagan-HP-EliteBook-x360-1040-G7-Notebook-PC\" , \"os\" : \"Linux reagan-HP-EliteBook-x360-1040-G7-Notebook-PC 6.8.0-60-generic #63-Ubuntu SMP PREEMPT_DYNAMIC Tue Apr 15 19:04:15 UTC 2025 x86_64\" }', '1', '', '', NULL, NULL, '2025-05-20 07:05:50', NULL, NULL, NULL, '2025-05-20 08:57:50'),
(171, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-17 08:06:06', NULL, NULL, NULL, '2025-06-17 09:07:06'),
(172, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-17 08:06:51', NULL, NULL, NULL, '2025-06-17 09:27:51'),
(173, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-18 05:06:04', NULL, NULL, NULL, '2025-06-18 06:03:04'),
(174, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-18 06:06:27', NULL, NULL, NULL, '2025-06-18 07:41:27'),
(175, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-18 10:06:12', NULL, NULL, NULL, '2025-06-18 11:14:12'),
(176, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 04:06:20', NULL, NULL, NULL, '2025-06-19 05:57:20'),
(177, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 06:06:44', NULL, NULL, NULL, '2025-06-19 07:54:44'),
(178, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 07:06:01', NULL, NULL, NULL, '2025-06-19 08:00:01'),
(179, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 07:06:42', NULL, NULL, NULL, '2025-06-19 08:50:42'),
(180, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 08:06:20', NULL, NULL, NULL, '2025-06-19 09:29:20'),
(181, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 08:06:35', NULL, NULL, NULL, '2025-06-19 09:38:35'),
(182, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 08:06:43', NULL, NULL, NULL, '2025-06-19 09:40:43'),
(183, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-19 11:06:37', NULL, NULL, NULL, '2025-06-19 12:00:37'),
(184, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-23 05:06:44', NULL, NULL, NULL, '2025-06-23 06:14:44'),
(185, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-23 07:06:21', NULL, NULL, NULL, '2025-06-23 08:20:21'),
(186, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-23 08:06:28', NULL, NULL, NULL, '2025-06-23 09:03:28'),
(187, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-26 07:06:40', NULL, NULL, NULL, '2025-06-26 08:48:40'),
(188, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-06-27 04:06:28', NULL, NULL, NULL, '2025-06-27 05:47:28'),
(189, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-09 09:07:06', NULL, NULL, NULL, '2025-07-09 10:44:06'),
(190, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-09 10:07:01', NULL, NULL, NULL, '2025-07-09 11:51:01'),
(191, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-10 05:07:02', NULL, NULL, NULL, '2025-07-10 06:02:02');
INSERT INTO `sys_logs` (`sys_log_id`, `org_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(192, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-11 08:07:26', NULL, NULL, NULL, '2025-07-11 09:28:26'),
(193, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-11 10:07:41', NULL, NULL, NULL, '2025-07-11 11:00:41'),
(194, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-11 10:07:59', NULL, NULL, NULL, '2025-07-11 11:01:59'),
(195, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-14 12:07:57', NULL, NULL, NULL, '2025-07-14 13:02:57'),
(196, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-15 06:07:05', NULL, NULL, NULL, '2025-07-15 07:25:05'),
(197, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-15 08:07:49', NULL, NULL, NULL, '2025-07-15 09:52:49'),
(198, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-16 04:07:54', NULL, NULL, NULL, '2025-07-16 05:33:54'),
(199, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-16 04:07:33', NULL, NULL, NULL, '2025-07-16 05:34:33'),
(200, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-16 04:07:07', NULL, NULL, NULL, '2025-07-16 05:35:07'),
(201, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-16 04:07:29', NULL, NULL, NULL, '2025-07-16 05:36:29'),
(202, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-17 05:07:47', NULL, NULL, NULL, '2025-07-17 06:16:47'),
(203, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-21 05:07:00', NULL, NULL, NULL, '2025-07-21 06:06:00'),
(204, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-21 08:07:44', NULL, NULL, NULL, '2025-07-21 09:59:44'),
(205, 2, 'login', '{\"hostname\" : \"DESKTOP-2VPR9IB\" , \"os\" : \"Windows NT DESKTOP-2VPR9IB 10.0 build 19045 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2025-07-22 05:07:48', NULL, NULL, NULL, '2025-07-22 06:25:48');

-- --------------------------------------------------------

--
-- Table structure for table `sys_modules`
--

CREATE TABLE `sys_modules` (
  `id` int(11) NOT NULL,
  `mod_name` varchar(50) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sys_modules`
--

INSERT INTO `sys_modules` (`id`, `mod_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 'rooms', 1, NULL, '2025-05-20 08:21:32', '2022-05-28 04:01:19'),
(2, 'accounting', 1, NULL, '2025-05-20 08:21:32', '2022-05-28 04:01:19'),
(3, 'payroll', 0, NULL, '2025-05-20 08:21:32', '2022-05-28 04:01:19'),
(4, 'NGO mode', 0, NULL, '2025-05-20 08:21:32', '2022-08-16 21:11:41'),
(5, 'Documents', 0, NULL, '2025-05-20 08:21:32', '2022-08-18 06:37:32'),
(6, 'Shift', 1, NULL, '2025-05-20 08:21:32', '2022-09-18 07:56:48');

-- --------------------------------------------------------

--
-- Table structure for table `tax_types`
--

CREATE TABLE `tax_types` (
  `tax_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `tax_type_name` varchar(100) NOT NULL,
  `tax_rate` decimal(5,2) DEFAULT NULL,
  `narrative` varchar(256) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tax_types`
--

INSERT INTO `tax_types` (`tax_type_id`, `org_id`, `tax_type_name`, `tax_rate`, `narrative`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 2, 'VAT', '16.00', NULL, 1, '2025-05-20 08:21:32', '2023-05-30 14:16:15'),
(2, 2, 'Exempt', '0.00', NULL, 1, '2025-05-20 08:21:32', '2023-05-30 14:16:15');

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `fiscal_year` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `active` int(11) NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `term_id`, `fiscal_year`, `start_date`, `end_date`, `active`, `time_stamp`) VALUES
(1, 3, 2021, '2021-05-03', '2021-05-03', 1, '2021-06-03 13:18:20');

-- --------------------------------------------------------

--
-- Table structure for table `tlj`
--

CREATE TABLE `tlj` (
  `id` int(11) NOT NULL,
  `column_one` text NOT NULL,
  `column_two` text NOT NULL,
  `column_three` text NOT NULL,
  `column_four` text NOT NULL,
  `column_five` text NOT NULL,
  `column_six` date DEFAULT NULL,
  `column_seven` int(11) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `tlj`
--

INSERT INTO `tlj` (`id`, `column_one`, `column_two`, `column_three`, `column_four`, `column_five`, `column_six`, `column_seven`, `date_modified`, `time_stamp`) VALUES
(1, '$2y$10$UwEEee4gn.CtIJ591EcueeHZO/yzmK1Vxu8E6v4b8jVvEzNrxZ5X.', '$2y$10$y1aQareD1HUi7HAC3yPzqOXEdKr4SYbvpNh4ohxdRUABYttVU6zgC', '$2y$10$y2NkUp0IFd0Ry7Um2z8oluiemrWJOoGs6vahWmuZKqLzkbC8UKlJS', '$2y$10$ejn8rcZWai9chFr5puFQmu5c.H3bKE6ICyooJtesvAqsPLvaJAXb2', '', '2024-06-18', 400, '2025-05-20 08:21:32', '2020-11-18 11:19:24');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_types`
--

CREATE TABLE `transaction_types` (
  `transaction_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `transaction_type_name` varchar(50) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `transaction_types`
--

INSERT INTO `transaction_types` (`transaction_type_id`, `org_id`, `transaction_type_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'RECEIPT', 1, 'Cash Sale', '2025-05-20 08:21:32', '2020-04-11 21:50:32'),
(2, 1, 'Purchase Orders', 1, 'Cash Purchase', '2025-05-20 08:21:32', '2020-04-11 21:50:32'),
(3, 1, 'Credit  Sale', 1, NULL, '2025-05-20 08:21:32', '2020-04-11 21:50:32'),
(4, 1, 'Credit Purchase', 1, NULL, '2025-05-20 08:21:32', '2020-04-11 21:50:32'),
(5, 1, 'Cash Room Booking', 1, NULL, '2025-05-20 08:21:32', '2020-08-26 12:12:51'),
(6, 1, 'Credit Room Booking', 1, NULL, '2025-05-20 08:21:32', '2022-05-28 14:14:45'),
(7, 1, 'Voided Sale', 1, NULL, '2025-05-20 08:21:32', '2022-06-17 12:16:13'),
(8, 1, 'Complementary Order', 1, NULL, '2025-05-20 08:21:32', '2022-06-21 11:32:49'),
(9, 1, 'LPO', 1, 'Local Purchase Order', '2025-05-20 08:21:32', '2022-07-24 08:49:10'),
(10, 1, 'Quote', 1, NULL, '2025-05-20 08:21:32', '2022-07-29 03:43:20'),
(11, 1, 'INVOICE', 1, NULL, '2025-05-20 08:21:32', '2023-07-03 12:03:45'),
(12, 1, 'RECURRENT INVOICE', 1, NULL, '2025-05-20 08:21:32', '2023-08-10 04:20:01');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `unit_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `unit_name` varchar(100) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(256) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`unit_id`, `org_id`, `unit_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 2, 'Pcs', 1, NULL, '2025-05-20 08:21:32', '2023-07-06 06:29:11');

-- --------------------------------------------------------

--
-- Table structure for table `user_group`
--

CREATE TABLE `user_group` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user_group`
--

INSERT INTO `user_group` (`id`, `user_id`, `group_id`) VALUES
(1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `voucher_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `account_id` int(11) NOT NULL,
  `account_type_id` int(11) NOT NULL,
  `subaccount_type_id` int(11) DEFAULT NULL,
  `fiscal_year_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL DEFAULT 1,
  `student_id` int(11) DEFAULT NULL,
  `customer_supplier_id` int(11) DEFAULT NULL,
  `shift_id` int(11) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `account_code` varchar(50) NOT NULL,
  `voucher_code` varchar(50) DEFAULT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `voucher_amount` double(18,2) DEFAULT NULL,
  `voucher_balance` decimal(10,2) DEFAULT NULL,
  `voucher_type` enum('cr','dr') DEFAULT NULL,
  `opening_closing_balance` enum('Opening','Closing') DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `is_duplicate` tinyint(1) NOT NULL DEFAULT 0,
  `is_ignore` tinyint(1) NOT NULL DEFAULT 0,
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `voucher_category` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `approved_by` varchar(50) DEFAULT NULL,
  `time_stamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`voucher_id`, `org_id`, `account_id`, `account_type_id`, `subaccount_type_id`, `fiscal_year_id`, `term_id`, `student_id`, `customer_supplier_id`, `shift_id`, `table_id`, `table_name`, `account_code`, `voucher_code`, `reference`, `voucher_amount`, `voucher_balance`, `voucher_type`, `opening_closing_balance`, `transaction_date`, `is_duplicate`, `is_ignore`, `is_paid`, `voucher_category`, `narrative`, `created_by`, `approved_by`, `time_stamp`) VALUES
(1, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 1, 'orders', '500001', 'J05TB80RAO', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-05', 0, 0, 0, NULL, 'New Sale: J05TB80RAO', 1, '', '2022-10-05 12:37:15'),
(2, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 1, 'orders', '700001', 'J05TB80RAO', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-05', 0, 0, 0, NULL, 'New Sale: J05TB80RAO', 1, '', '2022-10-05 12:37:15'),
(3, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 1, 'orders', '500002', 'J05TB80RAO', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-05', 0, 0, 0, NULL, 'New Sale: J05TB80RAO', 1, '', '2022-10-05 12:37:15'),
(4, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 3, 'orders', '500001', 'J06T1CSUXY', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T1CSUXY', 1, '', '2022-10-06 09:24:28'),
(5, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 3, 'orders', '700001', 'J06T1CSUXY', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T1CSUXY', 1, '', '2022-10-06 09:24:28'),
(6, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 3, 'orders', '500002', 'J06T1CSUXY', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T1CSUXY', 1, '', '2022-10-06 09:24:28'),
(7, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 3, 'orders', '700001', 'J06T1CSUXY', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T1CSUXY', 1, '', '2022-10-06 09:24:28'),
(8, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 3, 'orders', '500002', 'J06T1CSUXY', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T1CSUXY', 1, '', '2022-10-06 09:24:28'),
(9, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 4, 'orders', '500001', 'J06T3T19EK', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T3T19EK', 1, '', '2022-10-06 09:26:37'),
(10, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 4, 'orders', '700001', 'J06T3T19EK', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T3T19EK', 1, '', '2022-10-06 09:26:37'),
(11, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 4, 'orders', '500002', 'J06T3T19EK', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T3T19EK', 1, '', '2022-10-06 09:26:37'),
(12, 1, 6, 1, 28, 7, 1, NULL, 0, 10, 3, 'order_payments', '1181575397', 'J06T3T19EK', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale Payment: J06T3T19EK', 1, '', '2022-10-06 09:26:37'),
(13, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 4, 'orders', '700001', 'J06T3T19EK', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T3T19EK', 1, '', '2022-10-06 09:26:37'),
(14, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 4, 'orders', '500002', 'J06T3T19EK', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T3T19EK', 1, '', '2022-10-06 09:26:37'),
(15, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 5, 'orders', '500001', 'J06T4JXR82', 'NA', 100000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T4JXR82', 1, '', '2022-10-06 09:27:46'),
(16, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 5, 'orders', '700001', 'J06T4JXR82', 'NA', 100000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T4JXR82', 1, '', '2022-10-06 09:27:46'),
(17, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 5, 'orders', '500002', 'J06T4JXR82', 'NA', 100000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T4JXR82', 1, '', '2022-10-06 09:27:46'),
(18, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 5, 'orders', '700001', 'J06T4JXR82', 'NA', 100000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T4JXR82', 1, '', '2022-10-06 09:27:46'),
(19, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 5, 'orders', '500002', 'J06T4JXR82', 'NA', 100000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T4JXR82', 1, '', '2022-10-06 09:27:46'),
(20, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 6, 'orders', '500001', 'J06T5XR89I', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T5XR89I', 1, '', '2022-10-06 09:30:59'),
(21, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 6, 'orders', '700001', 'J06T5XR89I', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T5XR89I', 1, '', '2022-10-06 09:30:59'),
(22, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 6, 'orders', '500002', 'J06T5XR89I', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T5XR89I', 1, '', '2022-10-06 09:30:59'),
(23, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 6, 'orders', '700001', 'J06T5XR89I', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T5XR89I', 1, '', '2022-10-06 09:30:59'),
(24, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 6, 'orders', '500002', 'J06T5XR89I', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T5XR89I', 1, '', '2022-10-06 09:30:59'),
(25, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 7, 'orders', '500001', 'J06T691NGE', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T691NGE', 1, '', '2022-10-06 11:32:59'),
(26, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 7, 'orders', '700001', 'J06T691NGE', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T691NGE', 1, '', '2022-10-06 11:32:59'),
(27, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 7, 'orders', '500002', 'J06T691NGE', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T691NGE', 1, '', '2022-10-06 11:32:59'),
(28, 1, 2, 1, 28, 7, 1, NULL, 0, 10, 6, 'order_payments', '87328', 'J06T691NGE', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale Payment: J06T691NGE', 1, '', '2022-10-06 11:32:59'),
(29, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 7, 'orders', '700001', 'J06T691NGE', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T691NGE', 1, '', '2022-10-06 11:32:59'),
(30, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 7, 'orders', '500002', 'J06T691NGE', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T691NGE', 1, '', '2022-10-06 11:32:59'),
(31, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 8, 'orders', '500001', 'J06T72Y9DI', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T72Y9DI', 1, '', '2022-10-06 12:12:55'),
(32, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 8, 'orders', '700001', 'J06T72Y9DI', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T72Y9DI', 1, '', '2022-10-06 12:12:55'),
(33, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 8, 'orders', '500002', 'J06T72Y9DI', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T72Y9DI', 1, '', '2022-10-06 12:12:55'),
(34, 1, 3, 1, 28, 7, 1, NULL, 0, 10, 7, 'order_payments', '9689329', 'J06T72Y9DI', 'NA', 100000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale Payment: J06T72Y9DI', 1, '', '2022-10-06 12:12:55'),
(35, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 8, 'orders', '700001', 'J06T72Y9DI', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T72Y9DI', 1, '', '2022-10-06 12:12:55'),
(36, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 8, 'orders', '500002', 'J06T72Y9DI', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T72Y9DI', 1, '', '2022-10-06 12:12:55'),
(37, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 9, 'orders', '500001', 'J06T8806VX', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T8806VX', 1, '', '2022-10-06 12:15:40'),
(38, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 9, 'orders', '700001', 'J06T8806VX', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T8806VX', 1, '', '2022-10-06 12:15:40'),
(39, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 9, 'orders', '500002', 'J06T8806VX', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T8806VX', 1, '', '2022-10-06 12:15:40'),
(40, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 9, 'orders', '700001', 'J06T8806VX', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T8806VX', 1, '', '2022-10-06 12:15:40'),
(41, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 9, 'orders', '500002', 'J06T8806VX', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T8806VX', 1, '', '2022-10-06 12:15:40'),
(42, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 10, 'orders', '500001', 'J06T9MGWV7', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T9MGWV7', 1, '', '2022-10-06 12:16:21'),
(43, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 10, 'orders', '700001', 'J06T9MGWV7', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T9MGWV7', 1, '', '2022-10-06 12:16:21'),
(44, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 10, 'orders', '500002', 'J06T9MGWV7', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T9MGWV7', 1, '', '2022-10-06 12:16:21'),
(45, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 10, 'orders', '700001', 'J06T9MGWV7', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T9MGWV7', 1, '', '2022-10-06 12:16:21'),
(46, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 10, 'orders', '500002', 'J06T9MGWV7', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T9MGWV7', 1, '', '2022-10-06 12:16:21'),
(47, 1, 1973, 1, 28, 7, 1, NULL, 397, 10, 11, 'orders', '500001', 'J06T10AWL6', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T10AWL6', 1, '', '2022-10-06 12:17:45'),
(48, 1, 1971, 4, 27, 7, 1, NULL, 397, 10, 11, 'orders', '700001', 'J06T10AWL6', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T10AWL6', 1, '', '2022-10-06 12:17:45'),
(49, 1, 1974, 1, 28, 7, 1, NULL, 397, 10, 11, 'orders', '500002', 'J06T10AWL6', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T10AWL6', 1, '', '2022-10-06 12:17:45'),
(50, 1, 1971, 4, 27, 7, 1, NULL, 397, 10, 11, 'orders', '700001', 'J06T10AWL6', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T10AWL6', 1, '', '2022-10-06 12:17:45'),
(51, 1, 1974, 1, 28, 7, 1, NULL, 397, 10, 11, 'orders', '500002', 'J06T10AWL6', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T10AWL6', 1, '', '2022-10-06 12:17:45'),
(52, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 12, 'orders', '500001', 'J06T110YS5', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T110YS5', 1, '', '2022-10-06 12:18:34'),
(53, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 12, 'orders', '700001', 'J06T110YS5', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T110YS5', 1, '', '2022-10-06 12:18:34'),
(54, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 12, 'orders', '500002', 'J06T110YS5', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T110YS5', 1, '', '2022-10-06 12:18:34'),
(55, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 12, 'orders', '700001', 'J06T110YS5', 'NA', 50000.00, NULL, 'dr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T110YS5', 1, '', '2022-10-06 12:18:34'),
(56, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 12, 'orders', '500002', 'J06T110YS5', 'NA', 50000.00, NULL, 'cr', NULL, '2022-10-06', 0, 0, 0, NULL, 'New Sale: J06T110YS5', 1, '', '2022-10-06 12:18:34'),
(57, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 13, 'orders', '500001', 'J07T12DNKV', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T12DNKV', 1, '', '2022-10-07 10:53:37'),
(58, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 13, 'orders', '700001', 'J07T12DNKV', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T12DNKV', 1, '', '2022-10-07 10:53:37'),
(59, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 13, 'orders', '500002', 'J07T12DNKV', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T12DNKV', 1, '', '2022-10-07 10:53:37'),
(60, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 13, 'orders', '700001', 'J07T12DNKV', 'NA', 25000.00, NULL, 'dr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T12DNKV', 1, '', '2022-10-07 10:53:37'),
(61, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 13, 'orders', '500002', 'J07T12DNKV', 'NA', 25000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T12DNKV', 1, '', '2022-10-07 10:53:37'),
(62, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 14, 'orders', '500001', 'J07T133K4A', 'NA', 116000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(63, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 14, 'orders', '700001', 'J07T133K4A', 'NA', 116000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(64, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 14, 'orders', '500002', 'J07T133K4A', 'NA', 116000.00, NULL, 'dr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(65, 1, 1978, 5, 30, 7, 1, NULL, 94, 10, 14, 'orders', '600003', 'J07T133K4A', 'NA', 16000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(66, 1, 3, 1, 28, 7, 1, NULL, 94, 10, 13, 'order_payments', '9689329', 'J07T133K4A', 'NA', 1000000.00, NULL, 'dr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale Payment: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(67, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 14, 'orders', '700001', 'J07T133K4A', 'NA', 116000.00, NULL, 'dr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(68, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 14, 'orders', '500002', 'J07T133K4A', 'NA', 116000.00, NULL, 'cr', NULL, '2022-10-07', 0, 0, 0, NULL, 'New Sale: J07T133K4A', 1, '', '2022-10-07 11:08:09'),
(69, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 15, 'orders', '500001', 'J10T14IL2D', '', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T14IL2D', 1, '', '2022-10-10 05:34:27'),
(70, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 15, 'orders', '700001', 'J10T14IL2D', '', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T14IL2D', 1, '', '2022-10-10 05:34:27'),
(71, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 15, 'orders', '500002', 'J10T14IL2D', '', 50000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T14IL2D', 1, '', '2022-10-10 05:34:27'),
(72, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 16, 'orders', '500001', 'J10T15CKHR', '', 116000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T15CKHR', 1, '', '2022-10-10 05:51:01'),
(73, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 16, 'orders', '700001', 'J10T15CKHR', '', 116000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T15CKHR', 1, '', '2022-10-10 05:51:01'),
(74, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 16, 'orders', '500002', 'J10T15CKHR', '', 116000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T15CKHR', 1, '', '2022-10-10 05:51:01'),
(75, 1, 1978, 5, 30, 7, 1, NULL, 0, 10, 16, 'orders', '600003', 'J10T15CKHR', '', 16000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T15CKHR', 1, '', '2022-10-10 05:51:01'),
(76, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 16, 'orders', '700001', 'J10T15CKHR', '', 116000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T15CKHR', 1, '', '2022-10-10 05:51:01'),
(77, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 16, 'orders', '500002', 'J10T15CKHR', '', 116000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T15CKHR', 1, '', '2022-10-10 05:51:01'),
(78, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 17, 'orders', '500001', 'J10T165RNQ', '', 34535.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T165RNQ', 1, '', '2022-10-10 05:52:42'),
(79, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 17, 'orders', '700001', 'J10T165RNQ', '', 34535.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T165RNQ', 1, '', '2022-10-10 05:52:42'),
(80, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 17, 'orders', '500002', 'J10T165RNQ', '', 34535.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T165RNQ', 1, '', '2022-10-10 05:52:42'),
(81, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 17, 'orders', '700001', 'J10T165RNQ', '', 34535.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T165RNQ', 1, '', '2022-10-10 05:52:42'),
(82, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 17, 'orders', '500002', 'J10T165RNQ', '', 34535.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T165RNQ', 1, '', '2022-10-10 05:52:42'),
(83, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 18, 'orders', '500001', 'J10T17321D', '', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T17321D', 1, '', '2022-10-10 05:57:08'),
(84, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 18, 'orders', '700001', 'J10T17321D', '', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T17321D', 1, '', '2022-10-10 05:57:08'),
(85, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 18, 'orders', '500002', 'J10T17321D', '', 50000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T17321D', 1, '', '2022-10-10 05:57:08'),
(86, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 18, 'orders', '700001', 'J10T17321D', '', 50000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T17321D', 1, '', '2022-10-10 05:57:08'),
(87, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 18, 'orders', '500002', 'J10T17321D', '', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T17321D', 1, '', '2022-10-10 05:57:08'),
(88, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 19, 'orders', '500001', 'J10T185UER', '70000', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T185UER', 1, '', '2022-10-10 06:00:29'),
(89, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 19, 'orders', '700001', 'J10T185UER', '70000', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T185UER', 1, '', '2022-10-10 06:00:29'),
(90, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 19, 'orders', '500002', 'J10T185UER', '70000', 50000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T185UER', 1, '', '2022-10-10 06:00:29'),
(91, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 19, 'orders', '700001', 'J10T185UER', '70000', 50000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T185UER', 1, '', '2022-10-10 06:00:29'),
(92, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 19, 'orders', '500002', 'J10T185UER', '70000', 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T185UER', 1, '', '2022-10-10 06:00:29'),
(93, 1, 1973, 1, 28, 7, 1, NULL, 397, 10, 20, 'orders', '500001', 'J10T19N2Y6', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T19N2Y6', 1, '', '2022-10-10 06:14:40'),
(94, 1, 1971, 4, 27, 7, 1, NULL, 397, 10, 20, 'orders', '700001', 'J10T19N2Y6', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T19N2Y6', 1, '', '2022-10-10 06:14:40'),
(95, 1, 1974, 1, 28, 7, 1, NULL, 397, 10, 20, 'orders', '500002', 'J10T19N2Y6', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T19N2Y6', 1, '', '2022-10-10 06:14:40'),
(96, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 21, 'orders', '500001', 'J10T20WLUD', NULL, 34535.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T20WLUD', 1, '', '2022-10-10 06:49:46'),
(97, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 21, 'orders', '700001', 'J10T20WLUD', NULL, 34535.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T20WLUD', 1, '', '2022-10-10 06:49:46'),
(98, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 21, 'orders', '500002', 'J10T20WLUD', NULL, 34535.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T20WLUD', 1, '', '2022-10-10 06:49:46'),
(99, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 22, 'orders', '500001', 'J10T21YR8J', NULL, 166000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T21YR8J', 1, '', '2022-10-10 07:54:14'),
(100, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 22, 'orders', '700001', 'J10T21YR8J', NULL, 166000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T21YR8J', 1, '', '2022-10-10 07:54:14'),
(101, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 22, 'orders', '500002', 'J10T21YR8J', NULL, 166000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T21YR8J', 1, '', '2022-10-10 07:54:14'),
(102, 1, 1978, 5, 30, 7, 1, NULL, 91, 10, 22, 'orders', '600003', 'J10T21YR8J', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T21YR8J', 1, '', '2022-10-10 07:54:14'),
(103, 1, 1973, 1, 28, 7, 1, NULL, 397, 10, 23, 'orders', '500001', 'J10T225NJ3', NULL, 80000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T225NJ3', 1, '', '2022-10-10 08:42:31'),
(104, 1, 1971, 4, 27, 7, 1, NULL, 397, 10, 23, 'orders', '700001', 'J10T225NJ3', NULL, 80000.00, NULL, 'cr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T225NJ3', 1, '', '2022-10-10 08:42:31'),
(105, 1, 1974, 1, 28, 7, 1, NULL, 397, 10, 23, 'orders', '500002', 'J10T225NJ3', NULL, 80000.00, NULL, 'dr', NULL, '2022-10-10', 0, 0, 0, NULL, 'New Sale: J10T225NJ3', 1, '', '2022-10-10 08:42:31'),
(106, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 24, 'orders', '500001', 'J19T23GX4H', NULL, 30000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T23GX4H', 1, '', '2022-10-19 06:32:55'),
(107, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 24, 'orders', '700001', 'J19T23GX4H', NULL, 30000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T23GX4H', 1, '', '2022-10-19 06:32:55'),
(108, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 24, 'orders', '500002', 'J19T23GX4H', NULL, 30000.00, NULL, 'dr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T23GX4H', 1, '', '2022-10-19 06:32:55'),
(109, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 25, 'orders', '500001', 'J19T24VYGS', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T24VYGS', 1, '', '2022-10-19 06:33:31'),
(110, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 25, 'orders', '700001', 'J19T24VYGS', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T24VYGS', 1, '', '2022-10-19 06:33:31'),
(111, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 25, 'orders', '500002', 'J19T24VYGS', NULL, 116000.00, NULL, 'dr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T24VYGS', 1, '', '2022-10-19 06:33:31'),
(112, 1, 1978, 5, 30, 7, 1, NULL, 91, 10, 25, 'orders', '600003', 'J19T24VYGS', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T24VYGS', 1, '', '2022-10-19 06:33:31'),
(113, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 26, 'orders', '500001', 'J19T256FJY', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T256FJY', 1, '', '2022-10-19 08:46:50'),
(114, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 26, 'orders', '700001', 'J19T256FJY', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T256FJY', 1, '', '2022-10-19 08:46:50'),
(115, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 26, 'orders', '500002', 'J19T256FJY', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-19', 0, 0, 0, NULL, 'New Sale: J19T256FJY', 1, '', '2022-10-19 08:46:50'),
(116, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 27, 'orders', '500001', 'J21TPBLJ02', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TPBLJ02', 1, '', '2022-10-21 07:28:21'),
(117, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 27, 'orders', '700001', 'J21TPBLJ02', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TPBLJ02', 1, '', '2022-10-21 07:28:21'),
(118, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 27, 'orders', '500002', 'J21TPBLJ02', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TPBLJ02', 1, '', '2022-10-21 07:28:21'),
(119, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 28, 'orders', '500001', 'J21T27LHZF', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T27LHZF', 1, '', '2022-10-21 07:32:25'),
(120, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 28, 'orders', '700001', 'J21T27LHZF', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T27LHZF', 1, '', '2022-10-21 07:32:25'),
(121, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 28, 'orders', '500002', 'J21T27LHZF', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T27LHZF', 1, '', '2022-10-21 07:32:25'),
(122, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 29, 'orders', '500001', 'J21T719KUV', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T719KUV', 1, '', '2022-10-21 07:37:17'),
(123, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 29, 'orders', '700001', 'J21T719KUV', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T719KUV', 1, '', '2022-10-21 07:37:17'),
(124, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 29, 'orders', '500002', 'J21T719KUV', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T719KUV', 1, '', '2022-10-21 07:37:17'),
(125, 1, 1973, 1, 28, 7, 1, NULL, 0, 10, 30, 'orders', '500001', 'J21T2997AO', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T2997AO', 1, '', '2022-10-21 07:39:37'),
(126, 1, 1971, 4, 27, 7, 1, NULL, 0, 10, 30, 'orders', '700001', 'J21T2997AO', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T2997AO', 1, '', '2022-10-21 07:39:37'),
(127, 1, 1974, 1, 28, 7, 1, NULL, 0, 10, 30, 'orders', '500002', 'J21T2997AO', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T2997AO', 1, '', '2022-10-21 07:39:37'),
(128, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 31, 'orders', '500001', 'J21T30EGMJ', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T30EGMJ', 1, '', '2022-10-21 07:40:23'),
(129, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 31, 'orders', '700001', 'J21T30EGMJ', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T30EGMJ', 1, '', '2022-10-21 07:40:23'),
(130, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 31, 'orders', '500002', 'J21T30EGMJ', NULL, 116000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T30EGMJ', 1, '', '2022-10-21 07:40:23'),
(131, 1, 1978, 5, 30, 7, 1, NULL, 91, 10, 31, 'orders', '600003', 'J21T30EGMJ', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T30EGMJ', 1, '', '2022-10-21 07:40:23'),
(132, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 32, 'orders', '500001', 'J21TQ48Y0B', NULL, 166000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TQ48Y0B', 1, '', '2022-10-21 08:55:44'),
(133, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 32, 'orders', '700001', 'J21TQ48Y0B', NULL, 166000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TQ48Y0B', 1, '', '2022-10-21 08:55:44'),
(134, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 32, 'orders', '500002', 'J21TQ48Y0B', NULL, 166000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TQ48Y0B', 1, '', '2022-10-21 08:55:44'),
(135, 1, 1978, 5, 30, 7, 1, NULL, 91, 10, 32, 'orders', '600003', 'J21TQ48Y0B', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TQ48Y0B', 1, '', '2022-10-21 08:55:44'),
(136, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 33, 'orders', '500001', 'J21T3239L7', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T3239L7', 1, '', '2022-10-21 08:59:14'),
(137, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 33, 'orders', '700001', 'J21T3239L7', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T3239L7', 1, '', '2022-10-21 08:59:14'),
(138, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 33, 'orders', '500002', 'J21T3239L7', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T3239L7', 1, '', '2022-10-21 08:59:14'),
(139, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 34, 'orders', '500001', 'J21T333FW9', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T333FW9', 1, '', '2022-10-21 09:00:16'),
(140, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 34, 'orders', '700001', 'J21T333FW9', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T333FW9', 1, '', '2022-10-21 09:00:16'),
(141, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 34, 'orders', '500002', 'J21T333FW9', NULL, 116000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T333FW9', 1, '', '2022-10-21 09:00:16'),
(142, 1, 1978, 5, 30, 7, 1, NULL, 91, 10, 34, 'orders', '600003', 'J21T333FW9', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T333FW9', 1, '', '2022-10-21 09:00:16'),
(143, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 35, 'orders', '500001', 'J21T34B36T', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T34B36T', 1, '', '2022-10-21 09:00:45'),
(144, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 35, 'orders', '700001', 'J21T34B36T', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T34B36T', 1, '', '2022-10-21 09:00:45'),
(145, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 35, 'orders', '500002', 'J21T34B36T', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T34B36T', 1, '', '2022-10-21 09:00:45'),
(146, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 36, 'orders', '500001', 'J21TBZWV4C', NULL, 146000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TBZWV4C', 1, '', '2022-10-21 09:09:15'),
(147, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 36, 'orders', '700001', 'J21TBZWV4C', NULL, 146000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TBZWV4C', 1, '', '2022-10-21 09:09:15'),
(148, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 36, 'orders', '500002', 'J21TBZWV4C', NULL, 146000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TBZWV4C', 1, '', '2022-10-21 09:09:15'),
(149, 1, 1978, 5, 30, 7, 1, NULL, 94, 10, 36, 'orders', '600003', 'J21TBZWV4C', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21TBZWV4C', 1, '', '2022-10-21 09:09:15'),
(150, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 37, 'orders', '500001', 'J21T36D23G', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T36D23G', 1, '', '2022-10-21 09:42:58'),
(151, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 37, 'orders', '700001', 'J21T36D23G', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T36D23G', 1, '', '2022-10-21 09:42:58'),
(152, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 37, 'orders', '500002', 'J21T36D23G', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T36D23G', 1, '', '2022-10-21 09:42:58'),
(153, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 38, 'orders', '500001', 'J21T3768EH', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T3768EH', 1, '', '2022-10-21 12:11:06'),
(154, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 38, 'orders', '700001', 'J21T3768EH', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T3768EH', 1, '', '2022-10-21 12:11:06'),
(155, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 38, 'orders', '500002', 'J21T3768EH', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T3768EH', 1, '', '2022-10-21 12:11:06'),
(156, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 39, 'orders', '500001', 'J21T38D82W', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T38D82W', 1, '', '2022-10-21 13:54:52'),
(157, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 39, 'orders', '700001', 'J21T38D82W', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T38D82W', 1, '', '2022-10-21 13:54:52'),
(158, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 39, 'orders', '500002', 'J21T38D82W', NULL, 116000.00, NULL, 'dr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T38D82W', 1, '', '2022-10-21 13:54:52'),
(159, 1, 1978, 5, 30, 7, 1, NULL, 94, 10, 39, 'orders', '600003', 'J21T38D82W', NULL, 32000.00, NULL, 'cr', NULL, '2022-10-21', 0, 0, 0, NULL, 'New Sale: J21T38D82W', 1, '', '2022-10-21 13:54:52'),
(160, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 40, 'orders', '500001', 'J24T396WCV', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T396WCV', 1, '', '2022-10-24 06:03:08'),
(161, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 40, 'orders', '700001', 'J24T396WCV', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T396WCV', 1, '', '2022-10-24 06:03:08'),
(162, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 40, 'orders', '500002', 'J24T396WCV', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T396WCV', 1, '', '2022-10-24 06:03:08'),
(163, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 41, 'orders', '500001', 'J24T40AS5W', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T40AS5W', 1, '', '2022-10-24 06:25:43'),
(164, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 41, 'orders', '700001', 'J24T40AS5W', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T40AS5W', 1, '', '2022-10-24 06:25:43'),
(165, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 41, 'orders', '500002', 'J24T40AS5W', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T40AS5W', 1, '', '2022-10-24 06:25:43'),
(166, 1, 1973, 1, 28, 7, 1, NULL, 397, 10, 42, 'orders', '500001', 'J24TVFCGSB', NULL, 166000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24TVFCGSB', 1, '', '2022-10-24 06:30:13'),
(167, 1, 1971, 4, 27, 7, 1, NULL, 397, 10, 42, 'orders', '700001', 'J24TVFCGSB', NULL, 166000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24TVFCGSB', 1, '', '2022-10-24 06:30:13'),
(168, 1, 1974, 1, 28, 7, 1, NULL, 397, 10, 42, 'orders', '500002', 'J24TVFCGSB', NULL, 166000.00, NULL, 'dr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24TVFCGSB', 1, '', '2022-10-24 06:30:13'),
(169, 1, 1978, 5, 30, 7, 1, NULL, 397, 10, 42, 'orders', '600003', 'J24TVFCGSB', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24TVFCGSB', 1, '', '2022-10-24 06:30:13'),
(170, 1, 1973, 1, 28, 7, 1, NULL, 91, 10, 43, 'orders', '500001', 'J24T426CN4', NULL, 30000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T426CN4', 1, '', '2022-10-24 06:32:29'),
(171, 1, 1971, 4, 27, 7, 1, NULL, 91, 10, 43, 'orders', '700001', 'J24T426CN4', NULL, 30000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T426CN4', 1, '', '2022-10-24 06:32:29'),
(172, 1, 1974, 1, 28, 7, 1, NULL, 91, 10, 43, 'orders', '500002', 'J24T426CN4', NULL, 30000.00, NULL, 'dr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T426CN4', 1, '', '2022-10-24 06:32:29'),
(173, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 44, 'orders', '500001', 'J24T4308NU', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T4308NU', 1, '', '2022-10-24 07:07:05'),
(174, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 44, 'orders', '700001', 'J24T4308NU', NULL, 50000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T4308NU', 1, '', '2022-10-24 07:07:05'),
(175, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 44, 'orders', '500002', 'J24T4308NU', NULL, 50000.00, NULL, 'dr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T4308NU', 1, '', '2022-10-24 07:07:05'),
(176, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 45, 'orders', '500001', 'J24T44TSQ8', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T44TSQ8', 1, '', '2022-10-24 07:07:27'),
(177, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 45, 'orders', '700001', 'J24T44TSQ8', NULL, 116000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T44TSQ8', 1, '', '2022-10-24 07:07:27'),
(178, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 45, 'orders', '500002', 'J24T44TSQ8', NULL, 116000.00, NULL, 'dr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T44TSQ8', 1, '', '2022-10-24 07:07:27'),
(179, 1, 1978, 5, 30, 7, 1, NULL, 94, 10, 45, 'orders', '600003', 'J24T44TSQ8', NULL, 16000.00, NULL, 'cr', NULL, '2022-10-24', 0, 0, 0, NULL, 'New Sale: J24T44TSQ8', 1, '', '2022-10-24 07:07:27'),
(0, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 0, 'orders', '500001', 'J23T454Z7V', NULL, 50000.00, NULL, 'cr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T454Z7V', 1, '', '2022-11-23 08:44:22'),
(0, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 0, 'orders', '700001', 'J23T454Z7V', NULL, 50000.00, NULL, 'cr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T454Z7V', 1, '', '2022-11-23 08:44:22'),
(0, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 0, 'orders', '500002', 'J23T454Z7V', NULL, 50000.00, NULL, 'dr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T454Z7V', 1, '', '2022-11-23 08:44:22'),
(0, 1, 1973, 1, 28, 7, 1, NULL, 94, 10, 51, 'orders', '500001', 'J23T46K532', NULL, 116000.00, NULL, 'cr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T46K532', 1, '', '2022-11-23 08:51:23'),
(0, 1, 1971, 4, 27, 7, 1, NULL, 94, 10, 51, 'orders', '700001', 'J23T46K532', NULL, 116000.00, NULL, 'cr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T46K532', 1, '', '2022-11-23 08:51:23'),
(0, 1, 1974, 1, 28, 7, 1, NULL, 94, 10, 51, 'orders', '500002', 'J23T46K532', NULL, 116000.00, NULL, 'dr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T46K532', 1, '', '2022-11-23 08:51:23'),
(0, 1, 1978, 5, 30, 7, 1, NULL, 94, 10, 51, 'orders', '600003', 'J23T46K532', NULL, 16000.00, NULL, 'cr', NULL, '2022-11-23', 0, 0, 0, NULL, 'New Sale: J23T46K532', 1, '', '2022-11-23 08:51:23'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 29, 'orders', '500001', 'J24T25MKD7', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T25MKD7', 4, '', '2022-11-24 09:53:23'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 29, 'orders', '700001', 'J24T25MKD7', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T25MKD7', 4, '', '2022-11-24 09:53:23'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 29, 'orders', '500002', 'J24T25MKD7', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T25MKD7', 4, '', '2022-11-24 09:53:23'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 30, 'orders', '500001', 'J24T29PZH3', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T29PZH3', 4, '', '2022-11-24 09:53:43'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 30, 'orders', '700001', 'J24T29PZH3', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T29PZH3', 4, '', '2022-11-24 09:53:43'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 30, 'orders', '500002', 'J24T29PZH3', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T29PZH3', 4, '', '2022-11-24 09:53:43'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 31, 'orders', '500001', 'J24T30AVMF', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T30AVMF', 4, '', '2022-11-24 09:54:40'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 31, 'orders', '700001', 'J24T30AVMF', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T30AVMF', 4, '', '2022-11-24 09:54:40'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 31, 'orders', '500002', 'J24T30AVMF', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T30AVMF', 4, '', '2022-11-24 09:54:40'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 41, 'orders', '500001', 'J24TJM1BPE', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24TJM1BPE', 4, '', '2022-11-24 10:17:58'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 41, 'orders', '700001', 'J24TJM1BPE', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24TJM1BPE', 4, '', '2022-11-24 10:17:58'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 41, 'orders', '500002', 'J24TJM1BPE', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24TJM1BPE', 4, '', '2022-11-24 10:17:58'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 42, 'orders', '500001', 'J24T414LQG', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T414LQG', 4, '', '2022-11-24 10:18:00'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 42, 'orders', '700001', 'J24T414LQG', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T414LQG', 4, '', '2022-11-24 10:18:00'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 42, 'orders', '500002', 'J24T414LQG', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T414LQG', 4, '', '2022-11-24 10:18:00'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 43, 'orders', '500001', 'J24T42Z4MG', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T42Z4MG', 4, '', '2022-11-24 10:18:00'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 43, 'orders', '700001', 'J24T42Z4MG', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T42Z4MG', 4, '', '2022-11-24 10:18:00'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 43, 'orders', '500002', 'J24T42Z4MG', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T42Z4MG', 4, '', '2022-11-24 10:18:00'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 44, 'orders', '500001', 'J24T439PS3', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T439PS3', 4, '', '2022-11-24 10:18:01'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 44, 'orders', '700001', 'J24T439PS3', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T439PS3', 4, '', '2022-11-24 10:18:01'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 44, 'orders', '500002', 'J24T439PS3', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T439PS3', 4, '', '2022-11-24 10:18:01'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 45, 'orders', '500001', 'J24T448GXU', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T448GXU', 4, '', '2022-11-24 10:18:02'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 45, 'orders', '700001', 'J24T448GXU', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T448GXU', 4, '', '2022-11-24 10:18:02'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 45, 'orders', '500002', 'J24T448GXU', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T448GXU', 4, '', '2022-11-24 10:18:02'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 46, 'orders', '500001', 'J24T45SPGU', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T45SPGU', 4, '', '2022-11-24 10:18:02'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 46, 'orders', '700001', 'J24T45SPGU', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T45SPGU', 4, '', '2022-11-24 10:18:02'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 46, 'orders', '500002', 'J24T45SPGU', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T45SPGU', 4, '', '2022-11-24 10:18:02'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 3, 10, 47, 'orders', '500001', 'J24T468OIJ', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T468OIJ', 4, '', '2022-11-24 10:22:44'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 3, 10, 47, 'orders', '700001', 'J24T468OIJ', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T468OIJ', 4, '', '2022-11-24 10:22:44'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 3, 10, 47, 'orders', '500002', 'J24T468OIJ', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T468OIJ', 4, '', '2022-11-24 10:22:44'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 3, 10, 48, 'orders', '500001', 'J24T47FS5K', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T47FS5K', 4, '', '2022-11-24 10:22:47'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 3, 10, 48, 'orders', '700001', 'J24T47FS5K', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T47FS5K', 4, '', '2022-11-24 10:22:47'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 3, 10, 48, 'orders', '500002', 'J24T47FS5K', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T47FS5K', 4, '', '2022-11-24 10:22:47'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 3, 10, 49, 'orders', '500001', 'J24T48XUY5', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T48XUY5', 4, '', '2022-11-24 10:22:47'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 3, 10, 49, 'orders', '700001', 'J24T48XUY5', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T48XUY5', 4, '', '2022-11-24 10:22:47'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 3, 10, 49, 'orders', '500002', 'J24T48XUY5', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T48XUY5', 4, '', '2022-11-24 10:22:47'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 3, 10, 50, 'orders', '500001', 'J24T49R3B2', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T49R3B2', 4, '', '2022-11-24 10:22:50'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 3, 10, 50, 'orders', '700001', 'J24T49R3B2', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T49R3B2', 4, '', '2022-11-24 10:22:50'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 3, 10, 50, 'orders', '500002', 'J24T49R3B2', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T49R3B2', 4, '', '2022-11-24 10:22:50'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 51, 'orders', '500001', 'J24T50S7TK', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T50S7TK', 4, '', '2022-11-24 10:26:45'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 51, 'orders', '700001', 'J24T50S7TK', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T50S7TK', 4, '', '2022-11-24 10:26:45'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 51, 'orders', '500002', 'J24T50S7TK', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T50S7TK', 4, '', '2022-11-24 10:26:45'),
(0, 2, 1973, 1, 28, 0, 1, NULL, 5, 10, 52, 'orders', '500001', 'J24T51GW0L', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T51GW0L', 4, '', '2022-11-24 10:27:42'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 52, 'orders', '700001', 'J24T51GW0L', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T51GW0L', 4, '', '2022-11-24 10:27:42'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 52, 'orders', '500002', 'J24T51GW0L', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T51GW0L', 4, '', '2022-11-24 10:27:42'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 53, 'orders', '500001', 'J24T524IKG', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T524IKG', 4, '', '2022-11-24 10:28:18'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 53, 'orders', '700001', 'J24T524IKG', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T524IKG', 4, '', '2022-11-24 10:28:18'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 53, 'orders', '500002', 'J24T524IKG', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T524IKG', 4, '', '2022-11-24 10:28:18'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 54, 'orders', '500001', 'J24T530EZA', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T530EZA', 4, '', '2022-11-24 10:29:19'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 54, 'orders', '700001', 'J24T530EZA', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T530EZA', 4, '', '2022-11-24 10:29:19'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 54, 'orders', '500002', 'J24T530EZA', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T530EZA', 4, '', '2022-11-24 10:29:19'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 55, 'orders', '500001', 'J24T54E0F1', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T54E0F1', 4, '', '2022-11-24 10:29:33'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 55, 'orders', '700001', 'J24T54E0F1', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T54E0F1', 4, '', '2022-11-24 10:29:33'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 55, 'orders', '500002', 'J24T54E0F1', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T54E0F1', 4, '', '2022-11-24 10:29:33'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 56, 'orders', '500001', 'J24T550KUD', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T550KUD', 4, '', '2022-11-24 10:29:52'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 56, 'orders', '700001', 'J24T550KUD', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T550KUD', 4, '', '2022-11-24 10:29:52'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 56, 'orders', '500002', 'J24T550KUD', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T550KUD', 4, '', '2022-11-24 10:29:52'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 57, 'orders', '500001', 'J24T56B0ZU', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T56B0ZU', 4, '', '2022-11-24 10:30:08'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 57, 'orders', '700001', 'J24T56B0ZU', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T56B0ZU', 4, '', '2022-11-24 10:30:08'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 57, 'orders', '500002', 'J24T56B0ZU', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T56B0ZU', 4, '', '2022-11-24 10:30:08'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 58, 'orders', '500001', 'J24T57W7B9', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T57W7B9', 4, '', '2022-11-24 10:30:36'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 58, 'orders', '700001', 'J24T57W7B9', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T57W7B9', 4, '', '2022-11-24 10:30:36'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 58, 'orders', '500002', 'J24T57W7B9', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T57W7B9', 4, '', '2022-11-24 10:30:36'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 61, 'orders', '500001', 'J24TA125NZ', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24TA125NZ', 4, '', '2022-11-24 10:39:50'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 61, 'orders', '700001', 'J24TA125NZ', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24TA125NZ', 4, '', '2022-11-24 10:39:50'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 61, 'orders', '500002', 'J24TA125NZ', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24TA125NZ', 4, '', '2022-11-24 10:39:50'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 62, 'orders', '500001', 'J24T613D5K', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T613D5K', 4, '', '2022-11-24 10:41:42'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 62, 'orders', '700001', 'J24T613D5K', NULL, 3000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T613D5K', 4, '', '2022-11-24 10:41:42');
INSERT INTO `vouchers` (`voucher_id`, `org_id`, `account_id`, `account_type_id`, `subaccount_type_id`, `fiscal_year_id`, `term_id`, `student_id`, `customer_supplier_id`, `shift_id`, `table_id`, `table_name`, `account_code`, `voucher_code`, `reference`, `voucher_amount`, `voucher_balance`, `voucher_type`, `opening_closing_balance`, `transaction_date`, `is_duplicate`, `is_ignore`, `is_paid`, `voucher_category`, `narrative`, `created_by`, `approved_by`, `time_stamp`) VALUES
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 62, 'orders', '500002', 'J24T613D5K', NULL, 3000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T613D5K', 4, '', '2022-11-24 10:41:42'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 63, 'orders', '500001', 'J24T62YQGW', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T62YQGW', 4, '', '2022-11-24 10:47:30'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 63, 'orders', '700001', 'J24T62YQGW', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T62YQGW', 4, '', '2022-11-24 10:47:30'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 63, 'orders', '500002', 'J24T62YQGW', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T62YQGW', 4, '', '2022-11-24 10:47:30'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 64, 'orders', '500001', 'J24T636M54', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T636M54', 4, '', '2022-11-24 10:47:32'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 64, 'orders', '700001', 'J24T636M54', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T636M54', 4, '', '2022-11-24 10:47:32'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 64, 'orders', '500002', 'J24T636M54', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T636M54', 4, '', '2022-11-24 10:47:32'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 65, 'orders', '500001', 'J24T64YGPC', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T64YGPC', 4, '', '2022-11-24 10:47:32'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 65, 'orders', '700001', 'J24T64YGPC', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T64YGPC', 4, '', '2022-11-24 10:47:32'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 65, 'orders', '500002', 'J24T64YGPC', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T64YGPC', 4, '', '2022-11-24 10:47:32'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 66, 'orders', '500001', 'J24T657TZL', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T657TZL', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 66, 'orders', '700001', 'J24T657TZL', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T657TZL', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 66, 'orders', '500002', 'J24T657TZL', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T657TZL', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 67, 'orders', '500001', 'J24T66E1QG', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T66E1QG', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 67, 'orders', '700001', 'J24T66E1QG', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T66E1QG', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 67, 'orders', '500002', 'J24T66E1QG', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T66E1QG', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 68, 'orders', '500001', 'J24T67YV5N', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T67YV5N', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 68, 'orders', '700001', 'J24T67YV5N', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T67YV5N', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 68, 'orders', '500002', 'J24T67YV5N', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T67YV5N', 4, '', '2022-11-24 10:47:33'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 5, 10, 69, 'orders', '500001', 'J24T68CHFM', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T68CHFM', 4, '', '2022-11-24 10:48:09'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 5, 10, 69, 'orders', '700001', 'J24T68CHFM', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T68CHFM', 4, '', '2022-11-24 10:48:09'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 5, 10, 69, 'orders', '500002', 'J24T68CHFM', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T68CHFM', 4, '', '2022-11-24 10:48:09'),
(0, 2, 1973, 1, 28, 1, 1, NULL, 0, 10, 70, 'orders', '500001', 'J24T69HATX', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T69HATX', 4, '', '2022-11-24 10:50:29'),
(0, 2, 1971, 4, 27, 0, 1, NULL, 0, 10, 70, 'orders', '700001', 'J24T69HATX', NULL, 20000.00, NULL, 'cr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T69HATX', 4, '', '2022-11-24 10:50:29'),
(0, 2, 1974, 1, 28, 0, 1, NULL, 0, 10, 70, 'orders', '500002', 'J24T69HATX', NULL, 20000.00, NULL, 'dr', NULL, '2022-11-24', 0, 0, 0, NULL, 'New Sale: J24T69HATX', 4, '', '2022-11-24 10:50:29'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 3, 10, 71, 'orders', '500001', 'J25T63DIL2', NULL, 100000.00, NULL, 'cr', NULL, '2022-11-25', 0, 0, 0, NULL, 'New Sale: J25T63DIL2', 1, '', '2022-11-25 05:58:03'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 3, 10, 71, 'orders', '700001', 'J25T63DIL2', NULL, 100000.00, NULL, 'cr', NULL, '2022-11-25', 0, 0, 0, NULL, 'New Sale: J25T63DIL2', 1, '', '2022-11-25 05:58:03'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 3, 10, 71, 'orders', '500002', 'J25T63DIL2', NULL, 100000.00, NULL, 'dr', NULL, '2022-11-25', 0, 0, 0, NULL, 'New Sale: J25T63DIL2', 1, '', '2022-11-25 05:58:03'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 2, 10, 72, 'orders', '500001', 'J25T71J6KE', NULL, 100000.00, NULL, 'cr', NULL, '2022-11-25', 0, 0, 0, NULL, 'New Sale: J25T71J6KE', 1, '', '2022-11-25 10:51:54'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 2, 10, 72, 'orders', '700001', 'J25T71J6KE', NULL, 100000.00, NULL, 'cr', NULL, '2022-11-25', 0, 0, 0, NULL, 'New Sale: J25T71J6KE', 1, '', '2022-11-25 10:51:54'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 2, 10, 72, 'orders', '500002', 'J25T71J6KE', NULL, 100000.00, NULL, 'dr', NULL, '2022-11-25', 0, 0, 0, NULL, 'New Sale: J25T71J6KE', 1, '', '2022-11-25 10:51:54'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 2, 10, 73, 'orders', '500001', 'J02T72MBVX', NULL, 250000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: J02T72MBVX', 1, '', '2022-12-02 08:21:43'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 2, 10, 73, 'orders', '700001', 'J02T72MBVX', NULL, 250000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: J02T72MBVX', 1, '', '2022-12-02 08:21:43'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 2, 10, 73, 'orders', '500002', 'J02T72MBVX', NULL, 250000.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: J02T72MBVX', 1, '', '2022-12-02 08:21:43'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 3, 10, 74, 'orders', '500001', 'J02T73F47C', NULL, 250000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: J02T73F47C', 1, '', '2022-12-02 08:23:40'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 3, 10, 74, 'orders', '700001', 'J02T73F47C', NULL, 250000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: J02T73F47C', 1, '', '2022-12-02 08:23:40'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 3, 10, 74, 'orders', '500002', 'J02T73F47C', NULL, 250000.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: J02T73F47C', 1, '', '2022-12-02 08:23:40'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 2, 10, 75, 'orders', '500001', 'Sem/74/02/', NULL, 12000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/74/02/', 1, '', '2022-12-02 08:47:22'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 2, 10, 75, 'orders', '700001', 'Sem/74/02/', NULL, 12000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/74/02/', 1, '', '2022-12-02 08:47:22'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 2, 10, 75, 'orders', '500002', 'Sem/74/02/', NULL, 12000.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/74/02/', 1, '', '2022-12-02 08:47:22'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 3, 10, 76, 'orders', '500001', 'Sem/75/02/', NULL, 12000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/75/02/', 1, '', '2022-12-02 08:51:09'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 3, 10, 76, 'orders', '700001', 'Sem/75/02/', NULL, 12000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/75/02/', 1, '', '2022-12-02 08:51:09'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 3, 10, 76, 'orders', '500002', 'Sem/75/02/', NULL, 12000.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/75/02/', 1, '', '2022-12-02 08:51:09'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 2, 10, 77, 'orders', '500001', 'Sem/76/02/2022', NULL, 0.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/76/02/2022', 1, '', '2022-12-02 08:55:24'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 2, 10, 77, 'orders', '700001', 'Sem/76/02/2022', NULL, 0.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/76/02/2022', 1, '', '2022-12-02 08:55:24'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 2, 10, 77, 'orders', '500002', 'Sem/76/02/2022', NULL, 0.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: Sem/76/02/2022', 1, '', '2022-12-02 08:55:24'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 3, 10, 78, 'orders', '500001', 'SEM/22/02/77', NULL, 12000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: SEM/22/02/77', 1, '', '2022-12-02 09:00:10'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 3, 10, 78, 'orders', '700001', 'SEM/22/02/77', NULL, 12000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: SEM/22/02/77', 1, '', '2022-12-02 09:00:10'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 3, 10, 78, 'orders', '500002', 'SEM/22/02/77', NULL, 12000.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: SEM/22/02/77', 1, '', '2022-12-02 09:00:10'),
(0, 1, 1973, 1, 28, 1, 1, NULL, 2, 10, 79, 'orders', '500001', 'SEM/22/02/79', NULL, 250000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: SEM/22/02/79', 1, '', '2022-12-02 09:02:16'),
(0, 1, 1971, 4, 27, 0, 1, NULL, 2, 10, 79, 'orders', '700001', 'SEM/22/02/79', NULL, 250000.00, NULL, 'cr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: SEM/22/02/79', 1, '', '2022-12-02 09:02:16'),
(0, 1, 1974, 1, 28, 0, 1, NULL, 2, 10, 79, 'orders', '500002', 'SEM/22/02/79', NULL, 250000.00, NULL, 'dr', NULL, '2022-12-02', 0, 0, 0, NULL, 'New Sale: SEM/22/02/79', 1, '', '2022-12-02 09:02:16'),
(0, 9, 1973, 1, 28, 1, 1, NULL, 14, 10, 81, 'orders', '500001', 't1@/22/12/79', NULL, 10000.00, NULL, 'cr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/79', 13, '', '2022-12-12 13:46:01'),
(0, 9, 1971, 4, 27, 0, 1, NULL, 14, 10, 81, 'orders', '700001', 't1@/22/12/79', NULL, 10000.00, NULL, 'cr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/79', 13, '', '2022-12-12 13:46:01'),
(0, 9, 1974, 1, 28, 0, 1, NULL, 14, 10, 81, 'orders', '500002', 't1@/22/12/79', NULL, 10000.00, NULL, 'dr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/79', 13, '', '2022-12-12 13:46:01'),
(0, 9, 1973, 1, 28, 1, 1, NULL, 14, 10, 82, 'orders', '500001', 't1@/22/12/81', NULL, 10000.00, NULL, 'cr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/81', 13, '', '2022-12-12 13:46:42'),
(0, 9, 1971, 4, 27, 0, 1, NULL, 14, 10, 82, 'orders', '700001', 't1@/22/12/81', NULL, 10000.00, NULL, 'cr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/81', 13, '', '2022-12-12 13:46:42'),
(0, 9, 1974, 1, 28, 0, 1, NULL, 14, 10, 82, 'orders', '500002', 't1@/22/12/81', NULL, 10000.00, NULL, 'dr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/81', 13, '', '2022-12-12 13:46:42'),
(0, 9, 1973, 1, 28, 1, 1, NULL, 14, 10, 83, 'orders', '500001', 't1@/22/12/82', NULL, 10000.00, NULL, 'cr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/82', 13, '', '2022-12-12 13:50:41'),
(0, 9, 1971, 4, 27, 0, 1, NULL, 14, 10, 83, 'orders', '700001', 't1@/22/12/82', NULL, 10000.00, NULL, 'cr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/82', 13, '', '2022-12-12 13:50:41'),
(0, 9, 1974, 1, 28, 0, 1, NULL, 14, 10, 83, 'orders', '500002', 't1@/22/12/82', NULL, 10000.00, NULL, 'dr', NULL, '2022-12-12', 0, 0, 0, NULL, 'New Sale: t1@/22/12/82', 13, '', '2022-12-12 13:50:41');

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_accounts`
-- (See below for the actual view)
--
CREATE TABLE `vw_accounts` (
`account_id` int(11)
,`org_id` int(11)
,`account_type_id` int(11)
,`subaccount_type_id` int(11)
,`account_code` varchar(20)
,`account_name` varchar(50)
,`opening_balance` double(18,2)
,`is_votehead` tinyint(1)
,`is_studentaccount` tinyint(1)
,`is_key` tinyint(1)
,`student_id` int(11)
,`table_id` int(11)
,`table_name` varchar(30)
,`active` tinyint(1)
,`narrative` text
,`created_by` int(11)
,`time_stamp` timestamp
,`subaccount_type_name` varchar(30)
,`subaccount_type_code` varchar(20)
,`is_paymentmode` tinyint(1)
,`account_type_name` varchar(20)
,`account_type_code` varchar(5)
,`firstname` varchar(255)
,`secondname` varchar(50)
,`lastname` varchar(255)
,`email` varchar(255)
,`phone` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `vw_general_ledger`
--

CREATE TABLE `vw_general_ledger` (
  `voucher_id` int(11) DEFAULT NULL,
  `org_id` int(11) DEFAULT NULL,
  `term_id` int(11) DEFAULT NULL,
  `shift_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `account_type_id` int(11) DEFAULT NULL,
  `subaccount_type_id` int(11) DEFAULT NULL,
  `fiscal_year_id` int(11) DEFAULT NULL,
  `customer_supplier_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `is_paid` tinyint(1) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `account_code` varchar(50) DEFAULT NULL,
  `voucher_code` varchar(50) DEFAULT NULL,
  `voucher_amount` double(18,2) DEFAULT NULL,
  `voucher_balance` decimal(10,2) DEFAULT NULL,
  `voucher_type` enum('cr','dr') DEFAULT NULL,
  `voucher_category` varchar(50) DEFAULT NULL,
  `opening_closing_balance` enum('Opening','Closing') DEFAULT NULL,
  `transaction_date` date DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `approved_by` varchar(50) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `subaccount_type_name` varchar(30) DEFAULT NULL,
  `subaccount_type_code` varchar(20) DEFAULT NULL,
  `is_paymentmode` tinyint(1) DEFAULT NULL,
  `account_type_name` varchar(20) DEFAULT NULL,
  `account_type_code` varchar(5) DEFAULT NULL,
  `account_name` varchar(50) DEFAULT NULL,
  `is_studentaccount` tinyint(1) DEFAULT NULL,
  `firstname` varchar(255) DEFAULT NULL,
  `secondname` varchar(50) DEFAULT NULL,
  `lastname` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `vw_my_close_day`
--

CREATE TABLE `vw_my_close_day` (
  `order_item_id` int(11) DEFAULT NULL,
  `order_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `qty` varchar(255) DEFAULT NULL,
  `tax_id` int(11) DEFAULT NULL,
  `rate` varchar(255) DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `marked_price` double DEFAULT NULL,
  `imei_one` varchar(50) DEFAULT NULL,
  `imei_two` varchar(50) DEFAULT NULL,
  `color_id` int(11) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `brand_model_id` int(11) DEFAULT NULL,
  `brand_name` varchar(255) DEFAULT NULL,
  `color_name` varchar(50) DEFAULT NULL,
  `model_name` varchar(50) DEFAULT NULL,
  `org_id` int(11) DEFAULT NULL,
  `transaction_type_id` int(11) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `customer_supplier_id` int(11) DEFAULT NULL,
  `payment_mode_id` int(11) DEFAULT NULL,
  `bill_no` varchar(255) DEFAULT NULL,
  `date_time` varchar(255) DEFAULT NULL,
  `tax_charge` decimal(10,2) DEFAULT NULL,
  `net_amount` varchar(255) DEFAULT NULL,
  `discount` varchar(255) DEFAULT NULL,
  `paid_status` tinyint(1) DEFAULT NULL,
  `paying_balance` varchar(200) DEFAULT NULL,
  `change_return` varchar(200) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` date DEFAULT NULL,
  `transaction_type_name` varchar(50) DEFAULT NULL,
  `customer_name` text DEFAULT NULL,
  `payment_mode_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure for view `vw_accounts`
--
DROP TABLE IF EXISTS `vw_accounts`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_accounts`  AS SELECT `a`.`account_id` AS `account_id`, `a`.`org_id` AS `org_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`account_code` AS `account_code`, `a`.`account_name` AS `account_name`, `a`.`opening_balance` AS `opening_balance`, `a`.`is_votehead` AS `is_votehead`, `a`.`is_studentaccount` AS `is_studentaccount`, `a`.`is_key` AS `is_key`, `a`.`student_id` AS `student_id`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`active` AS `active`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`subaccount_type_code` AS `subaccount_type_code`, `b`.`is_paymentmode` AS `is_paymentmode`, `c`.`account_type_name` AS `account_type_name`, `c`.`account_type_code` AS `account_type_code`, `d`.`firstname` AS `firstname`, `d`.`secondname` AS `secondname`, `d`.`lastname` AS `lastname`, `d`.`email` AS `email`, `d`.`phone` AS `phone` FROM (((`accounts` `a` left join `subaccount_types` `b` on(`a`.`subaccount_type_id` = `b`.`subaccount_type_id`)) join `account_types` `c` on(`a`.`account_type_id` = `c`.`account_type_id`)) left join `entitys` `d` on(`a`.`created_by` = `d`.`entity_id`))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `callbacks`
--
ALTER TABLE `callbacks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`currency_id`);

--
-- Indexes for table `email_reminder_templates`
--
ALTER TABLE `email_reminder_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `entitys`
--
ALTER TABLE `entitys`
  ADD PRIMARY KEY (`entity_id`);

--
-- Indexes for table `follow_ups`
--
ALTER TABLE `follow_ups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `invoice_templates`
--
ALTER TABLE `invoice_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `mpesa_callbacks`
--
ALTER TABLE `mpesa_callbacks`
  ADD PRIMARY KEY (`mpesa_callback_id`);

--
-- Indexes for table `mpesa_payments`
--
ALTER TABLE `mpesa_payments`
  ADD PRIMARY KEY (`mpesa_payment_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `orders_unique_index` (`user_id`,`bill_no`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `order_items_old`
--
ALTER TABLE `order_items_old`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orgs`
--
ALTER TABLE `orgs`
  ADD PRIMARY KEY (`org_id`);

--
-- Indexes for table `payment_modes`
--
ALTER TABLE `payment_modes`
  ADD PRIMARY KEY (`payment_mode_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`status_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`supplier_id`);

--
-- Indexes for table `supplier_follow_ups`
--
ALTER TABLE `supplier_follow_ups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `support`
--
ALTER TABLE `support`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sys_emailed`
--
ALTER TABLE `sys_emailed`
  ADD PRIMARY KEY (`sys_emailed_id`);

--
-- Indexes for table `sys_emails`
--
ALTER TABLE `sys_emails`
  ADD PRIMARY KEY (`sys_email_id`);

--
-- Indexes for table `sys_logs`
--
ALTER TABLE `sys_logs`
  ADD PRIMARY KEY (`sys_log_id`);

--
-- Indexes for table `tax_types`
--
ALTER TABLE `tax_types`
  ADD PRIMARY KEY (`tax_type_id`);

--
-- Indexes for table `transaction_types`
--
ALTER TABLE `transaction_types`
  ADD PRIMARY KEY (`transaction_type_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`unit_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `callbacks`
--
ALTER TABLE `callbacks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `currency_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `email_reminder_templates`
--
ALTER TABLE `email_reminder_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `entitys`
--
ALTER TABLE `entitys`
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `follow_ups`
--
ALTER TABLE `follow_ups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `invoice_templates`
--
ALTER TABLE `invoice_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mpesa_callbacks`
--
ALTER TABLE `mpesa_callbacks`
  MODIFY `mpesa_callback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mpesa_payments`
--
ALTER TABLE `mpesa_payments`
  MODIFY `mpesa_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `order_items_old`
--
ALTER TABLE `order_items_old`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `order_payments`
--
ALTER TABLE `order_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orgs`
--
ALTER TABLE `orgs`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payment_modes`
--
ALTER TABLE `payment_modes`
  MODIFY `payment_mode_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `supplier_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `supplier_follow_ups`
--
ALTER TABLE `supplier_follow_ups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `support`
--
ALTER TABLE `support`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sys_emailed`
--
ALTER TABLE `sys_emailed`
  MODIFY `sys_emailed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sys_emails`
--
ALTER TABLE `sys_emails`
  MODIFY `sys_email_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sys_logs`
--
ALTER TABLE `sys_logs`
  MODIFY `sys_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=206;

--
-- AUTO_INCREMENT for table `tax_types`
--
ALTER TABLE `tax_types`
  MODIFY `tax_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transaction_types`
--
ALTER TABLE `transaction_types`
  MODIFY `transaction_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
