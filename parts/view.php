<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$part = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM parts WHERE part_id = $id"));

if (!$part) {
    header("Location: index.php");
    exit;
}

$suppliers = mysqli_query($conn, "SELECT s.* FROM suppliers s JOIN part_details pd ON s.supplier_id = pd.supplier_id WHERE pd.part_id = $id");
$cars = mysqli_query($conn, "SELECT c.* FROM cars c JOIN car_parts cp ON c.car_id = cp.car_id WHERE cp.part_id = $id");

require_once '../includes/header.php';
?>
<h2>Part Details</h2>
<div class="form-card">
    <table style="width:100%; border:none;">
        <tr><td><strong>Part ID:</strong></td><td><?= $part['part_id'] ?></td></tr>
        <tr><td><strong>Part Name:</strong></td><td><?= htmlspecialchars($part['part_name']) ?></td></tr>
        <tr><td><strong>Brand:</strong></td><td><?= htmlspecialchars($part['brand']) ?></td></tr>
        <tr><td><strong>Category:</strong></td><td><?= htmlspecialchars($part['category']) ?></td></tr>
        <tr><td><strong>Price:</strong></td><td>Rs. <?= number_format($part['price'], 2) ?></td></tr>
        <tr><td><strong>Current Stock:</strong></td><td><?= $part['quantity'] ?></td></tr>
    </table>

    <h3 style="margin-top:20px">Suppliers</h3>
    <table>
        <tr><th>Supplier Name</th><th>Phone</th><th>Email</th></tr>
        <?php if (mysqli_num_rows($suppliers) > 0): ?>
            <?php while ($s = mysqli_fetch_assoc($suppliers)): ?>
            <tr>
                <td><?= htmlspecialchars($s['supplier_name']) ?></td>
                <td><?= htmlspecialchars($s['phone']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No suppliers assigned</td></tr>
        <?php endif; ?>
    </table>

    <h3 style="margin-top:20px">Compatible Cars</h3>
    <table>
        <tr><th>Car Name</th><th>Model</th><th>Company</th></tr>
        <?php if (mysqli_num_rows($cars) > 0): ?>
            <?php while ($c = mysqli_fetch_assoc($cars)): ?>
            <tr>
                <td><?= htmlspecialchars($c['car_name']) ?></td>
                <td><?= htmlspecialchars($c['model_number']) ?></td>
                <td><?= htmlspecialchars($c['company']) ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No compatible cars</td></tr>
        <?php endif; ?>
    </table>

    <div class="form-actions" style="margin-top:20px">
        <a href="edit.php?id=<?= $id ?>" class="btn btn-warning">Edit</a>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
