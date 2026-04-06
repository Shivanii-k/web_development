<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admins WHERE email='$email'");

    if(mysqli_num_rows($query) > 0){
        $row = mysqli_fetch_assoc($query);

        if(password_verify($password, $row['password'])){
            $_SESSION['admin_id']   = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Wrong Password!";
        }
    } else {
        $error = "Admin Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Martigo Admin Login</title>
    <style>
        body{
            margin:0;
            font-family: 'Segoe UI', sans-serif;
            background:#f8f9fa;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .login-box{
            background:#fff;
            padding:40px;
            width:350px;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }
        .login-box h2{
            text-align:center;
            margin-bottom:30px;
            color:#2e7d32;
        }
        input{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:1px solid #ddd;
            border-radius:6px;
        }
        input:focus{
            border-color:#0d6efd;
            outline:none;
        }
        button{
            width:100%;
            padding:12px;
            background:#2e7d32;
            color:#fff;
            border:none;
            border-radius:6px;
            font-weight:bold;
            cursor:pointer;
        }
        button:hover{
            background:#0b5ed7;
        }
        .error{
            color:red;
            margin-bottom:10px;
            text-align:center;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Martigo Admin</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>

</body>
</html>
