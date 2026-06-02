<?php
$base_url = '/CarSpareParts';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Spare Parts</title>
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="nav-brand">🔧 CarSpareParts</div>
    <ul class="nav-links">
        <li><a href="<?= $base_url ?>/index.php">Dashboard</a></li>
        <li><a href="<?= $base_url ?>/parts/index.php">Parts</a></li>
        <li><a href="<?= $base_url ?>/suppliers/index.php">Suppliers</a></li>
        <li><a href="<?= $base_url ?>/customers/index.php">Customers</a></li>
        <li><a href="<?= $base_url ?>/orders/index.php">Orders</a></li>
        <li><a href="<?= $base_url ?>/inventory/index.php">Inventory</a></li>
        <li><a href="<?= $base_url ?>/cars/index.php">Cars</a></li>
        <li><a href="<?= $base_url ?>/search/index.php">Search</a></li>
        <li><a href="<?= $base_url ?>/reports/index.php">Reports</a></li>
    </ul>
</nav>
<div class="container">
