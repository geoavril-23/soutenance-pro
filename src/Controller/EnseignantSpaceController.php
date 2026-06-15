<?php

namespace App\Controller;

use App\Repository\SoutenanceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/enseignant')]
class EnseignantSpaceController extends AbstractController
{
    #[Route('/soutenances', name: 'enseignant_mes_soutenances')]
    public function mesSoutenances(SoutenanceRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ENSEIGNANT');
        $email = $this->getUser()->getUserIdentifier();
        return $this->render('enseignant_space/soutenances.html.twig', [
            'soutenances' => $repo->findByEnseignantEmail($email),
        ]);
    }

    #[Route('/jurys', name: 'enseignant_mes_jurys')]
    public function mesJurys(SoutenanceRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ENSEIGNANT');
        $email = $this->getUser()->getUserIdentifier();
        return $this->render('enseignant_space/jurys.html.twig', [
            'soutenances' => $repo->findByEnseignantEmail($email),
            'email'       => $email,
        ]);
    }
}
