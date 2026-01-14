<?php

namespace App\Form;

use App\Entity\Student;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * StudentType Form
 * 
 * Form for creating and editing students.
 * Includes validation constraints for data quality.
 */
class StudentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // CNE - Code National de l'Étudiant
            ->add('cne', TextType::class, [
                'label' => 'CNE (Code National)',
                'attr' => [
                    'placeholder' => 'Ex: R123456789',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le CNE est obligatoire'),
                    new Assert\Length(
                        min: 5,
                        max: 50,
                        minMessage: 'Le CNE doit contenir au moins {{ limit }} caractères',
                        maxMessage: 'Le CNE ne peut pas dépasser {{ limit }} caractères'
                    )
                ]
            ])
            
            // First Name
            ->add('firstName', TextType::class, [
                'label' => 'Prénom',
                'attr' => [
                    'placeholder' => 'Ex: Ahmed',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le prénom est obligatoire'),
                    new Assert\Length(
                        min: 2,
                        max: 100,
                        minMessage: 'Le prénom doit contenir au moins {{ limit }} caractères',
                        maxMessage: 'Le prénom ne peut pas dépasser {{ limit }} caractères'
                    )
                ]
            ])
            
            // Last Name
            ->add('lastName', TextType::class, [
                'label' => 'Nom',
                'attr' => [
                    'placeholder' => 'Ex: Alami',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le nom est obligatoire'),
                    new Assert\Length(
                        min: 2,
                        max: 100,
                        minMessage: 'Le nom doit contenir au moins {{ limit }} caractères',
                        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères'
                    )
                ]
            ])
            
            // Class Name
            ->add('className', TextType::class, [
                'label' => 'Classe',
                'attr' => [
                    'placeholder' => 'Ex: 3ème A',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'La classe est obligatoire'),
                    new Assert\Length(
                        min: 2,
                        max: 50,
                        minMessage: 'La classe doit contenir au moins {{ limit }} caractères',
                        maxMessage: 'La classe ne peut pas dépasser {{ limit }} caractères'
                    )
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Student::class,
        ]);
    }
}
