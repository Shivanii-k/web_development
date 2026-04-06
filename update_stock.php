<?php
include_once('db.php');

$id = $_POST['id'];
$qty = $_POST['qty'];

$query = "UPDATE products SET stock = stock - $qty WHERE id = $id AND stock >= $qty";
mysqli_query($conn, $query);

echo "success";
?>