<?php
$conn = new mysqli("localhost","root","","Martigo");

$order_id = $_GET['order_id'];

$otp = rand(100000,999999);

$conn->query("UPDATE orders 
SET return_status='Approved', return_otp='$otp' 
WHERE id='$order_id'");

echo "<script>alert('OTP: $otp'); window.location='admin/admin_orders.php';</script>";
?>