<?php
session_start();
require_once 'config.php';

$database = new Database();
$conn = $database->connect();

// Lấy id người dùng hiện tại
$id_user = $_SESSION['user']['id'] ?? null;

if(!$id_user){
    echo "Bạn phải đăng nhập để gửi phản hồi";
    exit;
}

$tieu_de = $_POST['subject'] ?? '';
$noidung = $_POST['message'] ?? '';

$stmt = $conn->prepare("
    INSERT INTO lien_he (id_nguoidung, tieu_de, noidung)
    VALUES (?, ?, ?)
");
$stmt->execute([$id_user, $tieu_de, $noidung]);

header('Location: ../index.php?page=home&sent=1');
exit;
