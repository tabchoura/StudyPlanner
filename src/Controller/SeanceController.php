<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Entity\Tache;
use App\Entity\Matiere;
use App\Form\SeanceType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/seances')]
#[IsGranted('ROLE_USER')]
class SeanceController extends AbstractController
{
    #[Route('/', name: 'app_seance_index')]
    public function index(EntityManagerInterface $em, Request $request): Response
    {
        $repoMatiere = $em->getRepository(Matiere::class);

        $matieres = $repoMatiere->findBy([
            'user' => $this->getUser()
        ]);

        $repo = $em->getRepository(Seance::class);

        $seances = $repo->findBy([
            'matiere' => $matieres
        ]);

        $matiereFiltre = $request->query->get('matiere', '');
        $dateFiltre = $request->query->get('date', '');
        $statutFiltre = $request->query->get('statut', '');

        $seancesFiltrees = [];

        foreach ($seances as $seance) {

            if ($matiereFiltre !== '' &&
                $seance->getMatiere()->getId() != $matiereFiltre) {
                continue;
            }

            if ($dateFiltre !== '' &&
                $seance->getDate()->format('Y-m-d') !== $dateFiltre) {
                continue;
            }

            if ($statutFiltre !== '' &&
                $seance->getStatut() !== $statutFiltre) {
                continue;
            }

            $seancesFiltrees[] = $seance;
        }

        return $this->render('seance/index.html.twig', [
            'seances' => $seancesFiltrees,
            'matieres' => $matieres,
            'matiereFiltre' => $matiereFiltre,
            'dateFiltre' => $dateFiltre,
            'statutFiltre' => $statutFiltre
        ]);
    }

    #[Route('/new', name: 'app_seance_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $repoMatiere = $em->getRepository(Matiere::class);

        $matieres = $repoMatiere->findBy([
            'user' => $this->getUser()
        ]);

        $seance = new Seance();

        $tache = new Tache();
        $seance->addTache($tache);

        $form = $this->createForm(SeanceType::class, $seance, [
            'matieres' => $matieres
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            $this->calculerDuree($form, $seance);

            if ($form->isValid()) {

                foreach ($seance->getTaches() as $tache) {
                    $tache->setTerminee(false);
                }

                $seance->setStatut('Prévue');

                $em->persist($seance);
                $em->flush();

                $this->addFlash(
                    'success',
                    'Séance et tâches planifiées avec succès.'
                );

                return $this->redirectToRoute('app_seance_index');
            }
        }

        $repo = $em->getRepository(Seance::class);

        $seances = $repo->findBy([
            'matiere' => $matieres
        ]);

        return $this->render('seance/index.html.twig', [
            'seances' => $seances,
            'matieres' => $matieres,
            'seance' => $seance,
            'form' => $form->createView(),
            'editMode' => false,
            'matiereFiltre' => '',
            'dateFiltre' => '',
            'statutFiltre' => ''
        ]);
    }

    #[Route('/{id}', name: 'app_seance_show')]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(Seance::class);

        $seance = $repo->find($id);

        if (!$seance) {
            throw $this->createNotFoundException('Erreur id Séance !');
        }

        if ($seance->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->redirectToRoute('app_seance_index');
    }

    #[Route('/{id}/edit', name: 'app_seance_edit')]
    public function edit(int $id, EntityManagerInterface $em, Request $request): Response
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

            $this->addFlash(
                'error',
                'Une séance terminée ne peut plus être modifiée.'
            );

            return $this->redirectToRoute('app_seance_index');
        }

        $repoMatiere = $em->getRepository(Matiere::class);

        $matieres = $repoMatiere->findBy([
            'user' => $this->getUser()
        ]);

        $form = $this->createForm(SeanceType::class, $seance, [
            'matieres' => $matieres
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            $this->calculerDuree($form, $seance);

            if ($form->isValid()) {

                $this->actualiserStatut($seance);

                $em->flush();

                $this->addFlash(
                    'success',
                    'Séance et tâches modifiées avec succès.'
                );

                return $this->redirectToRoute('app_seance_index');
            }
        }

        $formView = $form->createView();

        if ($form->isSubmitted()) {

            $em->clear();

            $matieres = $repoMatiere->findBy([
                'user' => $this->getUser()->getId()
            ]);
        }

        $seances = $repo->findBy([
            'matiere' => $matieres
        ]);

        return $this->render('seance/index.html.twig', [
            'seances' => $seances,
            'matieres' => $matieres,
            'seance' => $seance,
            'form' => $formView,
            'editMode' => true,
            'matiereFiltre' => '',
            'dateFiltre' => '',
            'statutFiltre' => ''
        ]);
    }

    #[Route('/delete/{id}', name: 'app_seance_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Seance::class);

        $seance = $repo->find($id);

        if (!$seance) {
            throw $this->createNotFoundException('Erreur id Séance !');
        }

        if ($seance->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid(
            'delete'.$seance->getId(),
            $request->getPayload()->getString('_token')
        )) {

            $em->remove($seance);
            $em->flush();

            $this->addFlash(
                'success',
                'Séance supprimée avec succès.'
            );
        }

        return $this->redirectToRoute('app_seance_index');
    }

    private function calculerDuree(FormInterface $form, Seance $seance): void
    {
        $heureDebut = $form->get('heureDebut')->getData();
        $heureFin = $form->get('heureFin')->getData();

        if ($heureDebut === null || $heureFin === null
            || !$form->get('heureDebut')->isSynchronized()
            || !$form->get('heureFin')->isSynchronized()) {
            return;
        }

        $debut = (int) $heureDebut->format('H') * 60
            + (int) $heureDebut->format('i');

        $fin = (int) $heureFin->format('H') * 60
            + (int) $heureFin->format('i');

        $duree = $fin - $debut;

        if ($duree <= 0) {

            $form->get('heureFin')->addError(
                new FormError(
                    'L’heure de fin doit être après l’heure de début.'
                )
            );

            return;
        }

        $seance->setDuree($duree);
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

        } elseif ($terminees === $total) {

            $seance->setStatut('Terminée');

        } else {

            $seance->setStatut('En cours');
        }
    }
}