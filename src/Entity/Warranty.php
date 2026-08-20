<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Warranty
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\OneToOne]
    #[ORM\JoinColumn(nullable: false, unique: true, onDelete: 'CASCADE')] private ?RepairLine $repairLine = null;
    #[ORM\Column] private ?\DateTimeImmutable $startsAt = null;
    #[ORM\Column] private ?\DateTimeImmutable $endsAt = null;
    #[ORM\Column(nullable: true)] private ?int $mileageLimit = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $conditions = null;
    #[ORM\Column] private bool $active = true;
    public function getId(): ?int { return $this->id; }
    public function setRepairLine(RepairLine $value): static { $this->repairLine = $value; return $this; }
    public function setStartsAt(\DateTimeImmutable $value): static { $this->startsAt = $value; return $this; }
    public function setEndsAt(\DateTimeImmutable $value): static { $this->endsAt = $value; return $this; }
    public function setMileageLimit(?int $value): static { $this->mileageLimit = $value; return $this; }
    public function setConditions(?string $value): static { $this->conditions = $value; return $this; }
    public function isActive(): bool { return $this->active && $this->endsAt >= new \DateTimeImmutable(); }
}
