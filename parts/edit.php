<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$part = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM parts WHERE part_id = $id"));

if (!$part) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['part_name']);
    $brand    = mysqli_real_escape_string($conn, $_POST['brand']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price    = (float) $_POST['price'];
    $qty      = (int)   $_POST['quantity'];

    if (mysqli_query($conn, "UPDATE parts SET part_name='$name', brand='$brand', category='$category', price=$price, quantity=$qty WHERE part_id=$id")) {
        header("Location: index.php");
        exit;
    }
    $error = mysqli_error($conn);
}

require_once '../includes/header.php';
?>
<h2>Edit Part</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Part Name</label><input type="text" name="part_name" value="<?= htmlspecialchars($part['part_name']) ?>" required></div>
        <div class="form-group"><label>Brand</label><input type="text" name="brand" value="<?= htmlspecialchars($part['brand']) ?>"></div>
        <div class="form-group"><label>Category</label><input type="text" name="category" value="<?= htmlspecialchars($part['category']) ?>"></div>
        <div class="form-group"><label>Price</label><input type="number" step="0.01" name="price" value="<?= $part['price'] ?>" min="0"></div>
        <div class="form-group"><label>Quantity</label><input type="number" name="quantity" value="<?= $part['quantity'] ?>" min="0"></div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Part</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
