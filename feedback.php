<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if(!isset($_GET['order_id'])){
    die("Order not found");
}

$order_id = $_GET['order_id'];

if(isset($_POST['submit_feedback'])){

    $rating = $_POST['rating'];
    $message = $_POST['message'];
    $media = "";

    // file upload
    if(!empty($_FILES['media']['name'])){
        $media = time()."_".$_FILES['media']['name'];
        move_uploaded_file($_FILES['media']['tmp_name'],"image/".$media);
    }

    $query = "INSERT INTO feedback(user_id,order_id,rating,message,media)
              VALUES('$user_id','$order_id','$rating','$message','$media')";

    $run = mysqli_query($conn,$query);

    if($run){
        echo "<script>alert('Feedback Submitted Successfully');window.location='my_orders.php';</script>";
    }else{
        echo "Error : ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Give Feedback</title>

<style>

body{
font-family:Poppins;
background:#f4f6f9;
}

.container{
width:40%;
margin:60px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

input,textarea,select{
width:100%;
padding:10px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
}

button{
margin-top:15px;
background:#2e7d32;
color:white;
border:none;
padding:10px 20px;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#1b5e20;
}

</style>

</head>

<body>

<div class="container">

<h2>Give Feedback</h2>

<form method="POST" enctype="multipart/form-data">

<label>Rating</label>
<select name="rating" required>
<option value="">Select Rating</option>
<option value="5">⭐⭐⭐⭐⭐ Excellent</option>
<option value="4">⭐⭐⭐⭐ Good</option>
<option value="3">⭐⭐⭐ Average</option>
<option value="2">⭐⭐ Poor</option>
<option value="1">⭐ Very Bad</option>
</select>

<label>Your Message</label>
<textarea name="message" rows="4" required></textarea>

<label>Upload Photo / Video</label>
<input type="file" name="media">

<button type="submit" name="submit_feedback">Submit Feedback</button>

</form>

</div>

</body>
</html>
```
