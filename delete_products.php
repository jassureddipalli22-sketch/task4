<?php
session_start();
include "db.php";


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* CHECK ID */
if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$id = intval($_GET['id']);

/* GET PRODUCT IMAGE */
$result = mysqli_query($conn, "SELECT image FROM products WHERE id='$id'");

if (mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    /* DELETE IMAGE FILE */
    if (!empty($row['image']) && file_exists("uploads/" . $row['image'])) {
        unlink("uploads/" . $row['image']);
    }

    /* DELETE PRODUCT FROM DB */
    mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
}

/* REDIRECT BACK */
header("Location: manage_products.php");
exit();
?>