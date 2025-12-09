<?php
// checkout.php - Controller cho thanh toán
session_start();

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'checkout.php';
    header('Location: login.php');
    exit();
}

// Kiểm tra giỏ hàng có sản phẩm không
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

require_once 'core/product_db.php';
require_once 'core/order_db.php';
require_once 'core/user_db.php';

// Lấy thông tin user
$user = get_user_by_id($_SESSION['user_id']);

// Lấy thông tin giỏ hàng
$cart_items = [];
$total_amount = 0;
$total_items = 0;

foreach ($_SESSION['cart'] as $product_id => $quantity) {
    $product = get_product_by_id($product_id);
    if ($product) {
        $product['cart_quantity'] = $quantity;
        $product['subtotal'] = $product['price'] * $quantity;
        $cart_items[] = $product;
        $total_amount += $product['subtotal'];
        $total_items += $quantity;
    }
}

$error = '';
$success = '';

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? '';
    $note = trim($_POST['note'] ?? '');
    
    // Validation
    if (empty($full_name)) {
        $error = 'Vui lòng nhập họ và tên!';
    } elseif (empty($phone)) {
        $error = 'Vui lòng nhập số điện thoại!';
    } elseif (empty($address)) {
        $error = 'Vui lòng nhập địa chỉ giao hàng!';
    } elseif (empty($payment_method)) {
        $error = 'Vui lòng chọn phương thức thanh toán!';
    } else {
        // Tạo mã đơn hàng
        $order_code = 'ORD' . date('YmdHis') . rand(100, 999);
        
        // Tạo đơn hàng - sử dụng hàm cơ bản
        $order_id = create_order(
            $order_code,
            'pending',
            $_SESSION['user_id']
        );
        
        if ($order_id) {
            // Thêm chi tiết đơn hàng
            foreach ($cart_items as $item) {
                add_order_detail(
                    $item['id'],
                    $order_id,
                    $item['cart_quantity'],
                    $item['price']
                );
            }
            
            // Xóa giỏ hàng
            $_SESSION['cart'] = [];
            
            // Chuyển đến trang thành công
            $_SESSION['order_success'] = [
                'order_code' => $order_code,
                'order_id' => $order_id,
                'total_amount' => $total_amount
            ];
            
            header('Location: order-success.php');
            exit();
        } else {
            $error = 'Có lỗi xảy ra khi tạo đơn hàng, vui lòng thử lại!';
        }
    }
}

// Load view
include 'view/_checkout.php';
?>