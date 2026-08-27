-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 27, 2026 at 09:10 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `training_center`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_name_ar` varchar(255) DEFAULT NULL,
  `category_code` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_name_ar`, `category_code`) VALUES
(1, 'MANAGEMENT', '', 'M'),
(2, 'INFORMATION TECHNOLOGY', '', 'T'),
(3, 'ENGINEERING', '', 'E'),
(4, 'FINANCE AND ACCOUNTING', '', 'F'),
(5, 'CAPACITY BUILDING', '', 'C'),
(6, 'SECURITY AND SAFETY', '', 'S'),
(7, 'PUBLIC AND POLITICS', '', 'P'),
(8, 'MEDICAL AND HEALTH', '', 'H'),
(9, 'OIL & GAS Specific', '', 'O');

-- --------------------------------------------------------

--
-- Table structure for table `course_categories`
--

CREATE TABLE `course_categories` (
  `course_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_name_ar` varchar(255) DEFAULT NULL,
  `customer_code` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer_contacts`
--

CREATE TABLE `customer_contacts` (
  `contact_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `position_ar` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `department_ar` varchar(255) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `event_instructors`
--

CREATE TABLE `event_instructors` (
  `event_instructor_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `agreed_daily_rate` decimal(12,2) NOT NULL,
  `agreed_days` decimal(8,2) NOT NULL,
  `total_agreed_amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `instructor_code` varchar(50) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `nationality_id` int(11) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `bio_ar` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_agreements`
--

CREATE TABLE `instructor_agreements` (
  `instructor_agreement_id` int(11) NOT NULL,
  `event_instructor_id` int(11) NOT NULL,
  `agreement_number` varchar(100) NOT NULL,
  `agreement_date` date NOT NULL,
  `language_code` varchar(10) NOT NULL DEFAULT 'EN',
  `agreement_content` longtext DEFAULT NULL,
  `agreement_file` varchar(255) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'DRAFT',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_courses`
--

CREATE TABLE `instructor_courses` (
  `instructor_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_experience`
--

CREATE TABLE `instructor_experience` (
  `experience_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `organization_name` varchar(255) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_payments`
--

CREATE TABLE `instructor_payments` (
  `instructor_payment_id` int(11) NOT NULL,
  `event_instructor_id` int(11) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency_code` varchar(10) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(50) DEFAULT NULL,
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `paid_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_qualifications`
--

CREATE TABLE `instructor_qualifications` (
  `instructor_qualification_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `qualification` varchar(255) NOT NULL,
  `major` varchar(255) DEFAULT NULL,
  `institution` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `graduation_year` year(4) DEFAULT NULL,
  `certificate_file` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructor_specializations`
--

CREATE TABLE `instructor_specializations` (
  `instructor_id` int(11) NOT NULL,
  `specialization_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `order_type_id` int(11) NOT NULL,
  `order_status_id` int(11) NOT NULL,
  `request_date` date NOT NULL,
  `source` varchar(50) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `request_details` text DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_statuses`
--

CREATE TABLE `order_statuses` (
  `order_status_id` int(11) NOT NULL,
  `status_name` varchar(100) NOT NULL,
  `status_name_ar` varchar(100) DEFAULT NULL,
  `status_code` varchar(50) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_statuses`
--

INSERT INTO `order_statuses` (`order_status_id`, `status_name`, `status_name_ar`, `status_code`, `sort_order`, `is_active`) VALUES
(1, 'NEW', 'جديد', 'NEW', 1, 1),
(2, 'IN PROGRESS', 'قيد التنفيذ', 'IN_PROGRESS', 2, 1),
(3, 'PENDING', 'قيد الانتظار', 'PENDING', 3, 1),
(4, 'COMPLETED', 'مكتمل', 'COMPLETED', 4, 1),
(5, 'CANCELLED', 'ملغي', 'CANCELLED', 5, 1),
(6, 'CLOSED', 'مغلق', 'CLOSED', 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_types`
--

CREATE TABLE `order_types` (
  `order_type_id` int(11) NOT NULL,
  `order_type_name` varchar(100) NOT NULL,
  `order_type_name_ar` varchar(100) DEFAULT NULL,
  `type_code` varchar(50) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_types`
--

INSERT INTO `order_types` (`order_type_id`, `order_type_name`, `order_type_name_ar`, `type_code`, `is_active`) VALUES
(1, 'QUOTATION', 'عرض سعر', 'QUOTATION', 1),
(2, 'LOGISTICS', 'الخدمات اللوجستية', 'LOGISTICS', 1),
(3, 'TRAINING INFORMATION', 'معلومات تدريبية', 'TRAINING_INFO', 1),
(4, 'ENQUIRY', 'استفسار', 'ENQUIRY', 1),
(5, 'CONSULTING', 'استشارات', 'CONSULTING', 1),
(6, 'OTHER SERVICES', 'خدمات أخرى', 'OTHER_SERVICES', 1),
(7, 'INTERNAL WORK', 'عمل داخلي', 'INTERNAL_WORK', 1);

-- --------------------------------------------------------

--
-- Table structure for table `participants`
--

CREATE TABLE `participants` (
  `participant_id` int(11) NOT NULL,
  `participant_code` varchar(50) DEFAULT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `full_name_ar` varchar(255) DEFAULT NULL,
  `national_id` varchar(100) DEFAULT NULL,
  `passport_number` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `mobile` varchar(50) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `nationality_id` int(11) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `participant_enrollments`
--

CREATE TABLE `participant_enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `employee_number` varchar(100) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `department` varchar(255) DEFAULT NULL,
  `enrollment_date` date DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'ENROLLED',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `quotation_id` int(11) NOT NULL,
  `quotation_number` varchar(50) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `contact_id` int(11) DEFAULT NULL,
  `quotation_date` date NOT NULL,
  `quotation_status_id` int(11) NOT NULL,
  `valid_until` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_courses`
--

CREATE TABLE `quotation_courses` (
  `quotation_course_id` int(11) NOT NULL,
  `quotation_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `duration` int(11) NOT NULL,
  `duration_unit` enum('HOURS','DAYS','WEEKS','MONTHS') NOT NULL DEFAULT 'DAYS'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_documents`
--

CREATE TABLE `quotation_documents` (
  `quotation_document_id` int(11) NOT NULL,
  `quotation_id` int(11) NOT NULL,
  `language_code` varchar(10) NOT NULL,
  `document_title` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quotation_statuses`
--

CREATE TABLE `quotation_statuses` (
  `quotation_status_id` int(11) NOT NULL,
  `status_name` varchar(100) NOT NULL,
  `status_name_ar` varchar(100) DEFAULT NULL,
  `status_code` varchar(50) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotation_statuses`
--

INSERT INTO `quotation_statuses` (`quotation_status_id`, `status_name`, `status_name_ar`, `status_code`, `sort_order`, `is_active`) VALUES
(1, 'DRAFT', 'مسودة', 'DRAFT', 1, 1),
(2, 'SENT', 'تم الإرسال', 'SENT', 2, 1),
(3, 'REVISED', 'معدل', 'REVISED', 3, 1),
(4, 'ACCEPTED', 'مقبول', 'ACCEPTED', 4, 1),
(5, 'REJECTED', 'مرفوض', 'REJECTED', 5, 1),
(6, 'EXPIRED', 'منتهي الصلاحية', 'EXPIRED', 6, 1),
(7, 'CANCELLED', 'ملغي', 'CANCELLED', 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `specializations`
--

CREATE TABLE `specializations` (
  `specialization_id` int(11) NOT NULL,
  `specialization_name` varchar(255) NOT NULL,
  `specialization_name_ar` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specializations`
--

INSERT INTO `specializations` (`specialization_id`, `specialization_name`, `specialization_name_ar`, `description`, `description_ar`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'PROJECT MANAGEMENT', 'إدارة المشاريع', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(2, 'LEADERSHIP', 'القيادة', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(3, 'RISK MANAGEMENT', 'إدارة المخاطر', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(4, 'OIL AND GAS', 'النفط والغاز', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(5, 'HEALTH AND SAFETY', 'الصحة والسلامة', NULL, NULL, 1, '2026-08-27 07:31:34', NULL),
(6, 'HUMAN RESOURCES', 'الموارد البشرية', NULL, NULL, 1, '2026-08-27 07:31:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `training_courses`
--

CREATE TABLE `training_courses` (
  `course_id` int(11) NOT NULL,
  `course_title` varchar(255) DEFAULT NULL,
  `course_title_ar` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ;

-- --------------------------------------------------------

--
-- Table structure for table `training_events`
--

CREATE TABLE `training_events` (
  `event_id` int(11) NOT NULL,
  `quotation_course_id` int(11) NOT NULL,
  `event_number` varchar(50) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `venue_id` int(11) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'PLANNED',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `training_groups`
--

CREATE TABLE `training_groups` (
  `group_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `group_number` varchar(50) NOT NULL,
  `group_name` varchar(255) DEFAULT NULL,
  `group_name_ar` varchar(255) DEFAULT NULL,
  `expected_participants` int(11) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'ACTIVE',
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `uq_category_code` (`category_code`),
  ADD UNIQUE KEY `uq_category_name` (`category_name`);

--
-- Indexes for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD PRIMARY KEY (`course_id`,`category_id`),
  ADD KEY `fk_course_categories_category` (`category_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `uq_customer_code` (`customer_code`);

--
-- Indexes for table `customer_contacts`
--
ALTER TABLE `customer_contacts`
  ADD PRIMARY KEY (`contact_id`),
  ADD KEY `fk_customer_contacts_customer` (`customer_id`);

--
-- Indexes for table `event_instructors`
--
ALTER TABLE `event_instructors`
  ADD PRIMARY KEY (`event_instructor_id`),
  ADD UNIQUE KEY `uq_event_instructor` (`event_id`,`instructor_id`),
  ADD KEY `idx_event_instructors_event` (`event_id`),
  ADD KEY `idx_event_instructors_instructor` (`instructor_id`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD UNIQUE KEY `uq_instructor_code` (`instructor_code`);

--
-- Indexes for table `instructor_agreements`
--
ALTER TABLE `instructor_agreements`
  ADD PRIMARY KEY (`instructor_agreement_id`),
  ADD UNIQUE KEY `uq_instructor_agreement_number` (`agreement_number`),
  ADD UNIQUE KEY `uq_agreement_event_instructor` (`event_instructor_id`);

--
-- Indexes for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  ADD PRIMARY KEY (`instructor_id`,`course_id`),
  ADD KEY `idx_instructor_courses_course` (`course_id`);

--
-- Indexes for table `instructor_experience`
--
ALTER TABLE `instructor_experience`
  ADD PRIMARY KEY (`experience_id`),
  ADD KEY `idx_instructor_experience_instructor` (`instructor_id`);

--
-- Indexes for table `instructor_payments`
--
ALTER TABLE `instructor_payments`
  ADD PRIMARY KEY (`instructor_payment_id`),
  ADD KEY `idx_instructor_payments_event_instructor` (`event_instructor_id`),
  ADD KEY `idx_instructor_payments_date` (`payment_date`);

--
-- Indexes for table `instructor_qualifications`
--
ALTER TABLE `instructor_qualifications`
  ADD PRIMARY KEY (`instructor_qualification_id`),
  ADD KEY `idx_instructor_qualifications_instructor` (`instructor_id`);

--
-- Indexes for table `instructor_specializations`
--
ALTER TABLE `instructor_specializations`
  ADD PRIMARY KEY (`instructor_id`,`specialization_id`),
  ADD KEY `fk_instructor_specializations_specialization` (`specialization_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `uq_order_number` (`order_number`),
  ADD KEY `idx_orders_customer` (`customer_id`),
  ADD KEY `idx_orders_contact` (`contact_id`),
  ADD KEY `idx_orders_type` (`order_type_id`),
  ADD KEY `idx_orders_status` (`order_status_id`),
  ADD KEY `idx_orders_assigned_to` (`assigned_to`);

--
-- Indexes for table `order_statuses`
--
ALTER TABLE `order_statuses`
  ADD PRIMARY KEY (`order_status_id`),
  ADD UNIQUE KEY `uq_order_status_code` (`status_code`);

--
-- Indexes for table `order_types`
--
ALTER TABLE `order_types`
  ADD PRIMARY KEY (`order_type_id`),
  ADD UNIQUE KEY `uq_order_type_code` (`type_code`);

--
-- Indexes for table `participants`
--
ALTER TABLE `participants`
  ADD PRIMARY KEY (`participant_id`),
  ADD UNIQUE KEY `uq_participant_code` (`participant_code`);

--
-- Indexes for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `uq_participant_group` (`participant_id`,`group_id`),
  ADD KEY `idx_enrollment_participant` (`participant_id`),
  ADD KEY `idx_enrollment_group` (`group_id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`quotation_id`),
  ADD UNIQUE KEY `uq_quotation_number` (`quotation_number`),
  ADD KEY `idx_quotation_order` (`order_id`),
  ADD KEY `idx_quotation_customer` (`customer_id`),
  ADD KEY `idx_quotation_contact` (`contact_id`),
  ADD KEY `fk_quotation_status_id` (`quotation_status_id`);

--
-- Indexes for table `quotation_courses`
--
ALTER TABLE `quotation_courses`
  ADD PRIMARY KEY (`quotation_course_id`),
  ADD UNIQUE KEY `uq_quotation_course` (`quotation_id`,`course_id`),
  ADD KEY `fk_quotation_courses_course` (`course_id`);

--
-- Indexes for table `quotation_documents`
--
ALTER TABLE `quotation_documents`
  ADD PRIMARY KEY (`quotation_document_id`),
  ADD UNIQUE KEY `uq_quotation_document_language` (`quotation_id`,`language_code`),
  ADD KEY `idx_quotation_documents_quotation` (`quotation_id`);

--
-- Indexes for table `quotation_statuses`
--
ALTER TABLE `quotation_statuses`
  ADD PRIMARY KEY (`quotation_status_id`),
  ADD UNIQUE KEY `uq_quotation_status_code` (`status_code`);

--
-- Indexes for table `specializations`
--
ALTER TABLE `specializations`
  ADD PRIMARY KEY (`specialization_id`),
  ADD UNIQUE KEY `uq_specialization_name` (`specialization_name`);

--
-- Indexes for table `training_courses`
--
ALTER TABLE `training_courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `training_events`
--
ALTER TABLE `training_events`
  ADD PRIMARY KEY (`event_id`),
  ADD UNIQUE KEY `uq_training_event_number` (`event_number`),
  ADD KEY `idx_events_quotation_course` (`quotation_course_id`),
  ADD KEY `idx_events_dates` (`start_date`,`end_date`);

--
-- Indexes for table `training_groups`
--
ALTER TABLE `training_groups`
  ADD PRIMARY KEY (`group_id`),
  ADD UNIQUE KEY `uq_group_number` (`group_number`),
  ADD UNIQUE KEY `uq_event_customer` (`event_id`,`customer_id`),
  ADD KEY `idx_groups_event` (`event_id`),
  ADD KEY `idx_groups_customer` (`customer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer_contacts`
--
ALTER TABLE `customer_contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_instructors`
--
ALTER TABLE `event_instructors`
  MODIFY `event_instructor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_agreements`
--
ALTER TABLE `instructor_agreements`
  MODIFY `instructor_agreement_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_experience`
--
ALTER TABLE `instructor_experience`
  MODIFY `experience_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_payments`
--
ALTER TABLE `instructor_payments`
  MODIFY `instructor_payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructor_qualifications`
--
ALTER TABLE `instructor_qualifications`
  MODIFY `instructor_qualification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_statuses`
--
ALTER TABLE `order_statuses`
  MODIFY `order_status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_types`
--
ALTER TABLE `order_types`
  MODIFY `order_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `participants`
--
ALTER TABLE `participants`
  MODIFY `participant_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `quotation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_courses`
--
ALTER TABLE `quotation_courses`
  MODIFY `quotation_course_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_documents`
--
ALTER TABLE `quotation_documents`
  MODIFY `quotation_document_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quotation_statuses`
--
ALTER TABLE `quotation_statuses`
  MODIFY `quotation_status_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `specializations`
--
ALTER TABLE `specializations`
  MODIFY `specialization_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `training_courses`
--
ALTER TABLE `training_courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_events`
--
ALTER TABLE `training_events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `training_groups`
--
ALTER TABLE `training_groups`
  MODIFY `group_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD CONSTRAINT `fk_course_categories_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `fk_course_categories_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_contacts`
--
ALTER TABLE `customer_contacts`
  ADD CONSTRAINT `fk_customer_contacts_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_instructors`
--
ALTER TABLE `event_instructors`
  ADD CONSTRAINT `fk_event_instructors_event` FOREIGN KEY (`event_id`) REFERENCES `training_events` (`event_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_event_instructors_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`);

--
-- Constraints for table `instructor_agreements`
--
ALTER TABLE `instructor_agreements`
  ADD CONSTRAINT `fk_instructor_agreements_event_instructor` FOREIGN KEY (`event_instructor_id`) REFERENCES `event_instructors` (`event_instructor_id`);

--
-- Constraints for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  ADD CONSTRAINT `fk_instructor_courses_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`),
  ADD CONSTRAINT `fk_instructor_courses_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_experience`
--
ALTER TABLE `instructor_experience`
  ADD CONSTRAINT `fk_instructor_experience_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_payments`
--
ALTER TABLE `instructor_payments`
  ADD CONSTRAINT `fk_instructor_payments_event_instructor` FOREIGN KEY (`event_instructor_id`) REFERENCES `event_instructors` (`event_instructor_id`);

--
-- Constraints for table `instructor_qualifications`
--
ALTER TABLE `instructor_qualifications`
  ADD CONSTRAINT `fk_instructor_qualifications_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_specializations`
--
ALTER TABLE `instructor_specializations`
  ADD CONSTRAINT `fk_instructor_specializations_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_instructor_specializations_specialization` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`specialization_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_contact` FOREIGN KEY (`contact_id`) REFERENCES `customer_contacts` (`contact_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_orders_status` FOREIGN KEY (`order_status_id`) REFERENCES `order_statuses` (`order_status_id`),
  ADD CONSTRAINT `fk_orders_type` FOREIGN KEY (`order_type_id`) REFERENCES `order_types` (`order_type_id`);

--
-- Constraints for table `participant_enrollments`
--
ALTER TABLE `participant_enrollments`
  ADD CONSTRAINT `fk_enrollment_group` FOREIGN KEY (`group_id`) REFERENCES `training_groups` (`group_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enrollment_participant` FOREIGN KEY (`participant_id`) REFERENCES `participants` (`participant_id`);

--
-- Constraints for table `quotations`
--
ALTER TABLE `quotations`
  ADD CONSTRAINT `fk_quotation_status_id` FOREIGN KEY (`quotation_status_id`) REFERENCES `quotation_statuses` (`quotation_status_id`),
  ADD CONSTRAINT `fk_quotations_contact` FOREIGN KEY (`contact_id`) REFERENCES `customer_contacts` (`contact_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_quotations_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_quotations_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE SET NULL;

--
-- Constraints for table `quotation_courses`
--
ALTER TABLE `quotation_courses`
  ADD CONSTRAINT `fk_quotation_courses_course` FOREIGN KEY (`course_id`) REFERENCES `training_courses` (`course_id`),
  ADD CONSTRAINT `fk_quotation_courses_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`quotation_id`) ON DELETE CASCADE;

--
-- Constraints for table `quotation_documents`
--
ALTER TABLE `quotation_documents`
  ADD CONSTRAINT `fk_quotation_documents_quotation` FOREIGN KEY (`quotation_id`) REFERENCES `quotations` (`quotation_id`) ON DELETE CASCADE;

--
-- Constraints for table `training_events`
--
ALTER TABLE `training_events`
  ADD CONSTRAINT `fk_training_events_quotation_course` FOREIGN KEY (`quotation_course_id`) REFERENCES `quotation_courses` (`quotation_course_id`);

--
-- Constraints for table `training_groups`
--
ALTER TABLE `training_groups`
  ADD CONSTRAINT `fk_training_groups_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `fk_training_groups_event` FOREIGN KEY (`event_id`) REFERENCES `training_events` (`event_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
