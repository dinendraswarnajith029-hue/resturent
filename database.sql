CREATE DATABASE IF NOT EXISTS restaurant_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_management;

CREATE TABLE roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  role_id INT NOT NULL,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  telephone VARCHAR(30),
  address VARCHAR(255),
  username VARCHAR(80) UNIQUE,
  password_hash VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE restaurant_sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  floor VARCHAR(50),
  status ENUM('active','inactive') DEFAULT 'active'
);

CREATE TABLE tables (
  id INT AUTO_INCREMENT PRIMARY KEY,
  section_id INT,
  table_code VARCHAR(20) NOT NULL UNIQUE,
  table_name VARCHAR(100),
  capacity INT DEFAULT 4,
  status VARCHAR(30) DEFAULT 'available',
  active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (section_id) REFERENCES restaurant_sections(id)
);

CREATE TABLE table_qr_codes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_id INT NOT NULL,
  qr_code VARCHAR(255) NOT NULL,
  active TINYINT(1) DEFAULT 1,
  FOREIGN KEY (table_id) REFERENCES tables(id)
);

CREATE TABLE restaurant_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  restaurant_name VARCHAR(150) NOT NULL,
  address VARCHAR(255),
  telephone VARCHAR(30),
  footer_message VARCHAR(255)
);

CREATE TABLE bill_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bill_prefix VARCHAR(20) DEFAULT 'B',
  starting_bill_number INT DEFAULT 1000,
  date_format VARCHAR(30) DEFAULT 'Y-m-d',
  time_format VARCHAR(30) DEFAULT 'h:i A'
);

CREATE TABLE service_charge_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  enabled TINYINT(1) DEFAULT 1,
  percentage DECIMAL(5,2) DEFAULT 10.00
);

CREATE TABLE payment_methods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  status VARCHAR(20) DEFAULT 'active'
);

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  status VARCHAR(20) DEFAULT 'active'
);

CREATE TABLE menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  sinhala_name VARCHAR(150),
  code VARCHAR(50) UNIQUE,
  description TEXT,
  image VARCHAR(255),
  status VARCHAR(20) DEFAULT 'active',
  FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE menu_variants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  menu_item_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  sinhala_name VARCHAR(150),
  status VARCHAR(20) DEFAULT 'active',
  FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

CREATE TABLE menu_portions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  variant_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  sinhala_name VARCHAR(150),
  price DECIMAL(10,2) NOT NULL,
  cost_price DECIMAL(10,2) DEFAULT 0,
  status VARCHAR(20) DEFAULT 'active',
  FOREIGN KEY (variant_id) REFERENCES menu_variants(id)
);

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  table_id INT,
  customer_id INT NULL,
  cashier_id INT NULL,
  order_source ENUM('CASHIER','QR_CUSTOMER') NOT NULL,
  status VARCHAR(30) DEFAULT 'NEW',
  subtotal DECIMAL(10,2) DEFAULT 0,
  service_charge DECIMAL(10,2) DEFAULT 0,
  discount DECIMAL(10,2) DEFAULT 0,
  total DECIMAL(10,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (table_id) REFERENCES tables(id),
  FOREIGN KEY (customer_id) REFERENCES customers(id),
  FOREIGN KEY (cashier_id) REFERENCES users(id)
);

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  menu_portion_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  note VARCHAR(255),
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (menu_portion_id) REFERENCES menu_portions(id)
);

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  payment_method VARCHAR(50) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  reference_no VARCHAR(100),
  paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id)
);

CREATE TABLE discounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  applied_by INT NULL,
  type ENUM('percentage','fixed') NOT NULL,
  value DECIMAL(10,2) NOT NULL,
  reason VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id),
  FOREIGN KEY (applied_by) REFERENCES users(id)
);

CREATE TABLE reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(120) NOT NULL,
  telephone VARCHAR(30),
  reserved_date DATE NOT NULL,
  reserved_time TIME NOT NULL,
  guest_count INT NOT NULL,
  table_id INT NULL,
  notes VARCHAR(255),
  status VARCHAR(30) DEFAULT 'Pending',
  FOREIGN KEY (table_id) REFERENCES tables(id)
);

CREATE TABLE audit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  action VARCHAR(150) NOT NULL,
  module_name VARCHAR(100) NOT NULL,
  old_value TEXT,
  new_value TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO roles (name) VALUES ('admin'), ('cashier'), ('kitchen'), ('customer');
INSERT INTO restaurant_sections (name, floor, status) VALUES ('Ground Floor', 'Ground', 'active'), ('First Floor', 'First', 'active'), ('Garden', 'Ground', 'active');
INSERT INTO categories (name, status) VALUES ('Rice', 'active'), ('Kottu', 'active'), ('Noodles', 'active'), ('Drinks', 'active'), ('Desserts', 'active');
INSERT INTO restaurant_settings (restaurant_name, address, telephone, footer_message) VALUES ('ABC Restaurant', '123 Main Street, Colombo', '0712345678', 'Thank You!');
INSERT INTO bill_settings (bill_prefix, starting_bill_number, date_format, time_format) VALUES ('B', 1000, 'Y-m-d', 'h:i A');
INSERT INTO service_charge_settings (enabled, percentage) VALUES (1, 10.00);
INSERT INTO payment_methods (name, status) VALUES ('Cash', 'active'), ('Card', 'active'), ('Voucher', 'active');
