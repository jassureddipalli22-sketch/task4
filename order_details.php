<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){

header("Location: login.html");
exit();

}

$user=$_SESSION['user_id'];

$order_id=(int)$_GET['id'];

$order=mysqli_query($conn,"SELECT * FROM orders
WHERE id='$order_id'
AND user_id='$user'");

if(mysqli_num_rows($order)==0){

die("Invalid Order");

}

$sql="SELECT
products.name,
products.image,
order_items.quantity,
order_items.price

FROM order_items

JOIN products

ON order_items.product_id=products.id

WHERE order_items.order_id='$order_id'";

$result=mysqli_query($conn,$sql);

?>
<!DOCTYPE html>

<html>

<head>

<title>Order Details</title>

<style>

body{

font-family:Arial;
background:#f5f5f5;

}

.container{

width:90%;
margin:auto;
margin-top:30px;

}

.item{

display:flex;
align-items:center;
background:white;
padding:15px;
margin-bottom:15px;

}

.item img{

width:120px;
height:120px;
object-fit:cover;
margin-right:20px;

}

.back{

display:inline-block;
margin-bottom:20px;
padding:10px 18px;
background:#088178;
color:white;
text-decoration:none;

}

</style>

</head>

<body>

<div class="container">

<a class="back" href="my_orders.php">

← Back

</a>

<h2>

Order #<?php echo $order_id; ?>

</h2>

<?php

$total=0;

while($row=mysqli_fetch_assoc($result)){

$subtotal=$row['price']*$row['quantity'];

$total+=$subtotal;

?>

<div class="item">

<img src="<?php echo $row['image']; ?>">

<div>

<h3>

<?php echo $row['name']; ?>

</h3>

<p>

Price :

₹<?php echo $row['price']; ?>

</p>

<p>

Quantity :

<?php echo $row['quantity']; ?>

</p>

<p>

Subtotal :

₹<?php echo number_format($subtotal,2); ?>

</p>

</div>

</div>

<?php

}

?>

<h2>

Grand Total :

₹<?php echo number_format($total,2); ?>

</h2>

</div>

</body>

</html>