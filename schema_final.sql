START TRANSACTION;

-- DROP in correct dependency order
DROP TABLE IF EXISTS cocktail_reports;
DROP TABLE IF EXISTS event_report_items;
DROP TABLE IF EXISTS event_reports;
DROP TABLE IF EXISTS stock_reports;
DROP TABLE IF EXISTS quotes;
DROP TABLE IF EXISTS eventpackages;
DROP TABLE IF EXISTS customers;
DROP TABLE IF EXISTS packages;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS cocktails;
DROP TABLE IF EXISTS stocks;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- USERS
CREATE TABLE users (
                       id INT AUTO_INCREMENT PRIMARY KEY,
                       email VARCHAR(255) NOT NULL,
                       password VARCHAR(65) NOT NULL,
                       first_name VARCHAR(65),
                       last_name VARCHAR(65),
                       role ENUM('admin', 'staff', 'super') NOT NULL,
                       UNIQUE KEY (email)
);

-- CATEGORIES
CREATE TABLE categories (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            name VARCHAR(100) NOT NULL,
                            sort_order INT NOT NULL DEFAULT 0
);

ALTER TABLE categories
    ADD archived TINYINT(1) NOT NULL DEFAULT 0;
CREATE INDEX idx_categories_archived ON categories (archived);

-- STOCKS
CREATE TABLE stocks (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        category_id INT NOT NULL,
                        name VARCHAR(100) NOT NULL,
                        selection TEXT,
                        size FLOAT,
                        cost DECIMAL(10,2),
                        cost_per_ml DECIMAL(10,2),
                        quantity DECIMAL(10,2),
                        parlevel FLOAT,
                        archived TINYINT(1) NOT NULL DEFAULT 0,
                        CONSTRAINT fk_stock_category FOREIGN KEY (category_id) REFERENCES categories(id)
                            ON DELETE CASCADE ON UPDATE CASCADE
);
CREATE INDEX idx_stocks_archived ON stocks(archived);

-- COCKTAILS
CREATE TABLE cocktails (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           name VARCHAR(100) NOT NULL,
                           price DECIMAL(10,2) DEFAULT NULL,
                           quantity INT DEFAULT 0,
                           notes TEXT,
                           image VARCHAR(255)
);

ALTER TABLE cocktails
    ADD archived TINYINT(1) NOT NULL DEFAULT 0;
CREATE INDEX idx_cocktails_archived ON cocktails(archived);

-- RECIPES
CREATE TABLE recipes (
                         stock_id INT NOT NULL,
                         cocktail_id INT NOT NULL,
                         quantity DOUBLE NOT NULL,
                         note TEXT NULL,
                         selection TEXT,
                         price DECIMAL(10,2),
                         PRIMARY KEY (stock_id, cocktail_id),
                         CONSTRAINT fk_recipe_stock FOREIGN KEY (stock_id) REFERENCES stocks(id)
                             ON DELETE CASCADE ON UPDATE CASCADE,
                         CONSTRAINT fk_recipe_cocktail FOREIGN KEY (cocktail_id) REFERENCES cocktails(id)
                             ON DELETE CASCADE ON UPDATE CASCADE
);

-- EVENTS
CREATE TABLE events (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        event_type VARCHAR(255) NOT NULL,
                        description TEXT,
                        time_duration DECIMAL(10,2),
                        image VARCHAR(255)
);

-- PACKAGES
CREATE TABLE packages (
                          id INT AUTO_INCREMENT PRIMARY KEY,
                          package_name VARCHAR(255) NOT NULL,
                          image VARCHAR(255),
                          description TEXT,
                          min_price DECIMAL(10,2) NOT NULL,
                          extra_hour_price DECIMAL(10,2)
);
ALTER TABLE packages
    ADD COLUMN priority INT UNSIGNED NOT NULL DEFAULT 0
        COMMENT 'Higher number = higher priority';
-- CUSTOMERS
CREATE TABLE customers (
                           id INT AUTO_INCREMENT PRIMARY KEY,
                           customer_email VARCHAR(255),
                           customer_first_name VARCHAR(100) NOT NULL,
                           customer_last_name VARCHAR(100) NOT NULL,
                           customer_contact_number VARCHAR(20) NOT NULL
);

-- EVENTPACKAGES
CREATE TABLE eventpackages (
                               event_id INT NOT NULL,
                               package_id INT NOT NULL,
                               price DECIMAL(10,2) NOT NULL,
                               image VARCHAR(255) DEFAULT NULL,
                               extra_price DECIMAL(10,2) DEFAULT 0,
                               PRIMARY KEY (event_id, package_id),
                               FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE ON UPDATE CASCADE,
                               FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- QUOTES
CREATE TABLE quotes (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        date_of_event DATE NOT NULL,
                        event_suburb VARCHAR(255) NOT NULL,
                        number_of_guest INT NOT NULL,
                        duration DECIMAL(10,2),
                        notes TEXT,
                        optional_cost DECIMAL(10,2),
                        checked BOOLEAN DEFAULT 0,
                        event_id INT NOT NULL,
                        package_id INT NOT NULL,
                        customer_id INT NOT NULL,
                        FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE ON UPDATE CASCADE,
                        FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE ON UPDATE CASCADE,
                        FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- STOCK REPORTS
CREATE TABLE stock_reports (
                               id INT AUTO_INCREMENT PRIMARY KEY,
                               stock_id INT NOT NULL,
                               action VARCHAR(32) NOT NULL,
                               qty_before DECIMAL(12,3),
                               qty_after DECIMAL(12,3),
                               qty_change DECIMAL(12,3),
                               cost_before DECIMAL(10,2),
                               cost_after DECIMAL(10,2),
                               moved_by INT,
                               note TEXT,
                               created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               FOREIGN KEY (stock_id) REFERENCES stocks(id) ON UPDATE CASCADE,
                               FOREIGN KEY (moved_by) REFERENCES users(id) ON UPDATE CASCADE
);

-- EVENT REPORTS
CREATE TABLE event_reports (
                               id INT AUTO_INCREMENT PRIMARY KEY,
                               customer_event VARCHAR(100) NOT NULL,
                               event_id INT NOT NULL,
                               event_date DATE NOT NULL,
                               notes TEXT,
                               created DATETIME DEFAULT CURRENT_TIMESTAMP,
                               FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- EVENT REPORT ITEMS
CREATE TABLE event_report_items (
                                    id INT AUTO_INCREMENT PRIMARY KEY,
                                    event_report_id INT NOT NULL,
                                    cocktail_id INT NOT NULL,
                                    quantity INT NOT NULL,
                                    cost DECIMAL(10,2) NOT NULL,
                                    created DATETIME DEFAULT CURRENT_TIMESTAMP,
                                    FOREIGN KEY (event_report_id) REFERENCES event_reports(id) ON DELETE CASCADE,
                                    FOREIGN KEY (cocktail_id) REFERENCES cocktails(id) ON DELETE CASCADE
);

-- COCKTAIL REPORTS
CREATE TABLE cocktail_reports (
                                  id INT AUTO_INCREMENT PRIMARY KEY,
                                  cocktail_id INT NOT NULL,
                                  action ENUM('prebatch','pouch_deplete') NOT NULL,
                                  qty_change DECIMAL(12,2) NOT NULL,
                                  cost_each DECIMAL(10,2),
                                  moved_by INT,
                                  note TEXT,
                                  created DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                  FOREIGN KEY (cocktail_id) REFERENCES cocktails(id) ON UPDATE CASCADE,
                                  FOREIGN KEY (moved_by) REFERENCES users(id) ON UPDATE CASCADE
);

-- EVENT REPORT STOCK ITEMS
CREATE TABLE event_report_stocks (
                                     id INT AUTO_INCREMENT PRIMARY KEY,
                                     event_report_id INT NOT NULL,
                                     stock_id INT NOT NULL,
                                     quantity DECIMAL(10,2) NOT NULL,
                                     cost DECIMAL(10,2) NOT NULL,
                                     created DATETIME DEFAULT CURRENT_TIMESTAMP,
                                     FOREIGN KEY (event_report_id) REFERENCES event_reports(id) ON DELETE CASCADE,
                                     FOREIGN KEY (stock_id) REFERENCES stocks(id) ON DELETE CASCADE
);

-- SAMPLE DATA
INSERT INTO users (id, email, password, first_name, last_name, role) VALUES
    (1, 'test@gmail.com', '$2y$10$.j3KUaSD9zq3KezyElNL3OMAYUjm09sfTz8gSBkSzukTt3xy7DEjS', 'test', 'test', 'super');

INSERT INTO categories (id, name, sort_order) VALUES
                                                  (1, 'Vodka', 1),
                                                  (2, 'Tequila', 2),
                                                  (3, 'Liqueur', 3),
                                                  (4, 'Juices', 4);

INSERT INTO stocks (id, category_id, name, selection, size, cost, cost_per_ml, quantity, parlevel) VALUES
                                                                                                       (1, 1, 'Baxter ', 'Plain Vodka', 700, 34.00, 0.05, 4936, 5),
                                                                                                       (2, 1, 'Grey Goose', 'Plain Vodka ', 1000, 80.00, 0.08, 5000, 1),
                                                                                                       (3, 2, 'Espolon', 'Blanco ', 700, 65.00, 0.09, 526, 5),
                                                                                                       (4, 3, 'Aubrey ', 'Triple Sec', 700, 23.00, 0.03, 700, 3),
                                                                                                       (5, 4, 'Baxter', 'Lime Juice', 700, 20.00, 0.03, 689, 4);

INSERT INTO cocktails (id, name, price, quantity, notes, image) VALUES
                                                                    (2, 'Margarita ', NULL, 33, 'd\r\nkkkkm', 'cocktail_67f5ed4fe193c.jpg'),
                                                                    (3, 'Espresso Martini ', NULL, 0, '', 'cocktail_67f5e48ef1785.jpg'),
                                                                    (4, 'Negroni ', NULL, 45, 'Garnish with fresh orange ', NULL);

INSERT INTO recipes (stock_id, cocktail_id, quantity, note, selection, price) VALUES
                                                                                  (1, 3, 30, NULL, NULL, NULL),
                                                                                  (1, 4, 30, NULL, NULL, NULL),
                                                                                  (3, 2, 30, NULL, NULL, NULL),
                                                                                  (3, 4, 28, NULL, NULL, NULL),
                                                                                  (5, 4, 30, NULL, NULL, NULL);

COMMIT;


