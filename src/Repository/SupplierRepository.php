<?php
namespace App\Repository;
use App\Entity\Supplier;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
final class SupplierRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Supplier::class); }
    public function findActiveWithCounters(string $search = ''): array
    {
        $qb = $this->createQueryBuilder('s')->andWhere('s.active = true')->orderBy('s.companyName', 'ASC');
        if ($search !== '') $qb->andWhere("LOWER(s.companyName) LIKE :q OR LOWER(COALESCE(s.contactName,'')) LIKE :q OR LOWER(COALESCE(s.phone,'')) LIKE :q")->setParameter('q','%'.mb_strtolower($search).'%');
        return $qb->getQuery()->getResult();
    }
    public function findArchived(): array { return $this->createQueryBuilder('s')->andWhere('s.active = false')->orderBy('s.companyName','ASC')->getQuery()->getResult(); }
}
