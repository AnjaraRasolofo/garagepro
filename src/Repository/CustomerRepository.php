<?php

namespace App\Repository;

use App\Entity\Customer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Customer>
 */
class CustomerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Customer::class);
    }

    public function findPaginatedWithSearch(int $page, int $limit, ?string $search): array
    {
        $qb = $this->createQueryBuilder('c');

        if (!empty($search)) {
            $qb->andWhere('
                LOWER(c.firstname) LIKE :search OR
                LOWER(c.lastname) LIKE :search OR
                LOWER(c.type) LIKE :search
            ')
            ->setParameter('search', '%' . strtolower($search) . '%');
        }

        // Total
        $total = (clone $qb)
            ->select('COUNT(c.id)')
            ->getQuery()
            ->getSingleScalarResult();

        // Résultats
        $customers = $qb
            ->orderBy('c.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return [
            'data' => $customers,
            'total' => (int) $total
        ];
    }

    public function search(string $query): array
    {
        $qb = $this->createQueryBuilder('c')
            ->leftJoin('c.vehicles', 'v')
            ->addSelect('v')
            ->setMaxResults(20);

        return $qb
            ->where(
                $qb->expr()->orX(
                    'c.firstname LIKE :q',
                    'c.lastname LIKE :q',
                    'c.phone LIKE :q',
                    'c.email LIKE :q',
                    'v.number LIKE :q'
                )
            )
            ->setParameter('q', '%' . $query . '%')
            ->groupBy('c.id')
            ->getQuery()
            ->getArrayResult();
    }

    public function findActiveWithCounters(string $search = ''): array
    {
        $qb = $this->createQueryBuilder('c')
            ->select('c AS customer')
            ->addSelect('COUNT(DISTINCT v.id) AS vehicles_count')
            ->addSelect('COUNT(DISTINCT r.id) AS repairs_count')
            ->leftJoin('c.vehicles', 'v')

            ->leftJoin('v.repairs', 'r')
            ->andWhere('c.archivedAt IS NULL')
            ->groupBy('c.id')
            ->orderBy('c.lastname', 'ASC');

        if ($search !== '') {
            $qb->andWhere("LOWER(CONCAT(c.firstname, ' ', c.lastname)) LIKE :search OR c.phone LIKE :search OR LOWER(c.email) LIKE :search")
                ->setParameter('search', '%'.mb_strtolower($search).'%');
        }

        return array_map(static fn (array $row): array => [
            'id' => $row['customer']->getId(),
            'firstname' => $row['customer']->getFirstname(),
            'lastname' => $row['customer']->getLastname(),
            'address' => $row['customer']->getAddress(),
            'phone' => $row['customer']->getPhone(),
            'email' => $row['customer']->getEmail(),
            'type' => $row['customer']->getType(),
            'vehicles_count' => (int) $row['vehicles_count'],
            'repairs_count' => (int) $row['repairs_count'],
        ], $qb->getQuery()->getResult());
    }

    public function findArchived(): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.archivedAt IS NOT NULL')
            ->orderBy('c.archivedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

}
