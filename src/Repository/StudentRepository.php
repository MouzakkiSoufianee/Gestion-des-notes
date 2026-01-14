<?php

namespace App\Repository;

use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * StudentRepository
 * 
 * Custom repository for Student entity queries.
 * Add custom query methods here as needed.
 * 
 * @extends ServiceEntityRepository<Student>
 */
class StudentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Student::class);
    }

    /**
     * Find all students ordered by last name
     * 
     * @return Student[]
     */
    public function findAllOrdered(): array
    {
        return $this->createQueryBuilder('s')
            ->orderBy('s.lastName', 'ASC')
            ->addOrderBy('s.firstName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find students by class name
     * 
     * @param string $className
     * @return Student[]
     */
    public function findByClass(string $className): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.className = :className')
            ->setParameter('className', $className)
            ->orderBy('s.lastName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Search students by name or CNE
     * 
     * @param string $searchTerm
     * @return Student[]
     */
    public function search(string $searchTerm): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.firstName LIKE :term')
            ->orWhere('s.lastName LIKE :term')
            ->orWhere('s.cne LIKE :term')
            ->setParameter('term', '%' . $searchTerm . '%')
            ->orderBy('s.lastName', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
