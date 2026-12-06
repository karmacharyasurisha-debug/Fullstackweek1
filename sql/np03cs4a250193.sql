-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 06, 2026 at 02:26 AM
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
-- Database: `np03cs4a250193`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `ImageAlt` varchar(255) DEFAULT NULL,
  `LengthWeeks` int(11) NOT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `ImagePath`, `ImageAlt`, `LengthWeeks`, `LevelID`) VALUES
(1, 'Web Development', 'HTML, CSS and JavaScript basics.', 'images/web.jpg', 'Browser window showing a web page layout', 6, 1),
(2, 'Databases', 'Tables, queries and joins in MySQL.', 'images/database.jpg', 'Database cylinders next to a table of student marks', 5, 2),
(3, 'Programming', 'Variables, loops and functions.', 'images/code.jpg', 'Lines of colourful program code in an editor', 4, 1),
(4, 'Mathematics', 'Algebra, statistics and numerical methods.', 'images/math.jpg', 'Maths equations written on a chalkboard', 4, 3);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`ResourceTitle` varchar(100)
,`CourseTitle` varchar(100)
,`CategoryName` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Level`
--

CREATE TABLE `Level` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Level`
--

INSERT INTO `Level` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) NOT NULL,
  `Url` varchar(255) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `CategoryID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `Description`, `Url`, `CourseID`, `CategoryID`) VALUES
(1, 'HTML Reference', 'Every HTML element explained with examples.', 'https://developer.mozilla.org/en-US/docs/Web/HTML', 1, 1),
(2, 'CSS Layout Guide', 'Flexbox and Grid, explained step by step.', 'https://www.w3schools.com/css', 1, 2),
(3, 'Flexbox Froggy', 'Learn Flexbox properties by solving puzzles.', 'https://flexboxfroggy.com', 1, 3),
(4, 'CSS Grid Garden', 'Learn CSS Grid by growing a garden.', 'https://cssgridgarden.com', 1, 3),
(5, 'MySQL Reference Manual', 'The official guide to MySQL.', 'https://dev.mysql.com/doc/', 2, 1),
(6, 'SQL Tutorial', 'Learn SQL queries from the basics.', 'https://www.w3schools.com/sql', 2, 2),
(7, 'PHP Manual', 'The official PHP documentation.', 'https://www.php.net/manual/en/', 3, 1);

-- --------------------------------------------------------

--
-- Table structure for table `ResourceCategory`
--

CREATE TABLE `ResourceCategory` (
  `CategoryID` int(11) NOT NULL,
  `CategoryName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ResourceCategory`
--

INSERT INTO `ResourceCategory` (`CategoryID`, `CategoryName`) VALUES
(1, 'Documentation'),
(2, 'Guide'),
(3, 'Practice');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `fk_course_level` (`LevelID`);

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `fk_resource_course` (`CourseID`),
  ADD KEY `fk_resource_category` (`CategoryID`);

--
-- Indexes for table `ResourceCategory`
--
ALTER TABLE `ResourceCategory`
  ADD PRIMARY KEY (`CategoryID`),
  ADD UNIQUE KEY `CategoryName` (`CategoryName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Level`
--
ALTER TABLE `Level`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ResourceCategory`
--
ALTER TABLE `ResourceCategory`
  MODIFY `CategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250193`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `r`.`Title` AS `ResourceTitle`, `c`.`Title` AS `CourseTitle`, `rc`.`CategoryName` AS `CategoryName` FROM ((`Resource` `r` join `Course` `c` on(`r`.`CourseID` = `c`.`CourseID`)) join `ResourceCategory` `rc` on(`r`.`CategoryID` = `rc`.`CategoryID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `fk_course_level` FOREIGN KEY (`LevelID`) REFERENCES `Level` (`LevelID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `fk_resource_category` FOREIGN KEY (`CategoryID`) REFERENCES `ResourceCategory` (`CategoryID`),
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
