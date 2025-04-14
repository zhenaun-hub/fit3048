START TRANSACTION;

-- Drop tables to avoid conflicts
DROP TABLE IF EXISTS `recipes`;
DROP TABLE IF EXISTS `cocktails`;
DROP TABLE IF EXISTS `stocks`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- --------------------------------------------------------

-- Table structure for table `categories`
CREATE TABLE `categories` (
                              `id` int(11) NOT NULL AUTO_INCREMENT,
                              `name` varchar(100) NOT NULL,
                              PRIMARY KEY (`id`)
);

-- --------------------------------------------------------

-- Table structure for table `cocktails`

CREATE TABLE `cocktails` (
                             `id` int(11) NOT NULL AUTO_INCREMENT,
                             `name` varchar(100) NOT NULL,
                             `price` decimal(10,2) NOT NULL,
                             `quantity` int(11) NOT NULL,
                             PRIMARY KEY (`id`)
);

ALTER TABLE cocktails MODIFY price DECIMAL(10,2) NULL;
ALTER TABLE cocktails MODIFY quantity INT DEFAULT 0;
ALTER TABLE `cocktails`
    ADD COLUMN `notes` TEXT;
ALTER TABLE cocktails
    ADD COLUMN image VARCHAR(255) NULL AFTER notes;

-- --------------------------------------------------------

-- Table structure for table `stocks`
CREATE TABLE `stocks` (
                          `id` int(11) NOT NULL AUTO_INCREMENT,
                          `category_id` int(11) NOT NULL,
                          `name` varchar(100) NOT NULL,
                          `selection` TEXT,
                          `size` float,
                          `cost` decimal(10,2),
                          `cost_per_ml` decimal(10,2),
                          `quantity` DECIMAL(10,2),
                          `parlevel` float,
                          PRIMARY KEY (`id`),

    -- Foreign key to reference categories table
                          CONSTRAINT `fk_stock_category`
                              FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
                                  ON DELETE CASCADE ON UPDATE CASCADE
);

-- --------------------------------------------------------

-- Table structure for table `recipes`
CREATE TABLE `recipes` (
                           `stock_id` int(11) NOT NULL,
                           `cocktail_id` int(11) NOT NULL,
                           `selection` TEXT,
                           `price` decimal(10,2),
                           PRIMARY KEY (`stock_id`, `cocktail_id`),

    -- Foreign key to reference stocks table
                           CONSTRAINT `fk_recipe_stock`
                               FOREIGN KEY (`stock_id`) REFERENCES `stocks` (`id`)
                                   ON DELETE CASCADE ON UPDATE CASCADE,

    -- Foreign key to reference cocktails table
                           CONSTRAINT `fk_recipe_cocktail`
                               FOREIGN KEY (`cocktail_id`) REFERENCES `cocktails` (`id`)
                                   ON DELETE CASCADE ON UPDATE CASCADE
);

ALTER TABLE `recipes`
    ADD COLUMN `quantity` DOUBLE NOT NULL AFTER `cocktail_id`,
    ADD COLUMN `note` TEXT NULL AFTER `quantity`;

-- --------------------------------------------------------

-- Table structure for table `users`

CREATE TABLE `users` (
                         `id` int(11) NOT NULL AUTO_INCREMENT,
                         `email` VARCHAR(255) NOT NULL,
                         `password` varchar(65) NOT NULL,
                         `first_name` varchar(65),
                         `last_name` varchar(65),
                         `role` enum('admin','staff','super') NOT NULL,
                         PRIMARY KEY (`id`)
);

ALTER TABLE `users`
    ADD UNIQUE KEY `email` (`email`);

-- --------------------------------------------------------

-- Insert sample data for `users`

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `role`) VALUES
    (1, 'test@gmail.com', '$2y$10$.j3KUaSD9zq3KezyElNL3OMAYUjm09sfTz8gSBkSzukTt3xy7DEjS', 'test', 'test', 'super');

-- --------------------------------------------------------

COMMIT;
