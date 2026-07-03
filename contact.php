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
  <link rel="icon" href="images/logo.png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <title>TechZetc Ecommerce Tutorial</title>
       <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"/>
        <link rel="stylesheet" href="style.css">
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
        <section id="page-header" class="contact-header">
           
            <h2>#Let's__Talk</h2>
          
            <p>Leave a MESSAGE.We love to hear from you</p>
           
        </section>
        
         <section id="contact-details" class="section-p1">
            <div class="details">
                <span>GET IN TOUCH</span>
                <h2>visit one of our agency locations or contact us today</h2>
                <h3>Head Office</h3>
                <div>
                    <li>
                        <i class="fal fa-map"></i>
                        <p>Glassford Street Glassgow G1 1UL New York</p>
                    </li>
                     <li>
                        <i class="far fa-envelope"></i>
                        <p>contact@example.com</p>
                    </li>
                      <li>
                        <i class="fas fa-phone-alt"></i>
                        <p>contact@example.com</p>
                    </li>
                     <li>
                        <i class="far fa-clock"></i>
                        <p>monday to saturday: 9.00 to 16.00pm</p>
                    </li>
                </div>
            </div>
            <div class="map">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3800.006315518541!2d83.30616817490161!3d17.744341592424462!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a3943334d44cd97%3A0x70eff28e3463947e!2sOxford%20School!5e0!3m2!1sen!2sin!4v1780484536932!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
         </section>
         <section id="form-details">
       <form id="contactForm">
  <input type="text" placeholder="Your Name" required>
  <input type="email" placeholder="Your Email" required>
  <textarea placeholder="Your Message" required></textarea>
  <button type="submit">Send</button>
</form>
       <div class="people">

    <div class="person">
        <img src="images/c1.png" alt="">
        <div>
            <h4>John Doe</h4>
            <p>Senior Marketing Manager</p>
            <p>Phone: 0000 123 000 77 88</p>
            <p>Email: contact@example.com</p>
        </div>
    </div>

    <div class="person">
        <img src="images/c2.png" alt="">
        <div>
            <h4>William Smith</h4>
            <p>Senior Marketing Manager</p>
            <p>Phone: 0000 123 000 77 88</p>
            <p>Email: contact@example.com</p>
        </div>
    </div>

    <div class="person">
        <img src="images/c3.png" alt="">
        <div>
            <h4>Emma Stone</h4>
            <p>Senior Marketing Manager</p>
            <p>Phone: 0000 123 000 77 88</p>
            <p>Email: contact@example.com</p>
        </div>
    </div>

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
       
         <button id="topBtn">↑</button>
        
      
  
   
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
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
        