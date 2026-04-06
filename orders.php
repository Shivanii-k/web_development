<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

// ✅ ORDER STATUS UPDATE
if(isset($_POST['update_status'])){
    $order_id = intval($_POST['order_id']);
    $status = $_POST['order_status'];
    $location = $_POST['location'];

    mysqli_query($conn,"UPDATE orders 
    SET order_status='$status', location='$location' 
    WHERE id='$order_id'");

    header("Location: orders.php");
    exit;
}

// ✅ APPROVE RETURN + RESEND OTP
if(isset($_POST['approve_return']) || isset($_POST['resend_return_otp'])){
    $order_id = intval($_POST['order_id']);

    $otp = rand(100000,999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    mysqli_query($conn,"UPDATE orders 
        SET return_status='Approved', return_otp='$otp', return_otp_expiry='$expiry' 
        WHERE id='$order_id'");

    // Fetch user phone
    $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT phone FROM orders WHERE id='$order_id'"));
    $phone = preg_replace('/\D/', '', $data['phone']);
    $msg = "Martigo Return OTP: $otp";

    $wa = "https://wa.me/91$phone?text=" . urlencode($msg);

    header("Location: $wa");
    exit;
}

// ❌ REJECT RETURN
if(isset($_POST['reject_return'])){
    $order_id = intval($_POST['order_id']);

    mysqli_query($conn,"UPDATE orders 
    SET return_status='Rejected' 
    WHERE id='$order_id'");

    header("Location: orders.php");
    exit;
}

// 💰 REFUND DONE
if(isset($_POST['refund_done'])){
    $order_id = intval($_POST['order_id']);

    mysqli_query($conn,"UPDATE orders 
    SET refund_status='Completed' 
    WHERE id='$order_id'");

    header("Location: orders.php");
    exit;
}

// 📦 UPDATE RETURN STATUS (Tracking)
if(isset($_POST['update_return'])){
    $order_id = intval($_POST['order_id']);
    $return_status = $_POST['return_status'];

    mysqli_query($conn,"UPDATE orders 
    SET return_status='$return_status' 
    WHERE id='$order_id'");

    header("Location: orders.php");
    exit;
}

// FETCH ORDERS
$orders = mysqli_query($conn,"SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Orders</title>

<style>
body{margin:0;font-family:'Segoe UI';background:#f1f8f4;}
.navbar{height:65px;background:#2e7d32;color:#fff;display:flex;justify-content:space-between;align-items:center;padding:0 30px;}
.wrapper{display:flex;}
.sidebar{width:230px;background:#1b5e20;padding-top:20px;}
.sidebar a{display:block;padding:14px 20px;color:#fff;text-decoration:none;}
.sidebar a:hover{background:#2e7d32;}
.main{flex:1;padding:30px;overflow-x:auto;}
table{width:1200px;background:#fff;border-collapse:collapse;}
th,td{padding:10px;text-align:center;border-bottom:1px solid #eee;}
th{background:#2e7d32;color:#fff;}
button{padding:5px 10px;border:none;border-radius:5px;color:#fff;cursor:pointer;}
.view-btn{background:#25D366;color:#fff;padding:5px 10px;text-decoration:none;border-radius:5px;}
</style>

</head>
<body>

<div class="navbar">
<h3>🌿 Martigo Admin</h3>
<div>Welcome <?php echo $admin_name; ?></div>
</div>

<div class="wrapper">

<div class="sidebar">
<a href="dashboard.php">Dashboard</a>
<a href="categories.php">Categories</a>
<a href="brands.php">Brands</a>
<a href="products.php">Products</a>
<a href="contact_messages.php">Messages</a>
<a href="admin_feedback.php">Customer Feedback</a>
<a href="orders.php">Orders</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<h2>Manage Orders</h2>

<table>
<tr>
<th>ID</th>
<th>User</th>
<th>Phone</th>
<th>Total</th>
<th>Payment</th>
<th>Order Action</th>
<th>Status</th>
<th>Location</th>
<th>Return</th>
<th>Return Action</th>
<th>Tracking</th>
<th>Refund</th>
<th>Date</th>
<th>WhatsApp</th>
</tr>

<?php while($order = mysqli_fetch_assoc($orders)){ ?>
<tr>

<td><?php echo $order['id']; ?></td>
<td><?php echo $order['user_id']; ?></td>
<td><?php echo $order['phone']; ?></td>
<td>₹<?php echo $order['total_amount']; ?></td>
<td><?php echo $order['payment_method']; ?></td>

<td>
<form method="post">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">

<select name="order_status">
<option <?php if($order['order_status']=="Pending") echo "selected"; ?>>Pending</option>
<option <?php if($order['order_status']=="Shipped") echo "selected"; ?>>Shipped</option>
<option <?php if($order['order_status']=="Completed") echo "selected"; ?>>Completed</option>
<option <?php if($order['order_status']=="Cancelled") echo "selected"; ?>>Cancelled</option>
</select>

<button name="update_status" style="background:#ff9800;">Update</button>
</form>
</td>

<td><?php echo $order['order_status']; ?></td>

<td><?php echo $order['location']; ?></td>


<td><?php echo $order['return_status']; ?></td>

<td>
<?php if($order['return_status']=="Requested"){ ?>
<form method="post">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<button name="approve_return" style="background:green;">Approve</button>
<button name="reject_return" style="background:red;">Reject</button>
</form>
<?php } elseif($order['return_status']=="Approved"){ ?>
<form method="post">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<button name="resend_return_otp" style="background:#4caf50;">Resend OTP</button>
</form>
<?php } else { echo "-"; } ?>
</td>

<td>
<form method="post">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<select name="return_status">
<option>Requested</option>
<option>Approved</option>
<option>Picked</option>
<option>Returned</option>
</select>
<button name="update_return" style="background:#2196f3;">Update</button>
</form>
</td>

<td>
<?php echo $order['refund_status'] ?? "Pending"; ?>
<?php if($order['return_status']=="Returned"){ ?>
<form method="post">
<input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
<button name="refund_done" style="background:#4caf50;">Done</button>
</form>
<?php } ?>
</td>

<td><?php echo $order['created_at']; ?></td>

<td>
<a href="https://wa.me/91<?php echo preg_replace('/\D/','',$order['phone']); ?>?text=Your order #<?php echo $order['id']; ?> update"
target="_blank" class="view-btn">
WhatsApp
</a>
</td>

</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>