-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 11, 2025 at 08:51 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nutripro`
--

-- --------------------------------------------------------

--
-- Table structure for table `adlogin`
--

CREATE TABLE `adlogin` (
  `aid` int(20) NOT NULL,
  `adid` varchar(50) NOT NULL,
  `adpassword` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adlogin`
--

INSERT INTO `adlogin` (`aid`, `adid`, `adpassword`) VALUES
(1, 'nutri@gmail.com', 'nutri'),
(2, 'admin123@gmail.com', 'ad123'),
(3, 'admnut@gmail.com', 'ad324');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `fid` int(10) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `femail` varchar(50) NOT NULL,
  `fsubject` varchar(100) NOT NULL,
  `ffeedback` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`fid`, `fname`, `femail`, `fsubject`, `ffeedback`) VALUES
(1, 'Shreya', 'shreya@gmail.com', 'Meal tracking', 'Integrating Meal tracking feature would make it better..!!'),
(2, 'Bhavya', 'bhavya52@gmail.com', 'Diet Planning', 'Website can be improved by implementing Diet plan..'),
(4, 'Bhavya', 'bhavya@gmail.com', 'Gamify', 'Waiting for the website to gamify!!'),
(5, 'savita', 'shr@gmalcom', 'Diet Planning', 'jsgdywg');

-- --------------------------------------------------------

--
-- Table structure for table `ureg`
--

CREATE TABLE `ureg` (
  `rid` int(10) NOT NULL,
  `rname` varchar(20) NOT NULL,
  `remail` varchar(50) NOT NULL,
  `rphone` bigint(12) NOT NULL,
  `raddress` varchar(250) NOT NULL,
  `rpass` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ureg`
--

INSERT INTO `ureg` (`rid`, `rname`, `remail`, `rphone`, `raddress`, `rpass`) VALUES
(1, 'raksha', 'rakz321@gmail.com', 9718281268, 'Udupi', 'rak123'),
(2, 'Savita', 'savi345@gmail.com', 9328738223, 'Udupi,Karnataka', 'savi8712'),
(3, 'amogha', 'amogha517@gmail.com', 8237823821, 'Chikkamagaluru,Karnataka', 'amogha52'),
(4, 'Shailaja', 'shailaja62@gmail.com', 9728323222, 'Kutch,Gujarat', 'shail922');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adlogin`
--
ALTER TABLE `adlogin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`fid`);

--
-- Indexes for table `ureg`
--
ALTER TABLE `ureg`
  ADD PRIMARY KEY (`rid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adlogin`
--
ALTER TABLE `adlogin`
  MODIFY `aid` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `fid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ureg`
--
ALTER TABLE `ureg`
  MODIFY `rid` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
