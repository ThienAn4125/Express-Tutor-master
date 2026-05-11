<?php 
if (session_status() === PHP_SESSION_NONE) session_start();
$is_logged_in = isset($_SESSION['user']); 
?>
<header class="main-header">
  <div class="header-inner">
    <!-- Menu Toggle (mobile) -->
    <div class="menu-toggle" id="menuToggle">
      <span></span><span></span><span></span>
    </div>

    <!-- Logo -->
    <div class="logo">
      <a href="?page=home">
        <img src="frontend/assets/img/logo.png" alt="Tutor Express">
        <span class="brand-name">Tutor Express</span>
      </a>
    </div>

    <!-- Navigation -->
    <nav class="nav-menu" id="navMenu">
      <ul>
        <li><a href="?page=home" class="<?= ($_GET['page'] ?? 'home') === 'home' ? 'active' : '' ?>"><i class="fa-solid fa-house"></i>Trang Chủ</a></li>
        <li><a href="?page=class" class="<?= ($_GET['page'] ?? '') === 'class' ? 'active' : '' ?>"><i class="fa-solid fa-book"></i>Khóa Học</a></li>
        <li><a href="?page=files" class="<?= ($_GET['page'] ?? '') === 'files' ? 'active' : '' ?>"><i class="fa-solid fa-book-open"></i>Đề Cương</a></li>
        <li><a href="?page=emulation" class="<?= ($_GET['page'] ?? '') === 'emulation' ? 'active' : '' ?>"><i class="fa-solid fa-person-running"></i>Thi Đua</a></li>
        <li><a href="?page=ranking" class="<?= ($_GET['page'] ?? '') === 'ranking' ? 'active' : '' ?>"><i class="fa-solid fa-ranking-star"></i>Xếp Hạng</a></li>
        <li><a href="?page=contact" class="<?= ($_GET['page'] ?? '') === 'contact' ? 'active' : '' ?>"><i class="fa-solid fa-envelope"></i>Liên Hệ</a></li>
      </ul>
    </nav>

  <div class="user-section">
    <?php if (!$is_logged_in): ?>
      <a href="#" id="openLogin"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
    <?php else: ?>
      <span id="userName"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['user']['HoTen']) ?></span>
      <div id="userDropdown" class="user-dropdown">
        <p><strong><?= htmlspecialchars($_SESSION['user']['HoTen']) ?></strong></p>
        <p>Email: <?= htmlspecialchars($_SESSION['user']['Email']) ?></p>
        <a href="backend/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
      </div>
    <?php endif; ?>
  </div>
</header>

<div id="modalContainer"></div>
