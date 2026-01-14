<?php

namespace App\Entity;

use App\Repository\StudentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Student Entity
 * 
 * Represents a student in the school system.
 * Each student can have multiple grades.
 */
#[ORM\Entity(repositoryClass: StudentRepository::class)]
#[ORM\Table(name: 'students')]
class Student
{
    /**
     * Primary key - auto-generated
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * CNE - Code National de l'Étudiant
     * Unique identifier for the student
     */
    #[ORM\Column(length: 50, unique: true)]
    private ?string $cne = null;

    /**
     * Student's first name
     */
    #[ORM\Column(length: 100)]
    private ?string $firstName = null;

    /**
     * Student's last name
     */
    #[ORM\Column(length: 100)]
    private ?string $lastName = null;

    /**
     * Class name (e.g., "3ème A", "Terminal B")
     */
    #[ORM\Column(length: 50)]
    private ?string $className = null;

    /**
     * Collection of grades associated with this student
     * One student can have many grades (OneToMany relationship)
     */
    #[ORM\OneToMany(targetEntity: Grade::class, mappedBy: 'student', cascade: ['remove'])]
    private Collection $grades;

    /**
     * Constructor - Initialize the grades collection
     */
    public function __construct()
    {
        $this->grades = new ArrayCollection();
    }

    // ==================== GETTERS & SETTERS ====================

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCne(): ?string
    {
        return $this->cne;
    }

    public function setCne(string $cne): static
    {
        $this->cne = $cne;
        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getClassName(): ?string
    {
        return $this->className;
    }

    public function setClassName(string $className): static
    {
        $this->className = $className;
        return $this;
    }

    /**
     * Get all grades for this student
     * 
     * @return Collection<int, Grade>
     */
    public function getGrades(): Collection
    {
        return $this->grades;
    }

    public function addGrade(Grade $grade): static
    {
        if (!$this->grades->contains($grade)) {
            $this->grades->add($grade);
            $grade->setStudent($this);
        }

        return $this;
    }

    public function removeGrade(Grade $grade): static
    {
        if ($this->grades->removeElement($grade)) {
            // Set the owning side to null (unless already changed)
            if ($grade->getStudent() === $this) {
                $grade->setStudent(null);
            }
        }

        return $this;
    }

    /**
     * Helper method to get student's full name
     * Useful for display in templates
     */
    public function getFullName(): string
    {
        return $this->firstName . ' ' . $this->lastName;
    }

    /**
     * String representation of the student
     * Used when converting object to string (e.g., in forms)
     */
    public function __toString(): string
    {
        return $this->getFullName() . ' (' . $this->cne . ')';
    }
}
