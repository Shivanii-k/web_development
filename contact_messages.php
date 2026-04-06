<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";

$result = mysqli_query($conn,"SELECT * FROM messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Messages - Admin</title>
<style>
body{margin:0;font-family:'Segoe UI';background:#f1f8f4;}
.navbar{height:65px;background:#2e7d32;color:#fff;display:flex;justify-content:space-between;align-items:center;padding:0 30px;}
.wrapper{display:flex;}
.sidebar{width:230px;background:#1b5e20;min-height:calc(100vh - 65px);padding-top:20px;}
.sidebar a{display:block;padding:14px 20px;color:#fff;text-decoration:none;}
.sidebar a:hover{background:#2e7d32;}
.main{flex:1;padding:40px;}
h2{color:#2e7d32;}
table{width:100%;background:#fff;border-collapse:collapse;border-radius:10px;overflow:hidden;box-shadow:0 5px 15px rgba(0,0,0,0.05);}
th{background:#2e7d32;color:#fff;padding:12px;}
td{padding:10px;text-align:left;border-bottom:1px solid #eee;}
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
<h2>Contact Messages</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['subject']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>
<?php } ?>

</table>
</div>
</div>
</body>
</html>