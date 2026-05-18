<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Booking;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire client : sélection d’une période pour une réservation.
 */
class BookingFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $fieldAttr = [
            'class' => 'input input-bordered w-full rounded-xl border-slate-200 bg-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-default',
        ];

        $builder
            ->add('dateDebut', DateType::class, [
                'label' => 'Date d’arrivée',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'attr' => $fieldAttr,
            ])
            ->add('dateFin', DateType::class, [
                'label' => 'Date de départ',
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'help' => 'La dernière nuitée incluse dans la réservation est cette date.',
                'attr' => $fieldAttr,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Booking::class,
        ]);
    }
}
