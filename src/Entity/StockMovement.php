<?php

namespace App\Entity;

use App\Enum\StockMovementType;
use App\Repository\StockMovementRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StockMovementRepository::class)]
class StockMovement
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(enumType: StockMovementType::class)] private ?StockMovementType $type = null;
    #[ORM\ManyToOne(inversedBy: 'stockMovements')] #[ORM\JoinColumn(nullable: false)] private ?Part $part = null;
    #[ORM\Column] private float $quantity = 0;
    #[ORM\Column(length: 255, nullable: true)] private ?string $reason = null;
    #[ORM\Column] private \DateTimeImmutable $movementDate;
    #[ORM\ManyToOne] private ?Employee $createdBy = null;
    #[ORM\ManyToOne] #[ORM\JoinColumn(nullable: false)] private ?Warehouse $warehouse = null;
    #[ORM\ManyToOne] private ?Warehouse $destinationWarehouse = null;
    public function __construct() { $this->movementDate = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getType(): ?StockMovementType { return $this->type; }
    public function setType(StockMovementType $type): static { $this->type = $type; return $this; }
    public function getPart(): ?Part { return $this->part; }
    public function setPart(?Part $part): static { $this->part = $part; return $this; }
    public function getQuantity(): float { return $this->quantity; }
    public function setQuantity(float $quantity): static { if ($quantity < 0) throw new \DomainException('La quantité ne peut pas être négative.'); $this->quantity = $quantity; return $this; }
    public function getReason(): ?string { return $this->reason; }
    public function setReason(?string $reason): static { $this->reason = $reason; return $this; }
    public function getMovementDate(): \DateTimeImmutable { return $this->movementDate; }
    public function setMovementDate(\DateTimeImmutable $date): static { $this->movementDate = $date; return $this; }
    public function getCreatedBy(): ?Employee { return $this->createdBy; }
    public function setCreatedBy(?Employee $employee): static { $this->createdBy = $employee; return $this; }
    public function getWarehouse(): ?Warehouse { return $this->warehouse; }
    public function setWarehouse(?Warehouse $warehouse): static { $this->warehouse = $warehouse; return $this; }
    public function getDestinationWarehouse(): ?Warehouse { return $this->destinationWarehouse; }
    public function setDestinationWarehouse(?Warehouse $warehouse): static { $this->destinationWarehouse = $warehouse; return $this; }
}
