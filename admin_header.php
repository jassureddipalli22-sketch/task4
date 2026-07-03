<?php
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<style>
.admin-navbar{
    background:#088178;
    padding:15px 25px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
    font-family:Arial;
}

.admin-navbar .logo{
    font-size:20px;
    font-weight:bold;
}

.admin-navbar .menu a{
    color:white;
    text-decoration:none;
    margin:0 12px;
    font-size:15px;
}

.admin-navbar .menu a:hover{
    text-decoration:underline;
}

.logout-btn{
    background:red;
    padding:6px 12px;
    border-radius:5px;
}
</style>

<div class="admin-navbar">

    <div class="logo">
        Admin Panel
    </div>

    <div class="menu">
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_products.php">Products</a>
        <a href="add_product.php">Add Product</a>
        <a href="user-details.php">Users</a>
        <a href="admin-cart.php">Orders</a>
    </div>

    <div>
        <a class="logout-btn" href="admin_logout.php">Logout</a>
    </div>

</div>