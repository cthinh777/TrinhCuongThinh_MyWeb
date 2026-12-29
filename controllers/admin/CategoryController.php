<?php
require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $activePage = "category";
        $categories = [];
        $error = "";

        try {
            $dao = new CategoryDAO();
            $categories = $dao->getAll();
        } catch (PDOException $e) {
            // Không hiển thị thông tin kết nối/SQL nội bộ ra giao diện.
            error_log("CategoryController::index - " . $e->getMessage());
            $error = "Không thể tải dữ liệu. Vui lòng kiểm tra kết nối cơ sở dữ liệu.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
