CREATE DATABASE ecommerce_db;
use ecommerce_db;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    reset_token VARCHAR(64)
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  description VARCHAR(255) DEFAULT ''
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(150) DEFAULT '',
  description TEXT,
  specs TEXT,
  price DECIMAL(10,2) NOT NULL,
  old_price DECIMAL(10,2) DEFAULT NULL,
  stock INT NOT NULL DEFAULT 0,
  category_id INT NOT NULL,
  image VARCHAR(255) DEFAULT '',
  visible TINYINT(1) DEFAULT 1,
  is_featured TINYINT(1) DEFAULT 0,
  is_best_seller TINYINT(1) DEFAULT 0,
  is_new_arrival TINYINT(1) DEFAULT 0,
  sold INT DEFAULT 0,
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE IF NOT EXISTS cart_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cart_token VARCHAR(64) NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  UNIQUE KEY uq_cart (cart_token, product_id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  total DECIMAL(10,2),
  payment_method VARCHAR(50),
  status VARCHAR(50) DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  product_id INT,
  quantity INT,
  price DECIMAL(10,2)
);

CREATE TABLE IF NOT EXISTS products (
	id INT AUTO_INCREMENT PRIMARY KEY,   
    name VARCHAR(150) NOT NULL,   
    slug VARCHAR(150) DEFAULT '',   
    description TEXT,   
    specs TEXT,   
    price DECIMAL(10,2) NOT NULL,   
    old_price DECIMAL(10,2) DEFAULT NULL,   
    stock INT NOT NULL DEFAULT 0,   
    category_id INT NOT NULL,   
    image VARCHAR(255) DEFAULT '',   
    visible TINYINT(1) DEFAULT 1,   
    is_featured TINYINT(1) DEFAULT 0,   
    is_best_seller TINYINT(1) DEFAULT 0,   
    is_new_arrival TINYINT(1) DEFAULT 0,   
    sold INT DEFAULT 0,   
    FOREIGN KEY (category_id) 
    REFERENCES categories(id) );

CREATE TABLE IF NOT EXISTS reviews (
  review_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  rating TINYINT NOT NULL,
  title VARCHAR(100) DEFAULT '',
  review_text TEXT,
  status VARCHAR(20) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_review (user_id, product_id)
);


CREATE TABLE wishlist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SELECT * FROM users;

ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'customer';
