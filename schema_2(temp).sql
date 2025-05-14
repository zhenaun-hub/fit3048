-- Drop tables if exist to avoid conflicts
DROP TABLE IF EXISTS stock_reports;
DROP TABLE IF EXISTS event_report_items;
DROP TABLE IF EXISTS event_reports;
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

ALTER TABLE eventpackages ADD image VARCHAR(255) DEFAULT NULL;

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



CREATE TABLE stock_reports (
                               id                INT AUTO_INCREMENT PRIMARY KEY,
                               stock_id          INT NOT NULL,
                               action            VARCHAR(32) NOT NULL,
                               qty_before        DECIMAL(12,3) NULL,
                               qty_after         DECIMAL(12,3) NULL,
                               qty_change        DECIMAL(12,3) NULL,
                               cost_before       DECIMAL(10,2) NULL,
                               cost_after        DECIMAL(10,2) NULL,
                               moved_by          INT NULL, -- users.id
                               note              TEXT NULL,
                               created           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               FOREIGN KEY (stock_id) REFERENCES stocks(id) ON UPDATE CASCADE,
                               FOREIGN KEY (moved_by) REFERENCES users(id) ON UPDATE CASCADE
);


CREATE TABLE event_reports (
                               id INT AUTO_INCREMENT PRIMARY KEY,
                               customer_event VARCHAR(100) NOT NULL,
                               event_id INT NOT NULL,
                               event_date DATE NOT NULL,
                               notes TEXT NULL,
                               created DATETIME DEFAULT CURRENT_TIMESTAMP,
                               FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);


CREATE TABLE event_report_items (
                                    id INT AUTO_INCREMENT PRIMARY KEY,
                                    event_report_id INT NOT NULL,
                                    cocktail_id INT NOT NULL, -- FK to cocktails.id
                                    quantity INT NOT NULL,
                                    cost DECIMAL(10,2) NOT NULL,
                                    created DATETIME DEFAULT CURRENT_TIMESTAMP,
                                    FOREIGN KEY (event_report_id) REFERENCES event_reports(id) ON DELETE CASCADE,
                                    FOREIGN KEY (cocktail_id) REFERENCES cocktails(id) ON DELETE CASCADE
);

CREATE TABLE cocktail_reports (
                                  id            INT AUTO_INCREMENT PRIMARY KEY,
                                  cocktail_id   INT NOT NULL,
                                  action        ENUM('prebatch','pouch_deplete') NOT NULL,
                                  qty_change    DECIMAL(12,2)          NOT NULL,   -- + = prebatch, – = pouch depletion
                                  cost_each     DECIMAL(10,2)          NULL,       -- optional snapshot of COGS per cocktail
                                  moved_by      INT                    NULL,       -- users.id
                                  note          TEXT                   NULL,
                                  created       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                  FOREIGN KEY (cocktail_id) REFERENCES cocktails(id) ON UPDATE CASCADE,
                                  FOREIGN KEY (moved_by)   REFERENCES users(id)      ON UPDATE CASCADE
);

ALTER TABLE categories ADD sort_order INT NOT NULL DEFAULT 0;

UPDATE categories SET sort_order = id;

ALTER TABLE stocks ADD archived TINYINT(1) NOT NULL DEFAULT 0;
CREATE INDEX idx_stocks_archived ON stocks(archived);

ALTER TABLE cocktails
    ADD archived TINYINT(1) NOT NULL DEFAULT 0;
CREATE INDEX idx_cocktails_archived ON cocktails(archived);


