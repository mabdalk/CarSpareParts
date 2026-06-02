-- Car Spare Parts Inventory Management System
-- Complete Database Setup Script

DROP DATABASE IF EXISTS car_spare_parts;
CREATE DATABASE car_spare_parts;
USE car_spare_parts;

-- Customers Table
CREATE TABLE customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Suppliers Table
CREATE TABLE suppliers (
    supplier_id INT PRIMARY KEY AUTO_INCREMENT,
    supplier_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Parts Table
CREATE TABLE parts (
    part_id INT PRIMARY KEY AUTO_INCREMENT,
    part_name VARCHAR(100) NOT NULL,
    brand VARCHAR(100),
    category VARCHAR(100),
    price DECIMAL(10,2),
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders Table
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    order_date DATETIME,
    customer_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE
);

-- Order Details Table
CREATE TABLE order_details (
    order_detail_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    part_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE
);

-- Inventory Table
CREATE TABLE inventory (
    inventory_id INT PRIMARY KEY AUTO_INCREMENT,
    part_id INT NOT NULL,
    stock_in INT DEFAULT 0,
    stock_out INT DEFAULT 0,
    transaction_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE
);

-- Cars Table
CREATE TABLE cars (
    car_id INT PRIMARY KEY AUTO_INCREMENT,
    car_name VARCHAR(100) NOT NULL,
    model_number VARCHAR(50),
    company VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Car-Parts Junction Table (Many-to-Many)
CREATE TABLE car_parts (
    car_id INT NOT NULL,
    part_id INT NOT NULL,
    PRIMARY KEY (car_id, part_id),
    FOREIGN KEY (car_id) REFERENCES cars(car_id) ON DELETE CASCADE,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE
);

-- Part Details Table (Supplier linkage)
CREATE TABLE part_details (
    part_detail_id INT PRIMARY KEY AUTO_INCREMENT,
    part_id INT NOT NULL,
    supplier_id INT NOT NULL,
    FOREIGN KEY (part_id) REFERENCES parts(part_id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON DELETE CASCADE
);

-- Create Indexes for better performance
CREATE INDEX idx_customer_id ON orders(customer_id);
CREATE INDEX idx_order_id ON order_details(order_id);
CREATE INDEX idx_part_id ON order_details(part_id);
CREATE INDEX idx_inventory_part ON inventory(part_id);
CREATE INDEX idx_car_parts_car ON car_parts(car_id);
CREATE INDEX idx_car_parts_part ON car_parts(part_id);
CREATE INDEX idx_part_details_part ON part_details(part_id);
CREATE INDEX idx_part_details_supplier ON part_details(supplier_id);

-- Sample Data (Optional)
INSERT INTO customers (customer_name, phone, email, address) VALUES
('Ahmed Ali', '03001234567', 'ahmed@email.com', 'Karachi'),
('Fatima Khan', '03009876543', 'fatima@email.com', 'Lahore'),
('Hassan Raza', '03005555555', 'hassan@email.com', 'Islamabad');

INSERT INTO suppliers (supplier_name, phone, email, address) VALUES
('Auto Parts Co', '03111111111', 'supplier1@email.com', 'Karachi'),
('Quality Motors', '03222222222', 'supplier2@email.com', 'Lahore'),
('Parts Hub', '03333333333', 'supplier3@email.com', 'Rawalpindi');

INSERT INTO cars (car_name, model_number, company) VALUES
('Corolla', 'XLI-2023', 'Toyota'),
('Civic', 'FB-2022', 'Honda'),
('City', 'ZX-2023', 'Suzuki'),
('Fortuner', 'TRD-2023', 'Toyota');

INSERT INTO parts (part_name, brand, category, price, quantity) VALUES
('Engine Oil', 'Castrol', 'Lubricants', 3500.00, 50),
('Air Filter', 'Bosch', 'Filters', 1800.00, 30),
('Brake Pads', 'Brembo', 'Brakes', 8500.00, 20),
('Battery', 'Amaron', 'Electrical', 18000.00, 15),
('Spark Plugs', 'NGK', 'Ignition', 1200.00, 100),
('Radiator', 'Denso', 'Cooling', 12000.00, 10);

INSERT INTO car_parts (car_id, part_id) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
(2, 1), (2, 2), (2, 3), (2, 4), (2, 5),
(3, 1), (3, 2), (3, 3), (3, 4),
(4, 1), (4, 2), (4, 3), (4, 4), (4, 6);

INSERT INTO part_details (part_id, supplier_id) VALUES
(1, 1), (2, 1), (3, 2), (4, 2), (5, 3), (6, 1);
