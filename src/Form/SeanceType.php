<?php

namespace App\Form;

use App\Entity\Matiere;
use App\Entity\Seance;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class SeanceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $seance = $options['data'];

        $heureFin = null;

        if ($seance->getHeureDebut() !== null
            && $seance->getDuree() !== null) {

            $heureFin = clone $seance->getHeureDebut();

            $heureFin->modify(
                '+' . $seance->getDuree() . ' minutes'
            );
        }

        $builder
            ->add('matiere', EntityType::class, [
                'class' => Matiere::class,
                'choice_label' => 'nom',
                'choices' => $options['matieres'],
                'placeholder' => 'Choisir une matière',
            ])
            ->add('date', DateType::class, [
                'widget' => 'single_text',
            ])
            ->add('heureDebut', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Heure de début',
            ])
            ->add('heureFin', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Heure de fin',
                'mapped' => false,
                'data' => $heureFin,
                'constraints' => [
                    new Assert\NotNull(
                        message: 'Veuillez saisir l’heure de fin.'
                    ),
                ],
            ])
            ->add('taches', CollectionType::class, [
                'entry_type' => TacheType::class,
                'entry_options' => [
                    'label' => false,
                ],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
                'constraints' => [
                    new Assert\Count(
                        min: 1,
                        minMessage: 'Veuillez ajouter au moins une tâche.'
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Seance::class,
            'matieres' => [],
        ]);
    }
}