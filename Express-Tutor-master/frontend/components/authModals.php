<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<?php $is_logged_in = isset($_SESSION['user']); ?>

<?php if (!$is_logged_in): ?>
<div class="modal-overlay" id="modalOverlay">
  <div class="auth-modal">

    <!-- Close icon -->
    <i class="close-modal fa-solid fa-xmark fa-lg" id="closeModal" aria-label="Đóng"></i>

    <!-- ===== FORM LOGIN ===== -->
    <form id="loginForm" class="auth-form active" method="POST" action="backend/login.php">
      <h2>Đăng Nhập</h2>

      <?php if (isset($_SESSION['login_error'])): ?>
      <p class="error-message"><?= htmlspecialchars($_SESSION['login_error']); unset($_SESSION['login_error']); ?></p>
      <?php endif; ?>

      <div class="form-group">
        <label for="loginEmail">Email</label>
        <input id="loginEmail" type="email" name="Email" placeholder="Nhập email" required>
      </div>

      <div class="form-group">
        <label for="loginPassword">Mật khẩu</label>
        <input id="loginPassword" type="password" name="MatKhau" placeholder="Nhập mật khẩu" required>
      </div>

      <button type="submit" class="btn-primary">Đăng nhập</button>
      <p>Chưa có tài khoản? <a href="#" id="showRegister">Đăng ký</a></p>
    </form>

    <!-- ===== FORM REGISTER ===== -->
    <form id="registerForm" class="auth-form" method="POST" action="backend/register.php">
      <h2>Đăng Ký</h2>

      <?php if (isset($_SESSION['register_error'])): ?>
      <p class="error-message"><?= htmlspecialchars($_SESSION['register_error']); unset($_SESSION['register_error']); ?></p>
      <?php endif; ?>

      <div class="form-group">
        <label for="roleSelect">Vai trò</label>
        <select id="roleSelect" name="VaiTro" required>
          <option value="">-- Chọn loại tài khoản --</option>
          <option value="phuhuynh">Phụ huynh</option>
          <option value="hocvien">Học viên</option>
          <option value="giasu">Gia sư</option>
        </select>
      </div>

      <div class="form-group">
        <label for="regHoTen">Họ và tên</label>
        <input id="regHoTen" type="text" name="HoTen" placeholder="Nhập họ và tên" required>
      </div>

      <div class="form-group">
        <label for="regEmail">Email</label>
        <input id="regEmail" type="email" name="Email" placeholder="Nhập email" required>
      </div>

      <div class="form-group">
        <label for="regPassword">Mật khẩu</label>
        <input id="regPassword" type="password" name="MatKhau" placeholder="Tạo mật khẩu" required>
      </div>

      <div class="form-group">
        <label for="regConfirm">Xác nhận mật khẩu</label>
        <input id="regConfirm" type="password" name="XacNhanMatKhau" placeholder="Nhập lại mật khẩu" required>
      </div>

      <!-- ROLE FORMS -->
      <div class="role-form role-phuhuynh" aria-hidden="true">
        <div class="form-group">
          <label for="SoDienThoai">Số điện thoại</label>
          <input id="SoDienThoai" type="text" name="SoDienThoai" placeholder="Số điện thoại">
        </div>
        <div class="form-group">
          <label for="DiaChi">Địa chỉ</label>
          <input id="DiaChi" type="text" name="DiaChi" placeholder="Địa chỉ">
        </div>
      </div>

      <div class="role-form role-hocvien" aria-hidden="true">
        <div class="form-group">
          <label for="CapHoc">Cấp học</label>
          <select id="CapHoc" name="CapHoc">
            <option value="">-- Chọn cấp học --</option>
            <option value="Tiểu học">Tiểu học</option>
            <option value="THCS">THCS</option>
            <option value="THPT">THPT</option>
          </select>
        </div>
        <div class="form-group">
          <label for="Lop">Lớp</label>
          <input id="Lop" type="text" name="Lop" placeholder="Lớp học">
        </div>
        <div class="form-group">
          <label for="Truong">Trường</label>
          <input id="Truong" type="text" name="Truong" placeholder="Tên trường">
        </div>
      </div>

      <div class="role-form role-giasu" aria-hidden="true">
        <div class="form-group">
          <label for="ChuyenNganh">Chuyên ngành</label>
          <input id="ChuyenNganh" type="text" name="ChuyenNganh" placeholder="Chuyên ngành">
        </div>
        <div class="form-group">
          <label for="BangCap">Bằng cấp</label>
          <input id="BangCap" type="text" name="BangCap" placeholder="Bằng cấp / mô tả">
        </div>
        <div class="form-group">
          <label for="KinhNghiem">Kinh nghiệm (năm)</label>
          <input id="KinhNghiem" type="number" name="KinhNghiem" min="0" placeholder="Số năm kinh nghiệm">
        </div>
        <div class="form-group">
          <label for="GioiThieu">Giới thiệu</label>
          <textarea id="GioiThieu" name="GioiThieu" placeholder="Giới thiệu bản thân"></textarea>
        </div>
      </div>

      <button type="submit" class="btn-primary">Đăng ký</button>
      <p>Đã có tài khoản? <a href="#" id="showLogin">Đăng nhập</a></p>
    </form>
  </div>
</div>
<?php endif; ?>
