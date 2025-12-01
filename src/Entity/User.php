<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Repository\UserRepository;

#[ORM\Entity(repositoryClass: UserRepository::class)]
class User
{
#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column]
private ?int $id = null;

#[ORM\Column(length: 180, unique: true)]
private ?string $email = null;

#[ORM\Column(length: 255)]
private ?string $password = null;

#[ORM\Column(length: 100, nullable: true)]
private ?string $prenom = null;

#[ORM\Column(length: 100, nullable: true)]
private ?string $nom = null;

// ---------------- GETTERS & SETTERS ---------------- //
public function getId(): ?int { return $this->id; }

public function getEmail(): ?string { return $this->email; }
public function setEmail(string $email): self { $this->email = $email; return $this; }

public function getPassword(): ?string { return $this->password; }
public function setPassword(string $password): self { $this->password = $password; return $this; }

public function getPrenom(): ?string { return $this->prenom; }
public function setPrenom(?string $prenom): self { $this->prenom = $prenom; return $this; }

public function getNom(): ?string { return $this->nom; }
public function setNom(?string $nom): self { $this->nom = $nom; return $this; }
}
