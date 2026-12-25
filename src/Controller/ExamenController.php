<?php

namespace App\Controller;

use App\Entity\Examen;
use App\Entity\Matiere;
use App\Form\ExamenType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/examens')]
#[IsGranted('ROLE_USER')]
class ExamenController extends AbstractController
{
    #[Route('/', name: 'app_examen_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $repoMatiere = $em->getRepository(Matiere::class);

        $matieres = $repoMatiere->findBy([
            'user' => $this->getUser()
        ]);

        $repo = $em->getRepository(Examen::class);

        $examens = $repo->findBy([
            'matiere' => $matieres
        ]);

        return $this->render('examen/index.html.twig', [
            'examens' => $examens
        ]);
    }

    #[Route('/new', name: 'app_examen_new')]
    public function new(EntityManagerInterface $em, Request $request): Response
    {
        $repoMatiere = $em->getRepository(Matiere::class);

        $matieres = $repoMatiere->findBy([
            'user' => $this->getUser()
        ]);

        $examen = new Examen();

        $form = $this->createForm(ExamenType::class, $examen, [
            'matieres' => $matieres
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->persist($examen);
            $em->flush();

            $this->addFlash('success', 'Examen planifié avec succès.');

            return $this->redirectToRoute('app_examen_index');
        }

        $repo = $em->getRepository(Examen::class);

        $examens = $repo->findBy([
            'matiere' => $matieres
        ]);

        return $this->render('examen/index.html.twig', [
            'examens' => $examens,
            'examen' => $examen,
            'form' => $form->createView(),
            'editMode' => false
        ]);
    }

    #[Route('/{id}', name: 'app_examen_show')]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(Examen::class);
        $examen = $repo->find($id);

        if (!$examen) {
            throw $this->createNotFoundException('Erreur id Examen !');
        }

        if ($examen->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->redirectToRoute('app_examen_index');
    }

    #[Route('/{id}/edit', name: 'app_examen_edit')]
    public function edit(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Examen::class);
        $examen = $repo->find($id);

        if (!$examen) {
            throw $this->createNotFoundException('Erreur id Examen !');
        }

        if ($examen->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($examen->getStatut() === 'Passé') {

            $this->addFlash('error', 'Un examen passé ne peut plus être modifié.');

            return $this->redirectToRoute('app_examen_index');
        }

        $repoMatiere = $em->getRepository(Matiere::class);

        $matieres = $repoMatiere->findBy([
            'user' => $this->getUser()
        ]);

        $form = $this->createForm(ExamenType::class, $examen, [
            'matieres' => $matieres
        ]);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->flush();

            $this->addFlash('success', 'Examen modifié avec succès.');

            return $this->redirectToRoute('app_examen_index');
        }

        $formView = $form->createView();

        if ($form->isSubmitted()) {
            $em->refresh($examen);
        }

        $examens = $repo->findBy([
            'matiere' => $matieres
        ]);

        return $this->render('examen/index.html.twig', [
            'examens' => $examens,
            'examen' => $examen,
            'form' => $formView,
            'editMode' => true
        ]);
    }

    #[Route('/{id}/statut', name: 'app_examen_statut', methods: ['POST'])]
    public function changerStatut(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Examen::class);
        $examen = $repo->find($id);

        if (!$examen) {
            throw $this->createNotFoundException('Erreur id Examen !');
        }

        if ($examen->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid(
            'statut'.$examen->getId(),
            $request->getPayload()->getString('_token')
        )) {

            if ($examen->getStatut() === 'À venir') {

                $examen->setStatut('Passé');

                $em->flush();

                $this->addFlash('success', 'Examen marqué comme passé avec succès.');
            }
        }

        return $this->redirectToRoute('app_examen_index');
    }

    #[Route('/{id}/delete', name: 'app_examen_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $repo = $em->getRepository(Examen::class);
        $examen = $repo->find($id);

        if (!$examen) {
            throw $this->createNotFoundException('Erreur id Examen !');
        }

        if ($examen->getMatiere()->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid(
            'delete'.$examen->getId(),
            $request->getPayload()->getString('_token')
        )) {

            $em->remove($examen);
            $em->flush();

            $this->addFlash('success', 'Examen supprimé avec succès.');
        }

        return $this->redirectToRoute('app_examen_index');
    }
}