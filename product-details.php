<?php
require_once 'includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

// Fetch Product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// Fetch Images
$stmtImg = $pdo->prepare("SELECT image_path, is_main FROM product_images WHERE product_id = ? ORDER BY is_main DESC, id ASC");
$stmtImg->execute([$id]);
$images = $stmtImg->fetchAll();

if (!$product) {
    die("Product not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | Om Rudraksh Ratan Kendra</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="index.php">ॐ Om Rudraksh</a></div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php" class="active">Our Products</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
    </nav>

    <div class="breadcrumb">
        <a href="index.php">Home</a> > <a href="products.php">Products</a> > <span><?= htmlspecialchars($product['name']) ?></span>
    </div>

    <section class="product-details-container">
        <div class="product-gallery">
            <div class="main-image">
                <?php $mainImg = count($images) > 0 ? $images[0]['image_path'] : 'images/placeholder.jpg'; ?>
                <img id="main-product-img" src="<?= htmlspecialchars($mainImg) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="thumbnails" id="product-thumbnails">
                <?php foreach($images as $index => $img): ?>
                    <img src="<?= htmlspecialchars($img['image_path']) ?>" class="thumbnail-img <?= $index === 0 ? 'active' : '' ?>" data-src="<?= htmlspecialchars($img['image_path']) ?>" alt="Thumbnail">
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="product-info">
            <h1 id="product-title"><?= htmlspecialchars($product['name']) ?></h1>
            <p class="product-category" id="product-category"><?= htmlspecialchars($product['category']) ?></p>
            
            <div class="product-description">
                <h3>Product Details</h3>
                <p id="product-desc"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>
            
            <div class="purchase-actions">
                <a href="https://wa.me/919927609005?text=Hi,%20I'm%20interested%20in%20purchasing%20<?= urlencode($product['name']) ?>" target="_blank" class="btn-primary"><i class="fab fa-whatsapp"></i> Enquire on WhatsApp</a>
                <a href="contact.html" class="btn-outline">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- Footer same as index.php -->
    <footer>
        <div class="footer-container">
            <div class="footer-about">
                <h3>Om Rudraksh Kendra</h3>
                <p>Opposite hotel Aastha, near Radha Krishna Temple, Railway Road, Haridwar 249407</p>
            </div>
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="products.php">Shop</a>
                <a href="about.html">About</a>
                <a href="contact.html">Contact</a>
            </div>
            <div class="footer-social">
                <a href="https://www.facebook.com/share/18Q2Xt2ScJ/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/om_rudraksh_ratan_kendra?igsh=MXB6a214dDdqM2g1Yw==" target="_blank"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </footer>

    <script>
        const mainImg = document.getElementById('main-product-img');
        const thumbnails = document.querySelectorAll('.thumbnail-img');
        thumbnails.forEach(thumb => {
            thumb.addEventListener('click', function() {
                mainImg.src = this.getAttribute('data-src');
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
