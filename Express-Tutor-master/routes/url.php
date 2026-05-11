<?php
$page = $_GET['page'] ?? 'home';

$allowed_pages = [
    'home',
    'search',
    'subject',
    'class',
    'files',
    'viewfile',
    'emulation',
    'ranking',
    'contact'
];

if (!in_array($page, $allowed_pages, true)) {
    $page = 'error';
}

$pageFile = basename($page) . '.php';

return __DIR__ . "/../frontend/pages/{$pageFile}";
