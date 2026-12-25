<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Matiere;
use App\Entity\Seance;
use App\Entity\Examen;
use App\Form\ProfileType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    #[IsGranted('ROLE_USER')]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
    ): Response
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createAccessDeniedException();
        }

        $matiereRepo = $em->getRepository(Matiere::class);
        $seanceRepo = $em->getRepository(Seance::class);
        $examenRepo = $em->getRepository(Examen::class);

        $aujourdhui = new \DateTime('today');


        $matieres = $matiereRepo->findBy([
            'user' => $user
        ]);

        $nombreMatieres = count($matieres);


        $seances = $seanceRepo->findBy(
            [
                'matiere' => $matieres,
                'statut' => 'Prévue'
            ],
            [
                'date' => 'ASC',
                'heureDebut' => 'ASC'
            ]
        );

        $seancesPrevues = count($seances);

        $seancesTerminees = $seanceRepo->count([
            'matiere' => $matieres,
            'statut' => 'Terminée'
        ]);

        $totalSeances = $seanceRepo->count([
            'matiere' => $matieres
        ]);


        $progressionGlobale = 0;

        if ($totalSeances > 0) {
            $progressionGlobale = round(
                ($seancesTerminees / $totalSeances) * 100
            );
        }


        $prochainesSeances = [];

        foreach ($seances as $seance) {

            if ($seance->getDate() >= $aujourdhui) {
                $prochainesSeances[] = $seance;
            }
        }

        $prochainesSeances = array_slice(
            $prochainesSeances, 0, 3
        );


        $progressionMatieres = [];

        foreach ($matieres as $matiere) {

            $seancesMatiere = $seanceRepo->findBy([
                'matiere' => $matiere
            ]);

            $total = count($seancesMatiere);
            $terminees = 0;
            $minutes = 0;

            foreach ($seancesMatiere as $seance) {

                if ($seance->getStatut() === 'Terminée') {

                    $terminees++;
                    $minutes += $seance->getDuree();
                }
            }

            $pourcentage = 0;

            if ($total > 0) {
                $pourcentage = round(
                    ($terminees / $total) * 100
                );
            }

            $progressionMatieres[] = [
                'nom' => $matiere->getNom(),
                'total' => $total,
                'terminees' => $terminees,
                'pourcentage' => $pourcentage,
                'minutes' => $minutes
            ];
        }


        $examens = $examenRepo->findBy(
            [
                'matiere' => $matieres,
                'statut' => 'À venir'
            ],
            [
                'date' => 'ASC',
                'heureDebut' => 'ASC'
            ]
        );

        $examensAVenir = count($examens);

        $prochainsExamens = array_slice(
            $examens, 0, 3
        );


        $oldEmail = $user->getEmail();

        $form = $this->createForm(ProfileType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted()) {

            $currentPassword = $form->get('currentPassword')->getData();

            $newPassword = $form->get('newPassword')->getData();

            $emailChanged = $oldEmail !== $user->getEmail();

            $passwordChanged =
                $newPassword !== null &&
                $newPassword !== '';

            if ($passwordChanged || $emailChanged) {

                if ($currentPassword === null || $currentPassword === '') {

                    $form->get('currentPassword')->addError(
                        new FormError(
                            'Veuillez saisir votre mot de passe actuel.'
                        )
                    );

                } elseif (!$passwordHasher->isPasswordValid(
                    $user, $currentPassword
                )) {

                    $form->get('currentPassword')->addError(
                        new FormError(
                            'Le mot de passe actuel est incorrect.'
                        )
                    );
                }
            }

            if ($form->isValid()) {

                if ($passwordChanged) {

                    $hashedPassword = $passwordHasher->hashPassword(
                        $user, $newPassword
                    );

                    $user->setPassword($hashedPassword);
                }

                $em->flush();

                $this->addFlash(
                    'success',
                    'Votre profil a été modifié avec succès.'
                );

                return $this->redirectToRoute('app_dashboard');
            }
        }

        $formView = $form->createView();

        if ($form->isSubmitted()) {
            $em->refresh($user);
        }


        return $this->render('dashboard/index.html.twig', [

            'controller_name' => 'DashboardController',
            'profileForm' => $formView,
            'editProfile' => $form->isSubmitted(),
            'originalEmail' => $oldEmail,

            'nombreMatieres' => $nombreMatieres,

            'seancesPrevues' => $seancesPrevues,
            'seancesTerminees' => $seancesTerminees,
            'totalSeances' => $totalSeances,
            'prochainesSeances' => $prochainesSeances,

            'examensAVenir' => $examensAVenir,
            'prochainsExamens' => $prochainsExamens,

            'progressionGlobale' => $progressionGlobale,
            'progressionMatieres' => $progressionMatieres
        ]);
    }
}