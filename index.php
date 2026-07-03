<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($query) == 1) {

        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "admin") {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: home.php");
            }
            exit();

        } else {
            $message = "Incorrect Password!";
        }

    } else {
        $message = "Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>User Login</title>

<link rel="stylesheet" href="style.css">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
font-family:Arial;
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.login-box{
width:380px;
background:#fff;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.15);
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
right:15px;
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
font-size:16px;
cursor:pointer;
}

button:hover{
background:#066a63;
}

.error{
color:red;
text-align:center;
margin-bottom:10px;
}

.success{
color:green;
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

<div class="login-box">

<h2>User Login</h2>

<?php
if(isset($_GET['registered'])){
    echo "<p class='success'>Registration Successful. Please Login.</p>";
}

if($message != ""){
    echo "<p class='error'>$message</p>";
}
?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email Address"
required>

<div class="password-box">

<input
type="password"
name="password"
id="password"
placeholder="Password"
required>

<i class="fa-solid fa-eye" id="togglePassword"></i>

</div>

<button type="submit" name="login">Login</button>

</form>

<br>

<p style="text-align:center;">
Don't have an account?
<a href="register.php">Register Here</a>
</p>

</div>

<script>
const password = document.getElementById("password");
const toggle = document.getElementById("togglePassword");

toggle.addEventListener("click", function () {

    const type = password.type === "password" ? "text" : "password";
    password.type = type;

    this.classList.toggle("fa-eye");
    this.classList.toggle("fa-eye-slash");
});
</script>

</body>
</html>