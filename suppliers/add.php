<?php
require_once '../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, $_POST['supplier_name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if (mysqli_query($conn, "INSERT INTO suppliers (supplier_name, phone, email, address) VALUES ('$name','$phone','$email','$address')")) {
        header("Location: index.php");
        exit;
    }
    $error = mysqli_error($conn);
}
require_once '../includes/header.php';
?>
<h2>Add New Supplier</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Supplier Name</label><input type="text" name="supplier_name" required></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email"></div>
        <div class="form-group"><label>Address</label><textarea name="address" rows="3"></textarea></div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Supplier</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
