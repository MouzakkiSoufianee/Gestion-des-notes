<?php

namespace App\Form;

use App\Entity\Subject;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * SubjectType Form
 * 
 * Form for creating and editing subjects.
 * Includes validation for name and coefficient.
 */
class SubjectType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Subject Name
            ->add('name', TextType::class, [
                'label' => 'Nom de la matière',
                'attr' => [
                    'placeholder' => 'Ex: Mathématiques',
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le nom de la matière est obligatoire'),
                    new Assert\Length(
                        min: 2,
                        max: 100,
                        minMessage: 'Le nom doit contenir au moins {{ limit }} caractères',
                        maxMessage: 'Le nom ne peut pas dépasser {{ limit }} caractères'
                    )
                ]
            ])
            
            // Coefficient
            ->add('coefficient', IntegerType::class, [
                'label' => 'Coefficient',
                'attr' => [
                    'placeholder' => 'Ex: 3',
                    'class' => 'form-control',
                    'min' => 1,
                    'max' => 10
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le coefficient est obligatoire'),
                    new Assert\Positive(message: 'Le coefficient doit être supérieur à 0'),
                    new Assert\Range(
                        min: 1,
                        max: 10,
                        notInRangeMessage: 'Le coefficient doit être entre {{ min }} et {{ max }}'
                    )
                ],
                'help' => 'Le coefficient est utilisé pour calculer la moyenne pondérée (entre 1 et 10)'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Subject::class,
        ]);
    }
}
