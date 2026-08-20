<?php
namespace App\Repository;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
class CategoryRepository extends ServiceEntityRepository {
 public function __construct(ManagerRegistry $r){parent::__construct($r,Category::class);}
 public function findActive(): array{return $this->createQueryBuilder('c')->andWhere('c.archivedAt IS NULL')->orderBy('c.name','ASC')->getQuery()->getResult();}
 public function findArchived(): array{return $this->createQueryBuilder('c')->andWhere('c.archivedAt IS NOT NULL')->orderBy('c.archivedAt','DESC')->getQuery()->getResult();}
}
