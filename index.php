<?php
session_start();
include("config.php");
$currentPage = basename($_SERVER['PHP_SELF']);

$featured = $conn->query("SELECT * FROM products ORDER BY id DESC LIMIT 8");
$newArrivals = $conn->query("SELECT * FROM products ORDER BY id ASC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elvora</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include "navbar.php"; ?>

    <section id="hero">
        <h4>Trade-in-offer</h4>
        <h2>Super value deals</h2>
        <h1>On all products</h1>
        <p>Save more with coupons & up to 70% off!</p>
        <button onclick="window.location.href='shop.php'">Shop Now</button>
    </section>

    <section id="feature" class="section-p1">
        <div class="fe-box"><img src="img/features/f1.png" alt="">
            <h6>Free Shipping</h6>
        </div>
        <div class="fe-box"><img src="img/features/f2.png" alt="">
            <h6>Online Order</h6>
        </div>
        <div class="fe-box"><img src="img/features/f3.png" alt="">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box"><img src="img/features/f4.png" alt="">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box"><img src="img/features/f5.png" alt="">
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box"><img src="img/features/f6.png" alt="">
            <h6>24/7 Support</h6>
        </div>
    </section>

    <section id="product1" class="section-p1">
        <h2>Featured Products</h2>
        <p>Summer Collection New Modern Design</p>
        <div class="pro-container">
            <?php while ($row = $featured->fetch_assoc()): ?>
                <div class="pro" onclick="window.location.href='sproduct.php?id=<?= $row['id'] ?>';">
                    <img src="<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
                    <div class="des">
                        <div class="des" style="display:flex; justify-content:space-between; align-items:center;">
                            <span><?= htmlspecialchars($row['brand']) ?></span>
                            <span style="font-size:14px; color:<?= $row['stock'] > 0 ? 'green' : 'red' ?>;">
                                Stock: <?= $row['stock'] ?>
                            </span>
                        </div>

                        <h5><?= htmlspecialchars($row['name']) ?></h5>
                        <div class="star">
                            <?php for ($s = 0; $s < 5; $s++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        </div>
                        <h4>$<?= $row['price'] ?></h4>
                    </div>
                    <a href="cart.php?add=<?= $row['id'] ?>"><i class="fal fa-shopping-cart cart"></i></a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section id="banner" class="section-p1">
        <h4>Repair Services </h4>
        <h2>Up to <span>70% off</span> All T-Shirts & Accessories</h2>
        <button class="normal">Explore More</button>
    </section>

    <section id="product1" class="section-p1">
        <h2>New Arrivals</h2>
        <p>Summer Collection New Modern Design</p>
        <div class="pro-container">
            <?php while ($row = $newArrivals->fetch_assoc()): ?>
                <div class="pro" onclick="window.location.href='sproduct.php?id=<?= $row['id'] ?>';">
                    <img src="<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
                    <div class="des">
                        <div class="des" style="display:flex; justify-content:space-between; align-items:center;">
                            <span><?= htmlspecialchars($row['brand']) ?></span>
                            <span style="font-size:14px; color:<?= $row['stock'] > 0 ? 'green' : 'red' ?>;">
                                Stock: <?= $row['stock'] ?>
                            </span>
                        </div>

                        <h5><?= htmlspecialchars($row['name']) ?></h5>
                        <div class="star">
                            <?php for ($s = 0; $s < 5; $s++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        </div>
                        <h4>$<?= $row['price'] ?></h4>
                    </div>
                    <a href="cart.php?add=<?= $row['id'] ?>"><i class="fal fa-shopping-cart cart"></i></a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section id="sm-banner" class="section-p1">
        <div class="banner-box">
            <h4>crazy deals</h4>
            <h2>Buy 1 get 1 free</h2>
            <span>The best classic dress is on sale at Elvora</span>
            <button class="white">Learn More</button>
        </div>
        <div class="banner-box banner-box2">
            <h4>spring/summer</h4>
            <h2>upcoming season</h2>
            <span>The best classic dress is on sale at Elvora</span>
            <button class="white">Collection</button>
        </div>
    </section>

    <section id="banner3">
        <div class="banner-box">
            <h2>SEASONAL SALE</h2>
            <h3>Winter Collection -50% OFF</h3>
        </div>
        <div class="banner-box banner-box2">
            <h2>NEW COLLECTION</h2>
            <h3>Spring / Summer 2025</h3>
        </div>
        <div class="banner-box banner-box3">
            <h2>TRENDING NOW</h2>
            <h3>Exclusive Accessories</h3>
        </div>
    </section>

    <section id="newsletter" class="section-p1">
        <div class="newstext">
            <h4>Sign Up For Newsletters</h4>
            <p>Get email updates about our latest shop and <span>special offers.</span></p>
        </div>
        <div class="form">
            <input type="email" placeholder="Your email address">
            <button class="normal">Sign Up</button>
        </div>
    </section>

    <?php include "footer.php"; ?>

    <script src="script.js"></script>
</body>

</html>