<?php
session_start();
include "db.php";
include "admin_header.php"; 
/* ✅ ADMIN CHECK */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* TOTAL PRODUCTS */
$product = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM products"));

/* TOTAL USERS */
$user = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM users"));

/* TOTAL ORDERS */
$order = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders"));

/* PENDING ORDERS */
$pending = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) AS total FROM orders WHERE status='Pending'"));

/* REVENUE */
$revenue = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(total_amount) AS revenue FROM orders"));

$totalRevenue = $revenue['revenue'];
if ($totalRevenue == "") {
    $totalRevenue = 0;
}

/* RECENT ORDERS */
$recent = mysqli_query($conn,"
SELECT orders.*, users.name
FROM orders
JOIN users ON orders.user_id = users.id
ORDER BY order_date DESC
LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f4f4;
}

/* HEADER */
.header{
background:#088178;
color:white;
padding:20px;
text-align:center;
}

/* DASHBOARD CARDS */
.dashboard{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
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

.card h2{
font-size:35px;
color:#088178;
margin-bottom:10px;
}

.card p{
font-size:18px;
color:#666;
}

/* ACTION BUTTONS */
.actions{
text-align:center;
margin-top:10px;
}

.actions a{
display:inline-block;
padding:12px 18px;
margin:8px;
border-radius:6px;
text-decoration:none;
color:white;
font-size:15px;
}

.add{background:#088178;}
.manage{background:#333;}
.orders{background:#ff9800;}
.users{background:#2196f3;}

/* TABLE */
.section{
padding:30px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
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

<header style="background:#088178; color:white; padding:15px; display:flex; justify-content:space-between; align-items:center;">

  <h2>Admin Dashboard</h2>

  

</header>

<!-- DASHBOARD CARDS -->
<div class="dashboard">

<div class="card">
<h2><?php echo $product['total']; ?></h2>
<p>Total Products</p>
</div>

<div class="card">
<h2><?php echo $user['total']; ?></h2>
<p>Total Users</p>
</div>

<div class="card">
<h2><?php echo $order['total']; ?></h2>
<p>Total Orders</p>
</div>

<div class="card">
<h2><?php echo $pending['total']; ?></h2>
<p>Pending Orders</p>
</div>

<div class="card">
<h2>₹<?php echo number_format($totalRevenue,2); ?></h2>
<p>Total Revenue</p>
</div>

</div>

<!-- ACTION BUTTONS -->
<div class="actions">

<a class="add" href="add_product.php">➕ Add Product</a>

<a class="manage" href="manage_products.php">📦 Manage Products</a>

<a class="orders" href="admin-cart.php">🛒 Orders</a>

<a class="users" href="user-details.php">👥 Users</a>

</div>

<!-- RECENT ORDERS -->
<div class="section">

<h2 style="margin-bottom:20px;">Recent Orders</h2>

<table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php if(mysqli_num_rows($recent) > 0){ ?>
<?php while($row = mysqli_fetch_assoc($recent)){ ?>

<tr>
<td>#<?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td>₹<?php echo number_format($row['total_amount'],2); ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo date("d-m-Y",strtotime($row['order_date'])); ?></td>
</tr>

<?php } ?>
<?php } else { ?>

<tr>
<td colspan="5">No Orders Found</td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>