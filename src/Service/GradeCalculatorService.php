<?php

namespace App\Service;

use App\Entity\Student;
use App\Repository\GradeRepository;

/**
 * GradeCalculatorService
 * 
 * Calculates weighted averages and grade statistics for students.
 * Formula: Σ(grade × coefficient) / Σ(coefficients)
 */
class GradeCalculatorService
{
    public function __construct(private GradeRepository $gradeRepository)
    {
    }

    /**
     * Calculate weighted average for a student
     * Returns the average or null if no grades
     */
    public function calculateWeightedAverage(Student $student): ?float
    {
        $grades = $this->gradeRepository->findByStudent($student);
        
        if (empty($grades)) {
            return null;
        }

        $totalWeightedValue = 0;
        $totalCoefficient = 0;

        foreach ($grades as $grade) {
            $coefficient = $grade->getSubject()->getCoefficient();
            $value = $grade->getValue();
            
            $totalWeightedValue += $value * $coefficient;
            $totalCoefficient += $coefficient;
        }

        return $totalCoefficient > 0 ? $totalWeightedValue / $totalCoefficient : null;
    }

    /**
     * Get appreciation level based on grade average
     */
    public function getAppreciation(float $average): string
    {
        return match (true) {
            $average >= 18 => 'Excellent',
            $average >= 16 => 'Très bien',
            $average >= 14 => 'Bien',
            $average >= 10 => 'Passable',
            default => 'Insuffisant'
        };
    }

    /**
     * Get color for grade display
     */
    public function getGradeColor(float $average): string
    {
        return match (true) {
            $average >= 10 => '#28a745',  // green
            default => '#dc3545'           // red
        };
    }
}
