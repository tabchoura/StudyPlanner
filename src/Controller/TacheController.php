<?php

namespace App\Controller;

use App\Entity\Tache;
use App\Entity\Seance;
use App\Form\TacheType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/taches')]
#[IsGranted('ROLE_USER')]
class TacheController extends AbstractController
{
    #[Route('/{id}/new', name: 'app_tache_new')]
    public function new(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Seance::class);
        $seance = $repo->find($id);

        if (!$seance) {
            throw $this->createNotFoundException('Erreur id Séance !');
        }

        if ($seance->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($seance->getStatut() === 'Terminée') {
            return $this->redirectToRoute('app_seance_index');
        }

        $tache = new Tache();
        $tache->setSeance($seance);

        $form = $this->createForm(TacheType::class, $tache);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $seance->addTache($tache);

            $em->persist($tache);

            $this->actualiserStatut($seance);

            $em->flush();

            $this->addFlash('success', 'Tâche ajoutée avec succès.');

            return $this->redirectToRoute('app_seance_index');
        }

        return $this->render('tache/new.html.twig', [
            'form' => $form->createView(),
            'seance' => $seance
        ]);
    }

    #[Route('/{id}/cocher', name: 'app_tache_cocher', methods: ['POST'])]
    public function cocher(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Tache::class);
        $tache = $repo->find($id);

        if (!$tache) {
            throw $this->createNotFoundException('Erreur id Tâche !');
        }

        $seance = $tache->getSeance();

        if ($seance->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($seance->getStatut() === 'Terminée') {
            return $this->redirectToRoute('app_seance_index');
        }

        if ($this->isCsrfTokenValid(
            'cocher'.$tache->getId(),
            $request->getPayload()->getString('_token')
        )) {

            if ($tache->isTerminee()) {
                $tache->setTerminee(false);
            }
            else {
                $tache->setTerminee(true);
            }

            $this->actualiserStatut($seance);

            $em->flush();

            if ($seance->getStatut() === 'Terminée') {
                $this->addFlash('success', 'Bravo ! Toutes les tâches sont terminées.');
            }
        }

        return $this->redirectToRoute('app_seance_index');
    }

    #[Route('/{id}/delete', name: 'app_tache_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Tache::class);
        $tache = $repo->find($id);

        if (!$tache) {
            throw $this->createNotFoundException('Erreur id Tâche !');
        }

        $seance = $tache->getSeance();

        if ($seance->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($seance->getStatut() === 'Terminée') {
            return $this->redirectToRoute('app_seance_index');
        }

        if ($this->isCsrfTokenValid(
            'delete'.$tache->getId(),
            $request->getPayload()->getString('_token')
        )) {

            $seance->removeTache($tache);

            $em->remove($tache);

            $this->actualiserStatut($seance);

            $em->flush();

            $this->addFlash('success', 'Tâche supprimée avec succès.');
        }

        return $this->redirectToRoute('app_seance_index');
    }

    private function actualiserStatut(Seance $seance): void
    {
        $total = count($seance->getTaches());
        $terminees = 0;

        foreach ($seance->getTaches() as $tache) {
            if ($tache->isTerminee()) {
                $terminees++;
            }
        }

        if ($terminees === 0) {
            $seance->setStatut('Prévue');
        }
        elseif ($terminees === $total) {
            $seance->setStatut('Terminée');
        }
        else {
            $seance->setStatut('En cours');
        }
    }
}