<?php
session_start();

if(isset($_SESSION['admin_id'])){
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login</title>

<!-- ✅ Font Awesome for Eye Icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f4f4;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.login-box{
width:380px;
background:white;
padding:35px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,.15);
}

h2{
text-align:center;
margin-bottom:25px;
color:#088178;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:12px;
background:#088178;
color:white;
border:none;
border-radius:5px;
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

/* Eye icon style */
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

</style>

</head>

<body>

<div class="login-box">

<h2>Admin Login</h2>

<?php
if(isset($_GET['error'])){
echo "<div class='error'>Invalid Email or Password</div>";
}
?>

<form action="admin_login_process.php" method="POST">

<input
type="email"
name="email"
placeholder="Email"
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

<button type="submit">Login</button>

</form>

</div>

<!-- ✅ JS for Eye Toggle -->
<script>
const password = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");

togglePassword.addEventListener("click", function () {

const type = password.getAttribute("type") === "password" ? "text" : "password";
password.setAttribute("type", type);

// toggle icon
this.classList.toggle("fa-eye");
this.classList.toggle("fa-eye-slash");

});
</script>

</body>
</html>