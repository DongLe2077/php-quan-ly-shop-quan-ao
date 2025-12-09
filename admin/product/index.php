<?php
require_once '../../core/product_db.php';
require_once '../../core/category_db.php';

$products = get_all_products();
$categories = get_all_categories();

// Create a map of category id to name for easy lookup
$category_map = [];
foreach ($categories as $cat) {
    $category_map[$cat['id']] = $cat['name'];
}

require_once 'view/_index.php';
?>
