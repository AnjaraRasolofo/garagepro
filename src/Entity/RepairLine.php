<?php

namespace App\Entity;

use App\Repository\RepairLineRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RepairLineRepository::class)]
class RepairLine
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'repairLines')]
    private ?Repair $repair = null;

    #[ORM\ManyToOne(inversedBy: 'repairLines')]
    private ?WorkTaskTemplate $workTask = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column]
    private ?float $laborCost = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?float $total = null;

    #[ORM\OneToMany(mappedBy: 'repairLine', targetEntity: RepairLineEmployee::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $employees;

    #[ORM\OneToMany(mappedBy: 'repairLine', targetEntity: RepairLinePart::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $parts;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(nullable: true)]
    private ?float $estimatedHours = null;

    public function __construct()
    {
        $this->employees = new ArrayCollection();
        $this->parts = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRepair(): ?Repair
    {
        return $this->repair;
    }

    public function setRepair(?Repair $repair): static
    {
        $this->repair = $repair;

        if ($repair && !$repair->getRepairLines()->contains($this)) {
            $repair->addRepairLine($this);
        }

        return $this;
    }

    public function getWorkTask(): ?WorkTaskTemplate
    {
        return $this->workTask;
    }

    public function setWorkTask(?WorkTaskTemplate $workTask): static
    {
        $this->workTask = $workTask;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
    {
        $this->title = $title;

        return $this;
    }

    /** Alias conservé pour compatibilité avec les anciens payloads du frontend. */
    public function getCustomTitle(): ?string { return $this->title; }
    public function setCustomTitle(?string $title): static { return $this->setTitle($title); }

    public function getLaborCost(): ?float
    {
        return $this->laborCost;
    }

    public function setLaborCost(float $laborCost): static
    {
        $this->laborCost = $laborCost;

        return $this;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function setTotal(float $total): static
    {
        $this->total = $total;

        return $this;
    }

    public function addEmployee(RepairLineEmployee $employee): self
    {
        if (!$this->employees->contains($employee)) {
            $this->employees->add($employee);
            $employee->setRepairLine($this);
        }
        return $this;
    }

    public function getEmployees(): Collection
    {
        return $this->employees;
    }

    public function addPart(RepairLinePart $part): self
    {
        if (!$this->parts->contains($part)) {
            $this->parts->add($part);
            $part->setRepairLine($this);
        }
        return $this;
    }

    public function removePart(RepairLinePart $part): self
    {
        if ($this->parts->removeElement($part)) {
            if ($part->getRepairLine() === $this) {
                $part->setRepairLine(null);
            }
        }

        return $this;
    }

    public function getParts(): Collection
    {
        return $this->parts;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getEstimatedHours(): ?float
    {
        return $this->estimatedHours;
    }

    public function setEstimatedHours(?float $estimatedHours): static
    {
        $this->estimatedHours = $estimatedHours;

        return $this;
    }

    public function calculateTotal(): void
    {
        $total = $this->laborCost ?? 0;

        foreach ($this->parts as $part) {
            $total += $part->getTotal();
        }

        $this->total = $total;
    }
}
