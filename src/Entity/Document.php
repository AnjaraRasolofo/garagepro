<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Document
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 255)] private ?string $name = null;
    #[ORM\Column(length: 80)] private ?string $documentType = null;
    #[ORM\Column(length: 500)] private ?string $path = null;
    #[ORM\Column(length: 120, nullable: true)] private ?string $mimeType = null;
    #[ORM\Column(nullable: true)] private ?int $size = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)] private ?string $description = null;
    #[ORM\ManyToOne] private ?Customer $customer = null;
    #[ORM\ManyToOne] private ?Vehicle $vehicle = null;
    #[ORM\ManyToOne] private ?Repair $repair = null;
    #[ORM\ManyToOne] private ?User $uploadedBy = null;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    public function __construct() { $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $value): static { $this->name = $value; return $this; }
    public function getDocumentType(): ?string { return $this->documentType; }
    public function setDocumentType(string $value): static { $this->documentType = $value; return $this; }
    public function getPath(): ?string { return $this->path; }
    public function setPath(string $value): static { $this->path = $value; return $this; }
    public function setMimeType(?string $value): static { $this->mimeType = $value; return $this; }
    public function setSize(?int $value): static { $this->size = $value; return $this; }
    public function setDescription(?string $value): static { $this->description = $value; return $this; }
    public function setCustomer(?Customer $value): static { $this->customer = $value; return $this; }
    public function setVehicle(?Vehicle $value): static { $this->vehicle = $value; return $this; }
    public function setRepair(?Repair $value): static { $this->repair = $value; return $this; }
    public function setUploadedBy(?User $value): static { $this->uploadedBy = $value; return $this; }
}
