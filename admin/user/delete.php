<?php
require_once '../../core/user_db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    delete_user($id);
}

header("Location: index.php");
exit();
?>
