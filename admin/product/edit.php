<?php
require_once '../../core/product_db.php';
require_once '../../core/category_db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$product = get_product_by_id($id);
$categories = get_all_categories();

if (!$product) {
    echo "Product not found!";
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $categories_id = $_POST['categories_id'] ?? '';
    
    // Keep old image by default
    $image = $product['image'];

    // Handle Image Upload if new image is selected
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $image_name;
            // Optional: Delete old image file here if needed
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    }

    if (empty($error)) {
        if (!empty($name) && !empty($categories_id)) {
            if (update_product($id, $name, $description, $image, $price, $quantity, $categories_id)) {
                header("Location: index.php");
                exit();
            } else {
                $error = "Failed to update product.";
            }
        } else {
            $error = "Name and Category are required.";
        }
    }
}

require_once 'view/_edit.php';
?>
