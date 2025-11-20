-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 10:39 AM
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
-- Database: `peersiswa`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity`
--

CREATE TABLE `activity` (
  `activity_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_id` int(11) DEFAULT NULL,
  `action_type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `activity_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity`
--

INSERT INTO `activity` (`activity_id`, `student_id`, `class_id`, `action_type`, `description`, `activity_time`) VALUES
(1, 1, 1, 'Create Class', 'Created a new class: Ulangkaji Sejarah Bab 10', '2025-11-03 02:36:56'),
(2, 3, 2, 'Create Class', 'Created a new class: Vocabulary Class', '2025-11-03 02:56:10'),
(3, 1, 3, 'Create Class', 'Created a new class: BM Group Discusssion', '2025-11-10 18:24:36'),
(4, 1, 4, 'Create Class', 'Created a new class: Science Interactive Lab', '2025-11-10 18:25:20'),
(5, 2, 5, 'Create Class', 'Created a new class: Sejarah Discussion Kertas 3', '2025-11-10 18:27:09'),
(6, 3, 6, 'Create Class', 'Created a new class: Pendidikan Islam Kertas 2', '2025-11-10 18:28:41'),
(7, 3, 7, 'Create Class', 'Created a new class: Poem English Class', '2025-11-12 00:05:06'),
(8, 2, 8, 'Create Class', 'Created a new class: Ulangkaji Pendidikan Islam', '2025-11-12 00:08:24'),
(9, 1, 9, 'Create Class', 'Created a new class: Ulangkaji Bahasa Melayu', '2025-11-12 00:51:58'),
(61, 1, 10, 'Create Class', 'Created a new class: Ulangkaji Sejarah Kertas 3', '2025-11-12 10:11:01'),
(62, 1, 11, 'Create Class', 'Created a new class: Sejarah Membawa Berkat', '2025-11-12 10:27:22'),
(63, 1, 12, 'Create Class', 'Created a new class: Ulangkaji Sejarah', '2025-11-20 13:40:47');

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `answer_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `uploaded_by` varchar(100) NOT NULL,
  `answer` text NOT NULL,
  `likes` int(11) NOT NULL DEFAULT 0,
  `stars` int(11) NOT NULL DEFAULT 0,
  `teacher_mark` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`answer_id`, `question_id`, `student_id`, `uploaded_by`, `answer`, `likes`, `stars`, `teacher_mark`, `created_at`, `approved`) VALUES
(1, 2, 2, 'Haziqah Ismail', 'Perjanjian Malaysia ditandatangani pada 9 Julai 1963 di London, United Kingdom. Dokumen yang juga dikenali sebagai Malaysia Agreement (MA63) ini ditandatangani oleh wakil-wakil dari Kerajaan British, Persekutuan Tanah Melayu, Borneo Utara (Sabah), Sarawak, dan Singapura. ', 0, 0, '', '2025-11-02 18:49:02', 1);

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `attendance_date` date NOT NULL,
  `status` enum('Present','Absent') DEFAULT 'Present'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `class_id`, `student_id`, `attendance_date`, `status`) VALUES
(2, 1, 2, '2025-11-02', 'Present'),
(3, 1, 1, '2025-11-02', 'Present'),
(4, 1, 3, '2025-11-02', 'Present'),
(5, 1, 1, '2025-10-14', 'Present'),
(6, 1, 2, '2025-10-21', 'Present'),
(7, 2, 3, '2025-10-28', 'Present'),
(8, 3, 4, '2025-11-04', 'Present'),
(9, 4, 1, '2025-11-11', 'Present'),
(10, 9, 1, '2025-11-11', 'Present'),
(11, 8, 1, '2025-11-11', 'Present'),
(12, 1, 6, '2025-11-12', 'Present'),
(13, 1, 7, '2025-11-12', 'Present'),
(14, 1, 8, '2025-11-12', 'Present'),
(15, 1, 9, '2025-11-12', 'Present'),
(16, 1, 10, '2025-11-12', 'Present'),
(17, 5, 11, '2025-11-12', 'Present'),
(18, 5, 12, '2025-11-12', 'Present'),
(19, 5, 13, '2025-11-12', 'Present'),
(20, 5, 14, '2025-11-12', 'Present'),
(21, 5, 15, '2025-11-12', 'Present'),
(22, 5, 16, '2025-11-12', 'Present'),
(23, 5, 17, '2025-11-12', 'Present'),
(24, 10, 1, '2025-11-12', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `class_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `class_name` varchar(255) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `class_date` date NOT NULL,
  `class_time` time NOT NULL,
  `tutor` varchar(255) NOT NULL,
  `gmeet_link` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `teacher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`class_id`, `student_id`, `class_name`, `subject_name`, `class_date`, `class_time`, `tutor`, `gmeet_link`, `created_at`, `teacher_id`) VALUES
(1, 1, 'Ulangkaji Sejarah Bab 10', 'Sejarah', '2025-11-03', '02:36:00', 'Nur Athirah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-02 18:40:12', 5),
(2, 3, 'Vocabulary Class', 'Bahasa Inggeris', '2025-11-03', '15:30:00', 'Adam Malik', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-02 18:56:10', NULL),
(3, 1, 'BM Group Discusssion', 'Bahasa Malaysia', '2025-11-10', '18:30:00', 'Athirah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-10 10:24:36', NULL),
(4, 1, 'Science Interactive Lab', 'Science', '2025-11-18', '10:30:00', 'Athirah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-10 10:25:20', NULL),
(5, 2, 'Sejarah Discussion Kertas 3', 'Sejarah', '2025-11-11', '09:30:00', 'Haziqah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-10 10:27:09', NULL),
(6, 3, 'Pendidikan Islam Kertas 2', 'Pendidikan Islam', '2025-11-10', '18:28:00', 'Adam', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-10 10:28:41', NULL),
(7, 3, 'Poem English Class', 'Bahasa Inggeris', '2025-11-12', '14:30:00', 'Adam Malik', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-11 16:05:06', NULL),
(8, 2, 'Ulangkaji Pendidikan Islam', 'Pendidikan Islam', '2025-11-12', '00:07:00', 'Haziqah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-11 16:08:24', NULL),
(9, 1, 'Ulangkaji Bahasa Melayu', 'Bahasa Malaysia', '2025-11-12', '00:51:00', 'Nur Athirah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-11 16:51:58', NULL),
(10, 1, 'Ulangkaji Sejarah Kertas 3', 'Sejarah', '2025-11-12', '10:10:00', 'Athirah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-12 02:11:01', NULL),
(11, 1, 'Sejarah Membawa Berkat', 'Sejarah', '2025-11-19', '10:30:00', 'Batisha', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-12 02:27:22', NULL),
(12, 1, 'Ulangkaji Sejarah', 'Sejarah', '2025-11-17', '13:34:00', 'Athirah', 'https://meet.google.com/foh-wsbt-xzs', '2025-11-20 05:40:47', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `enrollement`
--

CREATE TABLE `enrollement` (
  `enrollment_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollement`
--

INSERT INTO `enrollement` (`enrollment_id`, `class_id`, `student_id`) VALUES
(1, 1, 2),
(2, 1, 1),
(3, 1, 3),
(4, 9, 1),
(5, 8, 1),
(6, 1, 6),
(7, 1, 7),
(8, 1, 8),
(9, 1, 9),
(10, 1, 10),
(11, 5, 11),
(12, 5, 12),
(13, 5, 13),
(14, 5, 14),
(15, 5, 15),
(16, 5, 16),
(17, 5, 17),
(18, 10, 1);

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `notes_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `subject_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`notes_id`, `student_id`, `title`, `description`, `file_path`, `uploaded_by`, `created_at`, `subject_name`) VALUES
(1, 1, 'New English Phrases', '1. good as new\r\n2. see something in a new light\r\n3. What’s new?\r\n4. Turn over a new leaf', NULL, 'Nur Athirah', '2025-11-02 18:24:51', 'Bahasa Inggeris'),
(2, 1, 'Poster Sejarah', '', 'uploads/1762109198_sejarah.jpg', 'Nur Athirah', '2025-11-02 18:46:38', 'Sejarah'),
(5, 1, 'test', '', NULL, 'Nur Athirah', '2025-11-20 06:34:56', 'Sejarah');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `question_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `subject_name` varchar(50) NOT NULL,
  `uploaded_by` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`question_id`, `student_id`, `title`, `description`, `subject_name`, `uploaded_by`, `created_at`) VALUES
(1, 1, 'What is the meaning of turn over a new leaf', '', 'Bahasa Inggeris', 'Nur Athirah Noor Zainal', '2025-11-02 18:28:17'),
(2, 1, 'Bilakah perjanjian Malaysia ditandatangani?', '', 'Sejarah', 'Nur Athirah Noor Zainal', '2025-11-02 18:48:28'),
(3, 1, 'Tatabahasa', 'Apakah maksud bagai aur dengan tebing', 'Bahasa Malaysia', 'Nur Athirah Noor Zainal', '2025-11-10 10:34:12'),
(4, 1, 'Apa itu proses fotosintesis?', '', 'Science', 'Nur Athirah Noor Zainal', '2025-11-10 10:35:10'),
(6, 1, 'Simpulan bahasa', 'Apa maksud \\\"Makan Angin\\\"?', 'Bahasa Malaysia', 'Nur Athirah Noor Zainal', '2025-11-11 17:03:27'),
(7, 1, 'Ciri-ciri utama Malayan Union?', '', 'Sejarah', 'Nur Athirah Noor Zainal', '2025-11-12 02:13:27'),
(8, 1, 'hello', '', 'Science', 'Nur Athirah Noor Zainal', '2025-11-20 07:16:43');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `student_id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `student_class` varchar(255) NOT NULL,
  `profile_pic` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`student_id`, `student_name`, `username`, `email`, `password`, `student_class`, `profile_pic`) VALUES
(1, 'Nur Athirah Noor Zainal', 'Nur Athirah', 'athirah@gmail.com', '1', '4 Kreatif', ''),
(2, 'Nurul Haziqah binti Ismail', 'Haziqah Ismail', 'haziqah@gmail.com', '2', '4 Inovatif', ''),
(3, 'Adam bin Malik', 'Adam Malik', 'adam@gmail.com', '3', '4 Progresif', ''),
(4, 'Amirul Hakim Bin Azman', 'Amirul Hakim', 'amirulhakim@gmail.com', 'pass123', '4 Kreatif', ''),
(5, 'Siti Nur Aina Binti Rahman', 'Siti Aina', 'sitiaina@gmail.com', 'pass123', '4 Inovatif', ''),
(6, 'Muhammad Danish Bin Ahmad', 'Danish Ahmad', 'danishahmad@gmail.com', 'pass123', '4 Progresif', ''),
(7, 'Nurul Huda Binti Zainal', 'Nurul Huda', 'nurulhuda@gmail.com', 'pass123', '4 Kreatif', ''),
(8, 'Ahmad Faris Bin Roslan', 'Ahmad Faris', 'farisroslan@gmail.com', 'pass123', '4 Inovatif', ''),
(9, 'Aina Sofea Binti Shamsul', 'Aina_Sofea', 'ainasofea@gmail.com', 'pass123', '4 Progresif', ''),
(10, 'Hafizah Binti Mohd Noor', 'Hafizah Noor', 'hafizahnoor@gmail.com', 'pass123', '4 Kreatif', ''),
(11, 'Aina Farisha', 'aina', 'aina@gmail.com', '12345', '4 Kreatif', ''),
(12, 'Hafiz Zikri', 'hafiz', 'hafiz@gmail.com', '12345', '4 Inovatif', ''),
(13, 'Nadia Sofea', 'nadia', 'nadia@gmail.com', '12345', '4 Progresif', ''),
(14, 'Aiman Hakim', 'aiman', 'aiman@gmail.com', '12345', '4 Kreatif', ''),
(15, 'Siti Mariam', 'mariam', 'mariam@gmail.com', '12345', '4 Inovatif', ''),
(16, 'Zarul Imran', 'zarul', 'zarul@gmail.com', '12345', '4 Progresif', ''),
(17, 'Balqis Humaira', 'balqis', 'balqis@gmail.com', '12345', '4 Kreatif', ''),
(18, 'Irfan Danish', 'irfan', 'irfan@gmail.com', '12345', '4 Inovatif', ''),
(19, 'Farah Adlina', 'farah', 'farah@gmail.com', '12345', '4 Progresif', ''),
(20, 'Amira Huda', 'amira', 'amira@gmail.com', '12345', '4 Kreatif', ''),
(21, 'Haziq Aiman', 'haziqA', 'haziqa@gmail.com', '12345', '4 Inovatif', ''),
(22, 'Wani Safiya', 'wani', 'wani@gmail.com', '12345', '4 Progresif', ''),
(23, 'Izham Lutfi', 'izham', 'izham@gmail.com', '12345', '4 Kreatif', ''),
(24, 'Syafiq Rahman', 'syafiq', 'syafiq@gmail.com', '12345', '4 Inovatif', ''),
(25, 'Danish Iman', 'danish', 'danish@gmail.com', '12345', '4 Progresif', ''),
(26, 'Elina Qistina', 'elina', 'elina@gmail.com', '12345', '4 Kreatif', '');

-- --------------------------------------------------------

--
-- Table structure for table `subject`
--

CREATE TABLE `subject` (
  `subject_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subject`
--

INSERT INTO `subject` (`subject_id`, `subject_name`, `description`) VALUES
(1, 'Sejarah', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `teacher_id` int(11) NOT NULL,
  `teacher_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `profile_pic` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`teacher_id`, `teacher_name`, `username`, `email`, `password`, `subject_name`, `profile_pic`) VALUES
(4, 'Rosalinda binti Rosman', 'Rosalinda', 'rosalinda@gmail.com', '4', 'Matematik', '1762090278_dp1.jpg'),
(5, 'Hazrul bin Hisham', 'Hazrul', 'hazrul@gmail.com', '5', 'Sejarah', '1762913845_cat_dp.jpg'),
(6, 'Nur Aisyah Binti Ahmad', 'aisyah', 'aisyah@gmail.com', 'pass123', 'Bahasa Malaysia', ''),
(7, 'Encik Hafiz Bin Rahman', 'hafiz', 'hafiz@gmail.com', '4', 'Science', ''),
(8, 'Puan Nurul Ain Binti Omar', 'nurul', 'nurul@gmail.com', '5', 'Bahasa Inggeris', ''),
(9, 'Ustaz Ahmad Zaki Bin Ismail', 'ahmad', 'zaki@gmail.com', '6', 'Pendidikan Islam', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity`
--
ALTER TABLE `activity`
  ADD PRIMARY KEY (`activity_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`answer_id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`class_id`),
  ADD KEY `class_ibfk_1` (`student_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `enrollement`
--
ALTER TABLE `enrollement`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `enrollement_ibfk_1` (`class_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`notes_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`question_id`),
  ADD KEY `question_ibfk_1` (`student_id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`subject_id`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`teacher_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity`
--
ALTER TABLE `activity`
  MODIFY `activity_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `answer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `enrollement`
--
ALTER TABLE `enrollement`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `notes_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `subject`
--
ALTER TABLE `subject`
  MODIFY `subject_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity`
--
ALTER TABLE `activity`
  ADD CONSTRAINT `activity_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `class` (`class_id`),
  ADD CONSTRAINT `activity_ibfk_3` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);

--
-- Constraints for table `answer`
--
ALTER TABLE `answer`
  ADD CONSTRAINT `answer_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `question` (`question_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answer_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class` (`class_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);

--
-- Constraints for table `class`
--
ALTER TABLE `class`
  ADD CONSTRAINT `class_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `enrollement`
--
ALTER TABLE `enrollement`
  ADD CONSTRAINT `enrollement_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `class` (`class_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `enrollement_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);

--
-- Constraints for table `notes`
--
ALTER TABLE `notes`
  ADD CONSTRAINT `notes_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `question_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student` (`student_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
