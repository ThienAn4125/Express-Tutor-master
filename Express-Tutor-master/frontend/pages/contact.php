<?php
require_once 'backend/config.php';
$database = new Database();
$conn = $database->connect();
$id_user = $_SESSION['user']['id'] ?? null;

// Kiểm tra user đã đăng nhập
$is_logged_in = isset($_SESSION['user']) && !empty($_SESSION['user']);

// Load phản hồi admin
$replies = [];
if($id_user){
    $stmt = $conn->prepare("
        SELECT 
            lh.id AS lienhe_id, 
            lh.tieu_de, 
            lh.noidung AS user_msg, 
            lh.thoigian AS user_time, 
            pa.noidung AS admin_msg, 
            pa.thoigian AS admin_time, 
            nd.HoTen AS admin_name
        FROM lien_he lh
        LEFT JOIN phan_hoi_admin pa ON lh.id = pa.id_lienhe
        LEFT JOIN nguoidung nd ON pa.id_admin = nd.id
        WHERE lh.id_nguoidung = ?
        ORDER BY lh.thoigian ASC, pa.thoigian ASC
    ");
    $stmt->execute([$id_user]);
    $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<section class="contact-section">
  <h2><i class="fa-solid fa-envelope-open-text"></i> Liên Hệ Với Chúng Tôi</h2>
  <p class="intro">
    Chúng tôi luôn sẵn sàng lắng nghe ý kiến đóng góp và phản hồi từ bạn.  
    Hãy để lại tin nhắn, chúng tôi sẽ phản hồi sớm nhất có thể!
  </p>

  <div class="contact-container">
    <!-- FORM LIÊN HỆ -->
    <form action="backend/send_contact.php" method="POST" class="contact-form">
      <div class="form-group">
        <label for="name"><i class="fa-solid fa-user"></i> Họ và tên</label>
        <input type="text" id="name" name="name" placeholder="Nhập họ và tên..." required>
      </div>

      <div class="form-group">
        <label for="email"><i class="fa-solid fa-envelope"></i> Email</label>
        <input type="email" id="email" name="email" placeholder="Nhập email của bạn..." required>
      </div>

      <div class="form-group">
        <label for="subject"><i class="fa-solid fa-tag"></i> Tiêu đề</label>
        <input type="text" id="subject" name="subject" placeholder="Nhập tiêu đề..." required>
      </div>

      <div class="form-group">
        <label for="message"><i class="fa-solid fa-comment-dots"></i> Nội dung phản hồi</label>
        <textarea id="message" name="message" rows="5" placeholder="Viết nội dung bạn muốn gửi..." required></textarea>
      </div>

      <button type="submit" class="btn-send" id="send_message"><i class="fa-solid fa-paper-plane"></i> Gửi Phản Hồi</button>
    </form>

    <!-- HIỂN THỊ PHẢN HỒI ADMIN -->
    <?php if($is_logged_in && $replies): ?>
      <div class="admin-replies">
        <h3>Phản hồi từ Admin</h3>
        <?php foreach($replies as $r): ?>
          <div class="reply-block">
            <p><strong>Bạn:</strong> <?= htmlspecialchars($r['user_msg']) ?> <em>(<?= $r['user_time'] ?>)</em></p>
            <?php if($r['admin_msg']): ?>
              <p><strong><?= htmlspecialchars($r['admin_name']) ?> (Admin):</strong> <?= htmlspecialchars($r['admin_msg']) ?> <em>(<?= $r['admin_time'] ?>)</em></p>
            <?php endif; ?>
            <hr>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- THÔNG TIN LIÊN HỆ -->
    <div class="contact-info">
      <h3><i class="fa-solid fa-circle-info"></i> Thông Tin Liên Hệ</h3>
      <ul>
        <li><i class="fa-solid fa-map-marker-alt"></i> 459 Tôn Đức Thắng, Hoà Khánh Nam, Liên Chiểu, Đà Nẵng</li>
        <li><i class="fa-solid fa-phone"></i> Hotline: <a href="tel:19001234">1900 1234</a></li>
        <li><i class="fa-solid fa-envelope"></i> Email: <a href="mailto:support@tutorexpress.vn">support@tutorexpress.vn</a></li>
      </ul>

      <div class="social-icons">
        <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#"><i class="fa-brands fa-instagram"></i></a>
        <a href="#"><i class="fa-brands fa-youtube"></i></a>
        <a href="#"><i class="fa-brands fa-tiktok"></i></a>
      </div>

      <!-- BẢN ĐỒ -->
      <div class="map">
        <iframe
          src="https://www.google.com/maps?q=459+Ton+Duc+Thang,Hoa+Khanh+Nam,+Lien+Chieu,+Da+Nang&output=embed"
          width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
      </div>
    </div>
  </div>
</section>

<?php if (!$is_logged_in): ?>
<script>
document.getElementById('send_message')?.addEventListener('click', () => {
    // Mở modal đăng nhập
    const modalOverlay = document.getElementById('modalOverlay');
    if(modalOverlay) {
        modalOverlay.style.display = 'flex';
        document.getElementById('loginForm').classList.add('active');
        document.getElementById('registerForm').classList.remove('active');
    }
});
</script>
<?php endif; ?>
