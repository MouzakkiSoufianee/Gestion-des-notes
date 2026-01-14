<?php

namespace App\Form;

use App\Entity\Grade;
use App\Entity\Student;
use App\Entity\Subject;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * GradeType Form
 * 
 * Form for creating and editing grades.
 * Links a student with a subject and a grade value (0-20).
 */
class GradeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Student Selection
            ->add('student', EntityType::class, [
                'class' => Student::class,
                'choice_label' => function(Student $student) {
                    return $student->getFullName() . ' (' . $student->getClassName() . ')';
                },
                'label' => 'Étudiant',
                'placeholder' => '-- Sélectionner un étudiant --',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Veuillez sélectionner un étudiant')
                ]
            ])
            
            // Subject Selection
            ->add('subject', EntityType::class, [
                'class' => Subject::class,
                'choice_label' => function(Subject $subject) {
                    return $subject->getName() . ' (Coef: ' . $subject->getCoefficient() . ')';
                },
                'label' => 'Matière',
                'placeholder' => '-- Sélectionner une matière --',
                'attr' => [
                    'class' => 'form-control'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'Veuillez sélectionner une matière')
                ]
            ])
            
            // Grade Value (0-20)
            ->add('value', NumberType::class, [
                'label' => 'Note (sur 20)',
                'attr' => [
                    'placeholder' => 'Ex: 15.5',
                    'class' => 'form-control',
                    'step' => '0.01',
                    'min' => '0',
                    'max' => '20'
                ],
                'constraints' => [
                    new Assert\NotBlank(message: 'La note est obligatoire'),
                    new Assert\Range(
                        min: 0,
                        max: 20,
                        notInRangeMessage: 'La note doit être entre {{ min }} et {{ max }}'
                    )
                ],
                'help' => 'Entrez une note entre 0 et 20 (décimales acceptées)'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Grade::class,
        ]);
    }
}
