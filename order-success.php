<?php
// order-success.php - Trang thông báo đặt hàng thành công
session_start();

// Kiểm tra xem có thông tin đơn hàng không
if (!isset($_SESSION['order_success'])) {
    header('Location: index.php');
    exit();
}

$order_info = $_SESSION['order_success'];
unset($_SESSION['order_success']); // Xóa sau khi lấy

require_once 'core/order_db.php';

// Lấy thông tin chi tiết đơn hàng
$order = get_order_by_id($order_info['order_id']);
$order_details = get_order_details($order_info['order_id']);

// Load view
include 'view/_order_success.php';
?>
