<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; } 

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$route = str_replace('/shop-api', '', $path);
if ($route === '/auth/login') {
    require_once __DIR__ . '/auth/login.php';
    exit;
}

require_once __DIR__ . '/middleware/AuthMiddleware.php';
if (!AuthMiddleware::checkAuth()) {
    AuthMiddleware::sendUnauthorized();
}


?>