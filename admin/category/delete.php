<?php
require_once '../../core/category_db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    delete_category($id);
}

header("Location: index.php");
exit();
?>
