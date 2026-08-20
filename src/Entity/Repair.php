<?php

namespace App\Entity;

use App\Repository\RepairRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\RepairStatus;

#[ORM\Entity(repositoryClass: RepairRepository::class)]
class Repair
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date = null;

    #[ORM\Column(enumType: RepairStatus::class)]
    private ?RepairStatus $status = RepairStatus::DRAFT;

    #[ORM\ManyToOne(inversedBy: 'repairs')]
    private ?Vehicle $vehicle = null;

    #[ORM\OneToOne(inversedBy: 'repair')]
    private ?Appointment $appointment = null;

    #[ORM\OneToOne(mappedBy: 'repair', targetEntity: Invoice::class)]
    private ?Invoice $invoice = null;

    #[ORM\Column(length: 50)]
    private ?string $reference = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $subtotal = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $tax = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $discount = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $total = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes = null;

    /**
     * @var Collection<int, RepairLine>
     */
    #[ORM\OneToMany(targetEntity: RepairLine::class, mappedBy: 'repair')]
    private Collection $repairLines;

    #[ORM\OneToMany(mappedBy: 'repair', targetEntity: Diagnostic::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $diagnostics;

    #[ORM\OneToMany(mappedBy: 'repair', targetEntity: Quote::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $quotes;

    #[ORM\OneToOne(mappedBy: 'repair', targetEntity: QualityControl::class)]
    private ?QualityControl $qualityControl = null;

    #[ORM\OneToOne(mappedBy: 'repair', targetEntity: Delivery::class)]
    private ?Delivery $delivery = null;

    public function __construct()
    {
        $this->repairLines = new ArrayCollection();
        $this->diagnostics = new ArrayCollection();
        $this->quotes = new ArrayCollection();
        //$this->status = RepairStatus::IN_PROGRESS;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function calculateTotal(): string
    {
        $total = 0;

        foreach ($this->repairLines as $line) {
            $total += $line->getTotal();
        }

        $this->total = (string)$total;

        return $this->total;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getStatus(): ?RepairStatus
    {
        return $this->status;
    }

    public function setStatus(RepairStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getVehicle(): ?Vehicle
    {
        return $this->vehicle;
    }

    public function setVehicle(?Vehicle $vehicle): static
    {
        $this->vehicle = $vehicle;

        return $this;
    }

    public function getAppointment(): ?Appointment { return $this->appointment; }
    public function setAppointment(?Appointment $appointment): static { $this->appointment = $appointment; return $this; }
    public function getDiagnostics(): Collection { return $this->diagnostics; }
    public function getQuotes(): Collection { return $this->quotes; }
    public function getQualityControl(): ?QualityControl { return $this->qualityControl; }
    public function getDelivery(): ?Delivery { return $this->delivery; }
    
    /**
     * @return Collection<int, RepairLine>
     */
    public function getRepairLines(): Collection
    {
        return $this->repairLines;
    }

    public function addRepairLine(RepairLine $repairLine): static
    {
        if (!$this->repairLines->contains($repairLine)) {
            $this->repairLines->add($repairLine);
            $repairLine->setRepair($this);
        }

        return $this;
    }

    public function removeRepairLine(RepairLine $repairLine): static
    {
        if ($this->repairLines->removeElement($repairLine)) {
            // set the owning side to null (unless already changed)
            if ($repairLine->getRepair() === $this) {
                $repairLine->setRepair(null);
            }
        }

        return $this;
    }

    

    public function getInvoice(): ?Invoice
    {
        return $this->invoice;
    }

    public function setInvoice(?Invoice $invoice)
    {
        $this->invoice = $invoice;
        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getSubtotal(): ?string
    {
        return $this->subtotal;
    }

    public function setSubtotal(?string $subtotal): static
    {
        $this->subtotal = $subtotal;

        return $this;
    }

    public function getTax(): ?string
    {
        return $this->tax;
    }

    public function setTax(?string $tax): static
    {
        $this->tax = $tax;

        return $this;
    }

    public function getDiscount(): ?string
    {
        return $this->discount;
    }

    public function setDiscount(string $discount): static
    {
        $this->discount = $discount;

        return $this;
    }

    public function getTotal(): ?string
    {
        return $this->total;
    }

    public function setTotal(string $total): static
    {
        $this->total = $total;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }

}
