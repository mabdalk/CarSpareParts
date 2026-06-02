<?php
require_once '../config.php';
require_once '../includes/header.php';
$result = mysqli_query($conn, "SELECT * FROM suppliers ORDER BY supplier_id DESC");
?>
<h2>Suppliers</h2>
<div class="action-bar">
    <a href="add.php" class="btn btn-primary">+ Add New Supplier</a>
</div>
<table>
    <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th>Actions</th></tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['supplier_id'] ?></td>
        <td><?= htmlspecialchars($row['supplier_name']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td>
            <a href="edit.php?id=<?= $row['supplier_id'] ?>" class="btn btn-warning">Edit</a>
            <a href="delete.php?id=<?= $row['supplier_id'] ?>" class="btn btn-danger" onclick="return confirmDelete()">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
