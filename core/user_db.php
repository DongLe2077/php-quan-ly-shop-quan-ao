<?php
// user_db.php
// Đảm bảo file kết nối đúng tên (db.php hoặc connect_db.php tùy bạn đặt)
require_once 'connect_db.php'; 

// 1. Lấy danh sách tất cả users
function get_all_users() {
    global $conn;
    $sql = "SELECT * FROM users";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 2. Lấy thông tin 1 user theo ID
function get_user_by_id($id) {
    global $conn;
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// 3. Lấy user theo email (Dùng cho login và check tồn tại)
function get_user_by_email($email) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// 4. Thêm user mới (Admin thêm) - Đã bỏ full_name, phone vì DB không có
function add_user($email, $password, $role) {
    global $conn;
    // Mã hóa mật khẩu
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (email, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$email, $hashed_password, $role]);
}

// 5. Cập nhật user - Đã bỏ full_name, phone
function update_user($id, $email, $role) {
    global $conn;
    $sql = "UPDATE users SET email = ?, role = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$email, $role, $id]);
}

// 6. Xóa user
function delete_user($id) {
    global $conn;
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

// 7. Đăng ký user mới (Khách hàng) - Đã bỏ full_name, phone
function register_user($email, $password) {
    global $conn;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Mặc định role là 'user' hoặc 'customer' tùy quy định của bạn
    $sql = "INSERT INTO users (email, password, role) VALUES (?, ?, 'user')";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$email, $hashed_password]);
}

// 8. Xác thực đăng nhập (Quan trọng: Sửa để login được ngay)
function authenticate_user($email, $password) {
    // Lấy thông tin user từ email
    $user = get_user_by_email($email);
    
    if ($user) {
        // Cách 1: Kiểm tra mật khẩu mã hóa (Chuẩn bảo mật)
        if (password_verify($password, $user['password'])) {
            return $user;
        }
        // Cách 2: Kiểm tra mật khẩu thô (Để cứu cánh cho trường hợp bạn chưa mã hóa DB)
        // Nếu password trong DB là "123", dòng này sẽ giúp bạn đăng nhập thành công.
        if ($password === $user['password']) {
            return $user;
        }
    }
    return false;
}

// 9. Cập nhật mật khẩu
function update_password($user_id, $new_password) {
    global $conn;
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$hashed_password, $user_id]);
}
?>