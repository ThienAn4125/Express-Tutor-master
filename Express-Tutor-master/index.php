<?php
session_start();
require_once __DIR__ . '/backend/config.php';

$is_logged_in = isset($_SESSION['user']) && is_array($_SESSION['user']) && !empty($_SESSION['user']);
$page = $_GET['page'] ?? 'home';
$pagePath = require __DIR__ . '/routes/url.php';
if (!is_file($pagePath)) {
    $pagePath = __DIR__ . '/frontend/pages/error.php';
}
function loadPageScript($page) {
    $pageJs = __DIR__ . "/frontend/assets/js/{$page}.js";
    if (is_file($pageJs)) {
        echo "<script src=\"frontend/assets/js/{$page}.js\" defer></script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tutor Express</title>
    <link rel="stylesheet" href="frontend/assets/css/main.css">
    <link rel="stylesheet" href="frontend/assets/css/authModals.css">
    <link rel="stylesheet" href="fontawesome-free-6.7.2-web/css/all.css">
</head>
<body>
    <?php include __DIR__ . '/frontend/components/header.php'; ?>
    <?php if (isset($_SESSION['user'])): ?>
    <script>
        window.userId = <?= json_encode($_SESSION['user']['id']); ?>;
    </script>
    <?php endif; ?>

    <main id="content">
        <?php include $pagePath; ?>
    </main>

    <?php include __DIR__ . '/frontend/components/footer.php'; ?>

    <?php if (!$is_logged_in): ?>
        <?php include __DIR__ . '/frontend/components/authModals.php'; ?>
    <?php endif; ?>

    <script src="frontend/assets/js/script.js" defer></script>
    <script src="frontend/assets/js/authModals.js" defer></script>
    <script src="frontend/assets/js/header.js" defer></script>

    <?php loadPageScript($page); ?>
</body>
</html>
