<?php
require_once __DIR__ . "/../../dao/ProductDAO.php";
require_once __DIR__ . "/../../dao/CategoryDAO.php";
require_once __DIR__ . "/../../dao/BrandDAO.php";

class ProductController
{
    public function index(): void
    {
        $action = $_GET["action"] ?? "";
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        $dao = new ProductDAO();

        // Xóa bằng POST để tránh xóa dữ liệu chỉ vì người dùng mở một đường link.
        if ($action === "delete" && $_SERVER["REQUEST_METHOD"] === "POST") {
            $deleteId = (int)($_POST["id"] ?? 0);
            try {
                if ($deleteId > 0 && $dao->delete($deleteId)) {
                    header("Location: index.php?page=product&message=deleted");
                } else {
                    header("Location: index.php?page=product&message=not_found");
                }
                exit;
            } catch (PDOException $e) {
                error_log("ProductController::delete - " . $e->getMessage());
                header("Location: index.php?page=product&message=delete_error");
                exit;
            }
        }

        if ($action === "create") {
            $this->create($dao);
            return;
        }

        if ($action === "edit") {
            $this->edit($dao, $id);
            return;
        }

        $title = "Quản lý sản phẩm";
        $activePage = "product";
        $products = [];
        $categories = [];
        $brands = [];
        $error = "";
        $search = trim($_GET["q"] ?? "");
        $categoryFilter = (int)($_GET["category_id"] ?? 0);
        $brandFilter = (int)($_GET["brand_id"] ?? 0);
        $statusFilter = $_GET["status"] ?? "";

        try {
            $products = $dao->getAll();
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();

            // Lọc danh sách theo từ khóa, danh mục, thương hiệu và trạng thái.
            $products = array_values(array_filter($products, function ($product) use ($search, $categoryFilter, $brandFilter, $statusFilter) {
                $matchesSearch = $search === ""
                    || stripos($product->name, $search) !== false
                    || stripos((string)$product->sku, $search) !== false;
                $matchesCategory = $categoryFilter <= 0 || (int)$product->category_id === $categoryFilter;
                $matchesBrand = $brandFilter <= 0 || (int)$product->brand_id === $brandFilter;
                $matchesStatus = $statusFilter === "" || (string)$product->status === (string)$statusFilter;
                return $matchesSearch && $matchesCategory && $matchesBrand && $matchesStatus;
            }));
        } catch (PDOException $e) {
            error_log("ProductController::index - " . $e->getMessage());
            $error = "Không thể tải dữ liệu. Vui lòng kiểm tra kết nối cơ sở dữ liệu.";
        }

        // Tạo bảng tra tên danh mục/thương hiệu để hiển thị trong danh sách.
        $categoryNames = [];
        foreach ($categories as $category) {
            $categoryNames[(int)$category->id] = $category->name;
        }
        $brandNames = [];
        foreach ($brands as $brand) {
            $brandNames[(int)$brand->id] = $brand->name;
        }

        ob_start();
        require __DIR__ . "/../../views/admin/product/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    private function create(ProductDAO $dao): void
    {
        $title = "Thêm sản phẩm";
        $activePage = "product";
        $error = "";
        $categories = (new CategoryDAO())->getAll();
        $brands = (new BrandDAO())->getAll();
        $form = ["sku" => "", "name" => "", "category_id" => 0, "brand_id" => 0,
            "price" => "", "sale_price" => "", "quantity" => 0, "description" => "",
            "status" => 1, "is_featured" => 0];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            foreach ($form as $key => $value) {
                if ($key === "is_featured") {
                    $form[$key] = isset($_POST[$key]) ? 1 : 0;
                } elseif (isset($_POST[$key])) {
                    $form[$key] = is_string($_POST[$key]) ? trim($_POST[$key]) : $_POST[$key];
                }
            }

            if ($form["name"] === "" || !is_numeric($form["price"]) || (float)$form["price"] < 0
                || filter_var($form["quantity"], FILTER_VALIDATE_INT) === false || (int)$form["quantity"] < 0
                || (int)$form["category_id"] <= 0) {
                $error = "Vui lòng nhập tên, giá, số lượng và chọn danh mục hợp lệ.";
            } elseif ($form["sale_price"] !== "" && (!is_numeric($form["sale_price"]) || (float)$form["sale_price"] < 0)) {
                $error = "Giá khuyến mãi phải là số không âm.";
            } else {
                $slug = $this->makeSlug($form["name"]);
                $product = new Product((int)$form["category_id"], (int)$form["brand_id"],
                    (string)$form["sku"], (string)$form["name"], (float)$form["price"]);
                $product->slug = $slug;
                $product->sale_price = $form["sale_price"] === "" ? null : (float)$form["sale_price"];
                $product->quantity = (int)$form["quantity"];
                $product->description = (string)$form["description"];
                $product->status = (int)$form["status"] === 0 ? 0 : 1;
                $product->is_featured = (int)$form["is_featured"];

                try {
                    $uploadedImage = $this->saveProductImage($_FILES["image"] ?? null);
                    if ($uploadedImage !== null) {
                        $product->image = $uploadedImage;
                    }
                    $dao->insert($product);
                    header("Location: index.php?page=product&message=created");
                    exit;
                } catch (RuntimeException $e) {
                    $error = $e->getMessage();
                } catch (PDOException $e) {
                    error_log("ProductController::create - " . $e->getMessage());
                    $error = "Không thể thêm sản phẩm. Hãy kiểm tra mã SKU hoặc dữ liệu nhập.";
                }
            }
        }

        ob_start();
        require __DIR__ . "/../../views/admin/product/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    private function edit(ProductDAO $dao, int $id): void
    {
        $title = "Sửa sản phẩm";
        $activePage = "product";
        $error = "";
        $product = null;
        $categories = [];
        $brands = [];

        try {
            $product = $dao->getById($id);
            if ($product === null) {
                header("Location: index.php?page=product&message=not_found");
                exit;
            }

            if ($_SERVER["REQUEST_METHOD"] === "POST") {
                $name = trim($_POST["name"] ?? "");
                $price = $_POST["price"] ?? "";
                $quantity = $_POST["quantity"] ?? "";
                $categoryId = (int)($_POST["category_id"] ?? 0);
                $brandId = (int)($_POST["brand_id"] ?? 0);
                $salePrice = trim($_POST["sale_price"] ?? "");

                if ($name === "" || !is_numeric($price) || (float)$price < 0
                    || !filter_var($quantity, FILTER_VALIDATE_INT) || (int)$quantity < 0
                    || $categoryId <= 0) {
                    $error = "Vui lòng nhập tên, giá, số lượng và danh mục hợp lệ.";
                } elseif ($salePrice !== "" && (!is_numeric($salePrice) || (float)$salePrice < 0)) {
                    $error = "Giá khuyến mãi phải là số không âm.";
                } else {
                    $product->name = $name;
                    $product->slug = $this->makeSlug($name);
                    $product->sku = trim($_POST["sku"] ?? "");
                    $product->category_id = $categoryId;
                    $product->brand_id = $brandId;
                    $product->price = (float)$price;
                    $product->sale_price = $salePrice === "" ? null : (float)$salePrice;
                    $product->quantity = (int)$quantity;
                    $product->description = trim($_POST["description"] ?? "");
                    $product->is_featured = isset($_POST["is_featured"]) ? 1 : 0;
                    $product->status = (int)($_POST["status"] ?? 1) === 0 ? 0 : 1;

                    $uploadedImage = $this->saveProductImage($_FILES["image"] ?? null);
                    if ($uploadedImage !== null) {
                        $product->image = $uploadedImage;
                    }
                    if ($dao->update($product)) {
                        header("Location: index.php?page=product&message=updated");
                        exit;
                    }
                    $error = "Không có thay đổi hoặc không thể cập nhật sản phẩm.";
                }
            }

            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        } catch (PDOException $e) {
            error_log("ProductController::edit - " . $e->getMessage());
            $error = "Không thể xử lý dữ liệu sản phẩm. Vui lòng kiểm tra lại thông tin.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/product/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    private function saveProductImage(?array $file): ?string
    {
        if (!$file || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (($file["error"] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException("Tải ảnh lên không thành công. Vui lòng thử lại.");
        }
        if (($file["size"] ?? 0) > 2 * 1024 * 1024) {
            throw new RuntimeException("Ảnh sản phẩm không được vượt quá 2 MB.");
        }

        $tmpPath = $file["tmp_name"] ?? "";
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        $extensions = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
        if (!isset($extensions[$mime])) {
            throw new RuntimeException("Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.");
        }

        $projectRoot = dirname(__DIR__, 2);
        $uploadDirectory = $projectRoot . "/uploads/products";
        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException("Không thể tạo thư mục lưu ảnh sản phẩm.");
        }

        $fileName = bin2hex(random_bytes(12)) . "." . $extensions[$mime];
        if (!move_uploaded_file($tmpPath, $uploadDirectory . "/" . $fileName)) {
            throw new RuntimeException("Không thể lưu ảnh sản phẩm. Hãy kiểm tra quyền ghi thư mục uploads.");
        }
        return "uploads/products/" . $fileName;
    }

    private function makeSlug(string $value): string
    {
        $value = iconv("UTF-8", "ASCII//TRANSLIT//IGNORE", $value) ?: $value;
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value);
        return trim($value, "-");
    }
}
