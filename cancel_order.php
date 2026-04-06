<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit;
}

if(isset($_GET['order_id'])){

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

$query = "UPDATE orders 
SET order_status='Cancelled' 
WHERE id='$order_id' AND user_id='$user_id'";

$result = mysqli_query($conn,$query);

if($result){
header("Location: my_orders.php");
}else{
echo "Error cancelling order";
}

}
?>