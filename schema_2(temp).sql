-- Drop tables if exist to avoid conflicts
DROP TABLE IF EXISTS `quote`;
DROP TABLE IF EXISTS `eventpackage`;
DROP TABLE IF EXISTS `customer`;
DROP TABLE IF EXISTS `package`;
DROP TABLE IF EXISTS `event`;

-- Create EVENT table
CREATE TABLE `event` (
                         `id` INT AUTO_INCREMENT PRIMARY KEY,
                         `event_type` VARCHAR(255) NOT NULL,
                         `description` TEXT,
                         `time_duration` DECIMAL(10,2),
                         `image` VARCHAR(255)
);

-- Create PACKAGE table
CREATE TABLE `package` (
                           `id` INT AUTO_INCREMENT PRIMARY KEY,
                           `package_name` VARCHAR(255) NOT NULL,
                           `image` VARCHAR(255),
                           `description` TEXT,
                           `min_price` DECIMAL(10,2) NOT NULL,
                           `extra_hour_price` DECIMAL(10,2) -- Made NULLABLE
);

-- Create CUSTOMER table
CREATE TABLE `customer` (
                            `id` INT AUTO_INCREMENT PRIMARY KEY,
                            `customer_email` VARCHAR(255), -- Made NULLABLE
                            `customer_first_name` VARCHAR(100) NOT NULL,
                            `customer_last_name` VARCHAR(100) NOT NULL,
                            `customer_contact_number` VARCHAR(20) -- Made NULLABLE
);

-- Create EVENTPACKAGE table (bridge table for many-to-many)
CREATE TABLE `eventpackage` (
                                `event_id` INT NOT NULL,
                                `package_id` INT NOT NULL,
                                PRIMARY KEY (`event_id`, `package_id`),
                                FOREIGN KEY (`event_id`) REFERENCES `event`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                                FOREIGN KEY (`package_id`) REFERENCES `package`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Create QUOTE table
CREATE TABLE `quote` (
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
                         FOREIGN KEY (`event_id`) REFERENCES `event`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                         FOREIGN KEY (`package_id`) REFERENCES `package`(`id`) ON DELETE CASCADE ON UPDATE CASCADE,
                         FOREIGN KEY (`customer_id`) REFERENCES `customer`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
);
