<?php

// Tự nhận đường dẫn: /webbanhang hoặc /project1 tùy thư mục trong htdocs
$basePath = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if ($basePath === '/') {
    $basePath = '';
}
define('BASE_URL', $basePath);
define('ROOT_PATH', dirname(__DIR__, 2));

/**
 * Tạo URL routing qua index.php (chạy được kể cả khi mod_rewrite tắt)
 * Ví dụ: url('Product/add') => /webbanhang/index.php?url=Product/add
 */
function url($route = '')
{
    $route = trim($route, '/');
    if ($route === '') {
        return BASE_URL . '/index.php';
    }
    return BASE_URL . '/index.php?url=' . $route;
}

function asset_url($path)
{
    if (empty($path)) {
        return '';
    }
    return BASE_URL . '/' . ltrim($path, '/');
}
