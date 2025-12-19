<?php
declare(strict_types=1);

namespace App;

use App\Abstract\AbstractProduct;
use App\Interface\StockableInterface;

class Clothing extends AbstractProduct implements StockableInterface
{
    private string $size;
    private string $material;

    public function __construct(
        int $id = 0,
        string $name = '',
        array $photos = [],
        int $price = 0,
        string $description = '',
        int $quantity = 0,
        ?\DateTime $createdAt = null,
        ?\DateTime $updatedAt = null,
        int $category_id = 0,
        string $size = '',
        string $material = ''
    ) {
        parent::__construct($id, $name, $photos, $price, $description, $quantity, $createdAt, $updatedAt, $category_id);
        $this->size = $size;
        $this->material = $material;
    }

    public function addStocks(int $stock): self
    {
        if ($stock < 0) { throw new \InvalidArgumentException('stock doit être >= 0'); }
        $this->quantity += $stock;
        return $this;
    }

    public function removeStocks(int $stock): self
    {
        if ($stock < 0) { throw new \InvalidArgumentException('stock doit être >= 0'); }
        $this->quantity = max(0, $this->quantity - $stock);
        return $this;
    }

    public function getSize(): string { return $this->size; }
    public function getMaterial(): string { return $this->material; }
}