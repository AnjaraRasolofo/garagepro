<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
class Category
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\Column(length: 255)] #[Assert\NotBlank] private ?string $name = null;
    #[ORM\Column(type: 'text', nullable: true)] private ?string $description = null;
    #[ORM\Column(nullable: true)] private ?\DateTimeImmutable $archivedAt = null;
    #[ORM\OneToMany(targetEntity: Part::class, mappedBy: 'category')] private Collection $parts;
    public function __construct() { $this->parts = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): static { $this->name = trim($name); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    public function getArchivedAt(): ?\DateTimeImmutable { return $this->archivedAt; }
    public function isArchived(): bool { return null !== $this->archivedAt; }
    public function archive(): static { $this->archivedAt ??= new \DateTimeImmutable(); return $this; }
    public function restore(): static { $this->archivedAt = null; return $this; }
    public function getParts(): Collection { return $this->parts; }
    public function __toString(): string { return (string) $this->name; }
}
