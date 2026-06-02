-- ============================================================================
-- CAR SPARE PARTS INVENTORY MANAGEMENT SYSTEM
-- COMPLETE DATABASE DDL QUERIES
-- ============================================================================

-- Step 1: Create Database
DROP DATABASE IF EXISTS car_spare_parts;
CREATE DATABASE car_spare_parts;
USE car_spare_parts;

-- ============================================================================
-- STEP 2: CREATE TABLES
-- ============================================================================

-- Table: customers
CREATE TABLE customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: suppliers
CREATE TABLE suppliers (
    supplier_id INT PRIMARY KEY AUTO_INCREMENT,
    supplier_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: parts
CREATE TABLE parts (
    part_id INT PRIMARY KEY AUTO_INCREMENT,
    part_name VARCHAR(100) NOT NULL,
    brand VARCHAR(100),
    category VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: orders
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    order_date DATETIME,
    customer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE
);

-- Table: order_details
CREATE TABLE order_details (
    order_detail_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    part_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE
);

-- Table: inventory
CREATE TABLE inventory (
    inventory_id INT PRIMARY KEY AUTO_INCREMENT,
    part_id INT NOT NULL,
    stock_in INT DEFAULT 0,
    stock_out INT DEFAULT 0,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE
);

-- Table: cars
CREATE TABLE cars (
    car_id INT PRIMARY KEY AUTO_INCREMENT,
    car_name VARCHAR(100) NOT NULL,
    model_number VARCHAR(50),
    company VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: car_parts (Many-to-Many Junction)
CREATE TABLE car_parts (
    car_id INT NOT NULL,
    part_id INT NOT NULL,
    PRIMARY KEY (car_id, part_id),
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE
);

-- Table: part_details (Part-Supplier Junction)
CREATE TABLE part_details (
    part_detail_id INT PRIMARY KEY AUTO_INCREMENT,
    part_id INT NOT NULL,
    supplier_id INT NOT NULL,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE CASCADE
);

-- ============================================================================
-- STEP 3: CREATE INDEXES FOR PERFORMANCE
-- ============================================================================

CREATE INDEX idx_customer_id ON orders(customer_id);
CREATE INDEX idx_order_id ON order_details(order_id);
CREATE INDEX idx_part_id ON order_details(part_id);
CREATE INDEX idx_inventory_part ON inventory(part_id);
CREATE INDEX idx_car_parts_car ON car_parts(car_id);
CREATE INDEX idx_car_parts_part ON car_parts(part_id);
CREATE INDEX idx_part_details_part ON part_details(part_id);
CREATE INDEX idx_part_details_supplier ON part_details(supplier_id);

-- ============================================================================
-- STEP 4: INSERT SAMPLE DATA (OPTIONAL - FOR TESTING)
-- ============================================================================

-- Insert Customers
INSERT INTO customers (customer_name, phone, email, address) VALUES
('Ahmed Ali', '03001234567', 'ahmed@email.com', 'Karachi'),
('Fatima Khan', '03009876543', 'fatima@email.com', 'Lahore'),
('Hassan Raza', '03005555555', 'hassan@email.com', 'Islamabad');

-- Insert Suppliers
INSERT INTO suppliers (supplier_name, phone, email, address) VALUES
('Auto Parts Co', '03111111111', 'supplier1@email.com', 'Karachi'),
('Quality Motors', '03222222222', 'supplier2@email.com', 'Lahore'),
('Parts Hub', '03333333333', 'supplier3@email.com', 'Rawalpindi');

-- Insert Cars
INSERT INTO cars (car_name, model_number, company) VALUES
('Corolla', 'XLI-2023', 'Toyota'),
('Civic', 'FB-2022', 'Honda'),
('City', 'ZX-2023', 'Suzuki'),
('Fortuner', 'TRD-2023', 'Toyota');

-- Insert Parts
INSERT INTO parts (part_name, brand, category, price, quantity) VALUES
('Engine Oil', 'Castrol', 'Lubricants', 3500.00, 50),
('Air Filter', 'Bosch', 'Filters', 1800.00, 30),
('Brake Pads', 'Brembo', 'Brakes', 8500.00, 20),
('Battery', 'Amaron', 'Electrical', 18000.00, 15),
('Spark Plugs', 'NGK', 'Ignition', 1200.00, 100),
('Radiator', 'Denso', 'Cooling', 12000.00, 10);

-- Link Cars to Parts
INSERT INTO car_parts (car_id, part_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
(2, 1), (2, 2), (2, 3), (2, 4), (2, 5),
(3, 1), (3, 2), (3, 3), (3, 4),
(4, 1), (4, 2), (4, 3), (4, 4), (4, 6);

-- Link Parts to Suppliers
INSERT INTO part_details (part_id, supplier_id) VALUES
(1, 1), (2, 1), (3, 2), (4, 2), (5, 3), (6, 1);

-- ============================================================================
-- STEP 5: VERIFY SETUP
-- ============================================================================

-- Show all tables
SHOW TABLES;

-- Show table structure
DESCRIBE customers;
DESCRIBE suppliers;
DESCRIBE parts;
DESCRIBE orders;
DESCRIBE order_details;
DESCRIBE inventory;
DESCRIBE cars;
DESCRIBE car_parts;
DESCRIBE part_details;

-- Verify data
SELECT COUNT(*) as total_customers FROM customers;
SELECT COUNT(*) as total_suppliers FROM suppliers;
SELECT COUNT(*) as total_parts FROM parts;
SELECT COUNT(*) as total_cars FROM cars;

-- ============================================================================
-- USEFUL QUERIES FOR REFERENCE
-- ============================================================================

-- Query 1: All parts with supplier names
SELECT p.part_name, p.brand, p.price, p.quantity, s.supplier_name
FROM parts p
JOIN part_details pd ON p.part_id = pd.part_id
JOIN suppliers s ON pd.supplier_id = s.supplier_id;

-- Query 2: All orders with customer names and totals
SELECT o.order_id, o.order_date, c.customer_name,
       COUNT(od.order_detail_id) AS total_items,
       SUM(od.quantity * p.price) AS order_total
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
LEFT JOIN order_details od ON o.order_id = od.order_id
LEFT JOIN parts p ON od.part_id = p.part_id
GROUP BY o.order_id;

-- Query 3: Search compatible parts by car
SELECT p.part_name, p.brand, p.category, p.price, p.quantity,
       c.car_name, c.model_number
FROM car_parts cp
JOIN cars c ON cp.car_id = c.car_id
JOIN parts p ON cp.part_id = p.part_id
WHERE c.car_name LIKE '%Toyota%' OR c.model_number LIKE '%Corolla%';

-- Query 4: Inventory summary per part
SELECT p.part_name,
       COALESCE(SUM(i.stock_in), 0) AS total_in,
       COALESCE(SUM(i.stock_out), 0) AS total_out,
       p.quantity AS current_stock
FROM parts p
LEFT JOIN inventory i ON p.part_id = i.part_id
GROUP BY p.part_id;

-- Query 5: Low stock parts (below 5 units)
SELECT part_id, part_name, brand, quantity
FROM parts
WHERE quantity < 5
ORDER BY quantity ASC;

-- Query 6: Order details with totals
SELECT od.order_detail_id, p.part_name, od.quantity,
       p.price, (od.quantity * p.price) AS line_total
FROM order_details od
JOIN parts p ON od.part_id = p.part_id
WHERE od.order_id = 1;

-- Query 7: Total revenue from all orders
SELECT SUM(od.quantity * p.price) AS total_revenue
FROM order_details od
JOIN parts p ON od.part_id = p.part_id;

-- Query 8: Customer order history
SELECT o.order_id, o.order_date,
       COUNT(od.part_id) AS total_items,
       SUM(od.quantity * p.price) AS order_total
FROM orders o
JOIN order_details od ON o.order_id = od.order_id
JOIN parts p ON od.part_id = p.part_id
WHERE o.customer_id = 1
GROUP BY o.order_id;

-- ============================================================================
-- END OF DDL SCRIPT
-- ============================================================================
