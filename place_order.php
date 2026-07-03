<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$pincode = mysqli_real_escape_string($conn, $_POST['pincode']);

$grandTotal = 0;

// Calculate total
foreach ($_SESSION['cart'] as $product_id => $qty) {

    $product_id = (int)$product_id;

    $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");

    if (mysqli_num_rows($result) == 0) {
        continue;
    }

    $product = mysqli_fetch_assoc($result);

    $grandTotal += ($product['price'] * $qty);
}

// Save order
$sql = "INSERT INTO orders
(user_id, fullname, phone, address, city, pincode, total_amount)
VALUES
('$user_id','$fullname','$phone','$address','$city','$pincode','$grandTotal')";

if (mysqli_query($conn, $sql)) {

    $order_id = mysqli_insert_id($conn);

    // Save each product
    foreach ($_SESSION['cart'] as $product_id => $qty) {

        $product_id = (int)$product_id;

        $result = mysqli_query($conn, "SELECT * FROM products WHERE id=$product_id");

        if (mysqli_num_rows($result) == 0) {
            continue;
        }

        $product = mysqli_fetch_assoc($result);

        $price = $product['price'];

        mysqli_query($conn,
            "INSERT INTO order_items(order_id, product_id, quantity, price)
             VALUES('$order_id','$product_id','$qty','$price')");
    }

    // Clear cart
    unset($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Order Successful</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div style="text-align:center;padding:60px;">

<h1>🎉 Order Placed Successfully!</h1>

<h3>Thank you for shopping with ShopEasy.</h3>

<p>Your Order ID is:</p>

<h2>#<?php echo $order_id; ?></h2>

<br>

<a href="home.php">

<button class="normal">

Continue Shopping

</button>

</a>

</div>

</body>

</html>