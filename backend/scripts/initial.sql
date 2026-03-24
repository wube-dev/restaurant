-- ============================================================
-- Restaurant Ordering & Management System
-- Chapter 4: Connecting to Databases
-- Run this file in phpMyAdmin or MySQL CLI before starting
-- ============================================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS restaurant_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE restaurant_db;

-- ============================================================
-- TABLE 1: users
-- Stores Admin, Staff, and Customer accounts in one table
-- Role column separates them (Chapter 1.9 - constants)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(150)    NOT NULL,
    email      VARCHAR(150)    NOT NULL UNIQUE,
    phone      VARCHAR(20)     DEFAULT NULL,
    password   VARCHAR(255)    NOT NULL,               -- hashed (Chapter 4.6)
    role       ENUM('admin','staff','customer') NOT NULL DEFAULT 'customer',
    created_at DATETIME        DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 2: food_items
-- Managed by Admin (add, edit, delete = Chapter 4.2–4.5)
-- ============================================================
CREATE TABLE IF NOT EXISTS food_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(150)     NOT NULL,
    description  TEXT             DEFAULT NULL,
    price        DECIMAL(10,2)    NOT NULL,
    image        VARCHAR(255)     DEFAULT NULL,       -- filename from upload (Chapter 3.4)
    is_available TINYINT(1)       DEFAULT 1,          -- 1=show, 0=hidden
    created_at   DATETIME         DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 3: orders
-- Active orders only (Pending → Preparing → Ready → Delivered)
-- Chapter 4.2 INSERT, 4.3 SELECT, 4.4 UPDATE
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT             NOT NULL,
    address     TEXT            NOT NULL,
    status      ENUM('Pending','Preparing','Ready','Delivered') NOT NULL DEFAULT 'Pending',
    order_date  DATETIME        DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE 4: order_items
-- Links an order to one or more food items with quantity
-- Chapter 4: JOIN queries (SELECT with JOIN)
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT             NOT NULL,
    food_id     INT             NOT NULL,
    quantity    INT             NOT NULL DEFAULT 1,
    unit_price  DECIMAL(10,2)  NOT NULL,              -- price snapshot at time of order
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (food_id)  REFERENCES food_items(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE 5: archived_orders
-- Orders older than 3 months, moved here to keep orders clean
-- Chapter 4.5 - Remove / move data
-- ============================================================
CREATE TABLE IF NOT EXISTS archived_orders (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    original_order_id INT           NOT NULL,
    user_id          INT            NOT NULL,
    address          TEXT           NOT NULL,
    order_date       DATETIME       NOT NULL,
    archived_at      DATETIME       DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE 6: archived_order_items
-- Stores a text snapshot of food name (not FK, already archived)
-- ============================================================
CREATE TABLE IF NOT EXISTS archived_order_items (
    id               INT AUTO_INCREMENT PRIMARY KEY,
    archived_order_id INT           NOT NULL,
    food_name        VARCHAR(150)   NOT NULL,          -- text copy, no FK needed
    quantity         INT            NOT NULL,
    unit_price       DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (archived_order_id) REFERENCES archived_orders(id) ON DELETE CASCADE
);

-- ============================================================
-- TABLE 7: monthly_reports
-- Auto-generated monthly summary for Admin
-- ============================================================
CREATE TABLE IF NOT EXISTS monthly_reports (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    report_month  DATE            NOT NULL,            -- stored as YYYY-MM-01
    total_orders  INT             DEFAULT 0,
    total_revenue DECIMAL(12,2)  DEFAULT 0.00,
    generated_at  DATETIME        DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- SEED DATA: Insert default admin account
-- password is: admin123  (hashed with PHP password_hash)
-- Chapter 4.2 - Send Data to a Database
-- ============================================================
INSERT INTO users (name, email, phone, password, role)
VALUES (
    'System Admin',
    'admin@restaurant.com',
    '0900000000',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'admin'
);

-- Insert a default staff account
-- password is: staff123
INSERT INTO users (name, email, phone, password, role)
VALUES (
    'Ahmed Staff',
    'staff@restaurant.com',
    '0911111111',
    '$2y$10$TKh8H1.PyfQi/QX5aGGSRuqCPTp2RD/bk1lFwuLJ6xS1p3vEPPY0i', -- password: staff123
    'staff'
);

-- Insert sample food items
INSERT INTO food_items (name, description, price, image, is_available) VALUES
('Burger Meal',  'Juicy beef burger with fries and a drink',  5.99,  'burger.jpg',  1),
('Pasta',        'Creamy pasta with tomato sauce and cheese', 7.50,  'pasta.jpg',   1),
('Pizza Slice',  'Classic margherita pizza with mozzarella',  4.50,  'pizza.jpg',   1),
('Grilled Fish', 'Fresh tilapia grilled with herbs',          8.99,  'fish.jpg',    1),
('Salad Bowl',   'Mixed greens with olive oil dressing',      3.50,  'salad.jpg',   1);
