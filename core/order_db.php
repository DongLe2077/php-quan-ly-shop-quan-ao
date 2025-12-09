<?php
// order_db.php
require_once 'connect_db.php';

// --- PHẦN ORDER ---

// Lấy danh sách đơn hàng
function get_all_orders() {
    global $conn;
    // LƯU Ý: Phải dùng dấu `order` vì tên bảng trùng từ khóa SQL
    $sql = "SELECT * FROM `order` ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Lấy thông tin đơn hàng theo ID
function get_order_by_id($id) {
    global $conn;
    $sql = "SELECT * FROM `order` WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Tạo đơn hàng mới (Trả về ID của đơn hàng vừa tạo)
function create_order($code, $status, $user_id) {
    global $conn;
    try {
        $sql = "INSERT INTO `order` (code, status, user_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([$code, $status, $user_id]);
        if ($result) {
            return $conn->lastInsertId(); 
        }
        return false;
    } catch (PDOException $e) {
        error_log("Create order error: " . $e->getMessage());
        return false;
    }
}

// Cập nhật trạng thái đơn hàng
function update_order_status($id, $status) {
    global $conn;
    $sql = "UPDATE `order` SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$status, $id]);
}

// Xóa đơn hàng (và chi tiết đơn hàng)
function delete_order($id) {
    global $conn;
    // Xóa chi tiết trước
    $sql_details = "DELETE FROM order_details WHERE order_id = ?";
    $stmt_details = $conn->prepare($sql_details);
    $stmt_details->execute([$id]);

    // Xóa đơn hàng
    $sql = "DELETE FROM `order` WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

// --- PHẦN ORDER DETAILS ---

// Thêm chi tiết đơn hàng
function add_order_detail($product_id, $order_id, $quantity, $price) {
    global $conn;
    try {
        $sql = "INSERT INTO order_details (product_id, order_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        return $stmt->execute([$product_id, $order_id, $quantity, $price]);
    } catch (PDOException $e) {
        error_log("Add order detail error: " . $e->getMessage());
        return false;
    }
}

// Lấy chi tiết của một đơn hàng cụ thể
function get_order_details($order_id) {
    global $conn;
    try {
        $sql = "SELECT od.*, p.name as product_name, p.image 
                FROM order_details od 
                JOIN products p ON od.product_id = p.id 
                WHERE od.order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Get order details error: " . $e->getMessage());
        return [];
    }
}

// Lấy đơn hàng theo user ID
function get_orders_by_user($user_id) {
    global $conn;
    $sql = "SELECT * FROM `order` WHERE user_id = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Tạo đơn hàng với đầy đủ thông tin
function create_order_full($code, $status, $user_id, $full_name, $phone, $address, $total_amount, $note = '') {
    global $conn;
    try {
        // Sử dụng tên cột 'code' giống như hàm create_order
        $sql = "INSERT INTO `order` (code, status, user_id, full_name, phone, address, total_amount, note) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $result = $stmt->execute([$code, $status, $user_id, $full_name, $phone, $address, $total_amount, $note]);
        if ($result) {
            return $conn->lastInsertId();
        }
        return false;
    } catch (PDOException $e) {
        // Nếu cột không tồn tại, thử với cấu trúc cơ bản
        try {
            $sql = "INSERT INTO `order` (code, status, user_id) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$code, $status, $user_id]);
            return $conn->lastInsertId();
        } catch (PDOException $e2) {
            error_log("Create order error: " . $e2->getMessage());
            return false;
        }
    }
}

// Tính tổng tiền của đơn hàng
function calculate_order_total($order_id) {
    global $conn;
    $sql = "SELECT SUM(quantity * price) as total FROM order_details WHERE order_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$order_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
}
?>