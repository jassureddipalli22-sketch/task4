<?php
session_start();
include "db.php";
include "admin_header.php"; 
/* ✅ ADMIN ONLY ACCESS */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* FETCH PRODUCTS */
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Products</title>

<link rel="stylesheet" href="style.css">

<style>

body{
font-family:Arial;
background:#f5f5f5;
margin:20px;
}

h2{
text-align:center;
margin-bottom:20px;
color:#088178;
}

table{
width:100%;
border-collapse:collapse;
background:#fff;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

th,td{
border:1px solid #ddd;
padding:12px;
text-align:center;
}

th{
background:#088178;
color:#fff;
}

img{
width:80px;
height:80px;
object-fit:cover;
border-radius:5px;
}

a{
text-decoration:none;
padding:6px 12px;
border-radius:5px;
color:#fff;
margin:2px;
display:inline-block;
}

.edit{
background:#007bff;
}

.delete{
background:#dc3545;
}

.add-btn{
display:inline-block;
margin-bottom:20px;
padding:10px 15px;
background:#088178;
color:white;
border-radius:5px;
text-decoration:none;
}

.top-bar{
text-align:center;
margin-bottom:20px;
}

</style>

</head>

<body>

<h2>Manage Products</h2>

<div class="top-bar">

<a href="add_product.php" class="add-btn">➕ Add Product</a>

<a href="admin_dashboard.php" class="add-btn" style="background:#333;">
⬅ Back to Dashboard
</a>

</div>

<table>

<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Description</th>
<th>Actions</th>
</tr>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>
<img src="uploads/<?php echo $row['image']; ?>">
</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['description']; ?></td>

<td>

<a class="edit"
href="edit_product.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_products.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this product?');">
Delete
</a>

</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="7">No Products Found</td>
</tr>

<?php } ?>

</table>

</body>
</html>