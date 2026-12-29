<?php

class Product
{
    public ?int $id = null;
    public int $category_id;
    public int $brand_id;
    public string $sku;
    public string $name;
    public ?string $slug = null;
    public float $price;
    public ?float $sale_price = null;
    public int $quantity = 0;
    public ?string $image = null;
    public ?string $description = null;
    public int $is_featured = 0;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(
        int $category_id,
        int $brand_id,
        string $sku,
        string $name,
        float $price
    ) {
        $this->category_id = $category_id;
        $this->brand_id = $brand_id;
        $this->sku = $sku;
        $this->name = $name;
        $this->price = $price;
    }
}