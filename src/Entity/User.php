<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * User Entity
 * 
 * Represents an application user for authentication.
 * Implements security interfaces for Symfony's authentication system.
 */
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $name = null;

    #[ORM\Column]
    private ?string $password = null;

    /**
     * Constructor
     */
    public function __construct()
    {
    }

    /**
     * Get ID
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Get Email
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Set Email
     */
    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get Name
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * Set Name
     */
    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get Password
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Set Password
     */
    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Get Username Identifier (required by UserInterface)
     * Uses email as the unique identifier
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * Get Roles (required by UserInterface)
     * All users have basic user role
     */
    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    /**
     * Erase Credentials (required by UserInterface)
     * Clear sensitive data after authentication
     */
    public function eraseCredentials(): void
    {
    }

    /**
     * String representation
     */
    public function __toString(): string
    {
        return $this->name ?: ($this->email ?? 'Unknown User');
    }
}
