<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Cart Count
$cart_count = 0;
$cart_query = mysqli_query($conn, "SELECT SUM(quantity) AS total FROM cart WHERE user_id='$user_id'");
if ($cart_query && mysqli_num_rows($cart_query) > 0) {
    $cart_data = mysqli_fetch_assoc($cart_query);
    $cart_count = $cart_data['total'] ? $cart_data['total'] : 0;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>ShopEasy | Home</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>

<body>

<section id="header">

<header id="top-navbar">

<div class="profile-btn">
<a href="profile.php">
<i class="fa-solid fa-user"></i>
</a>
</div>

<div class="logo">
<a href="home.php">
<img src="images/logo.png" class="logo" alt="Logo">
</a>
</div>

<div class="cart-btn">
<a href="cart.php">

<i class="fa-solid fa-cart-shopping"></i>

<?php if($cart_count>0){ ?>

<span class="cart-count">

<?php echo $cart_count; ?>

</span>

<?php } ?>

</a>
</div>

</header>

</section>

<section class="hero">

<img src="images/hero4.png" alt="Hero">

<div class="hero-text">

<h1>Welcome to ShopEasy</h1>

<p>Discover the Latest Fashion & Trends</p>

<button class="shop-btn"
onclick="window.location='shop.php'">

Shop Now

</button>

</div>

</section>

<section id="product1" class="section-p1">

<h2>Latest Products</h2>

<div class="pro-container">

<?php

$sql = "SELECT * FROM products ORDER BY id DESC LIMIT 8";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){

?>

<div class="pro">

<img src="uploaded_img/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">

<div class="des">

<span>ShopEasy</span>

<h5><?php echo $row['name']; ?></h5>

<p><?php echo $row['description']; ?></p>

<h4>₹<?php echo $row['price']; ?></h4>

</div>

<div class="rating">

★★★★★

</div>

<form action="add_to_cart.php" method="POST">

<input
type="hidden"
name="product_id"
value="<?php echo $row['id']; ?>">

<button
type="submit"
class="normal">

Add To Cart

</button>

</form>

</div>

<?php
}
?>

</div>

</section>
<section id="product1" class="section-p1">

<h2>New Arrivals</h2>

<div class="pro-container">

<?php

$sql = "SELECT * FROM products ORDER BY id ASC LIMIT 8";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

?>

<div class="pro">

<img src="uploaded_img/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">

<div class="des">

<span>New Arrival</span>

<h5><?php echo htmlspecialchars($row['name']); ?></h5>

<p><?php echo htmlspecialchars($row['description']); ?></p>

<h4>₹<?php echo number_format($row['price'],2); ?></h4>

</div>

<div class="rating">
★★★★★
</div>

<form action="add_to_cart.php" method="POST">

<input
type="hidden"
name="product_id"
value="<?php echo $row['id']; ?>">

<button
type="submit"
class="normal">

Add To Cart

</button>

</form>

</div>

<?php

}

}else{

echo "<h3>No Products Available</h3>";

}

?>

</div>

</section>
<section id="newsletter">

<div class="newstext">

<h4>Sign Up for Newsletters</h4>

<p>
Get email updates about our latest shop and
<span>special offers</span>
</p>

</div>

<form action="newsletter.php" method="POST">

<input
type="email"
name="email"
placeholder="Your Email Address"
required>

<button type="submit">
Sign Up
</button>

</form>

</section>

<footer class="footer">

<div class="footer-container">

<div class="footer-col">

<img src="images/logo.png" class="footer-logo" alt="Logo">

<p>
ShopEasy is your one-stop online shopping destination for quality products at affordable prices. Enjoy secure payments, fast delivery and excellent customer service.
</p>

</div>

<div class="footer-col">

<h3>Contact</h3>

<p><strong>Address:</strong> 562 Wellington Road, Street 32, San Francisco</p>

<p><strong>Phone:</strong> +91 9876543210</p>

<p><strong>Email:</strong> support@shopeasy.com</p>

<p><strong>Hours:</strong> 10:00 AM - 6:00 PM, Mon - Sat</p>

</div>

<div class="footer-col">

<h3>Follow Us</h3>

<div class="social-icons">

<a href="#"><i class="fab fa-facebook-f"></i></a>

<a href="#"><i class="fab fa-twitter"></i></a>

<a href="#"><i class="fab fa-instagram"></i></a>

<a href="#"><i class="fab fa-youtube"></i></a>

</div>

<h3 class="section-title">Quick Links</h3>

<div class="footer-links">

<a href="about.php">About Us</a>

<a href="contact.php">Contact Us</a>

<a href="#">Privacy Policy</a>

<a href="#">Terms & Conditions</a>

</div>

</div>

</div>

<div class="copyright">

© <?php echo date("Y"); ?> ShopEasy. All Rights Reserved.

</div>

</footer>
<button id="topBtn">↑</button>

<div class="bottom-nav">

    <a href="home.php" class="nav-item active">
        <i class="fas fa-home"></i>
        <span>Home</span>
    </a>

    <a href="shop.php" class="nav-item">
        <i class="fas fa-store"></i>
        <span>Shop</span>
    </a>

    <a href="blog.php" class="nav-item">
        <i class="fas fa-blog"></i>
        <span>Blog</span>
    </a>

    <a href="about.php" class="nav-item">
        <i class="fas fa-info-circle"></i>
        <span>About</span>
    </a>

    <a href="contact.php" class="nav-item">
        <i class="fas fa-phone"></i>
        <span>Contact</span>
    </a>

</div>

<script src="script.js"></script>

<script>

// Scroll to Top Button
const topBtn = document.getElementById("topBtn");

window.onscroll = function () {

    if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {

        topBtn.style.display = "block";

    } else {

        topBtn.style.display = "none";

    }

};

topBtn.onclick = function () {

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

};

</script>

</body>

</html>