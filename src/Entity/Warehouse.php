<?php

namespace App\Entity;

use App\Repository\WarehouseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WarehouseRepository::class)]
class Warehouse
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 120)] #[Assert\NotBlank] private ?string $name = null;
    #[ORM\Column(length: 50, unique: true)] #[Assert\NotBlank] private ?string $code = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $address = null;
    #[ORM\Column(nullable: true)] private ?\DateTimeImmutable $archivedAt = null;
    #[ORM\OneToMany(targetEntity: Inventory::class, mappedBy: 'warehouse')] private Collection $inventories;
    public function __construct() { $this->inventories = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): static { $this->name = trim($name); return $this; }
    public function getCode(): ?string { return $this->code; }
    public function setCode(string $code): static { $this->code = strtoupper(trim($code)); return $this; }
    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $address): static { $this->address = $address; return $this; }
    public function getArchivedAt(): ?\DateTimeImmutable { return $this->archivedAt; }
    public function isArchived(): bool { return null !== $this->archivedAt; }
    public function archive(): static { $this->archivedAt ??= new \DateTimeImmutable(); return $this; }
    public function restore(): static { $this->archivedAt = null; return $this; }
    public function getInventories(): Collection { return $this->inventories; }
    public function __toString(): string { return (string) $this->name; }
}
