-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2024 at 02:34 PM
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
-- Database: `city`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminreg`
--

CREATE TABLE `adminreg` (
  `aid` int(5) NOT NULL,
  `aname` varchar(30) DEFAULT NULL,
  `adesignation` varchar(30) DEFAULT NULL,
  `apassword` varchar(30) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminreg`
--

INSERT INTO `adminreg` (`aid`, `aname`, `adesignation`, `apassword`, `regdate`) VALUES
(1, 'Jayesh Saini', 'IPS', '1234567', '2024-07-10 11:11:54'),
(2, 'Devansh Singh', 'IPS', '09876', '2024-07-10 11:23:41'),
(3, 'Kaushal Mehra', 'IPS', '123', '2024-07-10 11:28:32'),
(4, 'Jayesh', 'IPS', '123', '2024-07-11 11:42:02'),
(5, 'Elon Musk', 'IPS', 'e123M', '2024-07-11 11:46:54'),
(6, 'Kaushal Mehra', 'IPS', '2345', '2024-07-12 12:55:45'),
(7, 'Kaushal Mehra', 'IPS', '2345', '2024-07-12 12:57:04'),
(8, 'jayesh735', 'IPS', '338885jS!', '2024-07-12 13:00:53');

-- --------------------------------------------------------

--
-- Table structure for table `criminal`
--

CREATE TABLE `criminal` (
  `cid` int(5) NOT NULL,
  `cname` varchar(30) DEFAULT NULL,
  `cgender` varchar(10) DEFAULT NULL,
  `cheight` varchar(10) DEFAULT NULL,
  `cweight` varchar(10) DEFAULT NULL,
  `pstdid` varchar(10) DEFAULT NULL,
  `crimelvl` varchar(20) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `cpicture` varchar(200) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `criminal`
--

INSERT INTO `criminal` (`cid`, `cname`, `cgender`, `cheight`, `cweight`, `pstdid`, `crimelvl`, `status`, `cpicture`, `regdate`) VALUES
(10, 'Manu Katiyar', 'female', '5\'10', '100kg', '69420', 'Theft', 'caught', 'Hello', '2024-07-11 03:48:46'),
(11, 'Ishant Arora', 'Male', '5\'10', '100kg', '69420', 'Theft', 'caught', 'bello', '2024-07-11 03:48:59'),
(13, 'Manu Katiyar', 'female', '5\'10', 'Szxcb', 'zxc', 'Theft', 'Caught', 'jfhfstdhy', '2024-07-12 12:59:00');

-- --------------------------------------------------------

--
-- Table structure for table `emergency`
--

CREATE TABLE `emergency` (
  `sno` int(3) NOT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency`
--

INSERT INTO `emergency` (`sno`, `description`, `date`) VALUES
(6, 'Hello This is Elon MusK', '2024-07-11 11:49:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `usr_id` int(5) NOT NULL,
  `username` varchar(20) DEFAULT NULL,
  `user_fullname` varchar(30) DEFAULT NULL,
  `user_email` varchar(50) DEFAULT NULL,
  `user_pass` varchar(100) DEFAULT NULL,
  `user_address` varchar(100) DEFAULT NULL,
  `user_phone` varchar(10) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`usr_id`, `username`, `user_fullname`, `user_email`, `user_pass`, `user_address`, `user_phone`, `regdate`) VALUES
(1, 'james123', 'james kumar', 'james@gmail.com', '123456789', 'E-78', '1234567890', '2024-07-11 05:48:31'),
(2, 'okipokidoki69', 'Jayesh Saini', 'james@gmail.com', '1234567', 'E-78', '1234567890', '2024-07-11 05:50:11'),
(3, 'jayesh735', 'Jayesh Saini', 'sainijayesh735@gmail.com', '338885jS!', 'E-78', '9653062086', '2024-07-11 07:46:51'),
(4, 'Guddu Bhaiya', 'Jayesh Saini', 'james@gmail.com', 'j070305S!', 'E-78', '71361276', '2024-07-11 11:50:40'),
(5, 'Advitiya', 'Advitiya Sharma', 'advitiya23bit70015@ujhyhy.com', '12345678', 'jdtulf;io', '7697907979', '2024-07-14 08:30:33');

-- --------------------------------------------------------

--
-- Table structure for table `user_complaints`
--

CREATE TABLE `user_complaints` (
  `id` int(4) NOT NULL,
  `descr` varchar(1000) DEFAULT NULL,
  `pid` varchar(10) DEFAULT NULL,
  `regdate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_complaints`
--

INSERT INTO `user_complaints` (`id`, `descr`, `pid`, `regdate`, `status`) VALUES
(1, 'wdafesfgebgfsdfbg', '132423', '2024-07-11 11:49:56', 'Completed'),
(2, '', '', '2024-07-11 05:18:33', 'Rejected'),
(3, 'hello i am the new user', '', '2024-07-11 11:49:38', 'Completed'),
(4, 'testing', '', '2024-07-11 11:51:23', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminreg`
--
ALTER TABLE `adminreg`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `criminal`
--
ALTER TABLE `criminal`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `emergency`
--
ALTER TABLE `emergency`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`usr_id`);

--
-- Indexes for table `user_complaints`
--
ALTER TABLE `user_complaints`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminreg`
--
ALTER TABLE `adminreg`
  MODIFY `aid` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `criminal`
--
ALTER TABLE `criminal`
  MODIFY `cid` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `emergency`
--
ALTER TABLE `emergency`
  MODIFY `sno` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `usr_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `user_complaints`
--
ALTER TABLE `user_complaints`
  MODIFY `id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
