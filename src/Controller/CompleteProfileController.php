<?php

namespace App\Controller;

use App\Entity\Enseignant;
use App\Entity\Etudiant;
use App\Repository\EnseignantRepository;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CompleteProfileController extends AbstractController
{
    #[Route('/complete-profile', name: 'app_complete_profile')]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        EnseignantRepository $enseignantRepo,
        EtudiantRepository $etudiantRepo
    ): Response {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $roles = $user->getRoles();
        if (in_array('ROLE_ADMIN', $roles) || in_array('ROLE_ENSEIGNANT', $roles) || in_array('ROLE_ETUDIANT', $roles)) {
            return $this->redirectToRoute('app_dashboard');
        }

        $erreur = null;

        if ($request->isMethod('POST')) {
            $role       = $request->request->get('role', '');
            $specialite = trim($request->request->get('specialite', ''));
            $filiere    = trim($request->request->get('filiere', ''));
            $theme      = trim($request->request->get('theme_memoire', ''));

            if (!in_array($role, ['ROLE_ENSEIGNANT', 'ROLE_ETUDIANT'])) {
                $erreur = 'Veuillez choisir un rôle.';
            } elseif ($role === 'ROLE_ENSEIGNANT' && !$specialite) {
                $erreur = 'La spécialité est obligatoire.';
            } elseif ($role === 'ROLE_ETUDIANT' && !$filiere) {
                $erreur = 'La filière est obligatoire.';
            } elseif ($role === 'ROLE_ETUDIANT' && !$theme) {
                $erreur = 'Le thème du mémoire est obligatoire.';
            }

            if (!$erreur) {
                $user->setRoles([$role]);

                if ($role === 'ROLE_ENSEIGNANT') {
                    if (!$enseignantRepo->findOneBy(['email' => $user->getUserIdentifier()])) {
                        $enseignant = new Enseignant();
                        $enseignant->setNom($user->getNom() ?: 'À compléter');
                        $enseignant->setPrenom($user->getPrenom() ?: 'À compléter');
                        $enseignant->setEmail($user->getUserIdentifier());
                        $enseignant->setSpecialite($specialite);
                        $em->persist($enseignant);
                    }
                } else {
                    if (!$etudiantRepo->findOneBy(['email' => $user->getUserIdentifier()])) {
                        $etudiant = new Etudiant();
                        $etudiant->setNom($user->getNom() ?: 'À compléter');
                        $etudiant->setPrenom($user->getPrenom() ?: 'À compléter');
                        $etudiant->setEmail($user->getUserIdentifier());
                        $etudiant->setFiliere($filiere);
                        $etudiant->setThemeMemoire($theme);
                        $em->persist($etudiant);
                    }
                }

                $em->flush();
                return $this->redirectToRoute('app_dashboard');
            }
        }

        return $this->render('complete_profile/index.html.twig', ['erreur' => $erreur]);
    }
}
