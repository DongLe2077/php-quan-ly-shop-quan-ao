<?php
require_once '../../core/user_db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (!empty($full_name) && !empty($email) && !empty($password)) {
        // Note: Password hashing should ideally be done here if not in the DB function
        // $password = password_hash($password, PASSWORD_DEFAULT);
        
        if (add_user($full_name, $email, $phone, $password, $role)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to add user.";
        }
    } else {
        $error = "Full Name, Email and Password are required.";
    }
}

require_once 'view/_create.php';
?>
