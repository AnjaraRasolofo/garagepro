<?php

namespace App\Controller\App;

use App\Entity\Appointment;
use App\Entity\Repair;
use App\Entity\RepairLine;
use App\Entity\RepairLinePart;
use App\Entity\Part;
use App\Entity\Vehicle;
use App\Entity\WorkTaskTemplate;
use App\Enum\AppointmentStatus;
use App\Enum\RepairStatus;
use App\Repository\RepairRepository;
use App\Repository\VehicleRepository;
use App\Repository\AppointmentRepository;
use App\Service\ReportingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app/repairs')]
final class AppRepairController extends AbstractController
{
    #[Route('', name: 'app_repairs', methods: ['GET'])]
    public function index(Request $request, RepairRepository $repository): Response
    {
        $search = trim($request->query->getString('search')); $status = $request->query->getString('status');
        $qb = $repository->createQueryBuilder('r')->addSelect('v', 'c', 'a')->join('r.vehicle', 'v')->join('v.customer', 'c')->leftJoin('r.appointment', 'a');
        if ($search !== '') $qb->andWhere('LOWER(CONCAT(r.reference, \' \', v.number, \' \', v.brand, \' \', v.model, \' \', c.firstname, \' \', COALESCE(c.lastname, \'\'))) LIKE :q')->setParameter('q', '%'.mb_strtolower($search).'%');
        if ($status !== '') $qb->andWhere('r.status = :status')->setParameter('status', $status);
        $repairs = $qb->orderBy('r.date', 'DESC')->addOrderBy('r.id', 'DESC')->getQuery()->getResult();
        return $this->render('repair/index.html.twig', ['repairs' => $repairs, 'search' => $search, 'status' => $status, 'statuses' => RepairStatus::cases(), 'stats' => ['total' => count($repairs), 'open' => count(array_filter($repairs, fn(Repair $r) => !in_array($r->getStatus(), [RepairStatus::COMPLETED, RepairStatus::DELIVERED, RepairStatus::CANCELLED], true))), 'waiting' => count(array_filter($repairs, fn(Repair $r) => $r->getStatus() === RepairStatus::WAITING_PARTS)), 'amount' => array_sum(array_map(fn(Repair $r) => (float)$r->getTotal(), $repairs))]]);
    }

    #[Route('/new', name: 'app_repair_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        VehicleRepository $vehicles,
        AppointmentRepository $appointmentRepository,
        EntityManagerInterface $em
    ): Response {
        $repair = new Repair();

        $appointmentId = $request->request->filter(
            'appointmentId',
            null,
            FILTER_VALIDATE_INT,
            FILTER_NULL_ON_FAILURE
        );

        if ($appointmentId !== null) {
            $appointment = $appointmentRepository->find($appointmentId);

            if (!$appointment) {
                throw $this->createNotFoundException(
                    'Le rendez-vous demandé est introuvable.'
                );
            }

            $repair->setAppointment($appointment);
            $repair->setVehicle($appointment->getVehicle());
        }

        if (
            $request->isMethod('POST')
            && $this->isCsrfTokenValid(
                'repair-form',
                $request->request->getString('_token')
            )
        ) {
            $error = $this->hydrate($repair, $request, $em);

            if ($error !== null) {
                $this->addFlash('error', $error);
            } else {
                $em->persist($repair);
                $em->flush();

                $this->addFlash(
                    'success',
                    'Ordre de réparation créé.'
                );

                return $this->redirectToRoute(
                    'app_repair_timeline',
                    ['id' => $repair->getId()]
                );
            }
        }

        return $this->render('repair/new.html.twig', [
            'repair' => $repair,
            'vehicles' => $vehicles->findBy(
                ['archivedAt' => null],
                ['number' => 'ASC']
            ),
            'appointments' => $appointmentRepository->findBy(
                [
                    'status' => [
                        AppointmentStatus::SCHEDULED,
                        AppointmentStatus::CONFIRMED,
                    ],
                ],
                ['scheduledAt' => 'ASC']
            ),
            'statuses' => RepairStatus::cases(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_repair_edit', requirements: ['id' => '\\d+'], methods: ['GET', 'POST'])]
    public function edit(Repair $repair, Request $request, VehicleRepository $vehicles, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('repair-form-'.$repair->getId(), $request->request->getString('_token'))) {
            if ($error = $this->hydrate($repair, $request, $em)) $this->addFlash('error', $error);
            else { $em->flush(); $this->addFlash('success', 'Ordre de réparation mis à jour.'); return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]); }
        }
        return $this->render('repair/edit.html.twig', ['repair' => $repair, 'vehicles' => $vehicles->findBy(['archivedAt' => null], ['number' => 'ASC']), 'appointments' => $em->getRepository(Appointment::class)->findBy([], ['scheduledAt' => 'DESC']), 'statuses' => RepairStatus::cases()]);
    }

    #[Route('/{id}', name: 'app_repair_timeline', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function timeline(Repair $repair, ReportingService $reporting, EntityManagerInterface $em): Response
    {
        $data = $reporting->repairTimeline((int)$repair->getId()); if (!$data) throw $this->createNotFoundException(); $data['repairEntity'] = $repair; $data['statuses'] = RepairStatus::cases();
        $data['availableParts'] = $em->getRepository(Part::class)->findBy(
            ['archivedAt' => null],
            ['name' => 'ASC']
        );
        $data['serviceTemplates'] = $em->getRepository(WorkTaskTemplate::class)->findBy(
            [],
            ['title' => 'ASC']
        );
        return $this->render('repair/timeline.html.twig', $data);
    }

    #[Route('/{id}/services', name: 'app_repair_service_add', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function addService(Repair $repair, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-service-add-'.$repair->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $title = trim($request->request->getString('title'));
        $description = trim($request->request->getString('description'));
        $laborCost = $request->request->filter('laborCost', null, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);
        $workTaskId = $request->request->filter('workTaskId', null, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
        $workTask = $workTaskId ? $em->find(WorkTaskTemplate::class, $workTaskId) : null;

        if ($workTaskId && !$workTask) {
            $this->addFlash('error', 'La proposition de service est introuvable.');
        } elseif ($title === '') {
            $this->addFlash('error', 'Le nom du service est obligatoire.');
        } elseif ($laborCost === null || $laborCost < 0) {
            $this->addFlash('error', 'Le coût du service est invalide.');
        } else {
            $line = (new RepairLine())
                ->setWorkTask($workTask)
                ->setTitle($title)
                ->setDescription($description !== '' ? $description : null)
                ->setLaborCost($laborCost)
                ->setTotal($laborCost);

            $repair->addRepairLine($line);
            $repair->calculateTotal();
            $repair->setUpdatedAt(new \DateTimeImmutable());
            $em->persist($line);
            $em->flush();
            $this->addFlash('success', 'Service ajouté à l’ordre de réparation.');
        }

        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    #[Route('/{id}/services/{lineId}/update', name: 'app_repair_service_update', requirements: ['id' => '\\d+', 'lineId' => '\\d+'], methods: ['POST'])]
    public function updateService(Repair $repair, int $lineId, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-service-update-'.$lineId, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $line = $em->find(RepairLine::class, $lineId);
        if (!$line || $line->getRepair()?->getId() !== $repair->getId() || $line->getTitle() === 'Pièces utilisées') {
            throw $this->createNotFoundException('Ce service ne fait pas partie de cet ordre.');
        }

        $title = trim($request->request->getString('title'));
        $description = trim($request->request->getString('description'));
        $laborCost = $request->request->filter('laborCost', null, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);

        if ($title === '') {
            $this->addFlash('error', 'Le nom du service est obligatoire.');
        } elseif ($laborCost === null || $laborCost < 0) {
            $this->addFlash('error', 'Le coût du service est invalide.');
        } else {
            $line
                ->setTitle($title)
                ->setDescription($description !== '' ? $description : null)
                ->setLaborCost($laborCost);
            $line->calculateTotal();
            $repair->calculateTotal();
            $repair->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();
            $this->addFlash('success', 'Service modifié.');
        }

        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    #[Route('/{id}/services/{lineId}/remove', name: 'app_repair_service_remove', requirements: ['id' => '\\d+', 'lineId' => '\\d+'], methods: ['POST'])]
    public function removeService(Repair $repair, int $lineId, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-service-remove-'.$lineId, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $line = $em->find(RepairLine::class, $lineId);
        if (!$line || $line->getRepair()?->getId() !== $repair->getId() || $line->getTitle() === 'Pièces utilisées') {
            throw $this->createNotFoundException('Ce service ne fait pas partie de cet ordre.');
        }

        foreach ($line->getParts() as $linePart) {
            if ($linePart->getPart()) {
                $linePart->getPart()->setQuantity(
                    $linePart->getPart()->getQuantity() + (float) $linePart->getQuantity()
                );
            }
        }

        $repair->removeRepairLine($line);
        $em->remove($line);
        $repair->calculateTotal();
        $repair->setUpdatedAt(new \DateTimeImmutable());
        $em->flush();
        $this->addFlash('success', 'Service supprimé.');

        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    #[Route('/{id}/parts', name: 'app_repair_part_add', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function addPart(Repair $repair, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-part-add-'.$repair->getId(), $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $partId = $request->request->filter('partId', null, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
        $quantity = $request->request->filter('quantity', null, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);
        $unitPrice = $request->request->filter('unitPrice', null, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);
        $part = $partId ? $em->find(Part::class, $partId) : null;

        if (!$part || $part->isArchived()) {
            $this->addFlash('error', 'La pièce sélectionnée est introuvable.');
        } elseif ($quantity === null || $quantity <= 0) {
            $this->addFlash('error', 'La quantité doit être supérieure à zéro.');
        } elseif ($unitPrice === null || $unitPrice < 0) {
            $this->addFlash('error', 'Le prix unitaire est invalide.');
        } elseif ($part->getQuantity() < $quantity) {
            $this->addFlash('error', sprintf('Stock insuffisant : %.2f unité(s) disponible(s).', $part->getQuantity()));
        } else {
            $line = null;
            foreach ($repair->getRepairLines() as $candidate) {
                if ($candidate->getTitle() === 'Pièces utilisées') {
                    $line = $candidate;
                    break;
                }
            }

            if (!$line) {
                $line = (new RepairLine())
                    ->setTitle('Pièces utilisées')
                    ->setLaborCost(0)
                    ->setTotal(0);
                $repair->addRepairLine($line);
                $em->persist($line);
            }

            $linePart = null;
            foreach ($line->getParts() as $candidate) {
                if ($candidate->getPart()?->getId() === $part->getId()) {
                    $linePart = $candidate;
                    break;
                }
            }

            if ($linePart) {
                $newQuantity = (float) $linePart->getQuantity() + $quantity;
                $linePart->setQuantity($newQuantity)->setPrice($unitPrice)->setTotal($newQuantity * $unitPrice);
            } else {
                $linePart = (new RepairLinePart())
                    ->setPart($part)
                    ->setQuantity($quantity)
                    ->setPrice($unitPrice)
                    ->setTotal($quantity * $unitPrice);
                $line->addPart($linePart);
                $em->persist($linePart);
            }

            $part->setQuantity($part->getQuantity() - $quantity);
            $line->calculateTotal();
            $repair->calculateTotal();
            $repair->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();
            $this->addFlash('success', 'Pièce ajoutée à l’ordre de réparation.');
        }

        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    #[Route('/{id}/parts/{partLineId}/update', name: 'app_repair_part_update', requirements: ['id' => '\\d+', 'partLineId' => '\\d+'], methods: ['POST'])]
    public function updatePart(Repair $repair, int $partLineId, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-part-update-'.$partLineId, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $linePart = $em->find(RepairLinePart::class, $partLineId);
        if (!$linePart || $linePart->getRepairLine()?->getRepair()?->getId() !== $repair->getId()) {
            throw $this->createNotFoundException('Cette pièce ne fait pas partie de cet ordre.');
        }

        $quantity = $request->request->filter('quantity', null, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);
        $unitPrice = $request->request->filter('unitPrice', null, FILTER_VALIDATE_FLOAT, FILTER_NULL_ON_FAILURE);

        if ($quantity === null || $quantity <= 0 || $unitPrice === null || $unitPrice < 0) {
            $this->addFlash('error', 'Quantité ou prix unitaire invalide.');
            return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
        }

        $part = $linePart->getPart();
        $difference = $quantity - (float) $linePart->getQuantity();
        if ($difference > 0 && (!$part || $part->getQuantity() < $difference)) {
            $this->addFlash('error', 'Stock insuffisant pour augmenter cette quantité.');
            return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
        }

        if ($part) {
            $part->setQuantity($part->getQuantity() - $difference);
        }
        $linePart->setQuantity($quantity)->setPrice($unitPrice)->setTotal($quantity * $unitPrice);
        $linePart->getRepairLine()->calculateTotal();
        $repair->calculateTotal();
        $repair->setUpdatedAt(new \DateTimeImmutable());
        $em->flush();
        $this->addFlash('success', 'Pièce modifiée.');

        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    #[Route('/{id}/parts/{partLineId}/remove', name: 'app_repair_part_remove', requirements: ['id' => '\\d+', 'partLineId' => '\\d+'], methods: ['POST'])]
    public function removePart(Repair $repair, int $partLineId, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-part-remove-'.$partLineId, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }

        $linePart = $em->find(RepairLinePart::class, $partLineId);
        if (!$linePart || $linePart->getRepairLine()?->getRepair()?->getId() !== $repair->getId()) {
            throw $this->createNotFoundException('Cette pièce ne fait pas partie de cet ordre.');
        }

        $line = $linePart->getRepairLine();
        $part = $linePart->getPart();
        if ($part) {
            $part->setQuantity($part->getQuantity() + (float) $linePart->getQuantity());
        }

        $line->removePart($linePart);
        $em->remove($linePart);
        $line->calculateTotal();
        $repair->calculateTotal();
        $repair->setUpdatedAt(new \DateTimeImmutable());
        $em->flush();
        $this->addFlash('success', 'Pièce retirée et quantité réintégrée au stock.');

        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    #[Route('/{id}/status', name: 'app_repair_status', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function status(Repair $repair, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('repair-status-'.$repair->getId(), $request->request->getString('_token'))) throw $this->createAccessDeniedException();
        try { $repair->setStatus(RepairStatus::from($request->request->getString('status')))->setUpdatedAt(new \DateTimeImmutable()); $em->flush(); $this->addFlash('success', 'Statut de la réparation mis à jour.'); }
        catch (\ValueError) { $this->addFlash('error', 'Statut invalide.'); }
        return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]);
    }

    private function hydrate(Repair $repair, Request $request, EntityManagerInterface $em): ?string
    {
        $vehicleId = $request->request->filter('vehicleId', null, FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE);
        $vehicle = $vehicleId ? $em->find(Vehicle::class, $vehicleId) : null;
        
        if (!$vehicle) return 'Véhicule introuvable.';
        
        $reference = trim($request->request->getString('reference')); 
        if ($reference === '') $reference = 'OR-'.date('Ymd-His');
        
        try { $date = new \DateTime($request->request->getString('date')); 
            $status = RepairStatus::from($request->request->getString('status', RepairStatus::DRAFT->value)); 
        }
        catch (\Throwable) { 
            return 'Date ou statut invalide.'; 
        }
        
        $repair->setVehicle($vehicle)->setReference($reference)->setDate($date)->setStatus($status)->setNotes(trim($request->request->getString('notes')) ?: null)->setUpdatedAt(new \DateTimeImmutable());

        $appointmentId = $request->request->filter(
            'appointmentId',
            null,
            FILTER_VALIDATE_INT,
            FILTER_NULL_ON_FAILURE
        );

        $previousAppointment = $repair->getAppointment();

        if ($appointmentId !== null) {
            $appointment = $em->find(Appointment::class, $appointmentId);

            if (!$appointment) {
                return 'Le rendez-vous sélectionné est introuvable.';
            }

            if ($appointment->getVehicle()?->getId() !== $vehicle->getId()) {
                return 'Le rendez-vous ne correspond pas au véhicule.';
            }

            if (
                $appointment->getRepair() !== null
                && $appointment->getRepair()?->getId() !== $repair->getId()
            ) {
                return 'Ce rendez-vous est déjà lié à une réparation.';
            }

            if ($previousAppointment && $previousAppointment !== $appointment) {
                $previousAppointment->setRepair(null);
            }

            $repair->setAppointment($appointment);

            $appointment
                ->setRepair($repair)
                ->setStatus(AppointmentStatus::IN_PROGRESS);
        } else {
            if ($previousAppointment) {
                $previousAppointment->setRepair(null);
            }
            $repair->setAppointment(null);
        }
        
        return null;
    }
}