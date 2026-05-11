<?php
require_once 'backend/config.php';

// Kết nối database
$database = new Database();
$conn = $database->connect();

// Lấy danh sách môn học
try {
    $sql = "SELECT * FROM monhoc ORDER BY TenMonHoc ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn: " . $e->getMessage());
}
?>

<link rel="stylesheet" href="frontend/assets/css/main.css">
<script src="frontend/assets/js/subject.js" defer></script>

<section id="Subject">
  <h2 class="subject-title">
    <i class="fa-solid fa-book-open-reader"></i> Chọn Môn Học Bạn Yêu Thích
  </h2>

  <div class="subject-container">
    <?php if (!empty($subjects)): ?>
      <?php foreach ($subjects as $row): ?>
        <?php 
          $imageFile = !empty($row['AnhMonHoc']) ? $row['AnhMonHoc'] : 'default-subject.png';
          $imgPath = "frontend/assets/img/" . basename($imageFile);

          // Kiểm tra tồn tại ảnh
          $realPath = $_SERVER['DOCUMENT_ROOT'] . '/Tutor_Express/' . $imgPath;
          if (!file_exists($realPath)) {
              $imgPath = "frontend/assets/img/default-subject.png";
          }
        ?>

        <a href="?page=class&id_monhoc=<?= htmlspecialchars($row['id']) ?>" class="subject-box">
          <div class="subject-image">
            <img src="<?= htmlspecialchars($imgPath) ?>" alt="<?= htmlspecialchars($row['TenMonHoc']) ?>">
            <h3><?= htmlspecialchars($row['TenMonHoc']) ?></h3>
            <?php if (!empty($row['MoTa'])): ?>
              <p class="subject-desc"><?= htmlspecialchars($row['MoTa']) ?></p>
            <?php endif; ?>
          </div>
        </a>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="no-data">Hiện chưa có môn học nào được thêm.</p>
    <?php endif; ?>
  </div>
</section>
