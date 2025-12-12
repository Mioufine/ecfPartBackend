<?php

namespace App\Form;

use App\Entity\Place;
use App\Entity\Carshare;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class CarshareType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('departureDate')
            ->add('arrivalDate')
            ->add('departureTime')
            ->add('arrivalTime')
            ->add('seat')
            ->add('price')
            ->add('departureCity', EntityType::class, [
                'class' => Place::class,
                'placeholder'=>'Ville de départ',
                'choice_label' => 'city',
            ])
            ->add('arrivalCity', EntityType::class, [
                'class' => Place::class,
                'placeholder'=>'Ville d\'arrivée',
                'choice_label' => 'city',
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Sauvegarder',
                'attr' => [
                    'class' => 'btnSbumit'
                ] 
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Carshare::class,
        ]);
    }
}
