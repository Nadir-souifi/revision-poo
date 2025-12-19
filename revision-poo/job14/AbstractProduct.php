<?php
declare(strict_types=1);

abstract class AbstractProduct
{
    /** Connexion partagée, accessible aux enfants */
    protected static ?PDO $pdo = null;
    public static function setConnection(PDO $pdo): void { self::$pdo = $pdo; }

    protected int $id;
    protected string $name;
    protected array $photos;
    protected int $price;
    protected string $description;
    protected int $quantity;
    protected \DateTime $createdAt;
    protected \DateTime $updatedAt;
    protected int $category_id;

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

    // Getters minimaux (identiques à avant)
    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPhotos(): array { return $this->photos; }
    public function getPrice(): int { return $this->price; }
    public function getDescription(): string { return $this->description; }
    public function getQuantity(): int { return $this->quantity; }
    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function getUpdatedAt(): \DateTime { return $this->updatedAt; }
    public function getCategoryId(): int { return $this->category_id; }

    /** Méthodes à spécialiser dans chaque sous-classe */
    abstract public function findOneById(int $id): static|false;
    abstract public function findAll(): array;              // array de l'enfant (Clothing[]/Electronic[])
    abstract public function create(): static|false;
    abstract public function update(): static|false;
}
