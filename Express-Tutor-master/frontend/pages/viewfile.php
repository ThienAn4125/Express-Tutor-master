<?php
require_once 'backend/config.php';
$database = new Database();
$conn = $database->connect(); 

$is_logged_in = isset($_SESSION['user']);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $conn->prepare("
    SELECT TieuDe, MoTa, TepTin 
    FROM tailieu WHERE id = :id
");
$stmt->execute([':id' => $id]);
$file = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$file) {
    echo "<h3>Không tìm thấy tài liệu.</h3>";
    exit;
}
?>
<link rel="stylesheet" href="frontend/assets/fontawesome/css/all.css">

<style>
  body {
    margin: 0;
    font-family: "Segoe UI", sans-serif;
    background: #f8f9fa;
    color: #333;
  }

  .container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 30px;
    position: relative;
  }

  .header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 15px;
  }

  .header h2 {
    margin: 0;
    font-size: 24px;
    color: #007bff;
    line-height: 1.3;
  }

  .download-btn {
    background: #28a745;
    color: #fff;
    padding: 10px 14px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    transition: 0.2s;
  }

  .download-btn:hover {
    background: #218838;
  }

  .desc {
    margin-bottom: 15px;
    font-size: 15px;
  }

  .file-viewer {
    height: 80vh;
    border: 1px solid #ddd;
    border-radius: 10px;
    overflow: hidden;
  }

  iframe {
    border: none;
    width: 100%;
    height: 100%;
  }

  @media (max-width: 768px) {
    .header {
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
    }

    .download-btn {
      align-self: flex-end;
    }
  }
</style>

<div class="container">
  <div class="header">
    <h2><?= htmlspecialchars($file['TieuDe']) ?></h2>

    <?php if ($is_logged_in): ?>
      <a href="<?= htmlspecialchars($file['TepTin']) ?>" download class="download-btn">
        <i class="fa-solid fa-download"></i> Tải về
      </a>
    <?php else: ?>
      <button class="download-btn" id="downloadLoginBtn">
        <i class="fa-solid fa-download"></i> Tải về
      </button>
    <?php endif; ?>
  </div>

  <?php if (!empty($file['MoTa'])): ?>
    <p class="desc"><strong>Mô tả:</strong> <?= htmlspecialchars($file['MoTa']) ?></p>
  <?php endif; ?>

  <div class="file-viewer">
    <iframe src="<?= htmlspecialchars($file['TepTin']) ?>" allow="autoplay"></iframe>
  </div>
</div>

<?php if (!$is_logged_in): ?>
<script>
document.getElementById('downloadLoginBtn')?.addEventListener('click', () => {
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
