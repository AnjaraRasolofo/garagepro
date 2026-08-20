<?php

namespace App\DataFixtures;

use App\Entity\Repair;
use App\Entity\RepairLine;
use App\Entity\RepairLineEmployee;
use App\Entity\RepairLinePart;
use App\Enum\RepairStatus;
use App\Repository\EmployeeRepository;
use App\Repository\PartRepository;
use App\Repository\VehicleRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class RepairFixtures extends Fixture
{
    public function __construct(
        private VehicleRepository $vehicleRepository,
        private EmployeeRepository $employeeRepository,
        private PartRepository $partRepository,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $repairsData = [

            [
                'reference' => 'REP-2026-001',
                'vehicle_id' => 1,
                'status' => RepairStatus::COMPLETED,
                'date' => '2026-05-01',
                'notes' => 'Vidange complète + remplacement filtre huile',
                'lines' => [
                    [
                        'label' => 'Vidange moteur',
                        'labor_cost' => 50000,
                        'employees' => [1],
                        'parts' => [
                            ['part_id' => 1, 'quantity' => 1],
                            ['part_id' => 20, 'quantity' => 1],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-002',
                'vehicle_id' => 2,
                'status' => RepairStatus::IN_PROGRESS,
                'date' => '2026-05-02',
                'notes' => 'Problème frein avant',
                'lines' => [
                    [
                        'label' => 'Freinage avant',
                        'labor_cost' => 80000,
                        'employees' => [2],
                        'parts' => [
                            ['part_id' => 2, 'quantity' => 1],
                            ['part_id' => 7, 'quantity' => 2],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-003',
                'vehicle_id' => 3,
                'status' => RepairStatus::WAITING_PARTS,
                'date' => '2026-05-03',
                'notes' => 'Injecteur diesel indisponible',
                'lines' => [
                    [
                        'label' => 'Injection diesel',
                        'labor_cost' => 120000,
                        'employees' => [1, 3],
                        'parts' => [
                            ['part_id' => 15, 'quantity' => 2],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-004',
                'vehicle_id' => 4,
                'status' => RepairStatus::DELIVERED,
                'date' => '2026-05-04',
                'notes' => 'Entretien général terminé',
                'lines' => [
                    [
                        'label' => 'Entretien périodique',
                        'labor_cost' => 60000,
                        'employees' => [2],
                        'parts' => [
                            ['part_id' => 8, 'quantity' => 1],
                            ['part_id' => 21, 'quantity' => 1],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-005',
                'vehicle_id' => 5,
                'status' => RepairStatus::PAUSED,
                'date' => '2026-05-05',
                'notes' => 'Attente validation client',
                'lines' => [
                    [
                        'label' => 'Suspension arrière',
                        'labor_cost' => 90000,
                        'employees' => [3],
                        'parts' => [
                            ['part_id' => 4, 'quantity' => 2],
                            ['part_id' => 19, 'quantity' => 2],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-006',
                'vehicle_id' => 6,
                'status' => RepairStatus::CANCELLED,
                'date' => '2026-05-06',
                'notes' => 'Réparation annulée par le client',
                'lines' => [
                    [
                        'label' => 'Diagnostic moteur',
                        'labor_cost' => 30000,
                        'employees' => [1],
                        'parts' => []
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-007',
                'vehicle_id' => 7,
                'status' => RepairStatus::DRAFT,
                'date' => '2026-05-07',
                'notes' => 'Devis en attente',
                'lines' => [
                    [
                        'label' => 'Contrôle climatisation',
                        'labor_cost' => 25000,
                        'employees' => [2],
                        'parts' => [
                            ['part_id' => 9, 'quantity' => 1],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-008',
                'vehicle_id' => 8,
                'status' => RepairStatus::COMPLETED,
                'date' => '2026-05-08',
                'notes' => 'Remplacement alternateur',
                'lines' => [
                    [
                        'label' => 'Circuit électrique',
                        'labor_cost' => 100000,
                        'employees' => [3],
                        'parts' => [
                            ['part_id' => 6, 'quantity' => 1],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-009',
                'vehicle_id' => 9,
                'status' => RepairStatus::IN_PROGRESS,
                'date' => '2026-05-09',
                'notes' => 'Problème refroidissement',
                'lines' => [
                    [
                        'label' => 'Circuit refroidissement',
                        'labor_cost' => 85000,
                        'employees' => [1, 2],
                        'parts' => [
                            ['part_id' => 5, 'quantity' => 1],
                            ['part_id' => 13, 'quantity' => 1],
                        ]
                    ]
                ]
            ],

            [
                'reference' => 'REP-2026-010',
                'vehicle_id' => 10,
                'status' => RepairStatus::DELIVERED,
                'date' => '2026-05-10',
                'notes' => 'Embrayage remplacé',
                'lines' => [
                    [
                        'label' => 'Transmission',
                        'labor_cost' => 150000,
                        'employees' => [2, 3],
                        'parts' => [
                            ['part_id' => 23, 'quantity' => 1],
                            ['part_id' => 24, 'quantity' => 1],
                        ]
                    ]
                ]
            ],

        ];

        foreach ($repairsData as $repairData) {

            $repair = new Repair();

            $vehicle = $this->vehicleRepository
                ->find($repairData['vehicle_id']);

            $repair->setReference($repairData['reference']);
            $repair->setVehicle($vehicle);
            $repair->setStatus($repairData['status']);
            $repair->setDate(new \DateTime($repairData['date']));
            $repair->setCreatedAt(new \DateTimeImmutable());
            $repair->setUpdatedAt(new \DateTimeImmutable());
            $repair->setDiscount('0');
            $repair->setTax('0');
            $repair->setSubtotal('0');
            $repair->setTotal('0');
            $repair->setNotes($repairData['notes']);

            $subtotal = 0;

            foreach ($repairData['lines'] as $lineData) {

                $repairLine = new RepairLine();

                $repairLine->setRepair($repair);

                // adapte selon ton entité
                $repairLine->setTitle($lineData['label']);
                $repairLine->setLaborCost($lineData['labor_cost']);

                $lineTotal = $lineData['labor_cost'];

                foreach ($lineData['parts'] as $partData) {

                    $part = $this->partRepository
                        ->find($partData['part_id']);

                    if (!$part) {
                        continue;
                    }

                    $repairLinePart = new RepairLinePart();

                    $repairLinePart->setRepairLine($repairLine);
                    $repairLinePart->setPart($part);
                    $repairLinePart->setQuantity($partData['quantity']);
                    $repairLinePart->setPrice($part->getPrice());

                    $lineTotal += (
                        $part->getPrice() * $partData['quantity']
                    );

                    $manager->persist($repairLinePart);
                }

                foreach ($lineData['employees'] as $employeeId) {

                    $employee = $this->employeeRepository
                        ->find($employeeId);

                    if (!$employee) {
                        continue;
                    }

                    $repairLineEmployee = new RepairLineEmployee();

                    $repairLineEmployee->setRepairLine($repairLine);
                    $repairLineEmployee->setEmployee($employee);

                    $manager->persist($repairLineEmployee);
                }

                // adapte selon ton entity
                $repairLine->setTotal(0);

                $subtotal += $lineTotal;

                $manager->persist($repairLine);
            }

            $tax = $subtotal * 0.2;

            $repair->setSubtotal((string)$subtotal);
            $repair->setTax((string)$tax);
            $repair->setTotal((string)($subtotal + $tax));

            $manager->persist($repair);
        }

        $manager->flush();
    }
}