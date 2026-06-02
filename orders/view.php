<?php
require_once '../config.php';
$id = (int) $_GET['id'];
$order = mysqli_fetch_assoc(mysqli_query($conn, "SELECT o.*, c.customer_name FROM orders o JOIN customers c ON o.customer_id = c.customer_id WHERE o.order_id = $id"));

if (!$order) {
    header("Location: index.php");
    exit;
}

$details = mysqli_query($conn, "SELECT od.*, p.part_name, p.price FROM order_details od JOIN parts p ON od.part_id = p.part_id WHERE od.order_id = $id");

require_once '../includes/header.php';
?>
<h2>Order #<?= $id ?></h2>
<div class="form-card">
    <table style="width:100%; border:none;">
        <tr><td><strong>Order Date:</strong></td><td><?= $order['order_date'] ?></td></tr>
        <tr><td><strong>Customer:</strong></td><td><?= htmlspecialchars($order['customer_name']) ?></td></tr>
    </table>

    <h3 style="margin-top:20px">Order Items</h3>
    <table>
        <tr><th>Part Name</th><th>Quantity</th><th>Unit Price</th><th>Total</th></tr>
        <?php $total = 0; while ($d = mysqli_fetch_assoc($details)): $line_total = $d['quantity'] * $d['price']; $total += $line_total; ?>
        <tr>
            <td><?= htmlspecialchars($d['part_name']) ?></td>
            <td><?= $d['quantity'] ?></td>
            <td>Rs. <?= number_format($d['price'], 2) ?></td>
            <td>Rs. <?= number_format($line_total, 2) ?></td>
        </tr>
        <?php endwhile; ?>
        <tr style="font-weight:bold; background:#f0f0f0;">
            <td colspan="3" style="text-align:right;">Total:</td>
            <td>Rs. <?= number_format($total, 2) ?></td>
        </tr>
    </table>

    <div class="form-actions" style="margin-top:20px">
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
