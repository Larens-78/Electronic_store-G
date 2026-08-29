<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body style="padding: 4rem 8%;">
    <h1>Admin Dashboard</h1>
    <div style="margin-top: 2rem; display: flex; gap: 1rem;">
        <a href="products.php" class="btn btn-primary">Manage Products</a>
        <a href="add_product.php" class="btn btn-secondary">Add New Product</a>
        <a href="logout.php" class="btn btn-secondary" style="border-color: var(--accent);">Logout</a>
    </div>
</body>
</html>