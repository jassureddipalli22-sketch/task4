<?php
session_start();
include "db.php";
include "admin_header.php"; 
/* ADMIN ONLY */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* GET ORDERS */
$sql = "SELECT orders.*, users.name 
        FROM orders 
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Admin Orders</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">

<style>
body{
font-family:Arial;
background:#f5f5f5;
}

.container{
padding:20px;
}

h2{
text-align:center;
color:#088178;
margin-bottom:20px;
}

.order-box{
background:white;
padding:15px;
margin-bottom:15px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.status{
font-weight:bold;
color:orange;
}

.btn{
padding:8px 12px;
background:green;
color:white;
border:none;
cursor:pointer;
border-radius:5px;
}
</style>

</head>

<body>

<?php include "admin_header.php"; ?>

<div class="container">

<h2>Orders Received</h2>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="order-box">

<h3>Order #<?php echo $row['id']; ?></h3>

<p><b>Customer:</b> <?php echo $row['name']; ?></p>

<p><b>Total:</b> ₹<?php echo $row['total_amount']; ?></p>

<p class="status">
Status: <?php echo $row['status']; ?>
</p>

<a class="btn"
href="update_order_status.php?id=<?php echo $row['id']; ?>">
Mark Delivered
</a>

</div>

<?php } ?>

<?php } else { ?>

<p>No Orders Found</p>

<?php } ?>

</div>

</body>
</html>