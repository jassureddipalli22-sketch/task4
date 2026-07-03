<?php
include "db.php";

if(isset($_POST['email'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Check if already subscribed
    $check = mysqli_query($conn, "SELECT * FROM newsletter WHERE email='$email'");

    if(mysqli_num_rows($check) > 0){

        echo "<script>
        alert('Email already subscribed!');
        window.history.back();
        </script>";

    }else{

        mysqli_query($conn, "INSERT INTO newsletter(email) VALUES('$email')");

        echo "<script>
        alert('Thank you for subscribing!');
        window.location='home.php';
        </script>";
    }

}else{

    header("Location: home.php");
    exit();

}
?>