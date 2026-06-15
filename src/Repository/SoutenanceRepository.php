<?php

namespace App\Repository;

use App\Entity\Soutenance;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SoutenanceRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Soutenance::class);
    }

    public function isSalleOccupee(int $salleId, \DateTimeInterface $date, \DateTimeInterface $heure, ?int $excludeId = null): bool
    {
        $qb = $this->createQueryBuilder('s')
            ->where('s.salle = :salle AND s.date = :date AND s.heure = :heure')
            ->setParameter('salle', $salleId)
            ->setParameter('date', $date)
            ->setParameter('heure', $heure);

        if ($excludeId) {
            $qb->andWhere('s.id != :id')->setParameter('id', $excludeId);
        }

        return count($qb->getQuery()->getResult()) > 0;
    }

    public function isEnseignantOccupe(int $enseignantId, \DateTimeInterface $date, \DateTimeInterface $heure, ?int $excludeId = null): bool
    {
        $qb = $this->createQueryBuilder('s')
            ->where('(s.president = :e OR s.rapporteur = :e OR s.examinateur = :e) AND s.date = :date AND s.heure = :heure')
            ->setParameter('e', $enseignantId)
            ->setParameter('date', $date)
            ->setParameter('heure', $heure);

        if ($excludeId) {
            $qb->andWhere('s.id != :id')->setParameter('id', $excludeId);
        }

        return count($qb->getQuery()->getResult()) > 0;
    }

    public function findByDate(string $date): array
    {
        return $this->createQueryBuilder('s')
            ->where('s.date = :date')
            ->setParameter('date', new \DateTime($date))
            ->orderBy('s.heure', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByEtudiantEmail(string $email): ?Soutenance
    {
        return $this->createQueryBuilder('s')
            ->join('s.etudiant', 'e')
            ->where('e.email = :email')
            ->setParameter('email', $email)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findByEnseignantEmail(string $email): array
    {
        return $this->createQueryBuilder('s')
            ->join('s.president', 'p')
            ->join('s.rapporteur', 'r')
            ->join('s.examinateur', 'e')
            ->where('p.email = :email OR r.email = :email OR e.email = :email')
            ->setParameter('email', $email)
            ->orderBy('s.date', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
