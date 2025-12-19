<?php
declare(strict_types=1);

class Category
{
    private int $id ;
    private string $name ;
    private string $description;
    private \DateTime $createdAt;
    private \DateTime $updatedAt;

    public function __construct(
        int $id = -1,
        string $name = 'inconue ',
        string $description ='inconue ',
        \DateTime $createdAt = new Datetime(),
        \DateTime $updatedAt = new Datetime(),
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): int { return $this->id; }
    public function setId(int $id): self { $this->id = $id; return $this; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): self { $this->description = $description; return $this; }

    public function getCreatedAt(): \DateTime { return $this->createdAt; }
    public function setCreatedAt(\DateTime $createdAt): self { $this->createdAt = $createdAt; return $this; }

    public function getUpdatedAt(): \DateTime { return $this->updatedAt; }
    public function setUpdatedAt(\DateTime $updatedAt): self { $this->updatedAt = $updatedAt; return $this; }

    
}
