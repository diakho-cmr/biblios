<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Intl\Countries;
use Symfony\Component\Validator\Constraints\IsTrue;

class AuthorType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom'
            ])
            ->add('dateOfBirth', DateType::class, [
                'label' => 'Date de naissance',
                'input' => 'datetime_immutable',
                'widget' => 'single_text',
            ])
            ->add('dateOfDeath', DateType::class, [
                'label' => 'Date de décès',
                'input' => 'datetime_immutable',
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('nationality', ChoiceType::class, [
                'label' => 'Nationalité',
                'choices' => array_flip(Countries::getNames()),
                'placeholder' => 'Sélectionnez votre nationalité',
                'required' => false,
                'attr' => [
                    'class' => 'form-select',
                ],
            ])
            ->add('books', EntityType::class, [
                'label' => 'Livres',
                'class' => Book::class,
                'choice_label' => 'title',
                'multiple' => true,
                'required' => false,
            ])
            ->add('certification', checkboxType::class, [
                'label' => "Je certifie l'exactitude des informations fournies.",
                'mapped' => false,
                'constraints' => [
                    new IsTrue(message: "Vous devez cocher la case pour ajouter un auteur."),
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Author::class,
        ]);
    }
}
