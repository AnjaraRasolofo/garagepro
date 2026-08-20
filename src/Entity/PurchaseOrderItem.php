<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class PurchaseOrderItem
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')] private ?PurchaseOrder $purchaseOrder = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)] private ?Part $part = null;
    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)] private string $quantity = '0.00';
    #[ORM\Column(type: 'decimal', precision: 12, scale: 2)] private string $receivedQuantity = '0.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)] private string $unitPrice = '0.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)] private string $total = '0.00';
    public function getId(): ?int { return $this->id; }
    public function setPurchaseOrder(PurchaseOrder $value): static { $this->purchaseOrder = $value; return $this; }
    public function getPart(): ?Part { return $this->part; }
    public function setPart(Part $value): static { $this->part = $value; return $this; }
    public function getQuantity(): string { return $this->quantity; }
    public function setQuantity(string $value): static { $this->quantity = $value; $this->calculate(); return $this; }
    public function getReceivedQuantity(): string { return $this->receivedQuantity; }
    public function setReceivedQuantity(string $value): static { if ((float) $value > (float) $this->quantity) throw new \DomainException('La quantité reçue dépasse la quantité commandée.'); $this->receivedQuantity = $value; return $this; }
    public function getUnitPrice(): string { return $this->unitPrice; }
    public function setUnitPrice(string $value): static { $this->unitPrice = $value; $this->calculate(); return $this; }
    public function getTotal(): string { return $this->total; }
    private function calculate(): void { $this->total = number_format((float) $this->quantity * (float) $this->unitPrice, 2, '.', ''); }
}
