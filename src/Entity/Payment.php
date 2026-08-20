<?php

namespace App\Entity;

use App\Enum\PaymentStatus;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Payment
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 50, unique: true)] private ?string $number = null;
    #[ORM\ManyToOne(inversedBy: 'payments')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')] private ?Invoice $invoice = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)] private ?PaymentMethod $method = null;
    #[ORM\ManyToOne] private ?Employee $receivedBy = null;
    #[ORM\Column(type: 'decimal', precision: 15, scale: 2)] private string $amount = '0.00';
    #[ORM\Column(length: 120, nullable: true)] private ?string $transactionReference = null;
    #[ORM\Column(enumType: PaymentStatus::class)] private PaymentStatus $status = PaymentStatus::PENDING;
    #[ORM\Column] private \DateTimeImmutable $paidAt;
    public function __construct() { $this->paidAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getNumber(): ?string { return $this->number; }
    public function setNumber(string $value): static { $this->number = $value; return $this; }
    public function getInvoice(): ?Invoice { return $this->invoice; }
    public function setInvoice(Invoice $value): static { $this->invoice = $value; return $this; }
    public function getMethod(): ?PaymentMethod { return $this->method; }
    public function setMethod(PaymentMethod $value): static { $this->method = $value; return $this; }
    public function setReceivedBy(?Employee $value): static { $this->receivedBy = $value; return $this; }
    public function getAmount(): string { return $this->amount; }
    public function setAmount(string $value): static { if ((float) $value <= 0) throw new \DomainException('Le montant doit être positif.'); $this->amount = $value; return $this; }
    public function getTransactionReference(): ?string { return $this->transactionReference; }
    public function setTransactionReference(?string $value): static { $this->transactionReference = $value; return $this; }
    public function getStatus(): PaymentStatus { return $this->status; }
    public function setStatus(PaymentStatus $value): static { $this->status = $value; return $this; }
    public function getPaidAt(): \DateTimeImmutable { return $this->paidAt; }
}
