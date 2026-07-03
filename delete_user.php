<?php
session_start();
include "db.php";

/* ✅ ADMIN ONLY ACCESS */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* CHECK ID */
if (!isset($_GET['id'])) {
    header("Location: user-details.php");
    exit();
}

$id = intval($_GET['id']);

/* PREVENT DELETING ADMIN (OPTIONAL SAFETY) */
$check = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($check);

if ($user && strtolower($user['email']) == "admin123@gmail.com") {
    die("You cannot delete admin account!");
}

/* DELETE USER */
mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

/* REDIRECT BACK */
header("Location: user-details.php");
exit();
?>