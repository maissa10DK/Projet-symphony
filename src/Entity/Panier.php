<?php
namespace App\Entity;

use App\Repository\PanierRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Entity\User;
use App\Entity\Produits;

#[ORM\Entity(repositoryClass: PanierRepository::class)]
class Panier
{
#[ORM\Id]
#[ORM\GeneratedValue]
#[ORM\Column]
private ?int $id = null;

#[ORM\ManyToOne(targetEntity: User::class)]
#[ORM\JoinColumn(nullable: false)]
private ?User $user = null;

#[ORM\ManyToOne(targetEntity: Produits::class)]
#[ORM\JoinColumn(nullable: false)]
private ?Produits $produit = null;

#[ORM\Column(type: 'integer')]
private ?int $quantite = null;

public function getId(): ?int
{
return $this->id;
}

public function getUser(): ?User
{
return $this->user;
}

public function setUser(User $user): self
{
$this->user = $user;
return $this;
}

public function getProduit(): ?Produits
{
return $this->produit;
}

public function setProduit(Produits $produit): self
{
$this->produit = $produit;
return $this;
}

public function getQuantite(): ?int
{
return $this->quantite;
}

public function setQuantite(int $quantite): self
{
$this->quantite = $quantite;
return $this;
}
}

