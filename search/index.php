<?php
require_once '../config.php';
require_once '../includes/header.php';

$results = [];
$searched = false;

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $searched = true;
    $q = mysqli_real_escape_string($conn, trim($_GET['query']));

    $sql = "SELECT p.part_id, p.part_name, p.brand, p.category, p.price, p.quantity, c.car_name, c.model_number, c.company
            FROM car_parts cp
            JOIN cars c ON cp.car_id = c.car_id
            JOIN parts p ON cp.part_id = p.part_id
            WHERE c.car_name LIKE '%$q%' OR c.model_number LIKE '%$q%' OR c.company LIKE '%$q%'
            ORDER BY c.car_name, p.part_name";

    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
}
?>
<h2>Search Parts by Car</h2>
<div class="form-card">
    <form method="GET">
        <div class="form-group">
            <label>Enter car name, model number or company</label>
            <input type="text" name="query" placeholder="e.g., Toyota, Corolla, XLI-2023" value="<?= htmlspecialchars($_GET['query'] ?? '') ?>" style="width:100%">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>
</div>

<?php if ($searched): ?>
    <p style="margin-top:20px;"><strong><?= count($results) ?> result(s) found.</strong></p>
    <?php if (!empty($results)): ?>
    <table>
        <tr><th>Car</th><th>Model</th><th>Company</th><th>Part Name</th><th>Brand</th><th>Category</th><th>Price</th><th>Stock</th></tr>
        <?php foreach ($results as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['car_name']) ?></td>
            <td><?= htmlspecialchars($row['model_number']) ?></td>
            <td><?= htmlspecialchars($row['company']) ?></td>
            <td><?= htmlspecialchars($row['part_name']) ?></td>
            <td><?= htmlspecialchars($row['brand']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td>Rs. <?= number_format($row['price'], 2) ?></td>
            <td>
                <?php if ($row['quantity'] > 0): ?>
                    <span class="badge badge-success"><?= $row['quantity'] ?></span>
                <?php else: ?>
                    <span class="badge badge-danger">Out of Stock</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p style="margin-top:20px; color:#666;">No compatible parts found for that car.</p>
    <?php endif; ?>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
