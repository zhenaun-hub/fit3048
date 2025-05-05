-- Drop tables if exist to avoid conflicts
DROP TABLE IF EXISTS `quotes`;
DROP TABLE IF EXISTS `eventpackages`;
DROP TABLE IF EXISTS `customers`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `events`;

-- Create EVENTS table
CREATE TABLE `events` (
                          `id` INT AUTO_INCREMENT PRIMARY KEY,
                          `event_type` VARCHAR(255) NOT NULL,
                          `description` TEXT,
                          `time_duration` DECIMAL(10,2),
                          `image` VARCHAR(255)
);

-- Create PACKAGES table
CREATE TABLE `packages` (
                            `id` INT AUTO_INCREMENT PRIMARY KEY,
                            `package_name` VARCHAR(255) NOT NULL,
                            `image` VARCHAR(255),
                            `description` TEXT,
                            `min_price` DECIMAL(10,2) NOT NULL,
                            `extra_hour_price` DECIMAL(10,2) -- nullable
);

-- Create CUSTOMERS table
CREATE TABLE `customers` (
                             `id` INT AUTO_INCREMENT PRIMARY KEY,
                             `customer_email` VARCHAR(255), -- nullable
                             `customer_first_name` VARCHAR(100) NOT NULL,
                             `customer_last_name` VARCHAR(100) NOT NULL,
                             `customer_contact_number` VARCHAR(20) -- nullable
);

-- Create EVENTPACKAGES table (bridge table for many-to-many)
CREATE TABLE `eventpackages` (
                                 `event_id` INT NOT NULL,
                                 `package_id` INT NOT NULL,
                                 `price` DECIMAL(10,2) NOT NULL, -- 👈 Added price here
                                 PRIMARY KEY (`event_id`, `package_id`),
                                 FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                                 FOREIGN KEY (`package_id`) REFERENCES `packages`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
);

ALTER TABLE eventpackages ADD COLUMN image VARCHAR(255) DEFAULT NULL;

-- Create QUOTES table
CREATE TABLE `quotes` (
                          `id` INT AUTO_INCREMENT PRIMARY KEY,
                          `date_of_event` DATE NOT NULL,
                          `event_suburb` VARCHAR(255) NOT NULL,
                          `number_of_guest` INT NOT NULL,
                          `duration` DECIMAL(10,2),
                          `notes` TEXT,
                          `optional_cost` DECIMAL(10,2),
                          `checked` BOOLEAN DEFAULT 0,
                          `event_id` INT NOT NULL,
                          `package_id` INT NOT NULL,
                          `customer_id` INT NOT NULL,
                          FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                          FOREIGN KEY (`package_id`) REFERENCES `packages`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                          FOREIGN KEY (`customer_id`) REFERENCES `customers`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
);

ALTER TABLE eventpackages ADD COLUMN extra_price DECIMAL(10,2) DEFAULT 0;
