<?php
declare(strict_types=1);

final class Product
{
    private static ?PDO $pdo = null;
    public static function setConnection(PDO $pdo): void { self::$pdo = $pdo; }

    private int $id;
    private string $name;
    private array $photos;
    private int $price;
    private string $description;
    private int $quantity;
    private \DateTime $createdAt;
    private \DateTime $updatedAt;
    private int $category_id;

    public function __construct(
        int $id,
        string $name,
        array $photos,
        int $price,
        string $description,
        int $quantity,
        \DateTime $createdAt,
        \DateTime $updatedAt,
        int $category_id
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->photos = $photos;
        $this->price = $price;
        $this->description = $description;
        $this->quantity = $quantity;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
        $this->category_id = $category_id;
    }

    // Getters minimaux
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPhotos(): array { return $this->photos; }
    public function getPrice(): int { return $this->price; }
    public function getDescription(): string { return $this->description; }
    public function getQuantity(): int { return $this->quantity; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function getUpdatedAt(): \DateTime { return $this->updatedAt; }
    public function getCategoryId(): int { return $this->category_id; }

    /** Job 07 : hydrate l'instance courante depuis l'id ; retourne $this ou false */
    public function findOneById(int $id): self|false
    {
        if (self::$pdo === null) return false;

        $stmt = self::$pdo->prepare('SELECT * FROM product WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return false;

        $photos = [];
        if (!empty($row['photos'])) {
            $decoded = json_decode($row['photos'], true);
            if (is_array($decoded)) { $photos = $decoded; }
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

        return $this;
    }
public function findAll(): array
{
    if (self::$pdo === null) return [];

    $stmt = self::$pdo->query('SELECT * FROM product ORDER BY id');
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$rows) return [];

    $products = [];
    foreach ($rows as $p) {
        // photos JSON -> array si nécessaire
        $photos = [];
        if (!empty($p['photos'])) {
            $decoded = json_decode($p['photos'], true);
            if (is_array($decoded)) { $photos = $decoded; }
        }

        $products[] = new self(
            (int)$p['id'],
            (string)$p['name'],
            $photos,
            (int)$p['price'],
            (string)$p['description'],
            (int)$p['quantity'],
            new DateTime($p['createdAt'] ?? $p['created_at'] ?? 'now'),
            new DateTime($p['updatedAt'] ?? $p['updated_at'] ?? 'now'),
            (int)$p['category_id']
        );
    }

    return $products;
}

}
