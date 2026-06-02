<?php
require_once '../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $part_id = (int) $_POST['part_id'];
    $qty = (int) $_POST['quantity'];

    if ($qty > 0) {
        mysqli_query($conn, "INSERT INTO inventory (part_id, stock_in, stock_out) VALUES ($part_id, 0, $qty)");
        mysqli_query($conn, "UPDATE parts SET quantity = quantity - $qty WHERE part_id = $part_id");
        header("Location: index.php");
        exit;
    }
    $error = "Quantity must be greater than 0";
}

$parts = mysqli_query($conn, "SELECT * FROM parts ORDER BY part_name");
require_once '../includes/header.php';
?>
<h2>Record Stock Out</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Part</label>
            <select name="part_id" required>
                <option value="">-- Select Part --</option>
                <?php while ($p = mysqli_fetch_assoc($parts)): ?>
                <option value="<?= $p['part_id'] ?>"><?= htmlspecialchars($p['part_name']) ?> (Current: <?= $p['quantity'] ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group"><label>Quantity Removed</label><input type="number" name="quantity" min="1" required></div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Record Stock Out</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
