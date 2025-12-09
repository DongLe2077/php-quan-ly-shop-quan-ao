<?php
// serach.php - Controller cho trang tìm kiếm (lưu ý: file gốc đánh vần là serach.php)
session_start();

// Include các file database cần thiết
require_once 'core/product_db.php';
require_once 'core/category_db.php';

// Lấy tất cả danh mục cho filter
$categories = get_all_categories();

// Biến lưu kết quả tìm kiếm
$search_results = [];
$keyword = '';
$result_count = 0;

// Kiểm tra xem có từ khóa tìm kiếm không
if (isset($_GET['q']) && !empty(trim($_GET['q']))) {
    $keyword = trim($_GET['q']);
    $search_results = search_products($keyword);
    $result_count = count($search_results);
    
    // Lọc theo danh mục nếu có
    if (isset($_GET['category_id']) && !empty($_GET['category_id'])) {
        $category_id = $_GET['category_id'];
        $search_results = array_filter($search_results, function($product) use ($category_id) {
            return isset($product['category_id']) && $product['category_id'] == $category_id;
        });
        $result_count = count($search_results);
    }
    
    // Sắp xếp kết quả (nếu có tham số sort)
    if (isset($_GET['sort']) && !empty($search_results)) {
        switch ($_GET['sort']) {
            case 'price_asc':
                usort($search_results, function($a, $b) {
                    return $a['price'] - $b['price'];
                });
                break;
            case 'price_desc':
                usort($search_results, function($a, $b) {
                    return $b['price'] - $a['price'];
                });
                break;
            case 'name_asc':
                usort($search_results, function($a, $b) {
                    return strcmp($a['name'], $b['name']);
                });
                break;
            case 'view_desc':
                usort($search_results, function($a, $b) {
                    return ($b['view'] ?? 0) - ($a['view'] ?? 0);
                });
                break;
        }
    }
}

// Load view
include 'view/_search.php';
?>