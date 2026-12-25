<?php

namespace App\Controller;

use App\Entity\Matiere;
use App\Form\MatiereType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/matieres')]
#[IsGranted('ROLE_USER')]
class MatiereController extends AbstractController
{
    #[Route('', name: 'app_matiere_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(Matiere::class);
        $matieres = $repo->findBy(['user' => $this->getUser()]);

        return $this->render('matiere/index.html.twig', [
            'matieres' => $matieres
        ]);
    }

    #[Route('/new', name: 'app_matiere_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $matiere = new Matiere();
        $matiere->setUser($this->getUser());

        $form = $this->createForm(MatiereType::class, $matiere);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($matiere);
            $em->flush();

            $this->addFlash('success', 'Matière ajoutée avec succès.');

            return $this->redirectToRoute('app_matiere_index');
        }

        $repo = $em->getRepository(Matiere::class);
        $matieres = $repo->findBy(['user' => $this->getUser()]);

        return $this->render('matiere/index.html.twig', [
            'matieres' => $matieres,
            'matiere' => $matiere,
            'form' => $form->createView(),
            'editMode' => false
        ]);
    }

#[Route('/{id}/edit', name: 'app_matiere_edit')]
public function edit(int $id, EntityManagerInterface $em, Request $request): Response
{
    $repo = $em->getRepository(Matiere::class);

    $matiere = $repo->findOneBy([
        'id' => $id,
        'user' => $this->getUser()
    ]);

    if (!$matiere) {
        throw $this->createNotFoundException('Erreur id Matière !');
    }

    $form = $this->createForm(MatiereType::class, $matiere);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();

        $this->addFlash('success', 'Matière modifiée avec succès.');

        return $this->redirectToRoute('app_matiere_index');
    }

    $formView = $form->createView();

    if ($form->isSubmitted()) {
        $em->refresh($matiere);
    }

    $matieres = $repo->findBy(['user' => $this->getUser()]);

    return $this->render('matiere/index.html.twig', [
        'matieres' => $matieres,
        'matiere' => $matiere,
        'form' => $formView,
        'editMode' => true
    ]);
}#[Route('/delete/{id}', name: 'app_matiere_delete', methods: ['POST'])]
public function delete(int $id, EntityManagerInterface $em): Response
{
    $repo = $em->getRepository(Matiere::class);

    $matiere = $repo->findOneBy([
        'id' => $id,
        'user' => $this->getUser()
    ]);

    if (!$matiere) {
        throw $this->createNotFoundException('Matière introuvable !');
    }

    $em->remove($matiere);
    $em->flush();

    return $this->redirectToRoute('app_matiere_index');
}
}