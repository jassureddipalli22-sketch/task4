<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | TechZetc Ecommerce Tutorial </title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
</a>
</div>

</header>

</section>

<section id="page-header" class="about-header">

    <h2>#KnowUs</h2>
 
    <p>Trend with Fashion</p>

</section>



<section id="about-head" class="section-p1">

    <img src="images/a6.jpg" alt="">

    <div>

        <h2>Who We Are?</h2>

        <p>
            We are a passionate team dedicated to delivering high-quality
             products and seamless online shopping experiences. Our goal is 
             to combine innovation, reliability, and customer satisfaction to
              create a platform that people trust. We believe in making 
              shopping easy, affordable, and enjoyable for everyone.
        </p>

        <abbr title="">
            Eat Healthy • Live Better • Stay Organic
        </abbr>

        <br><br>

        <marquee bg color="#ccc" loop="-1" scrollamount="5" width="100%">
            Fresh Organic Foods | Healthy Lifestyle | Fast Delivery | Quality Products
        </marquee>

    </div>

</section>

<!-- Download App -->

<section id="about-app" class="section-p1">

    <h1>Download Our <a href="#">App</a></h1>

    <div class="video">

        <video autoplay muted loop>

            <source src="images/1.mp4" type="video/mp4">

        </video>

    </div>

</section>

 <section id="newsletter">
  <div class="newstext">
    <h4>Sign Up for Newsletters</h4>
    <p>Get email updates about our latest shop and <span>special offers</span></p>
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

        <!-- Left -->
        <div class="footer-col">
            <img src="images/logo.png" alt="Cara Logo" class="footer-logo">

            <p>
                  ShopEasy is your one-stop online store for quality products at great prices across all
                categories. Enjoy a smooth, secure, and convenient shopping experience with fast delivery
                 and trusted service
            </p>
        </div>

        <!-- Center -->
        <div class="footer-col">
            <h3>Contact</h3>

            <p><strong>Address:</strong> 562 Wellington Road, Street 32, San Francisco</p>

            <p><strong>Phone:</strong> +91 9876543210</p>

            <p><strong>Hours:</strong> 10:00 AM - 6:00 PM, Mon - Sat</p>
        </div>

        <!-- Right -->
        <div class="footer-col">

            <h3>Follow Us</h3>

            <p>
                Follow us on social media for updates,
                healthy fashions and exclusive offers.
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
                <a href="contact.html">Contact Us</a>
            </div>

            

        </div>

    </div>

    <div class="copyright">
        © 2026  TechZetc Ecommerce Tutorial . All Rights Reserved.
    </div>

</footer>
 <div class="bottom-nav">

<a href="home.php" class="nav-item">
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

</body>

</html>