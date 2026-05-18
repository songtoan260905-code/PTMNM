<?php

require_once 'app/config/config.php';
require_once 'app/helpers/SessionHelper.php';

SessionHelper::start();

$url = $_GET['url'] ?? '';

// Hỗ trợ URL đẹp /webbanhang/Product/add khi mod_rewrite hoạt động
if ($url === '' && !empty($_SERVER['REQUEST_URI'])) {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = str_replace('\\', '/', $path);

    if (BASE_URL !== '' && strpos($path, BASE_URL) === 0) {
        $path = substr($path, strlen(BASE_URL));
    }

    $path = trim($path, '/');
    if ($path !== '' && strpos($path, 'index.php') !== 0) {
        $url = $path;
    }
}

$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'DefaultController';
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

$controllerFile = ROOT_PATH . '/app/controllers/' . $controllerName . '.php';

if (!file_exists($controllerFile)) {
    die('Controller not found: ' . htmlspecialchars($controllerName));
}

require_once $controllerFile;

$controller = new $controllerName();

if (!method_exists($controller, $action)) {
    die('Action not found: ' . htmlspecialchars($action));
}

call_user_func_array([$controller, $action], array_slice($url, 2));
