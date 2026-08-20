<?php
namespace App\Repository;
use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
class WarehouseRepository extends ServiceEntityRepository {
 public function __construct(ManagerRegistry $r){parent::__construct($r,Warehouse::class);}
 public function findActive(): array{return $this->createQueryBuilder('w')->andWhere('w.archivedAt IS NULL')->orderBy('w.name','ASC')->getQuery()->getResult();}
 public function findArchived(): array{return $this->createQueryBuilder('w')->andWhere('w.archivedAt IS NOT NULL')->orderBy('w.archivedAt','DESC')->getQuery()->getResult();}
}
