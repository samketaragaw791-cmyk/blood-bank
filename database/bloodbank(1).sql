-- phpMyAdmin SQL Dump
-- version 4.3.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2019 at 03:22 PM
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
  `Id` int(11) NOT NULL,
  `Username` varchar(46) DEFAULT NULL,
  `Password` varchar(46) DEFAULT NULL,
  `EmailAddress` varchar(46) DEFAULT NULL,
  `AccountType` varchar(49) DEFAULT NULL,
  `action` varchar(49) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`Id`, `Username`, `Password`, `EmailAddress`, `AccountType`, `action`) VALUES
(1, 'yeshu', 'da83ff4b51da13a18557d5f85e397d1b', 'yeshambelasmare665@gmail.com', 'admin', 'Active'),
(2, 'gebish', 'a46283c848be200720b60274cf01926c', 'gebish@gmail.com', 'nurse', 'Active'),
(3, 'yoni', 'b1bd441640687fb9d62ce755d1b010d4', 'yoni@gmail.com', 'lab', 'Active'),
(4, 'tiru', '41bce2ca5709b66296e6fb0209160c1e', 'tiru@gmail.com', 'seeker', 'Active'),
(5, 'habte', 'bab1d0f2969d00ed29335b2d3917f835', 'habte@gmail.com', 'stock', 'Active'),
(6, 'sis', 'fb5be496b0b960f3eee21dbdd24f9169', 'sis@gmail.com', 'nurse', 'Active'),
(7, 'agegn', '5e8d9e698964a0e2d05f20b06f4a37de', 'agegn@gmail.com', 'lab', 'Active'),
(8, 'gech', 'f5a779c90cd4f9d29f1f2a973c4487b7', 'gech@gmail.com', 'stock', 'Deactive'),
(10, 'yibe', 'c7f38e188f9cff3df985c953ec72b2eb', 'yibe@gmail.com', 'lab', 'Active');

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
(3, 111, 'merawi', '09:15:00', '2019-05-29', 'gebish');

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
) ENGINE=InnoDB AUTO_INCREMENT=1004 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood`
--

INSERT INTO `blood` (`Pack_no`, `DID`, `Blood_type`, `Rh`, `Registration_date`, `Expire_date`, `Small_unit`, `Blood_status`) VALUES
(1001, 101, 'AB+', 'Rh+', '2019-05-09', '2019-06-13', 350, 'Available'),
(1002, 101, 'AB+', 'Rh+', '2019-05-11', '2019-05-14', 450, 'Expired'),
(1003, 111, 'A+', 'Rh-', '2019-05-26', '2019-06-30', 450, 'Available');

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
  `Remark` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `bloodrequest`
--

INSERT INTO `bloodrequest` (`HIC`, `HIN`, `Patient_name`, `Sex`, `Pat_blood_type`, `Required_blood_type`, `No_Units_Needed`, `Request_type`, `Request_date`, `Status`, `Unread`, `Remark`) VALUES
('gg34', 'DTH', 'hcvnbkm', 'female', 'B+', 'AB+,B+,B-', 350, 'Pregenanet women', '2019-05-08', '', '', 'It is very serious!'),
('DTH06', 'Debretaborhospital', 'Abebe', 'male', 'O-', 'O+,O-,AB+', 450, 'Surgery', '2019-05-09', '', '', 'ehdchfvjnjhd'),
('DTH06', 'Debretaborhospital', 'dfghmj', 'female', 'O+', 'O+,O-,AB+', 450, 'sickle cell', '2019-05-10', '', '', 'asdfghm'),
('Dt11', 'Debretaborhospital', 'werku', 'male', 'B+', 'B+', 450, 'Cancer', '2019-05-10', 'seekerseenaccept', 'yes', 'asasa'),
('Dt11', 'Debretaborhospital', 'Abebe', 'female', 'AB+', 'AB+', 350, 'Cancer', '2019-05-10', 'seekerseenaccept', 'yes', 'sdfgh'),
('dt1', 'bahirdarbb', 'kebebush', 'female', 'AB+', 'AB+', 350, 'Accidents', '2019-05-10', 'seekerseenresponse', 'no', 'hgf'),
('bb1', 'Merawihosp', 'Zenebech', 'female', 'AB+', 'AB+', 350, 'Premature', '2019-05-10', 'seekerseenresponse', 'no', 'rew'),
('a1', 'asa', 'aza', 'male', 'B+', 'AB+', 450, 'select', '2019-05-10', 'seekerseenresponse', 'no', 'fds'),
('ccc', 'ccccc', 'ccc', 'female', 'AB+', 'AB+', 350, 'Cancer', '2019-05-12', 'seekerseenresponse', 'no', 'fghjk'),
('zzz', 'zzzz', 'Abebe', 'male', 'AB+', 'AB+', 350, 'Pregenanet women', '2019-05-14', 'seekerseenresponse', 'no', 'sdfghj'),
('ddrr', 'DTH', 'Almaz', 'female', 'O+', 'A+', 450, 'Cancer', '2019-05-26', 'seekerseenresponse', 'no', 'sdfg'),
('ddrr', 'DTH', 'Almaz', 'female', 'O+', 'A+', 450, 'Cancer', '2019-05-26', 'seekerseenresponse', 'no', 'sdfg'),
('ccc', 'DTH', 'aaa', 'male', 'B+', 'B+', 450, 'sickle cell', '2019-05-27', 'seekerseenresponse', 'no', 'wedfgf'),
('sdf234', 'sdf', 'asdfghjk', 'male', 'B+', 'B+', 450, 'select', '2019-05-30', 'yes', 'yes', ''),
('sdf234', 'DTH', 'Almaz', 'female', 'A+', 'A+', 350, 'select', '2019-05-30', 'yes', 'yes', '');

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
(101, 'AB+', 450, 'Yeshambel', '2019-05-09'),
(102, 'A+', 450, 'sis', '2019-05-16'),
(111, 'B+', 450, 'sis', '2019-05-16');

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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;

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
(7, 110, 'fghjklzfghjnm', 'lfghjk', 'kjhgfd', 'lhgfds', '2019-05-30', '1234567890', 'yeshambelasmare665@gmail.com');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `donor_registration`
--

INSERT INTO `donor_registration` (`DID`, `Fname`, `Lname`, `Sex`, `Age`, `Occupation`, `Bweight`, `Pnumber`, `Email`) VALUES
(101, 'Gebeyaw', 'Chalie', 'Male', 22, 'student', '57', '0936350622', 'gebish@gmail.com'),
(102, 'Yeshambel', 'Asmare', 'Male', 22, 'student', '56', '0904564824', 'yeshamelasmare665@gmail.com'),
(103, 'Ã¡â€¹Â¨Ã¡Ë†Â»Ã¡Ë†ÂÃ', 'Ã¡Å Â Ã¡Ë†ÂµÃ¡Ë†â€ºÃ', 'Male', 22, 'Ã¡â€°Â°Ã¡Ë†â€ºÃ¡Ë†Âª', '56', '0904564824', 'yeshamelasmare665@gmail.com'),
(110, 'Yibeltal', 'Aschenek', 'Male', 23, 'student', '60', '0921342312', 'yibeltal@yahoo.com'),
(111, 'Sisaynesh', 'Antehunegn', 'Female', 22, 'student', '52', '0935455565', 'sis@gmail.com'),
(112, 'Agegnehu', 'Adane', 'Female', 22, 'student', '52', '0935455565', 'agegn@gmail.com'),
(114, 'Yonas', 'Demeke', 'Male', 23, 'student', '56', '0904564824', 'yonas@gmail.com'),
(115, 'ggg', 'ggggg', 'Female', 22, 'student', ' 47', '0921342312', 'yibeltal@yahoo.com');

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
('yeshambel', 'yeshambelasmare665@gmail.com', 'This system is very comfortable so continue!', '2019-05-26');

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
('Hi ', 'This blood bank system is well organized and continue to do more!', '2019-05-26');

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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `realdonor`
--

INSERT INTO `realdonor` (`Don_no`, `DID`, `Don_camp`, `Don_time`, `Don_date`, `Don_ex_date`) VALUES
(1, 101, 'DTU', '11:15:00', '2019-05-09', '2019-08-07'),
(2, 102, 'bahirdar', '05:45:00', '2019-05-16', '2019-08-14'),
(3, 111, 'bahirdar', '12:11:00', '2019-05-16', '2019-08-14'),
(4, 111, 'DTU', '08:15:00', '2019-05-26', '2019-08-24');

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
) ENGINE=InnoDB AUTO_INCREMENT=1004 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `screenblood`
--

INSERT INTO `screenblood` (`Pack_no`, `DID`, `Blood_type`, `Rh`, `HIV`, `Hep_B`, `Hep_C`, `Malaria`, `Others`, `Current_status`, `Screen_date`, `Expire_date`, `Screen_By`, `Remark`) VALUES
(1001, 102, 'A+', 'Rh-', 'negative', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-05-16', '2019-06-20', 'asdfghj', 'awertyu'),
(1002, 101, 'AB+', 'Rh+', 'positive', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-05-09', '2019-06-13', 'yeshambel', 'It is safe blood for the blood seeker!'),
(1003, 111, 'A+', 'Rh-', 'negative', 'pure', 'pure', 'pure', 'pure', 'safe', '2019-05-26', '2019-06-30', 'asmare', 'dfghjhgfdsd');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `Id` int(11) NOT NULL,
  `Fname` varchar(46) DEFAULT NULL,
  `Lname` varchar(46) DEFAULT NULL,
  `Gender` varchar(46) DEFAULT NULL,
  `Age` int(11) NOT NULL,
  `EmailAddress` varchar(46) DEFAULT NULL,
  `PhoneNumber` int(11) DEFAULT NULL,
  `Country` varchar(46) DEFAULT NULL,
  `City` varchar(46) DEFAULT NULL,
  `AccountType` varchar(46) DEFAULT NULL,
  `Username` varchar(46) DEFAULT NULL,
  `Password` varchar(46) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`Id`, `Fname`, `Lname`, `Gender`, `Age`, `EmailAddress`, `PhoneNumber`, `Country`, `City`, `AccountType`, `Username`, `Password`) VALUES
(1, 'Yeshambel', 'Asmare', 'male', 22, 'yeshambelasmare665@gmail.com', 904564824, 'Ethiopia', 'Debretabor', 'admin', 'yeshu', 'da83ff4b51da13a18557d5f85e397d1b'),
(2, 'Gebeyaw', 'Chalie', 'Male', 22, 'gebish@gmail.com', 936350622, 'Ethiopia', 'Debretabor', 'nurse', 'gebish', 'a46283c848be200720b60274cf01926c'),
(3, 'Yonas', 'Demeke', 'Male', 23, 'yoni@gmail.com', 915715761, 'Ethiopia', 'Debretabor', 'lab', 'yoni', 'b1bd441640687fb9d62ce755d1b010d4'),
(4, 'Tiruneh', 'Atalel', 'Male', 22, 'tiru@gmail.com', 937363789, 'Ethiopia', 'Debretabor', 'seeker', 'tiru', '41bce2ca5709b66296e6fb0209160c1e'),
(5, 'Habtamu', 'Minwuyelet', 'Male', 23, 'habte@gmail.com', 929193238, 'Ethiopia', 'Debretabor', 'stock', 'habte', 'bab1d0f2969d00ed29335b2d3917f835'),
(6, 'Sisaynesh', 'Antehunegn', 'Female', 22, 'sis@gmail.com', 936350622, 'Ethiopia', 'Debretabor', 'nurse', 'sis', 'fb5be496b0b960f3eee21dbdd24f9169'),
(7, 'Agegnehu', 'Adane', 'Female', 22, 'agegn@gmail.com', 904564824, 'Ethiopia', 'Debretabor', 'lab', 'agegn', '5e8d9e698964a0e2d05f20b06f4a37de'),
(8, 'Getasew', 'Asmare', 'Male', 18, 'gech@gmail.com', 926817696, 'Ethiopia', 'Merawi', 'stock', 'gech', 'f5a779c90cd4f9d29f1f2a973c4487b7'),
(10, 'Yibltal', 'Aschenek', 'Male', 24, 'yibe@gmail.com', 936350622, 'Ethiopia', 'Debretabor', 'lab', 'yibe', 'c7f38e188f9cff3df985c953ec72b2eb');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`Id`);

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
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `blood`
--
ALTER TABLE `blood`
  MODIFY `Pack_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1004;
--
-- AUTO_INCREMENT for table `donation_request`
--
ALTER TABLE `donation_request`
  MODIFY `Req_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `realdonor`
--
ALTER TABLE `realdonor`
  MODIFY `Don_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `screenblood`
--
ALTER TABLE `screenblood`
  MODIFY `Pack_no` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=1004;
--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
