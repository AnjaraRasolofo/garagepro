<?php

namespace App\Controller\Api;

use App\Entity\Appointment;
use App\Entity\Customer;
use App\Entity\Vehicle;
use App\Enum\AppointmentStatus;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/appointments')]
final class ApiAppointmentController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(Request $request, AppointmentRepository $repository): JsonResponse
    {
        return $this->json(['data' => array_map($this->normalize(...), $repository->search(trim($request->query->getString('search')), $request->query->getString('status')))]);
    }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function show(Appointment $appointment): JsonResponse { return $this->json($this->normalize($appointment)); }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $appointment = new Appointment();
        if ($error = $this->hydrate($appointment, $request, $em)) return $error;
        $em->persist($appointment); $em->flush();
        return $this->json($this->normalize($appointment), 201);
    }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['PUT', 'PATCH'])]
    public function update(Appointment $appointment, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if ($error = $this->hydrate($appointment, $request, $em, $request->isMethod('PATCH'))) return $error;
        $em->flush(); return $this->json($this->normalize($appointment));
    }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['DELETE'])]
    public function cancel(Appointment $appointment, EntityManagerInterface $em): JsonResponse
    {
        if ($appointment->getRepair()) return $this->json(['error' => 'Un rendez-vous lié à une réparation ne peut pas être supprimé.'], 409);
        $appointment->setStatus(AppointmentStatus::CANCELLED); $em->flush();
        return $this->json($this->normalize($appointment));
    }

    private function hydrate(Appointment $a, Request $request, EntityManagerInterface $em, bool $partial = false): ?JsonResponse
    {
        try { $d = $request->toArray(); } catch (\Throwable) { return $this->json(['error' => 'JSON invalide.'], 400); }
        if (!$partial || array_key_exists('customerId', $d)) { $c = $em->find(Customer::class, (int)($d['customerId'] ?? 0)); if (!$c) return $this->json(['error' => 'Client introuvable.'], 404); $a->setCustomer($c); }
        if (!$partial || array_key_exists('vehicleId', $d)) { $v = $em->find(Vehicle::class, (int)($d['vehicleId'] ?? 0)); if (!$v) return $this->json(['error' => 'Véhicule introuvable.'], 404); $a->setVehicle($v); }
        if ($a->getCustomer() && $a->getVehicle()?->getCustomer()?->getId() !== $a->getCustomer()?->getId()) return $this->json(['error' => 'Le véhicule n’appartient pas au client.'], 422);
        try {
            if (!$partial || array_key_exists('scheduledAt', $d)) $a->setScheduledAt(new \DateTimeImmutable((string)($d['scheduledAt'] ?? '')));
            if (array_key_exists('status', $d)) $a->setStatus(AppointmentStatus::from(strtoupper((string)$d['status'])));
        } catch (\Throwable) { return $this->json(['error' => 'Date ou statut invalide.'], 422); }
        if (!$partial || array_key_exists('reason', $d)) { $reason = trim((string)($d['reason'] ?? '')); if ($reason === '') return $this->json(['error' => 'Motif obligatoire.'], 422); $a->setReason($reason); }
        if (array_key_exists('comment', $d)) $a->setComment($d['comment'] !== null ? trim((string)$d['comment']) : null);
        return null;
    }

    private function normalize(Appointment $a): array
    {
        return ['id' => $a->getId(), 'scheduledAt' => $a->getScheduledAt()?->format(DATE_ATOM), 'reason' => $a->getReason(), 'comment' => $a->getComment(), 'status' => $a->getStatus()->value, 'customer' => ['id' => $a->getCustomer()?->getId(), 'name' => trim($a->getCustomer()?->getFirstname().' '.$a->getCustomer()?->getLastname())], 'vehicle' => ['id' => $a->getVehicle()?->getId(), 'number' => $a->getVehicle()?->getNumber(), 'label' => trim($a->getVehicle()?->getBrand().' '.$a->getVehicle()?->getModel())], 'repairId' => $a->getRepair()?->getId(), 'createdAt' => $a->getCreatedAt()->format(DATE_ATOM)];
    }
}
