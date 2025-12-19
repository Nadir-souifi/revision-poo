<?php
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class Electronic extends Product
{
    private string $brand;
    private int $waranty_fee; // orthographe du sujet conservée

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

    public function findOneById(int $id): self|false
    {
        if (self::$pdo === null) return false;

        $sql = 'SELECT p.*, e.brand, e.waranty_fee
                FROM product p
                INNER JOIN electronic e ON e.product_id = p.id
                WHERE p.id = :id
                LIMIT 1';
        $st = self::$pdo->prepare($sql);
        $st->execute([':id' => $id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;

        $photos = [];
        if (!empty($row['photos'])) {
            $d = json_decode($row['photos'], true);
            if (is_array($d)) $photos = $d;
        }

        $this->id          = (int)$row['id'];
        $this->name        = (string)$row['name'];
        $this->photos      = $photos;
        $this->price       = (int)$row['price'];
        $this->description = (string)$row['description'];
        $this->quantity    = (int)$row['quantity'];
        $this->createdAt   = new DateTime($row['createdAt'] ?? $row['created_at'] ?? 'now');
        $this->updatedAt   = new DateTime($row['updatedAt'] ?? $row['updated_at'] ?? 'now');
        $this->category_id = (int)$row['category_id'];

        $this->brand        = (string)$row['brand'];
        $this->waranty_fee  = (int)$row['waranty_fee'];

        return $this;
    }

    public function findAll(): array
    {
        if (self::$pdo === null) return [];

        $sql = 'SELECT p.*, e.brand, e.waranty_fee
                FROM product p
                INNER JOIN electronic e ON e.product_id = p.id
                ORDER BY p.id';
        $rows = self::$pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) return [];

        $list = [];
        foreach ($rows as $r) {
            $photos = [];
            if (!empty($r['photos'])) {
                $d = json_decode($r['photos'], true);
                if (is_array($d)) $photos = $d;
            }
            $list[] = new self(
                (int)$r['id'],
                (string)$r['name'],
                $photos,
                (int)$r['price'],
                (string)$r['description'],
                (int)$r['quantity'],
                new DateTime($r['createdAt'] ?? $r['created_at'] ?? 'now'),
                new DateTime($r['updatedAt'] ?? $r['updated_at'] ?? 'now'),
                (int)$r['category_id'],
                (string)$r['brand'],
                (int)$r['waranty_fee']
            );
        }
        return $list;
    }

    public function create(): self|false
    {
        if (self::$pdo === null) return false;

        $photosJson = json_encode($this->photos, JSON_UNESCAPED_SLASHES);
        $createdAt  = $this->createdAt->format('Y-m-d H:i:s');
        $updatedAt  = $this->updatedAt->format('Y-m-d H:i:s');

        // product
        $sqlP = 'INSERT INTO product
                 (name, photos, price, description, quantity, createdAt, updatedAt, category_id)
                 VALUES
                 (:name, :photos, :price, :description, :quantity, :createdAt, :updatedAt, :category_id)';
        $stP = self::$pdo->prepare($sqlP);
        $okP = $stP->execute([
            ':name'        => $this->name,
            ':photos'      => $photosJson,
            ':price'       => $this->price,
            ':description' => $this->description,
            ':quantity'    => $this->quantity,
            ':createdAt'   => $createdAt,
            ':updatedAt'   => $updatedAt,
            ':category_id' => $this->category_id,
        ]);
        if (!$okP) return false;

        $this->id = (int) self::$pdo->lastInsertId();

        // electronic
        $sqlE = 'INSERT INTO electronic (product_id, brand, waranty_fee)
                 VALUES (:pid, :brand, :waranty_fee)';
        $stE = self::$pdo->prepare($sqlE);
        $okE = $stE->execute([
            ':pid'         => $this->id,
            ':brand'       => $this->brand,
            ':waranty_fee' => $this->waranty_fee,
        ]);
        if (!$okE) return false;

        return $this;
    }

    public function update(): self|false
    {
        if (self::$pdo === null || $this->id <= 0) return false;

        $photosJson = json_encode($this->photos, JSON_UNESCAPED_SLASHES);
        $createdAt  = $this->createdAt->format('Y-m-d H:i:s');
        $updatedAt  = $this->updatedAt->format('Y-m-d H:i:s');

        // product
        $sqlP = 'UPDATE product SET
                    name=:name, photos=:photos, price=:price, description=:description,
                    quantity=:quantity, createdAt=:createdAt, updatedAt=:updatedAt, category_id=:category_id
                 WHERE id=:id LIMIT 1';
        $stP = self::$pdo->prepare($sqlP);
        $okP = $stP->execute([
            ':name'        => $this->name,
            ':photos'      => $photosJson,
            ':price'       => $this->price,
            ':description' => $this->description,
            ':quantity'    => $this->quantity,
            ':createdAt'   => $createdAt,
            ':updatedAt'   => $updatedAt,
            ':category_id' => $this->category_id,
            ':id'          => $this->id,
        ]);
        if (!$okP) return false;

        // electronic
        $sqlE = 'UPDATE electronic SET
                    brand=:brand, waranty_fee=:waranty_fee
                 WHERE product_id=:pid LIMIT 1';
        $stE = self::$pdo->prepare($sqlE);
        $okE = $stE->execute([
            ':brand'       => $this->brand,
            ':waranty_fee' => $this->waranty_fee,
            ':pid'         => $this->id,
        ]);
        if (!$okE) return false;

        return $this;
    }
}
