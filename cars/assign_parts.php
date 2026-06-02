<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE car_id = $id"));

if (!$car) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    mysqli_query($conn, "DELETE FROM car_parts WHERE car_id = $id");
    if (isset($_POST['part_id'])) {
        foreach ($_POST['part_id'] as $part_id) {
            $part_id = (int) $part_id;
            mysqli_query($conn, "INSERT INTO car_parts (car_id, part_id) VALUES ($id, $part_id)");
        }
    }
    header("Location: index.php");
    exit;
}

$all_parts = mysqli_query($conn, "SELECT * FROM parts ORDER BY part_name");
$assigned = mysqli_query($conn, "SELECT part_id FROM car_parts WHERE car_id = $id");
$assigned_ids = [];
while ($a = mysqli_fetch_assoc($assigned)) {
    $assigned_ids[] = $a['part_id'];
}

require_once '../includes/header.php';
?>
<h2>Assign Parts to <?= htmlspecialchars($car['car_name']) ?></h2>
<div class="form-card">
    <form method="POST">
        <div class="form-group">
            <label>Select Compatible Parts</label>
            <div style="border:1px solid #ddd; padding:10px; border-radius:4px; max-height:300px; overflow-y:auto;">
                <?php while ($p = mysqli_fetch_assoc($all_parts)): ?>
                <div style="margin-bottom:8px;">
                    <input type="checkbox" name="part_id[]" value="<?= $p['part_id'] ?>" <?= in_array($p['part_id'], $assigned_ids) ? 'checked' : '' ?>>
                    <label><?= htmlspecialchars($p['part_name']) ?> - Rs. <?= number_format($p['price'], 2) ?></label>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Assignments</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
