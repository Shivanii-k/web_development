<?php
session_start();
include("config/db.php");

$message_sent = false;
$error = "";

if(isset($_POST['send'])){
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $subject = mysqli_real_escape_string($conn,$_POST['subject']);
    $message = mysqli_real_escape_string($conn,$_POST['message']);

    if($name && $email && $subject && $message){
        mysqli_query($conn,"INSERT INTO messages (name,email,subject,message,created_at) 
        VALUES ('$name','$email','$subject','$message',NOW())");

        $message_sent = true;
    } else {
        $error = "Please fill all fields.";
    }
}
?>

<?php include_once('header.php'); ?>

<!DOCTYPE html>
<html>
<head>
<title>Contact Us - Martigo</title>

<style>

body{
font-family:'Segoe UI';
background:#f4f6f9;
}

/* Clean Form Box */
.form-box{
max-width:500px;
margin:auto;
background:#fff;
padding:25px;
border-radius:12px;
box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* Inputs */
.input-box{
position:relative;
}

input,textarea{
width:100%;
padding:12px 40px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:8px;
outline:none;
}

input:focus, textarea:focus{
border-color:#2e7d32;
box-shadow:0 0 5px rgba(46,125,50,0.3);
}

/* Icons */
.input-box i{
position:absolute;
top:12px;
left:10px;
color:#555;
}

/* Button */
button{
width:100%;
padding:12px;
border:none;
background:#2e7d32;
color:#fff;
border-radius:8px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#1b5e20;
}

/* Messages */
.success{
color:green;
margin-bottom:10px;
}

.error{
color:red;
margin-bottom:10px;
}

/* WhatsApp Button */
.whatsapp-btn{
display:flex;
align-items:center;
justify-content:center;
background:#25D366;
color:white;
padding:12px;
border-radius:8px;
text-decoration:none;
font-weight:bold;
margin-top:10px;
}

.whatsapp-btn img{
width:22px;
margin-right:10px;
}

/* Floating Button */
.whatsapp-float{
position:fixed;
bottom:20px;
right:20px;
background:#25D366;
border-radius:50%;
padding:15px;
box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

.whatsapp-float img{
width:30px;
}

</style>
</head>

<body>

<br><br><br>

<div class="form-box">
<h2 style="text-align:center;">Contact Martigo</h2>

<?php if($message_sent){ echo "<p class='success'>Message Sent Successfully!</p>"; } ?>
<?php if($error){ echo "<p class='error'>$error</p>"; } ?>

<form method="POST" onsubmit="setWhatsAppLink()">

<div class="input-box">
<i>👤</i>
<input type="text" id="name" name="name" placeholder="Your Name" required>
</div>

<div class="input-box">
<i>📧</i>
<input type="email" id="email" name="email" placeholder="Your Email" required>
</div>

<div class="input-box">
<i>📝</i>
<input type="text" id="subject" name="subject" placeholder="Subject" required>
</div>

<div class="input-box">
<i>💬</i>
<textarea id="message" name="message" placeholder="Your Message" required></textarea>
</div>

<button type="submit" name="send">Send Message</button>

</form>

<!-- WhatsApp Button -->
<a class="whatsapp-btn" id="waLink" target="_blank">
<img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png"/>
Chat on WhatsApp
</a>

</div>

<br><br><br>

<!-- Floating WhatsApp -->
<a class="whatsapp-float" href="https://wa.me/919172285537" target="_blank">
<img src="https://img.icons8.com/ios-filled/50/ffffff/whatsapp.png"/>
</a>

<script>
function setWhatsAppLink(){
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let subject = document.getElementById("subject").value;
    let message = document.getElementById("message").value;

    let url = "https://wa.me/919172285537?text="
    + "Name: " + name + "%0a"
    + "Email: " + email + "%0a"
    + "Subject: " + subject + "%0a"
    + "Message: " + message;

    document.getElementById("waLink").href = url;
}
</script>

</body>
</html>

<?php include_once('footer.php'); ?>