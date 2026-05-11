<?php
session_start();
require_once __DIR__ . '/config.php';

try {
    $db = new Database();
    $conn = $db->connect();

    // Nếu người dùng đang đăng nhập
    if (isset($_SESSION['user'])) {
        $id = $_SESSION['user']['id'];

        // Cập nhật trạng thái thành "inactive"
        $stmt = $conn->prepare("
            UPDATE nguoidung 
            SET TrangThai = 'inactive', LastLogout = NOW() 
            WHERE id = :id
        ");
        $stmt->execute([':id' => $id]);
    }

    // Hủy toàn bộ session
    session_unset();
    session_destroy();

    // Quay về trang chủ
    header("Location: ../index.php?page=home");
    exit;

} catch (PDOException $e) {
    // Nếu lỗi database, vẫn logout bình thường nhưng có log
    error_log("Logout error: " . $e->getMessage());
    session_destroy();
    header("Location: ../index.php?page=home");
    exit;
}
?>
