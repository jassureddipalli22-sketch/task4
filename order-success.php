<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Success</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div style="text-align:center;margin-top:120px;">

<h1 style="color:green;">✅ Order Placed Successfully</h1>

<p>Thank you for shopping with ShopEasy.</p>

<a href="home.php">
<button class="submit">Continue Shopping</button>
</a>

</div>

</body>
</html>
