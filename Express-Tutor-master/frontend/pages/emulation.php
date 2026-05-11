<?php
require_once __DIR__ . '/../../backend/config.php';

$database = new Database();
$conn = $database->connect();

// ==========================
// Bài tập cá nhân
// ==========================
$stmt1 = $conn->prepare("
    SELECT bc.TieuDe, bc.NoiDung, mh.TenMonHoc
    FROM baitap_canhan bc
    JOIN monhoc mh ON bc.id_monhoc = mh.id
    ORDER BY bc.id DESC
");
$stmt1->execute();
$baitaps = $stmt1->fetchAll(PDO::FETCH_ASSOC);

// ==========================
// Thi đối kháng
// ==========================
$stmt2 = $conn->prepare("
    SELECT 
        nd1.HoTen AS HocVien1,
        nd2.HoTen AS HocVien2,
        td.KetQua,
        td.NgayThi
    FROM thi_doikhang td
    LEFT JOIN hocvien hv1 ON td.id_hocvien1 = hv1.id
    LEFT JOIN nguoidung nd1 ON hv1.id_nguoidung = nd1.id
    LEFT JOIN hocvien hv2 ON td.id_hocvien2 = hv2.id
    LEFT JOIN nguoidung nd2 ON hv2.id_nguoidung = nd2.id
    ORDER BY td.NgayThi DESC
");
$stmt2->execute();
$doikhangs = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// ==========================
// Cuộc thi cuối tháng
// ==========================
$stmt3 = $conn->prepare("
    SELECT TenCuocThi AS TieuDe, MoTa, NgayBatDau, NgayKetThuc
    FROM cuocthi_thang
    ORDER BY NgayBatDau DESC
");
$stmt3->execute();
$cuocthis = $stmt3->fetchAll(PDO::FETCH_ASSOC);
?>

<script src="frontend/assets/js/emulation.js" defer></script>

<section class="school-emulation">
  <h2><i class="fa-solid fa-graduation-cap title-icon"></i> Bảng Thi Đua Học Tập</h2>

  <div class="emulation-columns">

    <!-- Bài tập cá nhân -->
    <div class="emulation-box box-blue">
      <i class="fa-solid fa-book-open-reader box-icon"></i>
      <h3>Bài Tập Cá Nhân</h3>
      <p class="box-desc">Giao bài tập theo môn học để rèn luyện kỹ năng.</p>
      <div class="hover-intro">
        <p>
          📘 <strong>Bài Tập Cá Nhân</strong> giúp học viên luyện tập, củng cố kiến thức và hình thành thói quen học tập chủ động. 
          Mỗi bài tập là một bước tiến nhỏ trên hành trình chinh phục tri thức.
        </p>
      </div>
      <div class="data-preview">
        <?php if (!empty($baitaps)): ?>
          <?php foreach ($baitaps as $bt): ?>
            <p><strong><?= htmlspecialchars($bt['TieuDe']) ?></strong> – <?= htmlspecialchars($bt['TenMonHoc']) ?></p>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Chưa có bài tập nào được giao.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Thi đối kháng -->
    <div class="emulation-box box-orange">
      <i class="fa-solid fa-shield-halved box-icon"></i>
      <h3>Thi Đối Kháng</h3>
      <p class="box-desc">Thi đấu giữa học viên, tính điểm tích lũy.</p>
      <div class="hover-intro">
        <p>
          ⚔️ <strong>Thi Đối Kháng</strong> là sân chơi trí tuệ, nơi học viên thể hiện bản lĩnh và tốc độ. 
          Mỗi trận đấu là cơ hội để khẳng định khả năng và vươn lên bảng vàng danh dự.
        </p>
      </div>
      <div class="data-preview">
        <?php if (!empty($doikhangs)): ?>
          <?php foreach ($doikhangs as $td): ?>
            <p>
              <strong><?= htmlspecialchars($td['HocVien1'] ?? 'Không rõ') ?></strong> 
              vs <strong><?= htmlspecialchars($td['HocVien2'] ?? 'Không rõ') ?></strong> – 
              <?= htmlspecialchars($td['KetQua'] ?? 'Chưa có kết quả') ?> 
              (<?= htmlspecialchars($td['NgayThi'] ?? '-') ?>)
            </p>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Chưa có trận thi nào được ghi nhận.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Cuộc thi cuối tháng -->
    <div class="emulation-box box-green">
      <i class="fa-solid fa-trophy box-icon"></i>
      <h3>Cuộc Thi Cuối Tháng</h3>
      <p class="box-desc">Cuộc thi lớn do admin khởi tạo, tổng kết và vinh danh học viên xuất sắc.</p>
      <div class="hover-intro">
        <p>
          🏆 <strong>Cuộc Thi Cuối Tháng</strong> là dịp tổng kết thành tích học tập, truyền cảm hứng và vinh danh học viên xuất sắc. 
          Những chiến thắng ở đây là minh chứng cho sự nỗ lực và quyết tâm không ngừng nghỉ.
        </p>
      </div>
      <div class="data-preview">
        <?php if (!empty($cuocthis)): ?>
          <?php foreach ($cuocthis as $ct): ?>
            <p><strong><?= htmlspecialchars($ct['TieuDe']) ?></strong> – <?= htmlspecialchars($ct['NgayBatDau']) ?> → <?= htmlspecialchars($ct['NgayKetThuc']) ?></p>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Chưa có cuộc thi nào được tạo.</p>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>
