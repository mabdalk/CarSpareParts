<?php
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_id = (int) $_POST['customer_id'];
    $order_date  = date('Y-m-d H:i:s');
    mysqli_query($conn, "INSERT INTO orders (order_date, customer_id) VALUES ('$order_date',$customer_id)");
    $order_id = mysqli_insert_id($conn);

    $part_ids   = $_POST['part_id'];
    $quantities = $_POST['quantity'];
    for ($i = 0; $i < count($part_ids); $i++) {
        $pid = (int) $part_ids[$i];
        $qty = (int) $quantities[$i];
        if ($pid > 0 && $qty > 0) {
            mysqli_query($conn, "INSERT INTO order_details (order_id, part_id, quantity) VALUES ($order_id,$pid,$qty)");
            mysqli_query($conn, "UPDATE parts SET quantity = quantity - $qty WHERE part_id=$pid");
            mysqli_query($conn, "INSERT INTO inventory (part_id, stock_in, stock_out) VALUES ($pid, 0, $qty)");
        }
    }
    header("Location: index.php"); exit;
}

$customers = mysqli_query($conn, "SELECT * FROM customers");
$parts     = mysqli_query($conn, "SELECT * FROM parts WHERE quantity > 0");
require_once '../includes/header.php';
?>
<h2>Create New Order</h2>
<div class="form-card" style="max-width:800px">
    <form method="POST">
        <div class="form-group">
            <label>Customer</label>
            <select name="customer_id" required>
                <option value="">-- Select Customer --</option>
                <?php while ($c = mysqli_fetch_assoc($customers)): ?>
                <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['customer_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <h3>Order Items</h3>
        <table id="order-items">
            <tr><th>Part</th><th>Quantity</th><th></th></tr>
            <tr>
                <td>
                    <select name="part_id[]" class="part-select">
                        <?php while ($p = mysqli_fetch_assoc($parts)): ?>
                        <option value="<?= $p['part_id'] ?>"><?= htmlspecialchars($p['part_name']) ?> (Stock: <?= $p['quantity'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td><input type="number" name="quantity[]" min="1" value="1" style="width:80px"></td>
                <td><button type="button" class="btn btn-success" onclick="addRow()">+ Row</button></td>
            </tr>
        </table>

        <div class="form-actions" style="margin-top:20px">
            <button type="submit" class="btn btn-primary">Place Order</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
<script>
function addRow() {
    const table = document.getElementById('order-items');
    const newRow = table.rows[1].cloneNode(true);
    newRow.cells[2].innerHTML = '<button type="button" class="btn btn-danger" onclick="this.closest(\'tr\').remove()">Remove</button>';
    table.appendChild(newRow);
}
</script>
<?php require_once '../includes/footer.php'; ?>
