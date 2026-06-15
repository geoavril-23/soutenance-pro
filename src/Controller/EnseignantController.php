<?php

namespace App\Controller;

use App\Entity\Enseignant;
use App\Form\EnseignantType;
use App\Repository\EnseignantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/enseignants')]
class EnseignantController extends AbstractController
{
    #[Route('', name: 'enseignant_index')]
    public function index(EnseignantRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('enseignant/index.html.twig', ['enseignants' => $repo->findAll()]);
    }

    #[Route('/new', name: 'enseignant_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $enseignant = new Enseignant();
        $form = $this->createForm(EnseignantType::class, $enseignant);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($enseignant);
            $em->flush();
            $this->addFlash('success', 'Enseignant ajouté avec succès.');
            return $this->redirectToRoute('enseignant_index');
        }
        return $this->render('enseignant/form.html.twig', ['form' => $form, 'titre' => 'Nouvel enseignant']);
    }

    #[Route('/{id}/edit', name: 'enseignant_edit', requirements: ['id' => '\d+'])]
    public function edit(Request $request, Enseignant $enseignant, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(EnseignantType::class, $enseignant);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Enseignant modifié avec succès.');
            return $this->redirectToRoute('enseignant_index');
        }
        return $this->render('enseignant/form.html.twig', ['form' => $form, 'titre' => 'Modifier l\'enseignant']);
    }

    #[Route('/{id}/delete', name: 'enseignant_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Enseignant $enseignant, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$enseignant->getId(), $request->request->get('_token'))) {
            $em->remove($enseignant);
            $em->flush();
            $this->addFlash('success', 'Enseignant supprimé.');
        }
        return $this->redirectToRoute('enseignant_index');
    }
}
