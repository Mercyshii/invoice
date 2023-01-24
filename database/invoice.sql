-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
<<<<<<<< HEAD:database/invoice.sql
-- Host: localhost:3307
-- Generation Time: Jan 24, 2023 at 09:07 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29
========
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2022 at 12:02 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 7.4.30
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
<<<<<<<< HEAD:database/invoice.sql
-- Database: `invoice`
========
-- Database: `invoice_system`
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
-- Table structure for table `allowances`
--

CREATE TABLE `allowances` (
  `allowance_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `allowance_name` varchar(50) NOT NULL,
  `is_taxable` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(50) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `asset_allocations`
--

CREATE TABLE `asset_allocations` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `reference` varchar(20) DEFAULT NULL,
  `item_id` int(11) NOT NULL,
  `allocation_date` date NOT NULL,
  `qty` double DEFAULT 1,
  `employee_id` int(11) NOT NULL,
  `secondary_employee_id` int(11) DEFAULT NULL,
  `issued_by` int(11) NOT NULL,
  `item_condition` enum('Good','New','Old','Broken') NOT NULL,
  `department_id` int(11) NOT NULL,
  `station_id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `asset_allocations`
--

INSERT INTO `asset_allocations` (`id`, `org_id`, `reference`, `item_id`, `allocation_date`, `qty`, `employee_id`, `secondary_employee_id`, `issued_by`, `item_condition`, `department_id`, `station_id`, `status_id`, `narrative`, `date_modified`, `time_stamp`) VALUES
(3, 1, 'A3OI2M', 2, '2022-08-25', 1, 1, 1, 2, 'Good', 1, 1, 1, '', '2022-10-05 09:22:19', '2022-08-25 05:00:21');

-- --------------------------------------------------------

--
-- Table structure for table `attributes`
--

CREATE TABLE `attributes` (
  `attribute_id` int(11) NOT NULL,
  `attribute_name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(200) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `attributes`
--

INSERT INTO `attributes` (`attribute_id`, `attribute_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 'Medium', 1, '', '2022-10-05 09:22:19', '2021-01-09 22:16:28'),
(3, 'Small', 1, '', '2022-10-05 09:22:19', '2021-01-09 22:19:36'),
(4, 'Large', 1, '', '2022-10-05 09:22:19', '2021-01-09 22:19:53'),
(5, 'Extra large', 1, '....', '2022-10-05 09:22:19', '2021-01-09 22:20:02');

-- --------------------------------------------------------

--
-- Table structure for table `banks`
--

CREATE TABLE `banks` (
  `bank_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `bank_name` varchar(100) NOT NULL,
  `branch_name` varchar(100) DEFAULT NULL,
  `bank_pin` int(11) DEFAULT NULL,
  `account_number` int(11) DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `brand_id` int(11) NOT NULL,
  `brand_name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`brand_id`, `brand_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 'HP', 1, 'አማርኛ', '2022-10-05 09:22:20', '2022-04-10 08:26:28'),
(10, 'Brand10', 1, '', '2022-10-05 09:22:20', '2022-02-03 15:50:41'),
(11, 'Hello world', 1, 'This is it', '2022-10-05 09:22:20', '2022-07-19 16:08:56');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `brand_models`
--

INSERT INTO `brand_models` (`brand_model_id`, `org_id`, `brand_id`, `model_name`, `reorder_level`, `available_qty`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(2, 1, 1, 'Test Model', 0, 1, 1, '', '2022-10-05 09:22:20', '2022-08-15 10:38:42');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `cat_name` varchar(255) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `pos_visibility` tinyint(1) DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `parent_id`, `cat_name`, `active`, `pos_visibility`, `narrative`, `date_modified`, `time_stamp`) VALUES
(17, NULL, 'System Products', 1, 1, 'System products', '2022-10-05 09:56:46', '2022-10-05 09:56:46'),
(18, NULL, 'Websites', 1, 1, NULL, '2022-10-05 09:56:46', '2022-10-05 09:56:46');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `color_id` int(11) NOT NULL,
  `color_name` varchar(50) NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`id`, `company_name`, `phone`, `email`, `address`, `narrative`, `date_modified`, `time_stamp`, `company_code`, `is_online`, `mail_protocol`, `smtp_host`, `smtp_user`, `smtp_crypto`, `smtp_port`, `smtp_pass`, `sms_api_key`, `sms_send_url`, `sms_balance_url`, `sms_email`, `sms_sender`) VALUES
(1, 'JiPOS', '0739698964', 'support@jiwanitech.com', '22139-00100 GPO, Nairobi', '', '2022-10-05 09:22:21', '2022-05-08 08:48:36', 'POS_001', 1, 'smtp', 'mail.jiwanitech.com', 'noreply@jiwanitech.com', 'tls', '26', '00.ygB+WK_$(', '75651300BFA14E4EAA01E5776A8521C4', 'https://sms1.jiwanitech.com/api/sendmessages', 'sms1.jiwanitech.com/api/getbalance', 'info@baycomm.com', 'BAYCOM');

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `country_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `country_code` varchar(11) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(156) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`country_id`, `name`, `country_code`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(4, 'Afghanistan', 'AF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(5, 'Åland', 'AX', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(6, 'Albania', 'AL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(7, 'Algeria', 'DZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(8, 'American Samoa', 'AS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(9, 'Andorra', 'AD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(10, 'Angola', 'AO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(11, 'Anguilla', 'AI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(12, 'Antarctica', 'AQ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(13, 'Antigua and Barbuda', 'AG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(14, 'Argentina', 'AR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(15, 'Armenia', 'AM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(16, 'Aruba', 'AW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(17, 'Australia', 'AU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(18, 'Austria', 'AT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(19, 'Azerbaijan', 'AZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(20, 'Bahamas', 'BS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(21, 'Bahrain', 'BH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(22, 'Bangladesh', 'BD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(23, 'Barbados', 'BB', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(24, 'Belarus', 'BY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(25, 'Belgium', 'BE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(26, 'Belize', 'BZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(27, 'Benin', 'BJ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(28, 'Bermuda', 'BM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(29, 'Bhutan', 'BT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(30, 'Bolivia', 'BO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(31, 'Bonaire', 'BQ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(32, 'Bosnia and Herzegovina', 'BA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(33, 'Botswana', 'BW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(34, 'Bouvet Island', 'BV', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(35, 'Brazil', 'BR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(36, 'British Indian Ocean Territory', 'IO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(37, 'British Virgin Islands', 'VG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(38, 'Brunei', 'BN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(39, 'Bulgaria', 'BG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(40, 'Burkina Faso', 'BF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(41, 'Burundi', 'BI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(42, 'Cambodia', 'KH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(43, 'Cameroon', 'CM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(44, 'Canada', 'CA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(45, 'Cape Verde', 'CV', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(46, 'Cayman Islands', 'KY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(47, 'Central African Republic', 'CF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(48, 'Chad', 'TD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(49, 'Chile', 'CL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(50, 'China', 'CN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(51, 'Christmas Island', 'CX', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(52, 'Cocos [Keeling] Islands', 'CC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(53, 'Colombia', 'CO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(54, 'Comoros', 'KM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(55, 'Cook Islands', 'CK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(56, 'Costa Rica', 'CR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(57, 'Croatia', 'HR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(58, 'Cuba', 'CU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(59, 'Curacao', 'CW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(60, 'Cyprus', 'CY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(61, 'Czech Republic', 'CZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(62, 'Democratic Republic of the Congo', 'CD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(63, 'Denmark', 'DK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(64, 'Djibouti', 'DJ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(65, 'Dominica', 'DM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(66, 'Dominican Republic', 'DO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(67, 'East Timor', 'TL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(68, 'Ecuador', 'EC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(69, 'Egypt', 'EG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(70, 'El Salvador', 'SV', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(71, 'Equatorial Guinea', 'GQ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(72, 'Eritrea', 'ER', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(73, 'Estonia', 'EE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(74, 'Ethiopia', 'ET', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(75, 'Falkland Islands', 'FK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(76, 'Faroe Islands', 'FO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(77, 'Fiji', 'FJ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(78, 'Finland', 'FI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(79, 'France', 'FR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(80, 'French Guiana', 'GF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(81, 'French Polynesia', 'PF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(82, 'French Southern Territories', 'TF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(83, 'Gabon', 'GA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(84, 'Gambia', 'GM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(85, 'Georgia', 'GE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(86, 'Germany', 'DE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(87, 'Ghana', 'GH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(88, 'Gibraltar', 'GI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(89, 'Greece', 'GR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(90, 'Greenland', 'GL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(91, 'Grenada', 'GD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(92, 'Guadeloupe', 'GP', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(93, 'Guam', 'GU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(94, 'Guatemala', 'GT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(95, 'Guernsey', 'GG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(96, 'Guinea', 'GN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(97, 'Guinea-Bissau', 'GW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(98, 'Guyana', 'GY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(99, 'Haiti', 'HT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(100, 'Heard Island and McDonald Islands', 'HM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(101, 'Honduras', 'HN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(102, 'Hong Kong', 'HK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(103, 'Hungary', 'HU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(104, 'Iceland', 'IS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(105, 'India', 'IN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(106, 'Indonesia', 'ID', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(107, 'Iran', 'IR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(108, 'Iraq', 'IQ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(109, 'Ireland', 'IE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(110, 'Isle of Man', 'IM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(111, 'Israel', 'IL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(112, 'Italy', 'IT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(113, 'Ivory Coast', 'CI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(114, 'Jamaica', 'JM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(115, 'Japan', 'JP', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(116, 'Jersey', 'JE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(117, 'Jordan', 'JO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(118, 'Kazakhstan', 'KZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(119, 'Kenya', 'KE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(120, 'Kiribati', 'KI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(121, 'Kosovo', 'XK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(122, 'Kuwait', 'KW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(123, 'Kyrgyzstan', 'KG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(124, 'Laos', 'LA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(125, 'Latvia', 'LV', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(126, 'Lebanon', 'LB', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(127, 'Lesotho', 'LS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(128, 'Liberia', 'LR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(129, 'Libya', 'LY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(130, 'Liechtenstein', 'LI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(131, 'Lithuania', 'LT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(132, 'Luxembourg', 'LU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(133, 'Macao', 'MO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(134, 'Macedonia', 'MK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(135, 'Madagascar', 'MG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(136, 'Malawi', 'MW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(137, 'Malaysia', 'MY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(138, 'Maldives', 'MV', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(139, 'Mali', 'ML', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(140, 'Malta', 'MT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(141, 'Marshall Islands', 'MH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(142, 'Martinique', 'MQ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(143, 'Mauritania', 'MR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(144, 'Mauritius', 'MU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(145, 'Mayotte', 'YT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(146, 'Mexico', 'MX', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(147, 'Micronesia', 'FM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(148, 'Moldova', 'MD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(149, 'Monaco', 'MC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(150, 'Mongolia', 'MN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(151, 'Montenegro', 'ME', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(152, 'Montserrat', 'MS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(153, 'Morocco', 'MA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(154, 'Mozambique', 'MZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(155, 'Myanmar [Burma]', 'MM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(156, 'Namibia', 'NA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(157, 'Nauru', 'NR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(158, 'Nepal', 'NP', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(159, 'Netherlands', 'NL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(160, 'New Caledonia', 'NC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(161, 'New Zealand', 'NZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(162, 'Nicaragua', 'NI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(163, 'Niger', 'NE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(164, 'Nigeria', 'NG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(165, 'Niue', 'NU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(166, 'Norfolk Island', 'NF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(167, 'North Korea', 'KP', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(168, 'Northern Mariana Islands', 'MP', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(169, 'Norway', 'NO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(170, 'Oman', 'OM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(171, 'Pakistan', 'PK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(172, 'Palau', 'PW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(173, 'Palestine', 'PS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(174, 'Panama', 'PA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(175, 'Papua New Guinea', 'PG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(176, 'Paraguay', 'PY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(177, 'Peru', 'PE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(178, 'Philippines', 'PH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(179, 'Pitcairn Islands', 'PN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(180, 'Poland', 'PL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(181, 'Portugal', 'PT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(182, 'Puerto Rico', 'PR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(183, 'Qatar', 'QA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(184, 'Republic of the Congo', 'CG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(185, 'Réunion', 'RE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(186, 'Romania', 'RO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(187, 'Russia', 'RU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(188, 'Rwanda', 'RW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(189, 'Saint Barthélemy', 'BL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(190, 'Saint Helena', 'SH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(191, 'Saint Kitts and Nevis', 'KN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(192, 'Saint Lucia', 'LC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(193, 'Saint Martin', 'MF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(194, 'Saint Pierre and Miquelon', 'PM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(195, 'Saint Vincent and the Grenadines', 'VC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(196, 'Samoa', 'WS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(197, 'San Marino', 'SM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(198, 'São Tomé and Príncipe', 'ST', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(199, 'Saudi Arabia', 'SA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(200, 'Senegal', 'SN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(201, 'Serbia', 'RS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(202, 'Seychelles', 'SC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(203, 'Sierra Leone', 'SL', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(204, 'Singapore', 'SG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(205, 'Sint Maarten', 'SX', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(206, 'Slovakia', 'SK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(207, 'Slovenia', 'SI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(208, 'Solomon Islands', 'SB', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(209, 'Somalia', 'SO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(210, 'South Africa', 'ZA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(211, 'South Georgia and the South Sandwich Islands', 'GS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(212, 'South Korea', 'KR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(213, 'South Sudan', 'SS', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(214, 'Spain', 'ES', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(215, 'Sri Lanka', 'LK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(216, 'Sudan', 'SD', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(217, 'Suriname', 'SR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(218, 'Svalbard and Jan Mayen', 'SJ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(219, 'Swaziland', 'SZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(220, 'Sweden', 'SE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(221, 'Switzerland', 'CH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(222, 'Syria', 'SY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(223, 'Taiwan', 'TW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(224, 'Tajikistan', 'TJ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(225, 'Tanzania', 'TZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(226, 'Thailand', 'TH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(227, 'Togo', 'TG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(228, 'Tokelau', 'TK', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(229, 'Tonga', 'TO', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(230, 'Trinidad and Tobago', 'TT', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(231, 'Tunisia', 'TN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(232, 'Turkey', 'TR', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(233, 'Turkmenistan', 'TM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(234, 'Turks and Caicos Islands', 'TC', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(235, 'Tuvalu', 'TV', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(236, 'U.S. Minor Outlying Islands', 'UM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(237, 'U.S. Virgin Islands', 'VI', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(238, 'Uganda', 'UG', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(239, 'Ukraine', 'UA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(240, 'United Arab Emirates', 'AE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(241, 'United Kingdom', 'GB', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(242, 'United States', 'US', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(243, 'Uruguay', 'UY', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(244, 'Uzbekistan', 'UZ', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(245, 'Vanuatu', 'VU', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(246, 'Vatican City', 'VA', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(247, 'Venezuela', 'VE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(248, 'Vietnam', 'VN', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(249, 'Wallis and Futuna', 'WF', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(250, 'Western Sahara', 'EH', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(251, 'Yemen', 'YE', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(252, 'Zambia', 'ZM', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26'),
(253, 'Zimbabwe', 'ZW', 1, NULL, '2022-10-05 09:22:21', '2020-05-09 17:44:26');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `currencies`
--

INSERT INTO `currencies` (`currency_id`, `currency_code`, `active`, `narrative`, `exchange_rate`, `date_modified`, `time_stamp`) VALUES
(1, 'KES', 1, 'Kenya Shillings', 1, '2022-10-05 09:22:21', '2019-11-18 15:23:44'),
(3, 'Pound', 0, '£ - Pounds', NULL, '2022-10-05 09:22:21', '2019-11-20 05:35:53'),
(4, 'Dolla', 0, '$', NULL, '2022-10-05 09:22:21', '2022-02-03 15:18:30');

-- --------------------------------------------------------

--
-- Table structure for table `db_backups`
--

CREATE TABLE `db_backups` (
  `id` int(11) NOT NULL,
  `backup_name` text NOT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `deductibles`
--

CREATE TABLE `deductibles` (
  `deductible_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `deductible_name` varchar(50) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(50) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `departmental_heads`
--

INSERT INTO `departmental_heads` (`departmental_head_id`, `department_id`, `entity_id`, `current`, `from_date`, `to_date`, `date_modified`, `time_stamp`) VALUES
(1, 1, 4, 0, '2020-03-14', '2020-03-16', '2022-10-05 09:22:22', '2020-03-15 05:55:10'),
(2, 1, 61, 1, '2022-03-09', '2022-04-07', '2022-10-05 09:22:22', '2022-03-18 10:41:59');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `org_id`, `station_id`, `department_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 1, 'Default', 1, 'Test test', '2022-10-05 09:22:22', '2020-02-16 07:21:49');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`designation_id`, `org_id`, `designation_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(3, 1, 'Administrator', 1, 'Administrator', '2022-10-05 09:22:22', '2021-05-17 05:57:51'),
(4, 1, 'Director', 1, 'Director', '2022-10-05 09:22:22', '2021-05-17 05:58:12'),
(5, 1, 'Manager', 1, 'Manager', '2022-10-05 09:22:22', '2021-05-17 05:58:27'),
(6, 1, 'Clerk', 1, 'Clerk', '2022-10-05 09:22:22', '2021-05-17 05:58:40'),
(7, 1, 'Cashier', 1, 'Cashier', '2022-10-05 09:22:22', '2021-05-17 05:59:03'),
(8, 1, 'Secretary', 1, 'Secretary', '2022-10-05 09:22:22', '2021-05-17 05:59:23'),
(9, 1, 'Teacher', 1, 'Teacher', '2022-10-05 09:22:22', '2021-05-17 06:00:17'),
(10, 1, 'Other', 1, '', '2022-10-05 09:22:22', '2021-05-19 06:12:34');

-- --------------------------------------------------------

--
-- Table structure for table `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `station_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `document_type_id` int(11) NOT NULL,
  `table_id` int(11) DEFAULT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `document_name` text NOT NULL,
  `document_path` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `status_id` int(11) NOT NULL DEFAULT 3,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `documents`
--

INSERT INTO `documents` (`id`, `org_id`, `station_id`, `department_id`, `employee_id`, `document_type_id`, `table_id`, `table_name`, `document_name`, `document_path`, `created_by`, `status_id`, `narrative`, `date_modified`, `time_stamp`) VALUES
(2, 1, 1, 1, 1, 1, NULL, NULL, 'AfriCert_CRM_Concept_note.pdf', 'http://localhost/jipos/assets/uploads/AfriCert_CRM_Concept_note.pdf', 2, 3, ' Another test', '2022-10-05 09:22:22', '2022-08-18 09:34:55');

-- --------------------------------------------------------

--
-- Table structure for table `document_types`
--

CREATE TABLE `document_types` (
  `id` int(11) NOT NULL,
  `document_type_name` varchar(30) NOT NULL,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `document_types`
--

INSERT INTO `document_types` (`id`, `document_type_name`, `narrative`, `time_stamp`) VALUES
(1, 'Resume', 'NA ..', '2022-08-18 06:52:52'),
(2, 'Cover Letter', '', '2022-08-18 07:05:53');

-- --------------------------------------------------------

--
-- Table structure for table `eating_tables`
--

CREATE TABLE `eating_tables` (
  `eating_table_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `eating_table_name` varchar(30) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(50) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `eating_tables`
--

INSERT INTO `eating_tables` (`eating_table_id`, `org_id`, `eating_table_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'B01', 0, '', '2022-10-05 09:22:23', '2020-10-14 20:42:01'),
(3, 1, 'T02', 0, '', '2022-10-05 09:22:23', '2022-04-18 09:16:54'),
(4, 1, 'T03', 0, '', '2022-10-05 09:22:23', '2022-04-28 14:34:41'),
(5, 1, 'T04', 0, '', '2022-10-05 09:22:23', '2022-04-28 14:34:46'),
(6, 1, 'T05', 0, '', '2022-10-05 09:22:23', '2022-04-28 14:34:52'),
(7, 1, 'T06', 0, '', '2022-10-05 09:22:23', '2022-04-28 14:34:57'),
(8, 1, 'T07', 0, '', '2022-10-05 09:22:23', '2022-04-28 14:35:03'),
(9, 1, 'T01', 1, '', '2022-10-05 09:22:23', '2022-06-22 18:38:26'),
(10, 1, 'JKL', 1, '', '2022-10-05 09:22:23', '2022-06-22 18:39:12'),
(11, 1, 'T08', 0, '', '2022-10-05 09:22:23', '2022-06-26 15:04:28'),
(12, 1, 'T09', 0, '', '2022-10-05 09:22:23', '2022-06-26 15:06:00'),
(13, 1, 'T10', 0, '', '2022-10-05 09:22:23', '2022-06-26 15:06:51'),
(14, 1, 'T11', 0, '', '2022-10-05 09:22:23', '2022-06-26 15:07:28'),
(15, 1, 'T12', 0, '', '2022-10-05 09:22:23', '2022-06-26 15:08:50'),
(16, 1, 'T13', 0, '', '2022-10-05 09:22:23', '2022-06-26 15:19:31'),
(17, 1, 'T14', 0, '', '2022-10-05 09:22:23', '2022-06-27 18:20:41'),
(18, 1, 'T15', 0, '', '2022-10-05 09:22:23', '2022-06-27 18:21:17');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `employee_id` int(11) NOT NULL,
  `org_id` tinyint(1) NOT NULL DEFAULT 1,
  `designation_id` int(11) NOT NULL,
  `station_id` int(11) DEFAULT NULL,
  `department_id` int(11) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `second_name` varchar(20) DEFAULT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `id_number` int(11) NOT NULL,
  `primary_phone` varchar(12) DEFAULT NULL,
  `secondary_phone` varchar(12) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `address` varchar(50) DEFAULT NULL,
  `employment_number` varchar(20) DEFAULT NULL,
  `disability` tinyint(1) NOT NULL DEFAULT 0,
  `marital_status` varchar(20) DEFAULT NULL,
  `kra_pin` varchar(20) DEFAULT NULL,
  `nssf` int(11) DEFAULT NULL,
  `nhif` int(11) DEFAULT NULL,
  `job_grade` varchar(10) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `leaving_date` date DEFAULT NULL,
  `basic_salary` double DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `narrative` varchar(100) DEFAULT NULL,
  `nhif_amount` decimal(18,2) NOT NULL,
  `nssf_amount` decimal(18,2) NOT NULL,
  `tax_relief_amount` decimal(18,2) NOT NULL,
  `insurance_relief_amount` decimal(18,2) NOT NULL,
  `paye` decimal(18,2) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `employee_allowances`
--

CREATE TABLE `employee_allowances` (
  `employee_allowance_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `allowance_id` int(11) NOT NULL,
  `allowance_amount` double NOT NULL,
  `is_one_time` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(50) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `employee_bank_details`
--

CREATE TABLE `employee_bank_details` (
  `employee_bank_detail_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `bank_name` varchar(50) NOT NULL,
  `branch_name` varchar(50) DEFAULT NULL,
  `branch_code` varchar(30) DEFAULT NULL,
  `account_number` varchar(50) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `employee_deductibles`
--

CREATE TABLE `employee_deductibles` (
  `employee_deductible_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `deductible_id` int(11) NOT NULL,
  `deductible_amount` double NOT NULL,
  `is_one_time` tinyint(1) NOT NULL DEFAULT 0,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(50) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `employee_month`
--

CREATE TABLE `employee_month` (
  `employee_month_id` int(11) NOT NULL,
  `employee_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `fiscal_year_id` int(11) NOT NULL,
  `year_month_id` int(11) NOT NULL,
  `is_advance` tinyint(1) NOT NULL DEFAULT 0,
  `is_disbursed` tinyint(1) NOT NULL DEFAULT 0,
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `is_emailed` tinyint(1) NOT NULL DEFAULT 0,
  `doc_no` varchar(30) DEFAULT NULL,
  `basic_salary` double NOT NULL,
  `gross_salary` double NOT NULL,
  `net_salary` double NOT NULL,
  `allowance` double DEFAULT NULL,
  `deductible` double DEFAULT NULL,
  `nssf` double DEFAULT NULL,
  `nhif` double DEFAULT NULL,
  `tax` double DEFAULT NULL,
  `tax_relief` double NOT NULL DEFAULT 1408,
  `insurance_relief` double DEFAULT NULL,
  `advance_amount` decimal(18,2) NOT NULL,
  `bank_id` int(11) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `branch_name` varchar(50) DEFAULT NULL,
  `branch_code` int(11) DEFAULT NULL,
  `bank_account_no` varchar(50) DEFAULT NULL,
  `payroll_code` varchar(200) NOT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `company_name` varchar(200) DEFAULT NULL,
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
  `profile_picture` varchar(256) NOT NULL DEFAULT 'default.png',
  `entity_address` varchar(100) DEFAULT NULL,
  `loyalty_points` int(11) NOT NULL DEFAULT 0,
  `credit_limit` double DEFAULT NULL,
  `nationality` varchar(30) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `currency_id` int(11) DEFAULT NULL,
  `kra_pin` varchar(20) DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `entitys`
--

INSERT INTO `entitys` (`entity_id`, `pin`, `org_id`, `sub_department_id`, `activation_code`, `entity_name`, `password`, `email`, `firstname`, `company_name`, `secondname`, `lastname`, `phone`, `gender`, `dob`, `id_passport`, `active`, `status_id`, `system_role`, `super_user`, `profile_picture`, `entity_address`, `loyalty_points`, `credit_limit`, `nationality`, `occupation`, `country_id`, `currency_id`, `kra_pin`, `contact_person_name1`, `contact_person_phone1`, `contact_person_email1`, `contact_person_name2`, `contact_person_address1`, `contact_person_phone2`, `contact_person_email2`, `contact_person_address2`, `date_modified`, `time_stamp`) VALUES
<<<<<<<< HEAD:database/invoice.sql
(1, NULL, 1, 0, NULL, 'User', '$2y$10$KJ3GcHQ6WYsGUzGaLFb1dOoFfDI/sIpUGc1BLwHKBep9HJVQ0p3qa', 'george@gmail.com', 'George', NULL, 'Muema', 'Kyenze', '4645645745', 'M', '2022-12-27', '1234', 1, 1, 1, 1, 'default.png', '124dwsqa', 0, NULL, NULL, NULL, 119, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-13 08:21:38', '2022-11-23 11:36:33'),
========
(1, NULL, 1, 0, NULL, 'User', '$2y$10$qykTq7A2tAfJDNcxkikfFuL8OgmImBsS2mFG658mvD9Rv5N9evXnS', 'george@gmail.com', 'George', NULL, 'Muema', 'Kyenze', '4645645745', 'M', '2022-12-27', '1234', 1, 1, 1, 1, 'default.png', '124dwsqa', 0, NULL, NULL, NULL, 119, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-15 10:03:41', '2022-11-23 11:36:33'),
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
(2, NULL, 1, 0, NULL, 'Customer', '$2y$10$sNPkDgtkvvmen2sE1oOZh.p.RTnnkmH6KQeveUN99MGiL3tILndwK', 'yusu@gmail.com', 'Yusuf', 'Eldas College', 'Mohammed', '', '007657345745', NULL, NULL, '24252', 1, NULL, 4, 0, 'default.png', NULL, 6120, 0, NULL, NULL, NULL, 1, '25252', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-02 09:02:16', '2022-11-23 13:38:38'),
(3, NULL, 1, 0, NULL, 'Customer', '$2y$10$Ra3X6Fc/ojLkWoTkY5qJzOHSIOWZkHaEon4PmWOTY/DMcc0MLqyYa', 'sameer@gmail.com', 'Sameer', 'Sama Tours', 'Joel', '', '75684584', NULL, NULL, '4235235', 1, NULL, 4, 0, 'default.png', NULL, 3860, 0, NULL, NULL, NULL, 1, '12345', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-02 09:00:10', '2022-11-23 13:41:29'),
(4, NULL, 2, 0, NULL, 'User', '$2y$10$tEyuz6iPREroJVNpAn1gEegXUjZWBapsgL7tr.ZuWUp4SDDFS7zvS', 'eric@gmail.com', 'Eric', NULL, 'Muia', NULL, '', 'M', NULL, NULL, 1, 1, 1, 1, 'default.png', 'ed33', 0, NULL, NULL, NULL, 119, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-24 09:09:01', '2022-11-24 08:59:57'),
(5, NULL, 2, 0, NULL, 'Customer', '$2y$10$xtMgXW2g/bp4KnckS9RZhujaYizhfHnNKQnzvmCGFnFqGF.L0CWAm', 'ge@gmail.com', 'Jackson', 'Mad Mens', 'Mandago', '', '0705030613', NULL, NULL, '32523653', 1, NULL, 4, 0, 'default.png', NULL, 1970, 0, NULL, NULL, NULL, 1, '2425', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-24 10:48:09', '2022-11-24 09:24:02'),
(6, NULL, 3, 0, NULL, 'User', '$2y$10$tEyuz6iPREroJVNpAn1gEegXUjZWBapsgL7tr.ZuWUp4SDDFS7zvS', 'admin@admin.com', 'dfsf', NULL, 'gdf7876878', NULL, '', 'M', NULL, NULL, 1, 1, 2, 1, 'default.png', 'sunnygkp10@gmail.com', 0, NULL, NULL, NULL, 75, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-25 10:07:09', '2022-11-25 07:34:30'),
(13, NULL, 9, 0, NULL, 'User', '$2y$10$qykTq7A2tAfJDNcxkikfFuL8OgmImBsS2mFG658mvD9Rv5N9evXnS', 't1@gmail.com', 'safs', NULL, 'sdds', NULL, '', 'M', NULL, NULL, 1, 1, 1, 0, 'default.png', 'sunnygkp10@gmail.com', 0, NULL, NULL, NULL, 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-12 13:07:25', '2022-12-12 13:07:25'),
(14, NULL, 0, NULL, NULL, 'Customer', '$2y$10$t9oZ4fiwouTX9CsneFkJuu1It2S.EnCqzXabfprYViseoE00hPB3y', 'cake@gmail.com', 'George', 'Cakes City', 'mm', 'muema', '0705040325', 'M', '0000-00-00', '4746363', 1, NULL, 0, 0, 'default.png', NULL, 300, 0, NULL, NULL, NULL, 1, '325345345', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:39:00', '2022-12-12 13:44:02'),
<<<<<<<< HEAD:database/invoice.sql
(15, NULL, 1, 0, NULL, 'Customer', '$2y$10$a/Qd4HX/wnNalw.kP4zNluHfNLZk3RpQdf4/PfmFaU05Xyw/OBldG', 'jack@gmail.com', 'Jackline', 'Salsa Safaris', '', '', '070564646', NULL, NULL, '45645745', 1, NULL, 4, 0, 'default.png', NULL, 0, 0, NULL, NULL, NULL, 1, '56', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-13 07:58:32', '2022-12-13 07:58:32'),
(29, NULL, 21, 0, NULL, 'User', '$2y$10$Vld0v5W978pAqBWaNG9uk.wAHBJzycW6y6WZ3Acr5f4HDrfK6Nq0y', 'ds@gmail.com', 'fdgdsfrgdf', NULL, 'gfhfg', NULL, '', 'M', NULL, NULL, 1, 1, 1, 0, 'default.png', 'sunnygkp10@gmail.com', 0, NULL, NULL, NULL, 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-01-24 08:03:18', '2023-01-24 08:03:18'),
(30, NULL, 21, 0, NULL, 'Customer', '$2y$10$P4V14DzipWt4HEapfHTEteULfPHuVRhbrYxRvvG0VNB3zsbd7vMD2', 'sfsds@gmail.com', 'sfs', 'sfdcs', '', '', '435345', NULL, NULL, '4654645645', 1, NULL, 4, 0, 'default.png', NULL, 0, 0, NULL, NULL, NULL, 1, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-01-24 08:04:12', '2023-01-24 08:04:12');
========
(15, NULL, 1, 0, NULL, 'Customer', '$2y$10$a/Qd4HX/wnNalw.kP4zNluHfNLZk3RpQdf4/PfmFaU05Xyw/OBldG', 'jack@gmail.com', 'Jackline', 'Salsa Safaris', '', '', '070564646', NULL, NULL, '45645745', 1, NULL, 4, 0, 'default.png', NULL, 0, 0, NULL, NULL, NULL, 1, '56', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-13 07:58:32', '2022-12-13 07:58:32');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `fiscal_years`
--

INSERT INTO `fiscal_years` (`fiscal_year_id`, `org_id`, `fiscal_year_name`, `start_date`, `end_date`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, '2023', '2023-01-01', '2023-12-31', 0, '', '2022-10-05 09:22:24', '2022-04-07 10:58:20'),
(4, 1, '2020', '2020-01-01', '2020-12-31', 0, '', '2022-10-05 09:22:24', '2020-05-19 12:46:08'),
(6, 1, '2021', '2021-01-01', '2021-12-31', 0, '', '2022-10-05 09:22:24', '2021-03-24 12:36:28'),
(7, 1, '2022', '2022-01-01', '2022-12-31', 1, '', '2022-10-05 09:22:24', '2021-05-05 08:20:15');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_templates`
--

CREATE TABLE `invoice_templates` (
  `id` int(200) NOT NULL,
  `invoice_name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '0',
<<<<<<<< HEAD:database/invoice.sql
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
========
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `code` varchar(200) NOT NULL
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `invoice_templates`
--

<<<<<<<< HEAD:database/invoice.sql
INSERT INTO `invoice_templates` (`id`, `invoice_name`, `image`, `status`, `timestamp`) VALUES
(1, 'Template1', 'template1.png', '1', '2022-11-25 10:54:34.133414'),
(2, 'Template1', 'template2.PNG', '0', '2022-11-25 10:54:27.335438'),
(4, 'Template3', 'template3.PNG', '0', '2022-11-25 10:54:34.062853');
========
INSERT INTO `invoice_templates` (`id`, `invoice_name`, `image`, `status`, `timestamp`, `code`) VALUES
(1, 'Template1', 'template1.png', '1', '2022-12-16 10:34:52.003925', '100'),
(2, 'Template1', 'template2.PNG', '1', '2022-12-16 10:34:59.314351', '200'),
(4, 'Template3', 'template3.PNG', '1', '2022-12-16 10:35:04.225733', '300');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `price` varchar(200) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `category_id` text DEFAULT NULL,
  `unit_id` int(11) NOT NULL DEFAULT 1,
  `brand_id` int(11) NOT NULL,
  `brand_model_id` int(11) DEFAULT NULL,
  `package_type_id` int(11) DEFAULT NULL,
  `attribute_id` text DEFAULT NULL,
  `tax_type_id` int(11) NOT NULL,
  `parent_item_id` int(11) DEFAULT NULL,
  `color_id` int(11) DEFAULT NULL,
  `recipe_code` varchar(50) DEFAULT 'NA',
  `ship_number` varchar(20) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `buying_price` decimal(10,2) NOT NULL,
  `marked_price` double NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `capacity` int(11) DEFAULT NULL,
  `model_year` int(11) DEFAULT NULL,
  `imei_one` varchar(50) DEFAULT NULL,
  `imei_two` varchar(50) DEFAULT NULL,
  `image` varchar(200) NOT NULL DEFAULT 'default.png',
  `narrative` text DEFAULT NULL,
  `availability` tinyint(1) NOT NULL DEFAULT 1,
  `available_qty` int(11) DEFAULT 0,
  `reorder_level` int(11) NOT NULL DEFAULT 1,
  `breakdown_formula` int(11) DEFAULT NULL,
  `barcode` varchar(256) NOT NULL,
  `hscode` varchar(50) DEFAULT NULL,
  `serial_number` varchar(20) DEFAULT NULL,
  `item_status_id` int(11) DEFAULT 2,
  `qty_predefined` tinyint(1) NOT NULL DEFAULT 1,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `for_sale` tinyint(1) NOT NULL DEFAULT 1,
  `for_purchase` tinyint(1) NOT NULL DEFAULT 1,
  `for_bar` tinyint(1) NOT NULL DEFAULT 0,
  `reference` text DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `manufacturer` varchar(200) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `item_condition` varchar(50) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `price`, `org_id`, `category_id`, `unit_id`, `brand_id`, `brand_model_id`, `package_type_id`, `attribute_id`, `tax_type_id`, `parent_item_id`, `color_id`, `recipe_code`, `ship_number`, `item_name`, `buying_price`, `marked_price`, `selling_price`, `capacity`, `model_year`, `imei_one`, `imei_two`, `image`, `narrative`, `availability`, `available_qty`, `reorder_level`, `breakdown_formula`, `barcode`, `hscode`, `serial_number`, `item_status_id`, `qty_predefined`, `active`, `for_sale`, `for_purchase`, `for_bar`, `reference`, `purchase_date`, `manufacturer`, `supplier_id`, `item_condition`, `date_modified`, `time_stamp`) VALUES
(15, '', 2, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'welding', '3000.00', 3000, '3000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -14, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-11-24 10:41:42', '2022-11-24 09:31:57'),
(16, '', 2, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'washing', '20000.00', 20000, '20000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -1, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-11-24 10:52:50', '2022-11-24 10:42:23'),
(17, '', 1, NULL, 0, 0, 0, NULL, 'null', 2, NULL, 0, 'NA', NULL, 'project management system', '100000.00', 0, '0.00', NULL, NULL, NULL, NULL, 'default.png', '', 0, 0, 0, NULL, '', NULL, '', 2, 1, 1, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-13 07:57:45', '2022-11-25 05:51:54'),
(18, '', 1, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'sacco management system', '250000.00', 250000, '250000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -5, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:57:18', '2022-11-25 05:56:01'),
(19, '', 1, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'project system', '12000.00', 12000, '12000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -8, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-13 08:08:50', '2022-11-25 10:51:10'),
<<<<<<<< HEAD:database/invoice.sql
(21, '', 9, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'repair', '10000.00', 10000, '10000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -8, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:49:43', '2022-12-12 13:44:50'),
(0, '', 0, NULL, 1, 0, NULL, NULL, NULL, 1, NULL, 0, 'NA', NULL, 'dfdfd', '10000.00', 10000, '10000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -3, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2023-01-24 08:06:32', '2023-01-24 07:56:57'),
(0, '', 21, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'fds', '1000.00', 1000, '1000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -2, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2023-01-24 08:06:32', '2023-01-24 08:03:36');
========
(21, '', 9, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'repair', '10000.00', 10000, '10000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -8, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:49:43', '2022-12-12 13:44:50');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

-- --------------------------------------------------------

--
-- Table structure for table `items_import`
--

CREATE TABLE `items_import` (
  `id` int(11) NOT NULL,
  `barcode` varchar(50) NOT NULL,
  `item_name` varchar(100) DEFAULT NULL,
  `category` text DEFAULT NULL,
  `units` text DEFAULT NULL,
  `buying_price` double DEFAULT NULL,
  `selling_price` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `items_three`
--

CREATE TABLE `items_three` (
  `item_id` int(11) NOT NULL,
  `brand_id` varchar(50) DEFAULT NULL,
  `brand_model_id` varchar(50) DEFAULT NULL,
  `package_type_id` varchar(50) DEFAULT NULL,
  `tax_type_id` int(11) NOT NULL DEFAULT 4,
  `specify` varchar(30) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `attribute` varchar(50) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `ship_number` varchar(20) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `buying_price` decimal(10,2) NOT NULL,
  `marked_price` double NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `capacity` int(11) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `model_year` int(11) DEFAULT NULL,
  `imei_one` varchar(50) DEFAULT NULL,
  `imei_two` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `barcode` varchar(256) DEFAULT NULL,
  `reference` text DEFAULT NULL,
  `reorder_level` int(11) DEFAULT NULL,
  `opening_stock` int(11) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `items_two`
--

CREATE TABLE `items_two` (
  `item_id` int(11) NOT NULL,
  `brand_id` varchar(50) DEFAULT NULL,
  `brand_model_id` varchar(50) DEFAULT NULL,
  `package_type_id` varchar(50) DEFAULT NULL,
  `tax_type_id` int(11) NOT NULL DEFAULT 4,
  `specify` varchar(30) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `attribute` varchar(50) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `ship_number` varchar(20) DEFAULT NULL,
  `item_name` varchar(255) DEFAULT NULL,
  `buying_price` decimal(10,2) NOT NULL,
  `marked_price` double NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `capacity` int(11) DEFAULT NULL,
  `color` varchar(30) DEFAULT NULL,
  `model_year` int(11) DEFAULT NULL,
  `imei_one` varchar(50) DEFAULT NULL,
  `imei_two` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `barcode` varchar(256) DEFAULT NULL,
  `reference` text DEFAULT NULL,
  `reorder_level` int(11) DEFAULT NULL,
  `opening_stock` int(11) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Triggers `items_two`
--
DELIMITER $$
CREATE TRIGGER `item_bulk_import` AFTER INSERT ON `items_two` FOR EACH ROW BEGIN
    
        DECLARE this_brand_id integer;
        DECLARE this_color_id integer;
        DECLARE this_unit_id integer;
        DECLARE this_category_id integer;
        
        DECLARE brand_doesexist varchar(30) DEFAULT NULL;
        DECLARE color_doesexist varchar(30) DEFAULT NULL;
        DECLARE unit_doesexist varchar(30) DEFAULT NULL;
        DECLARE category_doesexist varchar(30) DEFAULT NULL;

        
        SELECT brands.brand_id INTO this_brand_id FROM brands WHERE brands.brand_name = NEW.brand_id;    
        SELECT colors.color_id INTO this_color_id FROM colors WHERE colors.color_name = NEW.color;
        SELECT units.unit_id INTO this_unit_id FROM units WHERE units.unit_name = NEW.unit;
        SELECT categories.cat_id INTO this_category_id FROM categories WHERE categories.cat_name = NEW.category;

        
        -- SELECT ifnull((select brand_id from brands where brand_id = this_brand_id), 'Empty') INTO brand_doesexist;
        -- SELECT ifnull((select color_id from colors where color_id = this_color_id), 'Empty') INTO color_doesexist;
        SELECT ifnull((select unit_id from units where unit_id = this_unit_id), 'Empty') INTO unit_doesexist;
        SELECT ifnull((select cat_id from categories where cat_id = this_category_id), 'Empty') INTO category_doesexist;

        IF unit_doesexist = 'Empty' OR category_doesexist = 'Empty' THEN
        
            INSERT IGNORE
                INTO items_three(
                    brand_id,
                    tax_type_id,
                    specify,
                    category,
                    unit,
                    item_name,
                    buying_price,
                    marked_price,
                    selling_price,
                    color,
                    narrative,
                    barcode,
                    reference,
                    reorder_level,
                    opening_stock
                )
                VALUES(
                    NEW.brand_id,
                    NEW.tax_type_id,
                    NEW.specify,
                    NEW.category,
                    NEW.unit,
                    NEW.item_name,
                    NEW.buying_price,
                    NEW.marked_price,
                    NEW.selling_price,
                    NEW.color,
                    NEW.narrative,
                    NEW.barcode,
                    NEW.reference,
                    NEW.reorder_level,
                    NEW.opening_stock
                );

        ELSE
        
            INSERT IGNORE
                INTO items(
                    brand_id,
                    tax_type_id,
                    category_id,
                    unit_id,
                    item_name,
                    buying_price,
                    marked_price,
                    selling_price,
                    color_id,
                    narrative,
                    barcode,
                    reference,
                    reorder_level,
                    available_qty
                )
                VALUES(
                    this_brand_id,
                    tax_type_id,
                    this_category_id,
                    this_unit_id,
                    NEW.item_name,
                    NEW.buying_price,
                    NEW.marked_price,
                    NEW.selling_price,
                    this_color_id,
                    NEW.narrative,
                    NEW.barcode,
                    NEW.reference,
                    NEW.reorder_level,
                    NEW.opening_stock
                );
            
            IF ROW_COUNT() = 0 THEN 
            
            INSERT IGNORE
                INTO items_three(
                    brand_id,
                    tax_type_id,
                    specify,
                    category,
                    unit,
                    item_name,
                    buying_price,
                    marked_price,
                    selling_price,
                    color,
                    narrative,
                    barcode,
                    reference,
                    reorder_level,
                    opening_stock
                )
                VALUES(
                    NEW.brand_id,
                    NEW.tax_type_id,
                    NEW.specify,
                    NEW.category,
                    NEW.unit,
                    NEW.item_name,
                    NEW.buying_price,
                    NEW.marked_price,
                    NEW.selling_price,
                    NEW.color,
                    NEW.narrative,
                    NEW.barcode,
                    NEW.reference,
                    NEW.reorder_level,
                    NEW.opening_stock
                );
                
            END IF;

        END IF;

    END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `item_batches`
--

CREATE TABLE `item_batches` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `batch_code` varchar(50) NOT NULL,
  `batch_qty` double NOT NULL,
  `batch_balance` double NOT NULL,
  `expiry_date` date NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `item_ledger`
--

CREATE TABLE `item_ledger` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `ledger_type` enum('in','out') NOT NULL,
  `qty` double NOT NULL,
  `entity_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `table_id` varchar(50) DEFAULT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `item_ledger`
--

INSERT INTO `item_ledger` (`id`, `org_id`, `item_id`, `ledger_type`, `qty`, `entity_id`, `username`, `table_id`, `table_name`, `narrative`, `time_stamp`) VALUES
(1, 7, 6, 'out', 1, 1, 'admin', '1', 'orders', 'Credit  Sale', '2022-10-05 12:37:15'),
(2, 7, 6, 'out', 1, 1, 'admin', '15', 'orders', 'Cash Sale', '2022-10-10 05:34:27'),
(3, 7, 7, 'out', 1, 1, 'admin', '16', 'orders', 'Cash Sale', '2022-10-10 05:51:00'),
(4, 7, 11, 'out', 1, 1, 'admin', '17', 'orders', 'Cash Sale', '2022-10-10 05:52:42'),
(5, 7, 6, 'out', 1, 1, 'admin', '18', 'orders', 'Cash Sale', '2022-10-10 05:57:08'),
(6, 7, 6, 'out', 1, 1, 'admin', '19', 'orders', 'Cash Sale', '2022-10-10 06:00:29'),
(7, 7, 6, 'out', 1, 1, 'admin', '20', 'orders', 'Cash Sale', '2022-10-10 06:14:40'),
(8, 7, 11, 'out', 1, 1, 'admin', '21', 'orders', 'Cash Sale', '2022-10-10 06:49:46'),
(9, 7, 6, 'out', 1, 1, 'admin', '22', 'orders', 'Cash Sale', '2022-10-10 07:54:14'),
(10, 7, 7, 'out', 1, 1, 'admin', '22', 'orders', 'Cash Sale', '2022-10-10 07:54:14'),
(11, 7, 6, 'out', 1, 1, 'admin', '23', 'orders', 'Cash Sale', '2022-10-10 08:42:31'),
(12, 7, 8, 'out', 1, 1, 'admin', '23', 'orders', 'Cash Sale', '2022-10-10 08:42:31'),
(13, 7, 8, 'out', 1, 1, 'admin', '24', 'orders', 'Cash Sale', '2022-10-19 06:32:55'),
(14, 7, 7, 'out', 1, 1, 'admin', '25', 'orders', 'Cash Sale', '2022-10-19 06:33:31'),
(15, 7, 6, 'out', 1, 1, 'admin', '26', 'orders', 'Cash Sale', '2022-10-19 08:46:50'),
(16, 7, 6, 'out', 1, 1, 'admin', '27', 'orders', 'Cash Sale', '2022-10-21 07:28:21'),
(17, 7, 6, 'out', 1, 1, 'admin', '28', 'orders', 'Cash Sale', '2022-10-21 07:32:25'),
(18, 7, 6, 'out', 1, 1, 'admin', '29', 'orders', 'Cash Sale', '2022-10-21 07:37:17'),
(19, 7, 6, 'out', 1, 1, 'admin', '30', 'orders', 'Cash Sale', '2022-10-21 07:39:37'),
(20, 7, 7, 'out', 1, 1, 'admin', '31', 'orders', 'Cash Sale', '2022-10-21 07:40:23'),
(21, 7, 6, 'out', 1, 1, 'admin', '32', 'orders', 'Cash Sale', '2022-10-21 08:55:44'),
(22, 7, 7, 'out', 1, 1, 'admin', '32', 'orders', 'Cash Sale', '2022-10-21 08:55:44'),
(23, 7, 6, 'out', 1, 1, 'admin', '33', 'orders', 'Cash Sale', '2022-10-21 08:59:14'),
(24, 7, 7, 'out', 1, 1, 'admin', '34', 'orders', 'Cash Sale', '2022-10-21 09:00:16'),
(25, 7, 6, 'out', 1, 1, 'admin', '35', 'orders', 'Cash Sale', '2022-10-21 09:00:45'),
(26, 7, 7, 'out', 1, 1, 'admin', '36', 'orders', 'Cash Sale', '2022-10-21 09:09:15'),
(27, 7, 8, 'out', 1, 1, 'admin', '36', 'orders', 'Cash Sale', '2022-10-21 09:09:15'),
(28, 7, 6, 'out', 1, 1, 'admin', '37', 'orders', 'Cash Sale', '2022-10-21 09:42:58'),
(29, 7, 6, 'out', 1, 1, 'admin', '38', 'orders', 'Cash Sale', '2022-10-21 12:11:06'),
(30, 7, 7, 'out', 1, 1, 'admin', '39', 'orders', 'Cash Sale', '2022-10-21 13:54:52'),
(31, 7, 8, 'out', 1, 1, 'admin', '39', 'orders', 'Cash Sale', '2022-10-21 13:54:52'),
(32, 7, 6, 'out', 1, 1, 'admin', '40', 'orders', 'Cash Sale', '2022-10-24 06:03:08'),
(33, 7, 6, 'out', 1, 1, 'admin', '41', 'orders', 'Cash Sale', '2022-10-24 06:25:43'),
(34, 7, 6, 'out', 1, 1, 'admin', '42', 'orders', 'Cash Sale', '2022-10-24 06:30:13'),
(35, 7, 7, 'out', 1, 1, 'admin', '42', 'orders', 'Cash Sale', '2022-10-24 06:30:13'),
(36, 7, 8, 'out', 1, 1, 'admin', '43', 'orders', 'Cash Sale', '2022-10-24 06:32:29'),
(37, 7, 6, 'out', 1, 1, 'admin', '44', 'orders', 'Cash Sale', '2022-10-24 07:07:05'),
(38, 7, 7, 'out', 1, 1, 'admin', '45', 'orders', 'Cash Sale', '2022-10-24 07:07:27'),
(39, 7, 6, 'out', 1, 1, 'admin', '0', 'orders', 'Cash Sale', '2022-11-23 08:44:22'),
(78, 7, 7, 'out', 1, 1, 'admin', '51', 'orders', 'Cash Sale', '2022-11-23 08:51:22'),
(79, 2, 15, 'out', 1, 4, 'eric@gmail.com', '29', 'orders', 'Cash Sale', '2022-11-24 09:53:22'),
(80, 2, 15, 'out', 1, 4, 'eric@gmail.com', '30', 'orders', 'Cash Sale', '2022-11-24 09:53:43'),
(81, 2, 15, 'out', 1, 4, 'eric@gmail.com', '31', 'orders', 'Cash Sale', '2022-11-24 09:54:40'),
(82, 2, 15, 'out', 1, 4, 'eric@gmail.com', '41', 'orders', 'Cash Sale', '2022-11-24 10:17:58'),
(83, 2, 15, 'out', 1, 4, 'eric@gmail.com', '42', 'orders', 'Cash Sale', '2022-11-24 10:18:00'),
(84, 2, 15, 'out', 1, 4, 'eric@gmail.com', '43', 'orders', 'Cash Sale', '2022-11-24 10:18:00'),
(85, 2, 15, 'out', 1, 4, 'eric@gmail.com', '44', 'orders', 'Cash Sale', '2022-11-24 10:18:01'),
(86, 2, 15, 'out', 1, 4, 'eric@gmail.com', '45', 'orders', 'Cash Sale', '2022-11-24 10:18:02'),
(87, 2, 15, 'out', 1, 4, 'eric@gmail.com', '46', 'orders', 'Cash Sale', '2022-11-24 10:18:02'),
(88, 2, 15, 'out', 1, 4, 'eric@gmail.com', '47', 'orders', 'Cash Sale', '2022-11-24 10:22:44'),
(89, 2, 15, 'out', 1, 4, 'eric@gmail.com', '48', 'orders', 'Cash Sale', '2022-11-24 10:22:47'),
(90, 2, 15, 'out', 1, 4, 'eric@gmail.com', '49', 'orders', 'Cash Sale', '2022-11-24 10:22:47'),
(91, 2, 15, 'out', 1, 4, 'eric@gmail.com', '50', 'orders', 'Cash Sale', '2022-11-24 10:22:50'),
(92, 2, 15, 'out', 1, 4, 'eric@gmail.com', '51', 'orders', 'Cash Sale', '2022-11-24 10:26:45'),
(93, 2, 15, 'out', 1, 4, 'eric@gmail.com', '52', 'orders', 'Cash Sale', '2022-11-24 10:27:42'),
(94, 2, 15, 'out', 1, 4, 'eric@gmail.com', '53', 'orders', 'Cash Sale', '2022-11-24 10:28:18'),
(95, 2, 15, 'out', 1, 4, 'eric@gmail.com', '54', 'orders', 'Cash Sale', '2022-11-24 10:29:19'),
(96, 2, 15, 'out', 1, 4, 'eric@gmail.com', '55', 'orders', 'Cash Sale', '2022-11-24 10:29:33'),
(97, 2, 15, 'out', 1, 4, 'eric@gmail.com', '56', 'orders', 'Cash Sale', '2022-11-24 10:29:52'),
(98, 2, 15, 'out', 1, 4, 'eric@gmail.com', '57', 'orders', 'Cash Sale', '2022-11-24 10:30:08'),
(99, 2, 15, 'out', 1, 4, 'eric@gmail.com', '58', 'orders', 'Cash Sale', '2022-11-24 10:30:36'),
(102, 2, 15, 'out', 1, 4, 'eric@gmail.com', '61', 'orders', 'Cash Sale', '2022-11-24 10:39:50'),
(103, 2, 15, 'out', 1, 4, 'eric@gmail.com', '62', 'orders', 'Cash Sale', '2022-11-24 10:41:42'),
(104, 2, 16, 'out', 1, 4, 'eric@gmail.com', '63', 'orders', 'Cash Sale', '2022-11-24 10:47:30'),
(105, 2, 16, 'out', 1, 4, 'eric@gmail.com', '64', 'orders', 'Cash Sale', '2022-11-24 10:47:31'),
(106, 2, 16, 'out', 1, 4, 'eric@gmail.com', '65', 'orders', 'Cash Sale', '2022-11-24 10:47:32'),
(107, 2, 16, 'out', 1, 4, 'eric@gmail.com', '66', 'orders', 'Cash Sale', '2022-11-24 10:47:33'),
(108, 2, 16, 'out', 1, 4, 'eric@gmail.com', '67', 'orders', 'Cash Sale', '2022-11-24 10:47:33'),
(109, 2, 16, 'out', 1, 4, 'eric@gmail.com', '68', 'orders', 'Cash Sale', '2022-11-24 10:47:33'),
(110, 2, 16, 'out', 1, 4, 'eric@gmail.com', '69', 'orders', 'Cash Sale', '2022-11-24 10:48:09'),
(111, 2, 16, 'out', 1, 4, 'eric@gmail.com', '70', 'orders', 'Cash Sale', '2022-11-24 10:50:29'),
(112, 1, 17, 'out', 1, 1, 'george@gmail.com', '71', 'orders', 'Cash Sale', '2022-11-25 05:58:02'),
(113, 1, 17, 'out', 1, 1, 'george@gmail.com', '72', 'orders', 'Cash Sale', '2022-11-25 10:51:54'),
(114, 1, 18, 'out', 1, 1, 'george@gmail.com', '73', 'orders', 'Cash Sale', '2022-12-02 08:21:43'),
(115, 1, 18, 'out', 1, 1, 'george@gmail.com', '74', 'orders', 'Cash Sale', '2022-12-02 08:23:40'),
(116, 1, 19, 'out', 1, 1, 'george@gmail.com', '75', 'orders', 'Cash Sale', '2022-12-02 08:47:22'),
(117, 1, 19, 'out', 1, 1, 'george@gmail.com', '76', 'orders', 'Cash Sale', '2022-12-02 08:51:09'),
(118, 1, 17, 'out', 1, 1, 'george@gmail.com', '77', 'orders', 'Cash Sale', '2022-12-02 08:55:24'),
(119, 1, 19, 'out', 1, 1, 'george@gmail.com', '78', 'orders', 'Cash Sale', '2022-12-02 09:00:10'),
(120, 1, 18, 'out', 1, 1, 'george@gmail.com', '79', 'orders', 'Cash Sale', '2022-12-02 09:02:16'),
(121, 9, 21, 'out', 1, 13, 't1@gmail.com', '81', 'orders', 'Cash Sale', '2022-12-12 13:46:01'),
(122, 9, 21, 'out', 1, 13, 't1@gmail.com', '82', 'orders', 'Cash Sale', '2022-12-12 13:46:42'),
(123, 9, 21, 'out', 1, 13, 't1@gmail.com', '83', 'orders', 'Cash Sale', '2022-12-12 13:50:41');

-- --------------------------------------------------------

--
-- Table structure for table `item_recipe_items`
--

CREATE TABLE `item_recipe_items` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `recipe_code` varchar(20) NOT NULL,
  `measurement` varchar(50) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `narrative` varchar(50) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `item_requests`
--

CREATE TABLE `item_requests` (
  `item_request_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `item_store_id` int(11) DEFAULT NULL,
  `store_id` int(11) DEFAULT NULL,
  `approver_id` int(11) DEFAULT NULL,
  `request_date` date DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `item_returned`
--

CREATE TABLE `item_returned` (
  `item_return_id` int(11) NOT NULL,
  `reference` varchar(20) NOT NULL,
  `store_id` int(11) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_status_id` int(11) NOT NULL,
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `return_condition` enum('Good','Spoilt') NOT NULL DEFAULT 'Good',
  `qty` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `return_date` date NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `item_single`
--

CREATE TABLE `item_single` (
  `item_single_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `item_id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `item_serial` varchar(200) NOT NULL,
  `reference` text DEFAULT NULL,
  `item_condition` enum('New','Used','Good','Old','Spoiled') NOT NULL DEFAULT 'Good',
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item_single`
--

INSERT INTO `item_single` (`item_single_id`, `org_id`, `item_id`, `department_id`, `item_serial`, `reference`, `item_condition`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 7, 0, '', '.png', 'Good', NULL, '2022-10-07 10:45:10', '2022-10-07 10:45:10');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `item_status`
--

INSERT INTO `item_status` (`item_status_id`, `org_id`, `item_status_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Purchase Return', 1, NULL, '2022-10-05 09:22:28', '2022-06-22 19:26:46'),
(2, 1, 'Sale Return', 1, NULL, '2022-10-05 09:22:28', '2022-06-22 19:26:46');

-- --------------------------------------------------------

--
-- Table structure for table `item_wastes`
--

CREATE TABLE `item_wastes` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `waste_date` date NOT NULL,
  `status_id` int(11) NOT NULL DEFAULT 3,
  `created_by` int(11) NOT NULL,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `loan_types`
--

CREATE TABLE `loan_types` (
  `loan_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `loan_type_name` varchar(100) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `loan_types`
--

INSERT INTO `loan_types` (`loan_type_id`, `org_id`, `loan_type_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Business Loan', 1, NULL, '2022-10-05 09:22:28', '2020-02-16 15:48:18'),
(2, 1, 'Personal Loan', 1, NULL, '2022-10-05 09:22:28', '2020-02-16 15:48:18');

-- --------------------------------------------------------

--
-- Table structure for table `movement_records`
--

CREATE TABLE `movement_records` (
  `movement_record_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 0,
  `entity_id` int(11) NOT NULL,
  `latitude` varchar(50) NOT NULL,
  `longitude` varchar(50) NOT NULL,
  `date_time` varchar(20) DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 0,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `movement_records`
--

INSERT INTO `movement_records` (`movement_record_id`, `org_id`, `entity_id`, `latitude`, `longitude`, `date_time`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(11, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:34:38'),
(12, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:34:38'),
(13, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:34:38'),
(14, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:34:38'),
(15, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:34:38'),
(16, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:43:02'),
(17, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:43:02'),
(18, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:43:02'),
(19, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:43:02'),
(20, 1, 2, '1.343434', '34424', '23:11', 0, NULL, '2022-10-05 09:22:28', '2020-04-08 18:43:02');

-- --------------------------------------------------------

--
-- Table structure for table `mpesa_callbacks`
--

CREATE TABLE `mpesa_callbacks` (
  `mpesa_callback_id` int(11) NOT NULL,
  `callback_data` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mpesa_callbacks`
--

INSERT INTO `mpesa_callbacks` (`mpesa_callback_id`, `callback_data`, `date_modified`, `time_stamp`) VALUES
(1, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"17832-1672761-1\",\"CheckoutRequestID\":\"ws_CO_20012022151240998244\",\"ResultCode\":0,\"ResultDesc\":\"The service request is processed successfully.\",\"CallbackMetadata\":{\"Item\":[{\"Name\":\"Amount\",\"Value\":8000.00},{\"Name\":\"MpesaReceiptNumber\",\"Value\":\"QAK8VCWUIK\"},{\"Name\":\"Balance\"},{\"Name\":\"TransactionDate\",\"Value\":20220120151247},{\"Name\":\"PhoneNumber\",\"Value\":254712398198}]}}}}', '2022-10-05 09:22:28', '2022-04-25 18:49:03'),
(2, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"6355-26355776-1\",\"CheckoutRequestID\":\"ws_CO_21012022210039422351\",\"ResultCode\":1032,\"ResultDesc\":\"Request cancelled by user\"}}}', '2022-10-05 09:22:28', '2022-04-25 18:49:03'),
(3, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"111290-39208979-1\",\"CheckoutRequestID\":\"ws_CO_22012022091224130351\",\"ResultCode\":1,\"ResultDesc\":\"The balance is insufficient for the transaction\"}}}', '2022-10-05 09:22:28', '2022-04-25 18:49:03'),
<<<<<<<< HEAD:database/invoice.sql
(4, '', '2022-12-09 08:57:46', '2022-12-09 08:57:46'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"53284-79671090-1\",\"CheckoutRequestID\":\"ws_CO_14122022143935998705030613\",\"ResultCode\":2001,\"ResultDesc\":\"The initiator information is invalid.\"}}}', '2022-12-14 11:39:43', '2022-12-14 11:39:43'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"25135-33533390-1\",\"CheckoutRequestID\":\"ws_CO_14122022145507342705030613\",\"ResultCode\":2001,\"ResultDesc\":\"The initiator information is invalid.\"}}}', '2022-12-14 11:55:19', '2022-12-14 11:55:19'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"32482-31967763-1\",\"CheckoutRequestID\":\"ws_CO_14122022145639416705030613\",\"ResultCode\":2001,\"ResultDesc\":\"The initiator information is invalid.\"}}}', '2022-12-14 11:56:50', '2022-12-14 11:56:50'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"10735-18647528-1\",\"CheckoutRequestID\":\"ws_CO_14122022145747143705030613\",\"ResultCode\":2001,\"ResultDesc\":\"The initiator information is invalid.\"}}}', '2022-12-14 11:57:55', '2022-12-14 11:57:55'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"115208-79739204-1\",\"CheckoutRequestID\":\"ws_CO_14122022150204284705030613\",\"ResultCode\":1037,\"ResultDesc\":\"DS timeout user cannot be reached\"}}}', '2022-12-14 12:02:06', '2022-12-14 12:02:06'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"6097-81121041-1\",\"CheckoutRequestID\":\"ws_CO_14122022151945294705030613\",\"ResultCode\":1037,\"ResultDesc\":\"DS timeout user cannot be reached\"}}}', '2022-12-14 12:19:47', '2022-12-14 12:19:47'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"2338-81167354-1\",\"CheckoutRequestID\":\"ws_CO_14122022152447662705030613\",\"ResultCode\":1037,\"ResultDesc\":\"DS timeout user cannot be reached\"}}}', '2022-12-14 12:24:49', '2022-12-14 12:24:49'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"8501-82300920-1\",\"CheckoutRequestID\":\"ws_CO_14122022153731983705030613\",\"ResultCode\":1037,\"ResultDesc\":\"DS timeout user cannot be reached\"}}}', '2022-12-14 12:37:34', '2022-12-14 12:37:34'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"59554-81127680-1\",\"CheckoutRequestID\":\"ws_CO_14122022154213103705030613\",\"ResultCode\":1037,\"ResultDesc\":\"DS timeout user cannot be reached\"}}}', '2022-12-14 12:42:15', '2022-12-14 12:42:15'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"6088-81195829-1\",\"CheckoutRequestID\":\"ws_CO_14122022154507434705030613\",\"ResultCode\":8006,\"ResultDesc\":\"The security credential is locked.\"}}}', '2022-12-14 12:45:15', '2022-12-14 12:45:15'),
(0, '{\"Body\":{\"stkCallback\":{\"MerchantRequestID\":\"8505-82332220-1\",\"CheckoutRequestID\":\"ws_CO_14122022154714244705030613\",\"ResultCode\":0,\"ResultDesc\":\"The service request is processed successfully.\",\"CallbackMetadata\":{\"Item\":[{\"Name\":\"Amount\",\"Value\":1.00},{\"Name\":\"MpesaReceiptNumber\",\"Value\":\"QLE05WKLJS\"},{\"Name\":\"Balance\"},{\"Name\":\"TransactionDate\",\"Value\":20221214154723},{\"Name\":\"PhoneNumber\",\"Value\":254705030613}]}}}}', '2022-12-14 12:47:24', '2022-12-14 12:47:24');
========
(4, '', '2022-12-09 08:57:46', '2022-12-09 08:57:46');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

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
<<<<<<<< HEAD:database/invoice.sql
  `Org_id` varchar(200) DEFAULT NULL,
========
  `org_id` varchar(200) DEFAULT NULL,
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
  `payment_status` enum('Paid','Unpaid') NOT NULL DEFAULT 'Unpaid',
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `mpesa_payments`
--

<<<<<<<< HEAD:database/invoice.sql
INSERT INTO `mpesa_payments` (`mpesa_payment_id`, `MerchantRequestID`, `PhoneNumber`, `TransID`, `TransactionDate`, `Amount`, `BusinessShortCode`, `BillRefNumber`, `InvoiceNumber`, `ThirdPartyTransID`, `MpesaReceiptNumber`, `CheckoutRequestID`, `MiddleName`, `ResultCode`, `Balance`, `ResultDesc`, `Org_id`, `payment_status`, `date_modified`, `time_stamp`) VALUES
(1, '14200-7475072-1', '254711232913', NULL, '20210115102614', 10000, '522123', NULL, NULL, 'J25T15K4G9', 'PAF7N03UAL', 'ws_CO_15012021102521104732', NULL, '0', NULL, 'The service request is processed successfully', NULL, 'Unpaid', '2022-10-05 09:22:28', '2022-04-26 08:54:20'),
(2, '29984-906700-1', '254707363851', NULL, '20210115110306', 2420, '522123', NULL, NULL, 'J26T164YMQ', 'PAF6N1K03O', 'ws_CO_15012021110541439385', NULL, '0', NULL, 'The service request is processed successfully', NULL, 'Paid', '2022-10-05 09:22:28', '2022-04-26 08:54:20'),
(3, NULL, NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Unpaid', '2022-12-09 08:57:47', '2022-12-09 08:57:47'),
(4, '53284-79671090-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022143935998705030613', NULL, '2001', NULL, 'The initiator information is invalid.', NULL, 'Unpaid', '2022-12-14 11:39:43', '2022-12-14 11:39:43'),
(11, '8501-82300920-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022153731983705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', '9', 'Unpaid', '2022-12-14 12:37:34', '2022-12-14 12:37:34'),
(10, '2338-81167354-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022152447662705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', '9', 'Unpaid', '2022-12-14 12:24:49', '2022-12-14 12:24:49'),
(9, '6097-81121041-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022151945294705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', NULL, 'Unpaid', '2022-12-14 12:19:47', '2022-12-14 12:19:47'),
(8, '115208-79739204-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022150204284705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', NULL, 'Unpaid', '2022-12-14 12:02:06', '2022-12-14 12:02:06'),
(12, '59554-81127680-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022154213103705030613', NULL, '1037', NULL, 'DS timeout user cannot be reached', '9', 'Unpaid', '2022-12-14 12:42:15', '2022-12-14 12:42:15'),
(13, '6088-81195829-1', NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, 'ws_CO_14122022154507434705030613', NULL, '8006', NULL, 'The security credential is locked.', '9', 'Unpaid', '2022-12-14 12:45:15', '2022-12-14 12:45:15'),
(14, '8505-82332220-1', '254705030613', NULL, '20221214154723', 1, '208004', NULL, NULL, NULL, 'QLE05WKLJS', 'ws_CO_14122022154714244705030613', NULL, '0', NULL, 'The service request is processed successfully.', '9', 'Unpaid', '2022-12-14 12:47:24', '2022-12-14 12:47:24');
========
INSERT INTO `mpesa_payments` (`mpesa_payment_id`, `MerchantRequestID`, `PhoneNumber`, `TransID`, `TransactionDate`, `Amount`, `BusinessShortCode`, `BillRefNumber`, `InvoiceNumber`, `ThirdPartyTransID`, `MpesaReceiptNumber`, `CheckoutRequestID`, `MiddleName`, `ResultCode`, `Balance`, `ResultDesc`, `org_id`, `payment_status`, `date_modified`, `time_stamp`) VALUES
(1, '14200-7475072-1', '254711232913', NULL, '20210115102614', 10000, '522123', NULL, NULL, 'J25T15K4G9', 'PAF7N03UAL', 'ws_CO_15012021102521104732', NULL, '0', NULL, 'The service request is processed successfully', '1', 'Unpaid', '2022-12-15 10:15:29', '2022-04-26 08:54:20'),
(2, '29984-906700-1', '254707363851', NULL, '20210115110306', 2420, '522123', NULL, NULL, 'J26T164YMQ', 'PAF6N1K03O', 'ws_CO_15012021110541439385', NULL, '0', NULL, 'The service request is processed successfully', '9', 'Paid', '2022-12-15 09:50:33', '2022-04-26 08:54:20'),
(3, NULL, NULL, NULL, NULL, NULL, '208004', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Unpaid', '2022-12-09 08:57:47', '2022-12-09 08:57:47');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `type` varchar(200) NOT NULL,
  `org_id` int(11) DEFAULT NULL,
  `parent_order` int(11) DEFAULT NULL,
  `transaction_type_id` int(11) NOT NULL,
  `entity_id` int(11) NOT NULL,
  `customer_supplier_id` int(11) DEFAULT NULL,
  `payment_mode_id` int(11) DEFAULT NULL,
  `shift_id` int(11) DEFAULT NULL,
  `time_range` enum('Long term','Short term') NOT NULL DEFAULT 'Long term',
  `bill_no` varchar(255) NOT NULL,
  `reference` varchar(50) DEFAULT NULL,
  `lpo_number` varchar(30) DEFAULT NULL,
  `eating_table_id` int(11) DEFAULT NULL,
  `date_time` varchar(255) NOT NULL,
  `service_charge` varchar(255) NOT NULL,
  `tax_charge` decimal(10,2) DEFAULT 0.00,
  `net_amount` varchar(255) NOT NULL,
  `discount` varchar(255) DEFAULT NULL,
  `paid_status` tinyint(1) NOT NULL DEFAULT 0,
  `paid_amount` varchar(200) NOT NULL,
  `paying_balance` varchar(200) NOT NULL,
  `change_return` varchar(200) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `payment_due` date DEFAULT NULL,
  `points` int(11) DEFAULT 0,
  `date_due` varchar(150) NOT NULL,
  `from_date` date DEFAULT NULL,
  `to_date` date DEFAULT NULL,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` date NOT NULL DEFAULT current_timestamp(),
  `customer_id` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `type`, `org_id`, `parent_order`, `transaction_type_id`, `entity_id`, `customer_supplier_id`, `payment_mode_id`, `shift_id`, `time_range`, `bill_no`, `reference`, `lpo_number`, `eating_table_id`, `date_time`, `service_charge`, `tax_charge`, `net_amount`, `discount`, `paid_status`, `paid_amount`, `paying_balance`, `change_return`, `active`, `payment_due`, `points`, `date_due`, `from_date`, `to_date`, `narrative`, `date_modified`, `time_stamp`, `customer_id`) VALUES
(92, 'Quote', 9, NULL, 1, 13, 14, 1, NULL, 'Long term', 't1@/22/12/', '1', NULL, NULL, '2022-12-16', '0', '0.00', '10000', '0', 0, '0', '10000.00', '0', 1, NULL, 100, '2022-12-12', NULL, NULL, 'jn', '2022-12-12 14:13:36', '2022-12-12', '14'),
(93, 'Quote', 9, NULL, 1, 13, 14, 1, NULL, 'Long term', 'T1@/22/12/92', '1', NULL, NULL, '2022-12-29', '0', '0.00', '10000', '0', 0, '0', '10000.00', '0', 1, NULL, 100, '2023-01-07', NULL, NULL, 'nn', '2022-12-12 14:19:04', '2022-12-12', '14'),
(94, 'Quote', 9, NULL, 1, 13, 0, 1, NULL, 'Long term', 'T1@/22/12/93', '1', NULL, NULL, '2022-12-12', '0', '0.00', '10000', '0', 0, '0', '10000.00', '0', 1, NULL, 100, '2023-01-07', NULL, NULL, 'ss', '2022-12-12 14:47:01', '2022-12-12', '0'),
(95, 'Quote', 9, NULL, 1, 13, 0, 1, NULL, 'Long term', 'T1@/22/12/94', '1', NULL, NULL, '2022-12-12', '0', '0.00', '10000', '0', 0, '0', '10000.00', '0', 1, NULL, 100, '2022-12-30', NULL, NULL, 'j', '2022-12-12 14:49:43', '2022-12-12', '0'),
(96, 'Quote', 1, NULL, 1, 1, 2, 1, NULL, 'Long term', 'SEM/22/12/95', '1', NULL, NULL, '2022-12-28', '0', '0.00', '250000', '0', 2, '200000', '50000', '0', 1, NULL, 2500, '2022-12-12', NULL, NULL, 'hh', '2022-12-12 16:11:17', '2022-12-12', '2'),
(97, 'Quote', 1, NULL, 1, 1, 3, 1, NULL, 'Long term', 'SEM/22/12/96', '1', NULL, NULL, '2022-12-12', '0', '0.00', '250000', '0', 0, '0', '250000.00', '0', 1, NULL, 2500, '2022-12-31', NULL, NULL, 'xd', '2022-12-12 14:57:18', '2022-12-12', '3'),
(98, 'Quote', 1, NULL, 1, 1, 2, 1, NULL, 'Long term', 'SEM/22/12/97', '1', NULL, NULL, '2022-12-31', '0', '0.00', '12000', '0', 0, '0', '12000.00', '0', 1, NULL, 120, '2022-12-12', NULL, NULL, 'xd', '2022-12-12 14:58:43', '2022-12-12', '2'),
(99, 'Invoice', 1, NULL, 1, 1, 3, 1, NULL, 'Long term', 'SEM/22/12/98', '1', NULL, NULL, '2022-12-12', '0', '0.00', '12000', '0', 0, '0', '12000.00', '0', 1, NULL, 120, '2023-01-07', NULL, NULL, 'jh', '2022-12-12 15:42:25', '2022-12-12', '3'),
(100, 'Invoice', 1, NULL, 1, 1, 15, 1, NULL, 'Long term', 'SEM/22/13/99', '1', NULL, NULL, '2022-12-13', '0', '0.00', '12000', '0', 0, '0', '12000.00', '0', 1, NULL, 120, '2023-01-07', NULL, NULL, 'sasa', '2022-12-13 08:01:39', '2022-12-13', '15'),
(101, 'Invoice', 1, NULL, 1, 1, 2, 1, NULL, 'Long term', 'SEM/22/13/100', '1', NULL, NULL, '2022-12-29', '0', '0.00', '12000', '0', 0, '0', '12000.00', '0', 1, NULL, 120, '2023-01-07', NULL, NULL, 'asdasd', '2022-12-13 08:06:17', '2022-12-13', '3'),
<<<<<<<< HEAD:database/invoice.sql
(102, 'Quote', 1, NULL, 1, 1, 15, 1, NULL, 'Long term', 'SEM/22/13/101', '1', NULL, NULL, '2022-12-13', '0', '0.00', '12000', '0', 0, '0', '12000.00', '0', 1, NULL, 120, '2023-01-06', NULL, NULL, 'sads', '2022-12-13 08:08:50', '2022-12-13', '15'),
(103, 'Invoice', 0, NULL, 1, 0, 0, 1, NULL, 'Long term', 'TES/23/24/102', '1', NULL, NULL, '2023-01-24', '0', '1600.00', '11600', '0', 0, '0', '11600.00', '0', 1, NULL, 116, '2023-01-24', NULL, NULL, 'ddvfgdg', '2023-01-24 07:57:19', '2023-01-24', '0'),
(115, 'Invoice', 21, NULL, 1, 29, 30, 1, NULL, 'Long term', 'DFG/23/24/103', '1', NULL, NULL, '2023-01-24', '0', '0.00', '0', '0', 0, '0', '', '0', 1, NULL, 0, '2023-01-24', NULL, NULL, 'ujkihjkm', '2023-01-24 08:04:27', '2023-01-24', '30'),
(116, 'Invoice', 21, NULL, 1, 29, 30, 1, NULL, 'Long term', 'DFG/23/24/115', '1', NULL, NULL, '2023-01-24', '0', '0.00', '1000', '0', 0, '0', '1000.00', '0', 1, NULL, 10, '2023-01-24', NULL, NULL, 'ss', '2023-01-24 08:06:54', '2023-01-24', '30');
========
(102, 'Quote', 1, NULL, 1, 1, 15, 1, NULL, 'Long term', 'SEM/22/13/101', '1', NULL, NULL, '2022-12-13', '0', '0.00', '12000', '0', 0, '0', '12000.00', '0', 1, NULL, 120, '2023-01-06', NULL, NULL, 'sads', '2022-12-13 08:08:50', '2022-12-13', '15');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `transaction_type_id` int(11) DEFAULT NULL,
  `store_id` int(11) DEFAULT NULL,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `qty` varchar(255) NOT NULL,
  `qty_returned` int(11) DEFAULT 0,
  `tax_id` int(11) NOT NULL,
  `tax_rate` double DEFAULT NULL,
  `buying_price` double DEFAULT NULL,
  `rate` varchar(255) NOT NULL,
  `discount` double DEFAULT NULL,
  `discount_percentage` double DEFAULT NULL,
  `amount` varchar(255) NOT NULL,
  `is_editted` tinyint(1) NOT NULL DEFAULT 0,
  `print_session` varchar(60) DEFAULT NULL,
  `expiry_date` text DEFAULT NULL,
  `batch_codes` text DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `used` int(11) NOT NULL DEFAULT 0,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `transaction_type_id`, `store_id`, `order_id`, `item_id`, `qty`, `qty_returned`, `tax_id`, `tax_rate`, `buying_price`, `rate`, `discount`, `discount_percentage`, `amount`, `is_editted`, `print_session`, `expiry_date`, `batch_codes`, `entity_id`, `used`, `date_modified`, `time_stamp`) VALUES
(1, 3, 7, 1, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-05 12:37:15', '2022-10-05 12:37:15'),
(2, 0, NULL, 2, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-05 13:00:25', '2022-10-05 13:00:25'),
(3, 0, NULL, 3, 9, '1', 0, 0, NULL, 25000, '25000', 0, 0, '25000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 09:24:27', '2022-10-06 09:24:27'),
(4, 0, NULL, 4, 9, '1', 0, 0, NULL, 25000, '25000', 0, 0, '25000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 09:26:37', '2022-10-06 09:26:37'),
(5, 0, NULL, 5, 7, '1', 0, 0, NULL, 100000, '100000', 0, 0, '100000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 09:27:46', '2022-10-06 09:27:46'),
(6, 0, NULL, 6, 9, '1', 0, 0, NULL, 25000, '25000', 0, 0, '25000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 09:30:59', '2022-10-06 09:30:59'),
(7, 0, NULL, 7, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 11:32:59', '2022-10-06 11:32:59'),
(8, 0, NULL, 8, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 12:12:55', '2022-10-06 12:12:55'),
(9, 0, NULL, 9, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 12:15:40', '2022-10-06 12:15:40'),
(10, 0, NULL, 10, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 12:16:21', '2022-10-06 12:16:21'),
(11, 0, NULL, 11, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 12:17:45', '2022-10-06 12:17:45'),
(12, 0, NULL, 12, 6, '1', 0, 0, NULL, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-06 12:18:34', '2022-10-06 12:18:34'),
(13, 0, NULL, 13, 9, '1', 0, 0, NULL, 25000, '25000', 0, 0, '25000', 0, NULL, NULL, NULL, 1, 0, '2022-10-07 10:53:37', '2022-10-07 10:53:37'),
(14, 0, NULL, 14, 7, '1', 0, 16000, NULL, 100000, '100000', 0, 0, '116000', 0, NULL, NULL, NULL, 1, 0, '2022-10-07 11:08:09', '2022-10-07 11:08:09'),
(15, 1, 7, 15, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 05:34:27', '2022-10-10 05:34:27'),
(16, 1, 7, 16, 7, '1', 0, 16000, 16, 100000, '100000', 0, 0, '116000.00', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 05:51:00', '2022-10-10 05:51:00'),
(17, 1, 7, 17, 11, '1', 0, 0, 0, 34535, '34535', 0, 0, '34535', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 05:52:42', '2022-10-10 05:52:42'),
(18, 1, 7, 18, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 05:57:08', '2022-10-10 05:57:08'),
(19, 1, 7, 19, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 06:00:29', '2022-10-10 06:00:29'),
(20, 1, 7, 20, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 06:14:40', '2022-10-10 06:14:40'),
(21, 1, 7, 21, 11, '1', 0, 0, 0, 34535, '34535', 0, 0, '34535', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 06:49:46', '2022-10-10 06:49:46'),
(22, 1, 7, 22, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 07:54:14', '2022-10-10 07:54:14'),
(23, 1, 7, 22, 7, '1', 0, 16000, 16, 100000, '100000', 0, 0, '116000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 07:54:14', '2022-10-10 07:54:14'),
(24, 1, 7, 23, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 08:42:31', '2022-10-10 08:42:31'),
(25, 1, 7, 23, 8, '1', 0, 0, 0, 30000, '30000', 0, 0, '30000', 0, NULL, NULL, NULL, 1, 0, '2022-10-10 08:42:31', '2022-10-10 08:42:31'),
(26, 1, 7, 24, 8, '1', 0, 0, 0, 30000, '30000', 0, 0, '30000', 0, NULL, NULL, NULL, 1, 0, '2022-10-19 06:32:55', '2022-10-19 06:32:55'),
(28, 1, 7, 26, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-19 08:46:50', '2022-10-19 08:46:50'),
(29, 1, 7, 27, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 07:28:21', '2022-10-21 07:28:21'),
(30, 1, 7, 28, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 07:32:25', '2022-10-21 07:32:25'),
(39, 1, 7, 36, 7, '1', 0, 16000, 16, 100000, '100000', 0, 0, '116000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 09:09:15', '2022-10-21 09:09:15'),
(40, 1, 7, 36, 8, '1', 0, 0, 0, 30000, '30000', 0, 0, '30000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 09:09:15', '2022-10-21 09:09:15'),
(41, 1, 7, 37, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 09:42:58', '2022-10-21 09:42:58'),
(42, 1, 7, 38, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 12:11:06', '2022-10-21 12:11:06'),
(43, 1, 7, 39, 7, '1', 0, 16000, NULL, 100000, '100000', 0, 0, '0', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 13:54:52', '2022-10-21 13:54:52'),
(44, 1, 7, 39, 8, '1', 0, 0, NULL, 30000, '30000', 0, 0, '116000', 0, NULL, NULL, NULL, 1, 0, '2022-10-21 13:54:52', '2022-10-21 13:54:52'),
(45, 1, 7, 40, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-24 06:03:08', '2022-10-24 06:03:08'),
(50, 1, 7, 44, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-10-24 07:07:05', '2022-10-24 07:07:05'),
(51, 1, 7, 45, 7, '1', 0, 16000, 16, 100000, '100000', 0, 0, '116000', 0, NULL, NULL, NULL, 1, 0, '2022-10-24 07:07:27', '2022-10-24 07:07:27'),
(52, 1, 7, 0, 6, '1', 0, 0, 0, 50000, '50000', 0, 0, '50000', 0, NULL, NULL, NULL, 1, 0, '2022-11-23 08:44:22', '2022-11-23 08:44:22'),
(132, 1, 2, 44, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:18:01', '2022-11-24 10:18:01'),
(133, 1, 2, 45, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:18:02', '2022-11-24 10:18:02'),
(134, 1, 2, 46, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:18:02', '2022-11-24 10:18:02'),
(135, 1, 2, 47, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:22:44', '2022-11-24 10:22:44'),
(136, 1, 2, 48, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:22:47', '2022-11-24 10:22:47'),
(137, 1, 2, 49, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:22:47', '2022-11-24 10:22:47'),
(140, 1, 2, 52, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:27:42', '2022-11-24 10:27:42'),
(142, 1, 2, 54, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:29:19', '2022-11-24 10:29:19'),
(143, 1, 2, 55, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:29:33', '2022-11-24 10:29:33'),
(144, 1, 2, 56, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:29:52', '2022-11-24 10:29:52'),
(145, 1, 2, 57, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:30:08', '2022-11-24 10:30:08'),
(146, 1, 2, 58, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:30:36', '2022-11-24 10:30:36'),
(149, 1, 2, 61, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:39:50', '2022-11-24 10:39:50'),
(150, 1, 2, 62, 15, '1', 0, 0, 0, 3000, '3000', 0, 0, '3000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:41:42', '2022-11-24 10:41:42'),
(151, 1, 2, 63, 16, '1', 0, 0, 0, 20000, '20000', 0, 0, '20000', 0, NULL, NULL, NULL, 4, 0, '2022-11-24 10:47:30', '2022-11-24 10:47:30'),
(159, 1, 1, 71, 17, '1', 0, 0, 0, 100000, '100000', 0, 0, '100000', 0, NULL, NULL, NULL, 1, 0, '2022-11-25 05:58:02', '2022-11-25 05:58:02'),
(160, 1, 1, 72, 17, '1', 0, 0, 0, 100000, '100000', 0, 0, '100000', 0, NULL, NULL, NULL, 1, 0, '2022-11-25 10:51:54', '2022-11-25 10:51:54'),
(161, 1, 1, 73, 18, '1', 0, 0, 0, 250000, '250000', 0, 0, '250000', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 08:21:43', '2022-12-02 08:21:43'),
(162, 1, 1, 74, 18, '1', 0, 0, 0, 250000, '250000', 0, 0, '250000', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 08:23:40', '2022-12-02 08:23:40'),
(163, 1, 1, 75, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 08:47:22', '2022-12-02 08:47:22'),
(164, 1, 1, 76, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 08:51:09', '2022-12-02 08:51:09'),
(165, 1, 1, 77, 17, '1', 0, 0, 0, 0, '0', 0, 0, '0', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 08:55:24', '2022-12-02 08:55:24'),
(166, 1, 1, 78, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 09:00:10', '2022-12-02 09:00:10'),
(167, 1, 1, 79, 18, '1', 0, 0, 0, 250000, '250000', 0, 0, '250000', 0, NULL, NULL, NULL, 1, 0, '2022-12-02 09:02:16', '2022-12-02 09:02:16'),
(169, 1, NULL, 81, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 13:46:01', '2022-12-12 13:46:01'),
(170, 1, NULL, 82, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 13:46:42', '2022-12-12 13:46:42'),
(171, 1, NULL, 83, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 13:50:41', '2022-12-12 13:50:41'),
(172, 1, NULL, 84, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 13:57:33', '2022-12-12 13:57:33'),
(173, 1, 9, 92, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 14:13:36', '2022-12-12 14:13:36'),
(174, 1, 9, 93, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 14:19:04', '2022-12-12 14:19:04'),
(175, 1, 9, 94, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 14:47:01', '2022-12-12 14:47:01'),
(176, 1, 9, 95, 21, '1', 0, 0, 0, 10000, '10000', 0, 0, '10000', 0, NULL, NULL, NULL, 13, 0, '2022-12-12 14:49:43', '2022-12-12 14:49:43'),
(177, 1, 1, 96, 18, '1', 0, 0, 0, 250000, '250000', 0, 0, '250000', 0, NULL, NULL, NULL, 1, 0, '2022-12-12 14:54:10', '2022-12-12 14:54:10'),
(178, 1, 1, 97, 18, '1', 0, 0, 0, 250000, '250000', 0, 0, '250000', 0, NULL, NULL, NULL, 1, 0, '2022-12-12 14:57:18', '2022-12-12 14:57:18'),
(179, 1, 1, 98, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-12 14:58:43', '2022-12-12 14:58:43'),
(180, 1, 1, 99, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-12 15:42:25', '2022-12-12 15:42:25'),
(181, 1, 1, 100, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-13 08:01:39', '2022-12-13 08:01:39'),
(182, 1, 1, 101, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-13 08:02:31', '2022-12-13 08:02:31'),
<<<<<<<< HEAD:database/invoice.sql
(183, 1, 1, 102, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-13 08:08:50', '2022-12-13 08:08:50'),
(0, 1, 0, 0, 0, '1', 0, 1600, 16, 10000, '10000', 0, 0, '11600', 0, NULL, NULL, NULL, 0, 0, '2023-01-24 07:57:19', '2023-01-24 07:57:19'),
(0, 1, 21, 115, 0, '1', 0, 0, 0, 1000, '1000', 0, 0, '1000', 0, NULL, NULL, NULL, 29, 0, '2023-01-24 08:04:27', '2023-01-24 08:04:27'),
(0, 1, 21, 116, 0, '1', 0, 0, 0, 1000, '1000', 0, 0, '1000', 0, NULL, NULL, NULL, 29, 0, '2023-01-24 08:06:32', '2023-01-24 08:06:32');
========
(183, 1, 1, 102, 19, '1', 0, 0, 0, 12000, '12000', 0, 0, '12000', 0, NULL, NULL, NULL, 1, 0, '2022-12-13 08:08:50', '2022-12-13 08:08:50');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

--
-- Triggers `order_items`
--
DELIMITER $$
CREATE TRIGGER `order_items_update_item_availability` AFTER INSERT ON `order_items` FOR EACH ROW BEGIN
   

    IF NEW.transaction_type_id = 1 THEN
      
      UPDATE items SET available_qty = (available_qty - NEW.qty) WHERE item_id = NEW.item_id;
      UPDATE items_store SET available_qty = (available_qty - NEW.qty) WHERE item_id = NEW.item_id AND store_id = NEW.store_id;
     
     ELSEIF NEW.transaction_type_id = 3 THEN
      
      UPDATE items SET available_qty = (available_qty - NEW.qty) WHERE item_id = NEW.item_id;
      UPDATE items_store SET available_qty = (available_qty - NEW.qty) WHERE item_id = NEW.item_id AND store_id = NEW.store_id;
      
      ELSEIF NEW.transaction_type_id = 2 THEN
      
      UPDATE items SET available_qty = (available_qty + NEW.qty) WHERE item_id = NEW.item_id;
      UPDATE items_store SET available_qty = (available_qty + NEW.qty) WHERE item_id = NEW.item_id AND store_id = NEW.store_id;
      
      ELSEIF NEW.transaction_type_id = 4 THEN
      
      UPDATE items SET available_qty = (available_qty + NEW.qty) WHERE item_id = NEW.item_id;
      UPDATE items_store SET available_qty = (available_qty + NEW.qty) WHERE item_id = NEW.item_id AND store_id = NEW.store_id;
      
      
    END IF;
   
      END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `reduce_store_stock_trigger` AFTER DELETE ON `order_items` FOR EACH ROW BEGIN
   

    IF OLD.transaction_type_id = 1 THEN
      
      UPDATE items SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id;
      UPDATE items_store SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id AND store_id = OLD.store_id;
     
     ELSEIF OLD.transaction_type_id = 3 THEN
      
      UPDATE items SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id;
      UPDATE items_store SET available_qty = (available_qty + OLD.qty) WHERE item_id = OLD.item_id AND store_id = OLD.store_id;
      
      ELSEIF OLD.transaction_type_id = 2 THEN
      
      UPDATE items SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id;
      UPDATE items_store SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id AND store_id = OLD.store_id;
      
      ELSEIF OLD.transaction_type_id = 4 THEN
      
      UPDATE items SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id;
      UPDATE items_store SET available_qty = (available_qty - OLD.qty) WHERE item_id = OLD.item_id AND store_id = OLD.store_id;
      
      
    END IF;
   
      END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `order_payments`
--

CREATE TABLE `order_payments` (
  `order_payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `entity_id` int(11) NOT NULL COMMENT 'the person who trigers this action in the system',
  `shift_id` int(11) DEFAULT NULL,
  `payment_amount` double NOT NULL,
  `payment_date` date NOT NULL,
  `transaction_code` varchar(50) DEFAULT NULL,
  `other_reference` varchar(50) DEFAULT NULL,
  `bank_account_number` int(11) DEFAULT NULL,
  `check_number` varchar(30) DEFAULT NULL,
  `check_maturity_date` date DEFAULT NULL,
  `paid_by` varchar(50) DEFAULT NULL,
  `narrative` varchar(150) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `order_payments`
--

INSERT INTO `order_payments` (`order_payment_id`, `order_id`, `account_id`, `entity_id`, `shift_id`, `payment_amount`, `payment_date`, `transaction_code`, `other_reference`, `bank_account_number`, `check_number`, `check_maturity_date`, `paid_by`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 2, 0, 1, NULL, 200000, '2022-10-05', 'J05T1GA743', 'NA', 0, '', '0000-00-00', '', 'Sale payment; cash.', '2022-10-05 13:00:25', '2022-10-05 13:00:25'),
(2, 3, 0, 1, NULL, 30000, '2022-10-06', 'J06T1CSUXY', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 09:24:28', '2022-10-06 09:24:28'),
(3, 4, 6, 1, NULL, 25000, '2022-10-06', 'J06T3T19EK', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 09:26:37', '2022-10-06 09:26:37'),
(4, 5, 0, 1, NULL, 1000000, '2022-10-06', 'J06T4JXR82', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 09:27:46', '2022-10-06 09:27:46'),
(5, 6, 0, 1, NULL, 100000, '2022-10-06', 'J06T5XR89I', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 09:30:59', '2022-10-06 09:30:59'),
(6, 7, 2, 1, NULL, 50000, '2022-10-06', 'J06T691NGE', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 11:32:59', '2022-10-06 11:32:59'),
(7, 8, 3, 1, NULL, 100000, '2022-10-06', 'J06T72Y9DI', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 12:12:55', '2022-10-06 12:12:55'),
(8, 9, 0, 1, NULL, 50000, '2022-10-06', 'J06T8806VX', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-06 12:15:40', '2022-10-06 12:15:40'),
(9, 10, 0, 1, NULL, 50000, '2022-10-06', 'J06T9MGWV7', 'NA', 0, '', '0000-00-00', '94', 'Sale payment; cash.', '2022-10-06 12:16:21', '2022-10-06 12:16:21'),
(10, 11, 0, 1, NULL, 2, '2022-10-06', 'J06T10AWL6', 'NA', 0, '', '0000-00-00', '397', 'Sale payment; cash.', '2022-10-06 12:17:45', '2022-10-06 12:17:45'),
(11, 12, 0, 1, NULL, 4, '2022-10-06', 'J06T110YS5', 'NA', 0, '', '0000-00-00', '91', 'Sale payment; cash.', '2022-10-06 12:18:34', '2022-10-06 12:18:34'),
(12, 13, 0, 1, NULL, 10000, '2022-10-07', 'J07T12DNKV', 'NA', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-07 10:53:37', '2022-10-07 10:53:37'),
(13, 14, 3, 1, NULL, 1000000, '2022-10-07', 'J07T133K4A', 'NA', 0, '', '0000-00-00', '94', 'Sale payment; cash.', '2022-10-07 11:08:09', '2022-10-07 11:08:09'),
(14, 16, 0, 1, NULL, 200000, '2022-10-10', 'J10T15CKHR', '', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-10 05:51:01', '2022-10-10 05:51:01'),
(15, 17, 0, 1, NULL, 500000, '2022-10-10', 'J10T165RNQ', '', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-10 05:52:42', '2022-10-10 05:52:42'),
(16, 18, 0, 1, NULL, 70000, '2022-10-10', 'J10T17321D', '', 0, '', '0000-00-00', '0', 'Sale payment; cash.', '2022-10-10 05:57:08', '2022-10-10 05:57:08'),
(17, 19, 0, 1, NULL, 70000, '2022-10-10', 'J10T185UER', '70000', 0, '', '0000-00-00', '91', 'Sale payment; cash.', '2022-10-10 06:00:29', '2022-10-10 06:00:29');

-- --------------------------------------------------------

--
-- Table structure for table `order_print_items`
--

CREATE TABLE `order_print_items` (
  `id` int(11) NOT NULL,
  `order_item_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `barcode` varchar(20) NOT NULL,
  `used` int(11) NOT NULL DEFAULT 0,
  `qty` int(11) NOT NULL,
  `bill_no` varchar(100) DEFAULT NULL,
  `date_time` date DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_print_items`
--

INSERT INTO `order_print_items` (`id`, `order_item_id`, `item_id`, `item_name`, `barcode`, `used`, `qty`, `bill_no`, `date_time`, `time_stamp`) VALUES
(1, 1084, 160, 'Tilapia', 'PROD_0160', 1, 1, 'J02T316R5T', '2022-08-02', '2022-08-02 11:48:42'),
(2, 1, 1, 'Delmonte Apple', 'PROD_014', 1, 1, 'J03TZJX7DK', '2022-08-03', '2022-08-03 09:01:52'),
(3, 2, 2, 'Delmonte Tropical', 'PROD_015', 1, 1, 'J03TZJX7DK', '2022-08-03', '2022-08-03 09:01:52'),
(4, 6, 1, 'Delmonte Apple', 'PROD_014', 1, 1, 'J16T282ZOU', '2022-08-16', '2022-09-05 14:15:45'),
(5, 7, 44, 'Masala Tea', 'PROD_063', 1, 1, 'J16T3LJ7EG', '2022-08-16', '2022-09-05 14:15:45'),
(6, 8, 17, 'Black & White 750ml.', 'PROD_030', 1, 10, 'J16T4B3TEU', '2022-08-16', '2022-09-05 14:15:45'),
(7, 9, 3, 'Delmonte Mixed Berries', 'PROD_016', 1, 1, 'J16T54THLV', '2022-08-16', '2022-09-05 14:15:45'),
(8, 11, 1, 'Delmonte Apple', 'PROD_014', 1, 1, 'J16T7U0JKB', '2022-08-16', '2022-09-05 14:15:45'),
(9, 12, 1, 'Delmonte Apple', 'PROD_014', 1, 1, 'J16T89CPFT', '2022-08-16', '2022-09-05 14:15:46'),
(10, 13, 1, 'Delmonte Apple', 'PROD_014', 1, 2, 'J16T9IK6S0', '2022-08-16', '2022-09-05 14:15:46'),
(11, 14, 2, 'Delmonte Tropical', 'PROD_015', 1, 5, 'J16T10KSBA', '2022-08-16', '2022-09-05 14:15:46'),
(12, 16, 54, 'Fanta Black Carrant', 'PROD_073', 1, 1, 'J16T10KSBA', '2022-08-16', '2022-09-05 14:15:46'),
(13, 17, 43, 'Tea', 'PROD_062', 1, 6, 'J16T110ECL', '2022-08-16', '2022-09-05 14:15:46'),
(14, 18, 48, 'Milk', 'PROD_067', 1, 3, 'J16T110ECL', '2022-08-16', '2022-09-05 14:15:46'),
(15, 25, 1, 'Delmonte Apple', 'PROD_014', 1, 3, 'J02T14AC5O', '2022-09-02', '2022-09-05 14:15:46'),
(16, 26, 9, 'Honey', 'PROD_022', 1, 1, 'J02T14AC5O', '2022-09-02', '2022-09-05 14:15:47'),
(17, 27, 51, 'Coke Coca Cola', 'PROD_070', 1, 1, 'J02T14AC5O', '2022-09-02', '2022-09-05 14:15:47'),
(18, 28, 36, 'Cellar Cask WHITE 750ml', 'PROD_055', 1, 10, 'J03T1KUF7M', '2022-09-02', '2022-09-05 14:15:47'),
(19, 29, 17, 'Black & White 750ml.', 'PROD_030', 1, 7, 'J03T1KUF7M', '2022-09-02', '2022-09-05 14:15:47'),
(20, 30, 4, 'Delmonte Passion Fruit', 'PROD_017', 1, 70, 'J03T1KUF7M', '2022-09-02', '2022-09-05 14:15:47'),
(21, 31, 1, 'Delmonte Apple', 'PROD_014', 1, 1, 'J04T15R6AP', '2022-09-04', '2022-09-05 14:15:47'),
(22, 32, 2, 'Delmonte Tropical', 'PROD_015', 1, 1, 'J04T15R6AP', '2022-09-04', '2022-09-05 14:15:47'),
(23, 33, 46, 'Coffee', 'PROD_065', 1, 1, 'J05T16BYRJ', '2022-09-05', '2022-09-05 14:15:48'),
(24, 34, 1, 'Delmonte Apple', 'PROD_014', 1, 1, 'J05T177PFU', '2022-09-05', '2022-09-05 14:15:48'),
(25, 35, 36, 'Cellar Cask WHITE 750ml', 'PROD_055', 1, 1, 'J05T177PFU', '2022-09-05', '2022-09-05 14:15:48'),
(26, 36, 3, 'Delmonte Mixed Berries', 'PROD_016', 1, 1, 'J05T177PFU', '2022-09-05', '2022-09-05 14:15:48'),
(27, 38, 21, 'Baileys Cream 750ml', 'PROD_040', 1, 1, 'J05T18Y1R8', '2022-09-05', '2022-09-05 14:15:48'),
(28, 39, 25, 'Black & White 375ml', 'PROD_044', 1, 1, 'J05T19JNTH', '2022-09-05', '2022-09-05 14:18:00'),
(29, 40, 25, 'Black & White 375ml', 'PROD_044', 1, 1, 'J05T20X3M1', '2022-09-05', '2022-09-05 14:51:27'),
(30, 41, 21, 'Baileys Cream 750ml', 'PROD_040', 1, 1, 'J05T20X3M1', '2022-09-05', '2022-09-05 14:51:28'),
(31, 42, 25, 'Black & White 375ml', 'PROD_044', 1, 2, 'J05T20X3M1', '2022-09-05', '2022-09-05 14:52:51'),
(32, 43, 21, 'Baileys Cream 750ml', 'PROD_040', 1, 1, 'J05T20X3M1', '2022-09-05', '2022-09-05 15:14:10'),
(33, 44, 25, 'Black & White 375ml', 'PROD_044', 1, 1, 'J05T21XKRU', '2022-09-05', '2022-09-05 15:54:52');

-- --------------------------------------------------------

--
-- Table structure for table `order_purchases`
--

CREATE TABLE `order_purchases` (
  `order_purchase_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `brand_model_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `model_year` int(11) DEFAULT NULL,
  `capacity` varchar(30) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `imei` varchar(50) DEFAULT NULL,
  `selling_price` double DEFAULT NULL,
  `price_estimate` double DEFAULT NULL,
  `image` text DEFAULT NULL,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `orgs`
--

CREATE TABLE `orgs` (
  `org_id` int(11) NOT NULL,
  `parent_org` int(11) DEFAULT NULL,
  `org_name` varchar(100) NOT NULL,
  `address` varchar(156) DEFAULT NULL,
  `box_number` varchar(150) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `active` tinyint(1) DEFAULT 1,
  `currency_id` int(11) NOT NULL DEFAULT 1,
  `country_id` int(11) NOT NULL DEFAULT 1,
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
  `table_option` enum('Restricted','Open') NOT NULL DEFAULT 'Open',
  `default_store` enum('user_org','system_store') NOT NULL DEFAULT 'system_store',
  `logo` varchar(160) NOT NULL DEFAULT 'POS-JiPOS-logo.png',
  `show_logo` tinyint(1) NOT NULL DEFAULT 1,
  `show_name` tinyint(1) NOT NULL DEFAULT 1,
  `item_image` varchar(160) NOT NULL DEFAULT 'default.png',
  `narrative` text DEFAULT NULL,
  `invoice_template` varchar(200) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `orgs`
--

<<<<<<<< HEAD:database/invoice.sql
INSERT INTO `orgs` (`org_id`, `parent_org`, `org_name`, `address`, `box_number`, `email`, `phone`, `active`, `currency_id`, `country_id`, `pos_mode`, `default_sp`, `mpesa_details`, `organization_type`, `commission_rate`, `kra_pin`, `vat_no`, `shift_start`, `shift_end`, `print_option`, `table_option`, `default_store`, `logo`, `show_logo`, `show_name`, `item_image`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, NULL, 'Semeka Technologies', 'isbania', '200-100', 'semekatech@gmail.com', '0705030613', 1, 1, 119, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'logo.png', 1, 1, 'default.png', NULL, '2022-11-25 08:42:46', '2022-11-23 11:36:33'),
(2, NULL, 'Wikwatyo Safaris', 'wer234', '3535-700', 'eric@gmail.com', '099574734764', 1, 1, 119, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '2022-11-24 08:59:57', '2022-11-24 08:59:57'),
(3, NULL, 'ada', 'jh', 'yu', 'sunnygkp10@gmail.com', '3534', 1, 1, 119, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '_thumb', 1, 1, 'default.png', NULL, '2022-11-25 07:34:29', '2022-11-25 07:34:29'),
(4, NULL, 'dsfsg', 'yuyu', 'jhjhjh', 'sdg@gmail.com', '3225346', 1, 1, 13, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '2022-11-25 07:51:01', '2022-11-25 07:51:01'),
(5, NULL, 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', 'sds', 'sunnygkp10@gmail.com', '3453', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '2022-11-25 08:08:30', '2022-11-25 08:08:30'),
(6, NULL, 'jhjh', 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', '77676', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '2022-11-25 08:18:03', '2022-11-25 08:18:03'),
(7, NULL, 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', 'sdfs', 'sunnygkp10@gmail.com', '43610', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'default.png', 1, 1, 'default.png', NULL, '2022-11-25 08:27:26', '2022-11-25 08:27:26'),
(8, NULL, 'jhjhjh', 'sunnygkp10@gmail.com', 'efe', 'sunnygkp10@gmail.com', '5634645', 1, 1, 5, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'FB_IMG_15965612734244973.jpg', 1, 1, 'default.png', NULL, '2022-11-25 08:28:58', '2022-11-25 08:28:58'),
(9, NULL, 't1@gmail.com', 't1@gmail.com', 't1@gmail.com', 't1@gmail.com', '3', 1, 1, 16, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '12', 1, 1, 'default.png', NULL, '2022-12-12 13:07:25', '2022-12-12 13:07:25'),
(10, NULL, 'Test company', 'G', 'V', 'test@gmail.com', '00800888', 1, 1, 9, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '12', 1, 1, 'default.png', NULL, '2023-01-10 18:24:24', '2023-01-10 18:24:24'),
(11, NULL, 'etgetg', 'd', 'd', 'tesd@gmail.com', '5464576', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '4.jpg', 1, 1, 'default.png', NULL, '2023-01-24 07:53:39', '2023-01-24 07:53:39'),
(21, NULL, 'dfgdg', 'ds@gmail.com', 'ds@gmail.com', 'ds@gmail.com', '5675', 1, 1, 5, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '4.jpg', 1, 1, 'default.png', NULL, '2023-01-24 08:03:18', '2023-01-24 08:03:18');
========
INSERT INTO `orgs` (`org_id`, `parent_org`, `org_name`, `address`, `box_number`, `email`, `phone`, `active`, `currency_id`, `country_id`, `pos_mode`, `default_sp`, `mpesa_details`, `organization_type`, `commission_rate`, `kra_pin`, `vat_no`, `shift_start`, `shift_end`, `print_option`, `table_option`, `default_store`, `logo`, `show_logo`, `show_name`, `item_image`, `narrative`, `invoice_template`, `date_modified`, `time_stamp`) VALUES
(1, NULL, 'Semeka Technologies', 'isbania', '200-100', 'semekatech@gmail.com', '0705030613', 1, 1, 119, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'logo.png', 1, 1, 'default.png', NULL, '100', '2022-12-16 10:55:05', '2022-11-23 11:36:33'),
(2, NULL, 'Wikwatyo Safaris', 'wer234', '3535-700', 'eric@gmail.com', '099574734764', 1, 1, 119, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '', '2022-11-24 08:59:57', '2022-11-24 08:59:57'),
(3, NULL, 'ada', 'jh', 'yu', 'sunnygkp10@gmail.com', '3534', 1, 1, 119, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '_thumb', 1, 1, 'default.png', NULL, '', '2022-11-25 07:34:29', '2022-11-25 07:34:29'),
(4, NULL, 'dsfsg', 'yuyu', 'jhjhjh', 'sdg@gmail.com', '3225346', 1, 1, 13, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '', '2022-11-25 07:51:01', '2022-11-25 07:51:01'),
(5, NULL, 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', 'sds', 'sunnygkp10@gmail.com', '3453', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '', '2022-11-25 08:08:30', '2022-11-25 08:08:30'),
(6, NULL, 'jhjh', 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', '77676', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'POS-JiPOS-logo.png', 1, 1, 'default.png', NULL, '', '2022-11-25 08:18:03', '2022-11-25 08:18:03'),
(7, NULL, 'sunnygkp10@gmail.com', 'sunnygkp10@gmail.com', 'sdfs', 'sunnygkp10@gmail.com', '43610', 1, 1, 6, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'default.png', 1, 1, 'default.png', NULL, '', '2022-11-25 08:27:26', '2022-11-25 08:27:26'),
(8, NULL, 'jhjhjh', 'sunnygkp10@gmail.com', 'efe', 'sunnygkp10@gmail.com', '5634645', 1, 1, 5, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', 'FB_IMG_15965612734244973.jpg', 1, 1, 'default.png', NULL, '', '2022-11-25 08:28:58', '2022-11-25 08:28:58'),
(9, NULL, 't1@gmail.com', 't1@gmail.com', 't1@gmail.com', 't1@gmail.com', '3', 1, 1, 16, 1, 'no', NULL, 'Other', 0, NULL, NULL, NULL, NULL, 'Both', 'Open', 'system_store', '12', 1, 1, 'default.png', NULL, '', '2022-12-12 13:07:25', '2022-12-12 13:07:25');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment_modes`
--

INSERT INTO `payment_modes` (`payment_mode_id`, `org_id`, `payment_mode_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Bank', 1, NULL, '2022-10-05 09:22:30', '2020-02-16 14:34:19'),
(2, 1, 'Cash', 1, NULL, '2022-10-05 09:22:30', '2020-02-16 14:34:19'),
(3, 1, 'MPesa', 1, NULL, '2022-10-05 09:22:30', '2020-02-16 14:34:19');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `loan_disbursed_by_id` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `interest_method` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `interest_rate` decimal(10,2) DEFAULT NULL,
  `interest_period` enum('day','week','month','year') COLLATE utf8_unicode_ci DEFAULT NULL,
  `loan_duration` int(11) DEFAULT NULL,
  `default_loan_duration` int(11) DEFAULT NULL,
  `default_loan_duration_type` enum('day','week','month','year') COLLATE utf8_unicode_ci DEFAULT NULL,
  `repayment_cycle` enum('daily','weekly','monthly','bi_monthly','quarterly','semi_annually','annually') COLLATE utf8_unicode_ci DEFAULT NULL,
  `loan_fees_schedule` enum('dont_include','distribute_fees_evenly','charge_fees_on_released_date','charge_fees_on_first_payment','charge_fees_on_last_payment') COLLATE utf8_unicode_ci DEFAULT NULL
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
  `role_name` varchar(255) NOT NULL,
  `permission` text NOT NULL,
  `narrative` text DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `permission`, `narrative`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 'Administrator', '[\"dashboard_view\",\"general_add\",\"general_edit\",\"general_delete\",\"general_view\",\"roles_add\",\"roles_edit\",\"roles_delete\",\"roles_view\",\"backup_add\",\"backup_download\",\"backup_delete\",\"backup_view\",\"purchase_add\",\"purchase_edit\",\"purchase_view\",\"purchase_delete\",\"purchase_payment\",\"salesgeneral_view\",\"sale_add\",\"sale_edit\",\"sale_view\",\"sale_delete\",\"sale_payment\",\"void_sale\",\"sale_complementary\",\"returns_add\",\"returns_edit\",\"returns_view\",\"returns_delete\",\"general_product_view\",\"item_add\",\"item_edit\",\"item_view\",\"item_delete\",\"item_breakdown\",\"item_request_approve\",\"item_request_add\",\"item_request_edit\",\"item_request_view\",\"item_request_delete\",\"stock_add\",\"stock_edit\",\"stock_view\",\"stock_delete\",\"stock_reconciliation\",\"stock_move\",\"room_add\",\"room_edit\",\"room_view\",\"room_delete\",\"room_configs\",\"bookings_add\",\"bookings_edit\",\"bookings_delete\",\"bookings_view\",\"payroll_add\",\"payroll_edit\",\"payroll_view\",\"payroll_delete\",\"sms_add\",\"sms_edit\",\"sms_view\",\"sms_delete\",\"pettycash_approval\",\"pettycash_allocation\",\"pettycash_add\",\"pettycash_edit\",\"pettycash_view\",\"pettycash_delete\",\"budget_add\",\"budget_edit\",\"budget_view\",\"budget_delete\",\"expense_add\",\"expense_edit\",\"expense_view\",\"expense_delete\",\"income_add\",\"income_edit\",\"income_view\",\"income_delete\",\"journalentry_add\",\"acconfigs_add\",\"acconfigs_edit\",\"acconfigs_view\",\"acconfigs_delete\",\"accountreports_view\",\"org_add\",\"org_edit\",\"org_view\",\"org_delete\",\"users_add\",\"users_edit\",\"users_delete\",\"users_view\",\"staff_add\",\"staff_edit\",\"staff_delete\",\"staff_view\",\"customer_add\",\"customer_edit\",\"customer_delete\",\"customer_view\",\"supplier_add\",\"supplier_edit\",\"supplier_delete\",\"supplier_view\",\"reports_view\",\"debtmanagement_view\"]', '', 1, '2020-10-12 12:22:37', '2020-10-12 12:22:37'),
(2, 'Waiter', '', NULL, 1, '2020-04-03 10:52:02', '2020-04-03 10:52:02'),
(3, 'Supplier', '', NULL, 1, '2020-04-11 22:05:34', '2020-04-11 22:05:34'),
(4, 'Customer', '', NULL, 1, '2020-04-11 22:05:34', '2020-04-11 22:05:34'),
(5, 'Receptionist', '', NULL, 1, '2020-10-12 11:00:12', '2020-10-12 11:00:12'),
(7, 'Cashier', '[\"dashboard_view\",\"general_add\",\"general_edit\",\"general_delete\",\"general_view\",\"roles_add\",\"roles_edit\",\"roles_delete\",\"roles_view\",\"purchase_add\",\"purchase_edit\",\"purchase_view\",\"purchase_delete\",\"purchase_payment\",\"salesgeneral_view\",\"sale_add\",\"sale_edit\",\"sale_view\",\"sale_delete\",\"sale_payment\",\"void_sale\",\"returns_add\",\"returns_edit\",\"returns_view\",\"returns_delete\",\"general_product_view\",\"item_add\",\"item_edit\",\"item_view\",\"item_delete\",\"item_breakdown\",\"stock_add\",\"stock_edit\",\"stock_view\",\"stock_delete\",\"stock_reconciliation\",\"stock_move\",\"reports_view\"]', '', 1, '2020-10-13 15:50:51', '2020-10-13 15:50:51'),
(8, 'Test one two', '[\"general_add\",\"general_edit\",\"general_delete\",\"general_view\"]', '', 1, '2022-03-18 08:53:02', '2022-03-18 08:53:02');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `room_type_id` int(11) NOT NULL,
  `room_name` varchar(30) NOT NULL,
  `room_rate` double DEFAULT NULL,
  `bed_breakfast` double DEFAULT NULL,
  `half_board` double DEFAULT NULL,
  `full_board` double DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `org_id`, `room_type_id`, `room_name`, `room_rate`, `bed_breakfast`, `half_board`, `full_board`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 2, '302B', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:58'),
(2, 1, 2, '303B', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:58'),
(3, 1, 2, '304B', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:58'),
(4, 1, 2, '305B', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:58'),
(5, 1, 2, '306B', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:58'),
(6, 1, 2, '307B', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:59'),
(7, 1, 1, '202B', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:59'),
(8, 1, 1, '203B', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:59'),
(9, 1, 1, '204B', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:59'),
(10, 1, 1, '205B', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:05:59'),
(11, 1, 1, '207B', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:00'),
(12, 1, 3, '201B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:00'),
(13, 1, 3, '202B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:00'),
(14, 1, 3, '203B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:00'),
(15, 1, 3, '204B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:00'),
(16, 1, 3, '205B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:01'),
(17, 1, 3, '206B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:01'),
(18, 1, 3, '301B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:01'),
(19, 1, 3, '401B', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:01'),
(20, 1, 2, '301A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:01'),
(21, 1, 2, '302A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:01'),
(22, 1, 2, '303A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:02'),
(23, 1, 2, '304A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:02'),
(24, 1, 2, '305A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:02'),
(25, 1, 2, '307A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:02'),
(26, 1, 2, '308A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:02'),
(27, 1, 2, '309A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:02'),
(28, 1, 2, '310A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(29, 1, 2, '311A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(30, 1, 2, '312A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(31, 1, 2, '406A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(32, 1, 2, '413A', 3000, 3500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(33, 1, 1, '205A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(34, 1, 1, '207A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:03'),
(35, 1, 1, '208A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:04'),
(36, 1, 1, '209A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:04'),
(37, 1, 1, '210A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:04'),
(38, 1, 1, '211A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:04'),
(39, 1, 1, '212A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:05'),
(40, 1, 1, '213A', 2500, 3000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:05'),
(41, 1, 3, '406A', 4500, 5500, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:05'),
(42, 1, 4, '204A', 6000, 7000, 0, 0, 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:06:05');

-- --------------------------------------------------------

--
-- Table structure for table `rooms_booked`
--

CREATE TABLE `rooms_booked` (
  `booked_room_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `days_booked` int(11) DEFAULT NULL,
  `room_rate` double NOT NULL,
  `tax` double NOT NULL,
  `amount` double NOT NULL,
  `vehicle_registration` varchar(30) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Triggers `rooms_booked`
--
DELIMITER $$
CREATE TRIGGER `book_room_trigger` AFTER INSERT ON `rooms_booked` FOR EACH ROW UPDATE rooms SET active = 0 WHERE room_id = NEW.room_id
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `room_types`
--

CREATE TABLE `room_types` (
  `room_type_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `room_type_name` varchar(30) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `room_types`
--

INSERT INTO `room_types` (`room_type_id`, `org_id`, `room_type_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Single', 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:00:40'),
(2, 1, 'Double', 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:00:40'),
(3, 1, 'Twin Bed', 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:00:40'),
(4, 1, 'Family', 1, NULL, '2022-10-05 09:22:31', '2022-09-21 22:00:40');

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
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stations`
--

INSERT INTO `stations` (`station_id`, `org_id`, `category_id`, `station_name`, `active`, `narrative`, `latitude`, `longitude`, `primary_phone`, `secondary_phone`, `other_phone`, `primary_email`, `secondary_email`, `other_email`, `date_modified`, `time_stamp`) VALUES
(1, 1, 2, 'Nairobi Station', 0, 'Test', '', '', '+254790490000', '', '', 'onjulajared@gmail.com', 'onjulajared@gmail.com', 'onjulajared@gmail.com', '2022-10-05 09:22:32', '2020-02-16 05:49:28'),
(2, 1, 3, 'Mombasa Main Branch', 0, '', '', '', '07888858585', '25478888888', '', 'mombasa@mail.com', '', '', '2022-10-05 09:22:32', '2022-02-03 15:04:36'),
(3, 1, 8, 'Main Store A', 0, '', '', '', 'Main Store A', '07883838383', '', 'mainstore@mail.com', '', '', '2022-10-05 09:22:32', '2022-02-03 15:05:41');

-- --------------------------------------------------------

--
-- Table structure for table `status`
--

CREATE TABLE `status` (
  `status_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 0,
  `status_name` varchar(50) NOT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `status`
--

INSERT INTO `status` (`status_id`, `org_id`, `status_name`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 0, 'Completed', 1, '2022-10-05 09:22:32', '2020-04-02 12:21:26'),
(2, 0, 'Approved', 1, '2022-10-05 09:22:32', '2020-04-02 12:21:26'),
(3, 0, 'Pending', 1, '2022-10-05 09:22:32', '2020-04-02 12:21:26'),
(4, 0, 'Cancelled', 1, '2022-10-05 09:22:32', '2020-04-03 05:30:41'),
(5, 0, 'Suspended', 1, '2022-10-05 09:22:32', '2020-04-05 14:27:52');

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

CREATE TABLE `stocks` (
  `stock_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `stock_name` varchar(50) NOT NULL,
  `stock_date` date DEFAULT NULL,
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stocks`
--

INSERT INTO `stocks` (`stock_id`, `org_id`, `stock_name`, `stock_date`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 7, 'Stock take as 26 Aug 2022', '2022-08-26', 1, '', '2022-10-05 09:22:33', '2022-08-26 13:26:38'),
(2, 7, 'Stock take as 07 Sep 2022 Nyali', '2022-09-07', 1, '', '2022-10-05 09:22:33', '2022-09-07 13:05:23'),
(3, 7, 'Stock take as 21 Sep 2022  mng', '2022-09-21', 0, '', '2022-10-05 09:22:33', '2022-09-21 08:48:51'),
(4, 7, 'Delmonte Tropical', '2022-09-21', 1, '', '2022-10-05 09:22:33', '2022-09-21 13:10:56');

-- --------------------------------------------------------

--
-- Table structure for table `stock_lines`
--

CREATE TABLE `stock_lines` (
  `stock_line_id` int(11) NOT NULL,
  `org_id` int(11) DEFAULT NULL,
  `stock_id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL COMMENT 'can be used or not depending on the type of business',
  `item_store_id` int(11) DEFAULT NULL,
  `brand_model_id` int(11) DEFAULT NULL COMMENT 'can be used or not depending on the type of business',
  `item_quantity` double NOT NULL,
  `system_quantity` int(11) DEFAULT NULL COMMENT 'quantity from the brand_models table',
  `active` int(11) NOT NULL DEFAULT 1,
  `narrative` varchar(100) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stock_lines`
--

INSERT INTO `stock_lines` (`stock_line_id`, `org_id`, `stock_id`, `item_id`, `item_store_id`, `brand_model_id`, `item_quantity`, `system_quantity`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 7, 1, 1, 1, NULL, 14, 14, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(2, 7, 1, 2, 2, NULL, 14, 14, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(3, 7, 1, 3, 3, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(4, 7, 1, 4, 4, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(5, 7, 1, 5, 5, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(6, 7, 1, 6, 6, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(7, 7, 1, 7, 7, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(8, 7, 1, 8, 8, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(9, 7, 1, 9, 9, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(10, 7, 1, 10, 10, NULL, 30, 30, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(11, 7, 1, 11, 11, NULL, 30, 30, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(12, 7, 1, 12, 12, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(13, 7, 1, 13, 13, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(14, 7, 1, 14, 14, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(15, 7, 1, 15, 15, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(16, 7, 1, 16, 16, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(17, 7, 1, 17, 17, NULL, -5, -5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(18, 7, 1, 18, 18, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(19, 7, 1, 19, 19, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(20, 7, 1, 20, 20, NULL, 0, 0, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(21, 7, 1, 21, 21, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(22, 7, 1, 22, 22, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(23, 7, 1, 23, 23, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(24, 7, 1, 24, 24, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(25, 7, 1, 25, 25, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(26, 7, 1, 26, 26, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(27, 7, 1, 27, 27, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(28, 7, 1, 28, 28, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(29, 7, 1, 29, 29, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(30, 7, 1, 30, 30, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(31, 7, 1, 31, 31, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(32, 7, 1, 32, 32, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(33, 7, 1, 33, 33, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(34, 7, 1, 34, 34, NULL, 3, 3, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(35, 7, 1, 35, 35, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(36, 7, 1, 36, 36, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(37, 7, 1, 37, 37, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(38, 7, 1, 38, 38, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(39, 7, 1, 39, 39, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(40, 7, 1, 40, 40, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(41, 7, 1, 41, 41, NULL, 48, 48, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(42, 7, 1, 42, 42, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(43, 7, 1, 43, 43, NULL, 194, 194, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(44, 7, 1, 44, 44, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(45, 7, 1, 45, 45, NULL, 28, 28, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(46, 7, 1, 46, 46, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(47, 7, 1, 47, 47, NULL, 40, 40, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(48, 7, 1, 48, 48, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(49, 7, 1, 49, 49, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(50, 7, 1, 50, 50, NULL, 46, 46, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(51, 7, 1, 51, 51, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(52, 7, 1, 52, 52, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(53, 7, 1, 53, 53, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(54, 7, 1, 54, 54, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(55, 7, 1, 55, 55, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(56, 7, 1, 56, 56, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(57, 7, 1, 57, 57, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(58, 7, 1, 58, 58, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(59, 7, 1, 59, 59, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(60, 7, 1, 60, 60, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-08-26 13:26:39'),
(61, 7, 2, 1, 1, NULL, 9, 9, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(62, 7, 2, 2, 2, NULL, 13, 13, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(63, 7, 2, 3, 3, NULL, 18, 18, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(64, 7, 2, 4, 4, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(65, 7, 2, 5, 5, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(66, 7, 2, 6, 6, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(67, 7, 2, 7, 7, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(68, 7, 2, 8, 8, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(69, 7, 2, 9, 9, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(70, 7, 2, 10, 10, NULL, 29, 29, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(71, 7, 2, 11, 11, NULL, 30, 30, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(72, 7, 2, 12, 12, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(73, 7, 2, 13, 13, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(74, 7, 2, 14, 14, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(75, 7, 2, 15, 15, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(76, 7, 2, 16, 16, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(77, 7, 2, 17, 17, NULL, -5, -5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(78, 7, 2, 18, 18, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(79, 7, 2, 19, 19, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(80, 7, 2, 20, 20, NULL, 9, 9, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(81, 7, 2, 21, 21, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(82, 7, 2, 22, 22, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(83, 7, 2, 23, 23, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(84, 7, 2, 24, 24, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(85, 7, 2, 25, 25, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(86, 7, 2, 26, 26, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(87, 7, 2, 27, 27, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(88, 7, 2, 28, 28, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(89, 7, 2, 29, 29, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(90, 7, 2, 30, 30, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(91, 7, 2, 31, 31, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(92, 7, 2, 32, 32, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(93, 7, 2, 33, 33, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(94, 7, 2, 34, 34, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(95, 7, 2, 35, 35, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(96, 7, 2, 36, 36, NULL, 4, 4, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(97, 7, 2, 37, 37, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(98, 7, 2, 38, 38, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(99, 7, 2, 39, 39, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(100, 7, 2, 40, 40, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(101, 7, 2, 41, 41, NULL, 48, 48, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(102, 7, 2, 42, 42, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(103, 7, 2, 43, 43, NULL, 194, 194, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(104, 7, 2, 44, 44, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(105, 7, 2, 45, 45, NULL, 28, 28, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(106, 7, 2, 46, 46, NULL, 99, 99, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(107, 7, 2, 47, 47, NULL, 40, 40, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(108, 7, 2, 48, 48, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(109, 7, 2, 49, 49, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(110, 7, 2, 50, 50, NULL, 46, 46, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(111, 7, 2, 51, 51, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(112, 7, 2, 52, 52, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(113, 7, 2, 53, 53, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(114, 7, 2, 54, 54, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(115, 7, 2, 55, 55, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(116, 7, 2, 56, 56, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(117, 7, 2, 57, 57, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(118, 7, 2, 58, 58, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(119, 7, 2, 59, 59, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(120, 7, 2, 60, 60, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-07 13:05:23'),
(121, 7, 3, 1, 1, NULL, 9, 9, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(122, 7, 3, 2, 2, NULL, 12, 12, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(123, 7, 3, 3, 3, NULL, 17, 17, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(124, 7, 3, 4, 4, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(125, 7, 3, 5, 5, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(126, 7, 3, 6, 6, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(127, 7, 3, 7, 7, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(128, 7, 3, 8, 8, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(129, 7, 3, 9, 9, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(130, 7, 3, 10, 10, NULL, 29, 29, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(131, 7, 3, 11, 11, NULL, 30, 30, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(132, 7, 3, 12, 12, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(133, 7, 3, 13, 13, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(134, 7, 3, 14, 14, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(135, 7, 3, 15, 15, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(136, 7, 3, 16, 16, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(137, 7, 3, 17, 17, NULL, 0, 0, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(138, 7, 3, 18, 18, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(139, 7, 3, 19, 19, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(140, 7, 3, 20, 20, NULL, 20, 10, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(141, 7, 3, 21, 21, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(142, 7, 3, 22, 22, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(143, 7, 3, 23, 23, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(144, 7, 3, 24, 24, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(145, 7, 3, 25, 25, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(146, 7, 3, 26, 26, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(147, 7, 3, 27, 27, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(148, 7, 3, 28, 28, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(149, 7, 3, 29, 29, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(150, 7, 3, 30, 30, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(151, 7, 3, 31, 31, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(152, 7, 3, 32, 32, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(153, 7, 3, 33, 33, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(154, 7, 3, 34, 34, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(155, 7, 3, 35, 35, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(156, 7, 3, 36, 36, NULL, 4, 4, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(157, 7, 3, 37, 37, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(158, 7, 3, 38, 38, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(159, 7, 3, 39, 39, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(160, 7, 3, 40, 40, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(161, 7, 3, 41, 41, NULL, 48, 48, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(162, 7, 3, 42, 42, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(163, 7, 3, 43, 43, NULL, 194, 194, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(164, 7, 3, 44, 44, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(165, 7, 3, 45, 45, NULL, 28, 28, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(166, 7, 3, 46, 46, NULL, 99, 99, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(167, 7, 3, 47, 47, NULL, 40, 40, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(168, 7, 3, 48, 48, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(169, 7, 3, 49, 49, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(170, 7, 3, 50, 50, NULL, 46, 46, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(171, 7, 3, 51, 51, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(172, 7, 3, 52, 52, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(173, 7, 3, 53, 53, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(174, 7, 3, 54, 54, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(175, 7, 3, 55, 55, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(176, 7, 3, 56, 56, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(177, 7, 3, 57, 57, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(178, 7, 3, 58, 58, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(179, 7, 3, 59, 59, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(180, 7, 3, 60, 60, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(181, 7, 3, 61, 61, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 08:48:51'),
(182, 7, 4, 1, 1, NULL, 9, 9, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(183, 7, 4, 2, 2, NULL, 30, 12, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(184, 7, 4, 3, 3, NULL, 17, 17, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(185, 7, 4, 4, 4, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(186, 7, 4, 5, 5, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(187, 7, 4, 6, 6, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(188, 7, 4, 7, 7, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(189, 7, 4, 8, 8, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(190, 7, 4, 9, 9, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(191, 7, 4, 10, 10, NULL, 29, 29, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(192, 7, 4, 11, 11, NULL, 30, 30, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(193, 7, 4, 12, 12, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(194, 7, 4, 13, 13, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(195, 7, 4, 14, 14, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(196, 7, 4, 15, 15, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(197, 7, 4, 16, 16, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(198, 7, 4, 17, 17, NULL, 0, 0, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(199, 7, 4, 18, 18, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(200, 7, 4, 19, 19, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(201, 7, 4, 20, 20, NULL, 10.9, 10, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(202, 7, 4, 21, 21, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(203, 7, 4, 22, 22, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(204, 7, 4, 23, 23, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(205, 7, 4, 24, 24, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(206, 7, 4, 25, 25, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(207, 7, 4, 26, 26, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(208, 7, 4, 27, 27, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(209, 7, 4, 28, 28, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(210, 7, 4, 29, 29, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(211, 7, 4, 30, 30, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(212, 7, 4, 31, 31, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(213, 7, 4, 32, 32, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(214, 7, 4, 33, 33, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(215, 7, 4, 34, 34, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(216, 7, 4, 35, 35, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(217, 7, 4, 36, 36, NULL, 4, 4, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(218, 7, 4, 37, 37, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(219, 7, 4, 38, 38, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(220, 7, 4, 39, 39, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(221, 7, 4, 40, 40, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(222, 7, 4, 41, 41, NULL, 48, 48, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(223, 7, 4, 42, 42, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(224, 7, 4, 43, 43, NULL, 194, 194, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(225, 7, 4, 44, 44, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(226, 7, 4, 45, 45, NULL, 28, 28, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(227, 7, 4, 46, 46, NULL, 99, 99, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(228, 7, 4, 47, 47, NULL, 40, 40, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(229, 7, 4, 48, 48, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(230, 7, 4, 49, 49, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(231, 7, 4, 50, 50, NULL, 46, 46, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(232, 7, 4, 51, 51, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(233, 7, 4, 52, 52, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(234, 7, 4, 53, 53, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(235, 7, 4, 54, 54, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(236, 7, 4, 55, 55, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(237, 7, 4, 56, 56, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(238, 7, 4, 57, 57, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(239, 7, 4, 58, 58, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(240, 7, 4, 59, 59, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(241, 7, 4, 60, 60, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(242, 7, 4, 61, 61, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:10:57'),
(243, 7, 5, 1, 1, NULL, 9, 9, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(244, 7, 5, 2, 2, NULL, 12, 12, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(245, 7, 5, 3, 3, NULL, 17, 17, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(246, 7, 5, 4, 4, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(247, 7, 5, 5, 5, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(248, 7, 5, 6, 6, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(249, 7, 5, 7, 7, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(250, 7, 5, 8, 8, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(251, 7, 5, 9, 9, NULL, 19, 19, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(252, 7, 5, 10, 10, NULL, 29, 29, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(253, 7, 5, 11, 11, NULL, 30, 30, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(254, 7, 5, 12, 12, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(255, 7, 5, 13, 13, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(256, 7, 5, 14, 14, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(257, 7, 5, 15, 15, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(258, 7, 5, 16, 16, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(259, 7, 5, 17, 17, NULL, 0, 0, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(260, 7, 5, 18, 18, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(261, 7, 5, 19, 19, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(262, 7, 5, 20, 20, NULL, 10, 10, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(263, 7, 5, 21, 21, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(264, 7, 5, 22, 22, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(265, 7, 5, 23, 23, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(266, 7, 5, 24, 24, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(267, 7, 5, 25, 25, NULL, 11, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(268, 7, 5, 26, 26, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(269, 7, 5, 27, 27, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(270, 7, 5, 28, 28, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(271, 7, 5, 29, 29, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(272, 7, 5, 30, 30, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(273, 7, 5, 31, 31, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(274, 7, 5, 32, 32, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(275, 7, 5, 33, 33, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(276, 7, 5, 34, 34, NULL, 2, 2, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(277, 7, 5, 35, 35, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(278, 7, 5, 36, 36, NULL, 4, 4, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(279, 7, 5, 37, 37, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(280, 7, 5, 38, 38, NULL, 5, 5, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(281, 7, 5, 39, 39, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(282, 7, 5, 40, 40, NULL, 50, 50, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(283, 7, 5, 41, 41, NULL, 48, 48, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(284, 7, 5, 42, 42, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(285, 7, 5, 43, 43, NULL, 194, 194, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(286, 7, 5, 44, 44, NULL, 20, 20, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(287, 7, 5, 45, 45, NULL, 28, 28, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(288, 7, 5, 46, 46, NULL, 99, 99, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(289, 7, 5, 47, 47, NULL, 40, 40, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(290, 7, 5, 48, 48, NULL, 22, 22, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(291, 7, 5, 49, 49, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(292, 7, 5, 50, 50, NULL, 46, 46, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(293, 7, 5, 51, 51, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(294, 7, 5, 52, 52, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(295, 7, 5, 53, 53, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(296, 7, 5, 54, 54, NULL, 199, 199, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(297, 7, 5, 55, 55, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(298, 7, 5, 56, 56, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(299, 7, 5, 57, 57, NULL, 200, 200, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(300, 7, 5, 58, 58, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(301, 7, 5, 59, 59, NULL, 100, 100, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(302, 7, 5, 60, 60, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11'),
(303, 7, 5, 61, 61, NULL, 1, 1, 1, 'Auto-gen', '2022-10-05 09:22:34', '2022-09-21 13:11:11');

-- --------------------------------------------------------

--
-- Table structure for table `stock_movement`
--

CREATE TABLE `stock_movement` (
  `id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `reference` varchar(100) NOT NULL,
  `from_store` int(11) NOT NULL,
  `to_store` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `salesperson_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `received_by` int(11) DEFAULT NULL,
  `movement_date` date NOT NULL,
  `item_id` int(11) NOT NULL,
  `unit_qty` double NOT NULL,
  `pieces_qty` double NOT NULL,
  `unit_qty_received` double DEFAULT NULL,
  `pieces_qty_received` double DEFAULT NULL,
  `status_id` int(11) NOT NULL DEFAULT 3,
  `narrative` varchar(150) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `stock_movement`
--

INSERT INTO `stock_movement` (`id`, `org_id`, `reference`, `from_store`, `to_store`, `vehicle_id`, `driver_id`, `salesperson_id`, `created_by`, `received_by`, `movement_date`, `item_id`, `unit_qty`, `pieces_qty`, `unit_qty_received`, `pieces_qty_received`, `status_id`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, '6A5KRUBH', 7, 8, 1, 83, 84, 2, 2, '2022-07-20', 2, 10, 5, 10, 5, 4, 'You can easily add a print button to your web page by adding the following code to your HTML document where you want the button to appear', '2022-10-05 09:22:34', '2022-07-20 19:35:50'),
(2, 1, '6A5KRUBH', 7, 8, 1, 83, 84, 2, 2, '2022-07-20', 3, 5, 1, 5, 1, 4, 'You can easily add a print button to your web page by adding the following code to your HTML document where you want the button to appear', '2022-10-05 09:22:34', '2022-07-20 19:35:50');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `id` int(200) NOT NULL,
  `org_id` varchar(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `start` varchar(200) NOT NULL,
  `expiry` varchar(200) NOT NULL,
<<<<<<<< HEAD:database/invoice.sql
  `reference` varchar(200) DEFAULT NULL,
  `status` int(100) NOT NULL DEFAULT 1
========
  `status` int(100) NOT NULL DEFAULT 1,
  `reference` varchar(200) DEFAULT NULL
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `subscriptions`
--

<<<<<<<< HEAD:database/invoice.sql
INSERT INTO `subscriptions` (`id`, `org_id`, `amount`, `start`, `expiry`, `reference`, `status`) VALUES
(1, '1', '1', '2022-12-13 12:09:05pm', '2024-01-03 12:46:16pm', NULL, 1),
(2, '9', '1', '2022-12-14 03:47:14pm', '2023-08-09 02:07:25pm', '8505-82332220-1', 1),
(3, '0', '0', '2023-01-10 06:24:25pm', '2023-01-17 06:24:25pm', NULL, 1),
(4, '0', '0', '2023-01-24 08:53:39am', '2023-01-31 08:53:39am', NULL, 1),
(5, '21', '0', '2023-01-24 09:03:18am', '2023-01-31 09:03:18am', NULL, 1);
========
INSERT INTO `subscriptions` (`id`, `org_id`, `amount`, `start`, `expiry`, `status`, `reference`) VALUES
(1, '1', '1', '2022-12-13 12:09:05pm', '2024-01-03 12:46:16pm', 1, 'sds'),
(2, '9', '1000', '2022-12-12 04:37:52pm', '2023-02-10 02:07:25pm', 1, 'sds');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sub_departments`
--

INSERT INTO `sub_departments` (`sub_department_id`, `org_id`, `department_id`, `sub_department_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 1, 'Default', 1, 'NA', '2022-10-05 09:22:34', '2020-02-16 10:24:06');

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
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `sys_emailed`
--

CREATE TABLE `sys_emailed` (
  `sys_emailed_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL DEFAULT 1,
  `sys_email_id` int(11) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sys_emailed`
--

INSERT INTO `sys_emailed` (`sys_emailed_id`, `org_id`, `sys_email_id`, `table_id`, `table_name`, `emailed`, `email_recipient`, `email_cc`, `email_subject`, `email_body`, `email_attachment`, `date_modified`, `time_stamp`) VALUES
(1, 1, 1, 104, 'entitys', 1, 'omondireaggan@gmail.com', NULL, 'Password Reset', 'Your new password is F4O8P', NULL, '2022-10-05 09:22:35', '2022-08-03 13:43:14'),
(2, 1, 1, 104, 'entitys', 1, 'omondireaggan@gmail.com', NULL, 'Password Reset', 'Your new password is XE12C', NULL, '2022-10-05 09:22:35', '2022-08-03 13:45:08'),
(3, 1, 1, 104, 'entitys', 1, 'omondireaggan@gmail.com', NULL, 'Password Reset', 'Your new password is 5HN46', NULL, '2022-10-05 09:22:35', '2022-08-03 13:51:56'),
(4, 0, 1, 395, 'entitys', 1, 'info@isaac.com', NULL, 'Account Details and Email Verification', 'You account has been successfully created with the JiPOS.<br>\n                 You have received this email because you have an account created with us. If you are not aware \n                of this, then please ignore this email. You can click or copy and paste, into your browser, the link below to activate your account.<br><br>http://localhost/jipos/pages/email_verification/?e=$2y$10$Nbo32RuO3EJoBoupNvoV/enmHa9vxIPChAhWcCiCPc3JXikZVvzmu<br><p><b>You account details include</b> </p><p><b>Username: </b>info@isaac.com </p> <p><b>Password: </b>mODGvA </p> <h5>Thank you</h5>', NULL, '2022-10-05 09:22:35', '2022-08-25 04:24:58'),
(5, 1, 1, 103, 'entitys', 1, 'onyangoreaggan@gmail.com', NULL, 'Password Reset', 'Your new password is INRYD', NULL, '2022-10-05 09:22:35', '2022-09-28 03:14:46');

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
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sys_emails`
--

INSERT INTO `sys_emails` (`sys_email_id`, `org_id`, `email_type`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 0, 'Account Creation', 1, NULL, '2022-10-05 09:22:35', '2020-04-04 19:56:26'),
(2, 0, 'Password Reset', 1, NULL, '2022-10-05 09:22:35', '2020-04-04 19:56:26'),
(3, 1, 'LPO', 1, NULL, '2022-10-05 09:22:35', '2022-08-28 21:44:26');

-- --------------------------------------------------------

--
-- Table structure for table `sys_logs`
--

CREATE TABLE `sys_logs` (
  `sys_log_id` int(11) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sys_logs`
--

INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(1, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-20 06:11:19', NULL, NULL, NULL, '2022-11-20 08:30:19'),
(25, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '6', NULL, '2022-10-06 09:10:59', NULL, '{\"order\":{\"bill_no\":\"J06T5XR89I\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"100000\",\"paying_balance\":\"0\",\"change_return\":\"75000.00\",\"discount\":\"0\",\"net_amount\":25000,\"paid_status\":0,\"points\":250},\"order_items\":[{\"order_id\":6,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"9\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"25000.00\",\"rate\":\"25000\",\"amount\":\"25000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T5XR89I\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"100000\",\"paying_balance\":\"0\",\"change_return\":\"75000.00\",\"discount\":\"0\",\"net_amount\":25000,\"paid_status\":0,\"points\":250},\"order_items\":[{\"order_id\":6,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"9\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"25000.00\",\"rate\":\"25000\",\"amount\":\"25000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 09:30:59'),
(26, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '7', NULL, '2022-10-06 11:10:59', NULL, '{\"order\":{\"bill_no\":\"J06T691NGE\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"2\",\"paid_amount\":\"50000\",\"paying_balance\":\"0.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":7,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T691NGE\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"2\",\"paid_amount\":\"50000\",\"paying_balance\":\"0.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":7,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 11:32:59'),
(27, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '8', NULL, '2022-10-06 12:10:55', NULL, '{\"order\":{\"bill_no\":\"J06T72Y9DI\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"3\",\"paid_amount\":\"100000\",\"paying_balance\":\"0\",\"change_return\":\"50000.00\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":8,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T72Y9DI\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"3\",\"paid_amount\":\"100000\",\"paying_balance\":\"0\",\"change_return\":\"50000.00\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":8,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 12:12:55'),
(28, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '9', NULL, '2022-10-06 12:10:40', NULL, '{\"order\":{\"bill_no\":\"J06T8806VX\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"50000\",\"paying_balance\":\"0.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":9,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T8806VX\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"50000\",\"paying_balance\":\"0.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":9,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 12:15:40'),
(29, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '10', NULL, '2022-10-06 12:10:21', NULL, '{\"order\":{\"bill_no\":\"J06T9MGWV7\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"50000\",\"paying_balance\":\"0.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":10,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T9MGWV7\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"50000\",\"paying_balance\":\"0.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":10,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 12:16:21'),
(30, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '11', NULL, '2022-10-06 12:10:45', NULL, '{\"order\":{\"bill_no\":\"J06T10AWL6\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"397\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":1,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"2\",\"paying_balance\":\"49998.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":11,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T10AWL6\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"397\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":1,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"2\",\"paying_balance\":\"49998.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":11,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 12:17:45'),
(31, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '12', NULL, '2022-10-06 12:10:34', NULL, '{\"order\":{\"bill_no\":\"J06T110YS5\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"4\",\"paying_balance\":\"49996.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":12,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J06T110YS5\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-06\",\"payment_mode_id\":\"0\",\"paid_amount\":\"4\",\"paying_balance\":\"49996.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":12,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"50000.00\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-06 12:18:34'),
(32, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-07 09:10:39', NULL, NULL, NULL, '2022-10-07 10:26:39'),
(33, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-07 09:10:46', NULL, NULL, NULL, '2022-10-07 10:28:46'),
(34, 'bulk_serial_creation', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'item_single', 'admin', '1', NULL, '2022-10-07 09:10:10', NULL, '{\"org_id\":\"1\",\"item_id\":\"7\",\"item_serial\":\"\",\"reference\":\".png\",\"narrative\":null}', '{\"org_id\":\"1\",\"item_id\":\"7\",\"item_serial\":\"\",\"reference\":\".png\",\"narrative\":null}', '2022-10-07 10:45:10'),
(35, 'edit_item', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'items', 'admin', '7', NULL, '2022-10-07 10:10:26', NULL, '{\"buying_price\":\"100000.00\",\"marked_price\":\"100000\",\"selling_price\":\"100000\"}', '{\"item_name\":\"pos software system\",\"org_id\":\"1\",\"supplier_id\":null,\"manufacturer\":null,\"purchase_date\":null,\"category_id\":\"17\",\"unit_id\":\"\",\"brand_id\":\"\",\"brand_model_id\":\"\",\"attribute_id\":\"null\",\"tax_type_id\":\"1\",\"buying_price\":\"100000.00\",\"marked_price\":\"100000\",\"selling_price\":\"100000\",\"color_id\":\"\",\"barcode\":\"\",\"serial_number\":\"\",\"for_sale\":\"\",\"for_purchase\":\"\",\"for_bar\":\"\",\"narrative\":\"pos  system software\",\"availability\":\"0\",\"available_qty\":\"\",\"reorder_level\":\"\",\"active\":\"1\"}', '2022-10-07 10:51:26'),
(36, 'delete_item', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'items', 'admin', '10', NULL, '2022-10-07 10:10:24', NULL, '{\"item_id\":\"10\",\"price\":\"\",\"org_id\":\"1\",\"category_id\":\"17\",\"unit_id\":\"0\",\"brand_id\":\"0\",\"brand_model_id\":\"0\",\"package_type_id\":null,\"attribute_id\":\"null\",\"tax_type_id\":\"1\",\"parent_item_id\":null,\"color_id\":\"0\",\"recipe_code\":\"NA\",\"ship_number\":null,\"item_name\":\"fgyht\",\"buying_price\":\"565.00\",\"marked_price\":\"565\",\"selling_price\":\"565.00\",\"capacity\":null,\"model_year\":null,\"imei_one\":null,\"imei_two\":null,\"image\":\"Best-Property-management-system-in-Kenya-02-400x4002.jpg\",\"narrative\":\"fghf\",\"availability\":\"0\",\"available_qty\":\"0\",\"reorder_level\":\"0\",\"breakdown_formula\":null,\"barcode\":\"\",\"hscode\":null,\"serial_number\":\"\",\"item_status_id\":\"2\",\"qty_predefined\":\"1\",\"active\":\"1\",\"for_sale\":\"0\",\"for_purchase\":\"0\",\"for_bar\":\"0\",\"reference\":null,\"purchase_date\":null,\"manufacturer\":null,\"supplier_id\":null,\"item_condition\":null,\"date_modified\":\"2022-10-07 13:53:19\",\"time_stamp\":\"2022-10-07 13:53:19\"}', '{\"item_id\":\"10\",\"price\":\"\",\"org_id\":\"1\",\"category_id\":\"17\",\"unit_id\":\"0\",\"brand_id\":\"0\",\"brand_model_id\":\"0\",\"package_type_id\":null,\"attribute_id\":\"null\",\"tax_type_id\":\"1\",\"parent_item_id\":null,\"color_id\":\"0\",\"recipe_code\":\"NA\",\"ship_number\":null,\"item_name\":\"fgyht\",\"buying_price\":\"565.00\",\"marked_price\":\"565\",\"selling_price\":\"565.00\",\"capacity\":null,\"model_year\":null,\"imei_one\":null,\"imei_two\":null,\"image\":\"Best-Property-management-system-in-Kenya-02-400x4002.jpg\",\"narrative\":\"fghf\",\"availability\":\"0\",\"available_qty\":\"0\",\"reorder_level\":\"0\",\"breakdown_formula\":null,\"barcode\":\"\",\"hscode\":null,\"serial_number\":\"\",\"item_status_id\":\"2\",\"qty_predefined\":\"1\",\"active\":\"1\",\"for_sale\":\"0\",\"for_purchase\":\"0\",\"for_bar\":\"0\",\"reference\":null,\"purchase_date\":null,\"manufacturer\":null,\"supplier_id\":null,\"item_condition\":null,\"date_modified\":\"2022-10-07 13:53:19\",\"time_stamp\":\"2022-10-07 13:53:19\"}', '2022-10-07 10:53:24'),
(37, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '13', NULL, '2022-10-07 10:10:37', NULL, '{\"order\":{\"bill_no\":\"J07T12DNKV\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-07\",\"payment_mode_id\":\"0\",\"paid_amount\":\"10000\",\"paying_balance\":\"15000.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":25000,\"paid_status\":0,\"points\":250},\"order_items\":[{\"order_id\":13,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"9\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"25000.00\",\"rate\":\"25000\",\"amount\":\"25000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J07T12DNKV\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-07\",\"payment_mode_id\":\"0\",\"paid_amount\":\"10000\",\"paying_balance\":\"15000.00\",\"change_return\":\"0\",\"discount\":\"0\",\"net_amount\":25000,\"paid_status\":0,\"points\":250},\"order_items\":[{\"order_id\":13,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"9\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"25000.00\",\"rate\":\"25000\",\"amount\":\"25000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-07 10:53:37'),
(38, 'edit_item', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'items', 'admin', '11', NULL, '2022-10-07 11:10:10', NULL, '{\"buying_price\":\"34535.00\",\"marked_price\":\"34535\",\"selling_price\":\"34535\"}', '{\"item_name\":\"sasa\",\"org_id\":\"1\",\"supplier_id\":null,\"manufacturer\":null,\"purchase_date\":null,\"category_id\":\"17\",\"unit_id\":\"\",\"brand_id\":\"\",\"brand_model_id\":\"\",\"attribute_id\":\"null\",\"tax_type_id\":\"2\",\"buying_price\":\"34535.00\",\"marked_price\":\"34535\",\"selling_price\":\"34535\",\"color_id\":\"\",\"barcode\":\"\",\"serial_number\":\"\",\"for_sale\":\"\",\"for_purchase\":\"\",\"for_bar\":\"\",\"narrative\":\"45646\",\"availability\":\"0\",\"available_qty\":\"\",\"reorder_level\":\"\",\"active\":\"1\"}', '2022-10-07 11:07:10'),
(39, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '14', NULL, '2022-10-07 11:10:09', NULL, '{\"order\":{\"bill_no\":\"J07T133K4A\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-07\",\"payment_mode_id\":\"3\",\"paid_amount\":\"1000000\",\"paying_balance\":\"0\",\"change_return\":\"884000.00\",\"discount\":\"0\",\"net_amount\":116000,\"paid_status\":0,\"points\":1160},\"order_items\":[{\"order_id\":14,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":null,\"buying_price\":\"100000.00\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J07T133K4A\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":null,\"entity_id\":1,\"transaction_type_id\":\"\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":\"NA\",\"date_time\":\"2022-10-07\",\"payment_mode_id\":\"3\",\"paid_amount\":\"1000000\",\"paying_balance\":\"0\",\"change_return\":\"884000.00\",\"discount\":\"0\",\"net_amount\":116000,\"paid_status\":0,\"points\":1160},\"order_items\":[{\"order_id\":14,\"store_id\":null,\"transaction_type_id\":\"\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":null,\"buying_price\":\"100000.00\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-07 11:08:09'),
(40, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-10 04:10:00', NULL, NULL, NULL, '2022-10-10 05:23:00'),
(41, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '15', NULL, '2022-10-10 05:10:27', NULL, '{\"order\":{\"bill_no\":\"J10T14IL2D\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"3\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"0\",\"change_return\":\"0\",\"discount\":0,\"net_amount\":0,\"paid_status\":0,\"points\":0},\"order_items\":[{\"order_id\":15,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T14IL2D\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"3\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"0\",\"change_return\":\"0\",\"discount\":0,\"net_amount\":0,\"paid_status\":0,\"points\":0},\"order_items\":[{\"order_id\":15,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 05:34:27'),
(42, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '16', NULL, '2022-10-10 05:10:01', NULL, '{\"order\":{\"bill_no\":\"J10T15CKHR\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"1\",\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"200000\",\"paying_balance\":\"0\",\"change_return\":\"84000.00\",\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160},\"order_items\":[{\"order_id\":16,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000.00\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T15CKHR\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"1\",\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"200000\",\"paying_balance\":\"0\",\"change_return\":\"84000.00\",\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160},\"order_items\":[{\"order_id\":16,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000.00\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 05:51:01'),
(43, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '17', NULL, '2022-10-10 05:10:42', NULL, '{\"order\":{\"bill_no\":\"J10T165RNQ\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"1\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"500000\",\"paying_balance\":\"0\",\"change_return\":\"500000.00\",\"discount\":0,\"net_amount\":0,\"paid_status\":0,\"points\":0},\"order_items\":[{\"order_id\":17,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"11\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"34535\",\"rate\":\"34535\",\"amount\":\"34535\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T165RNQ\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"1\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"500000\",\"paying_balance\":\"0\",\"change_return\":\"500000.00\",\"discount\":0,\"net_amount\":0,\"paid_status\":0,\"points\":0},\"order_items\":[{\"order_id\":17,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"11\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"34535\",\"rate\":\"34535\",\"amount\":\"34535\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 05:52:42'),
(44, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '18', NULL, '2022-10-10 05:10:08', NULL, '{\"order\":{\"bill_no\":\"J10T17321D\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"1\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"70000\",\"paying_balance\":\"0\",\"change_return\":\"20000.00\",\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":18,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T17321D\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":\"1\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"70000\",\"paying_balance\":\"0\",\"change_return\":\"20000.00\",\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":18,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 05:57:08'),
(45, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '19', NULL, '2022-10-10 06:10:29', NULL, '{\"order\":{\"bill_no\":\"J10T185UER\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":\"1\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"70000\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"70000\",\"paying_balance\":\"0\",\"change_return\":\"20000.00\",\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":19,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T185UER\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":\"1\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":\"70000\",\"date_time\":\"2022-10-10\",\"payment_mode_id\":\"0\",\"paid_amount\":\"70000\",\"paying_balance\":\"0\",\"change_return\":\"20000.00\",\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":19,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 06:00:29'),
(46, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '20', NULL, '2022-10-10 06:10:40', NULL, '{\"order\":{\"bill_no\":\"J10T19N2Y6\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"397\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"397\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":20,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T19N2Y6\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"397\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"397\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":20,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 06:14:40'),
(47, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '21', NULL, '2022-10-10 06:10:46', NULL, '{\"order\":{\"bill_no\":\"J10T20WLUD\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"34535.00\",\"change_return\":0,\"discount\":0,\"net_amount\":34535,\"paid_status\":0,\"points\":345},\"order_items\":[{\"order_id\":21,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"11\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"34535\",\"rate\":\"34535\",\"amount\":\"34535\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T20WLUD\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"34535.00\",\"change_return\":0,\"discount\":0,\"net_amount\":34535,\"paid_status\":0,\"points\":345},\"order_items\":[{\"order_id\":21,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"11\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"34535\",\"rate\":\"34535\",\"amount\":\"34535\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 06:49:46'),
(48, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '22', NULL, '2022-10-10 07:10:14', NULL, '{\"order\":{\"bill_no\":\"J10T21YR8J\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"166000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":166000,\"paid_status\":0,\"points\":1660},\"order_items\":[{\"order_id\":22,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":22,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T21YR8J\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"166000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":166000,\"paid_status\":0,\"points\":1660},\"order_items\":[{\"order_id\":22,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":22,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 07:54:14'),
(49, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '23', NULL, '2022-10-10 08:10:31', NULL, '{\"order\":{\"bill_no\":\"J10T225NJ3\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"397\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"397\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"80000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":80000,\"paid_status\":0,\"points\":800},\"order_items\":[{\"order_id\":23,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":23,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J10T225NJ3\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"397\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"397\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-10\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"80000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":80000,\"paid_status\":0,\"points\":800},\"order_items\":[{\"order_id\":23,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":23,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-10 08:42:31'),
(50, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-11 04:10:20', NULL, NULL, NULL, '2022-10-11 05:54:20'),
(51, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-11 12:10:21', NULL, NULL, NULL, '2022-10-11 13:27:21'),
(52, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-11 12:10:58', NULL, NULL, NULL, '2022-10-11 13:28:58'),
(53, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-12 07:10:20', NULL, NULL, NULL, '2022-10-12 08:19:20'),
(54, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-12 08:10:22', NULL, NULL, NULL, '2022-10-12 09:10:22'),
(55, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-18 06:10:08', NULL, NULL, NULL, '2022-10-18 07:19:08'),
(56, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-18 07:10:09', NULL, NULL, NULL, '2022-10-18 08:53:09'),
(57, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-18 08:10:35', NULL, NULL, NULL, '2022-10-18 09:49:35'),
(58, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-18 09:10:08', NULL, NULL, NULL, '2022-10-18 10:00:08'),
(59, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-19 04:10:47', NULL, NULL, NULL, '2022-10-19 05:24:47'),
(60, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '24', NULL, '2022-10-19 06:10:55', NULL, '{\"order\":{\"bill_no\":\"J19T23GX4H\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-19\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"30000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":30000,\"paid_status\":0,\"points\":300},\"order_items\":[{\"order_id\":24,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J19T23GX4H\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-19\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"30000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":30000,\"paid_status\":0,\"points\":300},\"order_items\":[{\"order_id\":24,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-19 06:32:55'),
(61, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '25', NULL, '2022-10-19 06:10:31', NULL, '{\"order\":{\"bill_no\":\"J19T24VYGS\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-19\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160},\"order_items\":[{\"order_id\":25,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J19T24VYGS\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-19\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160},\"order_items\":[{\"order_id\":25,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-19 06:33:31'),
(62, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '26', NULL, '2022-10-19 08:10:50', NULL, '{\"order\":{\"bill_no\":\"J19T256FJY\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-19\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":26,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J19T256FJY\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-19\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":26,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-19 08:46:50'),
(63, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-21 06:10:38', NULL, NULL, NULL, '2022-10-21 07:10:38');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(64, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '27', NULL, '2022-10-21 07:10:21', NULL, '{\"order\":{\"bill_no\":\"J21TPBLJ02\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":27,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21TPBLJ02\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":27,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 07:28:21'),
(65, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '28', NULL, '2022-10-21 07:10:25', NULL, '{\"order\":{\"bill_no\":\"J21T27LHZF\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"0\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":28,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T27LHZF\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"0\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":28,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 07:32:25'),
(66, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '29', NULL, '2022-10-21 07:10:17', NULL, '{\"order\":{\"bill_no\":\"J21T719KUV\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":29,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T719KUV\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500},\"order_items\":[{\"order_id\":29,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 07:37:17'),
(67, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '30', NULL, '2022-10-21 07:10:37', NULL, '{\"order\":{\"bill_no\":\"J21T2997AO\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"0\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":30,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T2997AO\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"0\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":30,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 07:39:37'),
(68, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '31', NULL, '2022-10-21 07:10:23', NULL, '{\"order\":{\"bill_no\":\"J21T30EGMJ\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":31,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T30EGMJ\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":31,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 07:40:23'),
(69, 'delete_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '31', NULL, '2022-10-21 08:10:02', NULL, '{\"order\":{\"order_id\":\"31\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T30EGMJ\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"16000.00\",\"net_amount\":\"116000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"116000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"1160\",\"date_due\":\"2022-10-30\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\",\"date_modified\":\"2022-10-21 10:40:23\",\"time_stamp\":\"2022-10-21 10:40:23\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"33\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"31\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 10:40:23\",\"time_stamp\":\"2022-10-21 10:40:23\"}],\"order_vouchers\":[{\"voucher_id\":\"128\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"},{\"voucher_id\":\"129\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"},{\"voucher_id\":\"130\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"},{\"voucher_id\":\"131\",\"org_id\":\"1\",\"account_id\":\"1978\",\"account_type_id\":\"5\",\"subaccount_type_id\":\"30\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"600003\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"16000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"31\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T30EGMJ\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"16000.00\",\"net_amount\":\"116000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"116000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"1160\",\"date_due\":\"2022-10-30\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\",\"date_modified\":\"2022-10-21 10:40:23\",\"time_stamp\":\"2022-10-21 10:40:23\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"33\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"31\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 10:40:23\",\"time_stamp\":\"2022-10-21 10:40:23\"}],\"order_vouchers\":[{\"voucher_id\":\"128\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"},{\"voucher_id\":\"129\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"},{\"voucher_id\":\"130\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"},{\"voucher_id\":\"131\",\"org_id\":\"1\",\"account_id\":\"1978\",\"account_type_id\":\"5\",\"subaccount_type_id\":\"30\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"600003\",\"voucher_code\":\"J21T30EGMJ\",\"reference\":null,\"voucher_amount\":\"16000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T30EGMJ\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 10:40:23\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-10-21 08:55:02'),
(70, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '32', NULL, '2022-10-21 08:10:44', NULL, '{\"order\":{\"bill_no\":\"J21TQ48Y0B\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"166000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":166000,\"paid_status\":0,\"points\":1660,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":32,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":32,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21TQ48Y0B\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"166000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":166000,\"paid_status\":0,\"points\":1660,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":32,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":32,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 08:55:44'),
(71, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '33', NULL, '2022-10-21 08:10:14', NULL, '{\"order\":{\"bill_no\":\"J21T3239L7\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"  window.location.replace(\\\"<?= site_url(\'business\\/sale_profile\\/\') ?>\\\" + obj.last_id);\"},\"order_items\":[{\"order_id\":33,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T3239L7\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"  window.location.replace(\\\"<?= site_url(\'business\\/sale_profile\\/\') ?>\\\" + obj.last_id);\"},\"order_items\":[{\"order_id\":33,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 08:59:14'),
(72, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '34', NULL, '2022-10-21 09:10:16', NULL, '{\"order\":{\"bill_no\":\"J21T333FW9\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-21\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-09-29\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"ghgh\"},\"order_items\":[{\"order_id\":34,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T333FW9\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-21\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-09-29\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"ghgh\"},\"order_items\":[{\"order_id\":34,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 09:00:16'),
(73, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '35', NULL, '2022-10-21 09:10:45', NULL, '{\"order\":{\"bill_no\":\"J21T34B36T\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-21\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"ujyujy\"},\"order_items\":[{\"order_id\":35,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T34B36T\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-21\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"ujyujy\"},\"order_items\":[{\"order_id\":35,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 09:00:45'),
(74, 'delete_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '34', NULL, '2022-10-21 09:10:28', NULL, '{\"order\":{\"order_id\":\"34\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T333FW9\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-09-29\",\"service_charge\":\"0\",\"tax_charge\":\"16000.00\",\"net_amount\":\"116000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"116000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"1160\",\"date_due\":\"2022-10-21\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"ghgh\",\"date_modified\":\"2022-10-21 12:00:16\",\"time_stamp\":\"2022-10-21 12:00:16\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"37\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"34\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 12:00:16\",\"time_stamp\":\"2022-10-21 12:00:16\"}],\"order_vouchers\":[{\"voucher_id\":\"139\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"},{\"voucher_id\":\"140\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"},{\"voucher_id\":\"141\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"},{\"voucher_id\":\"142\",\"org_id\":\"1\",\"account_id\":\"1978\",\"account_type_id\":\"5\",\"subaccount_type_id\":\"30\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"600003\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"16000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"34\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T333FW9\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-09-29\",\"service_charge\":\"0\",\"tax_charge\":\"16000.00\",\"net_amount\":\"116000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"116000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"1160\",\"date_due\":\"2022-10-21\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"ghgh\",\"date_modified\":\"2022-10-21 12:00:16\",\"time_stamp\":\"2022-10-21 12:00:16\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"37\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"34\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 12:00:16\",\"time_stamp\":\"2022-10-21 12:00:16\"}],\"order_vouchers\":[{\"voucher_id\":\"139\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"},{\"voucher_id\":\"140\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"},{\"voucher_id\":\"141\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"116000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"},{\"voucher_id\":\"142\",\"org_id\":\"1\",\"account_id\":\"1978\",\"account_type_id\":\"5\",\"subaccount_type_id\":\"30\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"34\",\"table_name\":\"orders\",\"account_code\":\"600003\",\"voucher_code\":\"J21T333FW9\",\"reference\":null,\"voucher_amount\":\"16000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T333FW9\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:16\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-10-21 09:08:28');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(75, 'delete_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '32', NULL, '2022-10-21 09:10:31', NULL, '{\"order\":{\"order_id\":\"32\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21TQ48Y0B\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"16000.00\",\"net_amount\":\"166000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"166000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"1660\",\"date_due\":\"2022-10-30\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\",\"date_modified\":\"2022-10-21 11:55:44\",\"time_stamp\":\"2022-10-21 11:55:44\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"34\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"32\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 11:55:44\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"order_item_id\":\"35\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"32\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 11:55:44\",\"time_stamp\":\"2022-10-21 11:55:44\"}],\"order_vouchers\":[{\"voucher_id\":\"132\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"166000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"voucher_id\":\"133\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"166000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"voucher_id\":\"134\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"166000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"voucher_id\":\"135\",\"org_id\":\"1\",\"account_id\":\"1978\",\"account_type_id\":\"5\",\"subaccount_type_id\":\"30\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"600003\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"16000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"32\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21TQ48Y0B\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"16000.00\",\"net_amount\":\"166000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"166000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"1660\",\"date_due\":\"2022-10-30\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\",\"date_modified\":\"2022-10-21 11:55:44\",\"time_stamp\":\"2022-10-21 11:55:44\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"34\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"32\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 11:55:44\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"order_item_id\":\"35\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"32\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 11:55:44\",\"time_stamp\":\"2022-10-21 11:55:44\"}],\"order_vouchers\":[{\"voucher_id\":\"132\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"166000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"voucher_id\":\"133\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"166000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"voucher_id\":\"134\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"166000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"},{\"voucher_id\":\"135\",\"org_id\":\"1\",\"account_id\":\"1978\",\"account_type_id\":\"5\",\"subaccount_type_id\":\"30\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"32\",\"table_name\":\"orders\",\"account_code\":\"600003\",\"voucher_code\":\"J21TQ48Y0B\",\"reference\":null,\"voucher_amount\":\"16000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21TQ48Y0B\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:55:44\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-10-21 09:08:31'),
(76, 'delete_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '33', NULL, '2022-10-21 09:10:33', NULL, '{\"order\":{\"order_id\":\"33\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"94\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T3239L7\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"50000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"50000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"500\",\"date_due\":\"2022-10-30\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"  window.location.replace(\\\"<?= site_url(\'business\\/sale_profile\\/\') ?>\\\" + obj.last_id);\",\"date_modified\":\"2022-10-21 11:59:14\",\"time_stamp\":\"2022-10-21 11:59:14\",\"customer_id\":\"94\"},\"order_items\":[{\"order_item_id\":\"36\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"33\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 11:59:14\",\"time_stamp\":\"2022-10-21 11:59:14\"}],\"order_vouchers\":[{\"voucher_id\":\"136\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"94\",\"shift_id\":\"10\",\"table_id\":\"33\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T3239L7\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T3239L7\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:59:14\"},{\"voucher_id\":\"137\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"94\",\"shift_id\":\"10\",\"table_id\":\"33\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T3239L7\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T3239L7\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:59:14\"},{\"voucher_id\":\"138\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"94\",\"shift_id\":\"10\",\"table_id\":\"33\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T3239L7\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T3239L7\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:59:14\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"33\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"94\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T3239L7\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"50000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"50000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"500\",\"date_due\":\"2022-10-30\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"  window.location.replace(\\\"<?= site_url(\'business\\/sale_profile\\/\') ?>\\\" + obj.last_id);\",\"date_modified\":\"2022-10-21 11:59:14\",\"time_stamp\":\"2022-10-21 11:59:14\",\"customer_id\":\"94\"},\"order_items\":[{\"order_item_id\":\"36\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"33\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 11:59:14\",\"time_stamp\":\"2022-10-21 11:59:14\"}],\"order_vouchers\":[{\"voucher_id\":\"136\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"94\",\"shift_id\":\"10\",\"table_id\":\"33\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T3239L7\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T3239L7\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:59:14\"},{\"voucher_id\":\"137\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"94\",\"shift_id\":\"10\",\"table_id\":\"33\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T3239L7\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T3239L7\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:59:14\"},{\"voucher_id\":\"138\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"94\",\"shift_id\":\"10\",\"table_id\":\"33\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T3239L7\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T3239L7\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 11:59:14\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-10-21 09:08:33'),
(77, 'delete_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '35', NULL, '2022-10-21 09:10:35', NULL, '{\"order\":{\"order_id\":\"35\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T34B36T\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"50000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"50000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"500\",\"date_due\":\"2022-10-21\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"ujyujy\",\"date_modified\":\"2022-10-21 12:00:45\",\"time_stamp\":\"2022-10-21 12:00:45\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"38\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"35\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 12:00:45\",\"time_stamp\":\"2022-10-21 12:00:45\"}],\"order_vouchers\":[{\"voucher_id\":\"143\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"35\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T34B36T\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T34B36T\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:45\"},{\"voucher_id\":\"144\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"35\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T34B36T\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T34B36T\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:45\"},{\"voucher_id\":\"145\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"35\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T34B36T\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T34B36T\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:45\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"35\",\"org_id\":\"7\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"1\",\"customer_supplier_id\":\"91\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"room_id\":null,\"time_range\":\"Long term\",\"occupancy\":null,\"booking_id\":null,\"bill_no\":\"J21T34B36T\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-10-21\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"50000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"50000\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"500\",\"date_due\":\"2022-10-21\",\"from_date\":null,\"to_date\":null,\"merchantrequestid\":null,\"checkoutrequestid\":null,\"responsecode\":null,\"narrative\":\"ujyujy\",\"date_modified\":\"2022-10-21 12:00:45\",\"time_stamp\":\"2022-10-21 12:00:45\",\"customer_id\":\"91\"},\"order_items\":[{\"order_item_id\":\"38\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"35\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 12:00:45\",\"time_stamp\":\"2022-10-21 12:00:45\"}],\"order_vouchers\":[{\"voucher_id\":\"143\",\"org_id\":\"1\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"35\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J21T34B36T\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T34B36T\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:45\"},{\"voucher_id\":\"144\",\"org_id\":\"1\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"35\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J21T34B36T\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T34B36T\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:45\"},{\"voucher_id\":\"145\",\"org_id\":\"1\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"7\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"91\",\"shift_id\":\"10\",\"table_id\":\"35\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J21T34B36T\",\"reference\":null,\"voucher_amount\":\"50000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-10-21\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J21T34B36T\",\"created_by\":\"1\",\"approved_by\":\"\",\"time_stamp\":\"2022-10-21 12:00:45\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-10-21 09:08:35'),
(78, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 09:10:15', NULL, '{\"order\":{\"bill_no\":\"J21TBZWV4C\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"146000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":146000,\"paid_status\":0,\"points\":1460,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days. 2. Guaranteed customer support & training. 3. Annual License renewal of KES 15,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":36,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":36,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21TBZWV4C\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"146000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":146000,\"paid_status\":0,\"points\":1460,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days. 2. Guaranteed customer support & training. 3. Annual License renewal of KES 15,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":36,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":36,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 09:09:15'),
(79, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '37', NULL, '2022-10-21 09:10:58', NULL, '{\"order\":{\"bill_no\":\"J21T36D23G\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":37,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T36D23G\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":37,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 09:42:58'),
(80, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '38', NULL, '2022-10-21 12:10:06', NULL, '{\"order\":{\"bill_no\":\"J21T3768EH\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"gfhghgghghg\"},\"order_items\":[{\"order_id\":38,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J21T3768EH\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"gfhghgghghg\"},\"order_items\":[{\"order_id\":38,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-21 12:11:06'),
(81, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:27', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"paying_balance\":146000,\"net_amount\":\"146000\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"paying_balance\":146000,\"net_amount\":\"146000\",\"narrative\":\"Editted\"}', '2022-10-21 13:46:27'),
(82, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:53', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"paying_balance\":146000,\"net_amount\":\"146000\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"paying_balance\":146000,\"net_amount\":\"146000\",\"narrative\":\"Editted\"}', '2022-10-21 13:46:53'),
(83, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:14', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:47:14'),
(84, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:22', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:48:22'),
(85, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:34', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:50:34'),
(86, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:45', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:50:45'),
(87, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:42', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:51:42'),
(88, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '36', NULL, '2022-10-21 13:10:08', NULL, '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21TBZWV4C\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"paying_balance\":262000,\"net_amount\":\"262000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:52:08'),
(89, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '39', NULL, '2022-10-21 13:10:52', NULL, '{\"order\":{\"bill_no\":\"J21T38D82W\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"262000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":262000,\"paid_status\":0,\"points\":2620,\"narrative\":\"ss\"},\"order_items\":[{\"order_id\":39,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":null,\"buying_price\":\"100000.00\",\"rate\":\"100000\",\"amount\":\"0\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0},{\"order_id\":39,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"30000.00\",\"rate\":\"30000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"J21T38D82W\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"32000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-21\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"262000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":262000,\"paid_status\":0,\"points\":2620,\"narrative\":\"ss\"},\"order_items\":[{\"order_id\":39,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":null,\"buying_price\":\"100000.00\",\"rate\":\"100000\",\"amount\":\"0\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0},{\"order_id\":39,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":null,\"buying_price\":\"30000.00\",\"rate\":\"30000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-10-21 13:54:52'),
(90, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '37', NULL, '2022-10-21 13:10:33', NULL, '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":50000,\"net_amount\":\"50000\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":50000,\"net_amount\":\"50000\",\"narrative\":\"Editted\"}', '2022-10-21 13:55:33'),
(91, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '37', NULL, '2022-10-21 13:10:10', NULL, '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":80000,\"net_amount\":\"80000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":80000,\"net_amount\":\"80000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:56:10'),
(92, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '37', NULL, '2022-10-21 13:10:50', NULL, '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":75000,\"net_amount\":\"75000.00\",\"narrative\":\"Editted\"}', '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":75000,\"net_amount\":\"75000.00\",\"narrative\":\"Editted\"}', '2022-10-21 13:57:50'),
(93, 'update_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '37', NULL, '2022-10-21 14:10:06', NULL, '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":75000,\"net_amount\":\"75000.00\",\"narrative\":\"xdsdsdsd\"}', '{\"bill_no\":\"J21T36D23G\",\"org_id\":\"7\",\"entity_id\":1,\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"paying_balance\":75000,\"net_amount\":\"75000.00\",\"narrative\":\"xdsdsdsd\"}', '2022-10-21 14:02:06'),
(94, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 04:10:23', NULL, NULL, NULL, '2022-10-24 05:41:23'),
(95, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '40', NULL, '2022-10-24 06:10:08', NULL, '{\"order\":{\"bill_no\":\"J24T396WCV\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-18\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"sss\"},\"order_items\":[{\"order_id\":40,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T396WCV\",\"shift_id\":\"10\",\"room_id\":null,\"customer_id\":\"91\",\"date_due\":\"2022-10-30\",\"booking_id\":null,\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-18\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"sss\"},\"order_items\":[{\"order_id\":40,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-24 06:03:08'),
(96, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '41', NULL, '2022-10-24 06:10:43', NULL, '{\"order\":{\"bill_no\":\"J24T40AS5W\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"94\",\"date_due\":\"2022-10-24\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"klk\"},\"order_items\":[{\"order_id\":41,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T40AS5W\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"94\",\"date_due\":\"2022-10-24\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"klk\"},\"order_items\":[{\"order_id\":41,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-24 06:25:43');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(97, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '42', NULL, '2022-10-24 06:10:13', NULL, '{\"order\":{\"bill_no\":\"J24TVFCGSB\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"397\",\"date_due\":\"2022-10-30\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"397\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"166000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":166000,\"paid_status\":0,\"points\":1660,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":42,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":42,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24TVFCGSB\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"397\",\"date_due\":\"2022-10-30\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"397\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"166000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":166000,\"paid_status\":0,\"points\":1660,\"narrative\":\"1. Software installation 1 day and user training takes 1-2 days.\\r\\n2. Guaranteed customer support & training.\\r\\n3. Annual License renewal of KES 10,000.00 \\u2013 applicable after one year. Inclusive of the software hosting - Stable, secure and faster servers, software version updates, code maintenance and minor troubleshooting.\"},\"order_items\":[{\"order_id\":42,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"},{\"order_id\":42,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-24 06:30:13'),
(98, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '43', NULL, '2022-10-24 06:10:29', NULL, '{\"order\":{\"bill_no\":\"J24T426CN4\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"91\",\"date_due\":\"2022-10-28\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-18\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"30000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":30000,\"paid_status\":0,\"points\":300,\"narrative\":\"1. Price is not inclusive of VAT.\\r\\n2. The annual license is renewable annually at 15% of the system fee - applicable after one year. Inclusive of the software hosting - stable, secure and faster servers, software version updates and code debugging and maintenance.\\r\\n3. Project implementation takes two wee\"},\"order_items\":[{\"order_id\":43,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T426CN4\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"91\",\"date_due\":\"2022-10-28\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"91\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-18\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"30000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":30000,\"paid_status\":0,\"points\":300,\"narrative\":\"1. Price is not inclusive of VAT.\\r\\n2. The annual license is renewable annually at 15% of the system fee - applicable after one year. Inclusive of the software hosting - stable, secure and faster servers, software version updates and code debugging and maintenance.\\r\\n3. Project implementation takes two wee\"},\"order_items\":[{\"order_id\":43,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"8\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"amount\":\"30000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-24 06:32:29'),
(99, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '44', NULL, '2022-10-24 07:10:05', NULL, '{\"order\":{\"bill_no\":\"J24T4308NU\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"94\",\"date_due\":\"2022-10-23\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"1. Guaranteed Lifetime support\\r\\n2. The annual license is renewable annually at KES 10,000.00- applicable after one year. Inclusive of the software hosting - stable, secure and faster servers, software version updates and code debugging and maintenance.\\r\\n3. Installation and training takes 1 - 2 days.\"},\"order_items\":[{\"order_id\":44,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T4308NU\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"94\",\"date_due\":\"2022-10-23\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"1. Guaranteed Lifetime support\\r\\n2. The annual license is renewable annually at KES 10,000.00- applicable after one year. Inclusive of the software hosting - stable, secure and faster servers, software version updates and code debugging and maintenance.\\r\\n3. Installation and training takes 1 - 2 days.\"},\"order_items\":[{\"order_id\":44,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-24 07:07:05'),
(100, 'add_sale_order', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '45', NULL, '2022-10-24 07:10:27', NULL, '{\"order\":{\"bill_no\":\"J24T44TSQ8\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"1. Guaranteed Lifetime support\\r\\n2. The annual license is renewable annually at KES 10,000.00- applicable after one year. Inclusive of the software hosting - stable, secure and faster servers, software version updates and code debugging and maintenance.\\r\\n3. Installation and training takes 1 - 2 days.\"},\"order_items\":[{\"order_id\":45,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T44TSQ8\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"94\",\"date_due\":\"2022-10-30\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-10-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"1. Guaranteed Lifetime support\\r\\n2. The annual license is renewable annually at KES 10,000.00- applicable after one year. Inclusive of the software hosting - stable, secure and faster servers, software version updates and code debugging and maintenance.\\r\\n3. Installation and training takes 1 - 2 days.\"},\"order_items\":[{\"order_id\":45,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-10-24 07:07:27'),
(101, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 07:10:25', NULL, NULL, NULL, '2022-10-24 08:14:25'),
(102, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 07:10:05', NULL, NULL, NULL, '2022-10-24 08:37:05'),
(103, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 07:10:43', NULL, NULL, NULL, '2022-10-24 08:40:43'),
(104, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 08:10:58', NULL, NULL, NULL, '2022-10-24 09:15:58'),
(105, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 08:10:06', NULL, NULL, NULL, '2022-10-24 09:26:06'),
(106, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 08:10:02', NULL, NULL, NULL, '2022-10-24 09:50:02'),
(107, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-10-24 08:10:10', NULL, NULL, NULL, '2022-10-24 09:54:10'),
(108, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-23 06:11:48', NULL, NULL, NULL, '2022-11-23 08:40:48'),
(109, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '0', NULL, '2022-11-23 08:11:22', NULL, '{\"order\":{\"bill_no\":\"J23T454Z7V\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"94\",\"date_due\":\"2022-11-23\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-23\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"sdasfsfsfsf\"},\"order_items\":[{\"order_id\":0,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J23T454Z7V\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"94\",\"date_due\":\"2022-11-23\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-23\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"50000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":50000,\"paid_status\":0,\"points\":500,\"narrative\":\"sdasfsfsfsf\"},\"order_items\":[{\"order_id\":0,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"6\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"amount\":\"50000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-23 08:44:22'),
(112, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'admin', '51', NULL, '2022-11-23 08:11:23', NULL, '{\"order\":{\"bill_no\":\"J23T46K532\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"94\",\"date_due\":\"2022-12-03\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-23\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"safsfa\"},\"order_items\":[{\"order_id\":51,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J23T46K532\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"94\",\"date_due\":\"2022-12-03\",\"org_id\":\"7\",\"entity_id\":1,\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"94\",\"eating_table_id\":null,\"tax_charge\":\"16000.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-23\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"116000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":116000,\"paid_status\":0,\"points\":1160,\"narrative\":\"safsfa\"},\"order_items\":[{\"order_id\":51,\"store_id\":\"7\",\"transaction_type_id\":\"1\",\"item_id\":\"7\",\"qty\":\"1\",\"tax_id\":\"16000\",\"tax_rate\":\"16.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"116000\",\"expiry_date\":null,\"entity_id\":1,\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-23 08:51:23'),
(113, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-23 09:11:56', NULL, NULL, NULL, '2022-11-23 11:47:56'),
(114, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-23 09:11:09', NULL, NULL, NULL, '2022-11-23 11:49:09'),
(115, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-23 09:11:05', NULL, NULL, NULL, '2022-11-23 11:51:05'),
(116, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-23 10:11:29', NULL, NULL, NULL, '2022-11-23 12:55:29'),
(117, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:05', NULL, NULL, NULL, '2022-11-24 09:04:05'),
(118, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-24 07:11:37', NULL, NULL, NULL, '2022-11-24 09:04:37'),
(119, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:14', NULL, NULL, NULL, '2022-11-24 09:07:14'),
(120, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:48', NULL, NULL, NULL, '2022-11-24 09:07:48'),
(121, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:59', NULL, NULL, NULL, '2022-11-24 09:07:59'),
(122, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:10', NULL, NULL, NULL, '2022-11-24 09:08:10'),
(123, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:17', NULL, NULL, NULL, '2022-11-24 09:09:17'),
(124, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-24 07:11:32', NULL, NULL, NULL, '2022-11-24 09:09:32'),
(125, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:07', NULL, NULL, NULL, '2022-11-24 09:12:07'),
(126, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', '', '', NULL, NULL, '2022-11-24 07:11:42', NULL, NULL, NULL, '2022-11-24 09:13:42'),
(127, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '29', NULL, '2022-11-24 09:11:23', NULL, '{\"order\":{\"bill_no\":\"J24T25MKD7\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"ujjhjh\"},\"order_items\":[{\"order_id\":29,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T25MKD7\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"ujjhjh\"},\"order_items\":[{\"order_id\":29,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 09:53:23'),
(128, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '30', NULL, '2022-11-24 09:11:43', NULL, '{\"order\":{\"bill_no\":\"J24T29PZH3\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"ujjhjh\"},\"order_items\":[{\"order_id\":30,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T29PZH3\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"ujjhjh\"},\"order_items\":[{\"order_id\":30,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 09:53:43'),
(129, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '31', NULL, '2022-11-24 09:11:40', NULL, '{\"order\":{\"bill_no\":\"J24T30AVMF\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"ujjhjh\"},\"order_items\":[{\"order_id\":31,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T30AVMF\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"ujjhjh\"},\"order_items\":[{\"order_id\":31,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 09:54:40'),
(130, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '29', NULL, '2022-11-24 10:11:02', NULL, '{\"order\":{\"order_id\":\"29\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T25MKD7\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:53:22\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"31\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"29\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 10:37:17\",\"time_stamp\":\"2022-10-21 10:37:17\"},{\"order_item_id\":\"126\",\"transaction_type_id\":\"1\",\"store_id\":null,\"order_id\":\"29\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 12:53:22\",\"time_stamp\":\"2022-11-24 12:53:22\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"29\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T25MKD7\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T25MKD7\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:23\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"29\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T25MKD7\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T25MKD7\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:23\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"29\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T25MKD7\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T25MKD7\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:23\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"29\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T25MKD7\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:53:22\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"31\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"29\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 10:37:17\",\"time_stamp\":\"2022-10-21 10:37:17\"},{\"order_item_id\":\"126\",\"transaction_type_id\":\"1\",\"store_id\":null,\"order_id\":\"29\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 12:53:22\",\"time_stamp\":\"2022-11-24 12:53:22\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"29\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T25MKD7\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T25MKD7\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:23\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"29\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T25MKD7\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T25MKD7\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:23\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"29\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T25MKD7\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T25MKD7\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:23\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:06:02'),
(131, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '31', NULL, '2022-11-24 10:11:09', NULL, '{\"order\":{\"order_id\":\"31\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T30AVMF\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:54:40\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"128\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"31\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 12:54:40\",\"time_stamp\":\"2022-11-24 12:54:40\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T30AVMF\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T30AVMF\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:54:40\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T30AVMF\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T30AVMF\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:54:40\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T30AVMF\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T30AVMF\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:54:40\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"31\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T30AVMF\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:54:40\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"128\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"31\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 12:54:40\",\"time_stamp\":\"2022-11-24 12:54:40\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T30AVMF\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T30AVMF\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:54:40\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T30AVMF\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T30AVMF\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:54:40\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"31\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T30AVMF\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T30AVMF\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:54:40\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:06:09'),
(132, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '32', NULL, '2022-11-24 10:11:14', NULL, '{\"order\":{\"order_id\":\"32\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T31M40P\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:58:54\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[],\"order_vouchers\":[],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"32\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T31M40P\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:58:54\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[],\"order_vouchers\":[],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:06:14'),
(133, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '33', NULL, '2022-11-24 10:11:19', NULL, '{\"order\":{\"order_id\":\"33\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T320WKL\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:59:21\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[],\"order_vouchers\":[],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"33\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T320WKL\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:59:21\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[],\"order_vouchers\":[],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:06:19');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(134, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '30', NULL, '2022-11-24 10:11:25', NULL, '{\"order\":{\"order_id\":\"30\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T29PZH3\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:53:43\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"32\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"30\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 10:39:37\",\"time_stamp\":\"2022-10-21 10:39:37\"},{\"order_item_id\":\"127\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"30\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 12:53:43\",\"time_stamp\":\"2022-11-24 12:53:43\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"30\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T29PZH3\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T29PZH3\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:43\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"30\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T29PZH3\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T29PZH3\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:43\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"30\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T29PZH3\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T29PZH3\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:43\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"30\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T29PZH3\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:53:43\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"32\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"30\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-21 10:39:37\",\"time_stamp\":\"2022-10-21 10:39:37\"},{\"order_item_id\":\"127\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"30\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 12:53:43\",\"time_stamp\":\"2022-11-24 12:53:43\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"30\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T29PZH3\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T29PZH3\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:43\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"30\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T29PZH3\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T29PZH3\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:43\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"30\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T29PZH3\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T29PZH3\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 12:53:43\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:06:25'),
(135, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '25', NULL, '2022-11-24 10:11:29', NULL, '{\"order\":{\"order_id\":\"25\",\"type\":\"Invoice\",\"org_id\":null,\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":null,\"time_range\":\"Long term\",\"bill_no\":\"J24TT12M5C\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:50:09\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"27\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"25\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-19 09:33:31\",\"time_stamp\":\"2022-10-19 09:33:31\"}],\"order_vouchers\":[],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"25\",\"type\":\"Invoice\",\"org_id\":null,\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":null,\"time_range\":\"Long term\",\"bill_no\":\"J24TT12M5C\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ujjhjh\",\"date_modified\":\"2022-11-24 12:50:09\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"27\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"25\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-19 09:33:31\",\"time_stamp\":\"2022-10-19 09:33:31\"}],\"order_vouchers\":[],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:06:29'),
(136, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '41', NULL, '2022-11-24 10:11:58', NULL, '{\"order\":{\"bill_no\":\"J24TJM1BPE\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":41,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24TJM1BPE\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":41,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:17:58'),
(137, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '42', NULL, '2022-11-24 10:11:00', NULL, '{\"order\":{\"bill_no\":\"J24T414LQG\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":42,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T414LQG\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":42,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:18:00'),
(138, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '43', NULL, '2022-11-24 10:11:00', NULL, '{\"order\":{\"bill_no\":\"J24T42Z4MG\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":43,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T42Z4MG\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":43,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:18:00'),
(139, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '44', NULL, '2022-11-24 10:11:01', NULL, '{\"order\":{\"bill_no\":\"J24T439PS3\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":44,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T439PS3\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":44,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:18:01'),
(140, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '45', NULL, '2022-11-24 10:11:02', NULL, '{\"order\":{\"bill_no\":\"J24T448GXU\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":45,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T448GXU\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":45,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:18:02'),
(141, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '46', NULL, '2022-11-24 10:11:02', NULL, '{\"order\":{\"bill_no\":\"J24T45SPGU\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":46,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T45SPGU\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bbn\"},\"order_items\":[{\"order_id\":46,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:18:02'),
(142, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '47', NULL, '2022-11-24 10:11:44', NULL, '{\"order\":{\"bill_no\":\"J24T468OIJ\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":47,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T468OIJ\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":47,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:22:44'),
(143, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '48', NULL, '2022-11-24 10:11:47', NULL, '{\"order\":{\"bill_no\":\"J24T47FS5K\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":48,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T47FS5K\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":48,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:22:47'),
(144, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '49', NULL, '2022-11-24 10:11:47', NULL, '{\"order\":{\"bill_no\":\"J24T48XUY5\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":49,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T48XUY5\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":49,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:22:47'),
(145, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '50', NULL, '2022-11-24 10:11:50', NULL, '{\"order\":{\"bill_no\":\"J24T49R3B2\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":50,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T49R3B2\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"bnbnbnbn\"},\"order_items\":[{\"order_id\":50,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:22:50'),
(146, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '51', NULL, '2022-11-24 10:11:45', NULL, '{\"order\":{\"bill_no\":\"J24T50S7TK\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":51,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T50S7TK\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":51,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:26:45'),
(147, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '52', NULL, '2022-11-24 10:11:42', NULL, '{\"order\":{\"bill_no\":\"J24T51GW0L\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":52,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T51GW0L\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":52,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:27:42'),
(148, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '53', NULL, '2022-11-24 10:11:18', NULL, '{\"order\":{\"bill_no\":\"J24T524IKG\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":53,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T524IKG\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":53,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:28:18'),
(149, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '54', NULL, '2022-11-24 10:11:19', NULL, '{\"order\":{\"bill_no\":\"J24T530EZA\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":54,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T530EZA\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":54,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:29:19'),
(150, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '55', NULL, '2022-11-24 10:11:33', NULL, '{\"order\":{\"bill_no\":\"J24T54E0F1\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":55,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T54E0F1\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":55,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:29:33'),
(151, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '56', NULL, '2022-11-24 10:11:52', NULL, '{\"order\":{\"bill_no\":\"J24T550KUD\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":56,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T550KUD\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":56,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:29:52'),
(152, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '57', NULL, '2022-11-24 10:11:08', NULL, '{\"order\":{\"bill_no\":\"J24T56B0ZU\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":57,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T56B0ZU\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":57,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:30:08'),
(153, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '58', NULL, '2022-11-24 10:11:36', NULL, '{\"order\":{\"bill_no\":\"J24T57W7B9\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":58,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T57W7B9\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"asdasd\"},\"order_items\":[{\"order_id\":58,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:30:36');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(155, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '41', NULL, '2022-11-24 10:11:09', NULL, '{\"order\":{\"order_id\":\"41\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24TJM1BPE\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bbn\",\"date_modified\":\"2022-11-24 13:17:58\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"46\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"41\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:25:43\",\"time_stamp\":\"2022-10-24 09:25:43\"},{\"order_item_id\":\"129\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"41\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:17:58\",\"time_stamp\":\"2022-11-24 13:17:58\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"41\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24TJM1BPE\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24TJM1BPE\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:17:58\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"41\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24TJM1BPE\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24TJM1BPE\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:17:58\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"41\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24TJM1BPE\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24TJM1BPE\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:17:58\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"41\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24TJM1BPE\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bbn\",\"date_modified\":\"2022-11-24 13:17:58\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"46\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"41\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:25:43\",\"time_stamp\":\"2022-10-24 09:25:43\"},{\"order_item_id\":\"129\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"41\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:17:58\",\"time_stamp\":\"2022-11-24 13:17:58\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"41\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24TJM1BPE\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24TJM1BPE\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:17:58\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"41\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24TJM1BPE\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24TJM1BPE\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:17:58\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"41\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24TJM1BPE\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24TJM1BPE\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:17:58\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:34:09'),
(156, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '42', NULL, '2022-11-24 10:11:14', NULL, '{\"order\":{\"order_id\":\"42\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T414LQG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bbn\",\"date_modified\":\"2022-11-24 13:17:59\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"47\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"42\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:30:13\",\"time_stamp\":\"2022-10-24 09:30:13\"},{\"order_item_id\":\"48\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"42\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:30:13\",\"time_stamp\":\"2022-10-24 09:30:13\"},{\"order_item_id\":\"130\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"42\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:18:00\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"42\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T414LQG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T414LQG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"42\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T414LQG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T414LQG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"42\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T414LQG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T414LQG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"42\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T414LQG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bbn\",\"date_modified\":\"2022-11-24 13:17:59\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"47\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"42\",\"item_id\":\"6\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"50000\",\"rate\":\"50000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"50000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:30:13\",\"time_stamp\":\"2022-10-24 09:30:13\"},{\"order_item_id\":\"48\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"42\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:30:13\",\"time_stamp\":\"2022-10-24 09:30:13\"},{\"order_item_id\":\"130\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"42\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:18:00\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"42\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T414LQG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T414LQG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"42\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T414LQG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T414LQG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"42\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T414LQG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T414LQG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:34:14'),
(157, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '43', NULL, '2022-11-24 10:11:20', NULL, '{\"order\":{\"order_id\":\"43\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T42Z4MG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bbn\",\"date_modified\":\"2022-11-24 13:18:00\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"49\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"43\",\"item_id\":\"8\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"30000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:32:29\",\"time_stamp\":\"2022-10-24 09:32:29\"},{\"order_item_id\":\"131\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"43\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:18:00\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"43\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T42Z4MG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T42Z4MG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"43\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T42Z4MG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T42Z4MG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"43\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T42Z4MG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T42Z4MG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"43\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T42Z4MG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bbn\",\"date_modified\":\"2022-11-24 13:18:00\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"49\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"43\",\"item_id\":\"8\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"30000\",\"rate\":\"30000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"30000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-10-24 09:32:29\",\"time_stamp\":\"2022-10-24 09:32:29\"},{\"order_item_id\":\"131\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"43\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:18:00\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"43\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T42Z4MG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T42Z4MG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"43\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T42Z4MG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T42Z4MG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"43\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T42Z4MG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T42Z4MG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:18:00\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:34:20'),
(158, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '53', NULL, '2022-11-24 10:11:25', NULL, '{\"order\":{\"order_id\":\"53\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T524IKG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"asdasd\",\"date_modified\":\"2022-11-24 13:28:18\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"141\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"53\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:28:18\",\"time_stamp\":\"2022-11-24 13:28:18\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"53\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T524IKG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T524IKG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:28:18\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"53\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T524IKG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T524IKG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:28:18\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"53\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T524IKG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T524IKG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:28:18\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"53\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T524IKG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"asdasd\",\"date_modified\":\"2022-11-24 13:28:18\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"141\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"53\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:28:18\",\"time_stamp\":\"2022-11-24 13:28:18\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"53\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T524IKG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T524IKG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:28:18\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"53\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T524IKG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T524IKG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:28:18\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"53\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T524IKG\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T524IKG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:28:18\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:34:25'),
(159, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '51', NULL, '2022-11-24 10:11:30', NULL, '{\"order\":{\"order_id\":\"51\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T50S7TK\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"asdasd\",\"date_modified\":\"2022-11-24 13:26:45\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"98\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"51\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-11-23 11:51:22\",\"time_stamp\":\"2022-11-23 11:51:22\"},{\"order_item_id\":\"139\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"51\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:26:45\",\"time_stamp\":\"2022-11-24 13:26:45\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"51\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T50S7TK\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T50S7TK\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:26:45\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"51\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T50S7TK\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T50S7TK\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:26:45\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"51\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T50S7TK\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T50S7TK\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:26:45\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"51\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T50S7TK\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"asdasd\",\"date_modified\":\"2022-11-24 13:26:45\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"98\",\"transaction_type_id\":\"1\",\"store_id\":\"7\",\"order_id\":\"51\",\"item_id\":\"7\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"16000\",\"tax_rate\":\"16\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"116000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"1\",\"used\":\"0\",\"date_modified\":\"2022-11-23 11:51:22\",\"time_stamp\":\"2022-11-23 11:51:22\"},{\"order_item_id\":\"139\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"51\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:26:45\",\"time_stamp\":\"2022-11-24 13:26:45\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"51\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T50S7TK\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T50S7TK\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:26:45\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"51\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T50S7TK\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T50S7TK\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:26:45\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"51\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T50S7TK\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T50S7TK\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:26:45\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:34:30'),
(160, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '50', NULL, '2022-11-24 10:11:38', NULL, '{\"order\":{\"order_id\":\"50\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"3\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T49R3B2\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-03\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bnbnbnbn\",\"date_modified\":\"2022-11-24 13:22:49\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"3\"},\"order_items\":[{\"order_item_id\":\"138\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"50\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:22:50\",\"time_stamp\":\"2022-11-24 13:22:50\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"3\",\"shift_id\":\"10\",\"table_id\":\"50\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T49R3B2\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T49R3B2\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:22:50\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"3\",\"shift_id\":\"10\",\"table_id\":\"50\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T49R3B2\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T49R3B2\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:22:50\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"3\",\"shift_id\":\"10\",\"table_id\":\"50\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T49R3B2\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T49R3B2\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:22:50\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"50\",\"type\":\"Invoice\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"3\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T49R3B2\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"3000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"3000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"30\",\"date_due\":\"2022-12-03\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bnbnbnbn\",\"date_modified\":\"2022-11-24 13:22:49\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"3\"},\"order_items\":[{\"order_item_id\":\"138\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"50\",\"item_id\":\"15\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"3000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:22:50\",\"time_stamp\":\"2022-11-24 13:22:50\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"3\",\"shift_id\":\"10\",\"table_id\":\"50\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T49R3B2\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T49R3B2\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:22:50\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"3\",\"shift_id\":\"10\",\"table_id\":\"50\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T49R3B2\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T49R3B2\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:22:50\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"3\",\"shift_id\":\"10\",\"table_id\":\"50\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T49R3B2\",\"reference\":null,\"voucher_amount\":\"3000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T49R3B2\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:22:50\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:34:38');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(162, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '61', NULL, '2022-11-24 10:11:50', NULL, '{\"order\":{\"bill_no\":\"J24TA125NZ\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-09\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"scdfsf\"},\"order_items\":[{\"order_id\":61,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24TA125NZ\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-09\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"scdfsf\"},\"order_items\":[{\"order_id\":61,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:39:50'),
(163, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '62', NULL, '2022-11-24 10:11:42', NULL, '{\"order\":{\"bill_no\":\"J24T613D5K\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"dcvdf\"},\"order_items\":[{\"order_id\":62,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T613D5K\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"3000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":3000,\"paid_status\":0,\"points\":30,\"narrative\":\"dcvdf\"},\"order_items\":[{\"order_id\":62,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"15\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"3000\",\"rate\":\"3000\",\"amount\":\"3000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:41:42'),
(164, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '63', NULL, '2022-11-24 10:11:30', NULL, '{\"order\":{\"bill_no\":\"J24T62YQGW\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":63,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T62YQGW\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":63,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:47:30'),
(165, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '64', NULL, '2022-11-24 10:11:31', NULL, '{\"order\":{\"bill_no\":\"J24T636M54\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":64,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T636M54\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":64,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:47:31'),
(166, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '65', NULL, '2022-11-24 10:11:32', NULL, '{\"order\":{\"bill_no\":\"J24T64YGPC\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":65,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T64YGPC\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":65,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:47:32'),
(167, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '66', NULL, '2022-11-24 10:11:33', NULL, '{\"order\":{\"bill_no\":\"J24T657TZL\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":66,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T657TZL\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":66,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:47:33'),
(168, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '67', NULL, '2022-11-24 10:11:33', NULL, '{\"order\":{\"bill_no\":\"J24T66E1QG\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":67,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T66E1QG\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":67,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:47:33'),
(169, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '68', NULL, '2022-11-24 10:11:33', NULL, '{\"order\":{\"bill_no\":\"J24T67YV5N\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":68,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T67YV5N\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-10\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"sdasfsdf\"},\"order_items\":[{\"order_id\":68,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:47:33'),
(170, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '69', NULL, '2022-11-24 10:11:09', NULL, '{\"order\":{\"bill_no\":\"J24T68CHFM\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"bnnb\"},\"order_items\":[{\"order_id\":69,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T68CHFM\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"5\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"5\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"bnnb\"},\"order_items\":[{\"order_id\":69,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:48:09'),
(171, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '70', NULL, '2022-11-24 10:11:29', NULL, '{\"order\":{\"bill_no\":\"J24T69HATX\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"0\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"ghghgh\"},\"order_items\":[{\"order_id\":70,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J24T69HATX\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"0\",\"date_due\":\"2022-12-09\",\"org_id\":\"2\",\"entity_id\":\"4\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":0,\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-24\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"20000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":20000,\"paid_status\":0,\"points\":200,\"narrative\":\"ghghgh\"},\"order_items\":[{\"order_id\":70,\"store_id\":\"2\",\"transaction_type_id\":\"1\",\"item_id\":\"16\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"amount\":\"20000\",\"expiry_date\":null,\"entity_id\":\"4\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-24 10:50:29'),
(172, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '70', NULL, '2022-11-24 10:11:54', NULL, '{\"order\":{\"order_id\":\"70\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"0\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T69HATX\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ghghgh\",\"date_modified\":\"2022-11-24 13:50:29\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"0\"},\"order_items\":[{\"order_item_id\":\"158\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"70\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:50:29\",\"time_stamp\":\"2022-11-24 13:50:29\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"0\",\"shift_id\":\"10\",\"table_id\":\"70\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T69HATX\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T69HATX\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:50:29\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"0\",\"shift_id\":\"10\",\"table_id\":\"70\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T69HATX\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T69HATX\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:50:29\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"0\",\"shift_id\":\"10\",\"table_id\":\"70\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T69HATX\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T69HATX\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:50:29\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"70\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"0\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T69HATX\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"ghghgh\",\"date_modified\":\"2022-11-24 13:50:29\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"0\"},\"order_items\":[{\"order_item_id\":\"158\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"70\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:50:29\",\"time_stamp\":\"2022-11-24 13:50:29\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"0\",\"shift_id\":\"10\",\"table_id\":\"70\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T69HATX\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T69HATX\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:50:29\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"0\",\"shift_id\":\"10\",\"table_id\":\"70\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T69HATX\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T69HATX\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:50:29\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"0\",\"shift_id\":\"10\",\"table_id\":\"70\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T69HATX\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T69HATX\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:50:29\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:51:54'),
(173, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '69', NULL, '2022-11-24 10:11:00', NULL, '{\"order\":{\"order_id\":\"69\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T68CHFM\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bnnb\",\"date_modified\":\"2022-11-24 13:48:09\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"157\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"69\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:48:09\",\"time_stamp\":\"2022-11-24 13:48:09\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"69\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T68CHFM\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T68CHFM\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:48:09\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"69\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T68CHFM\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T68CHFM\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:48:09\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"69\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T68CHFM\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T68CHFM\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:48:09\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"69\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T68CHFM\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-09\",\"from_date\":null,\"to_date\":null,\"narrative\":\"bnnb\",\"date_modified\":\"2022-11-24 13:48:09\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"157\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"69\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:48:09\",\"time_stamp\":\"2022-11-24 13:48:09\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"69\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T68CHFM\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T68CHFM\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:48:09\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"69\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T68CHFM\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T68CHFM\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:48:09\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"69\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T68CHFM\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T68CHFM\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:48:09\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:52:00'),
(174, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '68', NULL, '2022-11-24 10:11:06', NULL, '{\"order\":{\"order_id\":\"68\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T67YV5N\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"156\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"68\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"68\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T67YV5N\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T67YV5N\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"68\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T67YV5N\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T67YV5N\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"68\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T67YV5N\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T67YV5N\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"68\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T67YV5N\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"156\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"68\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"68\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T67YV5N\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T67YV5N\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"68\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T67YV5N\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T67YV5N\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"68\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T67YV5N\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T67YV5N\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:52:06'),
(175, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '67', NULL, '2022-11-24 10:11:33', NULL, '{\"order\":{\"order_id\":\"67\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T66E1QG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"155\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"67\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"67\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T66E1QG\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T66E1QG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"67\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T66E1QG\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T66E1QG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"67\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T66E1QG\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T66E1QG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"67\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T66E1QG\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"155\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"67\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"67\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T66E1QG\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T66E1QG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"67\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T66E1QG\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T66E1QG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"67\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T66E1QG\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T66E1QG\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:52:33');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(176, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '65', NULL, '2022-11-24 10:11:40', NULL, '{\"order\":{\"order_id\":\"65\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T64YGPC\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:32\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"153\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"65\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:32\",\"time_stamp\":\"2022-11-24 13:47:32\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"65\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T64YGPC\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T64YGPC\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"65\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T64YGPC\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T64YGPC\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"65\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T64YGPC\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T64YGPC\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"65\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T64YGPC\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:32\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"153\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"65\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:32\",\"time_stamp\":\"2022-11-24 13:47:32\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"65\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T64YGPC\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T64YGPC\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"65\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T64YGPC\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T64YGPC\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"65\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T64YGPC\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T64YGPC\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:52:40'),
(177, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '64', NULL, '2022-11-24 10:11:46', NULL, '{\"order\":{\"order_id\":\"64\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T636M54\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:31\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"152\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"64\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:31\",\"time_stamp\":\"2022-11-24 13:47:31\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"64\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T636M54\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T636M54\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"64\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T636M54\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T636M54\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"64\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T636M54\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T636M54\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"64\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T636M54\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:31\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"152\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"64\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:31\",\"time_stamp\":\"2022-11-24 13:47:31\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"64\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T636M54\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T636M54\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"64\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T636M54\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T636M54\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"64\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T636M54\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T636M54\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:32\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:52:46'),
(178, 'delete_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '4', 'orders', 'eric@gmail.com', '66', NULL, '2022-11-24 10:11:50', NULL, '{\"order\":{\"order_id\":\"66\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T657TZL\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"154\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"66\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"66\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T657TZL\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T657TZL\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"66\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T657TZL\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T657TZL\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"66\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T657TZL\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T657TZL\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '{\"order\":{\"order_id\":\"66\",\"type\":\"Quote\",\"org_id\":\"2\",\"parent_order\":null,\"transaction_type_id\":\"1\",\"entity_id\":\"4\",\"customer_supplier_id\":\"5\",\"payment_mode_id\":null,\"shift_id\":\"10\",\"time_range\":\"Long term\",\"bill_no\":\"J24T657TZL\",\"reference\":null,\"lpo_number\":null,\"eating_table_id\":null,\"date_time\":\"2022-11-24\",\"service_charge\":\"0\",\"tax_charge\":\"0.00\",\"net_amount\":\"20000\",\"discount\":\"0\",\"paid_status\":\"0\",\"paid_amount\":\"0\",\"paying_balance\":\"20000.00\",\"change_return\":\"0\",\"active\":\"1\",\"payment_due\":null,\"points\":\"200\",\"date_due\":\"2022-12-10\",\"from_date\":null,\"to_date\":null,\"narrative\":\"sdasfsdf\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24\",\"customer_id\":\"5\"},\"order_items\":[{\"order_item_id\":\"154\",\"transaction_type_id\":\"1\",\"store_id\":\"2\",\"order_id\":\"66\",\"item_id\":\"16\",\"qty\":\"1\",\"qty_returned\":\"0\",\"tax_id\":\"0\",\"tax_rate\":\"0\",\"buying_price\":\"20000\",\"rate\":\"20000\",\"discount\":\"0\",\"discount_percentage\":\"0\",\"amount\":\"20000\",\"is_editted\":\"0\",\"print_session\":null,\"expiry_date\":null,\"batch_codes\":null,\"entity_id\":\"4\",\"used\":\"0\",\"date_modified\":\"2022-11-24 13:47:33\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_vouchers\":[{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1973\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"1\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"66\",\"table_name\":\"orders\",\"account_code\":\"500001\",\"voucher_code\":\"J24T657TZL\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T657TZL\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1971\",\"account_type_id\":\"4\",\"subaccount_type_id\":\"27\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"66\",\"table_name\":\"orders\",\"account_code\":\"700001\",\"voucher_code\":\"J24T657TZL\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"cr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T657TZL\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"},{\"voucher_id\":\"0\",\"org_id\":\"2\",\"account_id\":\"1974\",\"account_type_id\":\"1\",\"subaccount_type_id\":\"28\",\"fiscal_year_id\":\"0\",\"term_id\":\"1\",\"student_id\":null,\"customer_supplier_id\":\"5\",\"shift_id\":\"10\",\"table_id\":\"66\",\"table_name\":\"orders\",\"account_code\":\"500002\",\"voucher_code\":\"J24T657TZL\",\"reference\":null,\"voucher_amount\":\"20000.00\",\"voucher_balance\":null,\"voucher_type\":\"dr\",\"opening_closing_balance\":null,\"transaction_date\":\"2022-11-24\",\"is_duplicate\":\"0\",\"is_ignore\":\"0\",\"is_paid\":\"0\",\"voucher_category\":null,\"narrative\":\"New Sale: J24T657TZL\",\"created_by\":\"4\",\"approved_by\":\"\",\"time_stamp\":\"2022-11-24 13:47:33\"}],\"order_payments\":[],\"order_payment_vouchers\":[]}', '2022-11-24 10:52:50'),
(179, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 03:11:26', NULL, NULL, NULL, '2022-11-25 05:44:26'),
(180, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '71', NULL, '2022-11-25 05:11:02', NULL, '{\"order\":{\"bill_no\":\"J25T63DIL2\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-25\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"100000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":100000,\"paid_status\":0,\"points\":1000,\"narrative\":\"sasa\"},\"order_items\":[{\"order_id\":71,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"17\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"100000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J25T63DIL2\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-03\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-25\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"100000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":100000,\"paid_status\":0,\"points\":1000,\"narrative\":\"sasa\"},\"order_items\":[{\"order_id\":71,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"17\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"100000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-25 05:58:02'),
(181, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 04:11:29', NULL, NULL, NULL, '2022-11-25 06:01:29'),
(182, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 04:11:54', NULL, NULL, NULL, '2022-11-25 06:54:54'),
(183, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 05:11:56', NULL, NULL, NULL, '2022-11-25 07:51:56'),
(184, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 06:11:48', NULL, NULL, NULL, '2022-11-25 08:36:48'),
(185, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 06:11:20', NULL, NULL, NULL, '2022-11-25 08:43:20'),
(186, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 07:11:51', NULL, NULL, NULL, '2022-11-25 09:38:51'),
(187, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '6', '', '', NULL, NULL, '2022-11-25 08:11:18', NULL, NULL, NULL, '2022-11-25 10:03:18'),
(188, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 08:11:30', NULL, NULL, NULL, '2022-11-25 10:05:30'),
(189, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '6', '', '', NULL, NULL, '2022-11-25 08:11:37', NULL, NULL, NULL, '2022-11-25 10:06:37'),
(190, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 08:11:30', NULL, NULL, NULL, '2022-11-25 10:48:30'),
(191, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 08:11:06', NULL, NULL, NULL, '2022-11-25 10:50:06'),
(192, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '72', NULL, '2022-11-25 10:11:54', NULL, '{\"order\":{\"bill_no\":\"J25T71J6KE\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-11-19\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-25\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"100000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":100000,\"paid_status\":0,\"points\":1000,\"narrative\":\"vbvbvbvbv\"},\"order_items\":[{\"order_id\":72,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"17\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"100000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J25T71J6KE\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-11-19\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-25\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"100000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":100000,\"paid_status\":0,\"points\":1000,\"narrative\":\"vbvbvbvbv\"},\"order_items\":[{\"order_id\":72,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"17\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"100000\",\"rate\":\"100000\",\"amount\":\"100000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-11-25 10:51:54'),
(193, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-11-25 08:11:13', NULL, NULL, NULL, '2022-11-25 10:55:13'),
(194, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-02 06:12:25', NULL, NULL, NULL, '2022-12-02 08:02:25'),
(195, 'edit_item', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'items', 'george@gmail.com', '17', NULL, '2022-12-02 08:12:28', NULL, '{\"buying_price\":\"100000.00\",\"marked_price\":\"\",\"selling_price\":\"\"}', '{\"item_name\":\"project management systems\",\"org_id\":\"1\",\"supplier_id\":null,\"manufacturer\":null,\"purchase_date\":null,\"category_id\":null,\"unit_id\":\"\",\"brand_id\":\"\",\"brand_model_id\":\"\",\"attribute_id\":\"null\",\"tax_type_id\":\"2\",\"buying_price\":\"100000.00\",\"marked_price\":\"\",\"selling_price\":\"\",\"color_id\":\"\",\"barcode\":\"\",\"serial_number\":\"\",\"for_sale\":\"\",\"for_purchase\":\"\",\"for_bar\":\"\",\"narrative\":\"\",\"availability\":\"\",\"available_qty\":\"\",\"reorder_level\":\"\",\"active\":\"1\"}', '2022-12-02 08:12:28'),
(196, 'delete_item', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'items', 'george@gmail.com', '20', NULL, '2022-12-02 08:12:27', NULL, '{\"item_id\":\"20\",\"price\":\"\",\"org_id\":\"1\",\"category_id\":null,\"unit_id\":\"1\",\"brand_id\":\"0\",\"brand_model_id\":null,\"package_type_id\":null,\"attribute_id\":null,\"tax_type_id\":\"2\",\"parent_item_id\":null,\"color_id\":\"0\",\"recipe_code\":\"NA\",\"ship_number\":null,\"item_name\":\"sdfsf43534\",\"buying_price\":\"56.00\",\"marked_price\":\"56\",\"selling_price\":\"56.00\",\"capacity\":null,\"model_year\":null,\"imei_one\":null,\"imei_two\":null,\"image\":\"default.png\",\"narrative\":null,\"availability\":\"1\",\"available_qty\":\"0\",\"reorder_level\":\"1\",\"breakdown_formula\":null,\"barcode\":\"\",\"hscode\":null,\"serial_number\":\"\",\"item_status_id\":\"2\",\"qty_predefined\":\"1\",\"active\":\"1\",\"for_sale\":\"1\",\"for_purchase\":\"1\",\"for_bar\":\"0\",\"reference\":null,\"purchase_date\":null,\"manufacturer\":null,\"supplier_id\":null,\"item_condition\":null,\"date_modified\":\"2022-12-02 11:13:20\",\"time_stamp\":\"2022-12-02 11:13:20\"}', '{\"item_id\":\"20\",\"price\":\"\",\"org_id\":\"1\",\"category_id\":null,\"unit_id\":\"1\",\"brand_id\":\"0\",\"brand_model_id\":null,\"package_type_id\":null,\"attribute_id\":null,\"tax_type_id\":\"2\",\"parent_item_id\":null,\"color_id\":\"0\",\"recipe_code\":\"NA\",\"ship_number\":null,\"item_name\":\"sdfsf43534\",\"buying_price\":\"56.00\",\"marked_price\":\"56\",\"selling_price\":\"56.00\",\"capacity\":null,\"model_year\":null,\"imei_one\":null,\"imei_two\":null,\"image\":\"default.png\",\"narrative\":null,\"availability\":\"1\",\"available_qty\":\"0\",\"reorder_level\":\"1\",\"breakdown_formula\":null,\"barcode\":\"\",\"hscode\":null,\"serial_number\":\"\",\"item_status_id\":\"2\",\"qty_predefined\":\"1\",\"active\":\"1\",\"for_sale\":\"1\",\"for_purchase\":\"1\",\"for_bar\":\"0\",\"reference\":null,\"purchase_date\":null,\"manufacturer\":null,\"supplier_id\":null,\"item_condition\":null,\"date_modified\":\"2022-12-02 11:13:20\",\"time_stamp\":\"2022-12-02 11:13:20\"}', '2022-12-02 08:13:27'),
(197, 'delete_user', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'entitys', 'george@gmail.com', '12', NULL, '2022-12-02 06:12:52', NULL, '{\"entity_id\":\"12\",\"pin\":null,\"org_id\":\"1\",\"sub_department_id\":\"0\",\"activation_code\":null,\"entity_name\":\"Customer\",\"password\":\"$2y$10$HOTvvmbT5cHrF1J2m0pSMu\\/mtxaBqtSWQwV4Sijvht03Mzu7CXHe6\",\"email\":\"gg@gmail.com\",\"firstname\":\"sdgd\",\"company_name\":\"sdfgs\",\"secondname\":\"\",\"lastname\":\"\",\"phone\":\"3\",\"gender\":null,\"dob\":null,\"id_passport\":\"76766\",\"active\":\"1\",\"status_id\":null,\"system_role\":\"4\",\"super_user\":\"0\",\"profile_picture\":\"default.png\",\"entity_address\":null,\"loyalty_points\":\"0\",\"credit_limit\":\"0\",\"nationality\":null,\"occupation\":null,\"country_id\":null,\"currency_id\":\"1\",\"kra_pin\":\"b\",\"contact_person_name1\":null,\"contact_person_phone1\":null,\"contact_person_email1\":null,\"contact_person_name2\":null,\"contact_person_address1\":null,\"contact_person_phone2\":null,\"contact_person_email2\":null,\"contact_person_address2\":null,\"date_modified\":\"2022-12-02 11:16:28\",\"time_stamp\":\"2022-12-02 11:16:28\"}', '{\"entity_id\":\"12\",\"pin\":null,\"org_id\":\"1\",\"sub_department_id\":\"0\",\"activation_code\":null,\"entity_name\":\"Customer\",\"password\":\"$2y$10$HOTvvmbT5cHrF1J2m0pSMu\\/mtxaBqtSWQwV4Sijvht03Mzu7CXHe6\",\"email\":\"gg@gmail.com\",\"firstname\":\"sdgd\",\"company_name\":\"sdfgs\",\"secondname\":\"\",\"lastname\":\"\",\"phone\":\"3\",\"gender\":null,\"dob\":null,\"id_passport\":\"76766\",\"active\":\"1\",\"status_id\":null,\"system_role\":\"4\",\"super_user\":\"0\",\"profile_picture\":\"default.png\",\"entity_address\":null,\"loyalty_points\":\"0\",\"credit_limit\":\"0\",\"nationality\":null,\"occupation\":null,\"country_id\":null,\"currency_id\":\"1\",\"kra_pin\":\"b\",\"contact_person_name1\":null,\"contact_person_phone1\":null,\"contact_person_email1\":null,\"contact_person_name2\":null,\"contact_person_address1\":null,\"contact_person_phone2\":null,\"contact_person_email2\":null,\"contact_person_address2\":null,\"date_modified\":\"2022-12-02 11:16:28\",\"time_stamp\":\"2022-12-02 11:16:28\"}', '2022-12-02 08:16:52'),
(198, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '73', NULL, '2022-12-02 08:12:43', NULL, '{\"order\":{\"bill_no\":\"J02T72MBVX\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2023-01-07\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"250000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":250000,\"paid_status\":0,\"points\":2500,\"narrative\":\"cdsdasd\"},\"order_items\":[{\"order_id\":73,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"18\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"250000\",\"rate\":\"250000\",\"amount\":\"250000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J02T72MBVX\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2023-01-07\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"250000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":250000,\"paid_status\":0,\"points\":2500,\"narrative\":\"cdsdasd\"},\"order_items\":[{\"order_id\":73,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"18\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"250000\",\"rate\":\"250000\",\"amount\":\"250000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 08:21:43'),
(199, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '74', NULL, '2022-12-02 08:12:40', NULL, '{\"order\":{\"bill_no\":\"J02T73F47C\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"3\",\"date_due\":\"2023-01-05\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2023-01-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"250000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":250000,\"paid_status\":0,\"points\":2500,\"narrative\":\"xsxs\"},\"order_items\":[{\"order_id\":74,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"18\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"250000\",\"rate\":\"250000\",\"amount\":\"250000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"J02T73F47C\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"3\",\"date_due\":\"2023-01-05\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2023-01-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"250000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":250000,\"paid_status\":0,\"points\":2500,\"narrative\":\"xsxs\"},\"order_items\":[{\"order_id\":74,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"18\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"250000\",\"rate\":\"250000\",\"amount\":\"250000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 08:23:40'),
(200, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '75', NULL, '2022-12-02 08:12:22', NULL, '{\"order\":{\"bill_no\":\"Sem\\/74\\/02\\/\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-12-02\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2023-01-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"12000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":12000,\"paid_status\":0,\"points\":120,\"narrative\":\"jkjj\"},\"order_items\":[{\"order_id\":75,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"19\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"12000\",\"rate\":\"12000\",\"amount\":\"12000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"Sem\\/74\\/02\\/\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-12-02\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2023-01-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"12000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":12000,\"paid_status\":0,\"points\":120,\"narrative\":\"jkjj\"},\"order_items\":[{\"order_id\":75,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"19\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"12000\",\"rate\":\"12000\",\"amount\":\"12000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 08:47:22'),
(201, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '76', NULL, '2022-12-02 08:12:09', NULL, '{\"order\":{\"bill_no\":\"Sem\\/75\\/02\\/\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-25\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-02\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"12000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":12000,\"paid_status\":0,\"points\":120,\"narrative\":\"jjh\"},\"order_items\":[{\"order_id\":76,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"19\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"12000\",\"rate\":\"12000\",\"amount\":\"12000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"Sem\\/75\\/02\\/\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2022-12-25\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-02\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"12000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":12000,\"paid_status\":0,\"points\":120,\"narrative\":\"jjh\"},\"order_items\":[{\"order_id\":76,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"19\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"12000\",\"rate\":\"12000\",\"amount\":\"12000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 08:51:09'),
(202, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '77', NULL, '2022-12-02 08:12:24', NULL, '{\"order\":{\"bill_no\":\"Sem\\/76\\/02\\/2022\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-12-02\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-30\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"0.00\",\"change_return\":0,\"discount\":0,\"net_amount\":0,\"paid_status\":0,\"points\":0,\"narrative\":\"nmjnm\"},\"order_items\":[{\"order_id\":77,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"17\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"0\",\"rate\":\"0\",\"amount\":\"0\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"Sem\\/76\\/02\\/2022\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-12-02\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-11-30\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"0.00\",\"change_return\":0,\"discount\":0,\"net_amount\":0,\"paid_status\":0,\"points\":0,\"narrative\":\"nmjnm\"},\"order_items\":[{\"order_id\":77,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"17\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"0\",\"rate\":\"0\",\"amount\":\"0\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 08:55:24'),
(203, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '78', NULL, '2022-12-02 09:12:10', NULL, '{\"order\":{\"bill_no\":\"SEM\\/22\\/02\\/77\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2023-01-07\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2023-01-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"12000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":12000,\"paid_status\":0,\"points\":120,\"narrative\":\"ghghghgh\"},\"order_items\":[{\"order_id\":78,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"19\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"12000\",\"rate\":\"12000\",\"amount\":\"12000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"SEM\\/22\\/02\\/77\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"3\",\"date_due\":\"2023-01-07\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"3\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2023-01-07\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"12000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":12000,\"paid_status\":0,\"points\":120,\"narrative\":\"ghghghgh\"},\"order_items\":[{\"order_id\":78,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"19\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"12000\",\"rate\":\"12000\",\"amount\":\"12000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 09:00:10'),
(204, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'orders', 'george@gmail.com', '79', NULL, '2022-12-02 09:12:16', NULL, '{\"order\":{\"bill_no\":\"SEM\\/22\\/02\\/79\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-12-02\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-23\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"250000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":250000,\"paid_status\":0,\"points\":2500,\"narrative\":\"ghghgh\"},\"order_items\":[{\"order_id\":79,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"18\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"250000\",\"rate\":\"250000\",\"amount\":\"250000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"SEM\\/22\\/02\\/79\",\"shift_id\":\"10\",\"type\":\"Invoice\",\"customer_id\":\"2\",\"date_due\":\"2022-12-02\",\"org_id\":\"1\",\"entity_id\":\"1\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"2\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-23\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"250000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":250000,\"paid_status\":0,\"points\":2500,\"narrative\":\"ghghgh\"},\"order_items\":[{\"order_id\":79,\"store_id\":\"1\",\"transaction_type_id\":\"1\",\"item_id\":\"18\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"250000\",\"rate\":\"250000\",\"amount\":\"250000\",\"expiry_date\":null,\"entity_id\":\"1\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-02 09:02:16'),
(205, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-02 09:12:08', NULL, NULL, NULL, '2022-12-02 11:48:08'),
(206, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 04:12:10', NULL, NULL, NULL, '2022-12-09 06:34:10'),
(207, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 07:12:39', NULL, NULL, NULL, '2022-12-09 09:54:39'),
(208, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 08:12:36', NULL, NULL, NULL, '2022-12-09 10:01:36'),
(209, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 08:12:58', NULL, NULL, NULL, '2022-12-09 10:01:58'),
(210, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 08:12:50', NULL, NULL, NULL, '2022-12-09 10:02:50'),
(211, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 08:12:13', NULL, NULL, NULL, '2022-12-09 10:15:13'),
(212, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-09 08:12:53', NULL, NULL, NULL, '2022-12-09 10:16:53'),
(213, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', '', '', NULL, NULL, '2022-12-12 11:12:53', NULL, NULL, NULL, '2022-12-12 13:08:53');
INSERT INTO `sys_logs` (`sys_log_id`, `event_name`, `computer`, `operator`, `source`, `username`, `source_id`, `execution_id`, `start_time`, `end_time`, `task`, `narrative`, `time_stamp`) VALUES
(214, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '81', NULL, '2022-12-12 13:12:01', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/79\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":null,\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"Repair\"},\"order_items\":[{\"order_id\":81,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/79\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":null,\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"Repair\"},\"order_items\":[{\"order_id\":81,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-12 13:46:01'),
(215, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '82', NULL, '2022-12-12 13:12:42', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/81\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":null,\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"repair\"},\"order_items\":[{\"order_id\":82,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/81\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":null,\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"repair\"},\"order_items\":[{\"order_id\":82,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-12 13:46:42'),
(216, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '83', NULL, '2022-12-12 13:12:41', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/82\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"repair\"},\"order_items\":[{\"order_id\":83,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/82\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"repair\"},\"order_items\":[{\"order_id\":83,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":\"0\"}]}', '2022-12-12 13:50:41'),
(217, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '84', NULL, '2022-12-12 13:12:33', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/83\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2022-12-31\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"sa\"},\"order_items\":[{\"order_id\":84,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/83\",\"shift_id\":\"10\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2022-12-31\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":\"1\",\"customer_supplier_id\":\"14\",\"eating_table_id\":null,\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":null,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"sa\"},\"order_items\":[{\"order_id\":84,\"store_id\":null,\"transaction_type_id\":\"1\",\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-12-12 13:57:33'),
(218, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '86', NULL, '2022-12-12 14:12:07', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/85\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":1,\"customer_supplier_id\":\"14\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":1,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"ASS\"},\"order_items\":[{\"order_id\":86,\"store_id\":null,\"transaction_type_id\":null,\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/85\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":1,\"customer_supplier_id\":\"14\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":null,\"date_time\":\"2022-12-12\",\"payment_mode_id\":1,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"ASS\"},\"order_items\":[{\"order_id\":86,\"store_id\":null,\"transaction_type_id\":null,\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-12-12 14:06:07'),
(219, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '87', NULL, '2022-12-12 14:12:43', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/86\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":1,\"customer_supplier_id\":\"14\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":1,\"date_time\":\"2022-12-12\",\"payment_mode_id\":1,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"ASS\"},\"order_items\":[{\"order_id\":87,\"store_id\":null,\"transaction_type_id\":null,\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/86\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":1,\"customer_supplier_id\":\"14\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":1,\"date_time\":\"2022-12-12\",\"payment_mode_id\":1,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"ASS\"},\"order_items\":[{\"order_id\":87,\"store_id\":null,\"transaction_type_id\":null,\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-12-12 14:06:43'),
(220, 'add_sale_order', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '13', 'orders', 't1@gmail.com', '88', NULL, '2022-12-12 14:12:19', NULL, '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/87\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":1,\"customer_supplier_id\":\"14\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":1,\"date_time\":\"2022-12-12\",\"payment_mode_id\":1,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"ASS\"},\"order_items\":[{\"order_id\":88,\"store_id\":null,\"transaction_type_id\":null,\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '{\"order\":{\"bill_no\":\"t1@\\/22\\/12\\/87\",\"type\":\"Quote\",\"customer_id\":\"14\",\"date_due\":\"2023-01-07\",\"org_id\":\"9\",\"entity_id\":\"13\",\"transaction_type_id\":1,\"customer_supplier_id\":\"14\",\"tax_charge\":\"0.00\",\"service_charge\":0,\"reference\":1,\"date_time\":\"2022-12-12\",\"payment_mode_id\":1,\"paid_amount\":0,\"paying_balance\":\"10000.00\",\"change_return\":0,\"discount\":0,\"net_amount\":10000,\"paid_status\":0,\"points\":100,\"narrative\":\"ASS\"},\"order_items\":[{\"order_id\":88,\"store_id\":null,\"transaction_type_id\":null,\"item_id\":\"21\",\"qty\":\"1\",\"tax_id\":\"0\",\"tax_rate\":\"0.00\",\"buying_price\":\"10000\",\"rate\":\"10000\",\"amount\":\"10000\",\"expiry_date\":null,\"entity_id\":\"13\",\"batch_codes\":null,\"discount\":0,\"discount_percentage\":0}]}', '2022-12-12 14:07:19'),
(221, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-12 12:12:33', NULL, NULL, NULL, '2022-12-12 14:53:33'),
(222, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-13 05:12:18', NULL, NULL, NULL, '2022-12-13 07:46:18'),
(223, 'edit_item', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', 'items', 'george@gmail.com', '17', NULL, '2022-12-13 07:12:45', NULL, '{\"buying_price\":\"100000.00\",\"marked_price\":\"\",\"selling_price\":\"\"}', '{\"item_name\":\"project management system\",\"org_id\":\"1\",\"supplier_id\":null,\"manufacturer\":null,\"purchase_date\":null,\"category_id\":null,\"unit_id\":\"\",\"brand_id\":\"\",\"brand_model_id\":\"\",\"attribute_id\":\"null\",\"tax_type_id\":\"2\",\"buying_price\":\"100000.00\",\"marked_price\":\"\",\"selling_price\":\"\",\"color_id\":\"\",\"barcode\":\"\",\"serial_number\":\"\",\"for_sale\":\"\",\"for_purchase\":\"\",\"for_bar\":\"\",\"narrative\":\"\",\"availability\":\"\",\"available_qty\":\"\",\"reorder_level\":\"\",\"active\":\"1\"}', '2022-12-13 07:57:45'),
<<<<<<<< HEAD:database/invoice.sql
(0, 'login', '{\"hostname\" : \"rs2.noc254.com\" , \"os\" : \"Linux rs2.noc254.com 3.10.0-962.3.2.lve1.5.66.el7.x86_64 #1 SMP Mon Feb 7 15:53:01 UTC 2022 x86_64\" }', '13', '', '', NULL, NULL, '2022-12-14 08:12:31', NULL, NULL, NULL, '2022-12-14 11:15:31'),
(0, 'login', '{\"hostname\" : \"rs2.noc254.com\" , \"os\" : \"Linux rs2.noc254.com 3.10.0-962.3.2.lve1.5.66.el7.x86_64 #1 SMP Mon Feb 7 15:53:01 UTC 2022 x86_64\" }', '13', '', '', NULL, NULL, '2022-12-14 08:12:58', NULL, NULL, NULL, '2022-12-14 11:38:58'),
(0, 'login', '{\"hostname\" : \"rs2.noc254.com\" , \"os\" : \"Linux rs2.noc254.com 3.10.0-962.3.2.lve1.5.66.el7.x86_64 #1 SMP Mon Feb 7 15:53:01 UTC 2022 x86_64\" }', '0', '', '', NULL, NULL, '2023-01-10 15:01:41', NULL, NULL, NULL, '2023-01-10 18:24:41'),
(0, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '0', '', '', NULL, NULL, '2023-01-24 05:01:46', NULL, NULL, NULL, '2023-01-24 07:53:46'),
(0, 'delete_user', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '0', 'entitys', 'tesd@gmail.com', '18', NULL, '2023-01-24 05:01:55', NULL, '{\"entity_id\":\"18\",\"pin\":null,\"org_id\":\"0\",\"sub_department_id\":\"0\",\"activation_code\":null,\"entity_name\":\"Customer\",\"password\":\"$2y$10$BocGulnuNy0ug6XYpnoEoOskCca8JC99J5aAPz1mvRvNn3UrO3D4i\",\"email\":\"yht@df.vom\",\"firstname\":\"wrwr\",\"company_name\":\"werwr\",\"secondname\":\"\",\"lastname\":\"\",\"phone\":\"769876\",\"gender\":null,\"dob\":null,\"id_passport\":\"67896\",\"active\":\"1\",\"status_id\":null,\"system_role\":\"4\",\"super_user\":\"0\",\"profile_picture\":\"default.png\",\"entity_address\":null,\"loyalty_points\":\"0\",\"credit_limit\":\"0\",\"nationality\":null,\"occupation\":null,\"country_id\":null,\"currency_id\":\"1\",\"kra_pin\":\"iy\",\"contact_person_name1\":null,\"contact_person_phone1\":null,\"contact_person_email1\":null,\"contact_person_name2\":null,\"contact_person_address1\":null,\"contact_person_phone2\":null,\"contact_person_email2\":null,\"contact_person_address2\":null,\"date_modified\":\"2023-01-24 10:56:30\",\"time_stamp\":\"2023-01-24 10:56:30\"}', '{\"entity_id\":\"18\",\"pin\":null,\"org_id\":\"0\",\"sub_department_id\":\"0\",\"activation_code\":null,\"entity_name\":\"Customer\",\"password\":\"$2y$10$BocGulnuNy0ug6XYpnoEoOskCca8JC99J5aAPz1mvRvNn3UrO3D4i\",\"email\":\"yht@df.vom\",\"firstname\":\"wrwr\",\"company_name\":\"werwr\",\"secondname\":\"\",\"lastname\":\"\",\"phone\":\"769876\",\"gender\":null,\"dob\":null,\"id_passport\":\"67896\",\"active\":\"1\",\"status_id\":null,\"system_role\":\"4\",\"super_user\":\"0\",\"profile_picture\":\"default.png\",\"entity_address\":null,\"loyalty_points\":\"0\",\"credit_limit\":\"0\",\"nationality\":null,\"occupation\":null,\"country_id\":null,\"currency_id\":\"1\",\"kra_pin\":\"iy\",\"contact_person_name1\":null,\"contact_person_phone1\":null,\"contact_person_email1\":null,\"contact_person_name2\":null,\"contact_person_address1\":null,\"contact_person_phone2\":null,\"contact_person_email2\":null,\"contact_person_address2\":null,\"date_modified\":\"2023-01-24 10:56:30\",\"time_stamp\":\"2023-01-24 10:56:30\"}', '2023-01-24 07:59:55'),
(0, 'login', '{\"hostname\" : \"DESKTOP-L6ENQS7\" , \"os\" : \"Windows NT DESKTOP-L6ENQS7 10.0 build 19044 (Windows 10) AMD64\" }', '29', '', '', NULL, NULL, '2023-01-24 06:01:24', NULL, NULL, NULL, '2023-01-24 08:03:24');
========
(224, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-15 08:12:54', NULL, NULL, NULL, '2022-12-15 10:03:54'),
(225, 'login', '{\"hostname\" : \"KINARA\" , \"os\" : \"Windows NT KINARA 10.0 build 19044 (Windows 10) AMD64\" }', '1', '', '', NULL, NULL, '2022-12-16 08:12:10', NULL, NULL, NULL, '2022-12-16 10:25:10');
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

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
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `sys_modules`
--

INSERT INTO `sys_modules` (`id`, `mod_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 'rooms', 1, NULL, '2022-10-05 09:22:35', '2022-05-28 04:01:19'),
(2, 'accounting', 1, NULL, '2022-10-05 09:22:35', '2022-05-28 04:01:19'),
(3, 'payroll', 0, NULL, '2022-10-05 09:22:35', '2022-05-28 04:01:19'),
(4, 'NGO mode', 0, NULL, '2022-10-05 09:22:35', '2022-08-16 21:11:41'),
(5, 'Documents', 0, NULL, '2022-10-05 09:22:35', '2022-08-18 06:37:32'),
(6, 'Shift', 1, NULL, '2022-10-05 09:22:35', '2022-09-18 07:56:48');

-- --------------------------------------------------------

--
-- Table structure for table `tax_types`
--

CREATE TABLE `tax_types` (
  `tax_type_id` int(11) NOT NULL,
  `tax_type_name` varchar(100) NOT NULL,
  `tax_rate` decimal(5,2) DEFAULT NULL,
  `narrative` varchar(256) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tax_types`
--

INSERT INTO `tax_types` (`tax_type_id`, `tax_type_name`, `tax_rate`, `narrative`, `active`, `date_modified`, `time_stamp`) VALUES
(1, 'VAT', '16.00', 'Value Added Tax', 1, '2022-10-05 09:22:35', '2019-11-20 10:06:48'),
(2, 'Exempted', '0.00', '', 1, '2022-10-05 09:22:35', '2019-11-24 13:06:53');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tlj`
--

INSERT INTO `tlj` (`id`, `column_one`, `column_two`, `column_three`, `column_four`, `column_five`, `column_six`, `column_seven`, `date_modified`, `time_stamp`) VALUES
(1, '$2y$10$UwEEee4gn.CtIJ591EcueeHZO/yzmK1Vxu8E6v4b8jVvEzNrxZ5X.', '$2y$10$y1aQareD1HUi7HAC3yPzqOXEdKr4SYbvpNh4ohxdRUABYttVU6zgC', '$2y$10$y2NkUp0IFd0Ry7Um2z8oluiemrWJOoGs6vahWmuZKqLzkbC8UKlJS', '$2y$10$ejn8rcZWai9chFr5puFQmu5c.H3bKE6ICyooJtesvAqsPLvaJAXb2', '', '2023-06-18', 366, '2022-10-05 09:22:36', '2020-11-18 11:19:24');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `transaction_types`
--

INSERT INTO `transaction_types` (`transaction_type_id`, `org_id`, `transaction_type_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 1, 'Cash Sale', 1, NULL, '2022-10-05 09:22:36', '2020-04-11 21:50:32'),
(2, 1, 'Cash Purchase', 1, NULL, '2022-10-05 09:22:36', '2020-04-11 21:50:32'),
(3, 1, 'Credit  Sale', 1, NULL, '2022-10-05 09:22:36', '2020-04-11 21:50:32'),
(4, 1, 'Credit Purchase', 1, NULL, '2022-10-05 09:22:36', '2020-04-11 21:50:32'),
(5, 1, 'Cash Room Booking', 1, NULL, '2022-10-05 09:22:36', '2020-08-26 12:12:51'),
(6, 1, 'Credit Room Booking', 1, NULL, '2022-10-05 09:22:36', '2022-05-28 14:14:45'),
(7, 1, 'Voided Sale', 1, NULL, '2022-10-05 09:22:36', '2022-06-17 12:16:13'),
(8, 1, 'Complementary Order', 1, NULL, '2022-10-05 09:22:36', '2022-06-21 11:32:49'),
(9, 1, 'LPO', 1, 'Local Purchase Order', '2022-10-05 09:22:36', '2022-07-24 08:49:10'),
(10, 1, 'Quote', 1, NULL, '2022-10-05 09:22:36', '2022-07-29 03:43:20');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `unit_id` int(11) NOT NULL,
  `unit_name` varchar(100) NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(256) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`unit_id`, `unit_name`, `active`, `narrative`, `date_modified`, `time_stamp`) VALUES
(1, 'Kgs', 1, NULL, '2022-10-05 09:22:36', '2022-07-29 02:59:51'),
(2, 'Pcs', 1, '', '2022-10-05 09:22:36', '2022-08-03 05:40:50'),
(3, 'Cans', 1, '', '2022-10-05 09:22:36', '2022-09-21 08:15:11'),
(4, 'Bottles', 1, '', '2022-10-05 09:22:36', '2022-09-21 08:15:18'),
(5, 'Lts', 1, '', '2022-10-05 09:22:36', '2022-09-21 08:15:28'),
(6, 'Cups', 1, '', '2022-10-05 09:22:36', '2022-09-28 14:19:50'),
(7, 'Plates', 1, '', '2022-10-05 09:22:36', '2022-09-28 14:19:58');

-- --------------------------------------------------------

--
-- Table structure for table `user_group`
--

CREATE TABLE `user_group` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_group`
--

INSERT INTO `user_group` (`id`, `user_id`, `group_id`) VALUES
(1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `registration_number` varchar(10) NOT NULL,
  `engine_number` varchar(100) DEFAULT NULL,
  `engine_type` varchar(50) DEFAULT NULL,
  `seats` int(11) DEFAULT NULL,
  `transmission_type` varchar(50) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `narrative` varchar(200) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `registration_number`, `engine_number`, `engine_type`, `seats`, `transmission_type`, `active`, `narrative`, `time_stamp`, `date_modified`) VALUES
(1, 'KCX 133A', '42657/SHD2/1', 'VVTI', 3, 'Manual', 1, 'Another test', '2022-10-05 09:22:36', '2022-07-20 03:27:13'),
(2, 'KAK 342B', 'SJ/D7QJS/23', 'Diesel', 3, 'Manual', 1, 'NA', '2022-10-05 09:22:36', '2022-07-20 03:35:25');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `work_shifts`
--

CREATE TABLE `work_shifts` (
  `id` int(11) NOT NULL,
  `from_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `to_time` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `active` int(11) NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `closed_by` int(11) DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `work_shifts`
--

INSERT INTO `work_shifts` (`id`, `from_time`, `to_time`, `active`, `created_by`, `closed_by`, `date_modified`, `time_stamp`) VALUES
(1, '2022-06-22 18:16:23', '2022-07-21 16:56:46', 0, 79, 2, '2022-10-05 09:22:37', '2022-06-22 18:16:23'),
(2, '2022-06-22 18:20:41', '2022-07-21 16:56:46', 0, 79, 2, '2022-10-05 09:22:37', '2022-06-22 18:20:41'),
(3, '2022-06-22 18:33:23', '2022-07-21 16:56:46', 0, 2, 2, '2022-10-05 09:22:37', '2022-06-22 18:33:23'),
(4, '2022-06-22 18:41:33', '2022-07-21 16:56:46', 0, 2, 2, '2022-10-05 09:22:37', '2022-06-22 18:41:33'),
(5, '2022-06-27 12:11:48', '2022-07-21 16:56:46', 0, 80, 2, '2022-10-05 09:22:37', '2022-06-27 12:11:48'),
(6, '2022-06-28 08:15:15', '2022-07-21 16:56:46', 0, 79, 2, '2022-10-05 09:22:37', '2022-06-28 08:15:15'),
(7, '2022-06-29 07:22:19', '2022-07-21 16:56:46', 0, 79, 2, '2022-10-05 09:22:37', '2022-06-29 07:22:19'),
(8, '2022-06-29 23:40:36', '2022-07-21 16:56:46', 0, 79, 2, '2022-10-05 09:22:37', '2022-06-29 23:40:36'),
(9, '2022-06-30 23:30:37', '2022-07-21 16:56:46', 0, 84, 2, '2022-10-05 09:22:37', '2022-06-30 23:30:37'),
(10, '2022-07-21 16:56:46', '0000-00-00 00:00:00', 1, 2, NULL, '2022-10-05 09:22:37', '2022-07-21 16:56:46');

-- --------------------------------------------------------

--
-- Table structure for table `year_months`
--

CREATE TABLE `year_months` (
  `year_month_id` int(11) NOT NULL,
  `month_name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `year_months`
--

INSERT INTO `year_months` (`year_month_id`, `month_name`) VALUES
(1, 'JANUARY'),
(2, 'FEBRUARY'),
(3, 'MARCH'),
(4, 'APRIL'),
(5, 'MAY'),
(6, 'JUNE'),
(7, 'JULY'),
(8, 'AUGUST'),
(9, 'SEPTEMBER'),
(10, 'OCTOBER'),
(11, 'NOVEMBER'),
(12, 'DECEMBER');

-- --------------------------------------------------------

--
-- Structure for view `vw_accounts`
--
DROP TABLE IF EXISTS `vw_accounts`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_accounts`  AS SELECT `a`.`account_id` AS `account_id`, `a`.`org_id` AS `org_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`account_code` AS `account_code`, `a`.`account_name` AS `account_name`, `a`.`opening_balance` AS `opening_balance`, `a`.`is_votehead` AS `is_votehead`, `a`.`is_studentaccount` AS `is_studentaccount`, `a`.`is_key` AS `is_key`, `a`.`student_id` AS `student_id`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`active` AS `active`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`subaccount_type_code` AS `subaccount_type_code`, `b`.`is_paymentmode` AS `is_paymentmode`, `c`.`account_type_name` AS `account_type_name`, `c`.`account_type_code` AS `account_type_code`, `d`.`firstname` AS `firstname`, `d`.`secondname` AS `secondname`, `d`.`lastname` AS `lastname`, `d`.`email` AS `email`, `d`.`phone` AS `phone` FROM (((`accounts` `a` left join `subaccount_types` `b` on(`a`.`subaccount_type_id` = `b`.`subaccount_type_id`)) join `account_types` `c` on(`a`.`account_type_id` = `c`.`account_type_id`)) left join `entitys` `d` on(`a`.`created_by` = `d`.`entity_id`))  ;

<<<<<<<< HEAD:database/invoice.sql
========
-- --------------------------------------------------------

--
-- Structure for view `vw_balances`
--
DROP TABLE IF EXISTS `vw_balances`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_balances`  AS SELECT `a`.`voucher_id` AS `voucher_id`, `a`.`org_id` AS `org_id`, `a`.`account_id` AS `account_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`fiscal_year_id` AS `fiscal_year_id`, `a`.`term_id` AS `term_id`, `a`.`student_id` AS `student_id`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`account_code` AS `account_code`, `a`.`voucher_code` AS `voucher_code`, `a`.`reference` AS `reference`, `a`.`voucher_amount` AS `voucher_amount`, `a`.`voucher_type` AS `voucher_type`, `a`.`opening_closing_balance` AS `opening_closing_balance`, `a`.`transaction_date` AS `transaction_date`, `a`.`is_duplicate` AS `is_duplicate`, `a`.`is_ignore` AS `is_ignore`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`approved_by` AS `approved_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`account_name` AS `account_name`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`is_studentaccount` AS `is_studentaccount` FROM (`vouchers` `a` join `vw_accounts` `b` on(`a`.`account_id` = `b`.`account_id`)) WHERE `b`.`is_studentaccount` = 1111  ;

-- --------------------------------------------------------

--
-- Structure for view `vw_general_ledger`
--
DROP TABLE IF EXISTS `vw_general_ledger`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_general_ledger`  AS SELECT `a`.`voucher_id` AS `voucher_id`, `a`.`org_id` AS `org_id`, `a`.`term_id` AS `term_id`, `a`.`shift_id` AS `shift_id`, `a`.`account_id` AS `account_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`fiscal_year_id` AS `fiscal_year_id`, `a`.`customer_supplier_id` AS `customer_supplier_id`, `a`.`student_id` AS `student_id`, `a`.`is_paid` AS `is_paid`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`account_code` AS `account_code`, `a`.`voucher_code` AS `voucher_code`, `a`.`voucher_amount` AS `voucher_amount`, `a`.`voucher_balance` AS `voucher_balance`, `a`.`voucher_type` AS `voucher_type`, `a`.`voucher_category` AS `voucher_category`, `a`.`opening_closing_balance` AS `opening_closing_balance`, `a`.`transaction_date` AS `transaction_date`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`approved_by` AS `approved_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`subaccount_type_code` AS `subaccount_type_code`, `b`.`is_paymentmode` AS `is_paymentmode`, `c`.`account_type_name` AS `account_type_name`, `c`.`account_type_code` AS `account_type_code`, `d`.`account_name` AS `account_name`, `d`.`is_studentaccount` AS `is_studentaccount`, `e`.`firstname` AS `firstname`, `e`.`secondname` AS `secondname`, `e`.`lastname` AS `lastname`, `e`.`email` AS `email`, `e`.`phone` AS `phone` FROM ((((`vouchers` `a` left join `subaccount_types` `b` on(`a`.`subaccount_type_id` = `b`.`subaccount_type_id`)) join `account_types` `c` on(`a`.`account_type_id` = `c`.`account_type_id`)) join `accounts` `d` on(`a`.`account_id` = `d`.`account_id`)) left join `entitys` `e` on(`a`.`created_by` = `e`.`entity_id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `vw_my_close_day`
--
DROP TABLE IF EXISTS `vw_my_close_day`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_my_close_day`  AS SELECT `order_items`.`order_item_id` AS `order_item_id`, `order_items`.`order_id` AS `order_id`, `order_items`.`item_id` AS `item_id`, `order_items`.`qty` AS `qty`, `order_items`.`tax_id` AS `tax_id`, `order_items`.`rate` AS `rate`, `order_items`.`amount` AS `amount`, `items`.`item_name` AS `item_name`, `items`.`marked_price` AS `marked_price`, `items`.`imei_one` AS `imei_one`, `items`.`imei_two` AS `imei_two`, `items`.`color_id` AS `color_id`, `items`.`capacity` AS `capacity`, `items`.`brand_id` AS `brand_id`, `items`.`brand_model_id` AS `brand_model_id`, `brands`.`brand_name` AS `brand_name`, `colors`.`color_name` AS `color_name`, `brand_models`.`model_name` AS `model_name`, `orders`.`org_id` AS `org_id`, `orders`.`transaction_type_id` AS `transaction_type_id`, `orders`.`entity_id` AS `entity_id`, `orders`.`customer_supplier_id` AS `customer_supplier_id`, `orders`.`payment_mode_id` AS `payment_mode_id`, `orders`.`bill_no` AS `bill_no`, `orders`.`date_time` AS `date_time`, `orders`.`tax_charge` AS `tax_charge`, `orders`.`net_amount` AS `net_amount`, `orders`.`discount` AS `discount`, `orders`.`paid_status` AS `paid_status`, `orders`.`paying_balance` AS `paying_balance`, `orders`.`change_return` AS `change_return`, `orders`.`date_modified` AS `date_modified`, `orders`.`time_stamp` AS `time_stamp`, `transaction_types`.`transaction_type_name` AS `transaction_type_name`, concat(ifnull(`entitys`.`firstname`,''),' ',ifnull(`entitys`.`secondname`,''),' ',ifnull(`entitys`.`lastname`,'')) AS `customer_name`, `payment_modes`.`payment_mode_name` AS `payment_mode_name` FROM ((((((((`order_items` join `items` on(`items`.`item_id` = `order_items`.`item_id`)) left join `brands` on(`brands`.`brand_id` = `items`.`brand_id`)) left join `colors` on(`colors`.`color_id` = `items`.`color_id`)) left join `brand_models` on(`brand_models`.`brand_model_id` = `items`.`brand_model_id`)) join `orders` on(`orders`.`order_id` = `order_items`.`order_id`)) left join `transaction_types` on(`transaction_types`.`transaction_type_id` = `orders`.`transaction_type_id`)) left join `entitys` on(`entitys`.`entity_id` = `orders`.`customer_supplier_id`)) left join `payment_modes` on(`payment_modes`.`payment_mode_id` = `orders`.`payment_mode_id`))  ;

>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
--
-- Indexes for dumped tables
--

--
-- Indexes for table `entitys`
--
ALTER TABLE `entitys`
<<<<<<<< HEAD:database/invoice.sql
  ADD PRIMARY KEY (`entity_id`);
========
  ADD PRIMARY KEY (`entity_id`),
  ADD UNIQUE KEY `pin` (`pin`),
  ADD KEY `FK_entitys_sub_department` (`sub_department_id`),
  ADD KEY `FK_entitys_orgs` (`org_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`expense_id`);

--
-- Indexes for table `expense_types`
--
ALTER TABLE `expense_types`
  ADD PRIMARY KEY (`expense_type_id`);

--
-- Indexes for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  ADD PRIMARY KEY (`fiscal_year_id`);

--
-- Indexes for table `incomes`
--
ALTER TABLE `incomes`
  ADD PRIMARY KEY (`income_id`);

--
-- Indexes for table `income_payments`
--
ALTER TABLE `income_payments`
  ADD PRIMARY KEY (`income_payment_id`);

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
-- Indexes for table `items_import`
--
ALTER TABLE `items_import`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items_store`
--
ALTER TABLE `items_store`
  ADD PRIMARY KEY (`item_store_id`),
  ADD UNIQUE KEY `uq_store_item` (`store_id`,`item_id`);

--
-- Indexes for table `items_three`
--
ALTER TABLE `items_three`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `items_two`
--
ALTER TABLE `items_two`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `item_batches`
--
ALTER TABLE `item_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_ledger`
--
ALTER TABLE `item_ledger`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_recipe_items`
--
ALTER TABLE `item_recipe_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_requests`
--
ALTER TABLE `item_requests`
  ADD PRIMARY KEY (`item_request_id`);

--
-- Indexes for table `item_returned`
--
ALTER TABLE `item_returned`
  ADD PRIMARY KEY (`item_return_id`);

--
-- Indexes for table `item_single`
--
ALTER TABLE `item_single`
  ADD PRIMARY KEY (`item_single_id`);

--
-- Indexes for table `item_status`
--
ALTER TABLE `item_status`
  ADD PRIMARY KEY (`item_status_id`);

--
-- Indexes for table `item_wastes`
--
ALTER TABLE `item_wastes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan_types`
--
ALTER TABLE `loan_types`
  ADD PRIMARY KEY (`loan_type_id`);

--
-- Indexes for table `movement_records`
--
ALTER TABLE `movement_records`
  ADD PRIMARY KEY (`movement_record_id`),
  ADD KEY `FK_movement_records_orgs` (`org_id`),
  ADD KEY `FK_movement_records_entitys` (`entity_id`);

--
-- Indexes for table `mpesa_callbacks`
--
ALTER TABLE `mpesa_callbacks`
  ADD PRIMARY KEY (`mpesa_callback_id`);
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

--
-- Indexes for table `mpesa_payments`
--
ALTER TABLE `mpesa_payments`
  ADD PRIMARY KEY (`mpesa_payment_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `orgs`
--
ALTER TABLE `orgs`
  ADD PRIMARY KEY (`org_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

--
<<<<<<<< HEAD:database/invoice.sql
========
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `rooms_booked`
--
ALTER TABLE `rooms_booked`
  ADD PRIMARY KEY (`booked_room_id`);

--
-- Indexes for table `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`room_type_id`);

--
-- Indexes for table `sms`
--
ALTER TABLE `sms`
  ADD PRIMARY KEY (`sms_id`);

--
-- Indexes for table `sms_credit`
--
ALTER TABLE `sms_credit`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_in`
--
ALTER TABLE `sms_in`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sms_templates`
--
ALTER TABLE `sms_templates`
  ADD PRIMARY KEY (`template_id`);

--
-- Indexes for table `stations`
--
ALTER TABLE `stations`
  ADD PRIMARY KEY (`station_id`),
  ADD KEY `FK_stations_org_id` (`org_id`),
  ADD KEY `p_phone` (`primary_phone`),
  ADD KEY `p_email` (`primary_email`),
  ADD KEY `p_lat` (`latitude`),
  ADD KEY `p_long` (`longitude`),
  ADD KEY `FK_stations_cat` (`category_id`);

--
-- Indexes for table `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`status_id`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `stock_lines`
--
ALTER TABLE `stock_lines`
  ADD PRIMARY KEY (`stock_line_id`),
  ADD UNIQUE KEY `uq_stock_line` (`stock_id`,`item_id`);

--
-- Indexes for table `stock_movement`
--
ALTER TABLE `stock_movement`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subaccount_types`
--
ALTER TABLE `subaccount_types`
  ADD PRIMARY KEY (`subaccount_type_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_departments`
--
ALTER TABLE `sub_departments`
  ADD PRIMARY KEY (`sub_department_id`),
  ADD KEY `FK_sub_departments_org_id` (`org_id`),
  ADD KEY `FK_sub_departments_department_id` (`department_id`);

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
-- Indexes for table `sys_modules`
--
ALTER TABLE `sys_modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tax_types`
--
ALTER TABLE `tax_types`
  ADD PRIMARY KEY (`tax_type_id`),
  ADD UNIQUE KEY `tax_type_name` (`tax_type_name`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`);

--
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entitys`
--
ALTER TABLE `entitys`
<<<<<<<< HEAD:database/invoice.sql
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
========
  MODIFY `entity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_types`
--
ALTER TABLE `expense_types`
  MODIFY `expense_type_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  MODIFY `fiscal_year_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `incomes`
--
ALTER TABLE `incomes`
  MODIFY `income_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `income_payments`
--
ALTER TABLE `income_payments`
  MODIFY `income_payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice_templates`
--
ALTER TABLE `invoice_templates`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `items_import`
--
ALTER TABLE `items_import`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items_store`
--
ALTER TABLE `items_store`
  MODIFY `item_store_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `items_three`
--
ALTER TABLE `items_three`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items_two`
--
ALTER TABLE `items_two`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1063;

--
-- AUTO_INCREMENT for table `item_batches`
--
ALTER TABLE `item_batches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_ledger`
--
ALTER TABLE `item_ledger`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `item_recipe_items`
--
ALTER TABLE `item_recipe_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_requests`
--
ALTER TABLE `item_requests`
  MODIFY `item_request_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_returned`
--
ALTER TABLE `item_returned`
  MODIFY `item_return_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_single`
--
ALTER TABLE `item_single`
  MODIFY `item_single_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `item_status`
--
ALTER TABLE `item_status`
  MODIFY `item_status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `item_wastes`
--
ALTER TABLE `item_wastes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `loan_types`
--
ALTER TABLE `loan_types`
  MODIFY `loan_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `movement_records`
--
ALTER TABLE `movement_records`
  MODIFY `movement_record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `mpesa_callbacks`
--
ALTER TABLE `mpesa_callbacks`
  MODIFY `mpesa_callback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

--
-- AUTO_INCREMENT for table `mpesa_payments`
--
ALTER TABLE `mpesa_payments`
<<<<<<<< HEAD:database/invoice.sql
  MODIFY `mpesa_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
========
  MODIFY `mpesa_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
<<<<<<<< HEAD:database/invoice.sql
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;
========
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `order_payments`
--
ALTER TABLE `order_payments`
  MODIFY `order_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `order_print_items`
--
ALTER TABLE `order_print_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `order_purchases`
--
ALTER TABLE `order_purchases`
  MODIFY `order_purchase_id` int(11) NOT NULL AUTO_INCREMENT;
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql

--
-- AUTO_INCREMENT for table `orgs`
--
ALTER TABLE `orgs`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `subscriptions`
--
<<<<<<<< HEAD:database/invoice.sql
ALTER TABLE `subscriptions`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
========
ALTER TABLE `package_types`
  MODIFY `package_type_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_modes`
--
ALTER TABLE `payment_modes`
  MODIFY `payment_mode_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `petty_cash`
--
ALTER TABLE `petty_cash`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `rooms_booked`
--
ALTER TABLE `rooms_booked`
  MODIFY `booked_room_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `room_types`
--
ALTER TABLE `room_types`
  MODIFY `room_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sms`
--
ALTER TABLE `sms`
  MODIFY `sms_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `sms_credit`
--
ALTER TABLE `sms_credit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sms_in`
--
ALTER TABLE `sms_in`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sms_templates`
--
ALTER TABLE `sms_templates`
  MODIFY `template_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `stations`
--
ALTER TABLE `stations`
  MODIFY `station_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `status`
--
ALTER TABLE `status`
  MODIFY `status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `stock_lines`
--
ALTER TABLE `stock_lines`
  MODIFY `stock_line_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=304;

--
-- AUTO_INCREMENT for table `stock_movement`
--
ALTER TABLE `stock_movement`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `subaccount_types`
--
ALTER TABLE `subaccount_types`
  MODIFY `subaccount_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sub_departments`
--
ALTER TABLE `sub_departments`
  MODIFY `sub_department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `support`
--
ALTER TABLE `support`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sys_emailed`
--
ALTER TABLE `sys_emailed`
  MODIFY `sys_emailed_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sys_emails`
--
ALTER TABLE `sys_emails`
  MODIFY `sys_email_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sys_logs`
--
ALTER TABLE `sys_logs`
  MODIFY `sys_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;

--
-- AUTO_INCREMENT for table `sys_modules`
--
ALTER TABLE `sys_modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tax_types`
--
ALTER TABLE `tax_types`
  MODIFY `tax_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
>>>>>>>> 6f2c16559857731bac6f0e5880cb4242136e423c:database/invoice_system (2).sql
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
