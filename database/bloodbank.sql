-- phpMyAdmin SQL Dump
-- version 4.3.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Sep 14, 2019 at 02:02 PM
-- Server version: 5.6.24
-- PHP Version: 5.6.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `bloodbank`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE IF NOT EXISTS `account` (
  `Username` varchar(46) DEFAULT NULL,
  `Password` varchar(46) DEFAULT NULL,
  `EmailAddress` varchar(46) NOT NULL DEFAULT '',
  `AccountType` varchar(49) DEFAULT NULL,
  `action` varchar(49) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`Username`, `Password`, `EmailAddress`, `AccountType`, `action`) VALUES
('yeshu', 'da83ff4b51da13a18557d5f85e397d1b', 'yeshambelasmare665@gmail.com', 'admin', 'Active'),
('sisay', 'd11a5b51cdf3967f9e4dd61f93d6dd4d', 'sis@gmail.com', 'nurse', 'Active'),
('yibe', '42ff023c3bc5982cf54e4a6ddb889f3c', 'yibe@gmail.com', 'lab', 'Deactive'),
('agegn', '5e8d9e698964a0e2d05f20b06f4a37de', 'age@gmail.com', 'seeker', 'Active'),
('getasew', 'd668ccf96f7cda1a8b83d62507e3dc5e', 'getasew@gmail.com', 'stock', 'Active'),
('gebish', 'a46283c848be200720b60274cf01926c', 'gebish@gmail.com', 'lab', 'Active'),
('amsalu', '458b447cbd6f9c3176c15a50ef9a22cf', 'amsie@gmail.com', 'nurse', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE IF NOT EXISTS `appointment` (
  `Req_no` int(11) NOT NULL,
  `DID` int(11) NOT NULL,
  `Appo_camp` varchar(25) NOT NULL,
  `Appo_time` time NOT NULL,
  `Appo_date` date NOT NULL,
  `Appo_by` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`Req_no`, `DID`, `Appo_camp`, `Appo_time`, `Appo_date`, `Appo_by`) VALUES
(1, 101, '0', '00:00:00', '2019-05-23', 'sis'),
(2, 102, '0', '03:35:00', '2019-05-24', 'sis'),
(1, 101, 'dtu', '10:20:00', '2019-05-29', 'sis'),
(1, 101, 'dtu', '04:15:00', '2019-05-08', 'sis'),
(1, 101, 'dtu', '04:15:00', '2019-05-08', 'sis'),
(3, 111, 'merawi', '09:15:00', '2019-05-29', 'gebish'),
(5, 103, 'cccc', '11:53:00', '2019-06-20', 'amsalu'),
(11, 120, 'dtu', '04:10:00', '2019-06-27', 'sisay'),
(13, 123, 'dtu', '05:08:00', '2019-06-29', 'sisay'),
(18, 118, 'hjdgxf', '05:06:00', '2019-06-30', 'sisay'),
(21, 129, 'adsd', '05:06:00', '2019-06-28', 'sisay');

-- --------------------------------------------------------

--
-- Table structure for table `blood`
--

CREATE TABLE IF NOT EXISTS `blood` (
  `Pack_no` int(11) NOT NULL,
  `DID` int(11) NOT NULL,
  `Blood_type` varchar(11) NOT NULL,
  `Rh` varchar(11) NOT NULL,
  `Registration_date` date NOT NULL,
  `Expire_date` date NOT NULL,
  `Small_unit` double NOT NULL,
  `Blood_status` varchar(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1010 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood`
--

INSERT INTO `blood` (`Pack_no`, `DID`, `Blood_type`, `Rh`, `Registration_date`, `Expire_date`, `Small_unit`, `Blood_status`) VALUES
(1001, 101, 'AB+', 'Rh+', '2019-05-09', '2019-06-13', 350, 'Expired'),
(1005, 101, 'B+', 'Rh+', '2019-06-05', '2019-07-10', 450, 'Available'),
(1006, 112, 'O+', 'Rh+', '2019-06-14', '2019-06-19', 450, 'Expired'),
(1008, 102, 'A+', 'Rh+', '2019-06-25', '2019-07-30', 450, 'Available'),
(1009, 104, 'B-', 'Rh-', '2019-06-27', '2019-08-01', 450, 'reserved');

-- --------------------------------------------------------

--
-- Table structure for table `bloodrequest`
--

CREATE TABLE IF NOT EXISTS `bloodrequest` (
  `HIC` varchar(11) NOT NULL,
  `HIN` varchar(24) NOT NULL,
  `Patient_name` varchar(24) NOT NULL,
  `Sex` varchar(11) NOT NULL,
  `Pat_blood_type` varchar(11) NOT NULL,
  `Required_blood_type` varchar(100) NOT NULL,
  `No_Units_Needed` double NOT NULL,
  `Request_type` varchar(39) NOT NULL,
  `Request_date` date NOT NULL,
  `Status` varchar(25) NOT NULL,
  `Unread` varchar(25) NOT NULL,
  `Priority` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bloodrequest`
--

INSERT INTO `bloodrequest` (`HIC`, `HIN`, `Patient_name`, `Sex`, `Pat_blood_type`, `Required_blood_type`, `No_Units_Needed`, `Request_type`, `Request_date`, `Status`, `Unread`, `Priority`) VALUES
('ccc', 'DTH', 'Almaz', 'female', 'A+', 'Accidents', 350, 'Cancer', '2019-05-31', 'seekerseenresponse', 'no', 4),
('vvv', 'vvvv', 'vvvvv', 'male', 'AB+', 'A+', 450, 'sickle cell', '2019-05-31', 'seekerseenresponse', 'no', 5),
('vvv', 'vv', 'ccc', 'female', 'AB+', 'O+', 450, 'select', '2019-06-05', 'seekerseenresponse', 'no', 0),
('DTH12', 'DTH', 'Abeba', 'female', 'B+', 'AB+', 350, 'Surgery', '2019-06-06', 'seekerseenresponse', 'no', 3),
('erw', 'werty', 'vvvv', 'female', 'O-', 'B+', 450, 'Cancer', '2019-06-08', 'seekerseenresponse', 'no', 4),
('ccc1 ', 'cccccc', 'cccc', 'male', 'A+', 'AB+', 350, 'Pregenanet women', '2019-06-26', 'seekerseenresponse', 'no', 2),
('ggg', ' gshgc', 'iudxkjghvb', 'male', 'AB+', 'B-', 450, 'Cancer', '2019-06-28', 'no', 'no', 4);

-- --------------------------------------------------------

--
-- Table structure for table `collectblood`
--

CREATE TABLE IF NOT EXISTS `collectblood` (
  `DID` int(11) NOT NULL,
  `Blood_type` varchar(11) NOT NULL,
  `Small_unit` double NOT NULL,
  `Collected_by` varchar(25) NOT NULL,
  `Coll_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `collectblood`
--

INSERT INTO `collectblood` (`DID`, `Blood_type`, `Small_unit`, `Collected_by`, `Coll_date`) VALUES
(110, 'O-', 450, 'sisay', '2019-06-05'),
(102, 'select', 0, 'amsalu', '2019-06-20'),
(117, 'B+', 450, 'sisay', '2019-06-25');

-- --------------------------------------------------------

--
-- Table structure for table `donation_request`
--

CREATE TABLE IF NOT EXISTS `donation_request` (
  `Req_no` int(11) NOT NULL,
  `DID` int(11) NOT NULL,
  `Region` varchar(24) NOT NULL,
  `Zone` varchar(24) NOT NULL,
  `Woreda` varchar(24) NOT NULL,
  `Kebele` varchar(24) NOT NULL,
  `Request_Date` date NOT NULL,
  `Pnumber` varchar(15) NOT NULL,
  `Email` varchar(55) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donation_request`
--

INSERT INTO `donation_request` (`Req_no`, `DID`, `Region`, `Zone`, `Woreda`, `Kebele`, `Request_Date`, `Pnumber`, `Email`) VALUES
(1, 101, 'Amhra', 'Dgonder', 'Farta', '04', '2019-05-09', '0936350622', 'gebish@gmail.com'),
(2, 102, 'Amhra', 'Dgonder', 'Farta', '05', '2019-05-09', '0904564824', 'yeshamelasmare665@gmail.com'),
(3, 111, 'amhara', 'westgojjam', 'mecha', '03', '2019-05-16', '0935455565', 'sis@gmail.com'),
(4, 111, 'amhara', 'westgojjam', 'mecha', '03', '2019-05-24', '0904564824', 'agegn@gmail.com'),
(5, 103, '', 'sdfgh', 'sdfg', 'sdfgh', '2019-05-30', '3456789874', 'dfg@ghj.fghj'),
(6, 103, '', 'sdfgh', 'sdfg', 'sdfgh', '2019-05-30', '3456789874', 'dfg@ghj.com'),
(7, 110, 'fghjklzfghjnm', 'lfghjk', 'kjhgfd', 'lhgfds', '2019-05-30', '1234567890', 'yeshambelasmare665@gmail.com'),
(8, 102, 'Amhara', 'DGonder', 'Farta', 'sdfgh', '2019-06-11', '3456789 ', 'sis@gmail.com'),
(9, 117, 'amhara', 'westgon', 'farta', '03', '2019-06-25', '0978123456', 'amsie@gmail.com'),
(10, 122, 'amhara', 'westgon', 'farta', '03', '2019-06-25', '0904564824', 'gebish@gmail.com'),
(11, 120, 'amhara', 'westgon', 'farta', '03', '2019-06-25', '0978123456', 'amsie@gmail.com'),
(12, 122, 'amhara', 'westgon', 'farta', '03', '2019-06-26', '0904564824', 'amsie@gmail.com'),
(13, 123, 'amhara', 'westgon', 'farta', '03', '2019-06-26', '0978123456', 'gebish@gmail.com'),
(14, 125, 'amhara', 'debretabor', 'gfjhnd', '04', '2019-06-26', '0978123456', 'gebish@gmail.com'),
(15, 102, 'amhara', 'westgon', 'farta', '03', '2019-06-26', '0904564824', 'gebish@gmail.com'),
(16, 118, 'amhara', 'westgon', 'farta', '03', '2019-06-26', '0978123456', 'agegnehu@gmail.com'),
(17, 118, 'amhara', 'westgon', 'farta', '03', '2019-06-26', '0978123456', 'agegnehu@gmail.com'),
(18, 118, 'amhara', 'westgon', 'farta', '03', '2019-06-26', '0978123456', 'agegnehu@gmail.com'),
(19, 129, 'yibeltal', 'aschenek', 'debretabor', '07', '2019-06-27', '0978123456', 'agegnehu@gmail.com'),
(20, 129, 'yibeltal', 'aschenek', 'debretabor', '07', '2019-06-27', '0978123456', 'agegnehu@gmail.com'),
(21, 129, 'áŠ áˆ›áˆ«', 'á‹°á‰¡á‰¥ áŒŽáŠ•á‹°áˆ­', 'á‹áˆ­áŒ£', '04', '2019-06-27', '0978123456', 'gebish@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `donor_registration`
--

CREATE TABLE IF NOT EXISTS `donor_registration` (
  `DID` int(11) NOT NULL,
  `Fname` varchar(20) NOT NULL,
  `Lname` varchar(20) NOT NULL,
  `Sex` varchar(11) NOT NULL,
  `Age` int(5) NOT NULL,
  `Occupation` varchar(30) NOT NULL,
  `Bweight` varchar(10) NOT NULL,
  `Pnumber` varchar(15) NOT NULL,
  `Email` varchar(50) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donor_registration`
--

INSERT INTO `donor_registration` (`DID`, `Fname`, `Lname`, `Sex`, `Age`, `Occupation`, `Bweight`, `Pnumber`, `Email`) VALUES
(101, 'Gebeyaw', 'Chalie', 'Male', 22, 'student', '57', '0936350622', 'gebish@gmail.com'),
(102, 'Yeshambel', 'Asmare', 'Male', 22, 'student', '56', '0904564824', 'yeshamelasmare665@gmail.com'),
(110, 'Yibeltal', 'Aschenek', 'Male', 23, 'student', '60', '0921342312', 'yibeltal@yahoo.com'),
(111, 'Sisaynesh', 'Antehunegn', 'Female', 22, 'student', '52', '0935455565', 'sis@gmail.com'),
(112, 'Agegnehu', 'Adane', 'Female', 22, 'student', '52', '0935455565', 'agegn@gmail.com'),
(114, 'Yonas', 'Demeke', 'Male', 23, 'student', '56', '0904564824', 'yonas@gmail.com'),
(115, 'ggg', 'ggggg', 'Female', 22, 'student', ' 47', '0921342312', 'yibeltal@yahoo.com'),
(116, 'habtamu', 'minwuyelet', 'Male', 24, 'student', '56', '0935343332', 'habte@gmail.com'),
(117, 'Gebeyaw', 'Chalie', 'Male', 24, 'student', '54', '9123456789', 'gebish@gmail.com'),
(118, 'Gebeyaw', 'Chalie', 'Male', 23, 'student', '53', '0936350622', 'gebish@gmail.com'),
(120, 'á‹¨áˆ»áˆá‰ áˆ', 'áŠ áˆµáˆ›áˆ¨', 'Male', 32, 'á‰°áˆ›áˆª', '56', '0904564824', 'yeshambelasmare@gmail.com'),
(121, 'á‹¨áˆ»áˆá‰ áˆ', 'áŠ áˆµáˆ›áˆ¨', 'Male', 32, 'á‰°áˆ›áˆª', '56', '0904564824', 'yeshambelasmare@gmail.com'),
(122, 'á‹¨áˆ»áˆá‰ áˆ', 'áŠ áˆµáˆ›áˆ¨', 'Male', 19, 'á‰°áˆ›áˆª', '54', '0904564824', 'amsie@gmail.com'),
(123, 'Agegnehu', 'Adane', 'Female', 23, 'student', '46', '0904564824', 'agegnehu@gmail.com'),
(124, 'áˆ²áˆ³á‹­áŠáˆ½', 'áŠ áŠ•á‰°áˆáŠáŠ', 'Female', 22, 'á‰°áˆ›áˆª', '52', '0935374658', 'amsie@gmail.com'),
(125, 'Yibeltal', 'Aschenek', 'Male', 23, 'student', '60', '0936350622', 'gebish@gmail.com'),
(126, 'Amsalu', 'Adane', 'Male', 25, 'student', '52', '0904564824', 'amsie@gmail.com'),
(127, 'Amsalu', 'Adane', 'Male', 25, 'student', '52', '0904564824', 'amsie@gmail.com'),
(128, 'dddd', 'eeee', 'Female', 32, 'student', '56', '0978123456', 'gebish@gmail.com'),
(129, 'tter', 'yyyy', 'Male', 24, 'student', '45', '0904564824', 'amsie@gmail.com'),
(130, 'Abebe', 'Kebede', 'Male', 43, 'student', '47', '0912345678', 'agegnehu@gmail.com'),
(131, 'hgbj', 'sgxuyh', 'Female', 36, 'student', '65', '0904564824', 'yeshambelasmare665@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE IF NOT EXISTS `feedback` (
  `feed_name` varchar(45) NOT NULL,
  `feed_email` varchar(65) NOT NULL,
  `comment` varchar(1000) NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feed_name`, `feed_email`, `comment`, `date`) VALUES
('qqqqqqqqq', 'qqqqq@bnm.com', 'qwertyuik bnmjhgf vffgtre', '2019-04-03'),
('sdfghjkjh', 'df@gmail.com', 'sdfghjkm,./', '2019-04-03'),
('xxxxx', 'yibe@gmail.com', 'rygfuhdftghj', '2019-05-07'),
('Yeshambel', 'yeshambelasmare665@gmail.com', 'This system is very very crucial to the volunter donor , continue like this be serious!', '2019-05-08'),
('Yeshambel', 'yeshamelasmare665@gmail.com', 'asdfghgf', '2019-05-11'),
('Yeshambel', 'yeshamelasmare665@gmail.com', 'asdfghgf', '2019-05-11'),
('yeshambel', 'yeshambelasmare665@gmail.com', 'This system is very comfortable so continue!', '2019-05-26'),
('Yeshambel', 'yeshambelasmare665@gmail.com', 'Good work!', '2019-06-05'),
('habtamu', 'habte@gmail.com', 'hi all', '2019-06-11'),
('Yeshambel', 'yehambelasmare665@gmail.com', 'This system is nice for the user!!!', '2019-06-13'),
('Yeshambel', 'yehambelasmare665@gmail.com', 'This system is nice for the user!!!', '2019-06-13'),
('Yeshambel', 'yehambelasmare665@gmail.com', ' ', '2019-06-13'),
('á‹¨áˆ»áˆá‰ áˆ', 'yeshambelasmare@gmail.com', 'á‹­áˆ…áŠ• áˆ²áˆµá‰°áˆ á‰ á‹°áˆá‰¥ á‹­áŒ á‰€áˆ™ï¼ï¼ï¼ á‹­áˆ…áŠ• áˆ²áˆµá‰°áˆ á‰ á‹°áˆá‰¥ á‹­áŒ á‰€áˆ™ï¼ï¼ï¼ á‹­áˆ…áŠ• áˆ²áˆµá‰°áˆ á‰ á‹°áˆá‰¥ á‹­áŒ á‰€áˆ™ï¼ï¼ï¼ \r\ná‹­áˆ…áŠ• áˆ²áˆµá‰°áˆ á‰ á‹°áˆá‰¥ á‹­áŒ á‰€áˆ™ï¼ï¼ï¼ \r\ná‹­áˆ…áŠ• áˆ²áˆµá‰°áˆ á‰ á‹°áˆá‰¥ á‹­áŒ á‰€áˆ™ï¼ï¼ï¼ ', '2019-06-25');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE IF NOT EXISTS `news` (
  `Headline` varchar(200) NOT NULL,
  `News` varchar(20000) NOT NULL,
  `Date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`Headline`, `News`, `Date`) VALUES
('yrghdbgiujvkchxbukgj', 'vdtufjhgrbtnklfhdcsxvc kfm,cbxlhjxvdmbnxn,mc lhjdnmvbckj ', '2019-05-08'),
('yhjfndmskldx', 'rhjfidjkcgbjhdxmnsf.dx\r\nuirhjfijkdhrjkdhfncf\r\nfhrkjdcnkfnckm,\r\nthjfknmdclk.j,dnmkfm\r\nrhfkdcnkjfxbdhjnmfcjkmf', '2019-05-08'),
('zzzzzz', 'afdsdfgh7ytfdfcxsdeeg', '2019-05-14'),
('aaaaallllll', 'Do not worry about this. Do not worry about this.\r\nDo not worry about this.\r\nDo not worry about this.\r\nDo not worry about this.', '2019-05-18'),
('hi, all of you', 'close close close close close close\r\nclose close close close close close\r\nclose close close close close close\r\nclose close close close close close', '2019-05-18'),
('Hi ', 'This blood bank system is well organized and continue to do more!', '2019-05-26'),
('Congatulation', 'To all graduate class student congra congra\r\ncongra\r\ncongra\r\ncongra...................', '2019-06-05'),
('Hi all of you!', 'Hi all Hi all Hi all Hi all\r\nHi all Hi all Hi all Hi all\r\nHi all Hi all Hi all Hi all\r\nHi all Hi all Hi all Hi all', '2019-06-09'),
('á‹¨áˆ»áˆá‰ áˆ áŠ áˆµáˆ›áˆ¨', 'á‰ á‹›áˆ¬á‹ áŠ¥áˆˆá‰µ áˆ›áˆˆá‰µáˆ á‰ á‰€áŠ• 05/10/2011 á‹“.áˆ.\r\ná‰ á‹›áˆ¬á‹ áŠ¥áˆˆá‰µ áˆ›áˆˆá‰µáˆ á‰ á‰€áŠ• 05/10/2011 á‹“.áˆ.\r\ná‰ á‹›áˆ¬á‹ áŠ¥áˆˆá‰µ áˆ›áˆˆá‰µáˆ á‰ á‰€áŠ• 05/10/2011 á‹“.áˆ.', '2019-06-12'),
('rdgfhjnm,', '4e5rtfygho8uikyjhbujk', '2019-06-20'),
('á‹¨áˆ»áˆá‰ áˆ', 'á‰ á‹›áˆ¬á‹ áŠ¥áˆˆá‰µ áˆ›áˆˆá‰µáˆ á‰ á‰€áŠ• 05/10/2011 á‹“.áˆ. á‰ á‹›áˆ¬á‹ áŠ¥áˆˆá‰µ áˆ›áˆˆá‰µáˆ á‰ á‰€áŠ• 05/10/2011 á‹“.áˆ. á‰ á‹›áˆ¬á‹ áŠ¥áˆˆá‰µ áˆ›áˆˆá‰µáˆ á‰ á‰€áŠ• 05/10/2011 á‹“.áˆ.', '2019-06-25'),
('Donation request', 'For all who are volunteer to donate the blood you can come to Debre tabor blood bank on date 30/10/2011 E.C at 2:00 oclock local time and donate you useful blood !', '2019-06-27');

-- --------------------------------------------------------

--
-- Table structure for table `realdonor`
--

CREATE TABLE IF NOT EXISTS `realdonor` (
  `Don_no` int(11) NOT NULL,
  `DID` int(11) NOT NULL,
  `Don_camp` varchar(24) NOT NULL,
  `Don_time` time NOT NULL,
  `Don_date` date NOT NULL,
  `Don_ex_date` date NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `realdonor`
--

INSERT INTO `realdonor` (`Don_no`, `DID`, `Don_camp`, `Don_time`, `Don_date`, `Don_ex_date`) VALUES
(1, 102, 'DTU', '11:15:00', '2019-05-09', '2019-08-07'),
(2, 102, 'bahirdar', '05:45:00', '2019-05-16', '2019-08-14'),
(3, 111, 'bahirdar', '12:11:00', '2019-05-16', '2019-08-14'),
(4, 111, 'DTU', '08:15:00', '2019-05-26', '2019-08-24'),
(5, 102, 'DTU', '09:48:00', '2019-06-05', '2019-09-03'),
(6, 110, 'dtu', '06:50:00', '2019-06-25', '2019-09-23'),
(7, 129, 'yfghcvjb', '04:55:00', '2019-06-27', '2019-09-25'),
(8, 102, 'bahirdar', '20:04:00', '2019-06-27', '2019-09-25');

-- --------------------------------------------------------

--
-- Table structure for table `response`
--

CREATE TABLE IF NOT EXISTS `response` (
  `HIC` varchar(11) NOT NULL,
  `HIN` varchar(24) NOT NULL,
  `Patient_name` varchar(24) NOT NULL,
  `Sex` varchar(11) NOT NULL,
  `Pat_blood_type` varchar(11) NOT NULL,
  `Required_blood_type` varchar(100) NOT NULL,
  `No_Units_Needed` double NOT NULL,
  `Request_type` varchar(39) NOT NULL,
  `Request_date` date NOT NULL,
  `Priority` int(2) NOT NULL,
  `Response` varchar(1000) NOT NULL,
  `Reserved_PN` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `response`
--

INSERT INTO `response` (`HIC`, `HIN`, `Patient_name`, `Sex`, `Pat_blood_type`, `Required_blood_type`, `No_Units_Needed`, `Request_type`, `Request_date`, `Priority`, `Response`, `Reserved_PN`) VALUES
('ccc', 'DTH', 'Almaz', 'female', 'A+', 'Accidents', 350, 'Cancer', '2019-05-31', 4, 'sdrftghj', 0),
('vvv', 'vvvv', 'vvvvv', 'male', 'AB+', 'A+', 450, 'sickle cell', '2019-05-31', 5, 'You can take your requested blood.', 1003),
('vvv', 'vv', 'ccc', 'female', 'AB+', 'O+', 450, 'select', '2019-06-05', 0, 'You can take your requested blood!', 1004),
('DTH12', 'DTH', 'Abeba', 'female', 'B+', 'AB+', 350, 'Surgery', '2019-06-06', 0, 'you can take your requested blood!', 1001),
('erw', 'werty', 'vvvv', 'female', 'O-', 'B+', 450, 'Cancer', '2019-06-08', 4, 'you can take your requested blood.', 1005),
('ccc1 ', 'cccccc', 'cccc', 'male', 'A+', 'AB+', 350, 'Pregenanet women', '2019-06-26', 2, 'You can take your requested blood!', 1007),
('ggg', ' gshgc', 'iudxkjghvb', 'male', 'AB+', 'B-', 450, 'Cancer', '2019-06-28', 4, 'asufjhkc', 1009);

-- --------------------------------------------------------

--
-- Table structure for table `screenblood`
--

CREATE TABLE IF NOT EXISTS `screenblood` (
  `Pack_no` int(11) NOT NULL,
  `DID` int(11) NOT NULL,
  `Blood_type` varchar(11) NOT NULL,
  `Rh` varchar(11) NOT NULL,
  `HIV` varchar(11) NOT NULL,
  `Hep_B` varchar(11) NOT NULL,
  `Hep_C` varchar(11) NOT NULL,
  `Malaria` varchar(11) NOT NULL,
  `Others` varchar(11) NOT NULL,
  `Current_status` varchar(11) NOT NULL,
  `Screen_date` date NOT NULL,
  `Expire_date` date NOT NULL,
  `Screen_By` varchar(25) NOT NULL,
  `Remark` varchar(1000) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=1010 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `screenblood`
--

INSERT INTO `screenblood` (`Pack_no`, `DID`, `Blood_type`, `Rh`, `HIV`, `Hep_B`, `Hep_C`, `Malaria`, `Others`, `Current_status`, `Screen_date`, `Expire_date`, `Screen_By`, `Remark`) VALUES
(1001, 102, 'A+', 'Rh-', 'negative', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-05-16', '2019-06-20', 'asdfghj', 'awertyu'),
(1002, 101, 'AB+', 'Rh+', 'positive', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-05-09', '2019-06-13', 'yeshambel', 'It is safe blood for the blood seeker!'),
(1003, 111, 'A+', 'Rh-', 'negative', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-05-26', '2019-06-30', 'asmare', 'dfghjhgfdsd'),
(1004, 103, 'O+', 'Rh-', 'negative', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-06-05', '2019-07-10', 'Yibeltal', 'asdfghsdfgh'),
(1005, 101, 'B+', 'Rh+', 'negative', 'pure', 'infected', 'pure', '', 'safe', '2019-06-05', '2019-07-10', 'yibe', ''),
(1006, 110, 'AB+', 'Rh-', 'negative', 'pure', 'pure', 'pure', '', 'safe', '2019-06-17', '2019-07-22', 'gebish', ''),
(1007, 110, 'AB+', 'Rh-', 'negative', 'pure', 'pure', 'pure', '', 'safe', '2019-06-17', '2019-07-22', 'gebish', ''),
(1008, 102, 'A+', 'Rh+', 'negative', 'infected', 'infected', 'pure', '', 'safe', '2019-06-25', '2019-07-30', 'gebish', ''),
(1009, 104, 'B-', 'Rh-', 'negative', 'pure', 'pure', 'pure', '', 'safe', '2019-06-27', '2019-08-01', 'gebish', '');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `Fname` varchar(46) DEFAULT NULL,
  `Lname` varchar(46) DEFAULT NULL,
  `Gender` varchar(46) DEFAULT NULL,
  `Age` int(11) NOT NULL,
  `EmailAddress` varchar(46) NOT NULL DEFAULT '',
  `PhoneNumber` int(11) DEFAULT NULL,
  `Country` varchar(46) DEFAULT NULL,
  `City` varchar(46) DEFAULT NULL,
  `AccountType` varchar(46) DEFAULT NULL,
  `Username` varchar(46) DEFAULT NULL,
  `Password` varchar(46) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`Fname`, `Lname`, `Gender`, `Age`, `EmailAddress`, `PhoneNumber`, `Country`, `City`, `AccountType`, `Username`, `Password`) VALUES
('Yeshambel', 'Asmare', 'male', 22, 'yeshambelasmare665@gmail.com', 904564824, 'Ethiopia', 'Debretabor', 'admin', 'yeshu', 'da83ff4b51da13a18557d5f85e397d1b'),
('Sisaynesh', 'Antehunegn', 'Female', 21, 'sis@gmail.com', 935343332, 'Ethiopia', 'Merawi', 'nurse', 'sisay', 'd11a5b51cdf3967f9e4dd61f93d6dd4d'),
('Yibeltal', 'Aschenek', 'Male', 24, 'yibe@gmail.com', 949894657, 'Ethiopia', 'Debretabor', 'lab', 'yibe', 'c7f38e188f9cff3df985c953ec72b2eb'),
('Agegnehu', 'Adane', 'Female', 22, 'age@gmail.com', 949894657, 'Ethiopia', 'Debretabor', 'seeker', 'agegn', '5e8d9e698964a0e2d05f20b06f4a37de'),
('Getasew', 'Asmare', 'Male', 18, 'getasew@gmail.com', 926817696, 'Ethiopia', 'Merawi', 'stock', 'getasew', 'd668ccf96f7cda1a8b83d62507e3dc5e'),
('Gebeyaw', 'Chalie', 'Male', 21, 'gebish@gmail.com', 936350622, 'Ethiopia', 'Debretabor', 'lab', 'gebish', 'a46283c848be200720b60274cf01926c'),
('Amsalu', 'Tiruneh', 'Male', 12, 'amsie@gmail.com', 978123456, 'Ethiopia', 'Finoteselam', 'nurse', 'amsalu', '458b447cbd6f9c3176c15a50ef9a22cf');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`EmailAddress`);

--
-- Indexes for table `blood`
--
ALTER TABLE `blood`
  ADD PRIMARY KEY (`Pack_no`);

--
-- Indexes for table `donation_request`
--
ALTER TABLE `donation_request`
  ADD PRIMARY KEY (`Req_no`);

--
-- Indexes for table `donor_registration`
--
ALTER TABLE `donor_registration`
  ADD PRIMARY KEY (`DID`);

--
-- Indexes for table `realdonor`
--
ALTER TABLE `realdonor`
  ADD PRIMARY KEY (`Don_no`);

--
-- Indexes for table `screenblood`
--
ALTER TABLE `screenblood`
  ADD PRIMARY KEY (`Pack_no`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`EmailAddress`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blood`
--
ALTER TABLE `blood`
  MODIFY `Pack_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1010;
--
-- AUTO_INCREMENT for table `donation_request`
--
ALTER TABLE `donation_request`
  MODIFY `Req_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=22;
--
-- AUTO_INCREMENT for table `donor_registration`
--
ALTER TABLE `donor_registration`
  MODIFY `DID` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=132;
--
-- AUTO_INCREMENT for table `realdonor`
--
ALTER TABLE `realdonor`
  MODIFY `Don_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=9;
--
-- AUTO_INCREMENT for table `screenblood`
--
ALTER TABLE `screenblood`
  MODIFY `Pack_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1010;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
