<?php
namespace App\Form;
use App\Entity\Department;
use App\Entity\Employee;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
final class EmployeeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b->add('firstname', null, ['label'=>'Prénom','constraints'=>[new Assert\NotBlank()]])
          ->add('lastname', null, ['label'=>'Nom','required'=>false])->add('number', null, ['label'=>'Matricule','required'=>false,'attr'=>['placeholder'=>'Ex. EMP-001']])
          ->add('birthDate', DateType::class, ['label'=>'Date de naissance','widget'=>'single_text','required'=>false])
          ->add('email', null, ['required'=>false,'constraints'=>[new Assert\Email()]])->add('phone', null, ['label'=>'Téléphone','required'=>false])
          ->add('address', null, ['label'=>'Adresse','required'=>false])->add('jobFunction', null, ['label'=>'Fonction','required'=>false])
          ->add('department', EntityType::class, ['class'=>Department::class,'choice_label'=>'name','label'=>'Département','required'=>false,'placeholder'=>'Sans département'])
          ->add('hiringDate', DateType::class, ['label'=>"Date d'embauche",'widget'=>'single_text','required'=>false])
          ->add('salary', MoneyType::class, ['label'=>'Salaire','currency'=>'MGA','divisor'=>1,'required'=>false,'constraints'=>[new Assert\PositiveOrZero()]])
          ->add('status', ChoiceType::class, ['label'=>'Statut','choices'=>['Actif'=>'active','En congé'=>'congé','Suspendu'=>'suspendu','Inactif'=>'inactive']]);
    }
    public function configureOptions(OptionsResolver $r): void { $r->setDefaults(['data_class'=>Employee::class]); }
}
