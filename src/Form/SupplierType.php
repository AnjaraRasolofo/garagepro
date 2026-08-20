<?php
namespace App\Form;
use App\Entity\Supplier;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
final class SupplierType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $o): void
    {
        $b->add('companyName', null, ['label'=>'Raison sociale','constraints'=>[new Assert\NotBlank()]])
          ->add('contactName', null, ['label'=>'Personne de contact','required'=>false])->add('phone', null, ['label'=>'Téléphone','required'=>false])
          ->add('email', null, ['required'=>false,'constraints'=>[new Assert\Email()]])->add('address', null, ['label'=>'Adresse','required'=>false])
          ->add('taxNumber', null, ['label'=>'NIF','required'=>false])->add('statNumber', null, ['label'=>'STAT','required'=>false]);
    }
    public function configureOptions(OptionsResolver $r): void { $r->setDefaults(['data_class'=>Supplier::class]); }
}
