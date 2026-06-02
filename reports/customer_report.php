<?php
require_once '../config.php';
require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $base_url ?>/assets/css/reports.css">

<button class="print-button no-print" onclick="window.print()">Print Report</button>

<div class="report-header">
    <h1>Customer Report</h1>
    <p>Car Spare Parts Inventory Management System</p>
    <p>Customer Orders and Purchase History</p>
</div>

<div class="report-info no-print">
    <div>
        <strong>Generated:</strong>
        <span><?= date('F d, Y H:i:s') ?></span>
    </div>
    <div>
        <strong>Report Type:</strong>
        <span>Customer Analysis</span>
    </div>
    <div>
        <strong>Period:</strong>
        <span>All Time</span>
    </div>
</div>

<?php
$customers = mysqli_query($conn, "SELECT c.customer_id, c.customer_name, c.phone, c.email, c.address, COUNT(o.order_id) AS total_orders, COALESCE(SUM(od.quantity * p.price), 0) AS total_spent FROM customers c LEFT JOIN orders o ON c.customer_id = o.customer_id LEFT JOIN order_details od ON o.order_id = od.order_id LEFT JOIN parts p ON od.part_id = p.part_id GROUP BY c.customer_id ORDER BY total_spent DESC");

$total_customers = 0;
$total_revenue = 0;
$customers_data = [];

while ($row = mysqli_fetch_assoc($customers)) {
    $total_customers++;
    $total_revenue += $row['total_spent'];
    $customers_data[] = $row;
}
?>

<div class="summary-box no-print">
    <h3>Customer Summary</h3>
    <div class="summary-item">
        <strong>Total Customers:</strong>
        <span><?= $total_customers ?></span>
    </div>
    <div class="summary-item">
        <strong>Total Orders:</strong>
        <span><?= array_sum(array_column($customers_data, 'total_orders')) ?></span>
    </div>
    <div class="summary-item">
        <strong>Total Revenue:</strong>
        <span>Rs. <?= number_format($total_revenue, 2) ?></span>
    </div>
    <div class="summary-item">
        <strong>Average Customer Value:</strong>
        <span>Rs. <?= $total_customers > 0 ? number_format($total_revenue / $total_customers, 2) : '0.00' ?></span>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Customer ID</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Total Orders</th>
            <th>Total Spent</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($total_customers > 0): ?>
            <?php foreach ($customers_data as $row): ?>
            <tr>
                <td><?= $row['customer_id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['phone']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= $row['total_orders'] ?></td>
                <td>Rs. <?= number_format($row['total_spent'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4" style="text-align:right;">TOTAL:</td>
                <td><?= array_sum(array_column($customers_data, 'total_orders')) ?></td>
                <td>Rs. <?= number_format($total_revenue, 2) ?></td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center; padding:20px;">No customers found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<h3 style="margin-top:30px; margin-bottom:15px;">Detailed Order History by Customer</h3>

<?php
$customers = mysqli_query($conn, "SELECT customer_id, customer_name FROM customers ORDER BY customer_name");

while ($customer = mysqli_fetch_assoc($customers)) {
    $orders = mysqli_query($conn, "SELECT o.order_id, o.order_date, COUNT(od.order_detail_id) AS items, SUM(od.quantity * p.price) AS total FROM orders o LEFT JOIN order_details od ON o.order_id = od.order_id LEFT JOIN parts p ON od.part_id = p.part_id WHERE o.customer_id = " . $customer['customer_id'] . " GROUP BY o.order_id ORDER BY o.order_date DESC");
    
    if (mysqli_num_rows($orders) > 0) {
        echo "<h4 style='margin-top:20px; margin-bottom:10px; color:#1a1a2e;'>" . htmlspecialchars($customer['customer_name']) . "</h4>";
        echo "<table>";
        echo "<thead><tr><th>Order ID</th><th>Date</th><th>Items</th><th>Total</th></tr></thead>";
        echo "<tbody>";
        
        $customer_total = 0;
        while ($order = mysqli_fetch_assoc($orders)) {
            $customer_total += $order['total'];
            echo "<tr>";
            echo "<td>#" . $order['order_id'] . "</td>";
            echo "<td>" . date('M d, Y', strtotime($order['order_date'])) . "</td>";
            echo "<td>" . $order['items'] . "</td>";
            echo "<td>Rs. " . number_format($order['total'], 2) . "</td>";
            echo "</tr>";
        }
        
        echo "<tr class='total-row'>";
        echo "<td colspan='3' style='text-align:right;'>Customer Total:</td>";
        echo "<td>Rs. " . number_format($customer_total, 2) . "</td>";
        echo "</tr>";
        echo "</tbody></table>";
    }
}
?>

<div class="report-footer">
    <p>This report was automatically generated by Car Spare Parts Inventory Management System</p>
    <p>For more information, contact your system administrator</p>
</div>

<?php require_once '../includes/footer.php'; ?>
