<?php
session_start();
include "db.php";
include "admin_header.php"; 
/* ✅ ADMIN ONLY */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

/* FETCH USERS */
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>User Details</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="admin.css">

<style>

body{
font-family:Arial;
background:#f5f5f5;
}

.container{
padding:20px;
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
padding:12px;
text-align:center;
border:1px solid #ddd;
}

th{
background:#088178;
color:white;
}

.delete-btn{
background:red;
color:white;
padding:6px 10px;
border:none;
cursor:pointer;
border-radius:5px;
}

</style>

</head>

<body>

<section class="container">

<h2>Registered Users</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php if(mysqli_num_rows($result) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>

<td>
<a class="delete-btn"
href="delete_user.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this user?');">
Delete
</a>
</td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="4">No Users Found</td>
</tr>

<?php } ?>

</table>

</section>

</body>
</html>