<?php
include("config/db.php");

$message = "";

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Match check
    if($password != $confirm_password){
        $message = "Passwords do not match!";
    }

    // Length check
    elseif(strlen($password) < 8){
        $message = "Password must be at least 8 characters long!";
    }

    // Uppercase check
    elseif(!preg_match("/[A-Z]/", $password)){
        $message = "Password must contain at least 1 uppercase letter!";
    }

    // Lowercase check
    elseif(!preg_match("/[a-z]/", $password)){
        $message = "Password must contain at least 1 lowercase letter!";
    }

    // Number check
    elseif(!preg_match("/[0-9]/", $password)){
        $message = "Password must contain at least 1 number!";
    }

    // Special character check
    elseif(!preg_match("/[\W]/", $password)){
        $message = "Password must contain at least 1 special character!";
    }

    else{

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check) > 0){
            $message = "Email already registered!";
        } else {

            $insert = mysqli_query($conn, 
            "INSERT INTO users (name,email,password) 
             VALUES ('$name','$email','$hashed_password')");

            if($insert){
                echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
                exit();
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - Martigo</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    position: relative;
    background: linear-gradient(135deg, #e8f5e9, #f1f8f4);
    overflow: hidden;
}

body::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('img1.png');
    background-size: cover;
    background-position: center;
    filter: blur(4px);
    z-index: -1;
}

.form-box{
    width:380px;
    background:#fff;
    padding:35px;
    margin-top: 50px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    text-align:center;
}

.form-box h2{
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:1px;
}

input{
    width:100%;
    padding:12px;
    margin:12px 0;
    border-radius:6px;
    border:1px solid #ddd;
    font-size:14px;
    transition:0.3s;
}

input:focus{
    border:1px solid #2e7d32;
    outline:none;
    box-shadow:0 0 5px rgba(46,125,50,0.3);
}

button{
    width:100%;
    padding:12px;
    background:#2e7d32;
    color:white;
    border:none;
    border-radius:6px;
    font-size:15px;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}

button:hover{
    background:#1b5e20;
}

.login-link{
    margin-top:15px;
    font-size:14px;
}

.login-link a{
    color:#2e7d32;
    text-decoration:none;
    font-weight:500;
}

.error{
    color:red;
    font-size:14px;
    margin-bottom:10px;
}
small{
    font-size:12px;
    color:#555;
}
</style>

</head>
<body>

<div class="form-box">
    <h2>REGISTER NOW</h2>

    <?php if($message!=""){ echo "<p class='error'>$message</p>"; } ?>

    <form method="POST">
        <input type="text" name="name" placeholder="User Name" required>
        <input type="email" name="email" placeholder="user@gmail.com" required>
        <input type="password" name="password" placeholder="Enter your password" required>
        <input type="password" name="confirm_password" placeholder="Confirm your password" required>

        <small>
        Password must contain 8+ characters, 1 uppercase, 1 lowercase, 1 number & 1 special character.
        </small>

        <br><br>

        <button type="submit" name="register">Register Now</button>
    </form>

    <div class="login-link">
        already have an account? <a href="login.php">login now</a>
    </div>
</div>

</body>
</html>
