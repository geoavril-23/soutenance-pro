<?php

namespace App\Controller;

use App\Entity\Etudiant;
use App\Form\EtudiantType;
use App\Repository\EtudiantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/etudiants')]
class EtudiantController extends AbstractController
{
    #[Route('', name: 'etudiant_index')]
    public function index(EtudiantRepository $repo, Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $search = $request->query->get('search', '');
        $etudiants = $search ? $repo->findByNom($search) : $repo->findAll();
        return $this->render('etudiant/index.html.twig', [
            'etudiants' => $etudiants,
            'search'    => $search,
        ]);
    }

    #[Route('/new', name: 'etudiant_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $etudiant = new Etudiant();
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($etudiant);
            $em->flush();
            $this->addFlash('success', 'Étudiant ajouté avec succès.');
            return $this->redirectToRoute('etudiant_index');
        }
        return $this->render('etudiant/form.html.twig', ['form' => $form, 'titre' => 'Nouvel étudiant', 'etudiant' => null]);
    }

    #[Route('/{id}/edit', name: 'etudiant_edit', requirements: ['id' => '\d+'])]
    public function edit(Request $request, Etudiant $etudiant, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(EtudiantType::class, $etudiant);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Étudiant modifié avec succès.');
            return $this->redirectToRoute('etudiant_index');
        }
        return $this->render('etudiant/form.html.twig', ['form' => $form, 'titre' => 'Modifier l\'étudiant', 'etudiant' => $etudiant]);
    }

    #[Route('/{id}/delete', name: 'etudiant_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Etudiant $etudiant, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$etudiant->getId(), $request->request->get('_token'))) {
            $em->remove($etudiant);
            $em->flush();
            $this->addFlash('success', 'Étudiant supprimé.');
        }
        return $this->redirectToRoute('etudiant_index');
    }
}
