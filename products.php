<?php
include('config/database.php');

$query = "SELECT * FROM products";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products | ElectroTech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="navbar">
        <div class="logo"><i class="fa-solid fa-microchip logo-icon"></i> ElectroTech</div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php" class="active">Products</a></li>
                <li><a href="cart.php">Cart</a></li>
            </ul>
        </nav>
    </header>

    <section class="products-section">
        <div class="section-title">
            <h2>Explore Electronic Catalog</h2>
            <div class="underline"></div>
        </div>

        <div class="product-grid">
            <?php 
            if($result && $result->num_rows > 0):
                while($row = $result->fetch_assoc()): 
            ?>
            <div class="product-card">
                <div class="product-img-container">
                    <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=<?php echo $row['id']; ?>" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <a href="cart.php?action=add&id=<?php echo $row['id']; ?>" class="action-btn"><i class="fa-solid fa-cart-plus"></i></a>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label"><?php echo $row['category']; ?></span>
                    <h3><?php echo $row['name']; ?></h3>
                    <div class="price-row">
                        <span class="price">$<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
                <p style="text-align: center; grid-column: 1/-1;">No products found in the database.</p>
            <?php endif; ?>
        </div>
    </section>

</body>
</html>