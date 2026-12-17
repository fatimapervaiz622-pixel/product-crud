CREATE DATABASE IF NOT EXISTS product_db;
USE product_db;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  brand VARCHAR(50) NOT NULL,
  category VARCHAR(50) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL,
  size VARCHAR(30) NOT NULL,
  color VARCHAR(30) NOT NULL,
  sku VARCHAR(30) NOT NULL,
  image VARCHAR(500) NOT NULL DEFAULT '',
  description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password CHAR(64) NOT NULL
);

-- Login: admin / admin123
INSERT IGNORE INTO admin (username, password) VALUES ('admin', SHA2('admin123', 256));

INSERT INTO products (name, brand, category, price, stock, size, color, sku, description) VALUES
('Street Runner', 'Servis', 'Sports', 4500, 12, '40-44', 'Black', 'SH-001', 'Light running shoes for daily use.'),
('Classic Loafer', 'Bata', 'Formal', 3800, 8, '39-43', 'Brown', 'SH-002', 'Comfortable slip-on for office.');