<?php declare(strict_types=1);

require_once __DIR__ . '/AbstractProduct.php';
require_once __DIR__ . '/StockableInterface.php';

class Clothing extends AbstractProduct implements StockableInterface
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
        parent::__construct($id, $name, $photos, $price, $description, $quantity, $createdAt, $updatedAt, $category_id);
        $this->size = $size;
        $this->color = $color;
        $this->type = $type;
        $this->material_fee = $material_fee;
    }

    // Getters/setters spécifiques...
    public function getSize(): string { return $this->size; }
    public function setSize(string $size): self { $this->size = $size; return $this; }
    public function getColor(): string { return $this->color; }
    public function setColor(string $color): self { $this->color = $color; return $this; }
    public function getType(): string { return $this->type; }
    public function setType(string $type): self { $this->type = $type; return $this; }
    public function getMaterialFee(): int { return $this->material_fee; }
    public function setMaterialFee(int $material_fee): self { $this->material_fee = $material_fee; return $this; }

    /** Implémentations Job 12 (déjà faites chez toi) — types adaptés à `static` */
    public function findOneById(int $id): static|false
    {
        if (self::$pdo === null) return false;

        $sql = 'SELECT p.*, c.size, c.color, c.type AS ctype, c.material_fee
                FROM product p INNER JOIN clothing c ON c.product_id = p.id
                WHERE p.id = :id LIMIT 1';
        $st = self::$pdo->prepare($sql);
        $st->execute([':id' => $id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;

        $photos = [];
        if (!empty($row['photos'])) {
            $d = json_decode($row['photos'], true);
            if (is_array($d)) $photos = $d;
        }

        // hydrate this
        $this->id          = (int)$row['id'];
        $this->name        = (string)$row['name'];
        $this->photos      = $photos;
        $this->price       = (int)$row['price'];
        $this->description = (string)$row['description'];
        $this->quantity    = (int)$row['quantity'];
        $this->createdAt   = new \DateTime($row['createdAt'] ?? $row['created_at'] ?? 'now');
        $this->updatedAt   = new \DateTime($row['updatedAt'] ?? $row['updated_at'] ?? 'now');
        $this->category_id = (int)$row['category_id'];
        $this->size         = (string)$row['size'];
        $this->color        = (string)$row['color'];
        $this->type         = (string)$row['ctype'];
        $this->material_fee = (int)$row['material_fee'];

        return $this;
    }

    public function findAll(): array
    {
        if (self::$pdo === null) return [];

        $sql = 'SELECT p.*, c.size, c.color, c.type AS ctype, c.material_fee
                FROM product p INNER JOIN clothing c ON c.product_id = p.id
                ORDER BY p.id';
        $rows = self::$pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) return [];

        $out = [];
        foreach ($rows as $r) {
            $photos = [];
            if (!empty($r['photos'])) {
                $d = json_decode($r['photos'], true);
                if (is_array($d)) $photos = $d;
            }
            $out[] = new self(
                (int)$r['id'],
                (string)$r['name'],
                $photos,
                (int)$r['price'],
                (string)$r['description'],
                (int)$r['quantity'],
                new \DateTime($r['createdAt'] ?? $r['created_at'] ?? 'now'),
                new \DateTime($r['updatedAt'] ?? $r['updated_at'] ?? 'now'),
                (int)$r['category_id'],
                (string)$r['size'],
                (string)$r['color'],
                (string)$r['ctype'],
                (int)$r['material_fee']
            );
        }
        return $out;
    }

    public function create(): static|false
    {
        if (self::$pdo === null) return false;

        $photosJson = json_encode($this->photos, JSON_UNESCAPED_SLASHES);
        $createdAt  = $this->createdAt->format('Y-m-d H:i:s');
        $updatedAt  = $this->updatedAt->format('Y-m-d H:i:s');

        self::$pdo->beginTransaction();
        try {
            // product
            $st = self::$pdo->prepare(
              'INSERT INTO product (name,photos,price,description,quantity,createdAt,updatedAt,category_id)
               VALUES (:name,:photos,:price,:description,:quantity,:createdAt,:updatedAt,:category_id)'
            );
            $ok = $st->execute([
                ':name'=>$this->name, ':photos'=>$photosJson, ':price'=>$this->price,
                ':description'=>$this->description, ':quantity'=>$this->quantity,
                ':createdAt'=>$createdAt, ':updatedAt'=>$updatedAt, ':category_id'=>$this->category_id
            ]);
            if (!$ok) throw new \RuntimeException('insert product');

            $this->id = (int) self::$pdo->lastInsertId();

            // clothing
            $st2 = self::$pdo->prepare(
              'INSERT INTO clothing (product_id,size,color,type,material_fee)
               VALUES (:pid,:size,:color,:type,:fee)'
            );
            $ok2 = $st2->execute([
                ':pid'=>$this->id, ':size'=>$this->size, ':color'=>$this->color,
                ':type'=>$this->type, ':fee'=>$this->material_fee
            ]);
            if (!$ok2) throw new \RuntimeException('insert clothing');

            self::$pdo->commit();
            return $this;
        } catch (\Throwable $e) {
            self::$pdo->rollBack();
            return false;
        }
    }

    public function update(): static|false
    {
        if (self::$pdo === null || $this->id <= 0) return false;

        $photosJson = json_encode($this->photos, JSON_UNESCAPED_SLASHES);
        $createdAt  = $this->createdAt->format('Y-m-d H:i:s');
        $updatedAt  = $this->updatedAt->format('Y-m-d H:i:s');

        self::$pdo->beginTransaction();
        try {
            // product
            $st = self::$pdo->prepare(
              'UPDATE product SET
                 name=:name, photos=:photos, price=:price, description=:description,
                 quantity=:quantity, createdAt=:createdAt, updatedAt=:updatedAt, category_id=:category_id
               WHERE id=:id LIMIT 1'
            );
            $ok = $st->execute([
                ':name'=>$this->name, ':photos'=>$photosJson, ':price'=>$this->price,
                ':description'=>$this->description, ':quantity'=>$this->quantity,
                ':createdAt'=>$createdAt, ':updatedAt'=>$updatedAt, ':category_id'=>$this->category_id,
                ':id'=>$this->id
            ]);
            if (!$ok) throw new \RuntimeException('update product');

            // clothing
            $st2 = self::$pdo->prepare(
              'UPDATE clothing SET size=:size, color=:color, type=:type, material_fee=:fee
               WHERE product_id=:pid LIMIT 1'
            );
            $ok2 = $st2->execute([
                ':size'=>$this->size, ':color'=>$this->color, ':type'=>$this->type,
                ':fee'=>$this->material_fee, ':pid'=>$this->id
            ]);
            if (!$ok2) throw new \RuntimeException('update clothing');

            self::$pdo->commit();
            return $this;
        } catch (\Throwable $e) {
            self::$pdo->rollBack();
            return false;
        }
    }

    public function addStocks(int $stock): self
    {
        if ($stock < 0) { throw new InvalidArgumentException('stock doit être >= 0'); }
        $this->quantity += $stock;
        return $this;
    }

    public function removeStocks(int $stock): self
    {
        if ($stock < 0) { throw new InvalidArgumentException('stock doit être >= 0'); }
        $this->quantity = max(0, $this->quantity - $stock);
        return $this;
    }
}
