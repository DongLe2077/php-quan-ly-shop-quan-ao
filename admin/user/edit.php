<?php
require_once '../../core/user_db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$user = get_user_by_id($id);

if (!$user) {
    echo "User not found!";
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (!empty($full_name) && !empty($email)) {
        if (update_user($id, $full_name, $email, $phone, $role)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to update user.";
        }
    } else {
        $error = "Full Name and Email are required.";
    }
}

require_once 'view/_edit.php';
?>
