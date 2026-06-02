<?php
require_once '../config.php';
require_once '../includes/header.php';
$result = mysqli_query($conn, "SELECT p.part_id, p.part_name, p.brand, COALESCE(SUM(i.stock_in), 0) AS total_in, COALESCE(SUM(i.stock_out), 0) AS total_out, p.quantity AS current_stock FROM parts p LEFT JOIN inventory i ON p.part_id = i.part_id GROUP BY p.part_id ORDER BY p.part_name");
?>
<h2>Inventory Overview</h2>
<div class="action-bar">
    <a href="stock_in.php" class="btn btn-primary">+ Record Stock In</a>
    <a href="stock_out.php" class="btn btn-warning">- Record Stock Out</a>
</div>
<table>
    <tr><th>Part ID</th><th>Part Name</th><th>Brand</th><th>Total In</th><th>Total Out</th><th>Current Stock</th><th>Status</th></tr>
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
                <span class="badge badge-danger">Out of Stock</span>
            <?php elseif ($row['current_stock'] < 5): ?>
                <span class="badge badge-warning">Low Stock</span>
            <?php else: ?>
                <span class="badge badge-success">OK</span>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
