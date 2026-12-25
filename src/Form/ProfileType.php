<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez saisir votre nom.'
                    ),
                    new Assert\Length(min: 2, max: 255),
                    new Assert\Regex(
                        pattern: '/^[\p{L} ]+$/u',
                        message: 'Le nom doit contenir uniquement des lettres.'
                    ),
                ],
            ])

            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez saisir votre prénom.'
                    ),
                    new Assert\Length(min: 2, max: 255),
                    new Assert\Regex(
                        pattern: '/^[\p{L} ]+$/u',
                        message: 'Le prénom doit contenir uniquement des lettres.'
                    ),
                ],
            ])

            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez saisir votre adresse e-mail.'
                    ),
                    new Assert\Email(
                        message: 'Veuillez saisir une adresse e-mail valide.'
                    ),
                    new Assert\Length(max: 180),
                ],
            ])

            ->add('etablissement', TextType::class, [
                'label' => 'Établissement',
                'constraints' => [
                    new Assert\NotBlank(
                        message: 'Veuillez saisir votre établissement.'
                    ),
                    new Assert\Length(max: 255),
                ],
            ])

            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'constraints' => [
                    new Assert\Regex(
                        pattern: '/^[0-9]{8}$/',
                        message: 'Le numéro doit contenir exactement 8 chiffres.'
                    ),
                ],
            ])

            ->add('currentPassword', PasswordType::class, [
                'label' => 'Mot de passe actuel',
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'autocomplete' => 'current-password',
                ],
            ])

            ->add('newPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,

                'invalid_message' => 'Les mots de passe doivent être identiques.',

                'first_options' => [
                    'label' => 'Nouveau mot de passe',
                ],

                'second_options' => [
                    'label' => 'Confirmer le nouveau mot de passe',
                ],

                'options' => [
                    'attr' => [
                        'autocomplete' => 'new-password',
                    ],
                ],

                'constraints' => [
                    new Assert\Length(
                        min: 8,
                        minMessage: 'Le mot de passe doit contenir au moins 8 caractères.'
                    ),

                    new Assert\Length(
                        max: 72,
                        countUnit: Assert\Length::COUNT_BYTES
                    ),

                    new Assert\Regex(
                        pattern: '/[A-Z]/',
                        message: 'Le mot de passe doit contenir une majuscule.'
                    ),

                    new Assert\Regex(
                        pattern: '/[a-z]/',
                        message: 'Le mot de passe doit contenir une minuscule.'
                    ),

                    new Assert\Regex(
                        pattern: '/[0-9]/',
                        message: 'Le mot de passe doit contenir un chiffre.'
                    ),

                    new Assert\Regex(
                        pattern: '/[\p{P}\p{S}]/u',
                        message: 'Le mot de passe doit contenir un caractère spécial.'
                    ),

                    new Assert\Regex(
                        pattern: '/^\S+$/u',
                        message: 'Le mot de passe ne doit pas contenir d’espace.'
                    ),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}