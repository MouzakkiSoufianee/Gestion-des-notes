<?php

namespace App\Repository;

use App\Entity\Grade;
use App\Entity\Student;
use App\Entity\Subject;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * GradeRepository
 * 
 * Custom repository for Grade entity queries.
 * Add custom query methods here as needed.
 * 
 * @extends ServiceEntityRepository<Grade>
 */
class GradeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Grade::class);
    }

    /**
     * Find all grades for a specific student
     * 
     * @param Student $student
     * @return Grade[]
     */
    public function findByStudent(Student $student): array
    {
        return $this->createQueryBuilder('g')
            ->join('g.subject', 's')
            ->where('g.student = :student')
            ->setParameter('student', $student)
            ->orderBy('s.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find all grades for a specific subject
     * 
     * @param Subject $subject
     * @return Grade[]
     */
    public function findBySubject(Subject $subject): array
    {
        return $this->createQueryBuilder('g')
            ->join('g.student', 's')
            ->where('g.subject = :subject')
            ->setParameter('subject', $subject)
            ->orderBy('s.lastName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Find a grade for a specific student and subject
     * Returns null if not found
     * 
     * @param Student $student
     * @param Subject $subject
     * @return Grade|null
     */
    public function findOneByStudentAndSubject(Student $student, Subject $subject): ?Grade
    {
        return $this->createQueryBuilder('g')
            ->where('g.student = :student')
            ->andWhere('g.subject = :subject')
            ->setParameter('student', $student)
            ->setParameter('subject', $subject)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
