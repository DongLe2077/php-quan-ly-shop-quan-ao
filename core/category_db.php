<?php
// category_db.php
require_once 'connect_db.php';

function get_all_categories() {
    global $conn;
    $sql = "SELECT * FROM categories";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_category_by_id($id) {
    global $conn;
    $sql = "SELECT * FROM categories WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function add_category($name) {
    global $conn;
    $sql = "INSERT INTO categories (name) VALUES (?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$name]);
}

function update_category($id, $name) {
    global $conn;
    $sql = "UPDATE categories SET name = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$name, $id]);
}

function delete_category($id) {
    global $conn;
    // Lưu ý: Cần xử lý ràng buộc khóa ngoại (sản phẩm thuộc danh mục này) trước khi xóa
    $sql = "DELETE FROM categories WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}
?>