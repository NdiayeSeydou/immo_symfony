<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Property;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Positive;
use Symfony\Component\Validator\Constraints\PositiveOrZero;

/**
 * Formulaire membre : création / édition d’annonce avec champs DaisyUI homogènes.
 */
class PropertyFormType extends AbstractType
{
    private const INPUT = 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default';

    private const SELECT = 'select select-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default';

    private const TEXTAREA = 'textarea textarea-bordered w-full min-h-[7rem] rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default leading-relaxed';

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de l’annonce',
                'attr' => [
                    'class' => self::INPUT,
                    'placeholder' => 'Ex. T2 lumineux, vue dégagée',
                    'maxlength' => 180,
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'class' => self::TEXTAREA,
                    'placeholder' => 'Décrivez l’ambiance, l’exposition, les équipements clés…',
                ],
            ])
            ->add('prixParNuit', IntegerType::class, [
                'label' => 'Prix par nuit (€)',
                'attr' => [
                    'class' => self::INPUT,
                    'min' => 1,
                ],
                'constraints' => [new Positive()],
            ])
            ->add('ville', TextType::class, [
                'label' => 'Ville',
                'attr' => [
                    'class' => self::INPUT,
                    'placeholder' => 'Ex. Bordeaux',
                ],
            ])
            ->add('adresse', TextType::class, [
                'label' => 'Adresse complète',
                'attr' => [
                    'class' => self::INPUT,
                    'placeholder' => 'Numéro, rue, code postal…',
                ],
            ])
            ->add('surface', NumberType::class, [
                'label' => 'Surface (m²)',
                'scale' => 2,
                'attr' => [
                    'class' => self::INPUT,
                    'step' => '0.01',
                ],
                'constraints' => [new Positive()],
            ])
            ->add('caution', IntegerType::class, [
                'label' => 'Caution (€)',
                'attr' => ['class' => self::INPUT, 'min' => 0],
                'constraints' => [new PositiveOrZero()],
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Type de bien',
                'choices' => [
                    'Appartement' => 'Appartement',
                    'Maison' => 'Maison',
                    'Studio' => 'Studio',
                    'Chambre' => 'Chambre',
                    'Loft' => 'Loft',
                    'Duplex' => 'Duplex',
                    'Autre' => 'Autre',
                ],
                'attr' => ['class' => self::SELECT],
            ])
            ->add('caracteristiques', TextareaType::class, [
                'label' => 'Caractéristiques',
                'required' => false,
                'help' => 'Une ligne par élément (Wi-Fi, parking, animaux acceptés…).',
                'attr' => [
                    'class' => self::TEXTAREA,
                    'placeholder' => "Wi-Fi fibre\nBalcon\nParking sécurisé",
                ],
            ])
            ->add('photoUrl', TextType::class, [
                'label' => 'URL de la photo (optionnel)',
                'required' => false,
                'mapped' => false,
                'attr' => [
                    'class' => self::INPUT,
                    'placeholder' => 'https://…',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Property::class,
        ]);
    }
}
