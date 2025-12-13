-- --------------------------------------------------------
-- SnackDash Complete Database Schema
-- --------------------------------------------------------

-- 1. Setup Database
DROP DATABASE IF EXISTS food_dashboard;
CREATE DATABASE IF NOT EXISTS food_dashboard
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE food_dashboard;

-- 2. Drop tables if they exist (Order matters due to Foreign Keys)
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;

-- 3. Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Users
-- Admin: admin / admin123
-- Customer: customer / password
INSERT INTO users (name, username, password, role) VALUES 
('System Admin', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('John Customer', 'customer', '$2y$10$3d/10.02.24/examplehashplaceholder', 'customer');

-- 4. Products Table 
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    category ENUM('snack', 'drink') NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Products (Updated to realistic Peso prices)
INSERT INTO products (sku, name, category, price, stock, image_url) VALUES
('SNK-001', 'Spicy Potato Chips', 'snack', 45.00, 50, 'https://images.unsplash.com/photo-1566478919030-26d81dd32f74?auto=format&fit=crop&w=150&q=80'),
('SNK-002', 'Dark Chocolate Bar', 'snack', 60.00, 100, 'https://images.unsplash.com/photo-1511381978829-aa787cfddc7b?auto=format&fit=crop&w=150&q=80'),
('SNK-003', 'Salted Pretzels', 'snack', 35.00, 15, 'https://images.unsplash.com/photo-1598135805562-520e7d0f3c0b?auto=format&fit=crop&w=150&q=80'),
('DRK-001', 'Cola Classic', 'drink', 25.00, 120, 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=150&q=80'),
('DRK-002', 'Orange Soda', 'drink', 25.00, 80, 'https://images.unsplash.com/photo-1625772299848-391b6a87d7b3?auto=format&fit=crop&w=150&q=80'),
('DRK-003', 'Energy Drink', 'drink', 80.00, 5, 'https://images.unsplash.com/photo-1622543925917-0604854750c2?auto=format&fit=crop&w=150&q=80');

-- 5. Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100),
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Orders (So the dashboard isn't empty)
INSERT INTO orders (customer_name, total_amount, status, created_at) VALUES
('John Customer', 150.00, 'completed', NOW() - INTERVAL 2 HOUR),
('Walk-in Client', 45.00, 'pending', NOW() - INTERVAL 5 HOUR),
('System Admin', 105.00, 'completed', NOW() - INTERVAL 1 DAY),
('John Customer', 25.00, 'cancelled', NOW() - INTERVAL 2 DAY);

-- 6. Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL, 
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Seed Order Items
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 2, 2, 60.00), -- 2 Chocolates (120)
(1, 4, 1, 30.00), -- 1 Cola (30) => Total 150
(2, 1, 1, 45.00), -- 1 Chips (45) => Total 45
(3, 4, 1, 25.00), -- 1 Cola
(3, 6, 1, 80.00); -- 1 Energy Drink => Total 105