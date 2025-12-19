<?php
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class Electronic extends Product
{
    private string $brand;
    private int $waranty_fee; // orthographe conforme au sujet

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
        string $brand,
        int $waranty_fee
    ) {
        parent::__construct(
            $id, $name, $photos, $price, $description, $quantity,
            $createdAt, $updatedAt, $category_id
        );
        $this->brand = $brand;
        $this->waranty_fee = $waranty_fee;
    }
    

    public function getBrand(): string { return $this->brand; }
    public function setBrand(string $brand): self { $this->brand = $brand; return $this; }

    public function getWarantyFee(): int { return $this->waranty_fee; }
    public function setWarantyFee(int $waranty_fee): self { $this->waranty_fee = $waranty_fee; return $this; }
}
