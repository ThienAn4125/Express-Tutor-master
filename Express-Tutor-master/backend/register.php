<?php
session_start();
require_once 'config.php';

try {
    $db = (new Database())->connect();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ../index.php?page=register');
        exit;
    }

    // Lấy dữ liệu từ form
    $hoten   = trim($_POST['HoTen'] ?? '');
    $email   = trim($_POST['Email'] ?? '');
    $matkhau = $_POST['MatKhau'] ?? '';
    $xacnhan = $_POST['XacNhanMatKhau'] ?? '';
    $vaitro  = $_POST['VaiTro'] ?? '';

    // Kiểm tra thông tin bắt buộc
    if (!$hoten || !$email || !$matkhau || !$xacnhan || !$vaitro) {
        $_SESSION['register_error'] = "Vui lòng nhập đầy đủ thông tin.";
        header("Location: ../index.php?page=register");
        exit;
    }

    // Kiểm tra email hợp lệ
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = "Email không hợp lệ.";
        header("Location: ../index.php?page=register");
        exit;
    }

    // Kiểm tra mật khẩu khớp
    if ($matkhau !== $xacnhan) {
        $_SESSION['register_error'] = "Mật khẩu xác nhận không khớp.";
        header("Location: ../index.php?page=register");
        exit;
    }

    // Kiểm tra email tồn tại
    $check = $db->prepare("SELECT id FROM nguoidung WHERE Email = :email");
    $check->execute(['email' => $email]);
    if ($check->fetch()) {
        $_SESSION['register_error'] = "Email đã tồn tại.";
        header("Location: ../index.php?page=register");
        exit;
    }

    // Mã hoá mật khẩu
    $matkhau_mahoa = password_hash($matkhau, PASSWORD_DEFAULT);

    // Lưu người dùng chính
    $stmt = $db->prepare("
        INSERT INTO nguoidung (HoTen, Email, MatKhau, VaiTro, Avatar, DiemTichLuy, TrangThai, NgayTao)
        VALUES (:hoten, :email, :matkhau, :vaitro, 'default.png', 0, 'active', NOW())
    ");
    $stmt->execute([
        'hoten'   => $hoten,
        'email'   => $email,
        'matkhau' => $matkhau_mahoa,
        'vaitro'  => $vaitro
    ]);

    $user_id = $db->lastInsertId();

    // Thêm thông tin phụ vào bảng tương ứng
    if ($vaitro === 'phuhuynh') {
        $sdt = $_POST['SoDienThoai'] ?? '';
        $diachi = $_POST['DiaChi'] ?? '';
        $insert_ph = $db->prepare("
            INSERT INTO phuhuynh (id_nguoidung, SoDienThoai, DiaChi)
            VALUES (:id, :sdt, :diachi)
        ");
        $insert_ph->execute([
            'id' => $user_id,
            'sdt' => $sdt,
            'diachi' => $diachi
        ]);

    } elseif ($vaitro === 'hocvien') {
        $caphoc = $_POST['CapHoc'] ?? '';
        $lop = $_POST['Lop'] ?? '';
        $truong = $_POST['Truong'] ?? '';
        $insert_hv = $db->prepare("
            INSERT INTO hocvien (id_nguoidung, CapHoc, Lop, Truong)
            VALUES (:id, :caphoc, :lop, :truong)
        ");
        $insert_hv->execute([
            'id' => $user_id,
            'caphoc' => $caphoc,
            'lop' => $lop,
            'truong' => $truong
        ]);

    } elseif ($vaitro === 'giasu') {
        $chuyennganh = $_POST['ChuyenNganh'] ?? '';
        $bangcap = $_POST['BangCap'] ?? '';
        $kinhnghiem = $_POST['KinhNghiem'] ?? '';
        $gioithieu = $_POST['GioiThieu'] ?? '';
        $insert_gs = $db->prepare("
            INSERT INTO giasu (id_nguoidung, ChuyenNganh, BangCap, KinhNghiem, GioiThieu)
            VALUES (:id, :chuyennganh, :bangcap, :kinhnghiem, :gioithieu)
        ");
        $insert_gs->execute([
            'id' => $user_id,
            'chuyennganh' => $chuyennganh,
            'bangcap' => $bangcap,
            'kinhnghiem' => $kinhnghiem,
            'gioithieu' => $gioithieu
        ]);
    }

    $_SESSION['register_success'] = "Đăng ký thành công! Mời bạn đăng nhập.";
    header("Location: ../index.php?page=login");
    exit;

} catch (PDOException $e) {
    $_SESSION['register_error'] = "Lỗi hệ thống: " . $e->getMessage();
    header("Location: ../index.php?page=register");
    exit;
}
?>
