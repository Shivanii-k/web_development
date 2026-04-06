<?php 
session_start();
include_once('header.php'); 
?>

<?php
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "SELECT *, 
IFNULL(return_status,'None') as return_status,
IFNULL(refund_status,'Pending') as refund_status 
FROM orders 
WHERE user_id='$user_id' 
ORDER BY created_at DESC";

$result = mysqli_query($conn,$query);

if(!$result){
    die("Query Failed : ".mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>

body{
font-family:'Poppins',sans-serif;
background:#f4f6f9;
margin:0;
}

.container{
width:85%;
margin:40px auto;
}

h2{
margin-bottom:30px;
color:#2e7d32;
}

/* CARD */
.order-card{
background:white;
padding:25px;
margin-bottom:25px;
border-radius:16px;
box-shadow:0 6px 25px rgba(0,0,0,0.08);
display:flex;
justify-content:space-between;
align-items:center;
transition:0.3s;
}

.order-card:hover{
transform:translateY(-4px);
}

/* LEFT */
.order-left{
display:flex;
align-items:center;
gap:25px;
}

/* IMAGES */
.order-icon{
display:flex;
gap:12px;
flex-wrap:wrap;
max-width:420px;
}

.order-icon img{
width:90px;
height:90px;
border-radius:12px;
object-fit:cover;
border:1px solid #eee;
padding:5px;
background:#fff;
cursor:pointer;
}

/* INFO */
.order-info{
line-height:26px;
font-size:15px;
}

/* STATUS */
.status{
display:inline-block;
padding:7px 16px;
border-radius:25px;
font-size:13px;
margin-top:10px;
color:white;
font-weight:500;
}

.Pending{ background:#f9a825; }
.Completed{ background:#2e7d32; }
.Cancelled{ background:#d32f2f; }
.Shipped{ background:#1976d2; }

/* BUTTONS */
.view-btn{
background:#2e7d32;
color:white;
padding:10px 18px;
border-radius:8px;
text-decoration:none;
font-size:14px;
transition:0.3s;
margin-left:10px;
display:inline-block;
}

.view-btn:hover{
background:#1b5e20;
}

.empty{
text-align:center;
padding:40px;
color:gray;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.85);
}

.modal-content {
    display: block;
    margin: auto;
    margin-top: 10%;
    max-width: 35%;
    max-height: 80%;
    border-radius: 12px;
}

.close {
    position: absolute;
    top: 20px;
    right: 40px;
    color: #fff;
    font-size: 40px;
    cursor: pointer;
}

</style>

</head>

<body>

<div class="container">

<h2><i class="fa fa-box"></i> My Orders</h2>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<?php
$order_id = intval($row['id']);

$prod_query = "SELECT product_name, product_image 
               FROM order_items 
               WHERE order_id='$order_id'";

$prod_result = mysqli_query($conn, $prod_query);
?>

<div class="order-card">

<div class="order-left">

<!-- IMAGES -->
<div class="order-icon">

<?php if($prod_result && mysqli_num_rows($prod_result) > 0){ ?>
    <?php while($prod = mysqli_fetch_assoc($prod_result)) { ?>

        <?php 
        $imgPath = $prod['product_image'];

        if(!empty($imgPath)){
        ?>
            <img src="<?php echo $imgPath; ?>" 
                 onclick="openImage(this.src)">
        <?php } else { ?>
            <img src="../image/default.png" onclick="openImage(this.src)">
        <?php } ?>

    <?php } ?>
<?php } ?>

</div>

<!-- INFO -->
<div class="order-info">

<b>Order ID :</b> #<?php echo $row['id']; ?><br>
<b>Total :</b> ₹<?php echo $row['total_amount']; ?><br>
<b>Payment :</b> <?php echo strtoupper($row['payment_method']); ?><br>
<b>Date :</b> <?php echo date("d M Y", strtotime($row['created_at'])); ?><br>

<b>Return :</b> <?php echo $row['return_status']; ?><br>
<b>Refund :</b> <?php echo $row['refund_status']; ?><br>

<div style="margin-top:10px;background:#eee;border-radius:10px;height:8px;width:180px;">
<div style="
height:8px;
background:#4caf50;
width:<?php 
if($row['return_status']=="Requested") echo "25%";
elseif($row['return_status']=="Approved") echo "50%";
elseif($row['return_status']=="Picked") echo "75%";
elseif($row['return_status']=="Returned") echo "100%";
else echo "0%";
?>;">
</div>
</div>

<span class="status <?php echo $row['order_status']; ?>">
<?php echo $row['order_status']; ?>
</span>

</div>
</div>

<!-- ACTIONS -->
<div>

<a class="view-btn" href="order_details.php?order_id=<?php echo $row['id']; ?>">
<i class="fa fa-truck"></i> Track
</a>

<?php if($row['order_status'] == "Pending"){ ?>
<a class="view-btn" style="background:#d32f2f;"
href="cancel_order.php?order_id=<?php echo $row['id']; ?>">
Cancel
</a>
<?php } ?>

<?php if($row['order_status'] == "Cancelled" || $row['order_status'] == "Completed"){ ?>
<a class="view-btn" style="background:#555;"
href="delete_order.php?order_id=<?php echo $row['id']; ?>">
Delete
</a>
<?php } ?>

<!-- 🔥 RETURN BUTTON FIX -->
<?php if($row['order_status'] == "Completed"){ ?>

    <?php if($row['return_status'] == "None"){ ?>
        <a class="view-btn" style="background:#ff5722;"
        href="return_order.php?order_id=<?php echo $row['id']; ?>">
        Return
        </a>
    <?php } ?>

    <?php if($row['return_status'] == "Approved"){ ?>
        <a class="view-btn" style="background:#2196f3;"
        href="verify_return.php?order_id=<?php echo $row['id']; ?>">
        Verify OTP
        </a>
    <?php } ?>

    <a class="view-btn" style="background:#ff9800;"
    href="feedback.php?order_id=<?php echo $row['id']; ?>">
    Feedback
    </a>

<?php } ?>

</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="empty">
<i class="fa fa-box-open" style="font-size:50px;"></i>
<h3>No Orders Yet</h3>
<p>You haven't placed any order.</p>
</div>

<?php } ?>

</div>

<!-- MODAL -->
<div id="imgModal" class="modal" onclick="closeImage()">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImg">
</div>

<script>
function openImage(src){
    document.getElementById("imgModal").style.display = "block";
    document.getElementById("modalImg").src = src;
}

// 🔥 CLICK OUTSIDE CLOSE
function closeImage(){
    document.getElementById("imgModal").style.display = "none";
}
</script>

</body>
</html>

<?php include_once('footer.php'); ?>