<?php
session_start();
include "db.php";
include "admin_header.php"; 
/* ✅ ADMIN ONLY ACCESS */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

/* ✅ ADD PRODUCT LOGIC */
if (isset($_POST['add_product'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image = "";

    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . basename($_FILES["image"]["name"]);

        move_uploaded_file(
            $_FILES["image"]["tmp_name"],
            "uploads/" . $image
        );
    }

    $sql = "INSERT INTO products (name, price, category, description, image)
            VALUES ('$name', '$price', '$category', '$description', '$image')";

    if (mysqli_query($conn, $sql)) {
        $message = "Product Added Successfully!";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Add Product</title>

<link rel="stylesheet" href="style.css">

<style>
body{
    font-family:Arial;
    background:#f5f5f5;
}

.container{
    width:500px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px #ccc;
}

input, textarea, select{
    width:100%;
    padding:12px;
    margin:10px 0;
}

button{
    padding:12px;
    width:100%;
    background:green;
    color:white;
    border:none;
    cursor:pointer;
}

.success{
    color:green;
    font-weight:bold;
    text-align:center;
}
</style>

</head>

<body>

<div class="container">

<h2 align-text="center">Add Product</h2>

<?php if ($message != "") { ?>
    <p class="success"><?php echo $message; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Product Name" required>

    <input type="number" step="0.01" name="price" placeholder="Price" required>

    <select name="category">
        <option>Jeans</option>
        <option>Shirts</option>
        <option>Tops</option>
    </select>

    <textarea name="description" placeholder="Description"></textarea>

    <input type="file" name="image" required>

    <button type="submit" name="add_product">Add Product</button>

</form>

</div>

</body>
</html>