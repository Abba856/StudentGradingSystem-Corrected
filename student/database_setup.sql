-- Database: resultgrading
-- Create database
CREATE DATABASE IF NOT EXISTS resultgrading;
USE resultgrading;

-- Table structure for table `tbladmin`
CREATE TABLE IF NOT EXISTS `tbladmin` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `adminTypeId` int(10) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `emailAddress` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tbldepartment`
CREATE TABLE IF NOT EXISTS `tbldepartment` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `departmentName` varchar(50) NOT NULL,
  `schoolId` int(10) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tblfaculty`
CREATE TABLE IF NOT EXISTS `tblfaculty` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `facultyName` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tbllevel`
CREATE TABLE IF NOT EXISTS `tbllevel` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `levelName` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tblsession`
CREATE TABLE IF NOT EXISTS `tblsession` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `sessionName` varchar(50) NOT NULL,
  `isActive` tinyint(1) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tblsemester`
CREATE TABLE IF NOT EXISTS `tblsemester` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `semesterName` varchar(50) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tblstudent`
CREATE TABLE IF NOT EXISTS `tblstudent` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `otherName` varchar(50) DEFAULT NULL,
  `matricNo` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `facultyId` int(10) NOT NULL,
  `departmentId` int(10) NOT NULL,
  `levelId` int(10) NOT NULL,
  `dateRegistered` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`Id`),
  UNIQUE KEY `matricNo` (`matricNo`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Table structure for table `tblcourse`
CREATE TABLE IF NOT EXISTS `tblcourse` (
  `Id` int(10) NOT NULL AUTO_INCREMENT,
  `courseTitle` varchar(100) NOT NULL,
  `courseCode` varchar(50) NOT NULL,
  `courseUnit` int(10) NOT NULL,
  `levelId` int(10) NOT NULL,
  `semesterId` int(10) NOT NULL,
  `facultyId` int(10) NOT NULL,
  `departmentId` int(10) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Insert sample data for testing
INSERT INTO `tbladmin` (`Id`, `adminTypeId`, `firstName`, `lastName`, `emailAddress`, `password`) VALUES
(1, 2, 'Admin', 'User', 'admin@example.com', 'password');

INSERT INTO `tblfaculty` (`Id`, `facultyName`) VALUES
(1, 'Faculty of Science');

INSERT INTO `tbldepartment` (`Id`, `departmentName`, `schoolId`) VALUES
(1, 'Computer Science', 1);

INSERT INTO `tbllevel` (`Id`, `levelName`) VALUES
(1, 'Level 100'),
(2, 'Level 200'),
(3, 'Level 300');

INSERT INTO `tblsession` (`Id`, `sessionName`, `isActive`) VALUES
(1, '2023/2024', 1);

INSERT INTO `tblsemester` (`Id`, `semesterName`) VALUES
(1, 'First Semester'),
(2, 'Second Semester');

INSERT INTO `tblstudent` (`Id`, `firstName`, `lastName`, `otherName`, `matricNo`, `password`, `facultyId`, `departmentId`, `levelId`) VALUES
(1, 'John', 'Doe', 'Smith', 'STU001', 'password', 1, 1, 1);

-- More tables would be needed for a complete system, but these are the essential ones to get started