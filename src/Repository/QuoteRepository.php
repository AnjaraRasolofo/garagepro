<?php

namespace App\Repository;

use App\Entity\Quote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class QuoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Quote::class);
    }

    public function search(string $query = '', string $status = ''): array
    {
        $qb = $this->createQueryBuilder('q')
            ->addSelect('r', 'v', 'c', 'items')
            ->join('q.repair', 'r')->join('r.vehicle', 'v')->join('v.customer', 'c')
            ->leftJoin('q.items', 'items');
        if ($query !== '') {
            $qb->andWhere('LOWER(CONCAT(q.number, \' \', r.reference, \' \', v.number, \' \', c.firstname, \' \', COALESCE(c.lastname, \'\'))) LIKE :query')
                ->setParameter('query', '%'.mb_strtolower($query).'%');
        }
        if ($status !== '') $qb->andWhere('q.status = :status')->setParameter('status', $status);
        return $qb->orderBy('q.createdAt', 'DESC')->getQuery()->getResult();
    }
}
