<?php
namespace App\Repository;
use App\Entity\Inventory; use App\Entity\Part; use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; use Doctrine\Persistence\ManagerRegistry;
class InventoryRepository extends ServiceEntityRepository {
 public function __construct(ManagerRegistry $r){parent::__construct($r,Inventory::class);}
 public function findOneFor(Part $p, Warehouse $w): ?Inventory{return $this->findOneBy(['part'=>$p,'warehouse'=>$w]);}
 public function totalForPart(Part $p): float{return (float)$this->createQueryBuilder('i')->select('COALESCE(SUM(i.availableQuantity),0)')->where('i.part=:p')->setParameter('p',$p)->getQuery()->getSingleScalarResult();}
 public function findDetailed(): array{return $this->createQueryBuilder('i')->addSelect('p','w')->join('i.part','p')->join('i.warehouse','w')->andWhere('p.archivedAt IS NULL')->andWhere('w.archivedAt IS NULL')->orderBy('p.name','ASC')->getQuery()->getResult();}
}
