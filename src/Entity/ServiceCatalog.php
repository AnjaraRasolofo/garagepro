<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
#[ORM\Table(name: 'service_catalog')]
class ServiceCatalog
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    private ?string $code = null;
    #[ORM\Column(length: 255)]
    private ?string $name = null;
    #[ORM\Column(length: 100, nullable: true)]
    private ?string $category = null;
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    #[Assert\PositiveOrZero]
    private string $referencePrice = '0.00';
    #[ORM\Column(nullable: true)]
    private ?int $estimatedMinutes = null;
    #[ORM\Column]
    private bool $active = true;
    public function getId(): ?int { return $this->id; }
    public function getCode(): ?string { return $this->code; }
    public function setCode(string $code): static { $this->code = strtoupper(trim($code)); return $this; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getCategory(): ?string { return $this->category; }
    public function setCategory(?string $category): static { $this->category = $category; return $this; }
    public function getReferencePrice(): string { return $this->referencePrice; }
    public function setReferencePrice(string $price): static { $this->referencePrice = $price; return $this; }
    public function getEstimatedMinutes(): ?int { return $this->estimatedMinutes; }
    public function setEstimatedMinutes(?int $minutes): static { $this->estimatedMinutes = $minutes; return $this; }
    public function isActive(): bool { return $this->active; }
    public function setActive(bool $active): static { $this->active = $active; return $this; }
}
