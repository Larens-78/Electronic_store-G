<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: login.php"); 
    exit(); 
}

include('../config/database.php');

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = trim($_POST['name']);
    $price       = trim($_POST['price']);
    $category    = trim($_POST['category']);
    $description = trim($_POST['description']);
    
    // Check if target directory exists; create if missing
    $uploadDir = "../uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Process image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageOriginalName = basename($_FILES['image']['name']);
        $imageExtension    = strtolower(pathinfo($imageOriginalName, PATHINFO_EXTENSION));
        
        // Generate a unique filename to avoid overwriting existing images
        $newImageName   = time() . '_' . uniqid() . '.' . $imageExtension;
        $targetFilePath = $uploadDir . $newImageName;

        // Validate image format
        $allowedTypes = array('jpg', 'jpeg', 'png', 'webp', 'gif');
        if (in_array($imageExtension, $allowedTypes)) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFilePath)) {
                
                // Prepared Statement to safely insert data into MySQL
                $stmt = $conn->prepare("INSERT INTO products (name, price, category, description, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sdsss", $name, $price, $category, $description, $newImageName);
                
                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: products.php");
                    exit();
                } else {
                    $error = "Database Error: " . $conn->error;
                }
            } else {
                $error = "Failed to upload image file. Check folder permissions for 'uploads/'.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, WEBP & GIF file formats are allowed.";
        }
    } else {
        $error = "Please upload a valid product image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | ElectroTech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            background-color: var(--bg-dark);
            color: #fff;
            padding: 2rem 8%;
        }
        .form-box { 
            max-width: 600px; 
            margin: 2rem auto; 
            background: var(--card-bg); 
            padding: 2.5rem; 
            border-radius: 20px; 
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5);
        }
        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding-bottom: 1rem;
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85rem;
            color: var(--text-sub);
        }
        .input-field { 
            width: 100%; 
            padding: 12px 16px; 
            border-radius: 10px; 
            border: 1px solid rgba(255, 255, 255, 0.15); 
            background: #0a0f1d; 
            color: #fff; 
            font-size: 0.95rem;
            outline: none;
        }
        .input-field:focus {
            border-color: var(--primary);
        }
        .alert-error {
            background: rgba(255, 0, 127, 0.15);
            border: 1px solid var(--accent);
            color: #ff4d94;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
        }
    </style>
</head>
<body>

    <div class="form-box">
        <div class="form-header">
            <h2><i class="fa-solid fa-plus-circle" style="color: var(--primary);"></i> Add New Product</h2>
            <a href="products.php" class="btn btn-secondary" style="padding: 6px 16px; font-size: 0.85rem;">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" placeholder="e.g. MacBook Pro 16-Inch" class="input-field" required>
            </div>

            <div class="form-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="price" placeholder="e.g. 1299.99" class="input-field" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" placeholder="e.g. Laptops, Smartphones, Audio" class="input-field" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" placeholder="Write item specs and description..." class="input-field" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" class="input-field" accept="image/*" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                <i class="fa-solid fa-floppy-disk"></i> Save Product
            </button>
        </form>
    </div>

</body>
</html>