<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Delivery
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\OneToOne(inversedBy: 'delivery')]
    #[ORM\JoinColumn(nullable: false, unique: true, onDelete: 'CASCADE')] private ?Repair $repair = null;
    #[ORM\ManyToOne] private ?Employee $deliveredBy = null;
    #[ORM\Column] private \DateTimeImmutable $deliveredAt;
    #[ORM\Column(nullable: true)] private ?int $exitMileage = null;
    #[ORM\Column(length: 180)] private ?string $recipientName = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $comment = null;
    #[ORM\Column(nullable: true)] private ?bool $customerSatisfied = null;
    public function __construct() { $this->deliveredAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function setRepair(Repair $value): static { $this->repair = $value; return $this; }
    public function setDeliveredBy(?Employee $value): static { $this->deliveredBy = $value; return $this; }
    public function getDeliveredAt(): \DateTimeImmutable { return $this->deliveredAt; }
    public function setExitMileage(?int $value): static { $this->exitMileage = $value; return $this; }
    public function getRecipientName(): ?string { return $this->recipientName; }
    public function setRecipientName(string $value): static { $this->recipientName = $value; return $this; }
    public function setComment(?string $value): static { $this->comment = $value; return $this; }
    public function setCustomerSatisfied(?bool $value): static { $this->customerSatisfied = $value; return $this; }
}
