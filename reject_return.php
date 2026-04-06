<?php
$conn = new mysqli("localhost","root","","Martigo");

$order_id = $_GET['order_id'];

$conn->query("UPDATE orders 
SET return_status='Rejected' 
WHERE id='$order_id'");

header("Location: admin/admin_orders.php");
?>