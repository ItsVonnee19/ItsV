<?php

namespace App\Form;

use App\Entity\Appointment;
use App\Entity\Owner;
use App\Entity\Pet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AppointmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Appointment Date',
            ])
            ->add('type', ChoiceType::class, [
                'label' => 'Appointment Type',
                'choices' => [
                    'Grooming & Spa' => 'Grooming & Spa',
                    'Veterinary Care' => 'Veterinary Care',
                ],
                'placeholder' => 'Select appointment type',
            ])
            ->add('notes', null, [
                'label' => 'Additional Notes',
                'required' => false,
            ])
            ->add('pet', EntityType::class, [
                'class' => Pet::class,
                'choice_label' => 'name',
            ])
            ->add('owner', EntityType::class, [
                'class' => Owner::class,
                'choice_label' => 'name',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Appointment::class,
        ]);
    }
}
