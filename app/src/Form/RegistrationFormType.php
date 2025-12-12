<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;


class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name',null,[
                'label' => 'Nom'
            ])
            ->add('firstname',null,[
                'label' => 'Prénom'
            ])
            ->add('pseudo',null,[
                'label' => 'Pseudo'
            ])
            ->add('email',EmailType::class,[
                'label' => 'E-mail',
                'constraints' => [
                    new NotBlank([
                        'message' => 'L\'adresse email est obligatoire'
                    ]),
                    new Email([
                        'message' => 'L\'adresse email n\'est pas valide'
                ])]
            ])
            ->add('phone',null,[
                'label' => 'N° téléphone'
            ])
            ->add('city',null,[
                'label' => 'Ville'
            ])
            ->add('district',null, [
                'label' => 'Rue'
            ])
            ->add('borndate',null,[
                'label' => 'Dat de naissance'
            ])
            //->add('createAt')
            ->add('picture', FileType::class,[
                'label' => 'Photo de profile',
                'mapped' => false, // Important : non mappé à l'entité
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

            ->add('agreeTerms', CheckboxType::class, [
                'mapped' => false,
                'constraints' => [
                    new IsTrue([
                        'message' => 'Pour valider votre inscription, vous devez valider les thermes utilisation de la plateforme.',
                    ]),
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Mot de passe',
                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
                'attr' => [
                    'autocomplete' => 'new-password',
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Entrez un mot de passe',
                    ]),
                    new Length([
                        'min' => 8,
                        'minMessage' => 'Votre mot de passe doit comporter au minimum {{ limit }} caractères',
                        // max length allowed by Symfony for security reasons
                        'max' => 4096,
                    ])
                ],
                'label' => 'Mot de passe'
                
            ])
            ->add('save', SubmitType::class, [
                'label' => 'S\'inscrire',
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
