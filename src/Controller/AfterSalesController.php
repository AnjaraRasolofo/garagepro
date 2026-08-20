<?php

namespace App\Controller;

use App\Entity\Complaint;
use App\Entity\Customer;
use App\Entity\Repair;
use App\Entity\RepairLine;
use App\Entity\Vehicle;
use App\Entity\Warranty;
use App\Enum\ComplaintStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/after-sales')]
final class AfterSalesController extends AbstractController
{
    #[Route('/warranties', methods: ['POST'])]
    public function createWarranty(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        $line = $em->find(RepairLine::class, (int) ($d['repairLineId'] ?? 0));
        if (!$line) return $this->json(['error' => 'Intervention introuvable.'], 404);
        try {
            $startsAt = new \DateTimeImmutable((string) ($d['startsAt'] ?? 'now'));
            $endsAt = new \DateTimeImmutable((string) ($d['endsAt'] ?? ''));
        } catch (\Throwable) { return $this->json(['error' => 'Dates de garantie invalides.'], 422); }
        if ($endsAt <= $startsAt) return $this->json(['error' => 'La fin de garantie doit être postérieure au début.'], 422);
        $warranty = (new Warranty())->setRepairLine($line)->setStartsAt($startsAt)->setEndsAt($endsAt)
            ->setMileageLimit(isset($d['mileageLimit']) ? (int) $d['mileageLimit'] : null)->setConditions($d['conditions'] ?? null);
        $em->persist($warranty); $em->flush();
        return $this->json(['id' => $warranty->getId(), 'active' => $warranty->isActive()], 201);
    }

    #[Route('/complaints', methods: ['GET'])]
    public function list(EntityManagerInterface $em): JsonResponse
    {
        return $this->json(['data' => array_map(fn (Complaint $c) => ['id' => $c->getId(), 'number' => $c->getNumber(), 'reason' => $c->getReason(), 'status' => $c->getStatus()->value, 'createdAt' => $c->getCreatedAt()->format(DATE_ATOM)], $em->getRepository(Complaint::class)->findBy([], ['createdAt' => 'DESC']))]);
    }

    #[Route('/complaints', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        $customer = $em->find(Customer::class, (int) ($d['customerId'] ?? 0));
        $vehicle = $em->find(Vehicle::class, (int) ($d['vehicleId'] ?? 0));
        if (!$customer || !$vehicle) return $this->json(['error' => 'Client ou véhicule introuvable.'], 404);
        if ($vehicle->getCustomer()?->getId() !== $customer->getId()) return $this->json(['error' => 'Ce véhicule n’appartient pas au client.'], 422);
        if (empty($d['reason']) || empty($d['description'])) return $this->json(['error' => 'Motif et description obligatoires.'], 422);
        $complaint = (new Complaint())->setNumber($d['number'] ?? ('REC-'.date('YmdHis')))->setCustomer($customer)->setVehicle($vehicle)
            ->setReason($d['reason'])->setDescription($d['description']);
        if (!empty($d['repairId'])) $complaint->setRepair($em->find(Repair::class, (int) $d['repairId']));
        if (!empty($d['warrantyId'])) $complaint->setWarranty($em->find(Warranty::class, (int) $d['warrantyId']));
        $em->persist($complaint); $em->flush();
        return $this->json(['id' => $complaint->getId(), 'number' => $complaint->getNumber()], 201);
    }

    #[Route('/complaints/{id}/status', methods: ['PATCH'])]
    public function status(Complaint $complaint, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        try { $status = ComplaintStatus::from(strtoupper((string) ($d['status'] ?? ''))); }
        catch (\ValueError) { return $this->json(['error' => 'Statut de réclamation invalide.'], 422); }
        if ($status === ComplaintStatus::RESOLVED && empty($d['resolution'])) return $this->json(['error' => 'La résolution est obligatoire.'], 422);
        $complaint->setStatus($status)->setResolution($d['resolution'] ?? null); $em->flush();
        return $this->json(['id' => $complaint->getId(), 'status' => $status->value]);
    }
}
