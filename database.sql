-- BreadBliss Bakery Database Schema
-- Import this file into phpMyAdmin or MySQL

CREATE DATABASE IF NOT EXISTS bakery_db;
USE bakery_db;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  icon VARCHAR(10) DEFAULT '🍰',
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  category_id INT,
  price DECIMAL(10,2) NOT NULL,
  original_price DECIMAL(10,2),
  description TEXT,
  weight VARCHAR(50),
  prep_time VARCHAR(50),
  badge VARCHAR(50),
  emoji VARCHAR(10),
  image VARCHAR(255),
  rating DECIMAL(3,1) DEFAULT 4.5,
  reviews INT DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) UNIQUE NOT NULL,
  phone VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  address TEXT,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
  id VARCHAR(20) PRIMARY KEY,
  user_id INT,
  total DECIMAL(10,2) NOT NULL,
  delivery_fee DECIMAL(10,2) DEFAULT 49,
  status ENUM('pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
  payment_method ENUM('online','cod','upi','netbanking') DEFAULT 'online',
  payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
  address TEXT,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_user_id (user_id),
  INDEX idx_status (status),
  INDEX idx_created_at (created_at)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(20),
  product_id INT,
  product_name VARCHAR(200),
  product_emoji VARCHAR(10),
  quantity INT DEFAULT 1,
  price DECIMAL(10,2),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
  INDEX idx_order_id (order_id),
  INDEX idx_product_id (product_id)
);

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(20),
  sender_id INT,
  sender_type ENUM('customer','rider','admin') DEFAULT 'customer',
  message TEXT NOT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_order_id (order_id),
  INDEX idx_sender_id (sender_id),
  INDEX idx_created_at (created_at)
);

-- Sample Data
INSERT INTO categories (name, icon) VALUES ('Breads','🍞'),('Cakes','🎂'),('Pastries','🥐'),('Cookies','🍪'),('Muffins','🧁'),('Donuts','🍩');

INSERT INTO products (name,category_id,price,original_price,description,weight,prep_time,badge,emoji,rating,reviews) VALUES
('Classic Sourdough',1,180,220,'Tangy, chewy sourdough with a crispy golden crust.','500g','45 min','Bestseller','🍞',4.8,124),
('Chocolate Truffle Cake',2,650,800,'Rich Belgian chocolate cake with ganache layers.','1kg','60 min','Popular','🎂',4.9,256),
('Almond Croissant',3,120,150,'Buttery laminated pastry filled with almond cream.','120g','30 min','New','🥐',4.7,89),
('Choco Chip Cookies',4,200,240,'Crispy edges, chewy center, loaded with chocolate chips.','250g','20 min','Bestseller','🍪',4.6,178),
('Blueberry Muffin',5,90,110,'Fluffy muffins bursting with fresh blueberries.','180g','25 min','','🧁',4.5,67),
('Glazed Donuts Box',6,320,400,'Classic glazed donuts in sweet vanilla glaze.','6 pcs','35 min','Offer','🍩',4.7,145),
('Red Velvet Cake',2,750,900,'Velvety red layers with cream cheese frosting.','1kg','60 min','Popular','🎂',4.9,312),
('Multigrain Loaf',1,140,170,'Hearty multigrain bread with seeds and nuts.','400g','50 min','Healthy','🍞',4.4,55);

INSERT INTO users (name,email,phone,password,role) VALUES
('Admin User','admin@breadbliss.in','+919876543210',SHA2('admin123',256),'admin'),
('Arjun Sharma','arjun@example.com','+919876543211',SHA2('password',256),'user');
