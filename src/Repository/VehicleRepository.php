<?php

namespace App\Repository;

use App\Entity\Vehicle;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

final class VehicleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Vehicle::class);
    }

    public function findActiveWithCounters(string $search = ''): array
    {
        $qb = $this->createQueryBuilder('v')
            ->select(
                'v.id AS id',
                'v.number AS number',
                'v.brand AS brand',
                'v.model AS model',
                'v.year AS year',
                'v.fuelType AS fuel_type',
                'v.mileage AS mileage',
                'v.vin AS vin',
                'v.status AS status',
                'c.firstname AS customer_firstname',
                'c.lastname AS customer_lastname',
                'COUNT(DISTINCT r.id) AS repairs_count'
            )
            ->join('v.customer', 'c')
            ->leftJoin('v.repairs', 'r')
            ->andWhere('v.archivedAt IS NULL')
            ->groupBy('v.id, c.id')
            ->orderBy('v.id', 'DESC');

        if ($search !== '') {
            $qb->andWhere("LOWER(v.number) LIKE :search OR LOWER(v.brand) LIKE :search OR LOWER(v.model) LIKE :search OR LOWER(COALESCE(v.vin, '')) LIKE :search OR LOWER(c.firstname) LIKE :search OR LOWER(COALESCE(c.lastname, '')) LIKE :search")
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }

        return array_map(static function (array $row): array {
            $row['customer_name'] = trim(
                $row['customer_firstname'].' '.($row['customer_lastname'] ?? '')
            );
            $row['repairs_count'] = (int) $row['repairs_count'];
            unset($row['customer_firstname'], $row['customer_lastname']);

            return $row;
        }, $qb->getQuery()->getArrayResult());
    }

    public function findArchived(): array
    {
        return $this->createQueryBuilder('v')->join('v.customer', 'c')->addSelect('c')
            ->andWhere('v.archivedAt IS NOT NULL')->orderBy('v.archivedAt', 'DESC')
            ->getQuery()->getResult();
    }

    public function findPaginatedWithSearch(int $page, int $limit, string $search = ''): array
    {
        $qb = $this->createQueryBuilder('v')->join('v.customer', 'c')->addSelect('c')
            ->andWhere('v.archivedAt IS NULL')->orderBy('v.id', 'DESC');
        if ($search !== '') {
            $qb->andWhere("LOWER(v.number) LIKE :search OR LOWER(v.brand) LIKE :search OR LOWER(v.model) LIKE :search OR LOWER(COALESCE(v.vin, '')) LIKE :search OR LOWER(c.firstname) LIKE :search OR LOWER(COALESCE(c.lastname, '')) LIKE :search")
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }
        $countQb = clone $qb;
        $total = (int) $countQb->select('COUNT(DISTINCT v.id)')->getQuery()->getSingleScalarResult();
        $data = $qb->setFirstResult(($page - 1) * $limit)->setMaxResults($limit)->getQuery()->getResult();
        return ['data' => $data, 'total' => $total];
    }

    public function findActiveByCustomer(int $customerId): array
    {
        return $this->createQueryBuilder('v')->andWhere('IDENTITY(v.customer) = :customer')
            ->andWhere('v.archivedAt IS NULL')->setParameter('customer', $customerId)
            ->orderBy('v.number', 'ASC')->getQuery()->getResult();
    }
}
