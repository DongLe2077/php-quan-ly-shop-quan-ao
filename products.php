<?php
// products.php - Controller cho trang chi tiết sản phẩm
session_start();

// Include các file database cần thiết
require_once 'core/product_db.php';
require_once 'core/category_db.php';

// Kiểm tra xem có ID sản phẩm không
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $product = get_product_by_id($product_id);
    
    // Nếu không tìm thấy sản phẩm
    if (!$product) {
        header('Location: index.php');
        exit();
    }
    
    // Lấy danh mục của sản phẩm
    if (isset($product['category_id'])) {
        $category = get_category_by_id($product['category_id']);
    }
    
    // Lấy sản phẩm liên quan (cùng danh mục)
    $related_products = [];
    if (isset($product['category_id'])) {
        $all_related = get_products_by_category($product['category_id']);
        // Lọc bỏ sản phẩm hiện tại và lấy tối đa 4 sản phẩm
        foreach ($all_related as $p) {
            if ($p['id'] != $product_id && count($related_products) < 4) {
                $related_products[] = $p;
            }
        }
    }
    
} else {
    // Nếu không có ID, hiển thị tất cả sản phẩm
    $all_products = get_all_products();
    $categories = get_all_categories();
    
    // Lọc theo danh mục nếu có
    if (isset($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        $products = get_products_by_category($category_id);
        $current_category = get_category_by_id($category_id);
    } else {
        $products = $all_products;
    }
}

// Load view
include 'view/_products.php';
?>