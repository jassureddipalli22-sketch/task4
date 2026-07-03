<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['register'])) {

    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $message = "Please fill all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email address.";
    } elseif ($password != $confirm_password) {
        $message = "Passwords do not match.";
    } else {

        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");

        if (mysqli_num_rows($check) > 0) {

            $message = "Email already registered.";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_query($conn, "INSERT INTO users(name,email,password,role)
            VALUES('$name','$email','$hashedPassword','user')");

            if ($insert) {
                header("Location: index.php?registered=1");
                exit();
            } else {
                $message = "Registration failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

<link rel="stylesheet" href="style.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
font-family:Arial;
background:#f5f5f5;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.register-box{
width:380px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,.1);
}

h2{
text-align:center;
margin-bottom:20px;
color:#088178;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
}

.password-box{
position:relative;
}

.password-box i{
position:absolute;
right:12px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
color:#555;
}

button{
width:100%;
padding:12px;
background:#088178;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
font-size:16px;
}

button:hover{
background:#066a63;
}

.error{
color:red;
text-align:center;
margin-bottom:10px;
}

a{
text-decoration:none;
color:#088178;
}

</style>

</head>

<body>

<div class="register-box">

<h2>Create Account</h2>

<?php
if($message!=""){
    echo "<p class='error'>$message</p>";
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<div class="password-box">

<input type="password" id="password" name="password" placeholder="Password" required>

<i class="fa-solid fa-eye" id="togglePassword"></i>

</div>

<div class="password-box">

<input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>

<i class="fa-solid fa-eye" id="toggleConfirm"></i>

</div>

<button type="submit" name="register">Register</button>

</form>

<br>

<p style="text-align:center;">
Already have an account?
<a href="index.php">Login</a>
</p>

</div>

<script>
const pass = document.getElementById("password");
const confirmPass = document.getElementById("confirm_password");

document.getElementById("togglePassword").addEventListener("click", function(){
    const type = pass.type === "password" ? "text" : "password";
    pass.type = type;
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
});

document.getElementById("toggleConfirm").addEventListener("click", function(){
    const type = confirmPass.type === "password" ? "text" : "password";
    confirmPass.type = type;
    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
});
</script>

</body>
</html>