<?php
require_once '../../core/category_db.php';

$categories = get_all_categories();

// Include the view
require_once 'view/_index.php';
?>
