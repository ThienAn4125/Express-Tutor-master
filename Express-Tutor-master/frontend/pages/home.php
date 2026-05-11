<?php
require_once 'backend/config.php';
$database = new Database();
$conn = $database->connect();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tutor Express - Trang chủ</title>
  <link rel="stylesheet" href="frontend/assets/css/home.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="frontend/assets/js/home.js" defer></script>
  <script src="frontend/assets/js/search.js" defer></script>
</head>
<body>

<!-- HERO BANNER -->
<div class="hero-banner">
  <div class="hero-content">
    <h1><i class="fa-solid fa-chalkboard-user"></i> Gặp Gỡ Những Người Truyền Cảm Hứng</h1>
    <p>Khám phá những gia sư ưu tú, giàu kinh nghiệm và đầy nhiệt huyết — những người sẽ đồng hành cùng bạn trên hành trình học tập và phát triển bản thân.</p>
    <a href="#" class="cta-btn" id="btnStart">Bắt đầu ngay</a>
  </div>
  <img src="frontend/assets/img/mentor-illustration.png" class="hero-img" alt="Gia sư" />
</div>

<!-- SEARCH BAR -->
<section class="search-section">
  <div class="search-box">
    <input type="text" id="globalSearchInput" placeholder="Tìm kiếm tài liệu, gia sư, khóa học...">
    <button id="globalSearchBtn"><i class="fa-solid fa-magnifying-glass"></i></button>
  </div>
  <div class="search-suggestions">
    <span>Ví dụ: Toán lớp 10, Hóa cơ bản, Đề cương THPT...</span>
  </div>
</section>

<!-- GIỚI THIỆU -->
<section class="about-section">
  <div class="container">
    <h2>Về Tutor Express</h2>
    <p>
      Tutor Express là nền tảng kết nối học viên và gia sư đáng tin cậy, giúp bạn tìm được người dạy phù hợp chỉ trong vài phút.
      Chúng tôi mang đến trải nghiệm học tập linh hoạt, hiệu quả và đầy cảm hứng.
    </p>
  </div>
</section>

<!-- MÔN HỌC -->
<section class="subject-section">
  <h2>Các môn học phổ biến</h2>
  <div class="subject-grid">
    <div class="subject-card"><i class="fa-solid fa-calculator"></i><h3>Toán học</h3><p>Tư duy logic & kỹ năng giải quyết vấn đề.</p></div>
    <div class="subject-card"><i class="fa-solid fa-flask"></i><h3>Hóa học</h3><p>Hiểu sâu bản chất, học dễ dàng hơn.</p></div>
    <div class="subject-card"><i class="fa-solid fa-atom"></i><h3>Vật lý</h3><p>Khám phá thế giới qua công thức & hiện tượng.</p></div>
  </div>
</section>

<!-- LỢI ÍCH -->
<section class="benefit-section">
  <h2>Tại sao chọn Tutor Express?</h2>
  <div class="benefit-grid">
    <div class="benefit-item"><i class="fa-solid fa-user-shield"></i><h3>Gia sư uy tín</h3><p>Kiểm duyệt kỹ lưỡng, chuyên môn vững vàng.</p></div>
    <div class="benefit-item"><i class="fa-solid fa-handshake"></i><h3>Kết nối nhanh</h3><p>Chỉ vài bước đơn giản là có thể học ngay.</p></div>
    <div class="benefit-item"><i class="fa-solid fa-comments"></i><h3>Hỗ trợ 24/7</h3><p>Đội ngũ sẵn sàng giúp bạn bất cứ lúc nào.</p></div>
  </div>
</section>

<!-- GIA SƯ NỔI BẬT -->
<section class="mentor-carousel">
  <h2>Gia sư nổi bật</h2>
  <div class="mentor-track">
    <?php
    $stmt = $conn->prepare("
        SELECT gs.*, nd.HoTen, nd.Avatar, nd.SDT
        FROM giasu gs
        JOIN nguoidung nd ON gs.id_nguoidung = nd.id
        WHERE nd.VaiTro = 'giasu' AND nd.TrangThai = 'active'
        ORDER BY gs.KinhNghiem DESC
        LIMIT 6
    ");
    $stmt->execute();
    $giasus = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($giasus) > 0) {
      foreach ($giasus as $gs) {
        $avatar = !empty($gs['Avatar']) ? 'frontend/assets/img/' . htmlspecialchars($gs['Avatar']) : 'frontend/assets/img/default-avatar.png';
        echo '<div class="profile-card">';
        echo '  <div class="card-header">';
        echo '    <img src="' . $avatar . '" alt="Avatar">';
        echo '  </div>';
        echo '  <div class="card-body">';
        echo '    <h3>' . htmlspecialchars($gs['HoTen']) . '</h3>';
        echo '    <p><i class="fa-solid fa-book"></i> ' . htmlspecialchars($gs['ChuyenNganh']) . '</p>';
        echo '    <p><i class="fa-solid fa-graduation-cap"></i> ' . htmlspecialchars($gs['BangCap']) . '</p>';
        echo '    <p><i class="fa-solid fa-briefcase"></i> ' . htmlspecialchars($gs['KinhNghiem']) . ' năm kinh nghiệm</p>';
        echo '    <p><i class="fa-solid fa-phone"></i> ' . htmlspecialchars($gs['SDT'] ?? 'Chưa cập nhật') . '</p>';
        echo '  </div>';
        echo '</div>';
      }
    } else {
      echo '<p class="no-mentor">Hiện chưa có gia sư nào hoạt động.</p>';
    }
    ?>
  </div>
</section>

<!-- PHẢN HỒI -->
<section class="testimonial-section">
  <h2>Phản hồi từ học viên</h2>
  <div class="testimonial-grid">
    <div class="testimonial-card">
      <p>"Gia sư tận tâm, dạy dễ hiểu. Mình đã cải thiện điểm Toán đáng kể!"</p>
      <h4>– Minh Anh, lớp 11</h4>
    </div>
    <div class="testimonial-card">
      <p>"Giao diện thân thiện, dễ tìm người dạy phù hợp. Rất hài lòng!"</p>
      <h4>– Huyền Trang, phụ huynh</h4>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <h2>Hãy bắt đầu hành trình học tập của bạn ngay hôm nay!</h2>
  <a href="#" class="cta-btn" id="btnCTA">Đăng ký ngay</a>
</section>

</body>
</html>
