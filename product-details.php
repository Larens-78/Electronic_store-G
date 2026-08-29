<?php
include('config/database.php');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM products WHERE id = $id";
$result = $conn->query($query);
$product = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product ? $product['name'] : 'Product Details'; ?> | ElectroTech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .details-container { display: flex; gap: 3rem; padding: 4rem 8%; }
        .details-img { flex: 1; max-width: 500px; border-radius: 20px; width: 100%; }
        .details-info { flex: 1; }
        .details-info h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .details-info .price { font-size: 2rem; color: var(--primary); margin-bottom: 1.5rem; }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="logo"><i class="fa-solid fa-microchip logo-icon"></i> ElectroTech</div>
        <nav><ul class="nav-links"><li><a href="index.php">Home</a></li><li><a href="products.php">Products</a></li></ul></nav>
    </header>

    <?php if($product): ?>
    <div class="details-container">
        <img class="details-img" src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
        <div class="details-info">
            <span class="category-label"><?php echo $product['category']; ?></span>
            <h1><?php echo $product['name']; ?></h1>
            <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
            <p style="color: var(--text-sub); margin-bottom: 2rem;"><?php echo $product['description']; ?></p>
            <a href="cart.php?action=add&id=<?php echo $product['id']; ?>" class="btn btn-primary"><i class="fa-solid fa-cart-shopping"></i> Add To Cart</a>
        </div>
    </div>
    <?php else: ?>
        <p style="padding: 4rem; text-align: center;">Product not found.</p>
    <?php endif; ?>

</body>
</html>