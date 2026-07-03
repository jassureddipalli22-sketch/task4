<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Place Order
if (isset($_POST['place_order'])) {

    $total = $_POST['total'];

    // Create Order
    mysqli_query($conn, "INSERT INTO orders(user_id,total_amount)
    VALUES('$user_id','$total')");

    $order_id = mysqli_insert_id($conn);

    // Get Cart Items
    $cart_items = mysqli_query($conn,
    "SELECT * FROM cart WHERE user_id='$user_id'");

    while($cart = mysqli_fetch_assoc($cart_items)){

        mysqli_query($conn,
        "INSERT INTO order_items(order_id,product_id,quantity)
        VALUES(
        '$order_id',
        '".$cart['product_id']."',
        '".$cart['quantity']."'
        )");

    }

    // Clear Cart
    mysqli_query($conn,
    "DELETE FROM cart WHERE user_id='$user_id'");

    echo "<script>
    alert('Order Placed Successfully!');
    window.location='shop.php';
    </script>";

    exit();
}

// Load Cart
$sql = "SELECT
c.quantity,
p.name,
p.price,
p.image
FROM cart c
JOIN products p
ON c.product_id=p.id
WHERE c.user_id='$user_id'";

$result = mysqli_query($conn,$sql);

$total = 0;
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Checkout</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

.checkout{

width:80%;

margin:40px auto;

background:#fff;

padding:30px;

border-radius:10px;

box-shadow:0 0 10px #ddd;

}

.item{

display:flex;

justify-content:space-between;

padding:15px;

border-bottom:1px solid #ddd;

}

.total{

margin-top:20px;

font-size:22px;

font-weight:bold;

text-align:right;

color:green;

}

.checkout button{

margin-top:20px;

padding:12px 25px;

background:green;

color:#fff;

border:none;

cursor:pointer;

border-radius:5px;

font-size:16px;

}

.checkout button:hover{

background:#0b7a0b;

}

</style>

</head>

<body>

<div class="checkout">

<h2>Checkout</h2>

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

$subtotal=$row['price']*$row['quantity'];

$total+=$subtotal;

?>

<div class="item">

<div>

<strong><?php echo $row['name']; ?></strong>

<br>

Qty :
<?php echo $row['quantity']; ?>

</div>

<div>

₹<?php echo number_format($subtotal,2); ?>

</div>

</div>

<?php

}

?>

<div class="total">

Grand Total :

₹<?php echo number_format($total,2); ?>

</div>

<form method="POST">

<input
type="hidden"
name="total"
value="<?php echo $total; ?>">

<button
type="submit"
name="place_order">

Place Order

</button>

</form>

<br>

<a href="cart.php">

<button
style="background:#3498db;">

Back To Cart

</button>

</a>

<?php

}else{

?>

<h3 align="center">

Your cart is empty.

</h3>

<br>

<center>

<a href="shop.php">

<button>

Continue Shopping

</button>

</a>

</center>

<?php

}

?>

</div>

</body>

</html>