<?php

namespace App\Entity;

use App\Repository\PartRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PartRepository::class)]
class Part
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 255)] #[Assert\NotBlank] private ?string $name = null;
    #[ORM\Column(length: 100, unique: true)] #[Assert\NotBlank] private ?string $reference = null;
    #[ORM\Column(type: 'text', nullable: true)] private ?string $description = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $image = null;
    #[ORM\Column] #[Assert\PositiveOrZero] private float $quantity = 0;
    #[ORM\Column(nullable: true)] #[Assert\PositiveOrZero] private ?float $minQuantity = 0;
    #[ORM\Column(length: 255, nullable: true)] private ?string $provider = null;
    #[ORM\Column(nullable: true)] #[Assert\PositiveOrZero] private ?float $price = null;
    #[ORM\ManyToOne(inversedBy: 'parts')] #[ORM\JoinColumn(nullable: false)] private ?Category $category = null;
    #[ORM\Column(nullable: true)] private ?\DateTimeImmutable $archivedAt = null;
    #[ORM\OneToMany(targetEntity: StockMovement::class, mappedBy: 'part')] private Collection $stockMovements;
    #[ORM\OneToMany(targetEntity: Inventory::class, mappedBy: 'part')] private Collection $inventories;
    #[ORM\OneToMany(targetEntity: RepairLinePart::class, mappedBy: 'part')] private Collection $repairLineParts;
    public function __construct() { $this->stockMovements = new ArrayCollection(); $this->inventories = new ArrayCollection(); $this->repairLineParts = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): static { $this->name = trim($name); return $this; }
    public function getReference(): ?string { return $this->reference; }
    public function setReference(string $reference): static { $this->reference = strtoupper(trim($reference)); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): static { $this->image = $image; return $this; }
    public function getQuantity(): float { return $this->quantity; }
    public function setQuantity(float $quantity): static { if ($quantity < 0) throw new \DomainException('Le stock global ne peut pas être négatif.'); $this->quantity = $quantity; return $this; }
    public function getMinQuantity(): ?float { return $this->minQuantity; }
    public function setMinQuantity(?float $quantity): static { $this->minQuantity = $quantity; return $this; }
    public function getProvider(): ?string { return $this->provider; }
    public function setProvider(?string $provider): static { $this->provider = $provider; return $this; }
    public function getPrice(): ?float { return $this->price; }
    public function setPrice(?float $price): static { $this->price = $price; return $this; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): static { $this->category = $category; return $this; }
    public function getArchivedAt(): ?\DateTimeImmutable { return $this->archivedAt; }
    public function isArchived(): bool { return null !== $this->archivedAt; }
    public function archive(): static { $this->archivedAt ??= new \DateTimeImmutable(); return $this; }
    public function restore(): static { $this->archivedAt = null; return $this; }
    public function getStockMovements(): Collection { return $this->stockMovements; }
    public function getInventories(): Collection { return $this->inventories; }
    public function getRepairLineParts(): Collection { return $this->repairLineParts; }
    public function __toString(): string { return $this->reference.' · '.$this->name; }
}
