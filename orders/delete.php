<?php
require_once '../config.php';
$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM orders WHERE order_id = $id");
header("Location: index.php");
exit;
?>
