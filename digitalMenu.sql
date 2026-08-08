-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 24, 2025 at 04:13 AM
-- Server version: 8.0.41-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digitalMenu`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `categoryID` int NOT NULL,
  `categoryName` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `imageURL` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categoryID`, `categoryName`, `imageURL`, `status`, `description`) VALUES
(1, 'Vegetables', 'images/categoryImages/1/vegetables.jpeg', 'ACTIVE', 'All kinds of Vegetables'),
(2, 'Flour', 'images/categoryImages/2/flours.jpg', 'ACTIVE', 'All types of Flours'),
(3, 'Oils', 'images/categoryImages/3/oils.png', 'ACTIVE', 'All types of Cooking Oils');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `productID` int NOT NULL,
  `productName` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `unitPrice` decimal(6,2) NOT NULL DEFAULT '1.00',
  `measuredBy` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `imageURL` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `categoryID` int NOT NULL DEFAULT '1',
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`productID`, `productName`, `unitPrice`, `measuredBy`, `imageURL`, `status`, `categoryID`, `description`) VALUES
(1, 'Carrot', 5.00, 'Kilogram', 'images/productImages/1/carrot.jpeg', 'ACTIVE', 1, 'Fresh'),
(2, 'Egg Plant', 6.00, 'Kilogram', 'images/productImages/2/eggPlant.jpeg', 'ACTIVE', 1, 'Imported'),
(3, 'Cauliflower', 9.00, 'Kilogram', 'images/productImages/3/cauliflower.jpeg', 'ACTIVE', 1, 'Made in Canada'),
(4, 'Red Rice Flour', 7.00, 'Kilogram', 'images/productImages/4/redRiceFLour.jpeg', 'ACTIVE', 2, 'Roasted'),
(5, 'Wheat Flour', 5.00, 'Kilogram', 'images/productImages/5/wheatFlour.png', 'ACTIVE', 2, 'Whole grain'),
(6, 'Corn Flour', 8.00, 'Kilogram', 'images/productImages/6/cornFLour.jpg', 'ACTIVE', 2, 'Imported'),
(7, 'Palm Oil', 8.00, 'Litre', 'images/productImages/7/palmOil.png', 'ACTIVE', 3, 'Plastic Bottle'),
(8, 'Coconut Oil', 15.00, 'Litre', 'images/productImages/8/coconutOil.png', 'ACTIVE', 3, 'Frozen Bottle'),
(9, 'Sunflower Oil', 10.00, 'Litre', 'images/productImages/9/sunflowerOil.png', 'ACTIVE', 3, '2 Litres Can');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int NOT NULL,
  `username` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `userEmail` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--
--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`categoryID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `categoryID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
