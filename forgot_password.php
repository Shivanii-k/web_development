<?php
session_start();
include("config/db.php");

$message = "";

if(isset($_POST['verify_email'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        $_SESSION['reset_email'] = $email;
        header("Location: reset_password.php");
        exit();

    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password - Martigo</title>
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
    width:380px;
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
</style>
</head>
<body>

<div class="box">
<h2>Forgot Password</h2>

<?php if($message!=""){ echo "<p class='error'>$message</p>"; } ?>

<form method="POST">
<input type="email" name="email" placeholder="Enter your email" required>
<button type="submit" name="verify_email">Verify Email</button>
</form>

<br>
<a href="login.php">Back to Login</a>

</div>

</body>
</html>
