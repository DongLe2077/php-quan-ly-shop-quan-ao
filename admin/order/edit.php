<?php
require_once '../../core/order_db.php';
require_once '../../core/user_db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$order = get_order_by_id($id);
$order_details = get_order_details($id); // Get details to show in view
$users = get_all_users();

if (!$order) {
    echo "Order not found!";
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    
    // Note: Usually we don't change the user or code of an existing order, just status.
    // If you want to allow changing user/code, you'd need to update update_order function in core.
    // Here we only update status as per core/order_db.php update_order_status function.

    if (!empty($status)) {
        if (update_order_status($id, $status)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Failed to update order status.";
        }
    } else {
        $error = "Status is required.";
    }
}

// Get current user name
$current_user_name = 'Unknown';
foreach ($users as $u) {
    if ($u['id'] == $order['user_id']) {
        $current_user_name = $u['email'];
        break;
    }
}

require_once 'view/_edit.php';
?>
