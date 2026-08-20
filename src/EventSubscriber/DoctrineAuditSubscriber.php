<?php

namespace App\EventSubscriber;

use App\Entity\AuditLog;
use App\Entity\User;
use Doctrine\Common\EventSubscriber;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\RequestStack;

/** Journalise automatiquement les créations, modifications et suppressions métier. */
final class DoctrineAuditSubscriber implements EventSubscriber
{
    private const SENSITIVE_FIELDS = ['password', 'token', 'secret'];

    public function __construct(
        private readonly Security $security,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function getSubscribedEvents(): array
    {
        return [Events::onFlush];
    }

    public function onFlush(OnFlushEventArgs $args): void
    {
        $em = $args->getObjectManager();
        $uow = $em->getUnitOfWork();
        $request = $this->requestStack->getCurrentRequest();
        $user = $this->security->getUser();
        $userId = $user instanceof User ? $user->getId() : null;

        $operations = [
            'CREATE' => $uow->getScheduledEntityInsertions(),
            'UPDATE' => $uow->getScheduledEntityUpdates(),
            'DELETE' => $uow->getScheduledEntityDeletions(),
        ];

        foreach ($operations as $action => $entities) {
            foreach ($entities as $entity) {
                if ($entity instanceof AuditLog) continue;
                $meta = $em->getClassMetadata($entity::class);
                $identifier = $meta->getIdentifierValues($entity);
                $changes = $action === 'UPDATE' ? $uow->getEntityChangeSet($entity) : [];
                [$old, $new] = $this->normalizeChanges($changes);
                $em->getConnection()->insert('audit_log', [
                    'user_id' => $userId,
                    'action' => $action,
                    'resource_type' => $entity::class,
                    'resource_id' => $identifier ? implode('-', array_map('strval', $identifier)) : 'pending',
                    'old_value' => $old ? json_encode($old, JSON_THROW_ON_ERROR) : null,
                    'new_value' => $new ? json_encode($new, JSON_THROW_ON_ERROR) : null,
                    'ip_address' => $request?->getClientIp(),
                    'created_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    private function normalizeChanges(array $changes): array
    {
        $old = $new = [];
        foreach ($changes as $field => [$before, $after]) {
            if (in_array(strtolower($field), self::SENSITIVE_FIELDS, true)) {
                $old[$field] = $new[$field] = '[REDACTED]';
                continue;
            }
            $old[$field] = $this->normalize($before);
            $new[$field] = $this->normalize($after);
        }
        return [$old, $new];
    }

    private function normalize(mixed $value): mixed
    {
        if ($value instanceof \DateTimeInterface) return $value->format(DATE_ATOM);
        if ($value instanceof \BackedEnum) return $value->value;
        if (is_object($value)) return method_exists($value, 'getId') ? ['id' => $value->getId()] : $value::class;
        return $value;
    }
}
