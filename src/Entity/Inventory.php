<?php

namespace App\Entity;

use App\Repository\InventoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InventoryRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_inventory_part_warehouse', columns: ['part_id', 'warehouse_id'])]
class Inventory
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'inventories')] #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')] private ?Part $part = null;
    #[ORM\ManyToOne(inversedBy: 'inventories')] #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')] private ?Warehouse $warehouse = null;
    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)] private string $availableQuantity = '0.00';
    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)] private string $reservedQuantity = '0.00';
    #[ORM\Column] private \DateTimeImmutable $updatedAt;
    public function __construct() { $this->updatedAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getPart(): ?Part { return $this->part; }
    public function setPart(Part $part): static { $this->part = $part; return $this; }
    public function getWarehouse(): ?Warehouse { return $this->warehouse; }
    public function setWarehouse(Warehouse $warehouse): static { $this->warehouse = $warehouse; return $this; }
    public function getAvailableQuantity(): string { return $this->availableQuantity; }
    public function setAvailableQuantity(float|string $quantity): static { if ((float) $quantity < 0) throw new \DomainException('Le stock ne peut pas être négatif.'); $this->availableQuantity = number_format((float) $quantity, 2, '.', ''); $this->updatedAt = new \DateTimeImmutable(); return $this; }
    public function getReservedQuantity(): string { return $this->reservedQuantity; }
    public function setReservedQuantity(float|string $quantity): static { if ((float) $quantity < 0 || (float) $quantity > (float) $this->availableQuantity) throw new \DomainException('Réservation de stock invalide.'); $this->reservedQuantity = number_format((float) $quantity, 2, '.', ''); return $this; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
}
