<?php
include("config/db.php");

$order_id = $_POST['order_id'];
$lat = $_POST['lat'];
$lon = $_POST['lon'];

mysqli_query($conn,"UPDATE orders 
SET delivery_lat='$lat', delivery_lon='$lon' 
WHERE id='$order_id'");

echo "updated";
?>