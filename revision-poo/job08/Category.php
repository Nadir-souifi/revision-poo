<?php
declare(strict_types=1);

final class Category
{
    /** Connexion partagée pour les méthodes sans paramètre */
    private static ?PDO $pdo = null;
    public static function setConnection(PDO $pdo): void { self::$pdo = $pdo; }

    private int $id;
    private string $name;
    private string $description;
    private \DateTime $createdAt;
    private \DateTime $updatedAt;

    public function __construct(
        int $id,
        string $name,
        string $description,
        \DateTime $createdAt,
        \DateTime $updatedAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): string { return $this->description; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function getUpdatedAt(): \DateTime { return $this->updatedAt; }

    /** Job 06 : retourne tous les produits (instances Product) de cette catégorie */
    public function getProducts(): array
    {
        if (self::$pdo === null) return [];

        $stmt = self::$pdo->prepare('SELECT * FROM product WHERE category_id = :cid ORDER BY id');
        $stmt->execute([':cid' => $this->id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$rows) return [];

        $products = [];
        foreach ($rows as $p) {
            // photos JSON -> array (si ta colonne est stockée ainsi)
            $photos = [];
            if (!empty($p['photos'])) {
                $decoded = json_decode($p['photos'], true);
                if (is_array($decoded)) { $photos = $decoded; }
            }

            $products[] = new Product(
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
