<?php

namespace App\Entity;

use App\Repository\SupplierRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SupplierRepository::class)]
#[UniqueEntity(fields: ['companyName'], message: 'Ce fournisseur existe déjà.')]
class Supplier
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank(message: 'La raison sociale est obligatoire.')]
    private ?string $companyName = null;
    #[ORM\Column(length: 150, nullable: true)] private ?string $contactName = null;
    #[ORM\Column(length: 30, nullable: true)] private ?string $phone = null;
    #[ORM\Column(length: 180, nullable: true)] private ?string $email = null;
    #[ORM\Column(length: 255, nullable: true)] private ?string $address = null;
    #[ORM\Column(length: 50, nullable: true)] private ?string $taxNumber = null;
    #[ORM\Column(length: 50, nullable: true)] private ?string $statNumber = null;
    #[ORM\Column] private bool $active = true;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    public function __construct() { $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getCompanyName(): ?string { return $this->companyName; }
    public function setCompanyName(string $value): static { $this->companyName = $value; return $this; }
    public function getContactName(): ?string { return $this->contactName; }
    public function setContactName(?string $value): static { $this->contactName = $value; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $value): static { $this->phone = $value; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $value): static { $this->email = $value; return $this; }
    public function getAddress(): ?string { return $this->address; }
    public function setAddress(?string $value): static { $this->address = $value; return $this; }
    public function getTaxNumber(): ?string { return $this->taxNumber; }
    public function setTaxNumber(?string $value): static { $this->taxNumber = $value; return $this; }
    public function getStatNumber(): ?string { return $this->statNumber; }
    public function setStatNumber(?string $value): static { $this->statNumber = $value; return $this; }
    public function isActive(): bool { return $this->active; }
    public function setActive(bool $value): static { $this->active = $value; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $value): static { $this->createdAt = $value; return $this; }
}
