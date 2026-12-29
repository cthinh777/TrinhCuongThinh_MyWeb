<?php
require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $title = "Quản lý người dùng";
        $activePage = "user";
        $users = [];
        $error = "";

        try {
            $dao = new UserDAO();
            $users = $dao->getAll();
        } catch (PDOException $e) {
            // Không hiển thị thông tin kết nối/SQL nội bộ ra giao diện.
            error_log("UserController::index - " . $e->getMessage());
            $error = "Không thể tải dữ liệu. Vui lòng kiểm tra kết nối cơ sở dữ liệu.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/user/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}
