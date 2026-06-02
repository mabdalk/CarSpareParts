<?php
require_once '../config.php';
require_once '../includes/header.php';
$result = mysqli_query($conn, "SELECT o.order_id, o.order_date, c.customer_name, COUNT(od.order_detail_id) AS items FROM orders o JOIN customers c ON o.customer_id = c.customer_id LEFT JOIN order_details od ON o.order_id = od.order_id GROUP BY o.order_id ORDER BY o.order_id DESC");
?>
<h2>Orders</h2>
<div class="action-bar">
    <a href="add.php" class="btn btn-primary">+ Create New Order</a>
</div>
<table>
    <tr><th>Order ID</th><th>Date</th><th>Customer</th><th>Items</th><th>Actions</th></tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td>#<?= $row['order_id'] ?></td>
        <td><?= $row['order_date'] ?></td>
        <td><?= htmlspecialchars($row['customer_name']) ?></td>
        <td><?= $row['items'] ?></td>
        <td>
            <a href="view.php?id=<?= $row['order_id'] ?>" class="btn btn-info">View</a>
            <a href="delete.php?id=<?= $row['order_id'] ?>" class="btn btn-danger" onclick="return confirmDelete()">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
