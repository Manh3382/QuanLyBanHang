-- database.sql
-- Schema + seed data for Simple Sales Management
-- MySQL 8+

DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS customers;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(12,2) NOT NULL CHECK (price >= 0),
  stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE,
  phone VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  order_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status ENUM('processing','completed','cancelled') NOT NULL DEFAULT 'processing',
  total DECIMAL(14,2) NOT NULL DEFAULT 0,
  CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL CHECK (quantity > 0),
  price DECIMAL(12,2) NOT NULL CHECK (price >= 0),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Seed data
INSERT INTO products (name, price, stock) VALUES
('USB-C Cable 1m', 6.90, 120),
('Wireless Mouse', 14.50, 80),
('Laptop Stand', 19.90, 50),
('Mechanical Keyboard', 59.00, 25);

INSERT INTO customers (name, email, phone) VALUES
('Nguyen Van A', 'a@example.com', '0900000001'),
('Tran Thi B', 'b@example.com', '0900000002'),
('Le Van C', 'c@example.com', '0900000003');

-- Sample order
INSERT INTO orders (customer_id, status, total) VALUES (1, 'completed', 0);
SET @order_id = LAST_INSERT_ID();
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(@order_id, 1, 2, 6.90),
(@order_id, 2, 1, 14.50);
UPDATE orders o
JOIN (
  SELECT order_id, SUM(quantity * price) AS subtotal
  FROM order_items GROUP BY order_id
) s ON o.id = s.order_id
SET o.total = s.subtotal;
