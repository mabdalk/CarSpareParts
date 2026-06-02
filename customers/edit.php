<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customers WHERE customer_id = $id"));

if (!$customer) {
    header("Location: index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    if (mysqli_query($conn, "UPDATE customers SET customer_name='$name', phone='$phone', email='$email', address='$address' WHERE customer_id=$id")) {
        header("Location: index.php");
        exit;
    }
    $error = mysqli_error($conn);
}

require_once '../includes/header.php';
?>
<h2>Edit Customer</h2>
<div class="form-card">
    <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group"><label>Customer Name</label><input type="text" name="customer_name" value="<?= htmlspecialchars($customer['customer_name']) ?>" required></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($customer['phone']) ?>"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($customer['email']) ?>"></div>
        <div class="form-group"><label>Address</label><textarea name="address" rows="3"><?= htmlspecialchars($customer['address']) ?></textarea></div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Customer</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<?php require_once '../includes/footer.php'; ?>
