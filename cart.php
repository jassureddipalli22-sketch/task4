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

$count_query = mysqli_query($conn, "SELECT SUM(quantity) AS total FROM cart WHERE user_id='$user_id'");

if($count_query && mysqli_num_rows($count_query)>0){
    $count = mysqli_fetch_assoc($count_query);
    $cart_count = ($count['total']) ? $count['total'] : 0;
}

// Cart Items
$sql = "SELECT
            c.id AS cart_id,
            c.quantity,
            p.id,
            p.name,
            p.price,
            p.image
        FROM cart c
        INNER JOIN products p
        ON c.product_id=p.id
        WHERE c.user_id='$user_id'
        ORDER BY c.id DESC";

$result = mysqli_query($conn,$sql);

$total = 0;
?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Cart</title>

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

<img src="images/logo.png" class="logo">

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
<div class="cart-container">

<h2 style="text-align:center; margin:20px 0;">Your Shopping Cart 🛒</h2>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$subtotal = $row['price'] * $row['quantity'];

$total += $subtotal;

?>

<div class="cart-item">

<img src="uploaded_img/<?php echo htmlspecialchars($row['image']); ?>"
     alt="<?php echo htmlspecialchars($row['name']); ?>">

<div class="cart-details">

<h3><?php echo htmlspecialchars($row['name']); ?></h3>

<p class="price">

Price : ₹<?php echo number_format($row['price'],2); ?>

</p>

<form action="update_cart.php" method="POST">

<input
type="hidden"
name="cart_id"
value="<?php echo $row['cart_id']; ?>">

<label><strong>Quantity :</strong></label>

<input
type="number"
name="quantity"
value="<?php echo $row['quantity']; ?>"
min="1"
style="width:70px;padding:5px;">

<button
type="submit"
name="update_cart"
class="normal">

Update

</button>

</form>

<p>

<strong>Subtotal :</strong>

₹<?php echo number_format($subtotal,2); ?>

</p>

<div style="margin-top:10px;">

<a href="remove_from_cart.php?id=<?php echo $row['cart_id']; ?>">

<button
style="background:#e74c3c;color:#fff;border:none;padding:8px 15px;border-radius:5px;cursor:pointer;">

Remove

</button>

</a>

</div>

</div>

</div>

<?php

}

}else{

?>

<h2 style="text-align:center;color:#777;">

🛒 Your cart is empty.

</h2>

<div style="text-align:center;margin-top:20px;">

<a href="shop.php">

<button class="normal">

Continue Shopping

</button>

</a>

</div>

<?php

}

?>

</div>
<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="cart-summary">

<h2>

Grand Total :
<span style="color:green;">

₹<?php echo number_format($total,2); ?>

</span>

</h2>

<div class="cart-buttons">

<a href="shop.php">

<button class="normal">

<i class="fa-solid fa-arrow-left"></i>

Continue Shopping

</button>

</a>

<a href="checkout.php">

<button
style="background:#28a745;color:#fff;border:none;padding:12px 25px;border-radius:5px;cursor:pointer;">

<i class="fa-solid fa-credit-card"></i>

Proceed to Checkout

</button>

</a>

</div>

</div>

<?php } ?>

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

<img src="images/logo.png"
class="footer-logo"
alt="ShopEasy">

<p>

ShopEasy is your trusted online shopping destination for fashion,
electronics and more.

</p>

</div>

<div class="footer-col">

<h3>Contact</h3>

<p><strong>Phone:</strong> +91 9876543210</p>

<p><strong>Email:</strong> support@shopeasy.com</p>

<p><strong>Hours:</strong> 10:00 AM - 6:00 PM</p>

</div>

<div class="footer-col">

<h3>Follow Us</h3>

<div class="social-icons">

<a href="#"><i class="fab fa-facebook-f"></i></a>

<a href="#"><i class="fab fa-twitter"></i></a>

<a href="#"><i class="fab fa-instagram"></i></a>

<a href="#"><i class="fab fa-youtube"></i></a>

</div>

</div>

</div>

<div class="copyright">

© <?php echo date("Y"); ?> ShopEasy. All Rights Reserved.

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

    <a href="cart.php" class="nav-item active">
        <i class="fas fa-shopping-cart"></i>
        <span>Cart</span>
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

// Scroll To Top Button

const topBtn = document.getElementById("topBtn");

window.onscroll = function () {

    if (document.body.scrollTop > 200 ||
        document.documentElement.scrollTop > 200) {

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