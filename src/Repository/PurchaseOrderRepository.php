<?php
namespace App\Repository;
use App\Entity\PurchaseOrder;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
final class PurchaseOrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, PurchaseOrder::class); }
    public function findActive(string $search = ''): array
    {
        $qb = $this->createQueryBuilder('p')->join('p.supplier','s')->addSelect('s')->andWhere('p.archivedAt IS NULL')->orderBy('p.orderedAt','DESC');
        if ($search !== '') $qb->andWhere("LOWER(p.number) LIKE :q OR LOWER(s.companyName) LIKE :q OR LOWER(p.status) LIKE :q")->setParameter('q','%'.mb_strtolower($search).'%');
        return $qb->getQuery()->getResult();
    }
    public function findArchived(): array { return $this->createQueryBuilder('p')->join('p.supplier','s')->addSelect('s')->andWhere('p.archivedAt IS NOT NULL')->orderBy('p.archivedAt','DESC')->getQuery()->getResult(); }
}
