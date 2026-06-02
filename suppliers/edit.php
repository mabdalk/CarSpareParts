<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$supplier = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM suppliers WHERE supplier_id = $id"));

if (!$supplier) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, $_POST['supplier_name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if (mysqli_query($conn, "UPDATE suppliers SET supplier_name='$name', phone='$phone', email='$email', address='$address' WHERE supplier_id=$id")) {
        header("Location: index.php");
        exit;
    }
    $error = mysqli_error($conn);
}

require_once '../includes/header.php';
?>
<h2>Edit Supplier</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Supplier Name</label><input type="text" name="supplier_name" value="<?= htmlspecialchars($supplier['supplier_name']) ?>" required></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($supplier['phone']) ?>"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($supplier['email']) ?>"></div>
        <div class="form-group"><label>Address</label><textarea name="address" rows="3"><?= htmlspecialchars($supplier['address']) ?></textarea></div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Supplier</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
