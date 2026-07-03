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
        <title>TechZetc Ecommerce Tutorial</title>
       
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
      <section id="home-banner" class="hero">
    <img src="images/b2 (1).jpg" alt="Shopping Cart">
</section>

   
          <section class="blog-container">

<div class="blog-card" onclick="window.location.href='blog1.php'">
     <img src="images/b1.jpg" alt="">
  <div class="blog-content">
                  <h4>The Cotton jersey Zip-Up Hoodies</h4>
                 <p>Kichstarter man braid godard coloring book.Roclette
                woistcoat selfies yr walf chartreuse hexagon irony.
                godard
                 </P>
                <a href="#">CONTINUE READING</a>
                <h1>13/01</h1>
            </div>
</div>

<div class="blog-card" onclick="window.location.href='blog2.php'">
 <img src="images/b2.jpg" alt="">
    
       
            <div class="blog-content">
                  <h4>How to Style a Quiff</h4>
                 <p>Kichstarter man braid godard coloring book.Roclette
                woistcoat selfies yr walf chartreuse hexagon irony.
                godard
                 </P>
                <a href="#">CONTINUE READING</a>
                 <h1>13/02</h1>
            </div>
</div>

<div class="blog-card" onclick="window.location.href='blog3.php'">
    <img src="images/b3.jpg" alt="">
    
  <div class="blog-content">
                  <h4>Must-Have Skater Girl Items</h4>
                 <p>Kichstarter man braid godard coloring book.Roclette
                woistcoat selfies yr walf chartreuse hexagon irony.
                godard
                 </P>
                <a href="#">CONTINUE READING</a>
               <h1>13/03</h1>
            </div>
</div>
</section>

    </div>
</section>
  
           <section id="pagination" class="section-p1">
            <a href="#">1</a>
            <a href="#">2</a>
            <a href="#"><i class="fal fa-long-arrow-alt-right"></i></a>
        </section>
         <section id="newsletter" class="section-p1 section-m1">
          <div class="newstext">
            <h4>sign up for newsletters</h4>
            <p>Get E-mail updates about our latest shop and<span>special offers</span></p>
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
                healthy recipes and exclusive offers.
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