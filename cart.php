<?php
// cart.php - Controller cho giỏ hàng
session_start();

// Include các file database cần thiết
require_once 'core/product_db.php';

// Khởi tầo giỏ hàng nếu chưa có
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Xử lý các hành động
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Thêm sản phẩm vào giỏ
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $product_id = $_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
        
        // Kiểm tra sản phẩm có tồn tại không
        $product = get_product_by_id($product_id);
        if ($product) {
            // Nếu sản phẩm đã có trong giỏ, tăng số lượng
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = $quantity;
            }
            $_SESSION['cart_message'] = 'Thêm sản phẩm vào giỏ hàng thành công!';
            $_SESSION['cart_message_type'] = 'success';
            
            // Nếu có tham số redirect, chuyển về trang đó thay vì cart.php
            $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'cart.php';
            header('Location: ' . $redirect);
            exit();
        }
    }
    
    // Cập nhật số lượng
    if (isset($_POST['action']) && $_POST['action'] == 'update') {
        if (isset($_POST['quantities'])) {
            foreach ($_POST['quantities'] as $product_id => $quantity) {
                $quantity = (int)$quantity;
                if ($quantity > 0) {
                    $_SESSION['cart'][$product_id] = $quantity;
                } else {
                    unset($_SESSION['cart'][$product_id]);
                }
            }
            $_SESSION['cart_message'] = 'Cập nhật giỏ hàng thành công!';
            $_SESSION['cart_message_type'] = 'success';
        }
        header('Location: cart.php');
        exit();
    }
    
    // Xóa sản phẩm khỏi giỏ
    if (isset($_POST['action']) && $_POST['action'] == 'remove') {
        $product_id = $_POST['product_id'];
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            $_SESSION['cart_message'] = 'Đã xóa sản phẩm khỏi giỏ hàng!';
            $_SESSION['cart_message_type'] = 'success';
        }
        header('Location: cart.php');
        exit();
    }
    
    // Xóa toàn bộ giỏ hàng
    if (isset($_POST['action']) && $_POST['action'] == 'clear') {
        $_SESSION['cart'] = [];
        $_SESSION['cart_message'] = 'Đã xóa toàn bộ giỏ hàng!';
        $_SESSION['cart_message_type'] = 'info';
        header('Location: cart.php');
        exit();
    }
}

// Lấy thông tin các sản phẩm trong giỏ
$cart_items = [];
$total_amount = 0;
$total_items = 0;

if (!empty($_SESSION['cart'])) {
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
}

// Load view
include 'view/_cart.php';
?>