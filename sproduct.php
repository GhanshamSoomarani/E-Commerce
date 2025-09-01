<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $sizes = explode(",", $product['sizes']);
        $stock = intval($product['stock']);
    } else {
        die("Product not found.");
    }
} else {
    die("No product selected.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - Elvora</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include "navbar.php"; ?>

    <section id="prodetails" class="section-p1">

        <div class="single-pro-image">
            <img src="<?= $product['image'] ?>" width="100%" id="MainImg" alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="small-img-group">
                <?php if (!empty($product['image'])): ?>
                    <div class="small-img-col">
                        <img src="<?= $product['image'] ?>" width="100%" class="small-img">
                    </div>
                <?php endif; ?>
                <?php if (!empty($product['image2'])): ?>
                    <div class="small-img-col">
                        <img src="<?= $product['image2'] ?>" width="100%" class="small-img">
                    </div>
                <?php endif; ?>
                <?php if (!empty($product['image3'])): ?>
                    <div class="small-img-col">
                        <img src="<?= $product['image3'] ?>" width="100%" class="small-img">
                    </div>
                <?php endif; ?>
                <?php if (!empty($product['image4'])): ?>
                    <div class="small-img-col">
                        <img src="<?= $product['image4'] ?>" width="100%" class="small-img">
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="single-pro-details">
            <h6>Home / <?= htmlspecialchars($product['brand']) ?></h6>
            <h4><?= htmlspecialchars($product['name']) ?></h4>
            <h2>$<?= $product['price'] ?></h2>

            <form method="post" action="add_to_cart.php">
                <select name="size" required>
                    <option value="">Select Size</option>
                    <?php foreach ($sizes as $size): ?>
                        <option value="<?= htmlspecialchars($size) ?>"><?= htmlspecialchars($size) ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="id" value="<?= $product['id'] ?>">

                <p>Available Stock: <strong><?= $stock ?></strong></p>

                <?php if ($stock > 0): ?>
                    <input type="number" name="qty" value="1" min="1" max="<?= $stock ?>">
                    <button type="submit" class="normal">Add To Cart</button>
                <?php else: ?>
                    <p style="color:red;">Out of stock</p>
                <?php endif; ?>
            </form>


            <h4>Product Details</h4>
            <span>
                <?= nl2br(htmlspecialchars($product['description'])) ?>
            </span>
        </div>
    </section>

    <section id="product1" class="section-p1">
        <h2>New Arrivals</h2>
        <p>Summer Collection New Modern Design</p>
        <div class="pro-container">
            <?php
            $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 4";
            $latest = $conn->query($sql);
            while ($row = $latest->fetch_assoc()):
            ?>
                <div class="pro" onclick="window.location.href='sproduct.php?id=<?= $row['id'] ?>';">
                    <img src="<?= $row['image'] ?>" alt="<?= htmlspecialchars($row['name']) ?>">
                    <div class="des">
                        <span><?= htmlspecialchars($row['brand']) ?></span>
                        <h5><?= htmlspecialchars($row['name']) ?></h5>
                        <div class="star">
                            <?php for ($s = 0; $s < 5; $s++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        </div>
                        <h4>$<?= $row['price'] ?></h4>
                    </div>
                    <a href="add_to_cart.php?id=<?= $row['id'] ?>"><i class="fal fa-shopping-cart cart"></i></a>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <?php include "footer.php"; ?>

    <script>
        const MainImg = document.getElementById('MainImg');
        const smallImgs = document.querySelectorAll('.small-img');
        smallImgs.forEach(img => {
            img.addEventListener("click", () => {
                MainImg.src = img.src;
            });
        });
    </script>
    <script src="script.js"></script>
</body>

</html>