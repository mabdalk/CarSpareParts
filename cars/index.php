<?php
require_once '../config.php';
require_once '../includes/header.php';
$result = mysqli_query($conn, "SELECT * FROM cars ORDER BY car_id DESC");
?>
<h2>Cars</h2>
<div class="action-bar">
    <a href="add.php" class="btn btn-primary">+ Add New Car</a>
</div>
<table>
    <tr><th>ID</th><th>Car Name</th><th>Model</th><th>Company</th><th>Actions</th></tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= $row['car_id'] ?></td>
        <td><?= htmlspecialchars($row['car_name']) ?></td>
        <td><?= htmlspecialchars($row['model_number']) ?></td>
        <td><?= htmlspecialchars($row['company']) ?></td>
        <td>
            <a href="assign_parts.php?id=<?= $row['car_id'] ?>" class="btn btn-info">Assign Parts</a>
            <a href="edit.php?id=<?= $row['car_id'] ?>" class="btn btn-warning">Edit</a>
            <a href="delete.php?id=<?= $row['car_id'] ?>" class="btn btn-danger" onclick="return confirmDelete()">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php require_once '../includes/footer.php'; ?>
