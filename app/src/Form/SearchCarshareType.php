<?php

namespace App\Form;

use App\Entity\Place;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class SearchCarshareType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('departureCity', EntityType::class, [
                'class' => Place::class,
                'choice_label' => 'city',
                'label' => 'Partir de ',
                'placeholder' => 'Choisir une ville',
                'required' => true
            ])
            ->add('arrivalCity', EntityType::class, [
                'class' => Place::class,
                'choice_label' => 'city',
                'label' => 'Arriver à ',
                'placeholder' => 'Choisir une ville',
                'required' => true
            ])
            ->add('date', DateType::class, [
                'label' => 'le ',
                'widget' => 'single_text',
                'required' => false,
                'html5' => true
            ])
            ->add('search', SubmitType::class, [
                'label' => 'Rechercher',
                'attr' => ['class' => 'btnTravels']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'method' => 'GET',
            'csrf_protection' => false
        ]);
    }
}