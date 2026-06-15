<?php

namespace App\Entity;

use App\Repository\SoutenanceRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SoutenanceRepository::class)]
class Soutenance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotBlank(message: 'La date de soutenance est obligatoire.')]
    #[Assert\GreaterThanOrEqual(
        value: 'today',
        message: 'La date de soutenance doit être aujourd\'hui ou dans le futur.'
    )]
    private \DateTimeInterface $date;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    #[Assert\NotBlank(message: 'L\'heure de soutenance est obligatoire.')]
    private \DateTimeInterface $heure;

    #[ORM\OneToOne(targetEntity: Etudiant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Veuillez sélectionner un étudiant.')]
    private Etudiant $etudiant;

    #[ORM\ManyToOne(targetEntity: Enseignant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Veuillez sélectionner le président du jury.')]
    private Enseignant $president;

    #[ORM\ManyToOne(targetEntity: Enseignant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Veuillez sélectionner le rapporteur.')]
    private Enseignant $rapporteur;

    #[ORM\ManyToOne(targetEntity: Enseignant::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Veuillez sélectionner l\'examinateur.')]
    private Enseignant $examinateur;

    #[ORM\ManyToOne(targetEntity: Salle::class)]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Veuillez sélectionner une salle.')]
    private Salle $salle;

    public function getId(): ?int { return $this->id; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getDate(): \DateTimeInterface { return $this->date; }
    public function setDate(\DateTimeInterface $date): static { $this->date = $date; return $this; }

    public function getHeure(): \DateTimeInterface { return $this->heure; }
    public function setHeure(\DateTimeInterface $heure): static { $this->heure = $heure; return $this; }

    public function getEtudiant(): Etudiant { return $this->etudiant; }
    public function setEtudiant(Etudiant $etudiant): static { $this->etudiant = $etudiant; return $this; }

    public function getPresident(): Enseignant { return $this->president; }
    public function setPresident(Enseignant $president): static { $this->president = $president; return $this; }

    public function getRapporteur(): Enseignant { return $this->rapporteur; }
    public function setRapporteur(Enseignant $rapporteur): static { $this->rapporteur = $rapporteur; return $this; }

    public function getExaminateur(): Enseignant { return $this->examinateur; }
    public function setExaminateur(Enseignant $examinateur): static { $this->examinateur = $examinateur; return $this; }

    public function getSalle(): Salle { return $this->salle; }
    public function setSalle(Salle $salle): static { $this->salle = $salle; return $this; }
}
