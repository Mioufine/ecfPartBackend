<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            //->add('roles')
            //->add('password')
            ->add('name')
            ->add('firstname')
            ->add('pseudo')
            ->add('phone')
            ->add('city')
            ->add('district')
            ->add('borndate')
            /*->add('createAt', null, [
                'widget' => 'single_text',
            ])*/
            ->add('picture', FileType::class,[
                'label' => 'Photo de profile',
                'mapped' => false, // Important : non mappé à l'entité
                'required' => false,
                'constraints'=> [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/gif',
                        ],
                    ])
                ]
            ])
            //->add('isVerified')
            //->add('credit')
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
            'data_class' => User::class,
        ]);
    }
}
