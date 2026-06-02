<?php
require_once '../config.php';
require_once '../includes/header.php';
$result = mysqli_query($conn, "SELECT * FROM parts ORDER BY part_id DESC");
?>
<h2>Spare Parts</h2>
<div class="action-bar">
    <a href="add.php" class="btn btn-primary">+ Add New Part</a>
</div>
<table>
    <tr><th>ID</th><th>Name</th><th>Brand</th><th>Category</th><th>Price</th><th>Qty</th><th>Actions</th></tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['part_id'] ?></td>
        <td><?= htmlspecialchars($row['part_name']) ?></td>
        <td><?= htmlspecialchars($row['brand']) ?></td>
        <td><?= htmlspecialchars($row['category']) ?></td>
        <td>Rs. <?= number_format($row['price'], 2) ?></td>
        <td>
            <?php if ($row['quantity'] <= 0): ?>
                <span class="badge badge-danger">Out of Stock</span>
            <?php elseif ($row['quantity'] < 5): ?>
                <span class="badge badge-warning"><?= $row['quantity'] ?></span>
            <?php else: ?>
                <span class="badge badge-success"><?= $row['quantity'] ?></span>
            <?php endif; ?>
        </td>
        <td>
            <a href="view.php?id=<?= $row['part_id'] ?>" class="btn btn-info">View</a>
            <a href="edit.php?id=<?= $row['part_id'] ?>" class="btn btn-warning">Edit</a>
            <a href="delete.php?id=<?= $row['part_id'] ?>" class="btn btn-danger" onclick="return confirmDelete()">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
