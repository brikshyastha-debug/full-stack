-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 04:29 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250096`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_category_view`
-- (See below for the actual view)
--
CREATE TABLE `course_category_view` (
`course_id` int(11)
,`title` varchar(150)
,`duration_weeks` int(11)
,`category_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `wp_categories`
--

CREATE TABLE `wp_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_categories`
--

INSERT INTO `wp_categories` (`category_id`, `category_name`) VALUES
(1, 'technology'),
(2, 'business'),
(3, 'design');

-- --------------------------------------------------------

--
-- Table structure for table `wp_courses`
--

CREATE TABLE `wp_courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `alt_text` varchar(30) DEFAULT NULL,
  `duration_weeks` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_courses`
--

INSERT INTO `wp_courses` (`course_id`, `title`, `description`, `image`, `alt_text`, `duration_weeks`, `category_id`) VALUES
(1, 'Web Development', 'Learn the basics of HTML, CSS and website development.', 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=500', 'Laptop displaying workspace', 6, 1),
(2, 'Business Studies', 'Understand business planning, management and marketing.', 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=500', 'Business documents, laptop', 8, 2),
(3, 'UI/UX Design', 'Discover the basics of user interface and user experience design.', 'https://images.unsplash.com/photo-1516321497487-e288fb19713f?w=500', 'Student working on laptop', 5, 3),
(4, 'Digital Marketing', 'Learn the basics of online marketing.', NULL, NULL, 4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `wp_resources`
--

CREATE TABLE `wp_resources` (
  `resources_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `recource_type` varchar(50) DEFAULT NULL,
  `resource_url` varchar(500) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp_resources`
--

INSERT INTO `wp_resources` (`resources_id`, `title`, `description`, `recource_type`, `resource_url`, `course_id`) VALUES
(1, 'study notes', 'helpful notes for learning web devleopment,', 'notes', NULL, 1),
(2, 'PDF materials', 'business study guides and documanets', 'PDF', NULL, 2),
(3, 'video lessons', 'educational video lessons for design.', 'video', NULL, 3),
(4, 'practice tests', 'general practice questions', 'test', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wp_categories`
--
ALTER TABLE `wp_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `wp_courses`
--
ALTER TABLE `wp_courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `wp_resources`
--
ALTER TABLE `wp_resources`
  ADD PRIMARY KEY (`resources_id`),
  ADD KEY `course_id` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wp_categories`
--
ALTER TABLE `wp_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wp_courses`
--
ALTER TABLE `wp_courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wp_resources`
--
ALTER TABLE `wp_resources`
  MODIFY `resources_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `course_category_view`
--
DROP TABLE IF EXISTS `course_category_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250096`@`localhost` SQL SECURITY DEFINER VIEW `course_category_view`  AS SELECT `wp_courses`.`course_id` AS `course_id`, `wp_courses`.`title` AS `title`, `wp_courses`.`duration_weeks` AS `duration_weeks`, `wp_categories`.`category_name` AS `category_name` FROM (`wp_courses` join `wp_categories` on(`wp_courses`.`category_id` = `wp_categories`.`category_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wp_courses`
--
ALTER TABLE `wp_courses`
  ADD CONSTRAINT `wp_courses_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `wp_categories` (`category_id`);

--
-- Constraints for table `wp_resources`
--
ALTER TABLE `wp_resources`
  ADD CONSTRAINT `wp_resources_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `wp_courses` (`course_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
