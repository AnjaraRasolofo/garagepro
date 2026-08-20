<?php

namespace App\Controller;

use App\Entity\Appointment;
use App\Entity\Customer;
use App\Entity\Delivery;
use App\Entity\Diagnostic;
use App\Entity\Employee;
use App\Entity\QualityControl;
use App\Entity\Repair;
use App\Entity\Vehicle;
use App\Enum\AppointmentStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/workshop')]
final class WorkshopWorkflowController extends AbstractController
{
    #[Route('/appointments', methods: ['GET'])]
    public function appointments(EntityManagerInterface $em): JsonResponse
    {
        $items = $em->getRepository(Appointment::class)->findBy([], ['scheduledAt' => 'ASC']);
        return $this->json(['data' => array_map(fn (Appointment $a) => [
            'id' => $a->getId(), 'customerId' => $a->getCustomer()?->getId(),
            'vehicleId' => $a->getVehicle()?->getId(), 'scheduledAt' => $a->getScheduledAt()?->format(DATE_ATOM),
            'reason' => $a->getReason(), 'status' => $a->getStatus()->value,
        ], $items)]);
    }

    #[Route('/appointments', methods: ['POST'])]
    public function createAppointment(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = $request->toArray();
        $customer = $em->find(Customer::class, (int) ($data['customerId'] ?? 0));
        $vehicle = $em->find(Vehicle::class, (int) ($data['vehicleId'] ?? 0));
        if (!$customer || !$vehicle) return $this->json(['error' => 'Client ou véhicule introuvable.'], 404);
        if ($vehicle->getCustomer()?->getId() !== $customer->getId()) return $this->json(['error' => 'Ce véhicule n’appartient pas au client.'], 422);
        try { $date = new \DateTimeImmutable((string) ($data['scheduledAt'] ?? '')); } catch (\Throwable) { return $this->json(['error' => 'Date de rendez-vous invalide.'], 422); }
        if ($date <= new \DateTimeImmutable()) return $this->json(['error' => 'Le rendez-vous doit être dans le futur.'], 422);
        $appointment = (new Appointment())->setCustomer($customer)->setVehicle($vehicle)->setScheduledAt($date)
            ->setReason(trim((string) ($data['reason'] ?? '')))->setComment($data['comment'] ?? null);
        if ($appointment->getReason() === '') return $this->json(['error' => 'Le motif est obligatoire.'], 422);
        $em->persist($appointment); $em->flush();
        return $this->json(['id' => $appointment->getId(), 'status' => $appointment->getStatus()->value], 201);
    }

    #[Route('/appointments/{id}/status', methods: ['PATCH'])]
    public function appointmentStatus(Appointment $appointment, Request $request, EntityManagerInterface $em): JsonResponse
    {
        try { $status = AppointmentStatus::from(strtoupper((string) ($request->toArray()['status'] ?? ''))); }
        catch (\ValueError) { return $this->json(['error' => 'Statut de rendez-vous invalide.'], 422); }
        $appointment->setStatus($status); $em->flush();
        return $this->json(['id' => $appointment->getId(), 'status' => $status->value]);
    }

    #[Route('/repairs/{id}/diagnostics', methods: ['POST'])]
    public function addDiagnostic(Repair $repair, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = $request->toArray();
        $employee = $em->find(Employee::class, (int) ($data['employeeId'] ?? 0));
        if (!$employee) return $this->json(['error' => 'Employé introuvable.'], 404);
        $symptoms = trim((string) ($data['symptoms'] ?? ''));
        if ($symptoms === '') return $this->json(['error' => 'Les symptômes sont obligatoires.'], 422);
        $diagnostic = (new Diagnostic())->setRepair($repair)->setEmployee($employee)->setSymptoms($symptoms)
            ->setIdentifiedCauses($data['identifiedCauses'] ?? null)->setRecommendations($data['recommendations'] ?? null)->setResult($data['result'] ?? null);
        $em->persist($diagnostic); $em->flush();
        return $this->json(['id' => $diagnostic->getId(), 'diagnosedAt' => $diagnostic->getDiagnosedAt()->format(DATE_ATOM)], 201);
    }

    #[Route('/repairs/{id}/quality-control', methods: ['POST'])]
    public function qualityControl(Repair $repair, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if ($repair->getQualityControl()) return $this->json(['error' => 'Le contrôle qualité existe déjà.'], 409);
        $data = $request->toArray();
        $employee = $em->find(Employee::class, (int) ($data['employeeId'] ?? 0));
        if (!$employee) return $this->json(['error' => 'Contrôleur introuvable.'], 404);
        $control = (new QualityControl())->setRepair($repair)->setController($employee)
            ->setCompliant((bool) ($data['compliant'] ?? false))->setRoadTest((bool) ($data['roadTest'] ?? false))
            ->setAnomalies($data['anomalies'] ?? null)->setCorrectiveActions($data['correctiveActions'] ?? null);
        $em->persist($control); $em->flush();
        return $this->json(['id' => $control->getId(), 'compliant' => $control->isCompliant()], 201);
    }

    #[Route('/repairs/{id}/delivery', methods: ['POST'])]
    public function deliver(Repair $repair, Request $request, EntityManagerInterface $em): JsonResponse
    {
        if ($repair->getDelivery()) return $this->json(['error' => 'Ce véhicule a déjà été livré.'], 409);
        if (!$repair->getQualityControl()?->isCompliant()) return $this->json(['error' => 'Un contrôle qualité conforme est obligatoire avant livraison.'], 422);
        $data = $request->toArray();
        $recipient = trim((string) ($data['recipientName'] ?? ''));
        if ($recipient === '') return $this->json(['error' => 'Le nom du réceptionnaire est obligatoire.'], 422);
        $delivery = (new Delivery())->setRepair($repair)->setRecipientName($recipient)
            ->setExitMileage(isset($data['exitMileage']) ? (int) $data['exitMileage'] : null)
            ->setComment($data['comment'] ?? null)->setCustomerSatisfied($data['customerSatisfied'] ?? null);
        if (!empty($data['employeeId'])) $delivery->setDeliveredBy($em->find(Employee::class, (int) $data['employeeId']));
        $em->persist($delivery); $em->flush();
        return $this->json(['id' => $delivery->getId(), 'deliveredAt' => $delivery->getDeliveredAt()->format(DATE_ATOM)], 201);
    }
}
