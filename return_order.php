<?php
include("config/db.php");

$order_id = $_GET['order_id'];

mysqli_query($conn,"UPDATE orders 
SET return_status='Requested' 
WHERE id='$order_id'");

echo "<script>alert('Return Request Sent'); window.location='my_orders.php';</script>";
?>