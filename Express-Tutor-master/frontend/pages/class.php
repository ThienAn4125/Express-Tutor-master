<?php
require_once 'backend/config.php';
$database = new Database();
$conn = $database->connect();

// Nhận bộ lọc và tìm kiếm
$id_monhoc   = isset($_GET['id_monhoc']) ? (int)$_GET['id_monhoc'] : 0;
$id_giasu    = isset($_GET['id_giasu']) ? (int)$_GET['id_giasu'] : 0;
$id_lop      = isset($_GET['id_lop']) ? (int)$_GET['id_lop'] : 0;
$ten_monhoc  = isset($_GET['ten_monhoc']) ? trim($_GET['ten_monhoc']) : '';
$ten_giasu   = isset($_GET['ten_giasu']) ? trim($_GET['ten_giasu']) : '';
$ten_lop     = isset($_GET['ten_lop']) ? trim($_GET['ten_lop']) : '';

echo '<link rel="stylesheet" href="frontend/assets/css/class.css">';
echo '<script src="frontend/assets/js/class.js" defer></script>';
echo '<div class="class-page">';

try {
    // Lấy danh sách môn học, gia sư, lớp
    $ds_monhoc = $conn->query("SELECT id, TenMonHoc FROM monhoc ORDER BY TenMonHoc ASC")->fetchAll(PDO::FETCH_ASSOC);
    $ds_giasu  = $conn->query("SELECT gs.id, nd.HoTen FROM giasu gs JOIN nguoidung nd ON gs.id_nguoidung = nd.id ORDER BY nd.HoTen ASC")->fetchAll(PDO::FETCH_ASSOC);
    $ds_lop    = $conn->query("SELECT id, TenLop FROM lop_hoc ORDER BY TenLop ASC")->fetchAll(PDO::FETCH_ASSOC);

    // ==== FORM TÌM KIẾM ====
    ?>
    <form method="GET" action="" class="filter-form">
        <input type="hidden" name="page" value="class">

        <div class="filter-item">
            <label>Môn học:</label>
            <input type="text" name="ten_monhoc" placeholder="Nhập tên môn học" value="<?php echo htmlspecialchars($ten_monhoc); ?>">
            <select name="id_monhoc">
                <option value="0">-- Tất cả --</option>
                <?php foreach ($ds_monhoc as $m) : ?>
                    <option value="<?php echo $m['id']; ?>" <?php echo ($id_monhoc === (int)$m['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($m['TenMonHoc']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-item">
            <label>Gia sư:</label>
            <input type="text" name="ten_giasu" placeholder="Nhập tên gia sư" value="<?php echo htmlspecialchars($ten_giasu); ?>">
            <select name="id_giasu">
                <option value="0">-- Tất cả --</option>
                <?php foreach ($ds_giasu as $gs) : ?>
                    <option value="<?php echo $gs['id']; ?>" <?php echo ($id_giasu === (int)$gs['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($gs['HoTen']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-item">
            <label>Lớp:</label>
            <input type="text" name="ten_lop" placeholder="Nhập tên lớp" value="<?php echo htmlspecialchars($ten_lop); ?>">
            <select name="id_lop">
                <option value="0">-- Tất cả --</option>
                <?php foreach ($ds_lop as $l) : ?>
                    <option value="<?php echo $l['id']; ?>" <?php echo ($id_lop === (int)$l['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($l['TenLop']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-item">
            <button type="submit" class="btn btn-search">Tìm kiếm</button>
        </div>
    </form>
    <?php

    // ==== XEM CHI TIẾT LỚP ====
    if ($id_lop > 0) {
        $stmt = $conn->prepare("
            SELECT lh.*, nd.HoTen AS NguoiTao, mh.TenMonHoc
            FROM lop_hoc lh
            LEFT JOIN giasu gs ON lh.id_giasu = gs.id
            LEFT JOIN nguoidung nd ON gs.id_nguoidung = nd.id
            LEFT JOIN monhoc mh ON lh.id_monhoc = mh.id
            WHERE lh.id = ? LIMIT 1
        ");
        $stmt->execute([$id_lop]);
        $lop = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($lop) {
            ?>
            <div class="class-detail">
                <h2><?php echo htmlspecialchars($lop['TenLop']); ?></h2>
                <p><strong>Môn học:</strong> <?php echo htmlspecialchars($lop['TenMonHoc']); ?></p>
                <p><strong>Gia sư:</strong> <?php echo htmlspecialchars($lop['NguoiTao']); ?></p>
                <p><strong>Học phí:</strong> <?php echo number_format($lop['HocPhi'],0,',','.'); ?> VNĐ</p>
                <p><strong>Lịch học:</strong> <?php echo htmlspecialchars($lop['LichHoc'] ?? 'Chưa có lịch'); ?></p>
                <p><strong>Mô tả:</strong> <?php echo nl2br(htmlspecialchars($lop['MoTa'])); ?></p>
                <p><strong>Số lượng:</strong> <?php echo intval($lop['SoLuongHienTai']); ?>/<?php echo intval($lop['SoLuongToiDa']); ?></p>
                <p><strong>Trạng thái:</strong> <?php echo htmlspecialchars($lop['TrangThai']); ?></p>

                <div class="class-actions">
                    <a href="index.php?page=class" class="btn btn-back">← Quay lại</a>
                    <?php if (mb_strtolower($lop['TrangThai'], 'UTF-8') !== 'đã đóng') : ?>
                        <button class="btn btn-join" id="registerClassBtn" data-lop="<?php echo $lop['id']; ?>">Đăng ký lớp</button>
                    <?php else: ?>
                        <span class="btn disabled">Đã đóng</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        } else {
            echo "<p class='no-data'>Lớp học không tồn tại.</p>";
        }

        echo '</div>'; 
        return;
    }

    // ==== DANH SÁCH LỚP ====
    $where = [];
    $params = [];

    if ($id_monhoc > 0) { $where[] = "lh.id_monhoc = ?"; $params[] = $id_monhoc; }
    if ($id_giasu > 0) { $where[] = "lh.id_giasu = ?"; $params[] = $id_giasu; }
    if ($id_lop > 0)    { $where[] = "lh.id = ?"; $params[] = $id_lop; }
    if (!empty($ten_monhoc)) { $where[] = "mh.TenMonHoc LIKE ?"; $params[] = "%$ten_monhoc%"; }
    if (!empty($ten_giasu))  { $where[] = "nd.HoTen LIKE ?"; $params[] = "%$ten_giasu%"; }
    if (!empty($ten_lop))    { $where[] = "lh.TenLop LIKE ?"; $params[] = "%$ten_lop%"; }

    $whereSql = count($where) ? "WHERE ".implode(" AND ", $where) : "";

    $stmt = $conn->prepare("
        SELECT lh.*, nd.HoTen AS NguoiTao, mh.TenMonHoc
        FROM lop_hoc lh
        LEFT JOIN giasu gs ON lh.id_giasu = gs.id
        LEFT JOIN nguoidung nd ON gs.id_nguoidung = nd.id
        LEFT JOIN monhoc mh ON lh.id_monhoc = mh.id
        $whereSql
        ORDER BY lh.id DESC
    ");
    $stmt->execute($params);
    $lops = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo '<h2 class="class-list-title"><i class="fa-solid fa-school"></i> Danh sách lớp học</h2>';

    if ($lops) {
        echo '<div class="class-list">';
        foreach ($lops as $lop) {
            $isClosed = mb_strtolower($lop['TrangThai'], 'UTF-8') === 'đã đóng';
            ?>
            <div class="class-card <?php echo $isClosed ? 'closed' : ''; ?>">
                <h3><?php echo htmlspecialchars($lop['TenLop']); ?></h3>
                <p><strong>Môn:</strong> <?php echo htmlspecialchars($lop['TenMonHoc']); ?></p>
                <p><strong>Gia sư:</strong> <?php echo htmlspecialchars($lop['NguoiTao']); ?></p>
                <p><strong>Học phí:</strong> <?php echo number_format($lop['HocPhi'],0,',','.'); ?> VNĐ</p>
                <p><strong>Lịch học:</strong> <?php echo htmlspecialchars($lop['LichHoc'] ?? 'Chưa có lịch'); ?></p>
                <p><strong>Trạng thái:</strong> <?php echo htmlspecialchars($lop['TrangThai']); ?></p>
                <a class="btn <?php echo $isClosed ? 'disabled' : 'btn-check'; ?>" href="index.php?page=class&id_lop=<?php echo $lop['id']; ?>">
                    <?php echo $isClosed ? 'Đã đóng' : 'Xem chi tiết'; ?>
                </a>
            </div>
            <?php
        }
        echo '</div>';
    } else {
        echo "<p class='no-data'> Không tìm thấy lớp nào.</p>";
    }

} catch (PDOException $e) {
    echo "<p class='error'> Lỗi truy vấn: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo '</div>';
?>
