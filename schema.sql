
-- --------------------------------------------------------

--
-- Table structure for table `categories`
--
START TRANSACTION;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
                              `id` int(11) NOT NULL,
                              `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cocktails`
--

DROP TABLE IF EXISTS `cocktails`;
CREATE TABLE `cocktails` (
                             `id` int(11) NOT NULL,
                             `name` varchar(100) NOT NULL,
                             `price` decimal(10,2) DEFAULT NULL,
                             `quantity` int(11) DEFAULT 0,
                             `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `recipes`
--

DROP TABLE IF EXISTS `recipes`;
CREATE TABLE `recipes` (
                           `stock_id` int(11) NOT NULL,
                           `cocktail_id` int(11) NOT NULL,
                           `quantity` double NOT NULL,
                           `selection` text DEFAULT NULL,
                           `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stocks`
--

DROP TABLE IF EXISTS `stocks`;
CREATE TABLE `stocks` (
                          `id` int(11) NOT NULL,
                          `category_id` int(11) NOT NULL,
                          `name` varchar(100) NOT NULL,
                          `selection` text DEFAULT NULL,
                          `size` float DEFAULT NULL,
                          `cost` decimal(10,2) DEFAULT NULL,
                          `cost_per_ml` decimal(10,2) DEFAULT NULL,
                          `quantity` int(11) DEFAULT NULL,
                          `parlevel` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
                         `id` int(11) NOT NULL,
                         `email` varchar(255) NOT NULL,
                         `password` varchar(65) NOT NULL,
                         `first_name` varchar(65) DEFAULT NULL,
                         `last_name` varchar(65) DEFAULT NULL,
                         `role` enum('admin','staff','super') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cocktails`
--
ALTER TABLE `cocktails`
    ADD PRIMARY KEY (`id`);

--
-- Indexes for table `recipes`
--
ALTER TABLE `recipes`
    ADD PRIMARY KEY (`stock_id`,`cocktail_id`),
  ADD KEY `fk_recipe_cocktail` (`cocktail_id`);

--
-- Indexes for table `stocks`
--
ALTER TABLE `stocks`
    ADD PRIMARY KEY (`id`),
  ADD KEY `fk_stock_category` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
    ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `cocktails`
--
ALTER TABLE `cocktails`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stocks`
--
ALTER TABLE `stocks`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `recipes`
--
ALTER TABLE `recipes`
    ADD CONSTRAINT `fk_recipe_cocktail` FOREIGN KEY (`cocktail_id`) REFERENCES `cocktails` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_recipe_stock` FOREIGN KEY (`stock_id`) REFERENCES `stocks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `stocks`
--
ALTER TABLE `stocks`
    ADD CONSTRAINT `fk_stock_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
