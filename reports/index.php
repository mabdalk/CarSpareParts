<?php
require_once '../config.php';
require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $base_url ?>/assets/css/reports.css">

<h2>Reports & Analytics</h2>

<div class="summary-box">
    <h3>📊 System Overview</h3>
    <?php
    $total_parts = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM parts"))[0];
    $total_orders = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
    $total_customers = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM customers"))[0];
    $low_stock = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM parts WHERE quantity < 5"))[0];
    $total_revenue = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(od.quantity * p.price), 0) FROM order_details od JOIN parts p ON od.part_id = p.part_id"))[0];
    ?>
    <div class="summary-item">
        <strong>Total Parts:</strong>
        <span><?= $total_parts ?></span>
    </div>
    <div class="summary-item">
        <strong>Total Orders:</strong>
        <span><?= $total_orders ?></span>
    </div>
    <div class="summary-item">
        <strong>Total Customers:</strong>
        <span><?= $total_customers ?></span>
    </div>
    <div class="summary-item">
        <strong>Low Stock Items:</strong>
        <span><?= $low_stock ?></span>
    </div>
    <div class="summary-item">
        <strong>Total Revenue:</strong>
        <span>Rs. <?= number_format($total_revenue, 2) ?></span>
    </div>
</div>

<div class="report-links">
    <a href="low_stock.php" class="report-card">
        <div class="icon">⚠️</div>
        <h3>Low Stock Report</h3>
        <p>Parts with stock below threshold</p>
    </a>
    <a href="orders_report.php" class="report-card">
        <div class="icon">📋</div>
        <h3>Orders Report</h3>
        <p>Summary of all orders with totals</p>
    </a>
    <a href="parts_report.php" class="report-card">
        <div class="icon">📦</div>
        <h3>Parts Report</h3>
        <p>All parts with inventory levels</p>
    </a>
    <a href="supplier_report.php" class="report-card">
        <div class="icon">🏭</div>
        <h3>Supplier Report</h3>
        <p>Suppliers and their parts</p>
    </a>
    <a href="inventory_report.php" class="report-card">
        <div class="icon">📈</div>
        <h3>Inventory Report</h3>
        <p>Stock in/out transactions</p>
    </a>
    <a href="customer_report.php" class="report-card">
        <div class="icon">👥</div>
        <h3>Customer Report</h3>
        <p>Customer orders and history</p>
    </a>
</div>

<?php require_once '../includes/footer.php'; ?>
