<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/ProductController.php';

$database = new Database();
$db = $database->connect();
$controller = new ProductController($db);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        http_response_code(404);
        echo 'Không tìm thấy trang.';
        break;
}
