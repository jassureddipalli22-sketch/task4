<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$name = $_SESSION['user_name'];
$email = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

.profile-page{
max-width:900px;
margin:30px auto;
padding:20px;
}

.profile-card{
background:#fff;
padding:30px;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,.1);
text-align:center;
margin-bottom:20px;
}

.profile-card img{
width:120px;
height:120px;
border-radius:50%;
border:5px solid #088178;
margin-bottom:15px;
}

.profile-card h2{
margin:10px 0;
}

.profile-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
}

.box{
background:#fff;
padding:25px;
border-radius:12px;
box-shadow:0 3px 10px rgba(0,0,0,.1);
text-align:center;
}

.box i{
font-size:40px;
color:#088178;
margin-bottom:10px;
}

.logout-btn{
margin-top:30px;
padding:12px 30px;
background:#088178;
color:#fff;
border:none;
border-radius:8px;
cursor:pointer;
font-size:16px;
}

.logout-btn:hover{
background:#066b64;
}

</style>

</head>

<body>

<header id="top-navbar">

<div class="profile-btn">
<a href="profile.php">
<i class="fa-solid fa-user"></i>
</a>
</div>

<div class="logo">
<a href="home.php">
<img src="images/logo.png" class="logo">
</a>
</div>

<div class="cart-btn">
<a href="cart.php">
<i class="fa-solid fa-cart-shopping"></i>
</a>
</div>

</header>

<div class="profile-page">

<div class="profile-card">

<img src="images/user.png" alt="User">

<h2><?php echo $name; ?></h2>

<p><?php echo $email; ?></p>

</div>

<div class="profile-grid">

<div class="box">
<i class="fas fa-shopping-bag"></i>
<h3>My Orders
<button onclick="window.location.href='my_orders.php'">
My Orders
</button>

</div>

<div class="box">
<i class="fas fa-heart"></i>
<h3>Wishlist</h3>
<p>Your favourite products.</p>
</div>

<div class="box">
<i class="fas fa-user-edit"></i>
<h3>Account</h3>
<p>Manage your profile.</p>
</div>

<div class="box">
<i class="fas fa-headset"></i>
<h3>Support</h3>
<p>Need help? Contact us.</p>
</div>

</div>

<div style="text-align:center">

<a href="logout.php">
<button class="logout-btn">
<i class="fas fa-sign-out-alt"></i>
Logout
</button>
</a>

</div>

</div>

<div class="bottom-nav">

<a href="home.php">
<i class="fas fa-home"></i><br>Home
</a>

<a href="shop.php">
<i class="fas fa-store"></i><br>Shop
</a>

<a href="blog.php">
<i class="fas fa-blog"></i><br>Blog
</a>

<a href="about.php">
<i class="fas fa-info-circle"></i><br>About
</a>

<a href="contact.php">
<i class="fas fa-phone"></i><br>Contact
</a>

</div>

</body>
</html>