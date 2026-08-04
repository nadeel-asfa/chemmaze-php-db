-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 04, 2026 at 03:47 PM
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
-- Database: `chemmaze_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `chemist`
--

CREATE TABLE `chemist` (
  `Chemist_ID` int(11) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chemist`
--

INSERT INTO `chemist` (`Chemist_ID`, `Username`, `Password`) VALUES
(1, 'nadeel', '$2y$10$3p9nacb85zzwrmIaISrNSe1vO9jd0CF68YF7UEVHiOS6Sjkj1h1p6'),
(2, 'jiji', '$2y$10$i7yKavKmUdvMlM1iRegd/.0xtv4itqTb1mmhM2jizxOYz/Hb2X3lS'),
(4, 'anep', '$2y$10$QNhaDY8ytBj7saYS1KHN4OutVLszEZie7mTvWMJjfEPGd/epsWaPO'),
(5, 'gojo', '$2y$10$w6L0CMK51qVSrWMFRGazNO/dHg68vWeOLsoYDI9UztO.ZBEHIjkZa'),
(7, 'Baqir', '$2y$10$DE1edIuscYACopoyUs3WmO6SosX52JQ5X.R0fqKZ7AUGw2lJBSgq6'),
(13, 'jojji', '$2y$10$7K3Jh7KJkwHBHvG5gsegi.Sn0.f3jZAKMqZf.KYA41sPbt.NhaikW'),
(14, 'julio', '$2y$10$AI5cXfml0qcO0W5Fh0IKruzMEC9hCHP/g7cwD5jkEZHvGLN7.EeJm');

-- --------------------------------------------------------

--
-- Table structure for table `periodic_puzzles`
--

CREATE TABLE `periodic_puzzles` (
  `Puzzle_ID` int(11) NOT NULL,
  `Chemical_Group_Name` varchar(50) NOT NULL,
  `Chapter_Number` int(11) NOT NULL,
  `Level_Number` int(11) NOT NULL,
  `Target_Element` varchar(50) NOT NULL,
  `Element_Clue` text NOT NULL,
  `Base_Points` int(11) NOT NULL DEFAULT 100
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `periodic_puzzles`
--

INSERT INTO `periodic_puzzles` (`Puzzle_ID`, `Chemical_Group_Name`, `Chapter_Number`, `Level_Number`, `Target_Element`, `Element_Clue`, `Base_Points`) VALUES
(1, 'Alkali Metals', 1, 1, 'HYDROGEN', 'Most abundant chemical substance in the universe, holding atomic number 1.', 100),
(2, 'Alkali Metals', 1, 1, 'LITHIUM', 'The lightest known solid metal, atomic number 3, widely used in rechargeable batteries.', 100),
(3, 'Alkali Metals', 1, 1, 'SODIUM', 'Extremely reactive soft metal, atomic number 11, commonly found combined in table salt.', 100),
(4, 'Alkali Metals', 1, 1, 'POTASSIUM', 'An essential mineral element, atomic number 19, abundantly found in bananas.', 100),
(5, 'Alkali Metals', 1, 1, 'RUBIDIUM', 'A soft, silvery-white metal from group 1, atomic number 37, which ignites spontaneously in air.', 100),
(6, 'Noble Gases', 2, 2, 'HELIUM', 'The second most abundant element in the universe, lighter than air, and used to inflate party balloons.', 100),
(7, 'Noble Gases', 2, 2, 'NEON', 'A colorless gas that glows with an intense reddish-orange light when used in high-voltage electrical discharge signs.', 100),
(8, 'Noble Gases', 2, 2, 'ARGON', 'The third most abundant gas in Earth\'s atmosphere, commonly used as an inert shielding gas in welding and incandescent lightbulbs.', 100),
(9, 'Noble Gases', 2, 2, 'KRYPTON', 'A dense noble gas used in high-speed photographic flashes and high-efficiency fluorescent light bulbs.', 100),
(10, 'Noble Gases', 2, 2, 'XENON', 'An extremely heavy noble gas used in specialized electron tubes, blue-tinted high-intensity car headlights, and ion thrusters for spacecraft.', 100),
(11, 'Halogens', 3, 3, 'FLUORINE', 'An extremely reactive, pale yellow gas. It is the most electronegative element and its compounds help prevent tooth decay in toothpaste.', 100),
(12, 'Halogens', 3, 3, 'CHLORINE', 'A toxic, greenish-yellow gas with a choking odor. It is widely used to disinfect swimming pools and purify drinking water.', 100),
(13, 'Halogens', 3, 3, 'BROMINE', 'The only nonmetallic element that is a liquid at room temperature. It has a deep reddish-brown color and a sharp, pungent smell.', 100),
(14, 'Halogens', 3, 3, 'IODINE', 'A shiny, blue-black solid nonmetal that sublimes into a distinct purple vapor. It is commonly used as a medical antiseptic.', 100),
(15, 'Halogens', 3, 3, 'ASTATINE', 'The rarest naturally occurring element on Earth\'s crust. It is highly radioactive and behaves like a heavy halogen.', 100);

-- --------------------------------------------------------

--
-- Table structure for table `progress_metrics`
--

CREATE TABLE `progress_metrics` (
  `Metric_ID` int(11) NOT NULL,
  `Chemist_ID` int(11) NOT NULL,
  `Chapter_Number` int(11) NOT NULL,
  `Level_Number` int(11) NOT NULL,
  `Is_Completed` tinyint(1) NOT NULL DEFAULT 0,
  `High_Score` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `progress_metrics`
--

INSERT INTO `progress_metrics` (`Metric_ID`, `Chemist_ID`, `Chapter_Number`, `Level_Number`, `Is_Completed`, `High_Score`) VALUES
(1, 1, 1, 1, 1, 500),
(3, 2, 1, 1, 1, 500),
(5, 1, 2, 2, 1, 500),
(6, 4, 1, 1, 1, 500),
(7, 5, 1, 1, 0, 0),
(9, 7, 1, 1, 1, 500),
(16, 13, 1, 1, 0, 0),
(17, 13, 1, 5, 1, 500),
(18, 14, 1, 1, 0, 0),
(19, 14, 1, 5, 1, 500);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chemist`
--
ALTER TABLE `chemist`
  ADD PRIMARY KEY (`Chemist_ID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `periodic_puzzles`
--
ALTER TABLE `periodic_puzzles`
  ADD PRIMARY KEY (`Puzzle_ID`);

--
-- Indexes for table `progress_metrics`
--
ALTER TABLE `progress_metrics`
  ADD PRIMARY KEY (`Metric_ID`),
  ADD UNIQUE KEY `UQ_Chemist_Level` (`Chemist_ID`,`Chapter_Number`,`Level_Number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chemist`
--
ALTER TABLE `chemist`
  MODIFY `Chemist_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `periodic_puzzles`
--
ALTER TABLE `periodic_puzzles`
  MODIFY `Puzzle_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `progress_metrics`
--
ALTER TABLE `progress_metrics`
  MODIFY `Metric_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `progress_metrics`
--
ALTER TABLE `progress_metrics`
  ADD CONSTRAINT `FK_Chemist_Progress` FOREIGN KEY (`Chemist_ID`) REFERENCES `chemist` (`Chemist_ID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
