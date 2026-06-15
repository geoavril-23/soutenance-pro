<?php

namespace App\Controller;

use App\Repository\EnseignantRepository;
use App\Repository\EtudiantRepository;
use App\Repository\SalleRepository;
use App\Repository\SoutenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (in_array('ROLE_ADMIN',      $user->getRoles())) return $this->redirectToRoute('dashboard_admin');
        if (in_array('ROLE_ENSEIGNANT', $user->getRoles())) return $this->redirectToRoute('dashboard_enseignant');
        if (in_array('ROLE_ETUDIANT',   $user->getRoles())) return $this->redirectToRoute('dashboard_etudiant');
        return $this->redirectToRoute('app_complete_profile');
    }

    #[Route('/admin/dashboard', name: 'dashboard_admin')]
    public function admin(
        EtudiantRepository    $etudiants,
        EnseignantRepository  $enseignants,
        SalleRepository       $salles,
        SoutenanceRepository  $soutenances
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('dashboard/admin.html.twig', [
            'nbEtudiants'   => $etudiants->count([]),
            'nbEnseignants' => $enseignants->count([]),
            'nbSalles'      => $salles->count([]),
            'nbSoutenances' => $soutenances->count([]),
        ]);
    }

    #[Route('/enseignant/dashboard', name: 'dashboard_enseignant')]
    public function enseignant(SoutenanceRepository $soutenances): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ENSEIGNANT');
        $email = $this->getUser()->getUserIdentifier();
        $mesSoutenances = $soutenances->findByEnseignantEmail($email);
        return $this->render('dashboard/enseignant.html.twig', [
            'soutenances'   => $mesSoutenances,
            'nbSoutenances' => count($mesSoutenances),
        ]);
    }

    #[Route('/mon-espace', name: 'dashboard_etudiant')]
    public function etudiant(SoutenanceRepository $soutenances): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ETUDIANT');
        $email = $this->getUser()->getUserIdentifier();
        $soutenance = $soutenances->findByEtudiantEmail($email);
        return $this->render('dashboard/etudiant.html.twig', [
            'soutenance' => $soutenance,
        ]);
    }
}
