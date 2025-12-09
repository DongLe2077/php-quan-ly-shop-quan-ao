<?php
// register.php - Controller cho đăng ký
session_start();

// Nếu đã đăng nhập, chuyển hướng về trang chủ
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require_once 'core/user_db.php';

$error = '';
$success = '';

// Xử lý đăng ký
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ!';
    } elseif (strlen($password) < 3) {
        $error = 'Mật khẩu phải có ít nhất 3 ký tự!';
    } elseif ($password !== $confirm_password) {
        $error = 'Mật khẩu xác nhận không khớp!';
    } elseif (get_user_by_email($email)) {
        $error = 'Email này đã được đăng ký!';
    } else {
        // Đăng ký user mới
        if (register_user($email, $password)) {
            $success = 'Đăng ký thành công! Vui lòng đăng nhập.';
            // Tự động chuyển sang trang login sau 2 giây
            header('refresh:2;url=login.php');
        } else {
            $error = 'Có lỗi xảy ra, vui lòng thử lại!';
        }
    }
}

// Load view
include 'view/_register.php';
?>