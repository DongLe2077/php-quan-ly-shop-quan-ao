<?php
require_once '../../core/order_db.php';
require_once '../../core/user_db.php';

$users = get_all_users();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'] ?? '';
    $users_id = $_POST['users_id'] ?? '';
    $status = $_POST['status'] ?? 'processing';

    if (!empty($code) && !empty($users_id)) {
        if (create_order($code, $status, $users_id)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to create order.";
        }
    } else {
        $error = "Code and User are required.";
    }
}

require_once 'view/_create.php';
?>
