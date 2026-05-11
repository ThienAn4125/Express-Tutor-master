<?php
session_start();
require_once __DIR__ . '/config.php';

$database = new Database();
$conn = $database->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['Email'] ?? '');
    $password = trim($_POST['MatKhau'] ?? '');

    if ($email === '' || $password === '') {
        $_SESSION['login_error'] = "Vui lòng nhập đầy đủ email và mật khẩu!";
        header("Location: ../index.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT * FROM nguoidung WHERE Email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['MatKhau'])) {
        $update = $conn->prepare("UPDATE nguoidung SET TrangThai = 'active', LastLogin = NOW() WHERE id = ?");
        $update->execute([$user['id']]);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'HoTen' => $user['HoTen'] ?? '',
            'Email' => $user['Email'],
            'VaiTro' => $user['VaiTro'] ?? 'hocvien',
            'Avatar' => $user['Avatar'] ?? 'default.png',
            'DiemTichLuy' => (int)($user['DiemTichLuy'] ?? 0)
        ];

        // Các vai trò khác
        header("Location: ../index.php?page=home");
        exit;
    } else {
        $_SESSION['login_error'] = "Sai email hoặc mật khẩu!";
        header("Location: ../index.php");
        exit;
    }
}
?>
