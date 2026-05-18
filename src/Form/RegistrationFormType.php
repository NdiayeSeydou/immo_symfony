<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'attr' => [
                    'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
                    'placeholder' => 'vous@exemple.com',
                    'autocomplete' => 'email',
                ],
                'label_attr' => ['class' => 'label'],
            ])
            ->add('nom', TextType::class, [
                'label' => 'Nom complet',
                'attr' => [
                    'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
                    'placeholder' => 'Jean Dupont',
                    'autocomplete' => 'name',
                ],
            ])
            ->add('telephone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'attr' => [
                    'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
                    'placeholder' => '+33 6 12 34 56 78',
                    'autocomplete' => 'tel',
                ],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse (optionnel)',
                'required' => false,
                'attr' => [
                    'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
                    'placeholder' => 'Ville, rue…',
                ],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'first_options' => [
                    'label' => 'Mot de passe',
                    'attr' => [
                        'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
                        'autocomplete' => 'new-password',
                    ],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => [
                        'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
                        'autocomplete' => 'new-password',
                    ],
                ],
                'invalid_message' => 'Les mots de passe doivent correspondre.',
                'constraints' => [
                    new NotBlank(['message' => 'Merci de saisir un mot de passe.']),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Le mot de passe doit contenir au moins {{ limit }} caractères.',
                        'max' => 4096,
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
