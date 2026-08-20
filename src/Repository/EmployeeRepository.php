<?php

namespace App\Repository;

use App\Entity\Employee;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Employee>
 */
class EmployeeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Employee::class);
    }

    public function findPaginatedWithSearch( int $page, int $limit, string $search): array
    {
        $qb = $this->createQueryBuilder('e')->andWhere('e.archivedAt IS NULL');

        // Recherche par nom ou poste
        if (!empty($search)) {
            $qb->andWhere('
                e.firstname LIKE :search OR
                e.lastname LIKE :search OR
                e.jobFunction LIKE :search
            ')
            ->setParameter('search', '%' . $search . '%');
        }

        // Total filtré
        $totalQb = clone $qb;
        $total = $totalQb
            ->select('COUNT(e.id)')
            ->getQuery()
            ->getSingleScalarResult();

        // Data paginée
        $data = $qb
            ->orderBy('e.id', 'DESC')
            ->setFirstResult(($page - 1) * $limit)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();

        return [
            'data' => $data,
            'total' => (int) $total
        ];
    }

    public function search(string $query): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.firstname LIKE :q OR e.lastname LIKE :q OR e.jobFunction LIKE :q')
            ->andWhere('e.archivedAt IS NULL')
            ->setParameter('q', '%' . $query . '%')
            ->setMaxResults(20)
            ->getQuery()
            ->getArrayResult();
    }

    public function findActiveWithCounters(string $search = ''): array
    {
        $qb = $this->createQueryBuilder('e')
            ->leftJoin('e.department', 'd')->addSelect('d')
            ->andWhere('e.archivedAt IS NULL')->orderBy('e.id', 'DESC');
        if ($search !== '') {
            $qb->andWhere("LOWER(e.firstname) LIKE :q OR LOWER(COALESCE(e.lastname,'')) LIKE :q OR LOWER(COALESCE(e.jobFunction,'')) LIKE :q OR LOWER(COALESCE(e.number,'')) LIKE :q")
                ->setParameter('q', '%'.mb_strtolower($search).'%');
        }
        return $qb->getQuery()->getResult();
    }

    public function findArchived(): array
    {
        return $this->createQueryBuilder('e')->leftJoin('e.department', 'd')->addSelect('d')
            ->andWhere('e.archivedAt IS NOT NULL')->orderBy('e.archivedAt', 'DESC')->getQuery()->getResult();
    }

}
