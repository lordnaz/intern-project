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


-- Dumping database structure for serba
CREATE DATABASE IF NOT EXISTS `serba` /*!40100 DEFAULT CHARACTER SET utf8 */;
USE `serba`;

-- Dumping structure for table serba.delivery_list
CREATE TABLE IF NOT EXISTS `delivery_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `delivery_type` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `delivery_status` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `delivery_incharge` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `track_no` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table serba.delivery_list: ~4 rows (approximately)
/*!40000 ALTER TABLE `delivery_list` DISABLE KEYS */;
INSERT IGNORE INTO `delivery_list` (`id`, `delivery_type`, `delivery_status`, `delivery_incharge`, `track_no`, `created_at`, `modify_at`) VALUES
	(2, NULL, 'Delivery In Progress', 'Noor Fatin Farhana Binti Muhammad Harith', NULL, '2020-11-15 15:30:55', '2020-11-15 15:30:55'),
	(3, NULL, 'Delivery In Progress', 'Noor Fatin Farhana Binti Muhammad Harith', 'gthtrfee123457', '2020-11-15 15:41:06', '2020-11-15 15:44:15'),
	(4, 'Self-Pickup', 'Ready To Collect', 'Kamal Fikrin', 'No description', '2020-11-15 15:54:14', '2020-11-15 15:55:33'),
	(5, 'Delivery', 'Tracking Number Updated', 'Kamal Fikrin', 'iyfyuhjj12345678', '2020-11-15 15:59:19', '2020-11-15 16:01:42');
/*!40000 ALTER TABLE `delivery_list` ENABLE KEYS */;

-- Dumping structure for table serba.design_uploaded
CREATE TABLE IF NOT EXISTS `design_uploaded` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `design_id` int(11) DEFAULT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
  `uploaded` datetime NOT NULL,
  `designer` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `boss_approval` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `boss_approved` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `boss_rejected` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_approval` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_approved` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_rejected` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `print_status` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `printer_incharge` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `client_description` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- Dumping data for table serba.design_uploaded: ~5 rows (approximately)
/*!40000 ALTER TABLE `design_uploaded` DISABLE KEYS */;
INSERT IGNORE INTO `design_uploaded` (`id`, `design_id`, `image`, `uploaded`, `designer`, `status`, `boss_approval`, `boss_approved`, `boss_rejected`, `client_approval`, `client_approved`, `client_rejected`, `print_status`, `printer_incharge`, `description`, `client_description`, `created_at`, `modify_at`) VALUES
	(1, 1, 'upload/attachment/design/1/5fb1443e85e6a_1605452862.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'Approved', 'dsd', 'dsd', 'Approved', 'Nazirul Akmal Sidek', NULL, 'Received', NULL, 'xcantek bro, buat balik', 'tambah apa yg bpatut', '2020-11-15 14:52:25', '2020-11-15 15:22:53'),
	(2, 2, 'upload/attachment/abc123/5fb0d8b87acfb_1605425336.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'Approved', 'dsd', NULL, 'Approved', 'Nazirul Akmal Sidek', NULL, 'Internal Printing', NULL, NULL, NULL, '2020-11-15 15:28:56', '2020-11-15 15:30:55'),
	(3, 3, 'upload/attachment/abc123/5fb0db2c7dabf_1605425964.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'Approved', 'dsd', NULL, 'Approved', 'Nazirul Akmal Sidek', NULL, 'Artwork Sent', NULL, NULL, NULL, '2020-11-15 15:39:24', '2020-11-15 15:42:32'),
	(4, 4, 'upload/attachment/abc123/5fb0dd7c518fc_1605426556.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'Approved', 'dsd', NULL, 'Approved', 'Nazirul Akmal Sidek', NULL, 'External Printing', NULL, NULL, NULL, '2020-11-15 15:49:16', '2020-11-15 15:49:59'),
	(5, 5, 'upload/attachment/abc123/5fb0df5a6d2f7_1605427034.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'Approved', 'dsd', NULL, 'Approved', 'Nazirul Akmal Sidek', NULL, 'Artwork Sent', NULL, NULL, NULL, '2020-11-15 15:57:14', '2020-11-15 16:00:51'),
	(8, 6, 'upload/attachment/design/1/5fb14818d5583_1605453848.pdf', '0000-00-00 00:00:00', 'Noor Fatin Farhana Binti Muhammad Harith', 'New Design', 'In Progress', NULL, 'dsd', 'In Progress', NULL, NULL, NULL, NULL, 'biasa biasa je ni', NULL, '2020-11-15 23:07:42', '2020-11-15 23:24:09');
/*!40000 ALTER TABLE `design_uploaded` ENABLE KEYS */;

-- Dumping structure for table serba.inv_list
CREATE TABLE IF NOT EXISTS `inv_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(555) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `latest_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=latin1;

-- Dumping data for table serba.inv_list: ~26 rows (approximately)
/*!40000 ALTER TABLE `inv_list` DISABLE KEYS */;
INSERT IGNORE INTO `inv_list` (`id`, `name`, `quantity`, `latest_at`) VALUES
	(1, 'WIRE BINDING - 14.3mm', 10, '2020-11-13 17:12:29'),
	(2, 'WIRE BINDING - 16mm', 0, '2020-11-11 17:54:24'),
	(3, 'WIRE BINDING - 19mm', 10, '2020-11-11 18:31:43'),
	(4, 'WIRE BINDING - 25.4mm', 0, '2020-11-11 17:54:52'),
	(5, 'PLASTIC BINDING - 8mm', 1, '2020-11-13 17:26:48'),
	(6, 'PLASTIC BINDING - 10mm', 2, '2020-11-13 17:26:48'),
	(7, 'PLASTIC BINDING - 14mm', 0, '2020-11-13 17:26:48'),
	(8, 'NOTEBOOK - A6', 0, '2020-11-11 17:55:30'),
	(9, 'NOTEBOOK - A4', 0, '2020-11-11 17:55:40'),
	(10, 'SIMILI - A3', 210, '2020-11-13 18:11:21'),
	(11, 'SIMILI - A4', 300, '2020-11-13 18:12:35'),
	(12, 'ART CARD 260gsm - A3+', 0, '2020-11-11 17:56:17'),
	(13, 'ART PAPER 128gsm - A3+', 0, '2020-11-11 17:56:34'),
	(14, 'ART PAPER 128gsm - A3', 0, '2020-11-11 17:56:53'),
	(15, 'ART PAPER 157gsm - A3+', 0, '2020-11-13 17:26:49'),
	(16, 'ART PAPER 157gsm - A3', 1, '2020-11-13 17:26:49'),
	(17, 'ENVELOPE - SDGB', 0, '2020-11-11 17:59:25'),
	(18, 'ENVELOPE - SDSB', 0, '2020-11-11 17:59:39'),
	(19, 'LETTERHEAD - SDGB', 0, '2020-11-11 18:00:47'),
	(20, 'LETTERHEAD - SDSB', 1, '2020-11-13 17:25:05'),
	(21, 'LETTERHEAD - SDAE', 6, '2020-11-13 17:26:49'),
	(22, 'LETTERHEAD - ENERTECH', 0, '2020-11-11 18:01:27'),
	(23, 'LETTERHEAD - EMIRTECH', 0, '2020-11-11 18:01:37'),
	(24, 'IVORY CARD - CREAM', 0, '2020-11-11 18:01:51'),
	(25, 'IVORY CARD - WHITE', 0, '2020-11-11 18:02:00'),
	(26, 'COMPANY PROFILE', 11, '2020-11-13 18:06:25');
/*!40000 ALTER TABLE `inv_list` ENABLE KEYS */;

-- Dumping structure for table serba.inv_purc_record
CREATE TABLE IF NOT EXISTS `inv_purc_record` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `updated_by` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table serba.inv_purc_record: ~0 rows (approximately)
/*!40000 ALTER TABLE `inv_purc_record` DISABLE KEYS */;
/*!40000 ALTER TABLE `inv_purc_record` ENABLE KEYS */;

-- Dumping structure for table serba.list_job
CREATE TABLE IF NOT EXISTS `list_job` (
  `job_id` int(11) NOT NULL AUTO_INCREMENT,
  `project_name` varchar(50) DEFAULT NULL,
  `company` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `no_tel` varchar(50) DEFAULT NULL,
  `pic` varchar(50) DEFAULT NULL,
  `dateline` varchar(50) DEFAULT NULL,
  `designer` varchar(50) DEFAULT NULL,
  `printing_type` varchar(50) DEFAULT NULL,
  `artwork_attchmnt` varchar(50) DEFAULT NULL,
  `proof_hod_attch` varchar(50) DEFAULT NULL,
  `job_status` varchar(255) DEFAULT NULL,
  `job_option` varchar(255) DEFAULT NULL,
  `order_status` varchar(50) DEFAULT NULL,
  `description` varchar(50) DEFAULT NULL,
  `delivery_type` varchar(50) DEFAULT NULL,
  `receiver_name` varchar(50) DEFAULT NULL,
  `address` varchar(50) DEFAULT NULL,
  `postcode` varchar(50) DEFAULT NULL,
  `phoneno_comp` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`job_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table serba.list_job: ~7 rows (approximately)
/*!40000 ALTER TABLE `list_job` DISABLE KEYS */;
INSERT IGNORE INTO `list_job` (`job_id`, `project_name`, `company`, `email`, `no_tel`, `pic`, `dateline`, `designer`, `printing_type`, `artwork_attchmnt`, `proof_hod_attch`, `job_status`, `job_option`, `order_status`, `description`, `delivery_type`, `receiver_name`, `address`, `postcode`, `phoneno_comp`, `created_at`, `modify_at`) VALUES
	(1, 'Advertisement', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Non-Printing', 'upload/attachment//5fb0cc486e2e9_1605422152.pdf', '', 'Received', 'Normal', 'Order Accepted', 'tolong designkan iklan kami', 'None', 'Nazirul Akmal Sidek', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '0193140901', '2020-11-15 14:35:52', '2020-11-15 15:22:53'),
	(2, 'Bunting', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Printing', 'upload/attachment//5fb0d7e841914_1605425128.pdf', 'upload/proof//5fb0d7e87deb2_1605425128.pdf', 'Received', 'Urgent', 'Order Accepted', '', 'Self-Pickup', 'Nazirul Akmal Sidek', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '+601133105779', '2020-11-15 15:25:28', '2020-11-15 15:33:11'),
	(3, 'Brochure', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Printing', 'upload/attachment//5fb0da1a4ba13_1605425690.pdf', '', 'Received', 'Normal', 'Order Accepted', 'cdfd', 'Delivery', 'Nazirul Akmal Sidek', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '+601133105779', '2020-11-15 15:34:50', '2020-11-15 15:48:00'),
	(4, 'Bunting', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Printing', 'upload/attachment//5fb0dd5f0c393_1605426527.pdf', '', 'Received', 'Normal', 'Order Accepted', 'cdfvf', 'Self-Pickup', 'Nazirul Akmal Sidek', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '+601133105779', '2020-11-15 15:48:47', '2020-11-15 15:56:21'),
	(5, 'Bunting', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Printing', 'upload/attachment//5fb0df429813b_1605427010.pdf', '', 'Received', 'Normal', 'Order Accepted', 'gnbmj', 'Delivery', 'Nazirul Akmal Sidek', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '+601133105779', '2020-11-15 15:56:51', '2020-11-15 16:01:55'),
	(6, 'Brochure', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Non-Printing', 'upload/attachment//5fb13984770c7_1605450116.pdf', '', 'Waiting Approval', 'Normal', 'Order Accepted', 'vcdc', 'None', '', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '+601133105779', '2020-11-15 22:21:56', '2020-11-15 23:24:09'),
	(7, 'Brochure', 'Testbits', 'fsfarhana25@gmail.com', '01133105779', 'Fatin', NULL, 'Nazirul Akmal Sidek', 'Non-Printing', 'upload/attachment/24/5fb13c708bfd2_1605450864.pdf', 'upload/proof/24/5fb13c70a43b4_1605450864.pdf', 'Work In Progress', 'Urgent', 'Order Accepted', 'dsdcfd', 'None', '', 'R-2-15 APARTMENT DAHLIA TAMAN BUNGA RAYA\r\nBUKIT BE', '48300', '+601133105779', '2020-11-15 22:34:24', '2020-11-15 22:34:24');
/*!40000 ALTER TABLE `list_job` ENABLE KEYS */;

-- Dumping structure for table serba.meeting
CREATE TABLE IF NOT EXISTS `meeting` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `req_id` int(11) NOT NULL DEFAULT 0,
  `req_name` varchar(255) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `department` varchar(555) NOT NULL,
  `status_flag` int(11) NOT NULL DEFAULT 0 COMMENT '0 - not accepted | 1 - accepted',
  `date_start` datetime NOT NULL,
  `date_end` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table serba.meeting: ~0 rows (approximately)
/*!40000 ALTER TABLE `meeting` DISABLE KEYS */;
/*!40000 ALTER TABLE `meeting` ENABLE KEYS */;

-- Dumping structure for table serba.printing_list
CREATE TABLE IF NOT EXISTS `printing_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `print_id` int(11) NOT NULL,
  `type_printing` varchar(50) DEFAULT NULL,
  `print_assigner` varchar(50) DEFAULT NULL,
  `print_incharge` varchar(50) DEFAULT NULL,
  `print_status` varchar(50) DEFAULT NULL,
  `pic_collect` varchar(50) DEFAULT NULL,
  `track_no` varchar(50) DEFAULT NULL,
  `invoice` varchar(50) DEFAULT NULL,
  `invoice_uploader` varchar(50) DEFAULT NULL,
  `receipt` varchar(50) DEFAULT NULL,
  `receipt_uploader` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `modify_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table serba.printing_list: ~4 rows (approximately)
/*!40000 ALTER TABLE `printing_list` DISABLE KEYS */;
INSERT IGNORE INTO `printing_list` (`id`, `print_id`, `type_printing`, `print_assigner`, `print_incharge`, `print_status`, `pic_collect`, `track_no`, `invoice`, `invoice_uploader`, `receipt`, `receipt_uploader`, `created_at`, `modify_at`) VALUES
	(1, 2, 'Internal Printing', 'Noor Fatin Farhana Binti Muhammad Harith', 'Noor Fatin Farhana Binti Muhammad Harith', 'Received', 'Nazirul Akmal Sidek', NULL, NULL, NULL, NULL, NULL, '2020-11-15 15:30:55', '2020-11-15 15:33:11'),
	(2, 3, 'Internal Printing', 'Noor Fatin Farhana Binti Muhammad Harith', 'Noor Fatin Farhana Binti Muhammad Harith', 'Received', 'Nazirul Akmal Sidek', 'gthtrfee123457', NULL, NULL, NULL, NULL, '2020-11-15 15:41:06', '2020-11-15 15:48:00'),
	(3, 4, 'External Printing', 'Noor Fatin Farhana Binti Muhammad Harith', 'Kamal Fikrin', 'Received', 'Nazirul Akmal Sidek', 'No description', 'upload/invoice/1234/5fb0ddf36bea1_1605426675.pdf', 'Kamal Fikrin', 'upload/receipt//5fb0de5dd1180_1605426781.pdf', 'Nazirul Akmal Sidek', '2020-11-15 15:49:59', '2020-11-15 15:56:21'),
	(4, 5, 'External Printing', 'Noor Fatin Farhana Binti Muhammad Harith', 'Kamal Fikrin', 'Received', 'Nazirul Akmal Sidek', 'iyfyuhjj12345678', 'upload/invoice/1234/5fb0dfae50689_1605427118.pdf', 'Kamal Fikrin', 'upload/receipt//5fb0dfc3b1d8c_1605427139.pdf', 'Nazirul Akmal Sidek', '2020-11-15 15:58:03', '2020-11-15 16:01:55');
/*!40000 ALTER TABLE `printing_list` ENABLE KEYS */;

-- Dumping structure for table serba.project_name
CREATE TABLE IF NOT EXISTS `project_name` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

-- Dumping data for table serba.project_name: ~12 rows (approximately)
/*!40000 ALTER TABLE `project_name` DISABLE KEYS */;
INSERT IGNORE INTO `project_name` (`id`, `name`) VALUES
	(1, 'Business card'),
	(2, 'Poster'),
	(3, 'Door signage'),
	(4, 'Brochure'),
	(5, 'Flyers'),
	(6, 'Bunting'),
	(7, 'Banner'),
	(8, 'Envelope '),
	(9, 'Letterhead'),
	(10, 'Logo'),
	(11, 'T-Shirt'),
	(12, 'Rubber Stamp'),
	(13, 'Advertisement');
/*!40000 ALTER TABLE `project_name` ENABLE KEYS */;

-- Dumping structure for table serba.staff_leave
CREATE TABLE IF NOT EXISTS `staff_leave` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `req_id` int(11) DEFAULT NULL,
  `req_name` varchar(255) NOT NULL,
  `description` varchar(1000) NOT NULL,
  `type` varchar(255) NOT NULL,
  `status_flag` int(11) NOT NULL DEFAULT 0 COMMENT '0 - Pending   1 - Approved  2 - Rejected',
  `date_start` datetime NOT NULL,
  `date_end` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- Dumping data for table serba.staff_leave: ~0 rows (approximately)
/*!40000 ALTER TABLE `staff_leave` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff_leave` ENABLE KEYS */;

-- Dumping structure for table serba.user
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
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8;

-- Dumping data for table serba.user: ~27 rows (approximately)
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
	(18, 'officer', 'testjap', 'officer', NULL, 'dsd', 'efdf', NULL, 2, 7, 'fdgx', 'fsfarhana25@gmail.com', 0, 1, 0, 1, '2020-09-25 00:08:29', '2020-11-15 21:31:05', '', '', '', '', ''),
	(24, 'user', 'user', 'user', NULL, 'Nazirul Akmal Sidek', 'fsd', NULL, NULL, NULL, '', 'user@gmail.com', 0, 1, 0, NULL, '2020-09-27 13:23:35', '2020-11-15 14:46:58', 'Ahmad Nifsu', 'Fatin Zaibo', '12356', 'Bukit Beruntung', '40150'),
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
	(42, '', 'cjndjcn', 'user', NULL, 'fatin', 'xsdxd', NULL, NULL, NULL, '', 'dhsbdhj@gmail.com', 0, 1, 0, NULL, '2020-10-27 23:28:48', '2020-10-27 23:28:48', '', '', '', '', ''),
	(43, '', 'kaka', 'admin', NULL, 'kaka azraf', 'Designer', NULL, NULL, NULL, '', 'kaka@gmail.com', 0, 1, 0, NULL, '2020-11-08 23:40:44', '2020-11-08 23:40:44', '', '', '', '', ''),
	(44, '', 'jamal', 'user', NULL, 'jamal hamid bin roga', 'Marketing Executive', NULL, NULL, NULL, '', 'jamal@gmail.com', 0, 1, 0, 1, '2020-11-09 00:04:31', '2020-11-09 00:04:31', '', '', '', '', '');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IF(@OLD_FOREIGN_KEY_CHECKS IS NULL, 1, @OLD_FOREIGN_KEY_CHECKS) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
