-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2023 at 04:30 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Id` int(11) NOT NULL,
  `username` varchar(11) NOT NULL,
  `userpassword` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`Id`, `username`, `userpassword`) VALUES
(1, 'admin', 'admin12');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `Id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Description` varchar(300) NOT NULL,
  `Subject` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`Id`, `Name`, `Email`, `Description`, `Subject`) VALUES
(1, 'many', 'admin@gmail.com', 'i am owner this site', ''),
(2, 'aman', 'adm@gmail.com', 'i am buying a phone\ni am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a phonei am buying a', ''),
(3, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(4, '', '', '', ''),
(5, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(6, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(7, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(8, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(9, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(10, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(11, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', ''),
(12, 'jammu', 'banny@gmail.com', 'i have buyed a product ,it is awesome', 'product find'),
(13, 'jammu', 'banny@gmail.com', 'i have buyed a product ,it is awesome', 'product find'),
(14, 'jammu', 'banny@gmail.com', 'i have buyed a product ,it is awesome', 'product find'),
(15, 'jammu', 'banny@gmail.com', 'i have buyed a product ,it is awesome', 'product find'),
(16, 'jammu', 'banny@gmail.com', 'i have buyed a product ,it is awesome', 'product find'),
(17, 'hkkk', 'kkkk@gmail.com', 'Do you have any questions? Please do not hesitate to contact us directly. Our team will come back to you within a matter of hours to help you.', '');

-- --------------------------------------------------------

--
-- Table structure for table `search`
--

CREATE TABLE `search` (
  `id` int(15) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `search`
--

INSERT INTO `search` (`id`, `Name`, `Description`) VALUES
(1, 'laptop', 'Description of first Name'),
(2, 'mobile', 'Description of first Name'),
(3, 'tablet', 'Description of first Name');

-- --------------------------------------------------------

--
-- Table structure for table `tblproduct`
--

CREATE TABLE `tblproduct` (
  `Id` int(15) NOT NULL,
  `PName` varchar(100) NOT NULL,
  `PPrice` varchar(100) NOT NULL,
  `PImage` varchar(100) NOT NULL,
  `PCategory` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tblproduct`
--

INSERT INTO `tblproduct` (`Id`, `PName`, `PPrice`, `PImage`, `PCategory`) VALUES
(2, '  Realme Narzo yt ', '59000 ', 'Uploadimage/tablet1.png', 'Tablet'),
(3, ' Laptop jk', '50000', 'Uploadimage/laptop2.jpg', 'Home'),
(4, '  Laptop HP  ', '40000  ', 'Uploadimage/laptop1.png', 'Home'),
(5, 'Oppo Tablet', '25000', 'Uploadimage/tablet2.jpg', 'Tablet'),
(6, 'oneplus nord ', '20000', 'Uploadimage/mobile1.jpg', 'Home'),
(8, 'Laptop HP', '70000', 'Uploadimage/laptop1.png', 'Home'),
(9, 'Oppo Tablet', '25000', 'Uploadimage/tablet2.jpg', 'Home'),
(10, 'lenovo ', '75000', 'Uploadimage/laptop3.jpg', 'Laptop'),
(11, ' ipad', '110000  ', 'Uploadimage/apptab2.jpg', 'Tablet'),
(20, 'OPPO A78', '15000', 'Uploadimage/oppo7.png', 'Mobile'),
(21, 'OPPO F21s Pro', '35000', 'Uploadimage/oppo6.jpeg', 'Mobile'),
(22, 'OPPO A18', '18000', 'Uploadimage/oppo5.png', 'Mobile'),
(23, '  iphone 12   ', '80000  ', 'Uploadimage/ap1.png', 'Home'),
(24, 'iphone 13', '85000', 'Uploadimage/ap5.png', 'Mobile'),
(25, 'OnePlus Nord c3', '19000', 'Uploadimage/one2.png', 'Mobile'),
(26, 'iphone 14 pro', '180000', 'Uploadimage/ap1.png', 'Mobile'),
(27, 'iphone 13 pro', '130000', 'Uploadimage/ap2w.png', 'Mobile'),
(28, 'MacBook Air 13', '100000', 'Uploadimage/app3.png', 'Laptop'),
(29, 'HP RYZEN 3', '45000', 'Uploadimage/hp6.png', 'Laptop'),
(30, 'HP Fold intel7 ', '95000', 'Uploadimage/hp4.png', 'Laptop'),
(31, ' HP intel 5  ', '65000 ', 'Uploadimage/hp1.png', 'Laptop'),
(32, 'HP intel 7', '75000', 'Uploadimage/hp2.png', 'Laptop'),
(33, 'MacBook Air 14', '115000', 'Uploadimage/app2.png', 'Laptop'),
(34, '  MacBook Air 12  ', '99000  ', 'Uploadimage/app1.png', 'Home'),
(35, 'HP RYZEN 5', '78000', 'Uploadimage/hp3.png', 'Laptop'),
(36, 'Oppo Tablet', '35000', 'Uploadimage/apptab2.png', 'Tablet'),
(37, 'Xiaomi Tablet', '44000', 'Uploadimage/tab4.png', 'Tablet'),
(38, 'ipad', '120000', 'Uploadimage/apptab.png', 'Tablet'),
(39, 'Redmi pad', '45000', 'Uploadimage/tab1.png', 'Tablet'),
(40, 'Samsung galaxy z fold 5', '95000', 'Uploadimage/sam7.webp', 'Mobile'),
(41, 'OnePlus Nord c2', '25000', 'Uploadimage/mobile1.jpg', 'Mobile'),
(42, 'Realme Narzo N53', '25000', 'Uploadimage/mobile2.jpg', 'Mobile'),
(43, 'Oppo Reno 10 pro', '55000', 'Uploadimage/oppo3.jpg', 'Mobile'),
(44, 'oppo pad', '35000', 'Uploadimage/tab4.png', 'Tablet'),
(45, 'Redmi pad', '45000', 'Uploadimage/tab1.png', 'Tablet'),
(47, 'realme n10', '19000', 'Uploadimage/vp1.png', 'Home'),
(54, 'reame na10', '17800', 'Uploadimage/mobile2.jpg', 'Home'),
(55, 'reame na17', '17900', 'Uploadimage/apptab2.jpg', 'Home'),
(56, 'Laptop HP 3r', '61000', 'Uploadimage/hp3.png', 'Home'),
(57, 'Oppo Tablet  p1', '52000', 'Uploadimage/tablet2.jpg', 'Home'),
(59, 'Asus tablet', '45000', 'Uploadimage/apptab2.png', 'Tablet'),
(60, 'Laptop ASUS G1', '89000', 'Uploadimage/laptop2.jpg', 'Laptop');

-- --------------------------------------------------------

--
-- Table structure for table `tbluser`
--

CREATE TABLE `tbluser` (
  `Id` int(15) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Number` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbluser`
--

INSERT INTO `tbluser` (`Id`, `Username`, `Email`, `Number`, `Password`) VALUES
(9, 'hjj', 'hjj@gmail.com', '123457899', 'hjj'),
(10, 'admin', 'admin@gmail.com', '9897949596', 'admin'),
(11, 'hp', 'hp@gmail.com', '1234567899', 'hp'),
(12, 'bannyy', 'bannyy@gmail.com', '9897949596', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `search`
--
ALTER TABLE `search`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tblproduct`
--
ALTER TABLE `tblproduct`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `search`
--
ALTER TABLE `search`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tblproduct`
--
ALTER TABLE `tblproduct`
  MODIFY `Id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `Id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
