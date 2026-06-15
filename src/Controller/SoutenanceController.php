<?php

namespace App\Controller;

use App\Entity\Soutenance;
use App\Form\SoutenanceType;
use App\Repository\SoutenanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin/soutenances')]
class SoutenanceController extends AbstractController
{
    #[Route('', name: 'soutenance_index')]
    public function index(SoutenanceRepository $repo, Request $request): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $date = $request->query->get('date', '');
        $soutenances = $date ? $repo->findByDate($date) : $repo->findAll();
        return $this->render('soutenance/index.html.twig', [
            'soutenances' => $soutenances,
            'date'        => $date,
        ]);
    }

    #[Route('/new', name: 'soutenance_new')]
    public function new(Request $request, EntityManagerInterface $em, SoutenanceRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $soutenance = new Soutenance();
        $form = $this->createForm(SoutenanceType::class, $soutenance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $erreur = $this->checkConflicts($soutenance, $repo);
            if ($erreur) {
                $this->addFlash('error', $erreur);
            } else {
                $em->persist($soutenance);
                $em->flush();
                $this->addFlash('success', 'Soutenance programmée avec succès.');
                return $this->redirectToRoute('soutenance_index');
            }
        }

        return $this->render('soutenance/form.html.twig', [
            'form'  => $form,
            'titre' => 'Programmer une soutenance',
            'soutenance' => null,
        ]);
    }

    #[Route('/{id}/edit', name: 'soutenance_edit', requirements: ['id' => '\d+'])]
    public function edit(Request $request, Soutenance $soutenance, EntityManagerInterface $em, SoutenanceRepository $repo): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        $form = $this->createForm(SoutenanceType::class, $soutenance);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $erreur = $this->checkConflicts($soutenance, $repo, $soutenance->getId());
            if ($erreur) {
                $this->addFlash('error', $erreur);
            } else {
                $em->flush();
                $this->addFlash('success', 'Soutenance modifiée avec succès.');
                return $this->redirectToRoute('soutenance_index');
            }
        }

        return $this->render('soutenance/form.html.twig', [
            'form'  => $form,
            'titre' => 'Modifier la soutenance',
            'soutenance' => $soutenance,
        ]);
    }

    #[Route('/{id}/delete', name: 'soutenance_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(Request $request, Soutenance $soutenance, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        if ($this->isCsrfTokenValid('delete'.$soutenance->getId(), $request->request->get('_token'))) {
            $em->remove($soutenance);
            $em->flush();
            $this->addFlash('success', 'Soutenance supprimée.');
        }
        return $this->redirectToRoute('soutenance_index');
    }

    #[Route('/{id}', name: 'soutenance_show', requirements: ['id' => '\d+'])]
    public function show(Soutenance $soutenance): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');
        return $this->render('soutenance/show.html.twig', ['soutenance' => $soutenance]);
    }

    private function checkConflicts(Soutenance $s, SoutenanceRepository $repo, ?int $excludeId = null): ?string
    {
        if ($repo->isSalleOccupee($s->getSalle()->getId(), $s->getDate(), $s->getHeure(), $excludeId)) {
            return 'La salle ' . $s->getSalle()->getCode() . ' est déjà occupée à cette date et heure.';
        }
        foreach ([$s->getPresident(), $s->getRapporteur(), $s->getExaminateur()] as $ens) {
            if ($repo->isEnseignantOccupe($ens->getId(), $s->getDate(), $s->getHeure(), $excludeId)) {
                return $ens->getPrenom() . ' ' . $ens->getNom() . ' est déjà membre d\'un jury à cette date et heure.';
            }
        }
        return null;
    }
}
