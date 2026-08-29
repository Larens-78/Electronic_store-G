<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }
include('../config/database.php');

$id = intval($_GET['id']);
$product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . basename($image));
        $conn->query("UPDATE products SET name='$name', price='$price', category='$category', description='$description', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', price='$price', category='$category', description='$description' WHERE id=$id");
    }

    header("Location: products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .form-box { max-width: 600px; margin: 2rem auto; background: var(--card-bg); padding: 2rem; border-radius: 16px; }
        .input-field { width: 100%; padding: 10px; margin: 10px 0; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: #000; color: #fff; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Edit Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?php echo $product['name']; ?>" class="input-field" required>
            <input type="text" name="price" value="<?php echo $product['price']; ?>" class="input-field" required>
            <input type="text" name="category" value="<?php echo $product['category']; ?>" class="input-field" required>
            <textarea name="description" class="input-field" rows="4"><?php echo $product['description']; ?></textarea>
            <input type="file" name="image" class="input-field">
            <button type="submit" class="btn btn-primary" style="width: 100%;">Update Product</button>
        </form>
    </div>
</body>
</html>