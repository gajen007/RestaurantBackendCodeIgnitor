CREATE TABLE `categories` (
  `categoryID` int NOT NULL,
  `categoryName` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `imageURL` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
);

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`categoryID`, `categoryName`, `imageURL`, `status`, `description`) VALUES
(1, 'Burgers', 'images/categoryImages/1/burgers.png', 'ACTIVE', 'All Ranges'),
(2, 'Beverages', 'images/categoryImages/2/beverages.jpg', 'ACTIVE', 'Hot, Cold, Canned etc'),
(3, 'Bites', 'images/categoryImages/3/bites.png', 'ACTIVE', 'Mostly with oiled'),
(4, 'Wraps', 'images/categoryImages/4/wraps.jpeg', 'ACTIVE', 'All kinds');

-- --------------------------------------------------------

--
-- Table structure for table `combos`
--

CREATE TABLE `combos` (
  `comboID` int NOT NULL,
  `comboName` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `comboPrice` decimal(6,2) NOT NULL DEFAULT '1.00',
  `imageURL` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `description` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `addedBy` varchar(255) COLLATE utf16_unicode_ci NOT NULL DEFAULT 'Owner'
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_unicode_ci;

--
-- Dumping data for table `combos`
--

INSERT INTO `combos` (`comboID`, `comboName`, `comboPrice`, `imageURL`, `description`, `addedBy`) VALUES
(1, 'Burger Combo', 10.00, 'images/comboImages/1/burgerCombo.jpeg', 'with Fries & Coke', 'Owner'),
(2, 'Wrap Combo', 15.00, 'images/comboImages/2/wrapCombo.jpeg', 'with Pakoda & Smoothie', 'Owner');

-- --------------------------------------------------------

--
-- Table structure for table `orderedProducts`
--

CREATE TABLE `orderedProducts` (
  `entryid` int NOT NULL,
  `orderid` int NOT NULL,
  `productID` int NOT NULL,
  `quantity` decimal(11,2) NOT NULL,
  `customized` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '""',
  `remarks` longtext
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderID` int NOT NULL,
  `customerName` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `customerPhone` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `customerAddress` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `customerEmail` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `totalValue` decimal(6,2) NOT NULL DEFAULT '0.00',
  `createdOn` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `serveTime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `serveType` varchar(255) COLLATE utf16_unicode_ci NOT NULL DEFAULT 'pickUp',
  `status` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'New',
  `remarks` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_unicode_ci;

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
(1, 'Cheese Burger', 7.00, 'Number', 'images/productImages/1/cheeseBurger.jpeg', 'ACTIVE', 1, 'Extra Cheese'),
(2, 'Canned Pop', 1.00, 'Number', 'images/productImages/2/cocacola.jpeg', 'ACTIVE', 2, 'Carbonated'),
(3, 'Coffee', 1.50, 'Number', 'images/productImages/3/coffee.jpeg', 'ACTIVE', 2, 'Hot Caffinated'),
(4, 'Smoothie', 2.00, 'Number', 'images/productImages/4/smoothie.jpeg', 'ACTIVE', 2, 'Cold'),
(5, 'French Fries', 2.50, 'Number', 'images/productImages/5/fries.jpeg', 'ACTIVE', 3, 'Regular size only'),
(6, 'Chicken Wrap', 12.00, 'Number', 'images/productImages/6/wrap.jpeg', 'ACTIVE', 4, 'With roasted Chicken pieces'),
(7, 'Pakoda', 5.00, 'Number', 'images/productImages/7/pakoda.jpeg', 'ACTIVE', 3, '10 Pieces each');

-- --------------------------------------------------------

--
-- Table structure for table `productsInCombo`
--

CREATE TABLE `productsInCombo` (
  `id` int NOT NULL,
  `comboID` int NOT NULL,
  `productID` int NOT NULL,
  `productCount` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf16 COLLATE=utf16_unicode_ci;

--
-- Dumping data for table `productsInCombo`
--

INSERT INTO `productsInCombo` (`id`, `comboID`, `productID`, `productCount`) VALUES
(1, 1, 1, 1),
(2, 1, 5, 1),
(3, 1, 2, 1),
(4, 2, 6, 1),
(5, 2, 7, 1),
(6, 2, 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userID` int NOT NULL,
  `username` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `userEmail` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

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
-- Indexes for table `combos`
--
ALTER TABLE `combos`
  ADD PRIMARY KEY (`comboID`);

--
-- Indexes for table `orderedProducts`
--
ALTER TABLE `orderedProducts`
  ADD PRIMARY KEY (`entryid`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderID`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`productID`);

--
-- Indexes for table `productsInCombo`
--
ALTER TABLE `productsInCombo`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `categoryID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `combos`
--
ALTER TABLE `combos`
  MODIFY `comboID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orderedProducts`
--
ALTER TABLE `orderedProducts`
  MODIFY `entryid` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderID` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `productID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `productsInCombo`
--
ALTER TABLE `productsInCombo`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `userID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;