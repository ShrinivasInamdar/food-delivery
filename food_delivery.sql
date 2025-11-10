-- Database: food_delivery_system
CREATE DATABASE IF NOT EXISTS food_delivery_system;
USE food_delivery_system;

-- -------------------------
-- 1. ADMIN TABLE
-- -------------------------
CREATE TABLE admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- -------------------------
-- 2. USERS TABLE
-- -------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    F_name VARCHAR(100) NOT NULL,
    L_name VARCHAR(100),
    email VARCHAR(100) UNIQUE NOT NULL,
    address VARCHAR(255),
    password VARCHAR(255) NOT NULL
);

-- -------------------------
-- 3. RESTAURANT TABLE
-- -------------------------
CREATE TABLE restaurant (
    R_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    Type VARCHAR(100),
    Phone VARCHAR(20),
    Email VARCHAR(100),
    address VARCHAR(255),
    O_hrs VARCHAR(100),
    admin_id INT,
    FOREIGN KEY (admin_id) REFERENCES admin(admin_id) ON DELETE SET NULL
);

-- -------------------------
-- 4. DISHES TABLE
-- -------------------------
CREATE TABLE dishes (
    d_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    Price DECIMAL(10,2) NOT NULL,
    R_id INT,
    FOREIGN KEY (R_id) REFERENCES restaurant(R_id) ON DELETE CASCADE
);

-- -------------------------
-- 5. ORDERS TABLE
-- -------------------------
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    R_id INT,
    Quantity INT NOT NULL,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (R_id) REFERENCES restaurant(R_id) ON DELETE CASCADE
);

-- -------------------------
-- 6. REMARK TABLE
-- -------------------------
CREATE TABLE remark (
    R_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    remark TEXT,
    date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- -------------------------
-- SAMPLE DATA
-- -------------------------
INSERT INTO admin (name, email, password)
VALUES ('Super Admin', 'admin@foodie.com', 'admin123');

INSERT INTO users (F_name, L_name, email, address, password)
VALUES ('John', 'Doe', 'john@example.com', 'Panaji, Goa', '12345');

INSERT INTO restaurant (name, Type, Phone, Email, address, O_hrs, admin_id)
VALUES ('Spice Villa', 'Indian', '9876543210', 'spicevilla@food.com', 'Margao, Goa', '10 AM - 11 PM', 1);

INSERT INTO dishes (name, Price, R_id)
VALUES 
('Paneer Butter Masala', 220.00, 1),
('Veg Biryani', 180.00, 1),
('Butter Naan', 40.00, 1);

INSERT INTO orders (user_id, R_id, Quantity, status)
VALUES (1, 1, 3, 'Delivered');

INSERT INTO remark (user_id, remark)
VALUES (1, 'Great food and timely delivery!');