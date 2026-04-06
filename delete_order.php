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

$query = "DELETE FROM orders WHERE id='$order_id' AND user_id='$user_id'";
mysqli_query($conn,$query);

header("Location: my_orders.php");

}
?>