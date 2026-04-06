<?php
include("config/db.php");

$order_id = $_GET['order_id'] ?? '';
$message_sent = '';

if(isset($_POST['verify'])){
    $otp = $_POST['otp'];
    $check = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM orders WHERE id='$order_id'"));
    $current_time = date("Y-m-d H:i:s");

    if($check['return_otp'] == $otp){
        if($current_time <= $check['return_otp_expiry']){
            mysqli_query($conn,"UPDATE orders SET return_status='Returned' WHERE id='$order_id'");
            echo "<script>alert('Return Successful'); window.location='my_orders.php';</script>";
            exit;
        } else {
            echo "<script>alert('OTP Expired');</script>";
        }
    } else {
        echo "<script>alert('Wrong OTP');</script>";
    }
}

// ✅ RESEND OTP
if(isset($_POST['resend_otp'])){
    $otp = rand(100000,999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    mysqli_query($conn,"UPDATE orders SET return_otp='$otp', return_otp_expiry='$expiry' WHERE id='$order_id'");

    // Send OTP to user via WhatsApp
    $check = mysqli_fetch_assoc(mysqli_query($conn,"SELECT phone FROM orders WHERE id='$order_id'"));
    $phone = preg_replace('/\D/','',$check['phone']);
    $msg = "Martigo Return OTP: $otp";

    $wa = "https://wa.me/91$phone?text=" . urlencode($msg);
    $message_sent = $wa;

    // Optional: alert user
    echo "<script>alert('OTP resent successfully'); window.open('$wa','_blank');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <style>
        body{
            margin:0;
            padding:0;
            font-family: Arial, sans-serif;
            background: #eef2ff;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .container{
            width:800px;
            background:white;
            display:flex;
            border-radius:15px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
            overflow:hidden;
        }

        .left{
            flex:1;
            background:#e0e7ff;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .left img{
            width:80%;
        }

        .right{
            flex:1;
            padding:40px;
            text-align:center;
        }

        .right h2{
            margin-bottom:10px;
        }

        .right p{
            color:gray;
            font-size:14px;
        }

        .otp-box{
            display:flex;
            justify-content:center;
            gap:10px;
            margin:20px 0;
        }

        .otp-box input{
            width:45px;
            height:45px;
            text-align:center;
            font-size:18px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            width:100%;
            padding:12px;
            background:#4f46e5;
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
            margin-top:5px;
        }

        button:hover{
            background:#4338ca;
        }

        .timer{
            font-size:14px;
            color:#4f46e5;
            margin-bottom:10px;
        }

        .resend-btn{
            background:#4caf50;
        }

        .resend-btn:hover{
            background:#388e3c;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">
        <img src="otp.png" alt="OTP Image">
    </div>

    <div class="right">
        <h2>OTP Verification</h2>
        <p>Enter OTP sent to your mobile</p>

        <div class="timer" id="timer">OTP expires in: 10:00</div>

        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

            <div class="otp-box">
                <input type="text" maxlength="1" name="otp1">
                <input type="text" maxlength="1" name="otp2">
                <input type="text" maxlength="1" name="otp3">
                <input type="text" maxlength="1" name="otp4">
                <input type="text" maxlength="1" name="otp5">
                <input type="text" maxlength="1" name="otp6">
            </div>

            <input type="hidden" name="otp" id="fullOtp">

            <button name="verify">Verify & Proceed</button>
        </form>

        <form method="POST">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <button name="resend_otp" class="resend-btn">Resend OTP</button>
        </form>
    </div>

</div>

<script>
    const inputs = document.querySelectorAll(".otp-box input");
    const fullOtp = document.getElementById("fullOtp");

    inputs.forEach((input, index) => {
        input.addEventListener("keyup", (e) => {
            if(input.value.length === 1 && index < inputs.length - 1){
                inputs[index + 1].focus();
            }
            if(e.key === "Backspace" && input.value === "" && index > 0){
                inputs[index - 1].focus();
                inputs[index - 1].value = "";
            }
            updateOTP();
        });

        input.addEventListener("paste", (e) => {
            e.preventDefault();
            const pasteData = (e.clipboardData || window.clipboardData).getData("text");
            const otpArray = pasteData.replace(/\D/g, "").split("");
            inputs.forEach((box, i) => {
                box.value = otpArray[i] || "";
            });
            updateOTP();
        });
    });

    function updateOTP(){
        let otp = "";
        inputs.forEach(i => otp += i.value);
        fullOtp.value = otp;
    }

    // Countdown Timer
    const timerDisplay = document.getElementById("timer");
    let timeLeft = 10 * 60;

    const countdown = setInterval(() => {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;
        timerDisplay.textContent = `OTP expires in: ${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;
        timeLeft--;

        if(timeLeft < 0){
            clearInterval(countdown);
            timerDisplay.textContent = "OTP Expired";
            inputs.forEach(i => i.disabled = true);
        }
    }, 1000);
</script>

</body>
</html>