<?php
session_start();
$conn = new mysqli("localhost","root","","Martigo");

$user_id = $_SESSION['user_id'] ?? 1;

// IMAGE UPLOAD
if(isset($_POST['upload_pic'])){
    $file = $_FILES['profile_pic']['name'];
    $tmp = $_FILES['profile_pic']['tmp_name'];

    if($file){
        $filename = time()."_".$file;
        move_uploaded_file($tmp,"image/".$filename);

        mysqli_query($conn,"UPDATE users SET profile_pic='$filename' WHERE id='$user_id'");
        header("Refresh:0");
    }
}

// UPDATE PROFILE
if(isset($_POST['update_profile'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn,"UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id='$user_id'");
    
    header("Refresh:0");
}

// USER DATA
$row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));
?>



<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>

body{
margin:0;
font-family:Arial;
background:#f5f5f5;
}

/* MAIN BOX */
.main-box{
width:95%;
max-width:600px;
margin:60px auto;
background:#fff;
border-radius:12px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
overflow:hidden;
}

/* HEADING */
.title{
text-align:center;
font-size:24px;
font-weight:bold;
padding:15px;
border-bottom:1px solid #eee;
}

/* PROFILE */
.profile{
display:flex;
align-items:center;
padding:15px;
border-bottom:1px solid #eee;
}

.profile img{
width:65px;
height:65px;
border-radius:50%;
margin-right:15px;
object-fit:cover;
}

.profile h3{
margin:0;
}

.profile p{
margin:2px 0 0;
font-size:13px;
color:#777;
}

/* UPLOAD */
.upload{
padding:15px;
border-bottom:1px solid #eee;
}

/* BUTTON */
.btn{
background:#2e7d32;
color:#fff;
border:none;
padding:8px 14px;
border-radius:6px;
cursor:pointer;
margin-top:10px;
}

/* ITEMS */
.item{
display:flex;
justify-content:space-between;
align-items:center;
padding:16px;
border-bottom:1px solid #eee;
text-decoration:none;
color:#333;
}

.item:last-child{
border:none;
}

.item:hover{
background:#fafafa;
}

/* WHATSAPP */
.whatsapp{
background:#25D366;
color:#fff;
text-align:center;
padding:14px;
display:block;
text-decoration:none;
margin:15px;
border-radius:8px;
}

.upload input{
width:100%;
padding:8px;
margin-bottom:10px;
border:1px solid #ccc;
border-radius:6px;
}
</style>

</head>

<body>

<div class="main-box">

<!-- HEADING -->
<div class="title">My Profile</div>

<!-- PROFILE -->
<div class="profile">
<img src="image/<?php echo $row['profile_pic'] ?? 'default.png'; ?>">
<div>
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['email']; ?></p>
</div>


</div>

<!-- UPLOAD -->
<div class="upload">
<form method="POST" enctype="multipart/form-data">
<input type="file" name="profile_pic" required>
<br>
<button name="upload_pic" class="btn">Change Photo</button>
</form>
<button class="btn" onclick="toggleEdit()">Edit Profile</button>
</div>

<div class="upload" id="editForm" style="display:none;">
<form method="POST">

<label>Name</label>
<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?php echo $row['email']; ?>" required>

<label>Phone</label>
<input type="text" name="phone" value="<?php echo $row['phone']; ?>">

<button name="update_profile" class="btn">Save Changes</button>

</form>
</div>

<!-- OPTIONS -->
<a href="wishlist.php" class="item">
<span>❤️ Wishlist</span>
<i class="fa fa-chevron-right"></i>
</a>

<a href="cart.php" class="item">
<span>🛒 Cart</span>
<i class="fa fa-chevron-right"></i>
</a>

<a href="my_orders.php" class="item">
<span>📦 My Orders</span>
<i class="fa fa-chevron-right"></i>
</a>

<!-- SUPPORT -->
<a class="whatsapp"
href="https://wa.me/918799821708?text=Hello Martigo, My name is <?php echo urlencode($row['name']); ?>"
target="_blank">
📞 Help & Support By Whatsapp MSG
</a>

<a class="whatsapp" href="tel:+919172285537" >
📞 Help & Support By Calling
</a>
</div>


<script>
    function toggleEdit(){
  let form = document.getElementById("editForm");

  if(form.style.display === "none"){
    form.style.display = "block";
  } else {
    form.style.display = "none";
  }
}
</script>

</body>
</html>