-- ------------------------------------------------------------
-- DATABASE: spareparts_db
-- ------------------------------------------------------------

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS spareparts_db;
USE spareparts_db;

-- ------------------------------------------------------------
-- 1. USERS TABLE (Admins + Customers)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone_number VARCHAR(15),                 -- Required for customers
    password_hash VARCHAR(255) NOT NULL,      -- Hashed password
    user_type ENUM('admin', 'customer') NOT NULL,
    id_no VARCHAR(20) UNIQUE,                 -- For admins only
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ------------------------------------------------------------
-- 2. PRODUCTS TABLE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('Car', 'Motorbike') NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL,
    image_path VARCHAR(255)                    -- Path to product image
);

-- ------------------------------------------------------------
-- 3. ORDERS TABLE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('M-PESA', 'COD') NOT NULL,
    order_status ENUM('Pending', 'Confirmed', 'Shipped', 'Delivered') 
        NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- ------------------------------------------------------------
-- 4. ORDER DETAILS TABLE
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_details (
    detail_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_order DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);
