<?php
require_once '../../core/order_db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    delete_order($id);
}

header("Location: index.php");
exit();
?>
