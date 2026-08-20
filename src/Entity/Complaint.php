<?php

namespace App\Entity;

use App\Enum\ComplaintStatus;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Complaint
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 50, unique: true)] private ?string $number = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)] private ?Customer $customer = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)] private ?Vehicle $vehicle = null;
    #[ORM\ManyToOne] private ?Repair $repair = null;
    #[ORM\ManyToOne] private ?Warranty $warranty = null;
    #[ORM\Column(length: 255)] private ?string $reason = null;
    #[ORM\Column(type: Types::TEXT)] private ?string $description = null;
    #[ORM\Column(enumType: ComplaintStatus::class)] private ComplaintStatus $status = ComplaintStatus::OPEN;
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $resolution = null;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    #[ORM\Column(nullable: true)] private ?\DateTimeImmutable $resolvedAt = null;
    public function __construct() { $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getNumber(): ?string { return $this->number; }
    public function setNumber(string $value): static { $this->number = $value; return $this; }
    public function setCustomer(Customer $value): static { $this->customer = $value; return $this; }
    public function setVehicle(Vehicle $value): static { $this->vehicle = $value; return $this; }
    public function setRepair(?Repair $value): static { $this->repair = $value; return $this; }
    public function setWarranty(?Warranty $value): static { $this->warranty = $value; return $this; }
    public function getReason(): ?string { return $this->reason; }
    public function setReason(string $value): static { $this->reason = $value; return $this; }
    public function setDescription(string $value): static { $this->description = $value; return $this; }
    public function getStatus(): ComplaintStatus { return $this->status; }
    public function setStatus(ComplaintStatus $value): static { $this->status = $value; if ($value === ComplaintStatus::RESOLVED || $value === ComplaintStatus::CLOSED) $this->resolvedAt = new \DateTimeImmutable(); return $this; }
    public function setResolution(?string $value): static { $this->resolution = $value; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
}
