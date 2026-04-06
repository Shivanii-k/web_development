<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['order_id'])){
    die("Order ID missing");
}

$order_id = $_GET['order_id'];

// Fetch order items with product info
$items_query = "
    SELECT *
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = '$order_id'
";

$items = mysqli_query($conn, $items_query);

if(!$items){
    die("Query failed: " . mysqli_error($conn));
}

// Fetch order info
$order_info = mysqli_query($conn, "SELECT * FROM orders WHERE id='$order_id'");
$order = mysqli_fetch_assoc($order_info);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order #<?php echo $order_id; ?> Items - Martigo</title>
<link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

<h1>Order #<?php echo $order_id; ?> Details</h1>
<p><strong>Total Amount:</strong> ₹<?php echo $order['total_amount']; ?></p>
<p><strong>Payment Method:</strong> <?php echo strtoupper($order['payment_method']); ?></p>
<p><strong>Status:</strong> <?php echo $order['order_status']; ?></p>
<p><strong>Order Date:</strong> <?php echo $order['created_at']; ?></p>

<table>
<tr>
    <th>Product Name</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Subtotal</th>
</tr>

<?php while($item = mysqli_fetch_assoc($items)){ 
    $subtotal = $item['quantity'] * $item['price'];
?>
<tr>
    <td><?php echo $item['product_name']; ?></td>
    <td><?php echo $item['quantity']; ?></td>
    <td>₹<?php echo $item['price']; ?></td>
    <td>₹<?php echo $subtotal; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="orders.php">← Back to Orders</a>

</body>
</html>
