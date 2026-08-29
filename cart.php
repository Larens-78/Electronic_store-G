<?php
session_start();
include('config/database.php');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_GET['action']) && $_GET['action'] == 'add') {
    $id = intval($_GET['id']);
    $_SESSION['cart'][$id] = isset($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id] + 1 : 1;
    header("Location: cart.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $id = intval($_GET['id']);
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart | ElectroTech</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .cart-table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
        .cart-table th, .cart-table td { padding: 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: left; }
        .cart-container { padding: 4rem 8%; }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="logo"><i class="fa-solid fa-microchip logo-icon"></i> ElectroTech</div>
        <nav><ul class="nav-links"><li><a href="index.php">Home</a></li><li><a href="products.php">Products</a></li></ul></nav>
    </header>

    <div class="cart-container">
        <h2>Your Shopping Cart</h2>
        <?php if (!empty($_SESSION['cart'])): ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                $ids = implode(',', array_keys($_SESSION['cart']));
                $result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
                while ($row = $result->fetch_assoc()):
                    $qty = $_SESSION['cart'][$row['id']];
                    $subtotal = $row['price'] * $qty;
                    $grand_total += $subtotal;
                ?>
                <tr>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $qty; ?></td>
                    <td>$<?php echo number_format($row['price'], 2); ?></td>
                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                    <td><a href="cart.php?action=remove&id=<?php echo $row['id']; ?>" style="color:var(--accent);"><i class="fa-solid fa-trash"></i></a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <h3 style="margin-top: 2rem; text-align: right;">Grand Total: $<?php echo number_format($grand_total, 2); ?></h3>
        <div style="text-align: right; margin-top: 1rem;">
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>
        <?php else: ?>
            <p style="margin-top: 2rem;">Your cart is empty. <a href="products.php" style="color:var(--primary);">Go Shopping</a></p>
        <?php endif; ?>
    </div>

</body>
</html>