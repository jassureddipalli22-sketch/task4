<?php
session_start();
include "db.php";
include "admin_header.php"; 
/* ✅ ADMIN ONLY ACCESS */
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

/* GET PRODUCT */
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");

if (mysqli_num_rows($result) == 0) {
    die("Product not found.");
}

$product = mysqli_fetch_assoc($result);

$message = "";

/* UPDATE PRODUCT */
if (isset($_POST['update_product'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $image = $product['image'];

    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "uploads/" . $image
        );
    }

    $update = mysqli_query($conn,
        "UPDATE products SET
        name='$name',
        price='$price',
        category='$category',
        description='$description',
        image='$image'
        WHERE id='$id'"
    );

    if ($update) {
        header("Location: manage_products.php");
        exit();
    } else {
        $message = "Update failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>
<meta charset="UTF-8">
<title>Edit Product</title>

<link rel="stylesheet" href="style.css">

<style>

body{
font-family:Arial;
background:#f5f5f5;
}

.container{
width:500px;
margin:40px auto;
background:white;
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
width:100%;
padding:12px;
background:#28a745;
color:white;
border:none;
cursor:pointer;
}

img{
width:120px;
display:block;
margin:10px auto;
border-radius:6px;
}

.error{
color:red;
text-align:center;
}

a{
display:block;
text-align:center;
margin-top:15px;
color:#088178;
text-decoration:none;
}

h2{
text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h2>Edit Product</h2>

<?php if($message != "") { ?>
    <p class="error"><?php echo $message; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="name"
    value="<?php echo htmlspecialchars($product['name']); ?>"
    required>

    <input type="number" step="0.01" name="price"
    value="<?php echo $product['price']; ?>"
    required>

    <select name="category">

        <option <?php if($product['category']=="Jeans") echo "selected"; ?>>Jeans</option>
        <option <?php if($product['category']=="Shirts") echo "selected"; ?>>Shirts</option>
        <option <?php if($product['category']=="Tops") echo "selected"; ?>>Tops</option>

    </select>

    <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>

    <img src="uploads/<?php echo $product['image']; ?>">

    <input type="file" name="image">

    <button type="submit" name="update_product">Update Product</button>

</form>

<a href="manage_products.php">⬅ Back to Manage Products</a>

</div>

</body>
</html>