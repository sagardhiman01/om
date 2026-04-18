<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $stmt = $pdo->prepare("INSERT INTO products (name, category, description) VALUES (?, ?, ?)");
    $stmt->execute([$name, $category, $description]);
    $product_id = $pdo->lastInsertId();

    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            $file_name = $_FILES['images']['name'][$key];
            $ext = pathinfo($file_name, PATHINFO_EXTENSION);
            $new_name = uniqid() . '.' . $ext;
            $destination = "../images/" . $new_name;
            
            if (move_uploaded_file($tmp_name, $destination)) {
                $is_main = ($key == 0) ? 1 : 0;
                $stmtImg = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_main) VALUES (?, ?, ?)");
                // Save path relative to root
                $stmtImg->execute([$product_id, "images/" . $new_name, $is_main]);
            }
        }
    }
    
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <style>
        body { font-family: sans-serif; background: #f8fafc; padding: 20px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background: #F97316; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; }
        a.btn { display: inline-block; padding: 12px 20px; background: #64748b; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add New Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label>Images (Select Multiple)</label>
                <input type="file" name="images[]" multiple accept="image/*">
                <small style="color:gray;">The first image will be used as the main image.</small>
            </div>
            <button type="submit">Save Product</button>
            <a href="index.php" class="btn">Cancel</a>
        </form>
    </div>
</body>
</html>
