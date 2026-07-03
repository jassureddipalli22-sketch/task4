<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders</title>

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
</a>
</div>

</header>

</section>

<section class="section-p1">

<h2 style="text-align:center;">My Orders</h2>

<?php

$result = mysqli_query($conn,"SELECT * FROM orders WHERE user_id='$user_id' ORDER BY id DESC");

if(mysqli_num_rows($result)>0){

while($order=mysqli_fetch_assoc($result)){

?>

<div style="border:1px solid #ddd;padding:20px;margin-bottom:25px;">

<h3>Order #<?php echo $order['id']; ?></h3>

<p><strong>Date:</strong> <?php echo $order['created_at']; ?></p>

<p><strong>Name:</strong> <?php echo htmlspecialchars($order['fullname']); ?></p>

<p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>

<p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?>,
<?php echo htmlspecialchars($order['city']); ?> -
<?php echo htmlspecialchars($order['pincode']); ?></p>

<p><strong>Total:</strong> ₹<?php echo $order['total']; ?></p>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

<tr>
<th>Product</th>
<th>Image</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
</tr>

<?php

$order_id = $order['id'];

$items = mysqli_query($conn,"
SELECT
order_items.*,
products.name,
products.image
FROM order_items
JOIN products
ON products.id = order_items.product_id
WHERE order_items.order_id='$order_id'
");

while($item=mysqli_fetch_assoc($items)){

?>

<tr>

<td><?php echo htmlspecialchars($item['name']); ?></td>

<td>

<img
src="<?php echo $item['image']; ?>"
width="70">

</td>

<td>

₹<?php echo $item['price']; ?>

</td>

<td>

<?php echo $item['quantity']; ?>

</td>

<td>

₹<?php echo $item['price']*$item['quantity']; ?>

</td>

</tr>

<?php
}
?>

</table>

</div>

<?php

}

}else{

echo "<h3 style='text-align:center;'>No Orders Found.</h3>";

}

?>

</section>

</body>

</html>