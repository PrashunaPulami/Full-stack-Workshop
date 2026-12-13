-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 06:24 AM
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
-- Database: `np03cs4a250296`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResources`
-- (See below for the actual view)
--
CREATE TABLE `CourseResources` (
`CourseID` int(11)
,`CourseName` varchar(100)
,`Level` varchar(30)
,`ResourceTitle` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Level` varchar(30) DEFAULT NULL,
  `DurationWeeks` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CourseName`, `Description`, `Level`, `DurationWeeks`) VALUES
(1, 'Web Development', 'Learn HTML, CSS and JavaScript.', 'Beginner', 6),
(2, 'Python Programming', 'Learn Python programming fundamentals.', 'Beginner', 5),
(3, 'Database Management', 'Learn database design and SQL.', 'Intermediate', 8);

-- --------------------------------------------------------

--
-- Table structure for table `Resources`
--

CREATE TABLE `Resources` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `AltText` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resources`
--

INSERT INTO `Resources` (`ResourceID`, `CourseID`, `Title`, `Description`, `Image`, `AltText`) VALUES
(1, 1, 'HTML and CSS Basics', 'Introduction to HTML and CSS.', 'html.jpg', 'HTML and CSS tutorial'),
(2, 2, 'Python Basics', 'Introduction to Python programming.', 'python.jpg', 'Python tutorial'),
(3, 3, 'SQL Fundamentals', 'Introduction to SQL and databases.', 'sql.jpg', 'SQL tutorial');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `Resources`
--
ALTER TABLE `Resources`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Courses`
--
ALTER TABLE `Courses`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resources`
--
ALTER TABLE `Resources`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `CourseResources`
--
DROP TABLE IF EXISTS `CourseResources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250296`@`localhost` SQL SECURITY DEFINER VIEW `CourseResources`  AS SELECT `Courses`.`CourseID` AS `CourseID`, `Courses`.`CourseName` AS `CourseName`, `Courses`.`Level` AS `Level`, `Resources`.`Title` AS `ResourceTitle` FROM (`Courses` join `Resources` on(`Courses`.`CourseID` = `Resources`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Resources`
--
ALTER TABLE `Resources`
  ADD CONSTRAINT `Resources_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
