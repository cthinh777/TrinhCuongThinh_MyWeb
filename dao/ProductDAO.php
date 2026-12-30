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
                $row["sku"] ?? "",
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

    // Lấy một sản phẩm theo ID
    public function getById(int $id): ?Product
    {
        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $product = new Product(
            (int)$row["category_id"],
            (int)($row["brand_id"] ?? 0),
            $row["sku"] ?? "",
            $row["name"],
            (float)$row["price"]
        );
        $product->id = (int)$row["id"];
        $product->slug = $row["slug"];
        $product->sale_price = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $product->quantity = (int)$row["quantity"];
        $product->image = $row["image"];
        $product->description = $row["description"];
        $product->is_featured = (int)$row["is_featured"];
        $product->status = (int)$row["status"];
        $product->createdAt = $row["created_at"];
        $product->updatedAt = $row["updated_at"];

        return $product;
    }

    // Thêm sản phẩm mới
    public function insert(Product $product): bool
    {
        $sql = "INSERT INTO products
                (category_id, brand_id, sku, name, slug, price, sale_price, quantity, image,
                 description, is_featured, status)
                VALUES
                (:category_id, :brand_id, :sku, :name, :slug, :price, :sale_price, :quantity, :image,
                 :description, :is_featured, :status)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "category_id" => $product->category_id,
            "brand_id" => $product->brand_id > 0 ? $product->brand_id : null,
            "sku" => $product->sku !== "" ? $product->sku : null,
            "name" => $product->name,
            "slug" => $product->slug,
            "price" => $product->price,
            "sale_price" => $product->sale_price,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->is_featured,
            "status" => $product->status
        ]);
    }

    // Cập nhật thông tin sản phẩm
    public function update(Product $product): bool
    {
        $sql = "UPDATE products SET
                    category_id = :category_id,
                    brand_id = :brand_id,
                    sku = :sku,
                    name = :name,
                    slug = :slug,
                    price = :price,
                    sale_price = :sale_price,
                    quantity = :quantity,
                    image = :image,
                    description = :description,
                    is_featured = :is_featured,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            "category_id" => $product->category_id,
            "brand_id" => $product->brand_id > 0 ? $product->brand_id : null,
            "sku" => $product->sku !== "" ? $product->sku : null,
            "name" => $product->name,
            "slug" => $product->slug,
            "price" => $product->price,
            "sale_price" => $product->sale_price,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->is_featured,
            "status" => $product->status,
            "id" => $product->id
        ]);
    }

    // Xóa sản phẩm theo ID
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->rowCount() > 0;
    }
}
