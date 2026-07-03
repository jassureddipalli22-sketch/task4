<?php
session_start();
include "db.php";

if(isset($_POST['product_id'])){

    $product_id = (int)$_POST['product_id'];
    $user_id = $_SESSION['user_id'];

    if(!$user_id){
        die("Login required");
    }

    $check = mysqli_query($conn, "SELECT id FROM products WHERE id='$product_id'");

    if(mysqli_num_rows($check) > 0){

        $cart = mysqli_query($conn, "SELECT * FROM cart 
                    WHERE user_id='$user_id' AND product_id='$product_id'");

        if(mysqli_num_rows($cart) > 0){

            mysqli_query($conn, "UPDATE cart 
                SET quantity = quantity + 1 
                WHERE user_id='$user_id' AND product_id='$product_id'");

        }else{

            mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity)
                VALUES ('$user_id', '$product_id', 1)");
        }

        header("Location: cart.php");
        exit();

    }else{
        echo "Product not found";
    }

}else{
    header("Location: shop.php");
    exit();
}
?>