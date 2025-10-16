<?php

namespace App\Form;

use App\Entity\Booking;
use App\Entity\Owner;
use App\Entity\Pet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Booking Date',
            ])
            ->add('time', TimeType::class, [
                'widget' => 'single_text',
                'label' => 'Time',
                'input' => 'datetime', // ensures proper DateTime format
            ])
            ->add('service', ChoiceType::class, [
                'label' => 'Service Type',
                'choices' => [
                    'Pet Daycare' => 'Pet Daycare',
                    'Boarding' => 'Boarding',
                    'Training' => 'Training',
                ],
                'placeholder' => 'Select a service',
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'Pending' => 'Pending',
                    'Confirmed' => 'Confirmed',
                    'Cancelled' => 'Cancelled',
                ],
                'placeholder' => 'Select status',
            ])
            ->add('pet', EntityType::class, [
                'class' => Pet::class,
                'choice_label' => 'name', // show pet name instead of ID
            ])
            ->add('owner', EntityType::class, [
                'class' => Owner::class,
                'choice_label' => 'name', // show owner name instead of ID
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Booking::class,
        ]);
    }
}
