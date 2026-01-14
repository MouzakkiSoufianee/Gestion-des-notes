<?php

namespace App\Entity;

use App\Repository\GradeRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Grade Entity
 * 
 * Represents a grade given to a student for a specific subject.
 * Links a student and a subject with a grade value (0-20).
 */
#[ORM\Entity(repositoryClass: GradeRepository::class)]
#[ORM\Table(name: 'grades')]
class Grade
{
    /**
     * Primary key - auto-generated
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * Grade value (0 to 20)
     * French grading system: 0 = worst, 20 = perfect
     */
    #[ORM\Column(type: 'float')]
    private ?float $value = null;

    /**
     * The student who received this grade
     * Many grades can belong to one student (ManyToOne relationship)
     */
    #[ORM\ManyToOne(targetEntity: Student::class, inversedBy: 'grades')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Student $student = null;

    /**
     * The subject for which this grade was given
     * Many grades can belong to one subject (ManyToOne relationship)
     */
    #[ORM\ManyToOne(targetEntity: Subject::class, inversedBy: 'grades')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Subject $subject = null;

    // ==================== GETTERS & SETTERS ====================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getValue(): ?float
    {
        return $this->value;
    }

    public function setValue(float $value): static
    {
        $this->value = $value;
        return $this;
    }

    public function getStudent(): ?Student
    {
        return $this->student;
    }

    public function setStudent(?Student $student): static
    {
        $this->student = $student;
        return $this;
    }

    public function getSubject(): ?Subject
    {
        return $this->subject;
    }

    public function setSubject(?Subject $subject): static
    {
        $this->subject = $subject;
        return $this;
    }

    /**
     * String representation of the grade
     * Useful for debugging and logs
     */
    public function __toString(): string
    {
        return sprintf(
            '%s - %s: %.2f/20',
            $this->student ? $this->student->getFullName() : 'N/A',
            $this->subject ? $this->subject->getName() : 'N/A',
            $this->value ?? 0
        );
    }
}
