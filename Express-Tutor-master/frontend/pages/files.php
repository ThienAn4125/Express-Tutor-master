<?php
require_once __DIR__ . '/../../backend/config.php';
$database = new Database();
$conn = $database->connect();

$baseUrl = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

try {
    $query = "
        SELECT 
            tl.id,
            tl.TieuDe,
            tl.MoTa,
            tl.TepTin,
            tl.NgayDang,
            nd.HoTen AS TenNguoiDang,
            mh.TenMonHoc
        FROM tailieu tl
        LEFT JOIN giasu gs ON tl.id_giasu = gs.id
        LEFT JOIN nguoidung nd ON gs.id_nguoidung = nd.id
        LEFT JOIN monhoc mh ON tl.id_monhoc = mh.id
        ORDER BY tl.NgayDang DESC
    ";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $tailieu = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p style='color:red;text-align:center'>❌ Lỗi truy vấn: " . htmlspecialchars($e->getMessage()) . "</p>";
    exit;
}
?>
<link rel="stylesheet" href="frontend/assets/css/main.css">

<div class="files-container">
  <h2 class="file-list-title"><i class="fa-solid fa-list-ol"></i> Danh sách tài liệu</h2>

  <?php if (!empty($tailieu)): ?>
    <?php foreach ($tailieu as $t): ?>
      <div class="file-item">
        <a class="file-title" href="?page=viewfile&id=<?= urlencode($t['id']) ?>">
          <?= htmlspecialchars($t['TieuDe']) ?>
        </a>

        <div class="file-meta">
          👤 <?= htmlspecialchars($t['TenNguoiDang'] ?? 'Không rõ') ?> 
          • 📘 <?= htmlspecialchars($t['TenMonHoc'] ?? 'Chưa phân loại') ?> 
          • 📅 <?= htmlspecialchars($t['NgayDang'] ?? 'Chưa cập nhật') ?>
        </div>

        <?php if (!empty($t['MoTa'])): ?>
          <div class="file-description">
            <?= nl2br(htmlspecialchars($t['MoTa'])) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php else: ?>
    <p style="text-align:center; color:#555;">Không có tài liệu nào được đăng.</p>
  <?php endif; ?>
</div>
