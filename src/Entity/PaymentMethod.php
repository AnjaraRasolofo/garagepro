<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class PaymentMethod
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 50, unique: true)] private ?string $code = null;
    #[ORM\Column(length: 100)] private ?string $label = null;
    #[ORM\Column] private bool $active = true;
    public function getId(): ?int { return $this->id; }
    public function getCode(): ?string { return $this->code; }
    public function setCode(string $value): static { $this->code = strtoupper(trim($value)); return $this; }
    public function getLabel(): ?string { return $this->label; }
    public function setLabel(string $value): static { $this->label = $value; return $this; }
    public function isActive(): bool { return $this->active; }
    public function setActive(bool $value): static { $this->active = $value; return $this; }
}
