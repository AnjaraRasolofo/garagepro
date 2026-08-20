<?php

namespace App\DataFixtures;

use App\Entity\StockMovement;
use App\Enum\StockMovementType;
use App\Repository\EmployeeRepository;
use App\Repository\PartRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class StockMovementFixtures extends Fixture
{
    public function __construct(
        private PartRepository $partRepository,
        private EmployeeRepository $employeeRepository
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        /*$movements = [

            [
                'type' => StockMovementType::IN,
                'part_id' => 1,
                'quantity' => 10,
                'reason' => 'Réapprovisionnement fournisseur',
                'movementDate' => '2026-05-01',
                'employee_id' => 1,
            ],

            [
                'type' => StockMovementType::OUT,
                'part_id' => 2,
                'quantity' => 2,
                'reason' => 'Réparation véhicule client',
                'movementDate' => '2026-05-02',
                'employee_id' => 1,
            ],

            [
                'type' => StockMovementType::IN,
                'part_id' => 3,
                'quantity' => 5,
                'reason' => 'Entrée stock',
                'movementDate' => '2026-05-03',
                'employee_id' => 2,
            ],

            [
                'type' => StockMovementType::OUT,
                'part_id' => 4,
                'quantity' => 1,
                'reason' => 'Remplacement amortisseur',
                'movementDate' => '2026-05-03',
                'employee_id' => 2,
            ],

            [
                'type' => StockMovementType::IN,
                'part_id' => 5,
                'quantity' => 3,
                'reason' => 'Commande fournisseur',
                'movementDate' => '2026-05-04',
                'employee_id' => 1,
            ],

            [
                'type' => StockMovementType::OUT,
                'part_id' => 10,
                'quantity' => 4,
                'reason' => 'Maintenance moteur',
                'movementDate' => '2026-05-05',
                'employee_id' => 3,
            ],

            [
                'type' => StockMovementType::IN,
                'part_id' => 19,
                'quantity' => 15,
                'reason' => 'Entrée huile moteur',
                'movementDate' => '2026-05-06',
                'employee_id' => 2,
            ],

            [
                'type' => StockMovementType::OUT,
                'part_id' => 7,
                'quantity' => 2,
                'reason' => 'Frein avant véhicule',
                'movementDate' => '2026-05-07',
                'employee_id' => 1,
            ],

            [
                'type' => StockMovementType::OUT,
                'part_id' => 20,
                'quantity' => 1,
                'reason' => 'Entretien climatisation',
                'movementDate' => '2026-05-08',
                'employee_id' => 3,
            ],

            [
                'type' => StockMovementType::IN,
                'part_id' => 15,
                'quantity' => 6,
                'reason' => 'Livraison injecteurs',
                'movementDate' => '2026-05-09',
                'employee_id' => 2,
            ],

        ];

        foreach ($movements as $data) {

            $movement = new StockMovement();

            $part = $this->partRepository
                ->find($data['part_id']);

            $employee = $this->employeeRepository
                ->find($data['employee_id']);

            $movement->setType($data['type']);
            $movement->setPart($part);
            $movement->setQuantity($data['quantity']);
            $movement->setReason($data['reason']);
            $movement->setMovementDate(
                new \DateTime($data['movementDate'])
            );
            $movement->setCreatedAt(new \DateTimeImmutable());
            $movement->setCreatedBy($employee);

            $manager->persist($movement);
        }

        $manager->flush();*/
    }
}
