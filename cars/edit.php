<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cars WHERE car_id = $id"));

if (!$car) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['car_name']);
    $model = mysqli_real_escape_string($conn, $_POST['model_number']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);

    if (mysqli_query($conn, "UPDATE cars SET car_name='$name', model_number='$model', company='$company' WHERE car_id=$id")) {
        header("Location: index.php");
        exit;
    }
    $error = mysqli_error($conn);
}

require_once '../includes/header.php';
?>
<h2>Edit Car</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Car Name</label><input type="text" name="car_name" value="<?= htmlspecialchars($car['car_name']) ?>" required></div>
        <div class="form-group"><label>Model Number</label><input type="text" name="model_number" value="<?= htmlspecialchars($car['model_number']) ?>"></div>
        <div class="form-group"><label>Company</label><input type="text" name="company" value="<?= htmlspecialchars($car['company']) ?>"></div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Car</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
