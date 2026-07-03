<?php
session_start();
include "db.php";

// Check Admin Login
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Total Products
$product = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products"));

// Total Users
$user = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users"));

// Total Orders
$order = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders"));

// Pending Orders
$pending = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders WHERE status='Pending'"));

// Revenue
$revenue = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(total_amount) AS revenue FROM orders"));

$totalRevenue = $revenue['revenue'];

if($totalRevenue==""){
    $totalRevenue=0;
}

// Recent Orders
$recent=mysqli_query($conn,"
SELECT
orders.*,
users.name
FROM orders
JOIN users
ON orders.user_id=users.id
ORDER BY order_date DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{

margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;

}

body{

background:#f5f5f5;

}

header{

background:#088178;
color:white;
padding:18px;

display:flex;
justify-content:space-between;
align-items:center;

}

header h2{

font-size:26px;

}

header a{

color:white;
text-decoration:none;
font-size:16px;

}

.dashboard{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));

gap:20px;

padding:30px;

}

.card{

background:white;

padding:25px;

border-radius:10px;

box-shadow:0 5px 15px rgba(0,0,0,.1);

text-align:center;

transition:.3s;

}

.card:hover{

transform:translateY(-5px);

}

.card i{

font-size:35px;

color:#088178;

margin-bottom:10px;

}

.card h2{

font-size:34px;

margin-bottom:10px;

color:#088178;

}

.card p{

color:#666;

font-size:18px;

}

.actions{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(200px,1fr));

gap:20px;

padding:0 30px 30px;

}

.actions a{

background:#088178;

color:white;

text-decoration:none;

padding:18px;

border-radius:8px;

text-align:center;

font-size:18px;

transition:.3s;

}

.actions a:hover{

background:#066b65;

}

.section{

padding:30px;

}

table{

width:100%;

border-collapse:collapse;

background:white;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}

table th{

background:#088178;

color:white;

padding:15px;

}

table td{

padding:15px;

text-align:center;

border-bottom:1px solid #ddd;

}

table tr:hover{

background:#f8f8f8;

}

</style>

</head>

<body>

<header>

<h2>

Admin Dashboard

</h2>

<a href="logout.php">

<i class="fa fa-sign-out-alt"></i>

Logout

</a>

</header>

<div class="dashboard">

<div class="card">

<i class="fa fa-box"></i>

<h2>

<?php echo $product['total']; ?>

</h2>

<p>Total Products</p>

</div>

<div class="card">

<i class="fa fa-users"></i>

<h2>

<?php echo $user['total']; ?>

</h2>

<p>Total Users</p>

</div>

<div class="card">

<i class="fa fa-shopping-cart"></i>

<h2>

<?php echo $order['total']; ?>

</h2>

<p>Total Orders</p>

</div>

<div class="card">

<i class="fa fa-clock"></i>

<h2>

<?php echo $pending['total']; ?>

</h2>

<p>Pending Orders</p>

</div>

<div class="card">

<i class="fa fa-indian-rupee-sign"></i>

<h2>

₹<?php echo number_format($totalRevenue,2); ?>

</h2>

<p>Total Revenue</p>

</div>

</div>

<div class="actions">

<a href="add_product.php">

➕ Add Product

</a>

<a href="manage_products.php">

📦 Manage Products

</a>

<a href="my_orders.php">

🛒 Orders

</a>

<a href="user-details.php">
👥 User Details
</a>

</div>

<div class="section">

<h2 style="margin-bottom:20px;">

Recent Orders

</h2>

<table>

<tr>

<th>ID</th>

<th>Customer</th>

<th>Total</th>

<th>Status</th>

<th>Date</th>

</tr>

<?php

if(mysqli_num_rows($recent)>0){

while($row=mysqli_fetch_assoc($recent)){

?>

<tr>

<td>

#<?php echo $row['id']; ?>

</td>

<td>

<?php echo $row['name']; ?>

</td>

<td>

₹<?php echo number_format($row['total_amount'],2); ?>

</td>

<td>

<?php echo $row['status']; ?>

</td>

<td>

<?php echo date("d-m-Y",strtotime($row['order_date'])); ?>

</td>

</tr>

<?php

}
}else{

?>

<tr>

<td colspan="5">

No Orders Found

</td>

</tr>

<?php

}
?>
</table>

</div>

<footer style="text-align:center;padding:20px;color:#777;">
    <p>&copy; <?php echo date("Y"); ?> Shopping Admin Dashboard. All Rights Reserved.</p>
</footer>

</body>
</html>