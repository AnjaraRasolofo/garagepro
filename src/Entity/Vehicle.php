<?php

namespace App\Entity;

use App\Repository\VehicleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VehicleRepository::class)]
#[UniqueEntity(fields: ['number'], message: 'Cette immatriculation existe déjà.')]
class Vehicle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['vehicle:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'La marque est obligatoire.')]
    #[Assert\Length(min: 2, max: 100)]
    private ?string $brand = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le modèle est obligatoire.')]
    #[Assert\Length(max: 100)]
    private ?string $model = null;

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank(message: "L'immatriculation est obligatoire.")]
    #[Assert\Length(max: 50)]
    private ?string $number = null;

    #[ORM\Column]
    #[Assert\Range(min: 1900, max: 2100)]
    private ?int $year = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $color = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $fuelType = null;

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    private ?int $mileage = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $vin = null;

    #[ORM\ManyToOne(inversedBy: 'vehicles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Customer $customer = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $engineNumber = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $insuranceExpiryDate = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $lastServiceDate = null;

    #[ORM\Column(length: 50)]
    private string $status = 'active';

    /** @var Collection<int, Repair> */
    #[ORM\OneToMany(targetEntity: Repair::class, mappedBy: 'vehicle')]
    private Collection $repairs;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $archivedAt = null;

    public function __construct()
    {
        $this->repairs = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getBrand(): ?string { return $this->brand; }
    public function setBrand(string $brand): static { $this->brand = trim($brand); return $this; }
    public function getModel(): ?string { return $this->model; }
    public function setModel(string $model): static { $this->model = trim($model); return $this; }
    public function getNumber(): ?string { return $this->number; }
    public function setNumber(string $number): static { $this->number = mb_strtoupper(trim($number)); return $this; }
    public function getYear(): ?int { return $this->year; }
    public function setYear(int $year): static { $this->year = $year; return $this; }
    public function getColor(): ?string { return $this->color; }
    public function setColor(?string $color): static { $this->color = $color ? trim($color) : null; return $this; }
    public function getFuelType(): ?string { return $this->fuelType; }
    public function setFuelType(?string $fuelType): static { $this->fuelType = $fuelType; return $this; }
    public function getMileage(): ?int { return $this->mileage; }
    public function setMileage(?int $mileage): static { $this->mileage = $mileage; return $this; }
    public function getVin(): ?string { return $this->vin; }
    public function setVin(?string $vin): static { $this->vin = $vin ? mb_strtoupper(trim($vin)) : null; return $this; }
    public function getCustomer(): ?Customer { return $this->customer; }
    public function setCustomer(?Customer $customer): static { $this->customer = $customer; return $this; }
    public function getEngineNumber(): ?string { return $this->engineNumber; }
    public function setEngineNumber(?string $engineNumber): static { $this->engineNumber = $engineNumber ? trim($engineNumber) : null; return $this; }
    public function getInsuranceExpiryDate(): ?\DateTime { return $this->insuranceExpiryDate; }
    public function setInsuranceExpiryDate(?\DateTime $date): static { $this->insuranceExpiryDate = $date; return $this; }
    public function getLastServiceDate(): ?\DateTime { return $this->lastServiceDate; }
    public function setLastServiceDate(?\DateTime $date): static { $this->lastServiceDate = $date; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(?string $status): static { $this->status = $status ?: 'active'; return $this; }
    /** @return Collection<int, Repair> */
    public function getRepairs(): Collection { return $this->repairs; }
    public function addRepair(Repair $repair): static { if (!$this->repairs->contains($repair)) { $this->repairs->add($repair); $repair->setVehicle($this); } return $this; }
    public function removeRepair(Repair $repair): static { if ($this->repairs->removeElement($repair) && $repair->getVehicle() === $this) { $repair->setVehicle(null); } return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }
    public function getArchivedAt(): ?\DateTimeImmutable { return $this->archivedAt; }
    public function setArchivedAt(?\DateTimeImmutable $archivedAt): static { $this->archivedAt = $archivedAt; return $this; }
    public function isArchived(): bool { return null !== $this->archivedAt; }
    public function archive(): self { $this->archivedAt = new \DateTimeImmutable(); return $this; }
    public function restore(): self { $this->archivedAt = null; return $this; }
}
