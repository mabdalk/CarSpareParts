<?php
require_once 'config.php';
require_once 'includes/header.php';

$total_parts     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM parts"))[0];
$total_customers = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM customers"))[0];
$total_orders    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM orders"))[0];
$low_stock       = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM parts WHERE quantity < 5"))[0];

$recent_orders = mysqli_query($conn,
    "SELECT o.order_id, o.order_date, c.customer_name,
            COUNT(od.order_detail_id) AS items
     FROM orders o
     JOIN customers c ON o.customer_id = c.customer_id
     LEFT JOIN order_details od ON o.order_id = od.order_id
     GROUP BY o.order_id
     ORDER BY o.order_id DESC LIMIT 5"
);
?>

<h2>Dashboard</h2>

<div class="cards">
    <div class="card"><h3><?= $total_parts ?></h3><p>Total Parts</p></div>
    <div class="card"><h3><?= $total_customers ?></h3><p>Customers</p></div>
    <div class="card"><h3><?= $total_orders ?></h3><p>Orders</p></div>
    <div class="card"><h3 style="color:<?= $low_stock > 0 ? '#dc3545' : '#28a745' ?>"><?= $low_stock ?></h3><p>Low Stock Alerts</p></div>
</div>

<h3>Recent Orders</h3>
<table>
    <tr><th>Order ID</th><th>Date</th><th>Customer</th><th>Items</th><th>Action</th></tr>
    <?php while ($row = mysqli_fetch_assoc($recent_orders)): ?>
    <tr>
        <td>#<?= $row['order_id'] ?></td>
        <td><?= $row['order_date'] ?></td>
        <td><?= htmlspecialchars($row['customer_name']) ?></td>
        <td><?= $row['items'] ?></td>
        <td><a href="orders/view.php?id=<?= $row['order_id'] ?>" class="btn btn-info">View</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php require_once 'includes/footer.php'; ?>
