-- Database Schema for Luxury Jewellery Ecommerce
CREATE DATABASE IF NOT EXISTS `jewellery_db`;
USE `jewellery_db`;

-- Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `category_id` INT,
    `name` VARCHAR(255) NOT NULL,
    `sku` VARCHAR(50) UNIQUE,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `price` DECIMAL(10, 2) NOT NULL,
    `mrp` DECIMAL(10, 2) NOT NULL,
    `short_description` TEXT,
    `long_description` LONGTEXT,
    `stock_quantity` INT DEFAULT 0,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `is_featured` TINYINT(1) DEFAULT 0,
    `is_trending` TINYINT(1) DEFAULT 0,
    `meesho_link` VARCHAR(500),
    `whatsapp_template` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
);

-- Product Images Table
CREATE TABLE IF NOT EXISTS `product_images` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT,
    `image_path` VARCHAR(255) NOT NULL,
    `is_main` TINYINT(1) DEFAULT 0,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
);

-- Coupons Table
CREATE TABLE IF NOT EXISTS `coupons` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) NOT NULL UNIQUE,
    `type` ENUM('percentage', 'flat') NOT NULL,
    `value` DECIMAL(10, 2) NOT NULL,
    `expiry_date` DATE,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- WhatsApp Orders Table
CREATE TABLE IF NOT EXISTS `whatsapp_orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `product_id` INT,
    `customer_name` VARCHAR(100),
    `phone` VARCHAR(20),
    `quantity` INT DEFAULT 1,
    `message` TEXT,
    `status` VARCHAR(20) DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE SET NULL
);

-- Contact Inquiries Table
CREATE TABLE IF NOT EXISTS `inquiries` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100),
    `phone` VARCHAR(20),
    `message` TEXT,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Settings Table
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `key_name` VARCHAR(50) UNIQUE NOT NULL,
    `key_value` TEXT,
    `group_name` VARCHAR(50) DEFAULT 'general'
);

-- Default Admin (Password: admin123)
INSERT INTO `admins` (`username`, `password`, `email`) VALUES 
('admin', '$2y$10$fS0zF5N.W4mYyS.8v.0Pmu1t/jPZkYp2YhZ7e2Z2YhZ7e2Z2YhZ7e', 'admin@jewellery.com');

-- Initial Categories
INSERT INTO `categories` (`name`, `slug`) VALUES 
('Earrings', 'earrings'),
('Necklace', 'necklace'),
('Rings', 'rings'),
('Bracelet', 'bracelet'),
('Combo Sets', 'combo-sets');

-- Initial Settings
INSERT INTO `settings` (`key_name`, `key_value`, `group_name`) VALUES 
('site_name', 'Luxury Jewels', 'general'),
('phone', '+91 9876543210', 'contact'),
('whatsapp_number', '919876543210', 'contact'),
('email', 'info@luxuryjewels.com', 'contact'),
('address', '123, Luxury Lane, Gold City, India', 'contact'),
('meta_title', 'Luxury Imitation Jewellery | Premium Collection', 'seo'),
('meta_description', 'Discover the finest collection of luxury imitation jewellery.', 'seo'),
('footer_text', '© 2026 Luxury Jewels. All Rights Reserved.', 'general'),
('hero_text', 'Exquisite Elegance for Every Occasion', 'homepage'),
('terms_content', '<h2>Terms & Conditions</h2><p>Your terms content here...</p>', 'policies'),
('privacy_content', '<h2>Privacy Policy</h2><p>Your privacy content here...</p>', 'policies'),
('shipping_content', '<h2>Shipping Policy</h2><p>Your shipping content here...</p>', 'policies');
