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
    public function create(): self|false
{
    if (self::$pdo === null) return false;

    // Préparer les valeurs
    $photosJson = json_encode($this->photos, JSON_UNESCAPED_SLASHES);
    $createdAt  = $this->createdAt->format('Y-m-d H:i:s');
    $updatedAt  = $this->updatedAt->format('Y-m-d H:i:s');

    $sql = 'INSERT INTO product
            (name, photos, price, description, quantity, createdAt, updatedAt, category_id)
            VALUES
            (:name, :photos, :price, :description, :quantity, :createdAt, :updatedAt, :category_id)';

    $stmt = self::$pdo->prepare($sql);

    $ok = $stmt->execute([
        ':name'        => $this->name,
        ':photos'      => $photosJson,
        ':price'       => $this->price,
        ':description' => $this->description,
        ':quantity'    => $this->quantity,
        ':createdAt'   => $createdAt,
        ':updatedAt'   => $updatedAt,
        ':category_id' => $this->category_id,
    ]);

    if (!$ok) return false;

    $this->id = (int) self::$pdo->lastInsertId();
    return $this;
}
public function update(): self|false
{
    if (self::$pdo === null || $this->id <= 0) return false;

    $photosJson = json_encode($this->photos, JSON_UNESCAPED_SLASHES);
    $createdAt  = $this->createdAt->format('Y-m-d H:i:s');
    $updatedAt  = $this->updatedAt->format('Y-m-d H:i:s');

    $sql = 'UPDATE product SET
                name = :name,
                photos = :photos,
                price = :price,
                description = :description,
                quantity = :quantity,
                createdAt = :createdAt,
                updatedAt = :updatedAt,
                category_id = :category_id
            WHERE id = :id
            LIMIT 1';

    $stmt = self::$pdo->prepare($sql);

    $ok = $stmt->execute([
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

    if (!$ok) return false;

    // Important : rowCount peut être 0 si aucune valeur n’a réellement changé.
    return $this;
}


}

