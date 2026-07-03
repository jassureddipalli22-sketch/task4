<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {

    $cart_id = (int)$_GET['id'];

    mysqli_query($conn,
        "DELETE FROM cart
         WHERE id='$cart_id'"
    );
}

header("Location: cart.php");
exit();
?>