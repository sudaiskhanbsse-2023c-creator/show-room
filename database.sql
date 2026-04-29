-- Vehicle Showroom Database Schema
-- Production-ready MySQL database for vehicle management system

-- Create Database
CREATE DATABASE IF NOT EXISTS vehicle_showroom;
USE vehicle_showroom;

-- Vehicles Table
-- Stores all vehicle inventory information
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    model_year INT NOT NULL,
    mileage INT NOT NULL,
    fuel_type ENUM('Petrol', 'Diesel', 'Hybrid', 'Electric') NOT NULL DEFAULT 'Petrol',
    transmission ENUM('Manual', 'Automatic') NOT NULL DEFAULT 'Automatic',
    demand_price DECIMAL(12, 2) NOT NULL,
    sold_price DECIMAL(12, 2) NULL,
    description LONGTEXT,
    image VARCHAR(255),
    status ENUM('available', 'sold') NOT NULL DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes for better query performance
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_brand (brand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Data
-- Insert 5 sample vehicles to get started
INSERT INTO vehicles (name, brand, model_year, mileage, fuel_type, transmission, demand_price, description, status) VALUES
(
    'Honda City 2023',
    'Honda',
    2023,
    15000,
    'Petrol',
    'Automatic',
    2500000,
    'Well-maintained Honda City with full service history. Immaculate condition, all genuine parts, single owner. Features include alloy wheels, climate control, power windows, and premium interior.',
    'available'
),
(
    'Toyota Corolla 2022',
    'Toyota',
    2022,
    28000,
    'Petrol',
    'Automatic',
    3200000,
    'Reliable Toyota Corolla in excellent condition. Fresh engine oil change, new brake pads. Equipped with touchscreen infotainment, reverse camera, and parking sensors.',
    'available'
),
(
    'Suzuki Swift 2021',
    'Suzuki',
    2021,
    45000,
    'Petrol',
    'Manual',
    1800000,
    'Fuel-efficient Suzuki Swift perfect for city driving. Well-maintained, clean interior, no major repairs needed. Great for daily commute.',
    'sold'
),
(
    'Hyundai Elantra 2023',
    'Hyundai',
    2023,
    8000,
    'Petrol',
    'Automatic',
    2800000,
    'Pristine condition Hyundai Elantra. Barely driven, complete dealer service record. Modern features including blind spot detection, 7-inch touchscreen, and advanced safety features.',
    'available'
),
(
    'Kia Sportage 2022',
    'Kia',
    2022,
    35000,
    'Diesel',
    'Automatic',
    4200000,
    'Premium SUV with powerful diesel engine. Excellent for highway and off-road. Spacious interior, rear parking camera, cruise control. Regular maintenance done.',
    'available'
);

-- Admin Users Table (for future multi-admin support)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Messages Table (for future contact form feature)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message LONGTEXT NOT NULL,
    interested_vehicle_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (interested_vehicle_id) REFERENCES vehicles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity Logs Table (for admin tracking)
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(100) NOT NULL,
    details LONGTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_created_at (created_at),
    INDEX idx_action (action)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
