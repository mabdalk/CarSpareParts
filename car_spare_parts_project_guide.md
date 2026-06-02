# Car Spare Parts Inventory Management System
### Complete Project Documentation & Development Guide
**Team:** Musa Khan Durrani, M. Abdal Khan  
**Program:** BSCS – Group B  
**Stack:** Core PHP · MySQL · HTML/CSS · JavaScript

---

## Table of Contents

1. [Project Overview](#1-project-overview)
2. [Database Design](#2-database-design)
3. [Directory Structure](#3-directory-structure)
4. [File-by-File Breakdown](#4-file-by-file-breakdown)
5. [Database Connection & Config](#5-database-connection--config)
6. [Module Implementation Guide](#6-module-implementation-guide)
7. [SQL Queries Reference](#7-sql-queries-reference)
8. [UI Pages List](#8-ui-pages-list)
9. [Development Checklist](#9-development-checklist)

---

## 1. Project Overview

### Objective
A web-based Car Spare Parts Inventory Management System built with **Core PHP** and **MySQL**. The system allows auto shop owners to manage spare parts, suppliers, customers, orders, and inventory — including a car-based parts search feature.

### Key Features
- Add / Edit / Delete spare parts
- Manage suppliers and customers
- Create and manage orders (with order details)
- Track inventory stock-in and stock-out
- Search parts by car name and model number
- View available stock levels
- Generate basic reports
- User-friendly dashboard interface

### Technology Stack

| Layer     | Technology             |
|-----------|------------------------|
| Frontend  | HTML5, CSS3, JavaScript (Vanilla) |
| Backend   | Core PHP (no framework) |
| Database  | MySQL                  |
| DB Tool   | MySQL Workbench        |
| Editor    | VS Code                |
| Server    | XAMPP / WAMP (Apache + PHP + MySQL) |

---

## 2. Database Design

### Entity Relationship Summary

| Relationship              | Type |
|---------------------------|------|
| Customer → Orders         | 1:M  |
| Orders → Order_Details    | 1:M  |
| Parts → Order_Details     | 1:M  |
| Suppliers → Part_Details  | 1:M  |
| Parts → Part_Details      | 1:M  |
| Parts → Inventory         | 1:M  |
| Cars ↔ Parts (via Car_Parts) | M:M |

### Full Database Schema (MySQL)

```sql
CREATE DATABASE car_spare_parts;
USE car_spare_parts;

-- Customers
CREATE TABLE customers (
    customer_id   INT PRIMARY KEY AUTO_INCREMENT,
    customer_name VARCHAR(100) NOT NULL,
    phone         VARCHAR(20)
);

-- Suppliers
CREATE TABLE suppliers (
    supplier_id   INT PRIMARY KEY AUTO_INCREMENT,
    supplier_name VARCHAR(100) NOT NULL,
    phone         VARCHAR(20)
);

-- Parts
CREATE TABLE parts (
    part_id   INT PRIMARY KEY AUTO_INCREMENT,
    part_name VARCHAR(100) NOT NULL,
    brand     VARCHAR(100),
    category  VARCHAR(100),
    price     DECIMAL(10,2),
    quantity  INT
);

-- Orders
CREATE TABLE orders (
    order_id    INT PRIMARY KEY AUTO_INCREMENT,
    order_date  DATETIME,
    customer_id INT,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

-- Order Details
CREATE TABLE order_details (
    order_detail_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id        INT,
    part_id         INT,
    quantity        INT,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (part_id)  REFERENCES parts(part_id)
);

-- Inventory
CREATE TABLE inventory (
    inventory_id INT PRIMARY KEY AUTO_INCREMENT,
    part_id      INT,
    stock_in     INT,
    stock_out    INT,
    FOREIGN KEY (part_id) REFERENCES parts(part_id)
);

-- Cars
CREATE TABLE cars (
    car_id       INT PRIMARY KEY AUTO_INCREMENT,
    car_name     VARCHAR(100),
    model_number VARCHAR(50),
    company      VARCHAR(100)
);

-- Car-Parts (Many-to-Many Junction Table)
CREATE TABLE car_parts (
    car_id  INT,
    part_id INT,
    PRIMARY KEY (car_id, part_id),
    FOREIGN KEY (car_id)  REFERENCES cars(car_id),
    FOREIGN KEY (part_id) REFERENCES parts(part_id)
);

-- Part Details (Supplier linkage)
CREATE TABLE part_details (
    part_detail_id INT PRIMARY KEY AUTO_INCREMENT,
    part_id        INT,
    supplier_id    INT,
    FOREIGN KEY (part_id)     REFERENCES parts(part_id),
    FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id)
);
```

### Normalization Notes (Up to 3NF)

- **1NF:** All tables have atomic values, no repeating groups, and a primary key.
- **2NF:** All non-key attributes are fully functionally dependent on the whole primary key (especially in `car_parts` and `order_details`).
- **3NF:** No transitive dependencies. Supplier info is in `suppliers`, not duplicated in `parts`. Car info is in `cars`, not in `car_parts`.

---

## 3. Directory Structure

```
car_spare_parts/            ← Root project folder (place inside htdocs or www)
│
├── index.php               ← Dashboard / Home page
├── config.php              ← Database connection
│
├── assets/
│   ├── css/
│   │   └── style.css       ← Global styles
│   ├── js/
│   │   └── main.js         ← Global JS (alerts, confirmations)
│   └── images/
│       └── logo.png        ← Optional logo
│
├── includes/
│   ├── header.php          ← Common HTML header + navbar
│   ├── footer.php          ← Common HTML footer
│   └── sidebar.php         ← Optional sidebar navigation
│
├── parts/
│   ├── index.php           ← List all parts
│   ├── add.php             ← Add a new part
│   ├── edit.php            ← Edit existing part (?id=)
│   ├── delete.php          ← Delete part (?id=)
│   └── view.php            ← View single part details (?id=)
│
├── suppliers/
│   ├── index.php           ← List all suppliers
│   ├── add.php             ← Add supplier
│   ├── edit.php            ← Edit supplier (?id=)
│   └── delete.php          ← Delete supplier (?id=)
│
├── customers/
│   ├── index.php           ← List all customers
│   ├── add.php             ← Add customer
│   ├── edit.php            ← Edit customer (?id=)
│   └── delete.php          ← Delete customer (?id=)
│
├── orders/
│   ├── index.php           ← List all orders
│   ├── add.php             ← Create new order (with order details)
│   ├── view.php            ← View order + its order_details (?id=)
│   └── delete.php          ← Delete order (?id=)
│
├── inventory/
│   ├── index.php           ← View inventory (stock levels per part)
│   ├── stock_in.php        ← Record stock-in for a part
│   └── stock_out.php       ← Record stock-out for a part
│
├── cars/
│   ├── index.php           ← List all cars
│   ├── add.php             ← Add car
│   ├── edit.php            ← Edit car (?id=)
│   ├── delete.php          ← Delete car (?id=)
│   └── assign_parts.php    ← Assign compatible parts to a car
│
├── search/
│   └── index.php           ← Search parts by car name / model number
│
└── reports/
    ├── index.php           ← Reports menu
    ├── low_stock.php       ← Parts with low stock
    ├── orders_report.php   ← Orders summary
    └── parts_report.php    ← All parts with inventory levels
```

---

## 4. File-by-File Breakdown

### `config.php`
Holds database credentials and creates the MySQLi connection. Included at the top of every PHP page.

### `index.php` (Dashboard)
Displays summary cards:
- Total parts
- Total customers
- Total orders
- Low stock alerts
- Recent orders table

### `includes/header.php`
- HTML `<head>` with CSS links
- Navigation bar with links to: Parts, Suppliers, Customers, Orders, Inventory, Cars, Search, Reports

### `includes/footer.php`
- Closing `</body>`, `</html>` tags
- JS script tags

### Parts Module (`parts/`)

| File       | Purpose |
|------------|---------|
| `index.php`  | Fetch and display all parts in an HTML table with Edit/Delete buttons |
| `add.php`    | HTML form → on POST, INSERT into `parts` |
| `edit.php`   | Load part by `?id=`, show pre-filled form → on POST, UPDATE `parts` |
| `delete.php` | DELETE from `parts` by `?id=`, redirect back |
| `view.php`   | Show full details of one part including linked suppliers and compatible cars |

### Suppliers Module (`suppliers/`)
Same CRUD pattern as Parts. Linked to `part_details` to show which parts a supplier provides.

### Customers Module (`customers/`)
Same CRUD pattern. On `view.php`, show order history of that customer.

### Orders Module (`orders/`)

| File       | Purpose |
|------------|---------|
| `index.php`  | List all orders with customer name, date, and item count |
| `add.php`    | Select customer, then dynamically add multiple parts+quantities (order_details). On POST: INSERT into `orders`, then loop and INSERT each row into `order_details`. Also UPDATE `parts.quantity` and INSERT into `inventory` (stock_out). |
| `view.php`   | Show order header + all order_details (part name, qty, price) |
| `delete.php` | DELETE order and its order_details |

### Inventory Module (`inventory/`)

| File          | Purpose |
|---------------|---------|
| `index.php`    | Show each part with total stock_in, total stock_out, and current balance |
| `stock_in.php` | Form to record new stock received for a part → INSERT into `inventory` with stock_in value, UPDATE `parts.quantity` |
| `stock_out.php`| Form to record stock removed (manual adjustment) → INSERT into `inventory` with stock_out value, UPDATE `parts.quantity` |

### Cars Module (`cars/`)

| File              | Purpose |
|-------------------|---------|
| `index.php`        | List all cars |
| `add.php`          | Add a new car |
| `edit.php`         | Edit car info |
| `delete.php`       | Delete a car |
| `assign_parts.php` | Checkbox list of all parts → save selections into `car_parts` junction table |

### Search Module (`search/`)
`index.php` — Single page with a search form. User types car name or model number. On submit, query `cars` JOIN `car_parts` JOIN `parts` and display matching compatible parts with availability.

### Reports Module (`reports/`)

| File               | Purpose |
|--------------------|---------|
| `index.php`         | Links to all reports |
| `low_stock.php`     | Parts where `quantity < 5` (or configurable threshold) |
| `orders_report.php` | List orders with total amount (quantity × price) |
| `parts_report.php`  | All parts with current stock and supplier info |

---

## 5. Database Connection & Config

### `config.php`

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change as needed
define('DB_PASS', '');           // Change as needed
define('DB_NAME', 'car_spare_parts');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

---

## 6. Module Implementation Guide

### Standard CRUD Pattern (Example: Parts)

#### `parts/index.php`

```php
<?php
require_once '../config.php';
require_once '../includes/header.php';

$result = mysqli_query($conn, "SELECT * FROM parts ORDER BY part_id DESC");
?>

<h2>Spare Parts</h2>
<a href="add.php">+ Add New Part</a>

<table>
  <tr>
    <th>ID</th><th>Name</th><th>Brand</th>
    <th>Category</th><th>Price</th><th>Qty</th><th>Actions</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
  <tr>
    <td><?= $row['part_id'] ?></td>
    <td><?= htmlspecialchars($row['part_name']) ?></td>
    <td><?= htmlspecialchars($row['brand']) ?></td>
    <td><?= htmlspecialchars($row['category']) ?></td>
    <td><?= $row['price'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td>
      <a href="edit.php?id=<?= $row['part_id'] ?>">Edit</a>
      <a href="delete.php?id=<?= $row['part_id'] ?>"
         onclick="return confirm('Delete this part?')">Delete</a>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php require_once '../includes/footer.php'; ?>
```

#### `parts/add.php`

```php
<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['part_name']);
    $brand    = mysqli_real_escape_string($conn, $_POST['brand']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = (float) $_POST['price'];
    $qty      = (int)   $_POST['quantity'];

    $sql = "INSERT INTO parts (part_name, brand, category, price, quantity)
            VALUES ('$name', '$brand', '$category', $price, $qty)";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

require_once '../includes/header.php';
?>

<h2>Add New Part</h2>
<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="POST">
  <label>Part Name: <input type="text" name="part_name" required></label><br>
  <label>Brand:     <input type="text" name="brand"></label><br>
  <label>Category:  <input type="text" name="category"></label><br>
  <label>Price:     <input type="number" step="0.01" name="price"></label><br>
  <label>Quantity:  <input type="number" name="quantity"></label><br>
  <button type="submit">Save Part</button>
  <a href="index.php">Cancel</a>
</form>

<?php require_once '../includes/footer.php'; ?>
```

#### `parts/edit.php`

```php
<?php
require_once '../config.php';

$id   = (int) $_GET['id'];
$part = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM parts WHERE part_id = $id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['part_name']);
    $brand    = mysqli_real_escape_string($conn, $_POST['brand']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = (float) $_POST['price'];
    $qty      = (int)   $_POST['quantity'];

    mysqli_query($conn,
        "UPDATE parts SET part_name='$name', brand='$brand',
         category='$category', price=$price, quantity=$qty
         WHERE part_id=$id"
    );
    header("Location: index.php");
    exit;
}

require_once '../includes/header.php';
?>

<h2>Edit Part</h2>
<form method="POST">
  <label>Part Name: <input type="text" name="part_name" value="<?= htmlspecialchars($part['part_name']) ?>" required></label><br>
  <label>Brand:     <input type="text" name="brand"     value="<?= htmlspecialchars($part['brand']) ?>"></label><br>
  <label>Category:  <input type="text" name="category"  value="<?= htmlspecialchars($part['category']) ?>"></label><br>
  <label>Price:     <input type="number" step="0.01" name="price" value="<?= $part['price'] ?>"></label><br>
  <label>Quantity:  <input type="number" name="quantity" value="<?= $part['quantity'] ?>"></label><br>
  <button type="submit">Update Part</button>
  <a href="index.php">Cancel</a>
</form>

<?php require_once '../includes/footer.php'; ?>
```

#### `parts/delete.php`

```php
<?php
require_once '../config.php';
$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM parts WHERE part_id = $id");
header("Location: index.php");
exit;
?>
```

### Creating an Order (`orders/add.php`)

```php
<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int) $_POST['customer_id'];
    $order_date  = date('Y-m-d H:i:s');

    // Insert order header
    mysqli_query($conn,
        "INSERT INTO orders (order_date, customer_id) VALUES ('$order_date', $customer_id)"
    );
    $order_id = mysqli_insert_id($conn);

    // Insert each order detail line
    $part_ids  = $_POST['part_id'];
    $quantities = $_POST['quantity'];

    for ($i = 0; $i < count($part_ids); $i++) {
        $pid = (int) $part_ids[$i];
        $qty = (int) $quantities[$i];

        if ($pid > 0 && $qty > 0) {
            // Insert order detail
            mysqli_query($conn,
                "INSERT INTO order_details (order_id, part_id, quantity)
                 VALUES ($order_id, $pid, $qty)"
            );
            // Update parts quantity
            mysqli_query($conn,
                "UPDATE parts SET quantity = quantity - $qty WHERE part_id = $pid"
            );
            // Record inventory stock_out
            mysqli_query($conn,
                "INSERT INTO inventory (part_id, stock_in, stock_out)
                 VALUES ($pid, 0, $qty)"
            );
        }
    }

    header("Location: index.php");
    exit;
}

// Fetch customers and parts for the form dropdowns
$customers = mysqli_query($conn, "SELECT * FROM customers");
$parts     = mysqli_query($conn, "SELECT * FROM parts WHERE quantity > 0");

require_once '../includes/header.php';
?>

<h2>Create New Order</h2>
<form method="POST">
  <label>Customer:
    <select name="customer_id" required>
      <?php while ($c = mysqli_fetch_assoc($customers)): ?>
        <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['customer_name']) ?></option>
      <?php endwhile; ?>
    </select>
  </label><br><br>

  <h3>Order Items</h3>
  <table id="order-items">
    <tr><th>Part</th><th>Quantity</th><th></th></tr>
    <tr>
      <td>
        <select name="part_id[]">
          <?php
          mysqli_data_seek($parts, 0);
          while ($p = mysqli_fetch_assoc($parts)):
          ?>
            <option value="<?= $p['part_id'] ?>"><?= htmlspecialchars($p['part_name']) ?> (Stock: <?= $p['quantity'] ?>)</option>
          <?php endwhile; ?>
        </select>
      </td>
      <td><input type="number" name="quantity[]" min="1" value="1"></td>
      <td><button type="button" onclick="addRow()">+ Add Row</button></td>
    </tr>
  </table>

  <br>
  <button type="submit">Place Order</button>
  <a href="index.php">Cancel</a>
</form>

<script>
function addRow() {
    // Clone first row and append to table (basic JS row duplication)
    const table = document.getElementById('order-items');
    const firstRow = table.rows[1];
    const newRow = firstRow.cloneNode(true);
    table.appendChild(newRow);
}
</script>

<?php require_once '../includes/footer.php'; ?>
```

### Search by Car Name / Model (`search/index.php`)

```php
<?php
require_once '../config.php';
require_once '../includes/header.php';

$results = [];
$searched = false;

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $searched = true;
    $q = mysqli_real_escape_string($conn, trim($_GET['query']));

    $sql = "SELECT p.part_id, p.part_name, p.brand, p.category, p.price, p.quantity,
                   c.car_name, c.model_number, c.company
            FROM car_parts cp
            JOIN cars c ON cp.car_id = c.car_id
            JOIN parts p ON cp.part_id = p.part_id
            WHERE c.car_name LIKE '%$q%'
               OR c.model_number LIKE '%$q%'
               OR c.company LIKE '%$q%'
            ORDER BY c.car_name, p.part_name";

    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
}
?>

<h2>Search Parts by Car</h2>
<form method="GET">
  <input type="text" name="query"
         placeholder="Enter car name, model number or company..."
         value="<?= htmlspecialchars($_GET['query'] ?? '') ?>"
         style="width: 350px">
  <button type="submit">Search</button>
</form>

<?php if ($searched): ?>
  <p><?= count($results) ?> result(s) found.</p>
  <?php if (!empty($results)): ?>
  <table>
    <tr>
      <th>Car</th><th>Model</th><th>Company</th>
      <th>Part Name</th><th>Brand</th><th>Category</th>
      <th>Price</th><th>In Stock</th>
    </tr>
    <?php foreach ($results as $row): ?>
    <tr>
      <td><?= htmlspecialchars($row['car_name']) ?></td>
      <td><?= htmlspecialchars($row['model_number']) ?></td>
      <td><?= htmlspecialchars($row['company']) ?></td>
      <td><?= htmlspecialchars($row['part_name']) ?></td>
      <td><?= htmlspecialchars($row['brand']) ?></td>
      <td><?= htmlspecialchars($row['category']) ?></td>
      <td><?= number_format($row['price'], 2) ?></td>
      <td><?= $row['quantity'] > 0 ? $row['quantity'] : '<span style="color:red">Out of Stock</span>' ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <?php else: ?>
    <p>No compatible parts found for that car.</p>
  <?php endif; ?>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
```

### Inventory View (`inventory/index.php`)

```php
<?php
require_once '../config.php';
require_once '../includes/header.php';

$sql = "SELECT p.part_id, p.part_name, p.brand,
               COALESCE(SUM(i.stock_in), 0)  AS total_in,
               COALESCE(SUM(i.stock_out), 0) AS total_out,
               p.quantity AS current_stock
        FROM parts p
        LEFT JOIN inventory i ON p.part_id = i.part_id
        GROUP BY p.part_id
        ORDER BY p.part_name";

$result = mysqli_query($conn, $sql);
?>

<h2>Inventory Overview</h2>
<a href="stock_in.php">+ Record Stock In</a>

<table>
  <tr>
    <th>Part ID</th><th>Part Name</th><th>Brand</th>
    <th>Total In</th><th>Total Out</th><th>Current Stock</th><th>Status</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
  <tr>
    <td><?= $row['part_id'] ?></td>
    <td><?= htmlspecialchars($row['part_name']) ?></td>
    <td><?= htmlspecialchars($row['brand']) ?></td>
    <td><?= $row['total_in'] ?></td>
    <td><?= $row['total_out'] ?></td>
    <td><?= $row['current_stock'] ?></td>
    <td>
      <?php if ($row['current_stock'] <= 0): ?>
        <span style="color:red; font-weight:bold">Out of Stock</span>
      <?php elseif ($row['current_stock'] < 5): ?>
        <span style="color:orange">Low Stock</span>
      <?php else: ?>
        <span style="color:green">OK</span>
      <?php endif; ?>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php require_once '../includes/footer.php'; ?>
```

---

## 7. SQL Queries Reference

### Useful Queries for Reports & Features

```sql
-- 1. All parts with supplier name
SELECT p.part_name, p.brand, p.price, p.quantity, s.supplier_name
FROM parts p
JOIN part_details pd ON p.part_id = pd.part_id
JOIN suppliers s ON pd.supplier_id = s.supplier_id;

-- 2. All orders with customer name and total items
SELECT o.order_id, o.order_date, c.customer_name,
       COUNT(od.order_detail_id) AS total_items
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
LEFT JOIN order_details od ON o.order_id = od.order_id
GROUP BY o.order_id;

-- 3. Search compatible parts by car name or model
SELECT p.part_name, p.brand, p.category, p.price, p.quantity,
       c.car_name, c.model_number
FROM car_parts cp
JOIN cars c ON cp.car_id = c.car_id
JOIN parts p ON cp.part_id = p.part_id
WHERE c.car_name LIKE '%Toyota%' OR c.model_number LIKE '%Corolla%';

-- 4. Inventory summary per part
SELECT p.part_name,
       COALESCE(SUM(i.stock_in), 0)  AS total_in,
       COALESCE(SUM(i.stock_out), 0) AS total_out,
       p.quantity AS current_stock
FROM parts p
LEFT JOIN inventory i ON p.part_id = i.part_id
GROUP BY p.part_id;

-- 5. Low stock parts (below threshold of 5)
SELECT part_id, part_name, brand, quantity
FROM parts
WHERE quantity < 5
ORDER BY quantity ASC;

-- 6. Order details with part name and total price
SELECT od.order_detail_id, p.part_name, od.quantity,
       p.price, (od.quantity * p.price) AS line_total
FROM order_details od
JOIN parts p ON od.part_id = p.part_id
WHERE od.order_id = 1;   -- Replace 1 with the target order_id

-- 7. Total revenue from all orders
SELECT SUM(od.quantity * p.price) AS total_revenue
FROM order_details od
JOIN parts p ON od.part_id = p.part_id;

-- 8. Customer order history
SELECT o.order_id, o.order_date,
       COUNT(od.part_id) AS total_items,
       SUM(od.quantity * p.price) AS order_total
FROM orders o
JOIN order_details od ON o.order_id = od.order_id
JOIN parts p ON od.part_id = p.part_id
WHERE o.customer_id = 1   -- Replace with target customer_id
GROUP BY o.order_id;
```

---

## 8. UI Pages List

| Page                       | URL Path                    |
|----------------------------|-----------------------------|
| Dashboard                  | `/index.php`                |
| Parts List                 | `/parts/index.php`          |
| Add Part                   | `/parts/add.php`            |
| Edit Part                  | `/parts/edit.php?id=X`      |
| View Part Details          | `/parts/view.php?id=X`      |
| Suppliers List             | `/suppliers/index.php`      |
| Add Supplier               | `/suppliers/add.php`        |
| Customers List             | `/customers/index.php`      |
| Add Customer               | `/customers/add.php`        |
| Orders List                | `/orders/index.php`         |
| Create Order               | `/orders/add.php`           |
| View Order                 | `/orders/view.php?id=X`     |
| Inventory Overview         | `/inventory/index.php`      |
| Record Stock In            | `/inventory/stock_in.php`   |
| Cars List                  | `/cars/index.php`           |
| Add Car                    | `/cars/add.php`             |
| Assign Parts to Car        | `/cars/assign_parts.php?id=X` |
| Search Parts by Car        | `/search/index.php`         |
| Reports Menu               | `/reports/index.php`        |
| Low Stock Report           | `/reports/low_stock.php`    |
| Orders Report              | `/reports/orders_report.php`|

---

## 9. Development Checklist

### Phase 1 – Setup
- [ ] Install XAMPP / WAMP
- [ ] Create database using the provided SQL schema
- [ ] Set up project folder inside `htdocs/`
- [ ] Create `config.php` with correct DB credentials
- [ ] Create `includes/header.php` and `includes/footer.php`
- [ ] Add basic CSS in `assets/css/style.css`

### Phase 2 – Core CRUD Modules
- [ ] Parts: index, add, edit, delete, view
- [ ] Suppliers: index, add, edit, delete
- [ ] Customers: index, add, edit, delete
- [ ] Cars: index, add, edit, delete
- [ ] Cars → Assign Parts (`car_parts` table)

### Phase 3 – Orders & Inventory
- [ ] Orders: list, create (with multiple order_details rows), view, delete
- [ ] Inventory: overview page, stock_in form, stock_out form
- [ ] Auto-update `parts.quantity` on order placement and stock-in

### Phase 4 – Search & Reports
- [ ] Search page: query `cars` + `car_parts` + `parts` by car name/model
- [ ] Low stock report
- [ ] Orders report with totals
- [ ] Parts report with supplier info

### Phase 5 – Polish
- [ ] Dashboard summary cards (counts from DB)
- [ ] Input validation with `htmlspecialchars()` and `mysqli_real_escape_string()`
- [ ] Confirmation dialogs before delete
- [ ] Consistent navigation across all pages
- [ ] Test all foreign key relationships

---

## Security Notes

- Always use `mysqli_real_escape_string()` before inserting user input into queries.
- Always use `htmlspecialchars()` when displaying user data in HTML to prevent XSS.
- Cast numeric IDs to `(int)` before using in queries.
- For future improvement, consider using **PDO with prepared statements**.

---

*Project for Database Systems Course — BSCS Group B*
