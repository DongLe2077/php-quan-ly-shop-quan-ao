<?php
// index.php - Controller cho trang chủ
session_start();

// Include các file database cần thiết
require_once 'core/product_db.php';
require_once 'core/category_db.php';

// Lấy dữ liệu từ database
$products = get_all_products();
$categories = get_all_categories();

// Lấy sản phẩm nổi bật (ví dụ: sản phẩm có view cao nhất)
$featured_products = array_slice($products, 0, 8);

// Lấy sản phẩm mới nhất (sắp xếp theo ID giảm dần)
usort($products, function($a, $b) {
    return $b['id'] - $a['id'];
});
$new_products = array_slice($products, 0, 8);

// Load view
include 'view/_index.php';
?>
