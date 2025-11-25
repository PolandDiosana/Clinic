-- Clinic Database Setup
-- Create database
CREATE DATABASE IF NOT EXISTS `Clinic database` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `Clinic database`;

-- Doctor Table
CREATE TABLE IF NOT EXISTS `Doctor` (
  `docID` int(11) NOT NULL,
  `docFName` text NOT NULL,
  `docLName` text NOT NULL,
  `docAddress` text NOT NULL,
  `docSpecial` text NOT NULL,
  PRIMARY KEY (`docID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Patient Table
CREATE TABLE IF NOT EXISTS `Patient` (
  `patID` int(11) NOT NULL,
  `patFName` text NOT NULL,
  `patLName` text NOT NULL,
  `patBDate` date NOT NULL,
  `patTelNo` text NOT NULL,
  PRIMARY KEY (`patID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Consultation Table
CREATE TABLE IF NOT EXISTS `Consultation` (
  `consultID` int(11) NOT NULL AUTO_INCREMENT,
  `patID` int(11) NOT NULL,
  `docID` int(11) NOT NULL,
  `consultDate` datetime NOT NULL,
  `diagnosis` text NOT NULL,
  `prescription` text NOT NULL,
  PRIMARY KEY (`consultID`),
  KEY `patID` (`patID`),
  KEY `docID` (`docID`),
  CONSTRAINT `Consultation_ibfk_1` FOREIGN KEY (`patID`) REFERENCES `Patient` (`patID`) ON DELETE CASCADE,
  CONSTRAINT `Consultation_ibfk_2` FOREIGN KEY (`docID`) REFERENCES `Doctor` (`docID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
