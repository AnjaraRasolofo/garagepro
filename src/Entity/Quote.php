<?php

namespace App\Entity;

use App\Enum\QuoteStatus;
use App\Repository\QuoteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: QuoteRepository::class)]
#[ORM\Table(name: 'quotation')]
class Quote
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 50, unique: true)]
    private ?string $number = null;
    #[ORM\ManyToOne(inversedBy: 'quotes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Repair $repair = null;
    #[ORM\ManyToOne]
    private ?Employee $createdBy = null;
    #[ORM\Column(enumType: QuoteStatus::class)]
    private QuoteStatus $status = QuoteStatus::DRAFT;
    #[ORM\Column]
    private \DateTimeImmutable $createdAt;
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $validUntil = null;
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $acceptedAt = null;
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    private string $subtotal = '0.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    private string $discount = '0.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    private string $tax = '0.00';
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)]
    private string $total = '0.00';
    #[ORM\OneToMany(mappedBy: 'quote', targetEntity: QuoteItem::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $items;
    public function __construct() { $this->createdAt = new \DateTimeImmutable(); $this->items = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getNumber(): ?string { return $this->number; }
    public function setNumber(string $number): static { $this->number = $number; return $this; }
    public function getRepair(): ?Repair { return $this->repair; }
    public function setRepair(Repair $repair): static { $this->repair = $repair; return $this; }
    public function getCreatedBy(): ?Employee { return $this->createdBy; }
    public function setCreatedBy(?Employee $employee): static { $this->createdBy = $employee; return $this; }
    public function getStatus(): QuoteStatus { return $this->status; }
    public function setStatus(QuoteStatus $status): static { $this->status = $status; if ($status === QuoteStatus::ACCEPTED) $this->acceptedAt = new \DateTimeImmutable(); return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getValidUntil(): ?\DateTimeImmutable { return $this->validUntil; }
    public function setValidUntil(?\DateTimeImmutable $date): static { $this->validUntil = $date; return $this; }
    public function getItems(): Collection { return $this->items; }
    public function addItem(QuoteItem $item): static { if (!$this->items->contains($item)) { $this->items->add($item); $item->setQuote($this); } return $this; }
    public function removeItem(QuoteItem $item): static { if ($this->items->removeElement($item) && $item->getQuote() === $this) $item->setQuote(null); return $this; }
    public function recalculate(float $taxRate = 0.0, float $discount = 0.0): void { $subtotal = 0.0; foreach ($this->items as $item) $subtotal += (float) $item->getTotal(); $tax = max(0, $subtotal - $discount) * $taxRate; $this->subtotal = number_format($subtotal, 2, '.', ''); $this->discount = number_format($discount, 2, '.', ''); $this->tax = number_format($tax, 2, '.', ''); $this->total = number_format(max(0, $subtotal - $discount + $tax), 2, '.', ''); }
    public function getSubtotal(): string { return $this->subtotal; }
    public function getDiscount(): string { return $this->discount; }
    public function getTax(): string { return $this->tax; }
    public function getTotal(): string { return $this->total; }
    public function getAcceptedAt(): ?\DateTimeImmutable { return $this->acceptedAt; }
}
