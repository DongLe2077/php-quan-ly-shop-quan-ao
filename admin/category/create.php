<?php
require_once '../../core/category_db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    if (!empty(trim($name))) {
        if (add_category($name)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to add category.";
        }
    } else {
        $error = "Name is required";
    }
}

// Include the view
require_once 'view/_create.php';
?>
