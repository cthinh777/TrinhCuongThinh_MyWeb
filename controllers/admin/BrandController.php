<?php
require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $title = "Quản lý thương hiệu";
        $activePage = "brand";
        $brands = [];
        $error = "";

        try {
            $dao = new BrandDAO();
            $brands = $dao->getAll();
        } catch (PDOException $e) {
            // Không hiển thị thông tin kết nối/SQL nội bộ ra giao diện.
            error_log("BrandController::index - " . $e->getMessage());
            $error = "Không thể tải dữ liệu. Vui lòng kiểm tra kết nối cơ sở dữ liệu.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/brand/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
