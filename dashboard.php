<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? "Admin";
?>

<!DOCTYPE html>
<html>
<head>
<title>Martigo Admin Dashboard</title>
<style>

body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:#f1f8f4;
}

/* Navbar */
.navbar{
    height:65px;
    background:#2e7d32;
    color:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 30px;
    font-weight:500;
}

/* Layout */
.wrapper{
    display:flex;
}

/* Sidebar */
.sidebar{
    width:230px;
    background:#1b5e20;
    min-height:calc(100vh - 65px);
    padding-top:20px;
}

.sidebar a{
    display:block;
    padding:14px 20px;
    color:#fff;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:#2e7d32;
    padding-left:28px;
}

/* Main Content */
.main{
    flex:1;
    padding:40px;
}

.main h2{
    margin-bottom:30px;
    color:#2e7d32;
}

/* Cards */
.cards{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap:25px;
}

.card{
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    border-left:6px solid #2e7d32;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
    box-shadow:0 12px 25px rgba(0,0,0,0.08);
}

.card h3{
    margin:0;
    color:#2e7d32;
}

.card p{
    margin-top:10px;
    color:#555;
    font-size:14px;
}

/* Logout button */
.logout{
    background:#c62828 !important;
}

.logout:hover{
    background:#b71c1c !important;
}

</style>
</head>
<body>

<div class="navbar">
    <h2>🌿 Martigo Admin</h2>
    <div>Welcome <?php echo $admin_name; ?> 👋</div>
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
        <a href="logout.php" class="logout">Logout</a>
    </div>

    <div class="main">
        <h2>Dashboard Overview</h2>

        <div class="cards">

            <div class="card">
                <h3>Categories</h3>
                <p>Manage all product categories</p>
            </div>

            <div class="card">
                <h3>Brands</h3>
                <p>Manage product brands</p>
            </div>

            <div class="card">
                <h3>Products</h3>
                <p>Manage all products</p>
            </div>

            <div class="card">
                <h3>Messages</h3>
                <p>View customer messages</p>
            </div>

            <div class="card">
                <h3>Customer Feedback</h3>
                <p>View Customer Feedback</p>
            </div>

            <div class="card">
                <h3>Orders</h3>
                <p>View customer orders</p>
            </div>
            
        </div>

    </div>

</div>

</body>
</html>
