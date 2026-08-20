<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity]
class Diagnostic
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    #[ORM\ManyToOne(inversedBy: 'diagnostics')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Repair $repair = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Employee $employee = null;
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    private ?string $symptoms = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $identifiedCauses = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $recommendations = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $result = null;
    #[ORM\Column]
    private \DateTimeImmutable $diagnosedAt;
    public function __construct() { $this->diagnosedAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getRepair(): ?Repair { return $this->repair; }
    public function setRepair(Repair $repair): static { $this->repair = $repair; return $this; }
    public function getEmployee(): ?Employee { return $this->employee; }
    public function setEmployee(Employee $employee): static { $this->employee = $employee; return $this; }
    public function getSymptoms(): ?string { return $this->symptoms; }
    public function setSymptoms(string $symptoms): static { $this->symptoms = $symptoms; return $this; }
    public function getIdentifiedCauses(): ?string { return $this->identifiedCauses; }
    public function setIdentifiedCauses(?string $value): static { $this->identifiedCauses = $value; return $this; }
    public function getRecommendations(): ?string { return $this->recommendations; }
    public function setRecommendations(?string $value): static { $this->recommendations = $value; return $this; }
    public function getResult(): ?string { return $this->result; }
    public function setResult(?string $result): static { $this->result = $result; return $this; }
    public function getDiagnosedAt(): \DateTimeImmutable { return $this->diagnosedAt; }
}
