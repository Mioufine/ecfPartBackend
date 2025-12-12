<?php

namespace App\Form;

use App\Entity\Car;
use App\Entity\User;
use App\Entity\Brand;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class CarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('model')
            ->add('energy',ChoiceType::class,[
                'placeholder'=>'Énergie/Carburant',
                'choices'=>[
                    'Essence'=> 'essence',
                    'Diesel'=>'diesel',
                    'Hybrid'=>'hybrid',
                    'Électric'=> 'electric'
                     
                ]
            ])
            ->add('registration')
            ->add('firstRegistration')
            ->add('color')
            ->add('animals')
            ->add('smocker')
            ->add('modelBrand', EntityType::class, [
                'class' => Brand::class,
                'choice_label' => 'brand',
            ])
            /*->add('user', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id',
            ])*/
           ->add('save', SubmitType::class, [
                'label' => 'Enregister',
                'attr' => [
                    'class' => 'btnSbumit'
                ] 
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Car::class,
        ]);
    }
}
