<?php
// Điểm tiếp nhận yêu cầu của khu vực Admin (Front Controller).
require_once __DIR__ . "/../controllers/admin/DashboardController.php";
require_once __DIR__ . "/../controllers/admin/CategoryController.php";
require_once __DIR__ . "/../controllers/admin/BrandController.php";
require_once __DIR__ . "/../controllers/admin/ProductController.php";
require_once __DIR__ . "/../controllers/admin/UserController.php";

// Giữ tương thích với các URL cũ đang dùng trên giao diện trước đây.
$page = $_GET["page"] ?? "dashboard";
$aliases = [
    "tong-quan" => "dashboard",
    "danh-muc" => "category",
    "thuong-hieu" => "brand",
    "san-pham" => "product",
    "nguoi-dung" => "user"
];
$page = $aliases[$page] ?? $page;

$routes = [
    "dashboard" => DashboardController::class,
    "category" => CategoryController::class,
    "brand" => BrandController::class,
    "product" => ProductController::class,
    "user" => UserController::class
];

if (!isset($routes[$page])) {
    http_response_code(404);
    $title = "Không tìm thấy trang";
    ob_start();
    echo '<div class="alert alert-warning">Trang quản trị không tồn tại.</div>';
    $content = ob_get_clean();
    require __DIR__ . "/../views/admin/layouts/main.php";
    exit;
}

$controllerClass = $routes[$page];
$controller = new $controllerClass();

$action = $_GET["action"] ?? "index";

if ($page === "category") {
    switch ($action) {
        case "index":
            $controller->index();
            break;

        case "edit":
            $controller->edit();
            break;

        case "update":
            $controller->update();
            break;

        case "delete":
            $controller->delete();
            break;

        default:
            http_response_code(404);
            echo "Không tìm thấy chức năng.";
            break;
    }
} else {
    $controller->index();
}
