<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit();
}

$message = "";

if(isset($_POST['reset'])){

    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Match check
    if($new_password != $confirm_password){
        $message = "Passwords do not match!";
    }

    // Length check
    elseif(strlen($new_password) < 8){
        $message = "Password must be at least 8 characters long!";
    }

    // Uppercase check
    elseif(!preg_match("/[A-Z]/", $new_password)){
        $message = "Password must contain at least 1 uppercase letter!";
    }

    // Lowercase check
    elseif(!preg_match("/[a-z]/", $new_password)){
        $message = "Password must contain at least 1 lowercase letter!";
    }

    // Number check
    elseif(!preg_match("/[0-9]/", $new_password)){
        $message = "Password must contain at least 1 number!";
    }

    // Special character check
    elseif(!preg_match("/[\W]/", $new_password)){
        $message = "Password must contain at least 1 special character!";
    }

    else{

        $email = $_SESSION['reset_email'];
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        mysqli_query($conn,"UPDATE users SET password='$hashed_password' WHERE email='$email'");

        unset($_SESSION['reset_email']);

        echo "<script>alert('Password Updated Successfully'); window.location='login.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password - Martigo</title>
<style>
body{
    margin:0;
    font-family:'Poppins', sans-serif;
    background:linear-gradient(135deg,#e8f5e9,#f1f8f4);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:400px;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1b5e20;
}

.error{
    color:red;
    font-size:14px;
}
small{
    font-size:12px;
    color:#555;
}
</style>
</head>
<body>

<div class="box">
<h2>Reset Password</h2>

<?php if($message!=""){ echo "<p class='error'>$message</p>"; } ?>

<form method="POST">

<input type="password" name="new_password" placeholder="New Password" required>
<input type="password" name="confirm_password" placeholder="Confirm Password" required>

<small>
Password must contain 8+ characters, 1 uppercase, 1 lowercase, 1 number & 1 special character.
</small>

<br><br>

<button type="submit" name="reset">Update Password</button>

</form>

</div>

</body>
</html>
