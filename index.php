<?php
require_once 'includes/db.php';

// Auto-seed for first run if products table is empty
$stmtCheck = $pdo->query("SELECT COUNT(*) FROM products");
if ($stmtCheck->fetchColumn() == 0) {
    $seedProducts = [
        ['name'=>"Premium 5 Mukhi Rudraksha",'category'=>"Rudraksha",'description'=>"Authentic Himalayan 5 Mukhi Rudraksha. Known for bringing peace of mind.",'images'=>["images/rudraksha.png", "images/rudraksha_1_1776371733395.png", "images/rudraksha_2_1776371748615.png", "images/rudraksha_3_1776371769690.png"]],
        ['name'=>"Natural Blue Sapphire",'category'=>"Stone",'description'=>"Certified natural Blue Sapphire gemstone for astrological benefits. Provides mental clarity and good luck.",'images'=>["images/stone.png", "images/stone_1_1776371788455.png", "images/stone_2_1776371806264.png", "images/stone_3_1776371823637.png"]],
        ['name'=>"Ashtadhatu Hanuman Murti",'category'=>"Ashtadhatu murtiv",'description'=>"Divine Ashtadhatu murti crafted with traditional precision. Bring blessings to your household.",'images'=>["images/murti.png", "images/murti_1_1776371842447.png", "images/murti_2_1776371860076.png", "images/murti_3_1776371873631.png"]],
        ['name'=>"Tiger Eye Healing Bracelet",'category'=>"Bracelets",'description'=>"Elegant healing stone bracelet made from natural Tiger Eye beads. Used for courage and protection.",'images'=>["images/bracelet.png", "images/bracelet_1.jpg", "images/bracelet_2.jpg", "images/bracelet_3.jpg"]],
        ['name'=>"Dakshinavarti Pooja Shankh",'category'=>"Shankh",'description'=>"Original right-handed Shankh for auspicious rituals.",'images'=>["images/shankh.png", "images/shankh_1.jpg", "images/shankh.png", "images/shankh.png"]],
        ['name'=>"Shree Yantra (Gold Plated)",'category'=>"Yantra",'description'=>"Powerful Shree Yantra for wealth, success, and eliminating negative energies.",'images'=>["images/yantra.png", "images/yantra.png", "images/yantra.png", "images/yantra.png"]],
        ['name'=>"Tulsi & Rudraksha 108 Mala",'category'=>"Mala",'description'=>"108 bead mala combining sacred Tulsi and Rudraksha for immense spiritual growth.",'images'=>["images/mala.png", "images/mala_2.jpg", "images/mala_3.jpg", "images/mala.png"]],
        ['name'=>"Raw Pyrite Wealth Cluster",'category'=>"Pyrite",'description'=>"Raw pyrite clusters to attract wealth. Keep this near your workstation or locker.",'images'=>["images/pyrite.png", "images/pyrite_1.jpg", "images/pyrite_2.jpg", "images/pyrite_3.jpg"]],
        ['name'=>"Turkish Evil Eye Wall Hanging",'category'=>"Evil eyes",'description'=>"Beautiful amulet hanging to protect your home from bad energies.",'images'=>["images/evileye.png", "images/evileye.png", "images/evileye.png", "images/evileye.png"]],
    ];
    foreach($seedProducts as $p) {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, description) VALUES (?, ?, ?)");
        $stmt->execute([$p['name'], $p['category'], $p['description']]);
        $pId = $pdo->lastInsertId();
        foreach($p['images'] as $idx => $img) {
            $isMain = ($idx === 0) ? 1 : 0;
            $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_main) VALUES (?,?,?)")->execute([$pId, $img, $isMain]);
        }
    }
}

// Fetch products for frontend
$stmt = $pdo->query("
    SELECT p.id, p.name, p.category, 
           (SELECT image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
    FROM products p
    LIMIT 6
");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Om Rudraksh Ratan Kendra | Premium Spiritual Collections</title>
    <meta name="description" content="Authentic Rudraksha, Gemstones, and spiritual items.">
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="index.php">ॐ Om Rudraksh</a></div>
        <ul class="nav-links">
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="products.php">Our Products</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="contact.html">Contact</a></li>
        </ul>
        <div class="menu-toggle" id="mobile-menu"><i class="fas fa-bars"></i></div>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <h1>Awaken Your <span>Spiritual Energy</span></h1>
            <p>Discover 100% Authentic Rudraksha, Certified Stones, and Divine Essentials to bring peace and prosperity into your life.</p>
            <div style="display:flex; justify-content:center; gap:20px;">
                <a href="products.php" class="btn-primary">View Collection</a>
                <a href="#explore" class="btn-outline">Learn More</a>
            </div>
        </div>
    </header>

    <section class="featured-categories" id="explore">
        <div class="section-heading">
            <h2>Divine Collections</h2>
            <p>Our Most Premium Artifacts</p>
        </div>
        <div class="category-grid">
            <?php foreach($products as $product): ?>
                <div class="product-card" onclick="window.location.href='product-details.php?id=<?= $product['id'] ?>'">
                    <img src="<?= htmlspecialchars($product['main_image'] ?: 'images/placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                    <h3><?= htmlspecialchars($product['name']) ?></h3>
                    <a href="product-details.php?id=<?= $product['id'] ?>" class="btn-outline">View Details</a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="instagram-insights">
        <div class="section-heading">
            <h2>Spiritual Insights</h2>
            <p>Follow <a href="https://www.instagram.com/om_rudraksh_ratan_kendra?igsh=MXB6a214dDdqM2g1Yw==" target="_blank" style="color:var(--primary-color);">@om_rudraksh_ratan_kendra</a></p>
        </div>
        <div class="insights-grid">
            <div class="insight-card">
                <h3><i class="fab fa-instagram" style="color:var(--primary-color);"></i> Why Wear Rudraksha?</h3>
                <p>Rudraksha is scientifically backed to stabilize your heartbeat and calm the nervous system. The 5 Mukhi Rudraksha specifically is beneficial for blood pressure and brings peace to the wearer. Always ensure it is energized (Pran Pratishtha) before wearing.</p>
            </div>
            <div class="insight-card">
                <h3><i class="fab fa-instagram" style="color:var(--primary-color);"></i> Gemstone Astrology</h3>
                <p>At Om Rudraksh Ratan Kendra, we emphasize wearing natural, unheated, and untreated gemstones. A certified Blue Sapphire (Neelam) can bring sudden financial gains and protect against the evil eye, but it must be worn under proper astrological guidance.</p>
            </div>
            <div class="insight-card">
                <h3><i class="fab fa-instagram" style="color:var(--primary-color);"></i> The Power of Yantras</h3>
                <p>Placing a Shree Yantra in your home or office is akin to establishing a source of continuous positive energy. It represents Goddess Mahalaxmi and works through geometric resonance.</p>
            </div>
        </div>
    </section>

    <section class="premium-banner">
        <div class="banner-info">
            <h2>Why Choose Us?</h2>
            <ul>
                <li><i class="fas fa-certificate"></i> 100% Lab Certified</li>
                <li><i class="fas fa-om"></i> Energized properly</li>
                <li><i class="fas fa-gem"></i> Authentic Sourcing</li>
            </ul>
        </div>
    </section>

    <section class="home-contact-section" id="contact" style="padding: 60px 6%; background: var(--surface-color); margin-bottom: 50px;">
        <div class="section-heading">
            <h2>Contact Our Kendra</h2>
            <p>Get in touch for pure & authentic items</p>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:30px; justify-content:center;">
            <div style="flex:1; min-width:300px; background:var(--bg-color); padding:30px; border-radius:15px; border:1px solid var(--border-color); text-align:center;">
                <i class="fas fa-map-marker-alt" style="font-size:2.5rem; color:var(--primary-color); margin-bottom:15px;"></i>
                <h3 style="font-family:'Outfit', sans-serif; margin-bottom:10px;">Visit Us (Address)</h3>
                <p style="color:var(--text-light); margin-bottom:15px;">Opposite hotel Aastha, near Radha Krishna Temple, Railway Road, Haridwar Uttrakhand 249407</p>
                <a href="contact.html" class="btn-outline" style="font-size:0.9rem; padding:8px 20px;">Get Directions</a>
            </div>
            <div style="flex:1; min-width:300px; background:var(--bg-color); padding:30px; border-radius:15px; border:1px solid var(--border-color); text-align:center;">
                <i class="fab fa-instagram" style="font-size:2.5rem; color:var(--primary-color); margin-bottom:15px;"></i>
                <h3 style="font-family:'Outfit', sans-serif; margin-bottom:10px;">Connect on Instagram</h3>
                <p style="color:var(--text-light); margin-bottom:15px;">For daily spiritual insights, follow our official Instagram page.</p>
                <a href="https://www.instagram.com/om_rudraksh_ratan_kendra?igsh=MXB6a214dDdqM2g1Yw==" target="_blank" class="btn-primary" style="font-size:0.9rem; padding:8px 20px;"><i class="fab fa-instagram"></i> Follow Us</a>
            </div>
            <div style="flex:1; min-width:300px; background:var(--bg-color); padding:30px; border-radius:15px; border:1px solid var(--border-color); text-align:center;">
                <i class="fas fa-phone-alt" style="font-size:2.5rem; color:var(--primary-color); margin-bottom:15px;"></i>
                <h3 style="font-family:'Outfit', sans-serif; margin-bottom:10px;">Call / WhatsApp</h3>
                <p style="color:var(--text-light); margin-bottom:15px;">Have questions? Reach out directly via WhatsApp.</p>
                <p style="font-weight:600; font-size:1.1rem; color:var(--text-dark); margin-bottom:10px;">+91 9927609005</p>
                <a href="https://wa.me/919927609005" target="_blank" class="btn-outline" style="font-size:0.9rem; padding:8px 20px;"><i class="fab fa-whatsapp"></i> Chat Now</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-container">
            <div class="footer-about">
                <h3>Om Rudraksh Kendra</h3>
                <p>Opposite hotel Aastha, near Radha Krishna Temple, Railway Road, Haridwar 249407</p>
            </div>
            <div class="footer-links">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="products.php">Shop</a>
                <a href="about.html">About</a>
                <a href="contact.html">Contact</a>
            </div>
            <div class="footer-social">
                <h3>Connect With Us</h3>
                <a href="https://www.facebook.com/share/18Q2Xt2ScJ/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/om_rudraksh_ratan_kendra?igsh=MXB6a214dDdqM2g1Yw==" target="_blank"><i class="fab fa-instagram"></i></a>
                <p class="phone"><i class="fas fa-phone"></i> +91 9927609005</p>
                <p class="email"><i class="fas fa-envelope"></i> Yashsharma.hrw@gmail.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Om Rudraksh Ratan Kendra. All Rights Reserved. Setup for Hostinger.</p>
        </div>
    </footer>
    <script>
        const mobileMenu = document.getElementById('mobile-menu');
        const navLinks = document.querySelector('.nav-links');
        if (mobileMenu) {
            mobileMenu.addEventListener('click', () => {
                navLinks.classList.toggle('active');
                const icon = mobileMenu.querySelector('i');
                if (navLinks.classList.contains('active')) {
                    icon.classList.remove('fa-bars'); icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times'); icon.classList.add('fa-bars');
                }
            });
        }
    </script>
</body>
</html>
