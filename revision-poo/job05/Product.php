<?php
declare(strict_types=1);

final class Product
{
    /** Connexion partagée pour les méthodes qui ne prennent pas de paramètre */
    private static ?PDO $pdo = null;

    public static function setConnection(PDO $pdo): void
    {
        self::$pdo = $pdo;
    }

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

    // --- getters/setters (minimaux) ---
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPhotos(): array { return $this->photos; }
    public function getPrice(): int { return $this->price; }
    public function getDescription(): string { return $this->description; }
    public function getQuantity(): int { return $this->quantity; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function getUpdatedAt(): \DateTime { return $this->updatedAt; }
    public function getCategoryId(): int { return $this->category_id; }

    // --- Job 05 : récupérer l'instance Category associée, sans paramètre ---
    public function getCategory(): ?Category
    {
        if (self::$pdo === null || $this->category_id <= 0) {
            return null;
        }

        $stmt = self::$pdo->prepare('SELECT * FROM category WHERE id = :id');
        $stmt->execute([':id' => $this->category_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $createdAt = new DateTime($row['createdAt'] ?? $row['created_at'] ?? 'now');
        $updatedAt = new DateTime($row['updatedAt'] ?? $row['updated_at'] ?? 'now');

        return new Category(
            (int)$row['id'],
            (string)($row['name'] ?? ''),
            (string)($row['description'] ?? ''),
            $createdAt,
            $updatedAt
        );
    }
}
