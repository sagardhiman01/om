<?php
require_once 'includes/db.php';

$products = [
    [
        'name' => "Premium 5 Mukhi Rudraksha",
        'category' => "Rudraksha",
        'description' => "Authentic Himalayan 5 Mukhi Rudraksha. Known for bringing peace of mind, good health, and spiritual upliftment. Comes with a lab certificate of authenticity.",
        'images' => ["images/rudraksha.png"]
    ],
    [
        'name' => "Natural Blue Sapphire (Neelam)",
        'category' => "Stone",
        'description' => "Certified natural Blue Sapphire gemstone for astrological benefits. Ethically sourced and carefully cut to enhance its natural brilliance.",
        'images' => ["images/stone.png"]
    ],
    [
        'name' => "Ashtadhatu Hanuman Murti",
        'category' => "Ashtadhatu murtiv",
        'description' => "Divine Ashtadhatu (eight metals) murti crafted with traditional precision. Perfect for your home pooja room to attract positive energy.",
        'images' => ["images/murti.png"]
    ],
    [
        'name' => "Tiger Eye Healing Bracelet",
        'category' => "Bracelets",
        'description' => "Elegant healing stone bracelet made from natural Tiger Eye beads. Promotes courage, self-confidence, and protection.",
        'images' => ["images/bracelet.png"]
    ],
    [
        'name' => "Dakshinavarti Pooja Shankh",
        'category' => "Shankh",
        'description' => "Original right-handed (Dakshinavarti) Shankh for auspicious rituals and Laxmi pooja. Symbolizes prosperity and purity.",
        'images' => ["images/shankh.png"]
    ]
];

$stmtCheck = $pdo->query("SELECT COUNT(*) FROM products");
if ($stmtCheck->fetchColumn() == 0) {
    echo "Seeding DB...\n";
    foreach ($products as $p) {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, description) VALUES (?, ?, ?)");
        $stmt->execute([$p['name'], $p['category'], $p['description']]);
        $productId = $pdo->lastInsertId();

        foreach ($p['images'] as $idx => $imgPath) {
            $isMain = ($idx === 0) ? 1 : 0;
            $stmtImg = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_main) VALUES (?, ?, ?)");
            $stmtImg->execute([$productId, $imgPath, $isMain]);
        }
    }
    echo "Done seeding.\n";
} else {
    echo "DB already seeded.\n";
}
?>
