<?php
require_once __DIR__ . "/../../dao/ProductDAO.php";

class ProductController
{
    public function index(): void
    {
        $title = "Quản lý sản phẩm";
        $activePage = "product";
        $products = [];
        $error = "";

        try {
            $dao = new ProductDAO();
            $products = $dao->getAll();
        } catch (PDOException $e) {
            // Không hiển thị thông tin kết nối/SQL nội bộ ra giao diện.
            error_log("ProductController::index - " . $e->getMessage());
            $error = "Không thể tải dữ liệu. Vui lòng kiểm tra kết nối cơ sở dữ liệu.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/product/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
