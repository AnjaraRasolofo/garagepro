<?php

namespace App\Controller\Api;

use App\Entity\Repair;
use App\Entity\Appointment;
use App\Entity\RepairLine;
use App\Entity\RepairLineEmployee;
use App\Entity\RepairLinePart;
use App\Enum\RepairStatus;
use App\Repository\VehicleRepository;
use App\Repository\EmployeeRepository;
use App\Repository\PartRepository;
use App\Repository\RepairRepository;
use App\Repository\WorkTaskTemplateRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/repairs')]
final class ApiRepairController extends AbstractController
{

    #[Route('', methods: ['GET'])]
    public function index(Request $request, RepairRepository $repo): JsonResponse
    {
        $page = max(1, (int) $request->query->get('page', 1));
        $limit = max(1, (int) $request->query->get('limit', 10));
        $search = $request->query->get('search', '');

        $result = $repo->findPaginatedWithSearch($page, $limit, $search);

        $reparations = $result['data'];
        $total = $result['total'];

        $data = array_map(function ($r) {
            return [
                'id' => $r->getId(),
                'date' => $r->getDate()?->format('Y-m-d'),
                'status' => $r->getStatus()?->value,

                // Relation véhicule
                'vehicle' => $r->getVehicle() ? [
                    'id' => $r->getVehicle()->getId(),
                    'number' => $r->getVehicle()->getNumber(), // ou immatriculation
                ] : null,

                // Relation client (via véhicule )
                'customer' => $r->getVehicle() && $r->getVehicle()->getCustomer() ? [
                    'id' => $r->getVehicle()->getCustomer()->getId(),
                    'name' => $r->getVehicle()->getCustomer()->getFirstname() . "" . $r->getVehicle()->getCustomer()->getLastname(),
                ] : null,
            ];
        }, $reparations);

        return $this->json([
            'data' => $data,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
    }

    #[Route('/stats', methods: ['GET'])]
    public function repairStats(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $filter = $request->query->get('filter', 'day');

        $qb = $em->createQueryBuilder()
            ->select('COUNT(DISTINCT r.vehicle) as total')
            ->from(Repair::class, 'r');

        $now = new \DateTime();

        if ($filter === 'day') {
            $qb->where('DATE(r.date) = :today')
            ->setParameter('today', $now->format('Y-m-d'));
        }

        if ($filter === 'week') {
            $start = (clone $now)->modify('monday this week')->setTime(0,0,0);
            $end = (clone $start)->modify('+6 days')->setTime(23,59,59);

            $qb->where('r.date BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end);
        }

        if ($filter === 'month') {
            $qb->where('MONTH(r.date) = :month')
            ->andWhere('YEAR(r.date) = :year')
            ->setParameter('month', $now->format('m'))
            ->setParameter('year', $now->format('Y'));
        }

        $result = $qb->getQuery()->getSingleScalarResult();

        return $this->json([
            'total' => (int)$result
        ]);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(int $id, RepairRepository $repo): JsonResponse
    {
        $repair = $repo->find($id);

        if (!$repair) {
            return $this->json(['message' => 'Réparation introuvable'], 404);
        }

        $vehicle = $repair->getVehicle();
        $customer = $vehicle?->getCustomer();

        $data = [
            'id' => $repair->getId(),
            'vehicle_id' => $vehicle?->getId(),

            'vehicle' => $vehicle ? [
                'id' => $vehicle->getId(),
                'number' => $vehicle->getNumber(),
                'model' => $vehicle->getModel()
            ] : null,

            'client' => $customer 
                ? $customer->getFirstname() . ' ' . $customer->getLastname()
                : '',

            'date' => $repair->getDate()?->format('Y-m-d'),
            'status' => $repair->getStatus()?->value,

            // LINES (travaux)
            'lines' => array_map(function ($line) {
                $employee = $line->getEmployees()->first();

                return [
                    'template_id' => $line->getWorkTask()?->getId(),
                    'custom_title' => $line->getCustomTitle(),
                    'labor_cost' => $line->getLaborCost(),
                    'technician' => $employee?->getRole(),
                    'hours' => $employee?->getHours(),
                    'employee_id' => $employee?->getEmployee()?->getId()
                ];
            }, $repair->getRepairLines()->toArray()),

            // PARTS 
            'parts' => array_merge(...array_map(function ($line) {
                return array_map(function ($p) {
                    return [
                        'part_id' => $p->getPart()?->getId(),
                        'name' => $p->getPart()?->getName(),
                        'quantity' => $p->getQuantity(),
                        'price' => $p->getPrice()
                    ];
                }, $line->getParts()->toArray());
            }, $repair->getRepairLines()->toArray()))
        ];

        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        VehicleRepository $vehicleRepo,
        EmployeeRepository $employeeRepo,
        PartRepository $partRepo,
        WorkTaskTemplateRepository $templateRepo
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        if ($data === null) {
            return $this->json([
                'message' => 'Invalid JSON',
                'error' => json_last_error_msg()
            ], 400);
        }    

        if (!isset($data['vehicle_id'], $data['lines'])) {
            return $this->json(['message' => 'Invalid data'], 400);
        }

        $vehicle = $vehicleRepo->find($data['vehicle_id']);
        if (!$vehicle) {
            return $this->json(['message' => 'Vehicle not found'], 404);
        }

        $repair = new Repair();
        $repair->setVehicle($vehicle);
        $repair->setReference((string) ($data['reference'] ?? ('REP-'.date('YmdHis'))));
        if (!empty($data['appointment_id'])) {
            $appointment = $em->find(Appointment::class, (int) $data['appointment_id']);
            if (!$appointment) return $this->json(['message' => 'Rendez-vous introuvable'], 404);
            if ($appointment->getVehicle()->getId() !== $vehicle->getId()) return $this->json(['message' => 'Le rendez-vous ne concerne pas ce véhicule'], 422);
            if ($appointment->getRepair()) return $this->json(['message' => 'Ce rendez-vous possède déjà un ordre de réparation'], 409);
            $repair->setAppointment($appointment);
            $appointment->setRepair($repair)->setStatus(\App\Enum\AppointmentStatus::IN_PROGRESS);
        }
        try {
            $repair->setStatus(RepairStatus::from((string) ($data['status'] ?? RepairStatus::DRAFT->value)));
        } catch (\ValueError) {
            return $this->json(['message' => 'Statut de réparation invalide'], 422);
        }
        $repair->setDate(
            isset($data['date'])
                ? new \DateTime($data['date'])
                : new \DateTime()
        );

        try {
            $em->beginTransaction();

            // Lignes
            foreach ($data['lines'] as $lineData) {

                $line = new RepairLine();

                $template = null;

                if (!empty($lineData['template_id'])) {
                    $template = $templateRepo->find($lineData['template_id']);
                }

                // toujours stocker le désignation de travaux personnalisés
                $customTitle = trim($lineData['work_task'] ?? '');

                if ($customTitle === '') {
                    throw new \Exception("Le travaux est obligatoire est obligatoire");
                }

                $line->setCustomTitle($customTitle);

                // template optionnel
                $line->setWorkTask($template);

                $line->setLaborCost($lineData['labor_cost'] ?? 0);

                // EMPLOYEES
                foreach ($lineData['employees'] ?? [] as $empData) {

                    $employee = $employeeRepo->find($empData['employee_id']);
                    if (!$employee) continue; 

                    $rle = new RepairLineEmployee();
                    $rle->setEmployee($employee);
                    $rle->setRole($empData['role'] ?? null);
                    $rle->setHours($empData['hours'] ?? null);
                    $rle->setCost($empData['cost'] ?? 0);

                    $line->addEmployee($rle); //
                    $em->persist($rle);
                }

                // PARTS
                foreach ($lineData['parts'] ?? [] as $partData) {

                    $part = $partRepo->find($partData['part_id']);
                    if (!$part) continue;


                    $quantity = $partData['quantity'] ?? 0;
                    $price = $partData['price'] ?? 0;
                    $title = $partData['title'] ?? null;

                    $rlp = new RepairLinePart();
                    $rlp->setPart($part);
                    $rlp->setQuantity($quantity);
                    $rlp->setPrice($price);
                    $rlp->setTotal($quantity * $price);

                    // si tu utilises title quelque part
                    // $rlp->setTitle($title); (si champ existe)

                    $line->addPart($rlp);
                }

                $lineTotal = $line->getLaborCost();

                foreach ($line->getParts() as $p) {
                    $lineTotal += $p->getTotal();
                }

                $line->setTotal($lineTotal);

                  $repair->addRepairLine($line);
                  $em->persist($line);
            }

            // Calcul total réparation
            $repair->calculateTotal();

            $em->persist($repair);
            $em->flush();
            $em->commit();

            return $this->json([
                'id' => $repair->getId(),
                'total' => $repair->getTotal(),
                'message' => 'Repair created successfully'
            ], 201);

        } catch (\Exception $e) {
            $em->rollback();

            return $this->json([
                'message' => 'Error creating repair',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['PUT', 'PATCH'])]
    public function update(Repair $repair, Request $request, EntityManagerInterface $em, VehicleRepository $vehicles): JsonResponse
    {
        try { $data = $request->toArray(); } catch (\Throwable) { return $this->json(['error' => 'JSON invalide.'], 400); }
        if (array_key_exists('vehicle_id', $data)) {
            $vehicle = $vehicles->find((int)$data['vehicle_id']);
            if (!$vehicle) return $this->json(['error' => 'Véhicule introuvable.'], 404);
            $repair->setVehicle($vehicle);
        }
        try {
            if (array_key_exists('date', $data)) $repair->setDate(new \DateTime((string)$data['date']));
            if (array_key_exists('status', $data)) $repair->setStatus(RepairStatus::from((string)$data['status']));
        } catch (\Throwable) { return $this->json(['error' => 'Date ou statut invalide.'], 422); }
        if (array_key_exists('reference', $data) && trim((string)$data['reference']) !== '') $repair->setReference(trim((string)$data['reference']));
        if (array_key_exists('notes', $data)) $repair->setNotes($data['notes'] !== null ? trim((string)$data['notes']) : null);
        $repair->setUpdatedAt(new \DateTimeImmutable()); $em->flush();
        return $this->json(['id' => $repair->getId(), 'reference' => $repair->getReference(), 'status' => $repair->getStatus()?->value, 'total' => $repair->getTotal()]);
    }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['DELETE'])]
    public function cancel(Repair $repair, EntityManagerInterface $em): JsonResponse
    {
        if ($repair->getInvoice()) return $this->json(['error' => 'Une réparation facturée ne peut pas être supprimée.'], 409);
        $repair->setStatus(RepairStatus::CANCELLED)->setUpdatedAt(new \DateTimeImmutable()); $em->flush();
        return $this->json(['id' => $repair->getId(), 'status' => $repair->getStatus()?->value]);
    }
}
