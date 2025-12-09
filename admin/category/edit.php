<?php
require_once '../../core/category_db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$category = get_category_by_id($id);

if (!$category) {
    echo "Category not found!";
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    if (!empty(trim($name))) {
        if (update_category($id, $name)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to update category.";
        }
    } else {
        $error = "Name is required";
    }
}

// Include the view
require_once 'view/_edit.php';
?>
