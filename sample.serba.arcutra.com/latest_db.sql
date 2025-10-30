-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               10.4.14-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             11.0.0.5919
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;


-- Dumping database structure for economypack
CREATE DATABASE IF NOT EXISTS `economypack` /*!40100 DEFAULT CHARACTER SET utf8 */;
USE `economypack`;

-- Dumping structure for table economypack.design_uploaded
CREATE TABLE IF NOT EXISTS `design_uploaded` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `design_id` int(11) DEFAULT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `uploaded` datetime NOT NULL,
  `designer` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `boss_approval` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_approval` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `print_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `printer_incharge` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_description` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table economypack.design_uploaded: ~1 rows (approximately)
/*!40000 ALTER TABLE `design_uploaded` DISABLE KEYS */;
INSERT IGNORE INTO `design_uploaded` (`id`, `design_id`, `image`, `uploaded`, `designer`, `status`, `boss_approval`, `client_approval`, `print_status`, `printer_incharge`, `description`, `client_description`, `created_at`, `modify_at`) VALUES
	(47, 50, '217-382-1-PB.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'approved', 'approved', 'non-printing', NULL, 'hikhoook', 'remake bro', '2020-11-04 21:56:08', '2020-11-04 22:45:35');
/*!40000 ALTER TABLE `design_uploaded` ENABLE KEYS */;

-- Dumping structure for table economypack.list_job
CREATE TABLE IF NOT EXISTS `list_job` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `project_name` varchar(50) NOT NULL,
  `company` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `no_tel` varchar(50) NOT NULL,
  `pic` varchar(50) NOT NULL,
  `dateline` varchar(50) NOT NULL,
  `designer` varchar(50) NOT NULL,
  `printing_type` varchar(50) NOT NULL,
  `artwork_attchmnt` varchar(50) NOT NULL DEFAULT '',
  `proof_hod_attch` varchar(50) NOT NULL,
  `job_status` varchar(255) NOT NULL,
  `job_option` varchar(255) NOT NULL,
  `order_status` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `delivery_type` varchar(50) NOT NULL,
  `receiver_name` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `postcode` varchar(50) NOT NULL,
  `phoneno_comp` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table economypack.list_job: ~1 rows (approximately)
/*!40000 ALTER TABLE `list_job` DISABLE KEYS */;
INSERT IGNORE INTO `list_job` (`job_id`, `project_name`, `company`, `email`, `no_tel`, `pic`, `dateline`, `designer`, `printing_type`, `artwork_attchmnt`, `proof_hod_attch`, `job_status`, `job_option`, `order_status`, `description`, `delivery_type`, `receiver_name`, `address`, `postcode`, `phoneno_comp`, `created_at`, `modify_at`) VALUES
	(50, 'Door signage', 'Testbits', 'fatin@gmail.com', '01133105779', 'Fatin', '', '', 'non-printing', 'sustainability-11-01683 (2).pdf', '', 'Received', 'Normal', 'Order Accepted', 'kecik dan besar lebar', 'none', '', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '03256789', '2020-11-04 21:46:05', '2020-11-04 22:54:50');
/*!40000 ALTER TABLE `list_job` ENABLE KEYS */;

-- Dumping structure for table economypack.printing_list
CREATE TABLE IF NOT EXISTS `printing_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `print_id` int(11) NOT NULL,
  `type_printing` varchar(50) DEFAULT NULL,
  `print_incharge` varchar(50) DEFAULT NULL,
  `print_status` varchar(50) DEFAULT NULL,
  `track_no` varchar(50) DEFAULT NULL,
  `invoice` varchar(50) DEFAULT NULL,
  `receipt` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table economypack.printing_list: ~1 rows (approximately)
/*!40000 ALTER TABLE `printing_list` DISABLE KEYS */;
INSERT IGNORE INTO `printing_list` (`id`, `print_id`, `type_printing`, `print_incharge`, `print_status`, `track_no`, `invoice`, `receipt`, `created_at`, `modify_at`) VALUES
	(67, 50, 'non-printing', NULL, 'Received', NULL, NULL, NULL, '2020-11-04 22:53:58', '2020-11-04 22:53:58');
/*!40000 ALTER TABLE `printing_list` ENABLE KEYS */;

-- Dumping structure for table economypack.project_name
CREATE TABLE IF NOT EXISTS `project_name` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table economypack.project_name: ~2 rows (approximately)
/*!40000 ALTER TABLE `project_name` DISABLE KEYS */;
INSERT IGNORE INTO `project_name` (`id`, `name`) VALUES
	(1, 'Business card'),
	(2, 'Poster'),
	(3, 'Door signage');
/*!40000 ALTER TABLE `project_name` ENABLE KEYS */;

-- Dumping structure for table economypack.user
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `roles` varchar(255) NOT NULL,
  `employee_id` varchar(255) DEFAULT NULL,
  `fullname` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `internal_brc_id` int(11) DEFAULT NULL,
  `client_cmp_id` int(11) DEFAULT NULL,
  `client_brc_id` int(11) DEFAULT NULL,
  `phoneno` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_validation` int(11) NOT NULL DEFAULT 0 COMMENT '0 - unverified | 1 - verified',
  `first_timer` int(11) NOT NULL DEFAULT 1 COMMENT '0 - non 1st time | 1 - 1st timer',
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 - active | 1 - inactive',
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `modify_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `department` varchar(50) NOT NULL,
  `hod` varchar(50) NOT NULL,
  `phoneno_comp` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `postcode` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8;

-- Dumping data for table economypack.user: ~24 rows (approximately)
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT IGNORE INTO `user` (`id`, `username`, `password`, `roles`, `employee_id`, `fullname`, `position`, `internal_brc_id`, `client_cmp_id`, `client_brc_id`, `phoneno`, `email`, `email_validation`, `first_timer`, `status`, `created_by`, `created_at`, `modify_at`, `department`, `hod`, `phoneno_comp`, `address`, `postcode`) VALUES
	(1, 'admin', 'admin', 'admin', 'abc123', 'Noor Fatin Farhana Binti Muhammad Harith', 'admin', 1, NULL, NULL, '+601133105779', 'admin@gmail.com', 0, 1, 0, NULL, '2020-09-15 01:26:22', '2020-09-25 02:34:57', 'ITDssdsdssdfgtgfdgfsfsdf', 'Fikrinsgdffdssffrfdfsfddsd', '34689', 'Emira Residence', '48300'),
	(2, 'marketing', 'marketing', 'marketing', 'abc124', 'marketing', 'marketing', 4, NULL, NULL, '0187726151', 'marketing@gmail.com', 0, 1, 0, NULL, '2020-09-15 09:34:09', '2020-09-17 14:53:58', 'current_timestamp()', '', '', '', ''),
	(3, 'finance', 'finance', 'finance', 'abc125', 'finance', 'finance', 6, NULL, NULL, '0182273362', 'finance@gmail.com', 0, 1, 0, NULL, '2020-09-15 12:08:52', '2020-09-17 14:53:59', 'current_timestamp()', '', '', '', ''),
	(4, 'officer', 'officer', 'officer', 'officer', 'officer', 'officer', NULL, 1, 1, '0193140901', 'officer@gmail.com', 0, 1, 0, NULL, '2020-09-17 14:55:25', '2020-09-17 14:55:25', 'current_timestamp()', '', '', '', ''),
	(5, 'officer', '123456', 'officer', NULL, 'Nur Azereen Bt Azlan', 'Logistic Engineer', NULL, 6, 0, '0142217851', 'nurazereen@gmail.com', 0, 1, 0, 1, '2020-09-17 17:21:07', '2020-09-17 17:21:07', 'current_timestamp()', '', '', '', ''),
	(6, 'officer', '123456', 'officer', NULL, 'Muhammad Nazrul', 'Logistic Engineer', NULL, 7, 1, '0193140901', 'naz.anip92@gmail.com', 0, 1, 0, 1, '2020-09-17 17:30:38', '2020-09-17 17:30:38', 'current_timestamp()', '', '', '', ''),
	(15, 'officer', '123456', 'officer', NULL, 'Izhar Othman', 'engineer', NULL, 8, 6, '0193140901', 'izhar@gmail.com', 0, 1, 0, 1, '2020-09-17 18:01:03', '2020-09-17 18:01:03', 'current_timestamp()', '', '', '', ''),
	(16, 'printer', 'printer', 'printer', '1234', 'Kamal Fikrin', 'printer', NULL, NULL, NULL, '14345', 'printer@gmail.com', 0, 1, 0, NULL, '2020-09-24 23:51:39', '2020-10-04 05:10:18', 'PRINTER', 'Fatin', '122435', 'RAwang', '48300'),
	(17, 'officer', '123456', 'officer', NULL, 'dsd', 'ads', NULL, 6, NULL, 'dsf', 'hhaha@gmail.com', 0, 1, 0, 1, '2020-09-25 00:07:09', '2020-09-25 00:07:09', '', '', '', '', ''),
	(18, 'officer', 'bdjshdbcjhd', 'officer', NULL, 'dsd', 'efdf', NULL, 2, 7, 'fdgx', 'fsfarhana25@gmail.com', 0, 1, 0, 1, '2020-09-25 00:08:29', '2020-11-04 21:38:21', '', '', '', '', ''),
	(24, 'user', 'user', 'user', NULL, 'fesd', 'fsd', NULL, NULL, NULL, '', 'user@gmail.com', 0, 1, 0, NULL, '2020-09-27 13:23:35', '2020-10-04 02:24:54', '', '', '', '', ''),
	(25, 'superadmin', 'superadmin', 'superadmin', NULL, 'dsd', 'dsd', NULL, NULL, NULL, '', 'superadmin@gmail.com', 0, 1, 0, NULL, '2020-09-28 21:52:30', '2020-10-01 01:35:31', '', '', '', '', ''),
	(27, 'officer', '123456', 'officer', NULL, 'ccx', 'cd', NULL, 2, NULL, 'csd', 'cds@gmail.com', 0, 1, 0, 1, '2020-09-30 19:12:51', '2020-09-30 19:12:51', '', '', '', '', ''),
	(28, 'officer', '123456', 'officer', NULL, 'xsx', 'xsx', NULL, 9, NULL, 'xscsd', 'csf@gmail.com', 0, 1, 0, 1, '2020-09-30 19:13:58', '2020-09-30 19:13:58', '', '', '', '', ''),
	(29, 'officer', '123456', 'officer', NULL, 'dsd', 'ads', NULL, 9, NULL, 'ndjsjs', 'haha@gmail.com', 0, 1, 0, 1, '2020-09-30 19:33:44', '2020-09-30 19:33:44', '', '', '', '', ''),
	(30, 'officer', '123456', 'officer', NULL, 'dsd', 'ads', NULL, 9, NULL, 'ndjsjs', 'test@gmail.com', 0, 1, 0, 1, '2020-09-30 19:34:56', '2020-09-30 19:34:56', '', '', '', '', ''),
	(31, 'officer', '123456', 'officer', NULL, 'dsd', 'yuhu', NULL, 7, NULL, 'ds', 'huhu@gmail.com', 0, 1, 0, 1, '2020-09-30 19:36:01', '2020-09-30 19:36:01', '', '', '', '', ''),
	(32, 'officer', '123456', 'officer', NULL, 'ccx', 'cdsc', NULL, 2, NULL, 'd', 'hdse@gmail.com', 0, 1, 0, 1, '2020-09-30 19:36:33', '2020-09-30 19:36:33', '', '', '', '', ''),
	(33, 'officer', '123456', 'officer', NULL, 'ccx', 'sdc', NULL, 3, NULL, 'dsf', 'dhxshj@gmail.com', 0, 1, 0, 1, '2020-09-30 19:37:57', '2020-09-30 19:37:57', '', '', '', '', ''),
	(34, 'officer', '123456', 'officer', NULL, 'ccx', 'sfds', NULL, 10, NULL, 'cdc', 'dsb@gmail.com', 0, 1, 0, 1, '2020-09-30 19:38:15', '2020-09-30 19:38:15', '', '', '', '', ''),
	(35, 'officer', '123456', 'officer', NULL, 'ccx', 'sfds', NULL, 9, NULL, 'nfkcjds', 'hihihin@gmail.com', 0, 1, 0, 1, '2020-09-30 19:38:52', '2020-09-30 19:38:52', '', '', '', '', ''),
	(36, 'officer', '123456', 'officer', NULL, 'dsd', 'testla', NULL, 10, NULL, 'fcd', 'sdfs@gmail.com', 0, 1, 0, 1, '2020-09-30 19:47:55', '2020-09-30 19:47:55', '', '', '', '', ''),
	(37, 'officer', '123456', 'officer', NULL, 'ccx', 'sdc', NULL, 10, NULL, 'cdscxz', 'feshn@gmail.com', 0, 1, 0, 1, '2020-09-30 19:49:35', '2020-09-30 19:49:35', '', '', '', '', ''),
	(38, 'officer', '123456', 'officer', NULL, 'ccx', 'sdc', NULL, 10, NULL, 'cdscxz', 'feshcdscxn@gmail.com', 0, 1, 0, 1, '2020-09-30 19:49:42', '2020-09-30 19:49:42', '', '', '', '', ''),
	(42, '', 'cjndjcn', 'user', NULL, 'fatin', 'xsdxd', NULL, NULL, NULL, '', 'dhsbdhj@gmail.com', 0, 1, 0, NULL, '2020-10-27 23:28:48', '2020-10-27 23:28:48', '', '', '', '', '');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
