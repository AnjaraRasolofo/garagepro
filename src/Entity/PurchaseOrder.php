<?php

namespace App\Entity;

use App\Repository\PurchaseOrderRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PurchaseOrderRepository::class)]
#[UniqueEntity(fields: ['number'], message: 'Ce numéro de commande existe déjà.')]
class PurchaseOrder
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    private ?string $number = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Supplier $supplier = null;
    #[ORM\Column(type: Types::DATE_MUTABLE)] private ?\DateTime $orderedAt = null;
    #[ORM\Column] #[Assert\PositiveOrZero] private float $total = 0;
    #[ORM\Column(length: 30)] private string $status = 'draft';
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $notes = null;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    #[ORM\Column(nullable: true)] private ?\DateTimeImmutable $archivedAt = null;

    public function __construct() { $this->createdAt = new \DateTimeImmutable(); $this->orderedAt = new \DateTime(); }
    public function getId(): ?int { return $this->id; }
    public function getNumber(): ?string { return $this->number; }
    public function setNumber(string $v): static { $this->number = mb_strtoupper(trim($v)); return $this; }
    public function getSupplier(): ?Supplier { return $this->supplier; }
    public function setSupplier(?Supplier $v): static { $this->supplier = $v; return $this; }
    public function getOrderedAt(): ?\DateTime { return $this->orderedAt; }
    public function setOrderedAt(?\DateTime $v): static { $this->orderedAt = $v; return $this; }
    public function getTotal(): float { return $this->total; }
    public function setTotal(float $v): static { $this->total = $v; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $v): static { $this->status = $v; return $this; }
    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $v): static { $this->notes = $v; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getArchivedAt(): ?\DateTimeImmutable { return $this->archivedAt; }
    public function isArchived(): bool { return null !== $this->archivedAt; }
    public function archive(): static { $this->archivedAt = new \DateTimeImmutable(); return $this; }
    public function restore(): static { $this->archivedAt = null; return $this; }
}
