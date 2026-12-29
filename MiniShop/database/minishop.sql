SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS minishop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minishop_db;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, phone VARCHAR(20) NOT NULL, address VARCHAR(500) NOT NULL,
 role ENUM('customer','seller','delivery') NOT NULL DEFAULT 'customer', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS sellers (id INT AUTO_INCREMENT PRIMARY KEY, shop VARCHAR(40) NOT NULL, owner VARCHAR(100) NOT NULL,
 email VARCHAR(100) NOT NULL UNIQUE, phone CHAR(11) NOT NULL, city VARCHAR(50) NOT NULL, website VARCHAR(255) NOT NULL DEFAULT '',
 category VARCHAR(20) NOT NULL, about VARCHAR(300) NOT NULL, password_hash VARCHAR(255) NOT NULL);
CREATE TABLE IF NOT EXISTS delivery_partners (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, phone VARCHAR(11) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL, vehicle VARCHAR(20) NOT NULL, address VARCHAR(255) NOT NULL, availability VARCHAR(20) NOT NULL,
 experience VARCHAR(20) NOT NULL, gender VARCHAR(10) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'Active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS deliveries (id INT AUTO_INCREMENT PRIMARY KEY, partner_id INT NOT NULL, customer_name VARCHAR(100) NOT NULL,
 customer_phone VARCHAR(11) NOT NULL, pickup VARCHAR(255) NOT NULL, dropoff VARCHAR(255) NOT NULL,
 status VARCHAR(20) NOT NULL DEFAULT 'Pending', cancelled_by VARCHAR(20) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (partner_id) REFERENCES delivery_partners(id));
INSERT IGNORE INTO admins (username, password_hash) VALUES ('ad@gmail.com', '$2y$10$aAjvoP.Kc8Cosw/Tkez76.WeHcY/rvt4NzK/vnH7Fy11cFDhbMVkC');
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(50) NOT NULL UNIQUE);
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, seller_id INT NULL, category_id INT NOT NULL, name VARCHAR(150) NOT NULL,
 price DECIMAL(10,2) NOT NULL, discount TINYINT UNSIGNED NOT NULL DEFAULT 0, icon VARCHAR(16) NOT NULL DEFAULT '👕',
 image VARCHAR(255), description TEXT, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE SET NULL, FOREIGN KEY (category_id) REFERENCES categories(id));
CREATE TABLE IF NOT EXISTS carts (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS cart_items (cart_id INT NOT NULL, product_id INT NOT NULL, quantity INT NOT NULL DEFAULT 1, PRIMARY KEY (cart_id, product_id),
 FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE);
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, total DECIMAL(10,2) NOT NULL,
 shipping_address VARCHAR(500) NOT NULL, phone VARCHAR(20) NOT NULL,
 status ENUM('pending','assigned','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'pending',
 delivery_user_id INT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id), FOREIGN KEY (delivery_user_id) REFERENCES delivery_partners(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NULL, seller_id INT NULL,
 product_name VARCHAR(150) NOT NULL, unit_price DECIMAL(10,2) NOT NULL, quantity INT NOT NULL,
 FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
 FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE SET NULL);
CREATE TABLE IF NOT EXISTS newsletter_subscribers (id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(150) NOT NULL UNIQUE,
 preference ENUM('All','Shirt','T-Shirt') NOT NULL DEFAULT 'All', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT IGNORE INTO categories (id,name) VALUES (1,'Shirt'),(2,'T-Shirt');
INSERT IGNORE INTO products (id,category_id,name,price,discount,icon,image,description) VALUES
(1,1,'Light Blue Formal Shirt',19.60,30,'👔','assets/images/Shirt-1.jpg','Classic full-sleeve cotton shirt, perfect for office and events.'),
(2,1,'Black Mandarin Collar Shirt',21.00,30,'👔','assets/images/Shirt-2.jpg','Stylish button-up shirt with a modern stand-up collar.'),
(3,1,'Denim Western Shirt',34.00,0,'👔','assets/images/Shirt-3.jpg','Washed denim shirt with two chest pockets and snap buttons.'),
(4,1,'Blue Check Half-Sleeve Shirt',24.00,0,'👔','assets/images/Shirt-4.jpg','Light, comfortable half-sleeve shirt with a bold check pattern.'),
(5,2,'Black Cotton T-Shirt',8.40,30,'👕','assets/images/Tshirt-1.jpg','Soft everyday round-neck t-shirt in plain black.'),
(6,2,'White Basic T-Shirt',10.00,0,'👕','assets/images/Tshirt-2.jpg','Light and breathable white t-shirt that goes with everything.'),
(7,2,'T-Shirt Combo (3 Pack)',29.00,0,'👕','assets/images/Tshirt-3.jpg','Three plain t-shirts in maroon, black and blue.'),
(8,2,'Navy Oversized T-Shirt',14.00,0,'👕','assets/images/Tshirt-4.jpg','Relaxed, oversized fit in deep navy blue.');

ALTER TABLE newsletter_subscribers ADD COLUMN IF NOT EXISTS preference ENUM('All','Shirt','T-Shirt') NOT NULL DEFAULT 'All';
