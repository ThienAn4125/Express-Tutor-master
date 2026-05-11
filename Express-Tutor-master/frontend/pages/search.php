<?php
// frontend/pages/search.php
require_once __DIR__ . '/../../backend/config.php';
$database = new Database();
$conn = $database->connect();

// Lấy từ khóa (tên param: keyword)
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$keywordLike = '%' . $keyword . '%';
?>

<h2 class="search-title">Kết quả tìm kiếm cho: "<?= htmlspecialchars($keyword) ?>"</h2>

<?php
if ($keyword === '') {
    echo "<p>Vui lòng nhập từ khóa.</p>";
    return;
}

/* =========================
   TÌM TÀI LIỆU (bảng tailieu)
   ========================= */
$stmt = $conn->prepare("
    SELECT tl.*, nd.HoTen AS TenGiaSu
    FROM tailieu tl
    JOIN giasu gs ON tl.id_giasu = gs.id
    JOIN nguoidung nd ON gs.id_nguoidung = nd.id
    WHERE tl.TieuDe LIKE :kw OR tl.MoTa LIKE :kw
");
$stmt->execute(['kw' => $keywordLike]);
$docs = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   TÌM GIA SƯ (bảng giasu + nguoidung)
   ========================= */
$stmt = $conn->prepare("
    SELECT gs.id AS GiaSuID, nd.HoTen
    FROM giasu gs
    JOIN nguoidung nd ON gs.id_nguoidung = nd.id
    WHERE nd.HoTen LIKE :kw
");
$stmt->execute(['kw' => $keywordLike]);
$tutors = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* =========================
   NẾU TÌM THẤY GIA SƯ → LẤY LỚP HỌC (bảng lop_hoc dùng cột id_giasu)
   ========================= */
$courses = [];
if (!empty($tutors)) {
    $gsId = $tutors[0]['GiaSuID'];

    $stmt = $conn->prepare("
        SELECT lh.*, nd.HoTen AS TenGiaSu
        FROM lop_hoc lh
        LEFT JOIN giasu gs ON lh.id_giasu = gs.id
        LEFT JOIN nguoidung nd ON gs.id_nguoidung = nd.id
        WHERE lh.id_giasu = :gs
        ORDER BY lh.id DESC
    ");
    $stmt->execute(['gs' => $gsId]);
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="result-container">

    <!-- TÀI LIỆU -->
    <h3 class="section-title">📘 Tài liệu</h3>
    <?php if ($docs): ?>
        <ul class="result-list">
        <?php foreach ($docs as $d): ?>
            <li>
                <a href="index.php?page=viewfile&id=<?= (int)$d['id'] ?>">
                    <strong><?= htmlspecialchars($d['TieuDe']) ?></strong>
                </a>
                <div class="meta">Gia sư: <?= htmlspecialchars($d['TenGiaSu'] ?? '—') ?></div>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Không tìm thấy tài liệu.</p>
    <?php endif; ?>

    <!-- LỚP HỌC CỦA GIA SƯ -->
    <?php if ($courses): ?>
        <h3 class="section-title"><i class="fa-solid fa-list-ol"></i> Các lớp học của gia sư <?= htmlspecialchars($tutors[0]['HoTen'] ?? '') ?></h3>
        <ul class="result-list">
        <?php foreach ($courses as $lh): ?>
            <li>
                <a href="index.php?page=class&id_monhoc=<?= (int)$lh['id'] ?>">
                    <?= htmlspecialchars($lh['TenLop']) ?>
                </a>
                <div class="meta"><?= nl2br(htmlspecialchars($lh['MoTa'] ?? '')) ?></div>

                <?php if (!empty($lh['TepTin'])): ?>
                    <a class="pdf-link" href="index.php?page=tailieu&file=<?= urlencode($lh['TepTin']) ?>">📄 Xem tài liệu</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</div>

<style>
.result-container{margin-top:12px}
.section-title{margin-top:18px;color:#333}
.result-list{list-style:none;padding:0;margin:0}
.result-list li{background:#fff;padding:12px;border-radius:8px;margin-bottom:10px;box-shadow:0 2px 6px rgba(0,0,0,0.05)}
.meta{font-size:13px;color:#555;margin-top:6px}
.pdf-link{display:inline-block;margin-top:8px;background:#28a745;color:#fff;padding:6px 10px;border-radius:6px;text-decoration:none}
</style>
