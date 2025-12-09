<?php
// product_db.php
require_once 'connect_db.php';

// Lấy tất cả sản phẩm
function get_all_products() {
    global $conn;
    $sql = "SELECT * FROM products";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy sản phẩm theo ID
function get_product_by_id($id) {
    global $conn;
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Lấy sản phẩm theo danh mục (Ví dụ bổ sung)
function get_products_by_category($cate_id) {
    global $conn;
    $sql = "SELECT * FROM products WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$cate_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Thêm sản phẩm
function add_product($name, $desc, $image, $price, $qty, $view, $cate_id) {
    global $conn;
    $sql = "INSERT INTO products (name, description, image, price, quantity, view, category_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$name, $desc, $image, $price, $qty, $view, $cate_id]);
}

// Cập nhật sản phẩm
function update_product($id, $name, $desc, $image, $price, $qty, $cate_id) {
    global $conn;
    $sql = "UPDATE products SET name=?, description=?, image=?, price=?, quantity=?, category_id=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$name, $desc, $image, $price, $qty, $cate_id, $id]);
}

// Xóa sản phẩm
function delete_product($id) {
    global $conn;
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

// Tìm kiếm sản phẩm theo tên hoặc mô tả
function search_products($keyword) {
    global $conn;
    $sql = "SELECT * FROM products WHERE name LIKE ? OR description LIKE ?";
    $stmt = $conn->prepare($sql);
    $search_term = "%" . $keyword . "%";
    $stmt->execute([$search_term, $search_term]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>