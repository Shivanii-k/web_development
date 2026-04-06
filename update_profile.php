<?php

session_start();
$conn = new mysqli("localhost","root","","Martigo");

$user_id=$_SESSION['user_id'];

$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];

$image=$_FILES['profile_pic']['name'];

if($image!=""){

$tmp=$_FILES['profile_pic']['tmp_name'];
move_uploaded_file($tmp,"uploads/".$image);

$query="UPDATE users SET 
name='$name',
email='$email',
phone='$phone',
profile_pic='$image'
WHERE id='$user_id'";

}else{

$query="UPDATE users SET 
name='$name',
email='$email',
phone='$phone'
WHERE id='$user_id'";

}

mysqli_query($conn,$query);

header("location:profile.php");

?>