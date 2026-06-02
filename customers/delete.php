<?php
require_once '../config.php';
$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM customers WHERE customer_id = $id");
header("Location: index.php");
exit;
?>
