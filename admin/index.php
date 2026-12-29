<?php
// Điểm tiếp nhận mọi yêu cầu của khu vực Admin (Front Controller)
require_once __DIR__ . "/../controllers/admin/DashboardController.php";
require_once __DIR__ . "/../controllers/admin/CategoryController.php";
require_once __DIR__ . "/../controllers/admin/BrandController.php";
require_once __DIR__ . "/../controllers/admin/ProductController.php";
require_once __DIR__ . "/../controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

// page => tên Controller
$controllers = [
    "dashboard" => "DashboardController",
    "category" => "CategoryController",
    "brand" => "BrandController",
    "product" => "ProductController",
    "user" => "UserController",
];

// Chỉ cho phép gọi các action trong danh sách này
$allowedActions = ["index", "create", "store", "edit", "update", "delete"];

if (!isset($controllers[$page])) {
    // Trả về mã trạng thái HTTP 404 (Not Found)
    http_response_code(404);
    echo "Trang không tồn tại.";
    exit;
}

$controller = new $controllers[$page]();

if (!in_array($action, $allowedActions, true) || !method_exists($controller, $action)) {
    http_response_code(404);
    echo "Chức năng không tồn tại.";
    exit;
}

$controller->$action();
