<?php

namespace App\Repository;

use App\Entity\Subject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * SubjectRepository
 * 
 * Custom repository for Subject entity queries.
 * Add custom query methods here as needed.
 * 
 * @extends ServiceEntityRepository<Subject>
 */
class SubjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Subject::class);
    }

    /**
     * Find all subjects ordered by name
     * 
     * @return Subject[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('s')
            ->orderBy('s.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all subjects ordered by coefficient (descending)
     * 
     * @return Subject[]
     */
    public function findByCoefficient(): array
    {
        return $this->createQueryBuilder('s')
            ->orderBy('s.coefficient', 'DESC')
            ->addOrderBy('s.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
