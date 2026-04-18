<?php
require_once 'includes/db.php';

$stmt = $pdo->query("
    SELECT p.id, p.name, p.category, 
           (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
    FROM products p
");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products | Om Rudraksh Ratan Kendra</title>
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

    <div class="page-header" style="margin-top: 80px; padding: 60px 20px; text-align: center; background: linear-gradient(135deg, rgba(249,115,22,0.05), rgba(255,255,255,1));">
        <h1 style="font-size:2.8rem; color:var(--text-dark); margin-bottom:10px;">All Products</h1>
        <p style="color:var(--text-light); font-size:1.1rem;">Browse our spiritually enriched authentic collections</p>
    </div>

    <section class="products-section">
        <div class="product-grid" id="all-products-grid" style="margin-top:40px;">
            <?php foreach($products as $product): ?>
                <div class="product-card" onclick="window.location.href='product-details.php?id=<?= $product['id'] ?>'">
                    <img src="<?= htmlspecialchars($product['main_image'] ?: 'images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <a href="product-details.php?id=<?= $product['id'] ?>" class="btn-outline">View Details</a>
                </div>
            <?php endforeach; ?>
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
</body>
</html>
