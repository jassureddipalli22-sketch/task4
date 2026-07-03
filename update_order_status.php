<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin-cart.php");
    exit();
}

$id = intval($_GET['id']);

mysqli_query($conn,
"UPDATE orders SET status='Delivered' WHERE id='$id'");

header("Location: admin-cart.php");
exit();
?>