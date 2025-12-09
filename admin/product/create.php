<?php
require_once '../../core/product_db.php';
require_once '../../core/category_db.php';

$categories = get_all_categories();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $categories_id = $_POST['categories_id'] ?? '';
    $view = 0; // Default view count

    // Handle Image Upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../../uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $image_name;
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    }

    if (empty($error)) {
        if (!empty($name) && !empty($categories_id)) {
            if (add_product($name, $description, $image, $price, $quantity, $view, $categories_id)) {
                header("Location: index.php");
                exit();
            } else {
                $error = "Failed to add product.";
            }
        } else {
            $error = "Name and Category are required.";
        }
    }
}

require_once 'view/_create.php';
?>
