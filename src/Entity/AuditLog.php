<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Index(columns: ['resource_type', 'resource_id'], name: 'idx_audit_resource')]
class AuditLog
{
    #[ORM\Id, ORM\GeneratedValue, ORM\Column] private ?int $id = null;
    #[ORM\ManyToOne] private ?User $user = null;
    #[ORM\Column(length: 100)] private ?string $action = null;
    #[ORM\Column(length: 120)] private ?string $resourceType = null;
    #[ORM\Column(length: 80)] private ?string $resourceId = null;
    #[ORM\Column(type: Types::JSON, nullable: true)] private ?array $oldValue = null;
    #[ORM\Column(type: Types::JSON, nullable: true)] private ?array $newValue = null;
    #[ORM\Column(length: 45, nullable: true)] private ?string $ipAddress = null;
    #[ORM\Column] private \DateTimeImmutable $createdAt;
    public function __construct() { $this->createdAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function setUser(?User $value): static { $this->user = $value; return $this; }
    public function setAction(string $value): static { $this->action = $value; return $this; }
    public function setResourceType(string $value): static { $this->resourceType = $value; return $this; }
    public function setResourceId(string $value): static { $this->resourceId = $value; return $this; }
    public function setOldValue(?array $value): static { $this->oldValue = $value; return $this; }
    public function setNewValue(?array $value): static { $this->newValue = $value; return $this; }
    public function setIpAddress(?string $value): static { $this->ipAddress = $value; return $this; }
}
