CREATE DATABASE IF NOT EXISTS cavkap_db;
USE cavkap_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(50)
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    cap_name VARCHAR(100),
    price DECIMAL(10, 2),
    stock_quantity INT,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT,
    subtotal DECIMAL(10, 2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert Sample Records
INSERT INTO users (first_name, last_name, email) VALUES 
('John', 'Doe', 'john@example.com'),
('Jane', 'Smith', 'jane@example.com');

INSERT INTO categories (category_name) VALUES 
('Snapback'), ('Trucker Hat'), ('Beanie');

INSERT INTO products (category_id, cap_name, price, stock_quantity) VALUES 
(1, 'Classic Black Snapback', 25.00, 50),
(2, 'Vintage Mesh Trucker', 20.00, 30),
(3, 'Winter Wool Beanie', 18.00, 100);

INSERT INTO orders (user_id, total_amount) VALUES 
(1, 45.00), (2, 18.00);

INSERT INTO order_items (order_id, product_id, quantity, subtotal) VALUES 
(1, 1, 1, 25.00),
(1, 2, 1, 20.00),
(2, 3, 1, 18.00);