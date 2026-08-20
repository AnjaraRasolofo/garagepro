<?php
namespace App\Repository;
use App\Entity\Part; use App\Entity\StockMovement; use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository; use Doctrine\Persistence\ManagerRegistry;
class StockMovementRepository extends ServiceEntityRepository {
 public function __construct(ManagerRegistry $r){parent::__construct($r,StockMovement::class);}
 public function history(array $f=[], ?Part $part=null, int $limit=500): array{$q=$this->createQueryBuilder('m')->addSelect('p','w','d','e')->join('m.part','p')->join('m.warehouse','w')->leftJoin('m.destinationWarehouse','d')->leftJoin('m.createdBy','e');if($part)$q->andWhere('m.part=:part')->setParameter('part',$part);foreach(['part'=>'p.id','warehouse'=>'w.id','type'=>'m.type'] as $k=>$col){if(!empty($f[$k]))$q->andWhere($col.' = :'.$k)->setParameter($k,$f[$k]);}if(!empty($f['dateFrom']))$q->andWhere('m.movementDate >= :from')->setParameter('from',new \DateTimeImmutable($f['dateFrom'].' 00:00:00'));if(!empty($f['dateTo']))$q->andWhere('m.movementDate <= :to')->setParameter('to',new \DateTimeImmutable($f['dateTo'].' 23:59:59'));return $q->orderBy('m.movementDate','DESC')->setMaxResults($limit)->getQuery()->getResult();}
}
