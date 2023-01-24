SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

--
-- Dumping data for table `entitys`
--

INSERT INTO `entitys` (`entity_id`, `pin`, `org_id`, `sub_department_id`, `activation_code`, `entity_name`, `password`, `email`, `firstname`, `company_name`, `secondname`, `lastname`, `phone`, `gender`, `dob`, `id_passport`, `active`, `status_id`, `system_role`, `super_user`, `profile_picture`, `entity_address`, `loyalty_points`, `credit_limit`, `nationality`, `occupation`, `country_id`, `currency_id`, `kra_pin`, `contact_person_name1`, `contact_person_phone1`, `contact_person_email1`, `contact_person_name2`, `contact_person_address1`, `contact_person_phone2`, `contact_person_email2`, `contact_person_address2`, `date_modified`, `time_stamp`) VALUES
(1, NULL, 1, 0, NULL, 'User', '$2y$10$qykTq7A2tAfJDNcxkikfFuL8OgmImBsS2mFG658mvD9Rv5N9evXnS', 'george@gmail.com', 'George', NULL, 'Muema', 'Kyenze', '4645645745', 'M', '2022-12-27', '1234', 1, 1, 1, 1, 'default.png', '124dwsqa', 0, NULL, NULL, NULL, 119, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-15 10:03:41', '2022-11-23 11:36:33'),
(2, NULL, 1, 0, NULL, 'Customer', '$2y$10$sNPkDgtkvvmen2sE1oOZh.p.RTnnkmH6KQeveUN99MGiL3tILndwK', 'yusu@gmail.com', 'Yusuf', 'Eldas College', 'Mohammed', '', '007657345745', NULL, NULL, '24252', 1, NULL, 4, 0, 'default.png', NULL, 6120, 0, NULL, NULL, NULL, 1, '25252', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-02 09:02:16', '2022-11-23 13:38:38'),
(3, NULL, 1, 0, NULL, 'Customer', '$2y$10$Ra3X6Fc/ojLkWoTkY5qJzOHSIOWZkHaEon4PmWOTY/DMcc0MLqyYa', 'sameer@gmail.com', 'Sameer', 'Sama Tours', 'Joel', '', '75684584', NULL, NULL, '4235235', 1, NULL, 4, 0, 'default.png', NULL, 3860, 0, NULL, NULL, NULL, 1, '12345', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-02 09:00:10', '2022-11-23 13:41:29'),
(4, NULL, 2, 0, NULL, 'User', '$2y$10$tEyuz6iPREroJVNpAn1gEegXUjZWBapsgL7tr.ZuWUp4SDDFS7zvS', 'eric@gmail.com', 'Eric', NULL, 'Muia', NULL, '', 'M', NULL, NULL, 1, 1, 1, 1, 'default.png', 'ed33', 0, NULL, NULL, NULL, 119, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-24 09:09:01', '2022-11-24 08:59:57'),
(5, NULL, 2, 0, NULL, 'Customer', '$2y$10$xtMgXW2g/bp4KnckS9RZhujaYizhfHnNKQnzvmCGFnFqGF.L0CWAm', 'ge@gmail.com', 'Jackson', 'Mad Mens', 'Mandago', '', '0705030613', NULL, NULL, '32523653', 1, NULL, 4, 0, 'default.png', NULL, 1970, 0, NULL, NULL, NULL, 1, '2425', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-24 10:48:09', '2022-11-24 09:24:02'),
(6, NULL, 3, 0, NULL, 'User', '$2y$10$tEyuz6iPREroJVNpAn1gEegXUjZWBapsgL7tr.ZuWUp4SDDFS7zvS', 'admin@admin.com', 'dfsf', NULL, 'gdf7876878', NULL, '', 'M', NULL, NULL, 1, 1, 2, 1, 'default.png', 'sunnygkp10@gmail.com', 0, NULL, NULL, NULL, 75, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-11-25 10:07:09', '2022-11-25 07:34:30'),
(13, NULL, 9, 0, NULL, 'User', '$2y$10$qykTq7A2tAfJDNcxkikfFuL8OgmImBsS2mFG658mvD9Rv5N9evXnS', 't1@gmail.com', 'safs', NULL, 'sdds', NULL, '', 'M', NULL, NULL, 1, 1, 1, 0, 'default.png', 'sunnygkp10@gmail.com', 0, NULL, NULL, NULL, 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-12 13:07:25', '2022-12-12 13:07:25'),
(14, NULL, 0, NULL, NULL, 'Customer', '$2y$10$t9oZ4fiwouTX9CsneFkJuu1It2S.EnCqzXabfprYViseoE00hPB3y', 'cake@gmail.com', 'George', 'Cakes City', 'mm', 'muema', '0705040325', 'M', '0000-00-00', '4746363', 1, NULL, 0, 0, 'default.png', NULL, 300, 0, NULL, NULL, NULL, 1, '325345345', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:39:00', '2022-12-12 13:44:02'),
(15, NULL, 1, 0, NULL, 'Customer', '$2y$10$a/Qd4HX/wnNalw.kP4zNluHfNLZk3RpQdf4/PfmFaU05Xyw/OBldG', 'jack@gmail.com', 'Jackline', 'Salsa Safaris', '', '', '070564646', NULL, NULL, '45645745', 1, NULL, 4, 0, 'default.png', NULL, 0, 0, NULL, NULL, NULL, 1, '56', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2022-12-13 07:58:32', '2022-12-13 07:58:32');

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
);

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
);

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
);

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
);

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
);

-- --------------------------------------------------------

--
-- Table structure for table `invoice_templates`
--

CREATE TABLE `invoice_templates` (
  `id` int(200) NOT NULL,
  `invoice_name` varchar(200) NOT NULL,
  `image` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT '0',
  `timestamp` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `code` varchar(200) NOT NULL
);

--
-- Dumping data for table `invoice_templates`
--

INSERT INTO `invoice_templates` (`id`, `invoice_name`, `image`, `status`, `timestamp`, `code`) VALUES
(1, 'Template1', 'template1.png', '1', '2022-12-16 10:34:52.003925', '100'),
(2, 'Template1', 'template2.PNG', '1', '2022-12-16 10:34:59.314351', '200'),
(4, 'Template3', 'template3.PNG', '1', '2022-12-16 10:35:04.225733', '300');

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
);

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `price`, `org_id`, `category_id`, `unit_id`, `brand_id`, `brand_model_id`, `package_type_id`, `attribute_id`, `tax_type_id`, `parent_item_id`, `color_id`, `recipe_code`, `ship_number`, `item_name`, `buying_price`, `marked_price`, `selling_price`, `capacity`, `model_year`, `imei_one`, `imei_two`, `image`, `narrative`, `availability`, `available_qty`, `reorder_level`, `breakdown_formula`, `barcode`, `hscode`, `serial_number`, `item_status_id`, `qty_predefined`, `active`, `for_sale`, `for_purchase`, `for_bar`, `reference`, `purchase_date`, `manufacturer`, `supplier_id`, `item_condition`, `date_modified`, `time_stamp`) VALUES
(15, '', 2, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'welding', '3000.00', 3000, '3000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -14, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-11-24 10:41:42', '2022-11-24 09:31:57'),
(16, '', 2, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'washing', '20000.00', 20000, '20000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -1, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-11-24 10:52:50', '2022-11-24 10:42:23'),
(17, '', 1, NULL, 0, 0, 0, NULL, 'null', 2, NULL, 0, 'NA', NULL, 'project management system', '100000.00', 0, '0.00', NULL, NULL, NULL, NULL, 'default.png', '', 0, 0, 0, NULL, '', NULL, '', 2, 1, 1, 0, 0, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-13 07:57:45', '2022-11-25 05:51:54'),
(18, '', 1, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'sacco management system', '250000.00', 250000, '250000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -5, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:57:18', '2022-11-25 05:56:01'),
(19, '', 1, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'project system', '12000.00', 12000, '12000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -8, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-13 08:08:50', '2022-11-25 10:51:10'),
(21, '', 9, NULL, 1, 0, NULL, NULL, NULL, 2, NULL, 0, 'NA', NULL, 'repair', '10000.00', 10000, '10000.00', NULL, NULL, NULL, NULL, 'default.png', NULL, 1, -8, 1, NULL, '', NULL, '', 2, 1, 1, 1, 1, 0, NULL, NULL, NULL, NULL, NULL, '2022-12-12 14:49:43', '2022-12-12 13:44:50');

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);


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
);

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
);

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
);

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
);
------------------------------------------------

--
-- Table structure for table `mpesa_callbacks`
--

CREATE TABLE `mpesa_callbacks` (
  `mpesa_callback_id` int(11) NOT NULL,
  `callback_data` text DEFAULT NULL,
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
);

-------------------------------------------------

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
  `org_id` varchar(200) DEFAULT NULL,
  `payment_status` enum('Paid','Unpaid') NOT NULL DEFAULT 'Unpaid',
  `date_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp()
);

--------------------------------------------------------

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
);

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
);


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
);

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
);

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
);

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
);

--
-- Dumping data for table `orgs`
--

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
);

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
);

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
);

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
);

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
) COLLATE=utf8_unicode_ci;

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);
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
);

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
);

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
  `status` int(100) NOT NULL DEFAULT 1,
  `reference` varchar(200) DEFAULT NULL
);

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `org_id`, `amount`, `start`, `expiry`, `status`, `reference`) VALUES
(1, '1', '1', '2022-12-13 12:09:05pm', '2024-01-03 12:46:16pm', 1, 'sds'),
(2, '9', '1000', '2022-12-12 04:37:52pm', '2023-02-10 02:07:25pm', 1, 'sds');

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
);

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
);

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
);

------------------------------------------------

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
);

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
-- Stand-in structure for view `vw_balances`
-- (See below for the actual view)
--
CREATE TABLE `vw_balances` (
`voucher_id` int(11)
,`org_id` int(11)
,`account_id` int(11)
,`account_type_id` int(11)
,`subaccount_type_id` int(11)
,`fiscal_year_id` int(11)
,`term_id` int(11)
,`student_id` int(11)
,`table_id` int(11)
,`table_name` varchar(50)
,`account_code` varchar(50)
,`voucher_code` varchar(50)
,`reference` varchar(50)
,`voucher_amount` double(18,2)
,`voucher_type` enum('cr','dr')
,`opening_closing_balance` enum('Opening','Closing')
,`transaction_date` date
,`is_duplicate` tinyint(1)
,`is_ignore` tinyint(1)
,`narrative` text
,`created_by` int(11)
,`approved_by` varchar(50)
,`time_stamp` timestamp
,`account_name` varchar(50)
,`subaccount_type_name` varchar(30)
,`is_studentaccount` tinyint(1)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_general_ledger`
-- (See below for the actual view)
--
CREATE TABLE `vw_general_ledger` (
`voucher_id` int(11)
,`org_id` int(11)
,`term_id` int(11)
,`shift_id` int(11)
,`account_id` int(11)
,`account_type_id` int(11)
,`subaccount_type_id` int(11)
,`fiscal_year_id` int(11)
,`customer_supplier_id` int(11)
,`student_id` int(11)
,`is_paid` tinyint(1)
,`table_id` int(11)
,`table_name` varchar(50)
,`account_code` varchar(50)
,`voucher_code` varchar(50)
,`voucher_amount` double(18,2)
,`voucher_balance` decimal(10,2)
,`voucher_type` enum('cr','dr')
,`voucher_category` varchar(50)
,`opening_closing_balance` enum('Opening','Closing')
,`transaction_date` date
,`narrative` text
,`created_by` int(11)
,`approved_by` varchar(50)
,`time_stamp` timestamp
,`subaccount_type_name` varchar(30)
,`subaccount_type_code` varchar(20)
,`is_paymentmode` tinyint(1)
,`account_type_name` varchar(20)
,`account_type_code` varchar(5)
,`account_name` varchar(50)
,`is_studentaccount` tinyint(1)
,`firstname` varchar(255)
,`secondname` varchar(50)
,`lastname` varchar(255)
,`email` varchar(255)
,`phone` varchar(255)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_my_close_day`
-- (See below for the actual view)
--
CREATE TABLE `vw_my_close_day` (
`order_item_id` int(11)
,`order_id` int(11)
,`item_id` int(11)
,`qty` varchar(255)
,`tax_id` int(11)
,`rate` varchar(255)
,`amount` varchar(255)
,`item_name` varchar(255)
,`marked_price` double
,`imei_one` varchar(50)
,`imei_two` varchar(50)
,`color_id` int(11)
,`capacity` int(11)
,`brand_id` int(11)
,`brand_model_id` int(11)
,`brand_name` varchar(255)
,`color_name` varchar(50)
,`model_name` varchar(50)
,`org_id` int(11)
,`transaction_type_id` int(11)
,`entity_id` int(11)
,`customer_supplier_id` int(11)
,`payment_mode_id` int(11)
,`bill_no` varchar(255)
,`date_time` varchar(255)
,`tax_charge` decimal(10,2)
,`net_amount` varchar(255)
,`discount` varchar(255)
,`paid_status` tinyint(1)
,`paying_balance` varchar(200)
,`change_return` varchar(200)
,`date_modified` timestamp
,`time_stamp` date
,`transaction_type_name` varchar(50)
,`customer_name` text
,`payment_mode_name` varchar(100)
);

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
);

-- --------------------------------------------------------

--
-- Table structure for table `year_months`
--

CREATE TABLE `year_months` (
  `year_month_id` int(11) NOT NULL,
  `month_name` varchar(20) NOT NULL
);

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

CREATE VIEW `vw_accounts`  AS SELECT `a`.`account_id` AS `account_id`, `a`.`org_id` AS `org_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`account_code` AS `account_code`, `a`.`account_name` AS `account_name`, `a`.`opening_balance` AS `opening_balance`, `a`.`is_votehead` AS `is_votehead`, `a`.`is_studentaccount` AS `is_studentaccount`, `a`.`is_key` AS `is_key`, `a`.`student_id` AS `student_id`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`active` AS `active`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`subaccount_type_code` AS `subaccount_type_code`, `b`.`is_paymentmode` AS `is_paymentmode`, `c`.`account_type_name` AS `account_type_name`, `c`.`account_type_code` AS `account_type_code`, `d`.`firstname` AS `firstname`, `d`.`secondname` AS `secondname`, `d`.`lastname` AS `lastname`, `d`.`email` AS `email`, `d`.`phone` AS `phone` FROM (((`accounts` `a` left join `subaccount_types` `b` on(`a`.`subaccount_type_id` = `b`.`subaccount_type_id`)) join `account_types` `c` on(`a`.`account_type_id` = `c`.`account_type_id`)) left join `entitys` `d` on(`a`.`created_by` = `d`.`entity_id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `vw_balances`
--
DROP TABLE IF EXISTS `vw_balances`;

CREATE VIEW `vw_balances`  AS SELECT `a`.`voucher_id` AS `voucher_id`, `a`.`org_id` AS `org_id`, `a`.`account_id` AS `account_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`fiscal_year_id` AS `fiscal_year_id`, `a`.`term_id` AS `term_id`, `a`.`student_id` AS `student_id`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`account_code` AS `account_code`, `a`.`voucher_code` AS `voucher_code`, `a`.`reference` AS `reference`, `a`.`voucher_amount` AS `voucher_amount`, `a`.`voucher_type` AS `voucher_type`, `a`.`opening_closing_balance` AS `opening_closing_balance`, `a`.`transaction_date` AS `transaction_date`, `a`.`is_duplicate` AS `is_duplicate`, `a`.`is_ignore` AS `is_ignore`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`approved_by` AS `approved_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`account_name` AS `account_name`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`is_studentaccount` AS `is_studentaccount` FROM (`vouchers` `a` join `vw_accounts` `b` on(`a`.`account_id` = `b`.`account_id`)) WHERE `b`.`is_studentaccount` = 1111  ;

-- --------------------------------------------------------

--
-- Structure for view `vw_general_ledger`
--
DROP TABLE IF EXISTS `vw_general_ledger`;

CREATE VIEW `vw_general_ledger`  AS SELECT `a`.`voucher_id` AS `voucher_id`, `a`.`org_id` AS `org_id`, `a`.`term_id` AS `term_id`, `a`.`shift_id` AS `shift_id`, `a`.`account_id` AS `account_id`, `a`.`account_type_id` AS `account_type_id`, `a`.`subaccount_type_id` AS `subaccount_type_id`, `a`.`fiscal_year_id` AS `fiscal_year_id`, `a`.`customer_supplier_id` AS `customer_supplier_id`, `a`.`student_id` AS `student_id`, `a`.`is_paid` AS `is_paid`, `a`.`table_id` AS `table_id`, `a`.`table_name` AS `table_name`, `a`.`account_code` AS `account_code`, `a`.`voucher_code` AS `voucher_code`, `a`.`voucher_amount` AS `voucher_amount`, `a`.`voucher_balance` AS `voucher_balance`, `a`.`voucher_type` AS `voucher_type`, `a`.`voucher_category` AS `voucher_category`, `a`.`opening_closing_balance` AS `opening_closing_balance`, `a`.`transaction_date` AS `transaction_date`, `a`.`narrative` AS `narrative`, `a`.`created_by` AS `created_by`, `a`.`approved_by` AS `approved_by`, `a`.`time_stamp` AS `time_stamp`, `b`.`subaccount_type_name` AS `subaccount_type_name`, `b`.`subaccount_type_code` AS `subaccount_type_code`, `b`.`is_paymentmode` AS `is_paymentmode`, `c`.`account_type_name` AS `account_type_name`, `c`.`account_type_code` AS `account_type_code`, `d`.`account_name` AS `account_name`, `d`.`is_studentaccount` AS `is_studentaccount`, `e`.`firstname` AS `firstname`, `e`.`secondname` AS `secondname`, `e`.`lastname` AS `lastname`, `e`.`email` AS `email`, `e`.`phone` AS `phone` FROM ((((`vouchers` `a` left join `subaccount_types` `b` on(`a`.`subaccount_type_id` = `b`.`subaccount_type_id`)) join `account_types` `c` on(`a`.`account_type_id` = `c`.`account_type_id`)) join `accounts` `d` on(`a`.`account_id` = `d`.`account_id`)) left join `entitys` `e` on(`a`.`created_by` = `e`.`entity_id`))  ;

-- --------------------------------------------------------

--
-- Structure for view `vw_my_close_day`
--
DROP TABLE IF EXISTS `vw_my_close_day`;

CREATE VIEW `vw_my_close_day`  AS SELECT `order_items`.`order_item_id` AS `order_item_id`, `order_items`.`order_id` AS `order_id`, `order_items`.`item_id` AS `item_id`, `order_items`.`qty` AS `qty`, `order_items`.`tax_id` AS `tax_id`, `order_items`.`rate` AS `rate`, `order_items`.`amount` AS `amount`, `items`.`item_name` AS `item_name`, `items`.`marked_price` AS `marked_price`, `items`.`imei_one` AS `imei_one`, `items`.`imei_two` AS `imei_two`, `items`.`color_id` AS `color_id`, `items`.`capacity` AS `capacity`, `items`.`brand_id` AS `brand_id`, `items`.`brand_model_id` AS `brand_model_id`, `brands`.`brand_name` AS `brand_name`, `colors`.`color_name` AS `color_name`, `brand_models`.`model_name` AS `model_name`, `orders`.`org_id` AS `org_id`, `orders`.`transaction_type_id` AS `transaction_type_id`, `orders`.`entity_id` AS `entity_id`, `orders`.`customer_supplier_id` AS `customer_supplier_id`, `orders`.`payment_mode_id` AS `payment_mode_id`, `orders`.`bill_no` AS `bill_no`, `orders`.`date_time` AS `date_time`, `orders`.`tax_charge` AS `tax_charge`, `orders`.`net_amount` AS `net_amount`, `orders`.`discount` AS `discount`, `orders`.`paid_status` AS `paid_status`, `orders`.`paying_balance` AS `paying_balance`, `orders`.`change_return` AS `change_return`, `orders`.`date_modified` AS `date_modified`, `orders`.`time_stamp` AS `time_stamp`, `transaction_types`.`transaction_type_name` AS `transaction_type_name`, concat(ifnull(`entitys`.`firstname`,''),' ',ifnull(`entitys`.`secondname`,''),' ',ifnull(`entitys`.`lastname`,'')) AS `customer_name`, `payment_modes`.`payment_mode_name` AS `payment_mode_name` FROM ((((((((`order_items` join `items` on(`items`.`item_id` = `order_items`.`item_id`)) left join `brands` on(`brands`.`brand_id` = `items`.`brand_id`)) left join `colors` on(`colors`.`color_id` = `items`.`color_id`)) left join `brand_models` on(`brand_models`.`brand_model_id` = `items`.`brand_model_id`)) join `orders` on(`orders`.`order_id` = `order_items`.`order_id`)) left join `transaction_types` on(`transaction_types`.`transaction_type_id` = `orders`.`transaction_type_id`)) left join `entitys` on(`entitys`.`entity_id` = `orders`.`customer_supplier_id`)) left join `payment_modes` on(`payment_modes`.`payment_mode_id` = `orders`.`payment_mode_id`))  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`),
  ADD UNIQUE KEY `account_code` (`account_code`);

--
-- Indexes for table `account_types`
--
ALTER TABLE `account_types`
  ADD PRIMARY KEY (`account_type_id`),
  ADD UNIQUE KEY `account_type_code` (`account_type_code`);

--
-- Indexes for table `allowances`
--
ALTER TABLE `allowances`
  ADD PRIMARY KEY (`allowance_id`);

--
-- Indexes for table `asset_allocations`
--
ALTER TABLE `asset_allocations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attributes`
--
ALTER TABLE `attributes`
  ADD PRIMARY KEY (`attribute_id`);

--
-- Indexes for table `banks`
--
ALTER TABLE `banks`
  ADD PRIMARY KEY (`bank_id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`brand_id`);

--
-- Indexes for table `brand_models`
--
ALTER TABLE `brand_models`
  ADD PRIMARY KEY (`brand_model_id`);

--
-- Indexes for table `budgeting`
--
ALTER TABLE `budgeting`
  ADD PRIMARY KEY (`budget_id`);

--
-- Indexes for table `budget_breakdown`
--
ALTER TABLE `budget_breakdown`
  ADD PRIMARY KEY (`budget_breakdown_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`),
  ADD UNIQUE KEY `cat_name` (`cat_name`);

--
-- Indexes for table `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`color_id`);

--
-- Indexes for table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`country_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`currency_id`),
  ADD UNIQUE KEY `currency_code` (`currency_code`);

--
-- Indexes for table `db_backups`
--
ALTER TABLE `db_backups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `deductibles`
--
ALTER TABLE `deductibles`
  ADD PRIMARY KEY (`deductible_id`);

--
-- Indexes for table `departmental_heads`
--
ALTER TABLE `departmental_heads`
  ADD PRIMARY KEY (`departmental_head_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD KEY `FK_departments_station_id` (`station_id`),
  ADD KEY `FK_departments_org_id` (`org_id`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`designation_id`);

--
-- Indexes for table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `document_types`
--
ALTER TABLE `document_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `eating_tables`
--
ALTER TABLE `eating_tables`
  ADD PRIMARY KEY (`eating_table_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`employee_id`),
  ADD UNIQUE KEY `id_number` (`id_number`),
  ADD UNIQUE KEY `primary_phone` (`primary_phone`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `employee_allowances`
--
ALTER TABLE `employee_allowances`
  ADD PRIMARY KEY (`employee_allowance_id`),
  ADD KEY `FK_employee_allowances_id` (`allowance_id`),
  ADD KEY `FK_employee_allowances_employee_id` (`employee_id`);

--
-- Indexes for table `employee_bank_details`
--
ALTER TABLE `employee_bank_details`
  ADD PRIMARY KEY (`employee_bank_detail_id`);

--
-- Indexes for table `employee_deductibles`
--
ALTER TABLE `employee_deductibles`
  ADD PRIMARY KEY (`employee_deductible_id`),
  ADD KEY `FK_employee_deductibles_id` (`deductible_id`),
  ADD KEY `FK_employee_deductibles_employee_id` (`employee_id`);

--
-- Indexes for table `employee_month`
--
ALTER TABLE `employee_month`
  ADD PRIMARY KEY (`employee_month_id`),
  ADD UNIQUE KEY `uq_payroll` (`employee_id`,`fiscal_year_id`,`year_month_id`,`is_advance`) USING BTREE;

--
-- Indexes for table `entitys`
--
ALTER TABLE `entitys`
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
  ADD KEY `FK_orders_org_id` (`org_id`),
  ADD KEY `FK_orders_transaction_type_id` (`transaction_type_id`),
  ADD KEY `FK_orders_entity_id` (`entity_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `FK_order_items_order_id` (`order_id`);

--
-- Indexes for table `order_payments`
--
ALTER TABLE `order_payments`
  ADD PRIMARY KEY (`order_payment_id`);

--
-- Indexes for table `order_print_items`
--
ALTER TABLE `order_print_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_purchases`
--
ALTER TABLE `order_purchases`
  ADD PRIMARY KEY (`order_purchase_id`);

--
-- Indexes for table `orgs`
--
ALTER TABLE `orgs`
  ADD PRIMARY KEY (`org_id`);

--
-- Indexes for table `package_types`
--
ALTER TABLE `package_types`
  ADD PRIMARY KEY (`package_type_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `payment_modes`
--
ALTER TABLE `payment_modes`
  ADD PRIMARY KEY (`payment_mode_id`);

--
-- Indexes for table `petty_cash`
--
ALTER TABLE `petty_cash`
  ADD PRIMARY KEY (`id`);

--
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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1988;

--
-- AUTO_INCREMENT for table `account_types`
--
ALTER TABLE `account_types`
  MODIFY `account_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `allowances`
--
ALTER TABLE `allowances`
  MODIFY `allowance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `asset_allocations`
--
ALTER TABLE `asset_allocations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `attributes`
--
ALTER TABLE `attributes`
  MODIFY `attribute_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `banks`
--
ALTER TABLE `banks`
  MODIFY `bank_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `brand_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `brand_models`
--
ALTER TABLE `brand_models`
  MODIFY `brand_model_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `budgeting`
--
ALTER TABLE `budgeting`
  MODIFY `budget_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `budget_breakdown`
--
ALTER TABLE `budget_breakdown`
  MODIFY `budget_breakdown_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `color_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `company`
--
ALTER TABLE `company`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=254;

--
-- AUTO_INCREMENT for table `currencies`
--
ALTER TABLE `currencies`
  MODIFY `currency_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `db_backups`
--
ALTER TABLE `db_backups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deductibles`
--
ALTER TABLE `deductibles`
  MODIFY `deductible_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departmental_heads`
--
ALTER TABLE `departmental_heads`
  MODIFY `departmental_head_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `designation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `document_types`
--
ALTER TABLE `document_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `eating_tables`
--
ALTER TABLE `eating_tables`
  MODIFY `eating_table_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_allowances`
--
ALTER TABLE `employee_allowances`
  MODIFY `employee_allowance_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_bank_details`
--
ALTER TABLE `employee_bank_details`
  MODIFY `employee_bank_detail_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_deductibles`
--
ALTER TABLE `employee_deductibles`
  MODIFY `employee_deductible_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee_month`
--
ALTER TABLE `employee_month`
  MODIFY `employee_month_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `entitys`
--
ALTER TABLE `entitys`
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

--
-- AUTO_INCREMENT for table `mpesa_payments`
--
ALTER TABLE `mpesa_payments`
  MODIFY `mpesa_payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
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

--
-- AUTO_INCREMENT for table `orgs`
--
ALTER TABLE `orgs`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `package_types`
--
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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
