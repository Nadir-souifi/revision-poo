<?php
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class Clothing extends Product
{
    private string $size;
    private string $color;
    private string $type;
    private int $material_fee;

    public function __construct(
        int $id,
        string $name,
        array $photos,
        int $price,
        string $description,
        int $quantity,
        \DateTime $createdAt,
        \DateTime $updatedAt,
        int $category_id,
        string $size,
        string $color,
        string $type,
        int $material_fee
    ) {
        parent::__construct(
            $id, $name, $photos, $price, $description, $quantity,
            $createdAt, $updatedAt, $category_id
        );
        $this->size = $size;
        $this->color = $color;
        $this->type = $type;
        $this->material_fee = $material_fee;
    }

    public function getSize(): string { return $this->size; }
    public function setSize(string $size): self { $this->size = $size; return $this; }

    public function getColor(): string { return $this->color; }
    public function setColor(string $color): self { $this->color = $color; return $this; }

    public function getType(): string { return $this->type; }
    public function setType(string $type): self { $this->type = $type; return $this; }

    public function getMaterialFee(): int { return $this->material_fee; }
    public function setMaterialFee(int $material_fee): self { $this->material_fee = $material_fee; return $this; }
}
