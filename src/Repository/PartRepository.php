<?php
namespace App\Repository;
use App\Entity\Part; use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; use Doctrine\Persistence\ManagerRegistry;
class PartRepository extends ServiceEntityRepository {
 public function __construct(ManagerRegistry $r){parent::__construct($r,Part::class);}
 public function findActiveWithSearch(string $search=''): array{$q=$this->createQueryBuilder('p')->addSelect('c')->leftJoin('p.category','c')->andWhere('p.archivedAt IS NULL');if($search!=='')$q->andWhere('LOWER(p.name) LIKE :q OR LOWER(p.reference) LIKE :q OR LOWER(p.provider) LIKE :q')->setParameter('q','%'.mb_strtolower($search).'%');return $q->orderBy('p.name','ASC')->getQuery()->getResult();}
 public function findArchived(): array{return $this->createQueryBuilder('p')->addSelect('c')->leftJoin('p.category','c')->andWhere('p.archivedAt IS NOT NULL')->orderBy('p.archivedAt','DESC')->getQuery()->getResult();}
 public function countLowStock(): int{return (int)$this->createQueryBuilder('p')->select('COUNT(p.id)')->where('p.archivedAt IS NULL')->andWhere('p.quantity > 0')->andWhere('p.quantity <= COALESCE(p.minQuantity,0)')->getQuery()->getSingleScalarResult();}
 public function countOutOfStock(): int{return (int)$this->createQueryBuilder('p')->select('COUNT(p.id)')->where('p.archivedAt IS NULL')->andWhere('p.quantity <= 0')->getQuery()->getSingleScalarResult();}
 public function totalValue(): float{return (float)$this->createQueryBuilder('p')->select('COALESCE(SUM(p.quantity * COALESCE(p.price,0)),0)')->where('p.archivedAt IS NULL')->getQuery()->getSingleScalarResult();}
}
