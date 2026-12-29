
<?php

require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // Lấy tất cả sản phẩm
    public function getAll(): array
    {
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->query($sql);

        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $product = new Product(
                (int)$row["category_id"],
                (int)$row["brand_id"],
                $row["sku"],
                $row["name"],
                (float)$row["price"]
            );

            $product->id = (int)$row["id"];
            $product->slug = $row["slug"];
            $product->sale_price = $row["sale_price"] !== null
                ? (float)$row["sale_price"] : null;
            $product->quantity = (int)$row["quantity"];
            $product->image = $row["image"];
            $product->description = $row["description"];
            $product->is_featured = (int)$row["is_featured"];
            $product->status = (int)$row["status"];
            $product->createdAt = $row["created_at"];
            $product->updatedAt = $row["updated_at"];

            $products[] = $product;
        }

        return $products;
    }
}
