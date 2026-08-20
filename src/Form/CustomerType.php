<?php

namespace App\Form;

use App\Entity\Customer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class CustomerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'label' => 'Type de client',
                'choices' => ['Particulier' => 'particulier', 'Entreprise' => 'entreprise'],
                'placeholder' => 'Sélectionner un type',
                'constraints' => [new Assert\NotBlank(message: 'Sélectionnez le type de client.')],
            ])
            ->add('firstname', null, [
                'label' => 'Prénom ou raison sociale',
                'attr' => ['placeholder' => 'Ex. Jean ou Garage Horizon', 'autocomplete' => 'given-name'],
                'constraints' => [
                    new Assert\NotBlank(message: 'Le prénom ou la raison sociale est obligatoire.'),
                    new Assert\Length(max: 100),
                ],
            ])
            ->add('lastname', null, [
                'label' => 'Nom',
                'required' => false,
                'attr' => ['placeholder' => 'Ex. Rakoto', 'autocomplete' => 'family-name'],
                'constraints' => [new Assert\Length(max: 100)],
            ])
            ->add('phone', TelType::class, [
                'label' => 'Téléphone',
                'required' => false,
                'attr' => ['placeholder' => 'Ex. 034 00 000 00', 'autocomplete' => 'tel'],
                'constraints' => [new Assert\Length(max: 20)],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse e-mail',
                'required' => false,
                'attr' => ['placeholder' => 'client@exemple.com', 'autocomplete' => 'email'],
                'constraints' => [new Assert\Email(message: 'Saisissez une adresse e-mail valide.'), new Assert\Length(max: 150)],
            ])
            ->add('address', TextareaType::class, [
                'label' => 'Adresse',
                'required' => false,
                'attr' => ['rows' => 3, 'placeholder' => 'Quartier, ville, repère…', 'autocomplete' => 'street-address'],
                'constraints' => [new Assert\Length(max: 255)],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Customer::class]);
    }
}