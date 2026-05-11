<?php
require_once 'backend/config.php';

$database = new Database();
$conn = $database->connect();

$userRole = $_SESSION['user']['VaiTro'] ?? null;

if ($userRole) {
    $stmt = $conn->prepare("
        SELECT id, hoten, vaitro, diemtichluy
        FROM nguoidung
        WHERE vaitro = ?
        ORDER BY diemtichluy DESC
        LIMIT 50
    ");
    $stmt->execute([$userRole]);
    $rankingList = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Nếu chưa đăng nhập, lấy cả hai bảng
    $rankingListHocVien = $conn->query("
        SELECT id, hoten, vaitro, diemtichluy
        FROM nguoidung
        WHERE vaitro = 'hocvien'
        ORDER BY diemtichluy DESC
        LIMIT 50
    ")->fetchAll(PDO::FETCH_ASSOC);

    $rankingListGiaSu = $conn->query("
        SELECT id, hoten, vaitro, diemtichluy
        FROM nguoidung
        WHERE vaitro = 'giasu'
        ORDER BY diemtichluy DESC
        LIMIT 50
    ")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Xếp Hạng</title>
<link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
<div class="ranking-container">
  <h2>Bảng Xếp Hạng Người Dùng</h2>

  <?php if ($userRole): ?>
    <h3>Xếp Hạng <?= ucfirst($userRole) ?></h3>
    <table class="ranking-table" id="ranking-table">
      <tr>
        <th>Hạng</th>
        <th>Họ Tên</th>
        <th>Vai Trò</th>
        <th>Điểm Tích Lũy</th>
      </tr>
      <?php $rank = 1; foreach ($rankingList as $user): ?>
        <tr>
          <td><?= $rank++ ?></td>
          <td><?= htmlspecialchars($user['hoten']) ?></td>
          <td><?= ucfirst($user['vaitro']) ?></td>
          <td><?= number_format($user['diemtichluy']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>

  <?php else: ?>
    <div class="ranking-split">
      <div>
        <h3>Học Viên</h3>
        <table class="ranking-table" id="hocvien-table">
          <tr><th>Hạng</th><th>Họ Tên</th><th>Điểm</th></tr>
          <?php $rank = 1; foreach ($rankingListHocVien as $user): ?>
            <tr>
              <td><?= $rank++ ?></td>
              <td><?= htmlspecialchars($user['hoten']) ?></td>
              <td><?= number_format($user['diemtichluy']) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <div>
        <h3>Gia Sư</h3>
        <table class="ranking-table" id="giasu-table">
          <tr><th>Hạng</th><th>Họ Tên</th><th>Điểm</th></tr>
          <?php $rank = 1; foreach ($rankingListGiaSu as $user): ?>
            <tr>
              <td><?= $rank++ ?></td>
              <td><?= htmlspecialchars($user['hoten']) ?></td>
              <td><?= number_format($user['diemtichluy']) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  <?php endif; ?>
</div>
</body>
</html>
