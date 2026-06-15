<?php

namespace App\Command;

use App\Repository\EnseignantRepository;
use App\Repository\EtudiantRepository;
use App\Repository\SoutenanceRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:reset-data',
    description: 'Vider les comptes étudiants et enseignants de test',
)]
class ResetDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserRepository $userRepo,
        private EtudiantRepository $etudiantRepo,
        private EnseignantRepository $enseignantRepo,
        private SoutenanceRepository $soutenanceRepo,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('Réinitialisation des données de test');

        // Afficher ce qui va être supprimé
        $etudiants   = $this->etudiantRepo->findAll();
        $enseignants = $this->enseignantRepo->findAll();
        $soutenances = $this->soutenanceRepo->findAll();
        $users       = $this->userRepo->findAll();

        $io->table(
            ['Type', 'Nombre'],
            [
                ['Soutenances', count($soutenances)],
                ['Étudiants',   count($etudiants)],
                ['Enseignants', count($enseignants)],
                ['Comptes User (hors admin)', count(array_filter($users, fn($u) => !in_array('ROLE_ADMIN', $u->getRoles())))],
            ]
        );

        if (!$io->confirm('Confirmer la suppression de toutes ces données ?', false)) {
            $io->warning('Annulé.');
            return Command::SUCCESS;
        }

        // Supprimer dans l'ordre (contraintes FK)
        foreach ($soutenances as $s) {
            $this->em->remove($s);
        }
        $this->em->flush();

        foreach ($etudiants as $e) {
            $this->em->remove($e);
        }
        foreach ($enseignants as $e) {
            $this->em->remove($e);
        }
        $this->em->flush();

        // Supprimer les users non-admin
        foreach ($users as $u) {
            if (!in_array('ROLE_ADMIN', $u->getRoles())) {
                $this->em->remove($u);
            }
        }
        $this->em->flush();

        $io->success('Données supprimées. Les comptes admin sont conservés.');

        return Command::SUCCESS;
    }
}
