<?php
namespace App\Form;
use App\Entity\PurchaseOrder;
use App\Entity\Supplier;
use App\Repository\SupplierRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
final class PurchaseOrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $o): void
    {
        $b->add('number', null, ['label'=>'N° de commande','constraints'=>[new Assert\NotBlank()]])
          ->add('supplier', EntityType::class, ['class'=>Supplier::class,'choice_label'=>'companyName','label'=>'Fournisseur','placeholder'=>'Sélectionner un fournisseur','query_builder'=>fn(SupplierRepository $r)=>$r->createQueryBuilder('s')->andWhere('s.active = true')->orderBy('s.companyName','ASC')])
          ->add('orderedAt', DateType::class, ['label'=>'Date de commande','widget'=>'single_text'])
          ->add('total', MoneyType::class, ['label'=>'Montant total','currency'=>'MGA','divisor'=>1,'constraints'=>[new Assert\PositiveOrZero()]])
          ->add('status', ChoiceType::class, ['label'=>'Statut','choices'=>['Brouillon'=>'draft','Commandée'=>'ordered','Partiellement reçue'=>'partial','Reçue'=>'received','Annulée'=>'cancelled']])
          ->add('notes', TextareaType::class, ['label'=>'Notes','required'=>false]);
    }
    public function configureOptions(OptionsResolver $r): void { $r->setDefaults(['data_class'=>PurchaseOrder::class]); }
}
