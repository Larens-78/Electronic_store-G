<?php
session_start();
if (empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process payment and save order into database
    unset($_SESSION['cart']);
    header("Location: order-success.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout | ElectroTech</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .form-box { max-width: 500px; margin: 4rem auto; background: var(--card-bg); padding: 2rem; border-radius: 16px; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: #000; color: #fff; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Checkout Details</h2>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" required>
            </div>
            <div class="form-group">
                <label>Shipping Address</label>
                <input type="text" required>
            </div>
            <div class="form-group">
                <label>Card Number</label>
                <input type="text" required placeholder="XXXX-XXXX-XXXX-XXXX">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Place Order</button>
        </form>
    </div>
</body>
</html>