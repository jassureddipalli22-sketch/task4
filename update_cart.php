<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['update_cart'])) {

    $cart_id = (int)$_POST['cart_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity < 1) {
        $quantity = 1;
    }

    mysqli_query($conn,
        "UPDATE cart
         SET quantity='$quantity'
         WHERE id='$cart_id'"
    );
}

header("Location: cart.php");
exit();
?>