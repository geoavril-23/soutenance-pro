<?php

namespace App\Entity;

use App\Repository\EtudiantRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: EtudiantRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Cet email est déjà utilisé par un autre étudiant.')]
class Etudiant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le nom doit avoir au moins {{ limit }} caractères.')]
    private string $nom = '';

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(min: 2, max: 100, minMessage: 'Le prénom doit avoir au moins {{ limit }} caractères.')]
    private string $prenom = '';

    #[ORM\Column(length: 255, unique: true)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]
    #[Assert\Email(message: '{{ value }} n\'est pas une adresse email valide.')]
    private string $email = '';

    #[ORM\Column(length: 60)]
    #[Assert\NotBlank(message: 'La filière est obligatoire.')]
    private string $filiere = '';

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank(message: 'Le thème du mémoire est obligatoire.')]
    #[Assert\Length(min: 5, max: 500, minMessage: 'Le thème doit avoir au moins {{ limit }} caractères.')]
    private string $themeMemoire = '';

    public function getId(): ?int { return $this->id; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getFiliere(): string { return $this->filiere; }
    public function setFiliere(string $filiere): static { $this->filiere = $filiere; return $this; }

    public function getThemeMemoire(): string { return $this->themeMemoire; }
    public function setThemeMemoire(string $themeMemoire): static { $this->themeMemoire = $themeMemoire; return $this; }

    public function __toString(): string { return $this->prenom . ' ' . $this->nom; }
}
