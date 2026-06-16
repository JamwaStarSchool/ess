-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 11, 2025 at 03:11 PM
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
-- Database: `yian`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin01', 'adminpass');

-- --------------------------------------------------------

--
-- Table structure for table `admin_diary`
--

CREATE TABLE `admin_diary` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `event_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `class_to_join` varchar(50) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `parent_phone` varchar(20) NOT NULL,
  `results_file` varchar(255) DEFAULT NULL,
  `photo_file` varchar(255) DEFAULT NULL,
  `about_student` text DEFAULT NULL,
  `school_response` text DEFAULT NULL,
  `application_status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `student_name`, `class_to_join`, `gender`, `parent_phone`, `results_file`, `photo_file`, `about_student`, `school_response`, `application_status`, `created_at`) VALUES
(1, 'brian lemayian', 'Grade 5', 'Male', '0797753137', '', '', 'a good boy', NULL, 'Pending', '2025-04-28 17:09:46'),
(2, 'abigae wangui', 'Grade 9', 'Female', '0797753137', '', '', 'Agood obidient girl', NULL, 'Pending', '2025-04-28 17:10:52'),
(3, 'Nevill Okelo', 'Grade 7', 'Male', '0712345678', '', '', 'Good boy', 'come on monday 3/5/2025', 'Approved', '2025-04-28 18:22:31');

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(11) NOT NULL,
  `class` varchar(50) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `posted_by` varchar(100) DEFAULT NULL,
  `posted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class` varchar(50) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent') DEFAULT 'Absent',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `class`, `attendance_date`, `status`, `created_at`) VALUES
(1, 1, 'Grade 7', '2025-04-29', 'Present', '2025-04-29 06:45:01'),
(2, 3, 'Grade 7', '2025-04-29', 'Present', '2025-04-29 06:45:01'),
(3, 1, 'Grade 7', '2025-04-29', 'Present', '2025-04-29 13:30:25'),
(4, 3, 'Grade 7', '2025-04-29', 'Present', '2025-04-29 13:30:25');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_records`
--

CREATE TABLE `attendance_records` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `term` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `calendar`
--

CREATE TABLE `calendar` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calendar`
--

INSERT INTO `calendar` (`id`, `event_name`, `event_date`, `event_type`, `created_at`) VALUES
(1, 'School Opening', '2025-01-10', 'Opening Date', '2025-04-25 23:18:22'),
(2, 'Mid-Term Break', '2025-03-15', 'Half-Term', '2025-04-25 23:18:22'),
(3, 'Exams Start', '2025-05-01', 'Exams', '2025-04-25 23:18:22'),
(4, 'Exams End', '2025-05-15', 'Exams', '2025-04-25 23:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `diary`
--

CREATE TABLE `diary` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diary`
--

INSERT INTO `diary` (`id`, `date`, `title`, `content`, `created_at`) VALUES
(1, '2025-01-10', 'School Opening', 'The new term starts today with all students reporting to school.', '2025-04-25 23:18:22'),
(2, '2025-03-15', 'Mid-Term Break', 'Students break for half-term holidays today.', '2025-04-25 23:18:22'),
(3, '2025-05-01', 'Exams Start', 'Exams commence today for all classes.', '2025-04-25 23:18:22'),
(4, '2025-05-15', 'Exams End', 'Exams end today. Grading and results preparation begin.', '2025-04-25 23:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `diary_bookings`
--

CREATE TABLE `diary_bookings` (
  `id` int(11) NOT NULL,
  `admin_tasks` text DEFAULT NULL,
  `task_date` date DEFAULT NULL,
  `reminder_sent` enum('Yes','No') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diary_bookings`
--

INSERT INTO `diary_bookings` (`id`, `admin_tasks`, `task_date`, `reminder_sent`) VALUES
(1, 'Prepare teacher meeting agenda', '2025-04-30', 'No'),
(2, 'Finalize sports day event details', '2025-06-14', 'No');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `event_title` varchar(255) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_title`, `event_date`, `event_description`) VALUES
(1, 'Sports Day', '2025-05-15', 'Annual sports competition for all classes.'),
(2, 'End Term Exams', '2025-06-10', 'Start of End Term 2 Examinations.'),
(3, 'opening  Day', '2025-04-29', 'All students to report back to school');

-- --------------------------------------------------------

--
-- Table structure for table `events_calendar`
--

CREATE TABLE `events_calendar` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `creator_role` enum('Teacher','Admin') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events_calendar`
--

INSERT INTO `events_calendar` (`id`, `event_name`, `description`, `event_date`, `creator_role`) VALUES
(1, 'Science Fair', 'Annual science exhibition', '2025-05-01', 'Teacher'),
(2, 'Sports Day', 'Inter-school sports competition', '2025-06-15', 'Admin');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `department` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `description`, `department`, `amount`, `expense_date`, `created_at`) VALUES
(1, 'set books', 'Academics', 7000.00, '2025-04-29', '2025-04-27 21:21:47'),
(2, 'fuel for the school van', 'Transport', 4000.00, '2025-04-27', '2025-04-27 21:22:17');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `class` varchar(50) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL,
  `balance` decimal(10,2) DEFAULT NULL,
  `week` varchar(50) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `student_name`, `class`, `amount_paid`, `balance`, `week`, `payment_date`, `created_at`) VALUES
(1, 'Brian Lemayian', 'Grade 4', 5000.00, 2000.00, 'Week 1', '2025-01-10', '2025-04-25 23:18:22'),
(2, 'Jackline Kajuju', 'Grade 5', 6000.00, 1500.00, 'Week 1', '2025-01-12', '2025-04-25 23:18:22'),
(3, 'David Kiprotich', 'Grade 3', 4500.00, 1000.00, 'Week 2', '2025-01-15', '2025-04-25 23:18:22'),
(4, 'Grace Muli', 'Grade 2', 5000.00, 2500.00, 'Week 2', '2025-01-16', '2025-04-25 23:18:22'),
(5, 'John Mwangi', 'Grade 6', 7000.00, 1000.00, 'Week 3', '2025-01-17', '2025-04-25 23:18:22'),
(6, 'Faith Wambui', 'Grade 7', 4500.00, 2000.00, 'Week 3', '2025-01-18', '2025-04-25 23:18:22'),
(7, 'Jesse Mwangi', 'Grade 8', 5500.00, 1500.00, 'Week 4', '2025-01-20', '2025-04-25 23:18:22'),
(8, 'Joyce Njeri', 'Grade 9', 6500.00, 1200.00, 'Week 4', '2025-01-22', '2025-04-25 23:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `fee_records`
--

CREATE TABLE `fee_records` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) DEFAULT NULL,
  `term` varchar(50) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `amount_due` decimal(10,2) DEFAULT 0.00,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_mode` varchar(50) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `receipt_number` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_records`
--

INSERT INTO `fee_records` (`id`, `student_name`, `class`, `term`, `year`, `amount_due`, `amount_paid`, `balance`, `payment_mode`, `payment_date`, `receipt_number`, `created_at`) VALUES
(1, 'brian brian', 'Grade 7', 'Term 1', '2025', 7000.00, 5000.00, 2000.00, 'Cash', '2025-04-28', 'JAMWA-2025-15381', '2025-04-28 08:09:18');

-- --------------------------------------------------------

--
-- Table structure for table `financial_summary`
--

CREATE TABLE `financial_summary` (
  `id` int(11) NOT NULL,
  `total_income` decimal(12,2) NOT NULL,
  `total_expenses` decimal(12,2) NOT NULL,
  `net_balance` decimal(12,2) NOT NULL,
  `report_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `financial_summary`
--

INSERT INTO `financial_summary` (`id`, `total_income`, `total_expenses`, `net_balance`, `report_date`) VALUES
(1, 500000.00, 150000.00, 350000.00, '2025-04-27');

-- --------------------------------------------------------

--
-- Table structure for table `grade1_fees`
--

CREATE TABLE `grade1_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grade2_fees`
--

CREATE TABLE `grade2_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grade3_fees`
--

CREATE TABLE `grade3_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grade4_fees`
--

CREATE TABLE `grade4_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grade5_fees`
--

CREATE TABLE `grade5_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grade6_fees`
--

CREATE TABLE `grade6_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grade6_fees`
--

INSERT INTO `grade6_fees` (`student_name`, `class`, `term`, `year`, `amount_paid`, `balance`, `payment_date`) VALUES
('lema', 'Grade 6', 'Term 1', '2025', 4000.00, 3000.00, '2025-05-01');

-- --------------------------------------------------------

--
-- Table structure for table `grade7_fees`
--

CREATE TABLE `grade7_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grade7_fees`
--

INSERT INTO `grade7_fees` (`student_name`, `class`, `term`, `year`, `amount_paid`, `balance`, `payment_date`) VALUES
('brian brian', 'Grade 7', 'Term 1', '2025', 8000.00, 2000.00, '2025-05-01');

-- --------------------------------------------------------

--
-- Table structure for table `grade8_fees`
--

CREATE TABLE `grade8_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `grade9_fees`
--

CREATE TABLE `grade9_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `health`
--

CREATE TABLE `health` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `health_condition` varchar(255) DEFAULT NULL,
  `vaccination_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health`
--

INSERT INTO `health` (`id`, `student_name`, `health_condition`, `vaccination_status`, `created_at`) VALUES
(1, 'Brian Lemayian', 'Asthma', 'Up-to-date', '2025-04-25 23:18:22'),
(2, 'Jackline Kajuju', 'None', 'Up-to-date', '2025-04-25 23:18:22'),
(3, 'David Kiprotich', 'None', 'Up-to-date', '2025-04-25 23:18:22'),
(4, 'Grace Muli', 'None', 'Up-to-date', '2025-04-25 23:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `health_check`
--

CREATE TABLE `health_check` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `health_status` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_check`
--

INSERT INTO `health_check` (`id`, `student_name`, `class`, `health_status`) VALUES
(1, 'Brian Lemayian', 'Grade 5', 'No issues detected'),
(2, 'Jackline Kajuju', 'Grade 6', 'Flu symptoms detected');

-- --------------------------------------------------------

--
-- Table structure for table `health_records`
--

CREATE TABLE `health_records` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `term` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `health_status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `learning_materials`
--

CREATE TABLE `learning_materials` (
  `id` int(11) NOT NULL,
  `class` varchar(50) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_by` varchar(100) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `learning_materials`
--

INSERT INTO `learning_materials` (`id`, `class`, `subject`, `title`, `description`, `file_path`, `uploaded_by`, `uploaded_at`) VALUES
(1, 'Grade 7', 'computer', 'database', 'access', 'carbdb (1).sql', 'brian lemayian', '2025-04-27 14:10:33'),
(2, 'Grade 6', 'kiswahili', 'fasihi', '', '17881-grade-9-rationalized-pre-technical-schemes-of-work-term-2.docx', 'brian lemayian', '2025-04-29 13:32:50');

-- --------------------------------------------------------

--
-- Table structure for table `lunch_fees_records`
--

CREATE TABLE `lunch_fees_records` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lunch_fees_records`
--

INSERT INTO `lunch_fees_records` (`student_name`, `class`, `term`, `year`, `amount_paid`, `balance`, `payment_date`) VALUES
('lema', 'Grade 9', 'Term 1', '2025', 1000.00, 2000.00, '2025-04-16');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `parent_name` varchar(255) NOT NULL,
  `parent_phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `parent_name`, `parent_phone`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Alice Mwangi', '0700432109', 'Inquiry on Fee Payments', 'Can I get details on fee payments?', 'read', '2025-04-25 23:18:22'),
(2, 'John Kiprotich', '0700678901', 'School Opening', 'When is the school opening for next term?', 'unread', '2025-04-25 23:18:22'),
(3, 'Mary Kajuju', '0700102345', 'Teacher Inquiry', 'Can I meet with Ms. Akinyi regarding my child?', 'replied', '2025-04-25 23:18:22'),
(4, 'James Muli', '0700765432', 'Medical Concern', 'My child has asthma. Can you take necessary precautions?', 'unread', '2025-04-25 23:18:22');

-- --------------------------------------------------------

--
-- Table structure for table `new_entrants`
--

CREATE TABLE `new_entrants` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `parent_phone` varchar(20) NOT NULL,
  `class_to_join` varchar(50) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `result_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `online_classes`
--

CREATE TABLE `online_classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) DEFAULT NULL,
  `subject` varchar(50) DEFAULT NULL,
  `meeting_link` varchar(255) DEFAULT NULL,
  `teacher_name` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `platform` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `class_date` date DEFAULT NULL,
  `class_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `online_classes`
--

INSERT INTO `online_classes` (`id`, `class_name`, `subject`, `meeting_link`, `teacher_name`, `title`, `platform`, `description`, `class_date`, `class_time`) VALUES
(1, 'Grade 5', 'Mathematics', 'https://zoomlink.com/abc123', 'Brian Lemayian', NULL, NULL, NULL, NULL, NULL),
(2, 'Grade 6', 'Science', 'https://zoomlink.com/xyz456', 'Jackline Kajuju', NULL, NULL, NULL, NULL, NULL),
(3, 'Grade 7', 'maths', 'https://zoom.us/j/1234567890?pwd=abcd1234efgh5678', 'brian lemayian', 'numbers', 'Zoom', 'join with sets', '2025-04-29', '17:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `parent_contacts`
--

CREATE TABLE `parent_contacts` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `parent_phone` varchar(20) NOT NULL,
  `class` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parent_contacts`
--

INSERT INTO `parent_contacts` (`id`, `student_name`, `parent_phone`, `class`) VALUES
(1, 'brian brian', '0797753137', 'Grade 7'),
(2, 'Abigael wangui', '0721688107', 'Grade 9');

-- --------------------------------------------------------

--
-- Table structure for table `parent_messages`
--

CREATE TABLE `parent_messages` (
  `id` int(11) NOT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `parent_phone` varchar(20) DEFAULT NULL,
  `message_content` text DEFAULT NULL,
  `status` enum('Unread','Read') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `playgroup_fees`
--

CREATE TABLE `playgroup_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pp1_fees`
--

CREATE TABLE `pp1_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pp2_fees`
--

CREATE TABLE `pp2_fees` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `principal_remarks`
--

CREATE TABLE `principal_remarks` (
  `id` int(11) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `remark` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `principal_remarks`
--

INSERT INTO `principal_remarks` (`id`, `class`, `term`, `remark`, `created_at`) VALUES
(1, 'Grade 7', 'Term 1', 'work hard in pretechnoical avarage below avarage\r\nbrian brian has perfomed well\r\nlema lema has a problem in  ca/s', '2025-04-28 20:04:14');

-- --------------------------------------------------------

--
-- Table structure for table `receipts`
--

CREATE TABLE `receipts` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_class` varchar(50) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `balance` decimal(10,2) NOT NULL,
  `receipt_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class` varchar(50) DEFAULT NULL,
  `term` varchar(20) DEFAULT NULL,
  `year` int(11) DEFAULT 2025,
  `math` int(11) DEFAULT 0,
  `english` int(11) DEFAULT 0,
  `kiswahili` int(11) DEFAULT 0,
  `science` int(11) DEFAULT 0,
  `agriculture` int(11) DEFAULT 0,
  `pretechnical` int(11) DEFAULT 0,
  `creativearts` int(11) DEFAULT 0,
  `sst` int(11) DEFAULT 0,
  `cre` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `average` float DEFAULT 0,
  `feedback` text DEFAULT NULL,
  `approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `student_id`, `class`, `term`, `year`, `math`, `english`, `kiswahili`, `science`, `agriculture`, `pretechnical`, `creativearts`, `sst`, `cre`, `total`, `average`, `feedback`, `approved`) VALUES
(1, 1, 'Grade 7', 'Term 1', 0, 60, 50, 70, 0, 0, 0, 0, 65, 70, 315, 35, NULL, 1),
(2, 3, 'Grade 7', 'Term 1', 0, 74, 67, 83, 0, 0, 0, 0, 89, 76, 389, 43.2222, NULL, 1),
(3, 1, 'Grade 7', 'Term 1', 2025, 50, 79, 87, 65, 89, 76, 88, 90, 50, 674, 74.8889, NULL, 1),
(4, 3, 'Grade 7', 'Term 1', 2025, 70, 87, 90, 56, 78, 72, 59, 78, 70, 660, 73.3333, NULL, 1),
(5, 1, 'Grade 7', 'Term 2', 2025, 70, 0, 0, 0, 0, 0, 0, 0, 0, 70, 70, NULL, 0),
(6, 3, 'Grade 7', 'Term 2', 2025, 80, 0, 0, 0, 0, 0, 0, 0, 0, 80, 80, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `school_settings`
--

CREATE TABLE `school_settings` (
  `id` int(11) NOT NULL,
  `logo_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_settings`
--

INSERT INTO `school_settings` (`id`, `logo_path`) VALUES
(1, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `parent_phone` varchar(20) DEFAULT NULL,
  `approval_status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_name`, `password`, `gender`, `class`, `parent_phone`, `approval_status`, `created_at`) VALUES
(1, 'brian brian', '$2y$10$Ai4La.5.qArVHq71RgNB8OjMpF2ypZEDxvOO1aFpeRpUr7oQ4OgM6', 'Male', 'Grade 7', '0797753137', 'Approved', '2025-04-27 12:10:38'),
(3, 'lema', '', 'Male', 'Grade 7', '0712345678', 'Pending', '2025-04-29 06:39:38');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `class_teach` text DEFAULT NULL,
  `subject_teach` text DEFAULT NULL,
  `department_incharge` varchar(100) DEFAULT NULL,
  `class_incharge` varchar(50) DEFAULT NULL,
  `approval_status` varchar(20) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `name`, `email`, `password`, `phone`, `role`, `class_teach`, `subject_teach`, `department_incharge`, `class_incharge`, `approval_status`, `created_at`) VALUES
(1, '[value-2]', '[value-3]', '[value-4]', '[value-5]', '[value-6]', '[value-7]', '[value-8]', '[value-9]', '[value-10]', '[value-11]', '0000-00-00 00:00:00'),
(2, 'brian lemayian', 'briankaruna1@gmail.com', '$2y$10$1qiztkfvdeh5.2jGj5ZG4.W1QAciYp169xFqkKurbYO.EXB/KjPhm', NULL, NULL, '', NULL, NULL, NULL, 'Approved', '2025-04-27 11:56:00');

-- --------------------------------------------------------

--
-- Table structure for table `transport_fees_records`
--

CREATE TABLE `transport_fees_records` (
  `student_name` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` varchar(20) NOT NULL,
  `year` year(4) NOT NULL,
  `amount_paid` decimal(10,2) DEFAULT 0.00,
  `balance` decimal(10,2) DEFAULT 0.00,
  `payment_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `name`, `email`, `phone`, `created_at`) VALUES
(1, 'admin01', 'adminpass', 'admin', 'Tr. Brian Lemayian', 'brian@jamwa.com', '0700123456', '2025-04-25 23:18:22'),
(2, 'teacher01', 'teacherpass', 'teacher', 'Ms. Akinyi', 'akinyi@jamwa.com', '0700765432', '2025-04-25 23:18:22'),
(3, 'teacher02', 'teacherpass', 'teacher', 'Mr. Kiplagat', 'kiplagat@jamwa.com', '0700891234', '2025-04-25 23:18:22'),
(4, 'student01', 'studentpass', 'student', 'Brian Lemayian', 'brian@jamwa.com', '0700123456', '2025-04-25 23:18:22'),
(5, 'student02', 'studentpass', 'student', 'Jackline Kajuju', 'jackline@jamwa.com', '0700345678', '2025-04-25 23:18:22'),
(6, 'student03', 'studentpass', 'student', 'David Kiprotich', 'david@jamwa.com', '0700987654', '2025-04-25 23:18:22'),
(7, 'student04', 'studentpass', 'student', 'Grace Muli', 'grace@jamwa.com', '0700788765', '2025-04-25 23:18:22'),
(8, 'student05', 'studentpass', 'student', 'John Mwangi', 'john@jamwa.com', '0700456123', '2025-04-25 23:18:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_diary`
--
ALTER TABLE `admin_diary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `calendar`
--
ALTER TABLE `calendar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diary`
--
ALTER TABLE `diary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diary_bookings`
--
ALTER TABLE `diary_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events_calendar`
--
ALTER TABLE `events_calendar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fee_records`
--
ALTER TABLE `fee_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `financial_summary`
--
ALTER TABLE `financial_summary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health`
--
ALTER TABLE `health`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health_check`
--
ALTER TABLE `health_check`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `health_records`
--
ALTER TABLE `health_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `learning_materials`
--
ALTER TABLE `learning_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `new_entrants`
--
ALTER TABLE `new_entrants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `online_classes`
--
ALTER TABLE `online_classes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent_contacts`
--
ALTER TABLE `parent_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent_messages`
--
ALTER TABLE `parent_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `principal_remarks`
--
ALTER TABLE `principal_remarks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class` (`class`,`term`);

--
-- Indexes for table `receipts`
--
ALTER TABLE `receipts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `school_settings`
--
ALTER TABLE `school_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_diary`
--
ALTER TABLE `admin_diary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `attendance_records`
--
ALTER TABLE `attendance_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `calendar`
--
ALTER TABLE `calendar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `diary`
--
ALTER TABLE `diary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `diary_bookings`
--
ALTER TABLE `diary_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `events_calendar`
--
ALTER TABLE `events_calendar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `fee_records`
--
ALTER TABLE `fee_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `financial_summary`
--
ALTER TABLE `financial_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `health`
--
ALTER TABLE `health`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `health_check`
--
ALTER TABLE `health_check`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `health_records`
--
ALTER TABLE `health_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `learning_materials`
--
ALTER TABLE `learning_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `new_entrants`
--
ALTER TABLE `new_entrants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `online_classes`
--
ALTER TABLE `online_classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parent_contacts`
--
ALTER TABLE `parent_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `parent_messages`
--
ALTER TABLE `parent_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `principal_remarks`
--
ALTER TABLE `principal_remarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `receipts`
--
ALTER TABLE `receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_records`
--
ALTER TABLE `attendance_records`
  ADD CONSTRAINT `attendance_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `health_records`
--
ALTER TABLE `health_records`
  ADD CONSTRAINT `health_records_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
