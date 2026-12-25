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
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Regex;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder

            ->add('nom', TextType::class, [
                'constraints' => [
                    new NotBlank(
                        message: 'Le nom est obligatoire.'
                    ),
                    new Length(min: 2, max: 255),
                    new Regex(
                        pattern: '/^[\p{L} ]+$/u',
                        message: 'Le nom doit contenir uniquement des lettres.'
                    )
                ]
            ])

            ->add('prenom', TextType::class, [
                'label' => 'Prénom',
                'constraints' => [
                    new NotBlank(
                        message: 'Le prénom est obligatoire.'
                    ),
                    new Length(min: 2, max: 255),
                    new Regex(
                        pattern: '/^[\p{L} ]+$/u',
                        message: 'Le prénom doit contenir uniquement des lettres.'
                    )
                ]
            ])

            
            ->add('email', EmailType::class, [
                'constraints' => [
                    new NotBlank(
                        message: "L'email est obligatoire."
                    ),
                    new Email(
                        message: 'Adresse email invalide.'
                    ),
                    new Length(max: 180)
                ]
            ])


            ->add('etablissement', TextType::class, [
                'label' => 'Établissement',
                'constraints' => [
                    new NotBlank(
                        message: "L'établissement est obligatoire."
                    ),
                    new Length(max: 255)
                ]
            ])

            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'constraints' => [
                    new Regex(
                        pattern: '/^[0-9]{8}$/',
                        message: 'Le téléphone doit contenir 8 chiffres.'
                    )
                ]
            ])

            ->add('plainPassword', RepeatedType::class, [

                'type' => PasswordType::class,

                'mapped' => false,

                'required' => true,

                'invalid_message' =>
                    'Les deux mots de passe doivent être identiques.',

                'first_options' => [
                    'label' => 'Mot de passe',
                    'attr' => [
                        'autocomplete' => 'new-password'
                    ]
                ],

                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => [
                        'autocomplete' => 'new-password'
                    ]
                ],

                'constraints' => [
                    new NotBlank(
                        message: 'Le mot de passe est obligatoire.'
                    ),

                    new Length(
                        min: 8,
                        minMessage: 'Le mot de passe doit contenir au moins 8 caractères.'
                    ),

                    new Length(
                        max: 72,
                        countUnit: 'bytes',
                        maxMessage: 'Le mot de passe est trop long.'
                    ),

                    new Regex(
                        pattern: '/[A-Z]/',
                        message: 'Ajoutez au moins une majuscule.'
                    ),

                    new Regex(
                        pattern: '/[a-z]/',
                        message: 'Ajoutez au moins une minuscule.'
                    ),

                    new Regex(
                        pattern: '/[0-9]/',
                        message: 'Ajoutez au moins un chiffre.'
                    ),

                    new Regex(
                        pattern: '/[\p{P}\p{S}]/u',
                        message: 'Ajoutez au moins un caractère spécial.'
                    ),

                    new Regex(
                        pattern: '/^\S+$/u',
                        message: 'Les espaces ne sont pas autorisés.'
                    )
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}