-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 25, 2024 at 02:25 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `galleryview112`
--

-- --------------------------------------------------------

--
-- Table structure for table `food_item`
--

DROP TABLE IF EXISTS `food_item`;
CREATE TABLE IF NOT EXISTS `food_item` (
  `food_id` int NOT NULL AUTO_INCREMENT,
  `foodname` varchar(100) DEFAULT NULL,
  `foodtype` varchar(100) NOT NULL,
  `description` varchar(1750) NOT NULL,
  `price` varchar(15) NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`food_id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `food_item`
--

INSERT INTO `food_item` (`food_id`, `foodname`, `foodtype`, `description`, `price`, `image`) VALUES
(22, 'Paneer Tikka', 'Indian Cuisine', 'Made from paneer marinated in a specified yoghurt mixture and then grilled or baked.', 'LKR. 1250.00', 'paneertikka.jpg'),
(27, 'Idly', 'Indian Cuisine', 'A savory steamed cake made from femented rice and urad dal (black gram dal) better.', 'LKR 70.00', 'Idly19.jpg'),
(28, 'Burger', 'Sri Lankan ', 'Famous in Sri Lankan ', 'LKR. 1000', 'buger.jpg'),
(30, 'Burger', 'Sri Lankan ', 'Famous in Sri Lankan ', 'LKR. 1000', 'buger.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `parking_bookings`
--

DROP TABLE IF EXISTS `parking_bookings`;
CREATE TABLE IF NOT EXISTS `parking_bookings` (
  `parking_id` int NOT NULL AUTO_INCREMENT,
  `customername` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `duration` varchar(55) NOT NULL,
  `slot` varchar(55) NOT NULL,
  `car_no` varchar(10) NOT NULL,
  PRIMARY KEY (`parking_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parking_bookings`
--

INSERT INTO `parking_bookings` (`parking_id`, `customername`, `date`, `duration`, `slot`, `car_no`) VALUES
(6, 'ewfef', '2003-01-02', '1', '17', 'wf'),
(10, 'Dilshad Naleem', '2002-01-01', '1', '1', '1234'),
(9, 'Dilshad Naleem', '2003-01-01', '2', '1', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `preorder`
--

DROP TABLE IF EXISTS `preorder`;
CREATE TABLE IF NOT EXISTS `preorder` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `customername` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contactnumber` int NOT NULL,
  `quantity` int NOT NULL,
  `foodtype` varchar(85) NOT NULL,
  `foodname` varchar(100) NOT NULL,
  `status` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `preorder`
--

INSERT INTO `preorder` (`order_id`, `customername`, `email`, `contactnumber`, `quantity`, `foodtype`, `foodname`, `status`, `date`, `time`) VALUES
(7, 'Dilshad Naleem', 'dilshadnaleem131@gmail.com', 725958832, 1, 'Indian Cuisine', 'Paneer Tikka', 'Canceled', '2003-01-01', '23:00:00'),
(6, 'Dilshad Naleem', 'dilshadnaleem13@gmail.com', 725958832, 1, 'SriLankan', 'kottu', 'Canceled', '2003-01-01', '01:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `staffregister`
--

DROP TABLE IF EXISTS `staffregister`;
CREATE TABLE IF NOT EXISTS `staffregister` (
  `staff_id` int NOT NULL AUTO_INCREMENT,
  `firstname` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `DOB` date NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(15) NOT NULL,
  PRIMARY KEY (`staff_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `staffregister`
--

INSERT INTO `staffregister` (`staff_id`, `firstname`, `lastname`, `gender`, `DOB`, `email`, `password`) VALUES
(5, 'Dilshad', 'Naleem', 'Male', '2003-01-01', 'dilshadnaleem131@gmail.com', '123');

-- --------------------------------------------------------

--
-- Table structure for table `table_reservation`
--

DROP TABLE IF EXISTS `table_reservation`;
CREATE TABLE IF NOT EXISTS `table_reservation` (
  `table_id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contactno` int NOT NULL,
  `bookingdate` date NOT NULL,
  `bookingtime` time NOT NULL,
  `numberofadults` int NOT NULL,
  `numberofchildrens` int NOT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`table_id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `table_reservation`
--

INSERT INTO `table_reservation` (`table_id`, `fullname`, `email`, `contactno`, `bookingdate`, `bookingtime`, `numberofadults`, `numberofchildrens`, `status`) VALUES
(2, 'Dilshad ', 'dilshadnaleem13@gmail.com', 725958832, '2003-01-01', '00:00:00', 1, 1, 'Confirmed'),
(3, 'Dilshad Naleem', 'dilshadnaleem131@gmail.com', 725958832, '2003-01-01', '00:00:00', 1, 1, 'cancel'),
(4, 'Di', 'dilshadnaleem1311@gmail.com', 725958832, '2003-01-01', '02:00:00', 1, 1, 'Pending'),
(5, 'Dilshad Naleem', 'dilshadnaleem1@gmail.com', 725958832, '2025-01-01', '01:00:00', 1, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `date` date NOT NULL,
  `email` varchar(75) NOT NULL,
  `password` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `gender`, `date`, `email`, `password`) VALUES
(29, 'ce', 'edfew', 'male', '2003-01-01', 'dilshadnaleem1311@gmail.com', 'Q2wertyu@dichu'),
(30, 'Dilshad', 'Naleem', 'male', '2003-01-01', 'dilshadnaleem13@gmail.com', '123'),
(31, 'Dilshad', 'Naleem', 'male', '2003-01-01', 'dilshadnaleem1300@gmail.com', '123'),
(28, 'Dilshad', 'Naleem', 'male', '2003-01-01', 'dilshadnaleem131@gmail.com', '123');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
