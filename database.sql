CREATE DATABASE IF NOT EXISTS webbanhang CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webbanhang;

CREATE TABLE IF NOT EXISTS category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (category_id) REFERENCES category(id) ON DELETE SET NULL
);

INSERT INTO category (name) VALUES
('Electronics'),
('Clothing');

INSERT INTO product (name, description, price, category_id, image) VALUES
('Laptop Pro X1', 'A high-performance laptop for work and gaming', 999.99, 1, NULL),
('Smartphone Ultra', 'A latest model smartphone with great camera', 699.99, 1, NULL);
