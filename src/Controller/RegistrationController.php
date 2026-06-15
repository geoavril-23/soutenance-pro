<?php

namespace App\Controller;

use App\Entity\Enseignant;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em,
        UserRepository $userRepo
    ): Response {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        $erreur = null;

        if ($request->isMethod('POST')) {
            $nom        = trim($request->request->get('nom', ''));
            $prenom     = trim($request->request->get('prenom', ''));
            $email      = trim($request->request->get('email', ''));
            $specialite = trim($request->request->get('specialite', ''));
            $password   = $request->request->get('password', '');
            $password2  = $request->request->get('password2', '');

            if (!$nom)
                $erreur = 'Le nom est obligatoire.';
            elseif (!$prenom)
                $erreur = 'Le prénom est obligatoire.';
            elseif (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL))
                $erreur = 'Adresse email invalide.';
            elseif ($userRepo->findOneBy(['email' => $email]))
                $erreur = 'Un compte existe déjà avec cet email.';
            elseif (!$specialite)
                $erreur = 'La spécialité est obligatoire.';
            elseif (strlen($password) < 6)
                $erreur = 'Le mot de passe doit avoir au moins 6 caractères.';
            elseif ($password !== $password2)
                $erreur = 'Les mots de passe ne correspondent pas.';

            if (!$erreur) {
                $user = new User();
                $user->setNom($nom);
                $user->setPrenom($prenom);
                $user->setEmail($email);
                $user->setPassword($hasher->hashPassword($user, $password));
                $user->setRoles(['ROLE_ENSEIGNANT']);
                $em->persist($user);

                $enseignant = new Enseignant();
                $enseignant->setNom($nom);
                $enseignant->setPrenom($prenom);
                $enseignant->setEmail($email);
                $enseignant->setSpecialite($specialite);
                $em->persist($enseignant);

                $em->flush();

                $this->addFlash('success', 'Compte créé ! Connectez-vous.');
                return $this->redirectToRoute('app_login');
            }
        }

        return $this->render('registration/index.html.twig', [
            'erreur' => $erreur,
            'old'    => $request->request->all(),
        ]);
    }
}
