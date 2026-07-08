-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 08, 2026 at 08:56 AM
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
-- Database: `fixed`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` varchar(255) DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'Logged out of the system', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-07-08 06:42:04'),
(2, 3, 'Logged into the system', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', '2026-07-08 06:42:43');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `fullname` varchar(150) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`) VALUES
(1, 'Internet Programming', NULL),
(2, 'Structured Programming', NULL),
(3, 'Database Systems', NULL),
(4, 'Computer Networks', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `department_id` int(11) DEFAULT NULL,
  `course_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `department_id`, `course_name`) VALUES
(1, 1, 'Bachelor of Computer Science'),
(2, 2, 'Bachelor of Information Technology'),
(3, 3, 'Bachelor of Software Engineering'),
(4, 4, 'Bachelor of Business Administration'),
(5, 5, 'Bachelor of Commerce'),
(6, 6, 'Bachelor of Civil Engineering'),
(7, 7, 'Bachelor of Mechanical Engineering');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `department_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `faculty_id`, `department_name`) VALUES
(1, 1, 'Computer Science'),
(2, 1, 'Information Technology'),
(3, 1, 'Software Engineering'),
(4, 2, 'Business Administration'),
(5, 2, 'Accounting'),
(6, 3, 'Civil Engineering'),
(7, 3, 'Mechanical Engineering'),
(8, 4, 'Education');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `exam_code` varchar(50) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `instructions` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `total_marks` int(11) DEFAULT NULL,
  `pass_mark` int(11) DEFAULT NULL,
  `status` enum('Draft','Published','Closed') DEFAULT 'Draft',
  `start_time` datetime DEFAULT NULL,
  `end_time` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_questions` int(11) DEFAULT 10,
  `randomize_questions` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `exam_code`, `title`, `description`, `instructions`, `category_id`, `duration`, `total_marks`, `pass_mark`, `status`, `start_time`, `end_time`, `created_by`, `created_at`, `total_questions`, `randomize_questions`) VALUES
(1, 'BIT3202', 'CAT 1', 'Do Your Best', 'Dont Copy', 1, 2, 3, 3, 'Published', '2026-07-07 22:57:00', '2026-07-07 22:00:00', 2, '2026-07-07 19:57:42', 3, 1),
(2, 'BUCU0011', 'cat 2', 'uu', 'h8uh8', 2, 4, 4, 4, 'Published', '2026-07-07 23:01:00', '2026-07-07 23:03:00', 2, '2026-07-07 20:01:42', 4, 1),
(3, 'uiuhiu', 'inun', 'iuiu', 'ibiu', 1, 2, 2, 2, 'Published', '2026-07-07 23:15:00', '2026-07-07 23:17:00', 2, '2026-07-07 20:14:31', 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `exam_attempts`
--

CREATE TABLE `exam_attempts` (
  `id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `started_at` datetime DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `duration_taken` int(11) DEFAULT NULL,
  `status` enum('In Progress','Submitted','Timed Out') DEFAULT 'In Progress',
  `score` decimal(5,2) DEFAULT 0.00,
  `percentage` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_attempts`
--

INSERT INTO `exam_attempts` (`id`, `exam_id`, `student_id`, `started_at`, `submitted_at`, `duration_taken`, `status`, `score`, `percentage`) VALUES
(1, 3, 1, '2026-07-08 09:43:00', '2026-07-08 09:43:09', NULL, 'Submitted', 2.00, 100.00);

-- --------------------------------------------------------

--
-- Table structure for table `exam_attempt_questions`
--

CREATE TABLE `exam_attempt_questions` (
  `id` int(11) NOT NULL,
  `attempt_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `question_order` int(11) NOT NULL,
  `marks` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_attempt_questions`
--

INSERT INTO `exam_attempt_questions` (`id`, `attempt_id`, `question_id`, `question_order`, `marks`, `created_at`) VALUES
(1, 1, 5, 1, 1, '2026-07-08 06:43:00'),
(2, 1, 3, 2, 1, '2026-07-08 06:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `faculties`
--

CREATE TABLE `faculties` (
  `id` int(11) NOT NULL,
  `faculty_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculties`
--

INSERT INTO `faculties` (`id`, `faculty_name`, `description`) VALUES
(1, 'School of Computing', 'Computing Programs'),
(2, 'School of Business', 'Business Programs'),
(3, 'School of Engineering', 'Engineering Programs'),
(4, 'School of Education', 'Education Programs');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `question` text DEFAULT NULL,
  `marks` int(11) DEFAULT 1,
  `difficulty` enum('Easy','Medium','Hard') DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `category_id`, `question`, `marks`, `difficulty`, `created_by`, `created_at`) VALUES
(1, 1, 'What does PHP stand for?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(2, 1, 'Which symbol is used to declare a variable in PHP?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(3, 1, 'Which function starts a session in PHP?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(4, 1, 'Which HTTP method is more secure for submitting passwords?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(5, 1, 'Which extension is used for PHP files?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(6, 3, 'Which SQL statement retrieves data from a table?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(7, 3, 'Which key uniquely identifies each record?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(8, 3, 'Which SQL command inserts new records?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(9, 3, 'Which SQL clause filters records?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(10, 3, 'Which normal form removes partial dependency?', 1, 'Medium', 1, '2026-07-07 13:55:01'),
(11, 4, 'What does LAN stand for?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(12, 4, 'Which device routes packets between networks?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(13, 4, 'Which protocol is used to browse websites?', 1, 'Easy', 1, '2026-07-07 13:55:01'),
(14, 4, 'What is the default port number for HTTP?', 1, 'Medium', 1, '2026-07-07 13:55:01'),
(15, 4, 'Which OSI layer is responsible for routing?', 1, 'Medium', 1, '2026-07-07 13:55:01'),
(18, 1, 'What does HTML stand for?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(19, 1, 'Which HTML tag is used to create a hyperlink?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(20, 1, 'Which HTML tag inserts an image?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(21, 1, 'Which HTML element is used for the largest heading?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(22, 1, 'Which CSS property changes the text color?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(23, 1, 'Which CSS property changes the background color?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(24, 1, 'Which CSS property makes text bold?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(25, 1, 'Which JavaScript keyword declares a variable?', 1, 'Easy', 1, '2026-07-07 20:08:45'),
(26, 1, 'Which operator compares value and data type?', 1, 'Easy', 1, '2026-07-07 20:08:46'),
(27, 1, 'Which event occurs when a button is clicked?', 1, 'Easy', 1, '2026-07-07 20:08:46'),
(28, 2, 'Who developed the C programming language?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(29, 2, 'Which header file is required for printf()?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(30, 2, 'Which symbol ends every C statement?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(31, 2, 'Which function is the entry point of a C program?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(32, 2, 'Which keyword declares an integer variable?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(33, 2, 'Which operator is used for assignment?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(34, 2, 'Which loop executes at least once?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(35, 2, 'Which function reads formatted input?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(36, 2, 'Which keyword is used for decision making?', 1, 'Easy', 1, '2026-07-07 20:11:55'),
(37, 2, 'Which loop is best when the number of iterations is known?', 1, 'Easy', 1, '2026-07-07 20:11:55');

-- --------------------------------------------------------

--
-- Table structure for table `question_options`
--

CREATE TABLE `question_options` (
  `id` int(11) NOT NULL,
  `question_id` int(11) DEFAULT NULL,
  `option_label` char(1) DEFAULT NULL,
  `option_text` text DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question_options`
--

INSERT INTO `question_options` (`id`, `question_id`, `option_label`, `option_text`, `is_correct`) VALUES
(1, 1, 'A', 'Personal Home Page', 1),
(2, 1, 'B', 'Private Hypertext Processor', 0),
(3, 1, 'C', 'Professional HTML Page', 0),
(4, 1, 'D', 'Program Hyper Processor', 0),
(5, 2, 'A', '$', 1),
(6, 2, 'B', '#', 0),
(7, 2, 'C', '%', 0),
(8, 2, 'D', '@', 0),
(9, 3, 'A', 'session_begin()', 0),
(10, 3, 'B', 'start_session()', 0),
(11, 3, 'C', 'session_start()', 1),
(12, 3, 'D', 'begin_session()', 0),
(13, 4, 'A', 'GET', 0),
(14, 4, 'B', 'POST', 1),
(15, 4, 'C', 'PUT', 0),
(16, 4, 'D', 'DELETE', 0),
(17, 5, 'A', '.html', 0),
(18, 5, 'B', '.php', 1),
(19, 5, 'C', '.css', 0),
(20, 5, 'D', '.java', 0),
(21, 6, 'A', 'SELECT', 1),
(22, 6, 'B', 'UPDATE', 0),
(23, 6, 'C', 'INSERT', 0),
(24, 6, 'D', 'DELETE', 0),
(25, 7, 'A', 'Foreign Key', 0),
(26, 7, 'B', 'Primary Key', 1),
(27, 7, 'C', 'Unique Key', 0),
(28, 7, 'D', 'Candidate Key', 0),
(29, 8, 'A', 'UPDATE', 0),
(30, 8, 'B', 'ALTER', 0),
(31, 8, 'C', 'INSERT', 1),
(32, 8, 'D', 'CREATE', 0),
(33, 9, 'A', 'GROUP BY', 0),
(34, 9, 'B', 'WHERE', 1),
(35, 9, 'C', 'ORDER BY', 0),
(36, 9, 'D', 'HAVING', 0),
(37, 10, 'A', 'First Normal Form', 0),
(38, 10, 'B', 'Second Normal Form', 1),
(39, 10, 'C', 'Third Normal Form', 0),
(40, 10, 'D', 'BCNF', 0),
(41, 11, 'A', 'Local Area Network', 1),
(42, 11, 'B', 'Long Area Network', 0),
(43, 11, 'C', 'Logical Access Network', 0),
(44, 11, 'D', 'Large Access Network', 0),
(45, 12, 'A', 'Hub', 0),
(46, 12, 'B', 'Switch', 0),
(47, 12, 'C', 'Router', 1),
(48, 12, 'D', 'Bridge', 0),
(49, 13, 'A', 'SMTP', 0),
(50, 13, 'B', 'FTP', 0),
(51, 13, 'C', 'HTTP', 1),
(52, 13, 'D', 'POP3', 0),
(53, 14, 'A', '21', 0),
(54, 14, 'B', '25', 0),
(55, 14, 'C', '80', 1),
(56, 14, 'D', '443', 0),
(57, 15, 'A', 'Application', 0),
(58, 15, 'B', 'Transport', 0),
(59, 15, 'C', 'Network', 1),
(60, 15, 'D', 'Data Link', 0),
(69, 18, 'A', 'Hyper Text Markup Language', 1),
(70, 18, 'B', 'High Text Machine Language', 0),
(71, 18, 'C', 'Hyper Transfer Machine Language', 0),
(72, 18, 'D', 'Hyper Tool Markup Language', 0),
(73, 19, 'A', '<link>', 0),
(74, 19, 'B', '<a>', 1),
(75, 19, 'C', '<href>', 0),
(76, 19, 'D', '<url>', 0),
(77, 20, 'A', '<image>', 0),
(78, 20, 'B', '<img>', 1),
(79, 20, 'C', '<picture>', 0),
(80, 20, 'D', '<photo>', 0),
(81, 21, 'A', '<heading>', 0),
(82, 21, 'B', '<h6>', 0),
(83, 21, 'C', '<h1>', 1),
(84, 21, 'D', '<head>', 0),
(85, 22, 'A', 'font-style', 0),
(86, 22, 'B', 'background', 0),
(87, 22, 'C', 'color', 1),
(88, 22, 'D', 'text-align', 0),
(89, 23, 'A', 'background-color', 1),
(90, 23, 'B', 'font-color', 0),
(91, 23, 'C', 'color', 0),
(92, 23, 'D', 'bgcolor', 0),
(93, 24, 'A', 'font-weight', 1),
(94, 24, 'B', 'text-bold', 0),
(95, 24, 'C', 'font-style', 0),
(96, 24, 'D', 'weight', 0),
(97, 25, 'A', 'var', 1),
(98, 25, 'B', 'int', 0),
(99, 25, 'C', 'string', 0),
(100, 25, 'D', 'letvar', 0),
(101, 26, 'A', '==', 0),
(102, 26, 'B', '=', 0),
(103, 26, 'C', '===', 1),
(104, 26, 'D', '!=', 0),
(105, 27, 'A', 'onclick', 1),
(106, 27, 'B', 'onhover', 0),
(107, 27, 'C', 'onload', 0),
(108, 27, 'D', 'onchange', 0),
(109, 28, 'A', 'Dennis Ritchie', 1),
(110, 28, 'B', 'Bjarne Stroustrup', 0),
(111, 28, 'C', 'James Gosling', 0),
(112, 28, 'D', 'Guido van Rossum', 0),
(113, 29, 'A', 'stdio.h', 1),
(114, 29, 'B', 'stdlib.h', 0),
(115, 29, 'C', 'math.h', 0),
(116, 29, 'D', 'string.h', 0),
(117, 30, 'A', ';', 1),
(118, 30, 'B', ':', 0),
(119, 30, 'C', ',', 0),
(120, 30, 'D', '.', 0),
(121, 31, 'A', 'main()', 1),
(122, 31, 'B', 'start()', 0),
(123, 31, 'C', 'begin()', 0),
(124, 31, 'D', 'run()', 0),
(125, 32, 'A', 'int', 1),
(126, 32, 'B', 'integer', 0),
(127, 32, 'C', 'num', 0),
(128, 32, 'D', 'real', 0),
(129, 33, 'A', '=', 1),
(130, 33, 'B', '==', 0),
(131, 33, 'C', '!=', 0),
(132, 33, 'D', '<=', 0),
(133, 34, 'A', 'do...while', 1),
(134, 34, 'B', 'while', 0),
(135, 34, 'C', 'for', 0),
(136, 34, 'D', 'foreach', 0),
(137, 35, 'A', 'scanf()', 1),
(138, 35, 'B', 'printf()', 0),
(139, 35, 'C', 'gets()', 0),
(140, 35, 'D', 'puts()', 0),
(141, 36, 'A', 'if', 1),
(142, 36, 'B', 'loop', 0),
(143, 36, 'C', 'case', 0),
(144, 36, 'D', 'goto', 0),
(145, 37, 'A', 'for', 1),
(146, 37, 'B', 'while', 0),
(147, 37, 'C', 'do while', 0),
(148, 37, 'D', 'switch', 0);

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `attempt_id` int(11) DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `correct_answers` int(11) DEFAULT NULL,
  `wrong_answers` int(11) DEFAULT NULL,
  `unanswered` int(11) DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `percentage` decimal(5,2) DEFAULT NULL,
  `grade` char(2) DEFAULT NULL,
  `remark` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `attempt_id`, `total_questions`, `correct_answers`, `wrong_answers`, `unanswered`, `score`, `percentage`, `grade`, `remark`, `created_at`) VALUES
(1, 1, 2, 2, 0, 0, 2.00, 100.00, 'A', 'Passed', '2026-07-08 06:43:09');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `system_name` varchar(200) DEFAULT NULL,
  `institution_name` varchar(200) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `passing_percentage` int(11) DEFAULT NULL,
  `allow_multiple_attempts` tinyint(1) DEFAULT 0,
  `default_exam_duration` int(11) DEFAULT NULL,
  `maintenance_mode` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `system_name`, `institution_name`, `logo`, `passing_percentage`, `allow_multiple_attempts`, `default_exam_duration`, `maintenance_mode`) VALUES
(1, 'Online Examination System', 'Mount Kenya University', 'logo.png', 50, 0, 60, 0);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `admission_no` varchar(50) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT 'default.png',
  `faculty_id` int(11) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `year_of_study` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `admission_no`, `first_name`, `last_name`, `gender`, `dob`, `phone`, `photo`, `faculty_id`, `department_id`, `course_id`, `year_of_study`) VALUES
(1, 3, 'BSCCS/2025/39564', 'Abraham', 'Kibichii', 'Male', NULL, '72136485', 'default.png', NULL, NULL, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `student_answers`
--

CREATE TABLE `student_answers` (
  `id` int(11) NOT NULL,
  `attempt_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `selected_option_id` int(11) DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `marks_awarded` decimal(5,2) DEFAULT 0.00,
  `answered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_answers`
--

INSERT INTO `student_answers` (`id`, `attempt_id`, `question_id`, `selected_option_id`, `is_correct`, `marks_awarded`, `answered_at`) VALUES
(1, 1, 5, 18, 1, 1.00, '2026-07-08 06:43:09'),
(2, 1, 3, 11, 1, 1.00, '2026-07-08 06:43:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','student') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`, `status`, `last_login`, `created_at`) VALUES
(1, 'admin@example.com', '$2y$10$yLu/8Au.WZct4MfYOzu3YOFdNigRIa.BEPOKk1x/Lz7skQrtZt/DW', 'admin', 'active', '2026-07-07 16:44:18', '2026-07-07 13:41:30'),
(2, 'admin@gmail.com', '$2y$10$a4/hoUQcWGfcAD0TfMOQUORTCIHqekv0Cww5nJcT.YH5aE8Fot0J2', 'admin', 'active', '2026-07-07 20:41:25', '2026-07-07 13:45:44'),
(3, 'CLOZEABU@GMAIL.COM', '$2y$10$E9NJe.zFFDYCnYXmnYshf..npUUsCE4y4fC7P1dlPk09zZqGEVu4C', 'student', 'active', '2026-07-08 09:42:43', '2026-07-07 14:31:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_id` (`exam_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `exam_attempt_questions`
--
ALTER TABLE `exam_attempt_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attempt_id` (`attempt_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `faculties`
--
ALTER TABLE `faculties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `question_options`
--
ALTER TABLE `question_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `attempt_id` (`attempt_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admission_no` (`admission_no`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `student_answers`
--
ALTER TABLE `student_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attempt_id` (`attempt_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `selected_option_id` (`selected_option_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `exam_attempt_questions`
--
ALTER TABLE `exam_attempt_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculties`
--
ALTER TABLE `faculties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `question_options`
--
ALTER TABLE `question_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `student_answers`
--
ALTER TABLE `student_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`);

--
-- Constraints for table `departments`
--
ALTER TABLE `departments`
  ADD CONSTRAINT `departments_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `faculties` (`id`);

--
-- Constraints for table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `exams_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

--
-- Constraints for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD CONSTRAINT `exam_attempts_ibfk_1` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`),
  ADD CONSTRAINT `exam_attempts_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `exam_attempt_questions`
--
ALTER TABLE `exam_attempt_questions`
  ADD CONSTRAINT `exam_attempt_questions_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_attempt_questions_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `question_options`
--
ALTER TABLE `question_options`
  ADD CONSTRAINT `question_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `student_answers`
--
ALTER TABLE `student_answers`
  ADD CONSTRAINT `student_answers_ibfk_1` FOREIGN KEY (`attempt_id`) REFERENCES `exam_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`),
  ADD CONSTRAINT `student_answers_ibfk_3` FOREIGN KEY (`selected_option_id`) REFERENCES `question_options` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
