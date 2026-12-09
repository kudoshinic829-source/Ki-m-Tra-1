CREATE DATABASE IF NOT EXISTS shop_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE shop_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categories (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categories (id, name) VALUES
(1, 'Điện thoại'),
(2, 'Laptop');

INSERT INTO products (id, name, price, quantity, category_id) VALUES
(1, 'iPhone 15', 18000000, 10, 1),
(2, 'Samsung Galaxy S24', 16000000, 15, 1),
(3, 'Laptop Dell Inspiron', 15000000, 8, 2),
(4, 'Laptop HP Pavilion', 17000000, 12, 2),
(5, 'iPhone 16', 22000000, 20, 1);

ALTER TABLE categories AUTO_INCREMENT = 3;
ALTER TABLE products AUTO_INCREMENT = 6;
