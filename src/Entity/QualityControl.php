<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class QualityControl
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\OneToOne(inversedBy: 'qualityControl')]
    #[ORM\JoinColumn(nullable: false, unique: true, onDelete: 'CASCADE')] private ?Repair $repair = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)] private ?Employee $controller = null;
    #[ORM\Column] private bool $compliant = false;
    #[ORM\Column] private bool $roadTest = false;
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $anomalies = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $correctiveActions = null;
    #[ORM\Column] private \DateTimeImmutable $controlledAt;
    public function __construct() { $this->controlledAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function setRepair(Repair $value): static { $this->repair = $value; return $this; }
    public function setController(Employee $value): static { $this->controller = $value; return $this; }
    public function isCompliant(): bool { return $this->compliant; }
    public function setCompliant(bool $value): static { $this->compliant = $value; return $this; }
    public function isRoadTest(): bool { return $this->roadTest; }
    public function setRoadTest(bool $value): static { $this->roadTest = $value; return $this; }
    public function getAnomalies(): ?string { return $this->anomalies; }
    public function setAnomalies(?string $value): static { $this->anomalies = $value; return $this; }
    public function setCorrectiveActions(?string $value): static { $this->correctiveActions = $value; return $this; }
    public function getControlledAt(): \DateTimeImmutable { return $this->controlledAt; }
}
