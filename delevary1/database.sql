CREATE DATABASE IF NOT EXISTS delivery_portal
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE delivery_portal;

-- Admin accounts that can log in to the dashboard.
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Delivery partners submitted from the registration form.
CREATE TABLE IF NOT EXISTS delivery_partners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(11) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    vehicle VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    availability VARCHAR(20) NOT NULL,
    experience VARCHAR(20) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Local demonstration account: admin / admin123.
-- Importing again does not reset its password.
INSERT IGNORE INTO admins (username, password_hash)
VALUES ('admin', '$2y$12$Dm6V33y50Mle6Ju20SFqCOZyiBTKkI9v4574WyeoEpd.HRzpz9uG6');


CREATE TABLE IF NOT EXISTS deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    partner_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(11) NOT NULL,
    pickup VARCHAR(255) NOT NULL,
    dropoff VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    cancelled_by VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
