<?php
include("config/db.php");

$order_id = $_GET['order_id'];

$res = mysqli_query($conn,"SELECT delivery_lat, delivery_lon FROM orders WHERE id='$order_id'");
$row = mysqli_fetch_assoc($res);

echo json_encode([
    "lat"=>$row['delivery_lat'],
    "lon"=>$row['delivery_lon']
]);
?>