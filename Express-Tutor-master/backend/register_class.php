<?php
session_start();
header('Content-Type: application/json');
require_once 'config.php';

if (!isset($_SESSION['user'])) {
    echo json_encode(['status'=>'error','message'=>'Vui lòng đăng nhập!']);
    exit;
}

$database = new Database();
$conn = $database->connect();

$id_user = $_POST['id_user'] ?? null;
$id_lop  = $_POST['id_lop'] ?? null;

if (!$id_user || !$id_lop) {
    echo json_encode(['status'=>'error','message'=>'Thiếu thông tin đăng ký!']);
    exit;
}

// Kiểm tra học viên
$stmt = $conn->prepare("SELECT id FROM hocvien WHERE id_nguoidung = ?");
$stmt->execute([$id_user]);
$hocvien = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hocvien) {
    echo json_encode(['status'=>'error','message'=>'Người dùng không phải học viên!']);
    exit;
}

$id_hocvien = $hocvien['id'];

// Kiểm tra đã đăng ký chưa
$stmt = $conn->prepare("SELECT * FROM dangky_lop WHERE id_lop=? AND id_hocvien=?");
$stmt->execute([$id_lop,$id_hocvien]);
if($stmt->fetch()){
    echo json_encode(['status'=>'error','message'=>'Bạn đã đăng ký lớp này!']);
    exit;
}

// Thêm mới
$stmt = $conn->prepare("INSERT INTO dangky_lop (id_lop,id_hocvien,NgayDangKy,TrangThai) VALUES (?, ?, NOW(), 'Chờ duyệt')");
$stmt->execute([$id_lop,$id_hocvien]);

echo json_encode(['status'=>'success','message'=>'Đăng ký lớp thành công, vui lòng chờ xác nhận!']);
