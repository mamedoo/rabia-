CREATE DATABASE IF NOT EXISTS shop
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE shop;

-- جدول کاربران
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE,
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول محصولات
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(60),
  price INT NOT NULL,
  available_colors TEXT,   -- لیست رنگ‌های موجود (JSON یا کاما جدا)
  available_sizes TEXT     -- لیست سایزهای موجود (JSON یا کاما جدا)
);

-- جدول سفارش‌ها
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_price INT NOT NULL,
  tracking_code VARCHAR(32) UNIQUE,
  post_tracking VARCHAR(255),
  shipping_name VARCHAR(120),
  shipping_phone VARCHAR(40),
  shipping_address TEXT,
  status ENUM('waiting_payment','paid','shipped') DEFAULT 'waiting_payment',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- جدول آیتم‌های هر سفارش
CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT,
  title VARCHAR(160),
  price INT NOT NULL,
  quantity INT NOT NULL,
  color VARCHAR(50),
  size VARCHAR(50),
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- کاربر ادمین پیش‌فرض
INSERT INTO users (username, password, email, role)
VALUES ('admin', MD5('123456'), 'admin@example.com', 'admin')
ON DUPLICATE KEY UPDATE username = username;
