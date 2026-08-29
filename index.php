<?php
// Include database configuration if connecting dynamically
 include('config/database.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroTech | Next-Gen Electronics</title>
    <!-- FontAwesome Icons & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Navigation Header -->
    <header class="navbar">
        <div class="logo">
            <i class="fa-solid fa-microchip logo-icon"></i>
            <span>ElectroTech</span>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="cart.php" class="cart-link"><i class="fa-solid fa-cart-shopping"></i> Cart <span class="badge">3</span></a></li>
                <li><a href="admin/login.php" class="admin-btn">Admin Login</a></li>
            </ul>
        </nav>
        <div class="hamburger">
            <i class="fa-solid fa-bars"></i>
        </div>
    </header>

    <!-- Hero Section with 3D Visual Floating Card -->
    <section class="hero">
        <div class="hero-content">
            <span class="tag">New Arrival 2026</span>
            <h1>Experience Next-Gen Electronics</h1>
            <p>Upgrade your setup with ultra-fast laptops, flagship smartphones, and high-fidelity audio gear.</p>
            <div class="hero-btns">
                <a href="#featured" class="btn btn-primary">Shop Now <i class="fa-solid fa-arrow-right"></i></a>
                <a href="products.php" class="btn btn-secondary">Explore Catalog</a>
            </div>
        </div>
        <div class="hero-3d-wrapper">
            <div class="card-3d" id="heroCard">
                <div class="card-glow"></div>
                <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80" alt="Flagship Laptop" class="hero-img">
                <div class="floating-badge">
                    <i class="fa-solid fa-bolt"></i>
                    <div>
                        <h4>M3 Max Tech</h4>
                        <p>Up to 40% Faster</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Banner -->
    <section class="categories">
        <div class="category-card">
            <i class="fa-solid fa-laptop"></i>
            <h3>Laptops</h3>
            <p>High performance workstations</p>
        </div>
        <div class="category-card">
            <i class="fa-solid fa-mobile-screen-button"></i>
            <h3>Smartphones</h3>
            <p>OLED displays & pro cameras</p>
        </div>
        <div class="category-card">
            <i class="fa-solid fa-headphones"></i>
            <h3>Audio</h3>
            <p>Noise cancelling acoustics</p>
        </div>
        <div class="category-card">
           <i class="fa-solid fa-stopwatch"></i>
            <h3>Wearables</h3>
            <p>Smartwatches & trackers</p>
        </div>
    </section>

    <!-- Featured Products Showcase -->
    <section class="products-section" id="featured">
        <div class="section-title">
            <h2>Featured Gadgets</h2>
            <div class="underline"></div>
        </div>

        <div class="product-grid">

            <!-- Product Card 1: Laptop -->
            <div class="product-card" data-tilt>
                <div class="badge-discount">-15%</div>
                <div class="product-img-container">
                    <img src="img1.jpeg" alt="EARBUDS">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=1" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <button class="action-btn add-cart-btn"><i class="fa-solid fa-cart-plus"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label">Earbuds</span>
                    <h3>Noise Earbuds 3</h3>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                        <span>(4.8)</span>
                    </div>
                    <div class="price-row">
                        <span class="price">1,200.00</span>
                        <span class="old-price">1,499.00</span>
                    </div>
                </div>
            </div>

            <!-- Product Card 2: Smartphone -->
            <div class="product-card" data-tilt>
                <div class="product-img-container">
                    <img src="img2.jpeg" alt="Laptops">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=2" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <button class="action-btn add-cart-btn"><i class="fa-solid fa-cart-plus"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label">Laptops</span>
                    <h3>HP 15pro</h3>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>(5.0)</span>
                    </div>
                    <div class="price-row">
                        <span class="price">50000.00</span>
                    </div>
                </div>
            </div>

            <!-- Product Card 3: Wireless Headphones -->
            <div class="product-card" data-tilt>
                <div class="badge-discount">Hot</div>
                <div class="product-img-container">
                    <img src="img3.jpeg" alt="PowerBank">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=3" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <button class="action-btn add-cart-btn"><i class="fa-solid fa-cart-plus"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label">PowerBank</span>
                    <h3>PowerBank 11</h3>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>
                        <span>(4.2)</span>
                    </div>
                    <div class="price-row">
                        <span class="price">2200.00</span>
                        <span class="old-price">3000.00</span>
                    </div>
                </div>
            </div>

            <!-- Product Card 4: -->
            <div class="product-card" data-tilt>
                <div class="product-img-container">
                    <img src="img4.jpeg" alt="chromebook">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=4" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <button class="action-btn add-cart-btn"><i class="fa-solid fa-cart-plus"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label">Chromebook</span>
                    <h3>Chromebook TOUCH SCREEN</h3>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                        <span>(4.6)</span>
                    </div>
                    <div class="price-row">
                        <span class="price">13999.00</span>
                    </div>
                </div>
                
            </div>
             <!-- Product Card 3:  -->
            <div class="product-card" data-tilt>
                <div class="badge-discount">Hot</div>
                <div class="product-img-container">
                    <img src="img5.jpeg" alt="SmartPhone">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=3" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <button class="action-btn add-cart-btn"><i class="fa-solid fa-cart-plus"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label">SmartPhone</span>
                    <h3>Iphone 17 pro max</h3>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-regular fa-star"></i>
                        <span>(4.2)</span>
                    </div>
                    <div class="price-row">
                        <span class="price">999999.00</span>
                        <span class="old-price">1200000.00</span>
                    </div>
                </div>
            </div>

            <!-- Product Card 4: -->
            <div class="product-card" data-tilt>
                <div class="product-img-container">
                    <img src="img6.jpeg" alt="SmartWatch">
                    <div class="overlay-actions">
                        <a href="product-details.php?id=4" class="action-btn"><i class="fa-solid fa-eye"></i></a>
                        <button class="action-btn add-cart-btn"><i class="fa-solid fa-cart-plus"></i></button>
                    </div>
                </div>
                <div class="product-info">
                    <span class="category-label">SmartWatch</span>
                    <h3>Apple series 11</h3>
                    <div class="rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                        <span>(4.6)</span>
                    </div>
                    <div class="price-row">
                        <span class="price">13999.00</span>
                    </div>
                </div>
                
            </div>

        </div>
    </section>

    <!-- Notification Toast -->
    <div id="toast" class="toast"><i class="fa-solid fa-circle-check"></i> Added to Cart!</div>

    <footer>
        <p>&copy; 2026 ElectroTech Store. Built with PHP & MySQL.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>