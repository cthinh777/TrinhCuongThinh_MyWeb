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
    // Hiển thị form sửa danh mục
    public function edit(): void
    {
        $title = "Sửa danh mục";
        $activePage = "category";
        $error = "";

        $id = (int)($_GET["id"] ?? 0);

        try {
            $dao = new CategoryDAO();
            $category = $dao->getById($id);

            if (!$category) {
                header("Location: index.php?page=category");
                exit;
            }
        } catch (PDOException $e) {
            error_log("CategoryController::edit - " . $e->getMessage());
            $error = "Không thể tải thông tin danh mục.";
            $category = null;
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/edit.php";
        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }


    // Xử lý cập nhật danh mục
    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=category");
            exit;
        }

        $id = (int)($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int)($_POST["status"] ?? 0);

        if ($id <= 0 || $name === "") {
            header("Location: index.php?page=category&action=edit&id=" . $id);
            exit;
        }

        try {
            $dao = new CategoryDAO();

            $category = $dao->getById($id);

            if (!$category) {
                header("Location: index.php?page=category");
                exit;
            }

            $category->name = $name;
            $category->slug = $slug;
            $category->description = $description;
            $category->status = $status;

            $dao->update($category);

            header("Location: index.php?page=category");
            exit;
        } catch (PDOException $e) {
            error_log("CategoryController::update - " . $e->getMessage());
            die("Không thể cập nhật danh mục. Vui lòng kiểm tra lại dữ liệu.");
        }
    }


    // Xử lý xóa danh mục
    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=category");
            exit;
        }

        $id = (int)($_POST["id"] ?? 0);

        if ($id <= 0) {
            header("Location: index.php?page=category");
            exit;
        }

        try {
            $dao = new CategoryDAO();
            $dao->delete($id);

            header("Location: index.php?page=category");
            exit;
        } catch (PDOException $e) {
            error_log("CategoryController::delete - " . $e->getMessage());
            die("Không thể xóa danh mục. Có thể danh mục đang được sử dụng.");
        }
    }
}
