<?php
// category.php - Controller cho trang danh mục
session_start();

// Include các file database cần thiết
require_once 'core/product_db.php';
require_once 'core/category_db.php';

// Lấy tất cả danh mục
$categories = get_all_categories();

// Kiểm tra xem có ID danh mục không
if (isset($_GET['id'])) {
    $category_id = $_GET['id'];
    $current_category = get_category_by_id($category_id);
    
    // Nếu không tìm thấy danh mục
    if (!$current_category) {
        header('Location: category.php');
        exit();
    }
    
    // Lấy sản phẩm theo danh mục
    $products = get_products_by_category($category_id);
    
    // Sắp xếp sản phẩm (nếu có tham số sort)
    if (isset($_GET['sort'])) {
        switch ($_GET['sort']) {
            case 'price_asc':
                usort($products, function($a, $b) {
                    return $a['price'] - $b['price'];
                });
                break;
            case 'price_desc':
                usort($products, function($a, $b) {
                    return $b['price'] - $a['price'];
                });
                break;
            case 'name_asc':
                usort($products, function($a, $b) {
                    return strcmp($a['name'], $b['name']);
                });
                break;
            case 'view_desc':
                usort($products, function($a, $b) {
                    return ($b['view'] ?? 0) - ($a['view'] ?? 0);
                });
                break;
        }
    }
} else {
    // Nếu không có ID, hiển thị tất cả danh mục
    $current_category = null;
    $products = [];
}

// Load view
include 'view/_category.php';
?>