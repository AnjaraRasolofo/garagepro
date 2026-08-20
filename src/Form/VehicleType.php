<?php

namespace App\Form;

use App\Entity\Customer;
use App\Entity\Vehicle;
use App\Repository\CustomerRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

final class VehicleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $currentYear = (int) date('Y');
        $builder
            ->add('customer', EntityType::class, [
                'class' => Customer::class, 'label' => 'Propriétaire',
                'placeholder' => 'Sélectionner un client',
                'choice_label' => static fn (Customer $c): string => trim($c->getFirstname().' '.$c->getLastname()).($c->getPhone() ? ' — '.$c->getPhone() : ''),
                'query_builder' => static fn (CustomerRepository $r) => $r->createQueryBuilder('c')->andWhere('c.archivedAt IS NULL')->orderBy('c.firstname', 'ASC')->addOrderBy('c.lastname', 'ASC'),
                'constraints' => [new Assert\NotBlank(message: 'Sélectionnez le propriétaire.')],
            ])
            ->add('number', null, ['label' => 'Immatriculation', 'attr' => ['placeholder' => 'Ex. 1234 TAA', 'class' => 'text-uppercase'], 'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 50)]])
            ->add('status', ChoiceType::class, ['label' => 'Statut', 'choices' => ['Actif' => 'active', 'En réparation' => 'in_repair', 'Inactif' => 'inactive']])
            ->add('brand', null, ['label' => 'Marque', 'attr' => ['placeholder' => 'Ex. Toyota'], 'constraints' => [new Assert\NotBlank(), new Assert\Length(min: 2, max: 100)]])
            ->add('model', null, ['label' => 'Modèle', 'attr' => ['placeholder' => 'Ex. Hilux'], 'constraints' => [new Assert\NotBlank(), new Assert\Length(max: 100)]])
            ->add('year', IntegerType::class, ['label' => 'Année', 'attr' => ['min' => 1900, 'max' => $currentYear + 1, 'placeholder' => (string) $currentYear], 'constraints' => [new Assert\NotBlank(), new Assert\Range(min: 1900, max: $currentYear + 1)]])
            ->add('color', null, ['label' => 'Couleur', 'required' => false, 'attr' => ['placeholder' => 'Ex. Gris métallisé']])
            ->add('fuelType', ChoiceType::class, ['label' => 'Carburant', 'required' => false, 'placeholder' => 'Non renseigné', 'choices' => ['Essence' => 'essence', 'Diesel' => 'diesel', 'Hybride' => 'hybride', 'Électrique' => 'electrique', 'GPL' => 'gpl']])
            ->add('mileage', IntegerType::class, ['label' => 'Kilométrage', 'required' => false, 'attr' => ['min' => 0, 'placeholder' => 'Ex. 85000'], 'constraints' => [new Assert\PositiveOrZero()]])
            ->add('vin', null, ['label' => 'Numéro VIN / châssis', 'required' => false, 'attr' => ['placeholder' => 'Numéro de châssis', 'class' => 'text-uppercase']])
            ->add('engineNumber', null, ['label' => 'Numéro moteur', 'required' => false, 'attr' => ['placeholder' => 'Numéro gravé sur le moteur']])
            ->add('insuranceExpiryDate', DateType::class, ['label' => "Échéance d'assurance", 'required' => false, 'widget' => 'single_text'])
            ->add('lastServiceDate', DateType::class, ['label' => 'Dernier entretien', 'required' => false, 'widget' => 'single_text']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Vehicle::class]);
    }
}
