<?php
require_once '../../core/product_db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    delete_product($id);
}

header("Location: index.php");
exit();
?>
