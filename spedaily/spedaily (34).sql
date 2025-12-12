-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 01, 2025 at 07:06 PM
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
-- Database: `spedaily`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_session`
--

CREATE TABLE `academic_session` (
  `session_id` int(11) NOT NULL,
  `session_name` varchar(50) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `session_status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic_session`
--

INSERT INTO `academic_session` (`session_id`, `session_name`, `start_date`, `end_date`, `created_at`, `session_status`) VALUES
(7, '2025/2026', '2025-11-02', '2025-11-30', '2025-11-01 16:46:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `class_id` int(11) NOT NULL,
  `class_name` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`class_id`, `class_name`) VALUES
(1, 'Topaz'),
(2, 'Emerald'),
(5, 'Silver');

-- --------------------------------------------------------

--
-- Table structure for table `classes_academic_session`
--

CREATE TABLE `classes_academic_session` (
  `id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `form_number` int(11) NOT NULL,
  `homeroom_teacher` varchar(100) DEFAULT NULL,
  `homeroom_teacher_ic` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes_academic_session`
--

INSERT INTO `classes_academic_session` (`id`, `session_id`, `class_id`, `form_number`, `homeroom_teacher`, `homeroom_teacher_ic`, `created_at`) VALUES
(9, 7, 1, 1, NULL, NULL, '2025-11-01 16:50:53'),
(10, 7, 2, 1, 'MUHAMMAD AISAR FAHIM BIN AZLI', '051015-08-0083', '2025-11-01 16:50:53'),
(11, 7, 5, 1, NULL, NULL, '2025-11-01 16:50:53');

-- --------------------------------------------------------

--
-- Table structure for table `class_homeroom_history`
--

CREATE TABLE `class_homeroom_history` (
  `id` int(11) NOT NULL,
  `class_session_id` int(11) NOT NULL,
  `teacher_ic` varchar(20) DEFAULT NULL,
  `start_date` date NOT NULL DEFAULT curdate(),
  `end_date` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class_homeroom_history`
--

INSERT INTO `class_homeroom_history` (`id`, `class_session_id`, `teacher_ic`, `start_date`, `end_date`, `status`) VALUES
(6, 10, '051015-08-0083', '2025-11-02', NULL, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `enrollment`
--

CREATE TABLE `enrollment` (
  `enroll_id` int(11) NOT NULL,
  `student_ic` varchar(20) NOT NULL,
  `class_id` int(11) NOT NULL,
  `enroll_at` date DEFAULT curdate(),
  `left_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment`
--

INSERT INTO `enrollment` (`enroll_id`, `student_ic`, `class_id`, `enroll_at`, `left_at`) VALUES
(11, '051015-08-0084', 10, '2025-11-02', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `oku_categories`
--

CREATE TABLE `oku_categories` (
  `oku_id` int(11) NOT NULL,
  `oku_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `oku_categories`
--

INSERT INTO `oku_categories` (`oku_id`, `oku_name`, `created_at`) VALUES
(1, 'Penglihatan', '2025-10-13 05:34:21'),
(2, 'Pendengaran', '2025-10-13 05:34:21'),
(3, 'Fizikal', '2025-10-13 05:34:21'),
(4, 'Pembelajaran', '2025-10-13 05:34:21'),
(5, 'Autisme', '2025-10-13 05:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

CREATE TABLE `parents` (
  `parent_id` int(11) NOT NULL,
  `student_ic` varchar(20) NOT NULL,
  `parent_ic` varchar(20) NOT NULL,
  `parent_name` varchar(100) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`parent_id`, `student_ic`, `parent_ic`, `parent_name`, `phone`, `email`, `created_at`, `password`) VALUES
(5, '051015-08-0084', '051015080085', 'ZHARFAN BIN ROSLI', '0123456789', 'ts7792256@gmail.com', '2025-11-01 16:50:30', 'parent123');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `system_name` varchar(200) DEFAULT 'SPEDaily',
  `admin_email` varchar(200) DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `system_name`, `admin_email`, `contact_number`) VALUES
(1, 'SPEDaily', 'admin@spedaily.com', '0123456789');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `ic` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('admin','teacher') NOT NULL DEFAULT 'teacher',
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`ic`, `name`, `category`, `password`, `phone`, `email`, `profile_pic`) VALUES
('051015-08-0083', 'MUHAMMAD AISAR FAHIM BIN AZLI', 'teacher', 'teacher123', '0129489375', 'aisarfahim17@gmail.com', '1762015716_download.jpg'),
('051015-08-0086', 'CRISTIANO RONALDO DOS AVEIRO', 'teacher', 'teacher123', '012-9489377', 'cr7@gmail.com', '1762016140_3a74d9530110b6752e36a64aa1c254a1.png'),
('900101011111', 'Admin System', 'admin', 'admin123', '0123456789', 'admin@spedaily.com', '1761933565_WallpaperEngineOverride_randomUGCABN.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `ic` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `oku_no` varchar(50) DEFAULT NULL,
  `kategori_oku` varchar(255) DEFAULT NULL,
  `session_id` int(11) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`ic`, `name`, `oku_no`, `kategori_oku`, `session_id`, `profile_pic`) VALUES
('051010080087', 'syukur bin zafran', '0987654321234567', 'Pendengaran', NULL, NULL),
('051015-08-0084', 'NOAH AIRIEL BIN NABIL', '123456789', 'Autisme, Fizikal, Pembelajaran, Pendengaran, Penglihatan', 7, '1762015776_Pin by Trung Trung __ on Komi san wa komyushou desu _ Anime character design, Kawaii anime, Anime.jpg'),
('900101011112', 'Acan', 'abc', 'Penglihatan, Pendengaran', NULL, '1758991329_TETST.PNG');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`subject_id`, `subject_name`, `created_at`) VALUES
(1, 'Matematik', '2025-10-13 05:34:21'),
(2, 'Bahasa Melayu', '2025-10-13 05:34:21'),
(3, 'Sains', '2025-10-13 05:34:21'),
(4, 'English', '2025-10-13 05:34:21');

-- --------------------------------------------------------

--
-- Table structure for table `weekly_reports`
--

CREATE TABLE `weekly_reports` (
  `id` int(11) NOT NULL,
  `student_ic` varchar(20) NOT NULL,
  `teacher_ic` varchar(20) DEFAULT NULL,
  `class_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `week_date` date DEFAULT NULL,
  `activity_summary` text DEFAULT NULL,
  `highlight` text DEFAULT NULL,
  `tp_level` enum('TP1','TP2','TP3','TP4','TP5','TP6') DEFAULT NULL,
  `media_file` varchar(255) DEFAULT NULL,
  `teacher_note` text DEFAULT NULL,
  `report_status` enum('draft','submitted','reviewed_homeroom','reviewed_parent') DEFAULT 'draft',
  `submitted_at` datetime DEFAULT NULL,
  `reviewed_homeroom_by` varchar(100) DEFAULT NULL,
  `reviewed_homeroom_at` datetime DEFAULT NULL,
  `reviewed_parent_by` varchar(100) DEFAULT NULL,
  `reviewed_parent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weekly_reports`
--

INSERT INTO `weekly_reports` (`id`, `student_ic`, `teacher_ic`, `class_id`, `subject_id`, `week_date`, `activity_summary`, `highlight`, `tp_level`, `media_file`, `teacher_note`, `report_status`, `submitted_at`, `reviewed_homeroom_by`, `reviewed_homeroom_at`, `reviewed_parent_by`, `reviewed_parent_at`, `created_at`) VALUES
(10, '051015-08-0084', '051015-08-0086', 10, 2, '0000-00-00', 'membuat karangan', 'dapat membuat dengan baik', 'TP3', '1762016332_7f21dc0f3b1e3dc443fabc5501f2e28c.png', 'alhamdulillah', 'submitted', '2025-11-02 00:58:52', NULL, NULL, NULL, NULL, '2025-11-01 16:58:52'),
(11, '051015-08-0084', '051015-08-0083', 10, 4, '0000-00-00', 'baik', 'baik', 'TP2', NULL, 'baik', 'submitted', '2025-11-02 01:00:35', NULL, NULL, NULL, NULL, '2025-11-01 17:00:35'),
(12, '051015-08-0084', '051015-08-0083', 10, 2, '0000-00-00', 'sdsc', 'scscsc', '', NULL, 'sccscs', 'submitted', '2025-11-02 01:13:26', NULL, NULL, NULL, NULL, '2025-11-01 17:13:26'),
(13, '051015-08-0084', '051015-08-0083', 10, 2, '0000-00-00', 'xcxc', 'cvcvc', 'TP5', NULL, 'cvcv', 'submitted', '2025-11-02 01:18:52', NULL, NULL, NULL, NULL, '2025-11-01 17:18:52'),
(14, '051015-08-0084', '051015-08-0083', 10, 2, '0000-00-00', 'dfdfdd', 'dfdfd', 'TP1', NULL, '', 'submitted', '2025-11-02 01:20:30', NULL, NULL, NULL, NULL, '2025-11-01 17:20:30'),
(15, '051015-08-0084', '051015-08-0083', 10, 2, '0000-00-00', 'sddsd', '', '', NULL, '', 'submitted', '2025-11-02 01:23:32', NULL, NULL, NULL, NULL, '2025-11-01 17:23:32'),
(16, '051015-08-0084', '051015-08-0083', 10, 2, '0000-00-00', 'assxs', 'cscss', '', NULL, 'scss', 'submitted', '2025-11-02 01:25:44', NULL, NULL, NULL, NULL, '2025-11-01 17:25:44'),
(17, '051015-08-0084', '051015-08-0083', 10, 1, '0000-00-00', 'x x xxscdf', 'dfdvddv', '', NULL, 'dvdvd', 'submitted', '2025-11-02 01:26:44', NULL, NULL, NULL, NULL, '2025-11-01 17:26:44'),
(18, '051015-08-0084', '051015-08-0083', 10, 3, '0000-00-00', 'sscxcsc', 'csscscs', '', NULL, '', 'submitted', '2025-11-02 01:29:16', NULL, NULL, NULL, NULL, '2025-11-01 17:29:16'),
(19, '051015-08-0084', '051015-08-0083', 10, 4, '0000-00-00', 'dvfdvdfvsdf', '', '', NULL, '', 'submitted', '2025-11-02 01:31:12', NULL, NULL, NULL, NULL, '2025-11-01 17:31:12'),
(20, '051015-08-0084', '051015-08-0083', 10, 1, '0000-00-00', 'dsdsdds', '', '', NULL, '', 'submitted', '2025-11-02 01:32:41', NULL, NULL, NULL, NULL, '2025-11-01 17:32:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_session`
--
ALTER TABLE `academic_session`
  ADD PRIMARY KEY (`session_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`class_id`);

--
-- Indexes for table `classes_academic_session`
--
ALTER TABLE `classes_academic_session`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ux_session_class_form` (`session_id`,`class_id`,`form_number`),
  ADD KEY `fk_cas_class` (`class_id`);

--
-- Indexes for table `class_homeroom_history`
--
ALTER TABLE `class_homeroom_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_class_session` (`class_session_id`),
  ADD KEY `fk_homeroom_teacher` (`teacher_ic`);

--
-- Indexes for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD PRIMARY KEY (`enroll_id`),
  ADD KEY `fk_enroll_student` (`student_ic`),
  ADD KEY `fk_enroll_class` (`class_id`);

--
-- Indexes for table `oku_categories`
--
ALTER TABLE `oku_categories`
  ADD PRIMARY KEY (`oku_id`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`parent_id`),
  ADD UNIQUE KEY `parent_ic` (`parent_ic`),
  ADD KEY `fk_parent_student` (`student_ic`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`ic`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`ic`),
  ADD KEY `fk_student_session` (`session_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_weekly_student` (`student_ic`),
  ADD KEY `fk_weekly_teacher` (`teacher_ic`),
  ADD KEY `fk_weekly_class` (`class_id`),
  ADD KEY `fk_weekly_subject` (`subject_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_session`
--
ALTER TABLE `academic_session`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `classes_academic_session`
--
ALTER TABLE `classes_academic_session`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `class_homeroom_history`
--
ALTER TABLE `class_homeroom_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `enrollment`
--
ALTER TABLE `enrollment`
  MODIFY `enroll_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `oku_categories`
--
ALTER TABLE `oku_categories`
  MODIFY `oku_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `parents`
--
ALTER TABLE `parents`
  MODIFY `parent_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `classes_academic_session`
--
ALTER TABLE `classes_academic_session`
  ADD CONSTRAINT `fk_cas_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cas_session` FOREIGN KEY (`session_id`) REFERENCES `academic_session` (`session_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `class_homeroom_history`
--
ALTER TABLE `class_homeroom_history`
  ADD CONSTRAINT `fk_class_session` FOREIGN KEY (`class_session_id`) REFERENCES `classes_academic_session` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_homeroom_teacher` FOREIGN KEY (`teacher_ic`) REFERENCES `staff` (`ic`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `enrollment`
--
ALTER TABLE `enrollment`
  ADD CONSTRAINT `fk_enroll_class` FOREIGN KEY (`class_id`) REFERENCES `classes_academic_session` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enroll_student` FOREIGN KEY (`student_ic`) REFERENCES `students` (`ic`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `fk_parent_student` FOREIGN KEY (`student_ic`) REFERENCES `students` (`ic`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_session` FOREIGN KEY (`session_id`) REFERENCES `academic_session` (`session_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `weekly_reports`
--
ALTER TABLE `weekly_reports`
  ADD CONSTRAINT `fk_weekly_class` FOREIGN KEY (`class_id`) REFERENCES `classes_academic_session` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_weekly_student` FOREIGN KEY (`student_ic`) REFERENCES `students` (`ic`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_weekly_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`subject_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_weekly_teacher` FOREIGN KEY (`teacher_ic`) REFERENCES `staff` (`ic`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
