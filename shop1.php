<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM products ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shopping Website</title>

<link rel="icon" href="images/logo.png">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<link rel="stylesheet"
href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div id="loader"></div>

<section id="header">

<header id="top-navbar">

<div class="profile-btn">
<a href="profile.php">
<i class="fa-solid fa-user"></i>
</a>
</div>

<div class="logo">
<a href="home.php">
<img src="images/logo.png" class="logo" alt="">
</a>
</div>

<div class="cart-btn">
<a href="cart.php">
<i class="fa-solid fa-cart-shopping"></i>
</a>
</div>

</header>

</section>

<section id="home-banner" class="hero">

<img src="images/banner.png" alt="Banner">

</section>

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Search Products..."
onkeyup="searchProducts()">

</div>

<section id="product1" class="section-p1">

<h2>Our Best Products</h2>

<div class="pro-container">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="pro">

<img src="<?php echo $row['image']; ?>"
alt="<?php echo $row['name']; ?>">

<div class="des">

<span><?php echo $row['brand']; ?></span>

<h5><?php echo $row['name']; ?></h5>

<?php if(!empty($row['offer'])){ ?>

<span class="offer">

<?php echo $row['offer']; ?>

</span>

<?php } ?>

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

}else{

echo "<h3>No Products Found</h3>";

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
            placeholder="Your email"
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
                ShopEasy is your one-stop online store for quality
                products at great prices across all categories.
                Enjoy a smooth, secure and convenient shopping
                experience with fast delivery and trusted service.
            </p>

        </div>

        <div class="footer-col">

            <h3>Contact</h3>

            <p><strong>Address:</strong> 562 Wellington Road, Street 32, San Francisco</p>

            <p><strong>Phone:</strong> +91 9876543210</p>

            <p><strong>Hours:</strong> 10:00 AM - 6:00 PM, Mon - Sat</p>

        </div>

        <div class="footer-col">

            <h3>Follow Us</h3>

            <p>
                Follow us on social media for updates,
                healthy fashion and exclusive offers.
            </p>

            <div class="social-icons">

                <a href="#"><i class="fab fa-facebook-f"></i></a>

                <a href="#"><i class="fab fa-twitter"></i></a>

                <a href="#"><i class="fab fa-instagram"></i></a>

                <a href="#"><i class="fab fa-youtube"></i></a>

            </div>

            <h3 class="section-title">About</h3>

            <div class="footer-links">

                <a href="#">Delivery Information</a>

                <a href="#">Privacy Policy</a>

                <a href="#">Terms & Conditions</a>

                <a href="contact.php">Contact Us</a>

            </div>

        </div>

    </div>

    <div class="copyright">

        © 2026 TechZetc Ecommerce Tutorial. All Rights Reserved.

    </div>

</footer>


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

<script src="script.js"></script>

</body>
</html>