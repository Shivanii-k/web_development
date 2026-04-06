<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

// Fetch all feedback from 'feedback' table
$result = mysqli_query($conn,"SELECT * FROM feedback ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Feedback - Admin</title>
<style>
/* General Styles */
body{margin:0;font-family:'Segoe UI';background:#f1f8f4;}
.navbar{height:65px;background:#2e7d32;color:#fff;display:flex;justify-content:space-between;align-items:center;padding:0 30px;box-shadow:0 2px 5px rgba(0,0,0,0.1);}
.wrapper{display:flex;}
.sidebar{width:230px;background:#1b5e20;min-height:calc(100vh - 65px);padding-top:20px;}
.sidebar a{display:block;padding:14px 20px;color:#fff;text-decoration:none;}
.sidebar a:hover{background:#2e7d32;}
.main{flex:1;padding:40px;}
h2{color:#2e7d32;margin-bottom:30px;}

/* Feedback Card Styles */
.feedback-card{
    background:white;
    padding:20px;
    margin-bottom:20px;
    border-radius:10px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}
.feedback-card b{color:#2e7d32;}
.media{margin-top:10px;}
img,video{max-width:200px;border-radius:8px;}
.rating{color:orange;font-size:18px;}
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
<h2>Customer Feedback</h2>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="feedback-card">
<b>User ID :</b> <?php echo $row['user_id']; ?><br>
<b>Order ID :</b> <?php echo $row['order_id']; ?><br>
<b>Rating :</b> 
<span class="rating">
<?php
for($i=1;$i<=5;$i++){
    echo ($i <= $row['rating']) ? "⭐" : "☆";
}
?>
</span><br>
<b>Message :</b><br>
<?php echo $row['message']; ?>

<?php if(!empty($row['media'])){ ?>
<div class="media">
<?php
$ext = pathinfo($row['media'], PATHINFO_EXTENSION);
if($ext == "mp4" || $ext == "webm"){
?>
<video controls>
<source src="../image/<?php echo $row['media']; ?>">
</video>
<?php } else { ?>
<img src="../image/<?php echo $row['media']; ?>">
<?php } ?>
</div>
<?php } ?>

<br><br>
<b>Date :</b> <?php echo $row['created_at']; ?>
</div>

<?php } ?>

<?php } else { ?>
<p>No feedback available.</p>
<?php } ?>

</div>
</div>
</body>
</html>