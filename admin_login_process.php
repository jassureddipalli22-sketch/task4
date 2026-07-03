<?php
session_start();
require_once __DIR__ . "/db.php";

$email = trim($_POST['email']);
$password = $_POST['password'];

$sql = "SELECT * FROM admin WHERE email = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) == 1) {

    $admin = mysqli_fetch_assoc($result);

    if (password_verify($password, $admin['password'])) {

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];

        header("Location: dashboard.php");
        exit();

    } else {
        die("Password verification failed.");
    }

} else {
    die("Admin email not found.");
}
?>