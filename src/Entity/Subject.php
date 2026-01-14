<?php

namespace App\Entity;

use App\Repository\SubjectRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * Subject Entity
 * 
 * Represents a school subject (e.g., Math, Physics, French).
 * Each subject has a coefficient used for weighted average calculation.
 */
#[ORM\Entity(repositoryClass: SubjectRepository::class)]
#[ORM\Table(name: 'subjects')]
class Subject
{
    /**
     * Primary key - auto-generated
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    /**
     * Subject name (e.g., "Mathématiques", "Physique")
     */
    #[ORM\Column(length: 100)]
    private ?string $name = null;

    /**
     * Coefficient - used to calculate weighted average
     * Example: Math might have coefficient 3, Art might have coefficient 1
     */
    #[ORM\Column(type: 'integer')]
    private ?int $coefficient = null;

    /**
     * Collection of grades associated with this subject
     * One subject can have many grades (OneToMany relationship)
     */
    #[ORM\OneToMany(targetEntity: Grade::class, mappedBy: 'subject', cascade: ['remove'])]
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

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getCoefficient(): ?int
    {
        return $this->coefficient;
    }

    public function setCoefficient(int $coefficient): static
    {
        $this->coefficient = $coefficient;
        return $this;
    }

    /**
     * Get all grades for this subject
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
            $grade->setSubject($this);
        }

        return $this;
    }

    public function removeGrade(Grade $grade): static
    {
        if ($this->grades->removeElement($grade)) {
            // Set the owning side to null (unless already changed)
            if ($grade->getSubject() === $this) {
                $grade->setSubject(null);
            }
        }

        return $this;
    }

    /**
     * String representation of the subject
     * Used when converting object to string (e.g., in forms)
     */
    public function __toString(): string
    {
        return $this->name . ' (Coef: ' . $this->coefficient . ')';
    }
}
