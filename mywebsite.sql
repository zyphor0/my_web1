-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 17, 2023 at 01:56 PM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mywebsite`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
CREATE TABLE IF NOT EXISTS `booking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Full_Name` text NOT NULL,
  `Phone_number` varchar(20) NOT NULL,
  `email1` text NOT NULL,
  `Passport_number` varchar(20) NOT NULL,
  `Reservation_level1` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=24 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `Full_Name`, `Phone_number`, `email1`, `Passport_number`, `Reservation_level1`) VALUES
(1, 'ala', '056748', 'ala@gmail.com', '085763', 'middle'),
(2, 'krmmm', '7077584', 'krmm@gmail.com', '55456455', 'high'),
(3, 'jumm', '7777755', 'jumm@gmail.com', '5545605', 'low'),
(4, 'ali', '77777559', 'ali21@gmail.com', '7854564550', 'middle'),
(5, 'aahmad', '555555', 'ahamd@gmail.com', '65555', 'high');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

DROP TABLE IF EXISTS `offers`;
CREATE TABLE IF NOT EXISTS `offers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Name_Country` text NOT NULL,
  `Ticket_price` text NOT NULL,
  `Duration` text NOT NULL,
  `Reservation_level` text NOT NULL,
  `Notes` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `Name_Country`, `Ticket_price`, `Duration`, `Reservation_level`, `Notes`) VALUES
(1, 'usa', 'across', '2500', 'mid', 'midd'),
(2, 'japen', 'south', '4000', 'high', 'bgbtjk'),
(3, 'Yemen', '888', 'aa', 'middle', 'aa'),
(4, 'uk', 'north', '3000', 'middle', 'by fjf');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  `username` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `username`, `email`, `password`) VALUES
(1, 'www', 'ww', '03wwe@gmail.com', 'f1c1592588411002af340cbaedd6fc33'),
(2, 'ahamd', 'ahamd', 'aham34@gmail.com', '0000'),
(3, 'admmin', 'admn', 'admn@gmail.com', '1234');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
