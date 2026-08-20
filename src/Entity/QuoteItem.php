<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class QuoteItem
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'items')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Quote $quote = null;
    #[ORM\ManyToOne]
    private ?Part $part = null;
    #[ORM\ManyToOne]
    private ?ServiceCatalog $service = null;
    #[ORM\Column(length: 30)]
    private string $type = 'SERVICE';
    #[ORM\Column(length: 255)]
    private ?string $description = null;
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $quantity = '1.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    private string $unitPrice = '0.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    private string $total = '0.00';
    public function getId(): ?int { return $this->id; }
    public function getQuote(): ?Quote { return $this->quote; }
    public function setQuote(?Quote $quote): static { $this->quote = $quote; return $this; }
    public function getPart(): ?Part { return $this->part; }
    public function setPart(?Part $part): static { $this->part = $part; return $this; }
    public function getService(): ?ServiceCatalog { return $this->service; }
    public function setService(?ServiceCatalog $service): static { $this->service = $service; return $this; }
    public function getType(): string { return $this->type; }
    public function setType(string $type): static { $this->type = strtoupper($type); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }
    public function getQuantity(): string { return $this->quantity; }
    public function setQuantity(string $quantity): static { $this->quantity = $quantity; $this->calculate(); return $this; }
    public function getUnitPrice(): string { return $this->unitPrice; }
    public function setUnitPrice(string $price): static { $this->unitPrice = $price; $this->calculate(); return $this; }
    public function getTotal(): string { return $this->total; }
    private function calculate(): void { $this->total = number_format((float) $this->quantity * (float) $this->unitPrice, 2, '.', ''); }
}
