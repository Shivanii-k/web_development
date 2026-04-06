<?php
session_start();
include("config/db.php");

if(!isset($_GET['order_id'])){
    die("Order not found");
}

$order_id = $_GET['order_id'];

// Fetch order
$query = "SELECT * FROM orders WHERE id='$order_id'";
$result = mysqli_query($conn,$query);
$order = mysqli_fetch_assoc($result);

if(!$order){
    die("Order not found");
}

$status = $order['order_status'];

// Fetch products for this order
$prod_query = "SELECT * FROM order_items WHERE order_id='$order_id'";
$prod_result = mysqli_query($conn, $prod_query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Tracking</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:40px;
}

.container{
    background:white;
    padding:30px;
    border-radius:10px;
    width:600px;
    margin:auto;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h2{
    color:#2e7d32;
}

.track{
    display:flex;
    justify-content:space-between;
    margin-top:40px;
    position:relative;
}

.track::before{
    content:'';
    position:absolute;
    top:20px;
    left:0;
    width:100%;
    height:4px;
    background:#ddd;
    z-index:0;
}

.step{
    text-align:center;
    position:relative;
    z-index:1;
}

.circle{
    width:40px;
    height:40px;
    border-radius:50%;
    background:#ddd;
    line-height:40px;
    color:white;
    margin:auto;
}

.active{
    background:#2e7d32;
}

.label{
    margin-top:8px;
    font-size:14px;
}

.cancel{
    background:#d32f2f !important;
}

.products-list{
    margin-top:30px;
}

.product-item{
    display:flex;
    align-items:center;
    gap:10px;
    margin-bottom:10px;
}

.product-item img{
    width:50px;
    height:50px;
    object-fit:cover;
    border-radius:5px;
}

.product-name{
    font-size:14px;
}
</style>

</head>
<body>

<div class="container">

<h2>Order #<?php echo $order_id; ?> Tracking</h2>

<p><b>Total:</b> ₹<?php echo $order['total_amount']; ?></p>
<p><b>Payment:</b> <?php echo strtoupper($order['payment_method']); ?></p>
<p><b>Status:</b> <?php echo $order['order_status']; ?></p>


<?php
// Steps order
$steps = ['Placed', 'Shipped', 'Completed'];

// Map DB status to steps
$status_map = [
    'Pending'   => 'Placed',
    'Shipped'   => 'Shipped',
    'Completed' => 'Completed',
    'Cancelled' => 'Cancelled'
];

// Determine active steps
$active_steps = [];
if($status != 'Cancelled') {
    foreach($steps as $step) {
        $active_steps[] = $step;
        if($step == $status_map[$status]) break;
    }
}
?>
<div class="track">
    <?php foreach($steps as $index => $step_name){ ?>
    <div class="step">
        <div class="circle <?php 
            if($status == 'Cancelled') echo 'cancel';
            elseif(in_array($step_name, $active_steps)) echo 'active'; 
        ?>"></div>
        <div class="label"><?php echo $step_name; ?></div>
    </div>
    <?php } ?>
</div>


<?php if($status=="Cancelled"){ ?>
<h3 style="color:red;margin-top:30px;">❌ Order Cancelled</h3>
<?php } ?>

<p><b>Delivery Address:</b> 
<?php echo !empty($order['location']) ? $order['location'] : "Not Available"; ?>
</p>

<!-- Products Display Start -->
<div class="products-list">
    <h3>Products in this order:</h3>
    <?php while($prod = mysqli_fetch_assoc($prod_result)) { ?>
        <div class="product-item">
            <?php if(!empty($prod['product_image'])){ ?>
                
                <img src="<?php echo $prod['product_image']; ?>" 
     alt="<?php echo $prod['product_name']; ?>">
            <?php } else { ?>
                <i class="fa fa-box" style="font-size:30px;color:#2e7d32;"></i>
            <?php } ?>
            <div class="product-name"><?php echo $prod['product_name']; ?></div>
        </div>
    <?php } ?>
</div>
<!-- Products Display End -->

<br>
<a href="my_orders.php">← Back to Orders</a>

</div>

</body>
</html>