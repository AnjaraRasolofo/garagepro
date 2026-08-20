<?php

namespace App\Repository;

use App\Entity\Appointment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class AppointmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Appointment::class);
    }

    public function search(string $query = '', string $status = ''): array
    {
        $qb = $this->createQueryBuilder('a')
            ->addSelect('c', 'v', 'r')
            ->join('a.customer', 'c')
            ->join('a.vehicle', 'v')
            ->leftJoin('a.repair', 'r');

        if ($query !== '') {
            $qb->andWhere('LOWER(CONCAT(c.firstname, \' \', COALESCE(c.lastname, \'\'), \' \', v.number, \' \', a.reason)) LIKE :query')
                ->setParameter('query', '%'.mb_strtolower($query).'%');
        }
        if ($status !== '') {
            $qb->andWhere('a.status = :status')->setParameter('status', $status);
        }

        return $qb->orderBy('a.scheduledAt', 'DESC')->getQuery()->getResult();
    }
}
