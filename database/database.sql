-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jun 23, 2018 at 06:16 PM
-- Server version: 5.1.53
-- PHP Version: 5.3.4

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: bloodbank
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE IF NOT EXISTS `account` (
  `Id` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(46) DEFAULT NULL,
  `Password` varchar(46) DEFAULT NULL,
  `EmailAddress` varchar(46) DEFAULT NULL,
  `AccountType` varchar(49) DEFAULT NULL,
  `action` varchar(49) DEFAULT NULL,
  PRIMARY KEY(Id)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=5;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`Id`, `Username`, `Password`, `EmailAddress`, `AccountType`, `action`) VALUES
(3, 'aaaa', 'YWFhYQ==', 'yeshambelasmare665@gmail.com', 'nurse', 'Active');
 
-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user`(
  `Id` int(11) NOT NULL AUTO_INCREMENT,
  `Fname` varchar(46) DEFAULT NULL,
  `Lname` varchar(46) DEFAULT NULL,
  `Gender` varchar(46) DEFAULT NULL,
  `EmailAddress` varchar(46) DEFAULT NULL,
  `PhoneNumber` int(11) DEFAULT NULL,
  `Country` varchar(46) DEFAULT NULL,
  `City` varchar(46) DEFAULT NULL,
  `AccountType` varchar(46) DEFAULT NULL,
  `Username` varchar(46) DEFAULT NULL,
  `Password` varchar(46) DEFAULT NULL,
  PRIMARY KEY(Id)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=5;

--
-- Dumping data for table `user`
--
INSERT INTO `user` (`Id`,`Fname`, `Lname`, `Gender`, `EmailAddress`,`PhoneNumber` , `Country`, `City`, `AccountType`,`Username`, `Password`)
 VALUES(1,'yeshambel', 'Asmare','Male', 'yeshambelasmare665@gmail', '0904564824', 'Ethiopia', 'DT', 'nurse', 'aaaa','YWFhYQ==');

-- --------------------------------------------------------

 

 