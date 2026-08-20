<?php

namespace App\Controller\App;

use App\Entity\Appointment;
use App\Entity\Customer;
use App\Entity\Vehicle;
use App\Enum\AppointmentStatus;
use App\Repository\AppointmentRepository;
use App\Repository\CustomerRepository;
use App\Repository\VehicleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app/appointments')]
final class AppAppointmentController extends AbstractController
{
    #[Route('', name: 'app_appointments', methods: ['GET'])]
    public function index(Request $request, AppointmentRepository $repository): Response
    {
        $search = trim($request->query->getString('search'));
        $status = $request->query->getString('status');
        $appointments = $repository->search($search, $status);
        return $this->render('appointment/index.html.twig', [
            'appointments' => $appointments, 'search' => $search, 'status' => $status,
            'statuses' => AppointmentStatus::cases(),
            'stats' => ['total' => count($appointments), 'today' => count(array_filter($appointments, fn (Appointment $a) => $a->getScheduledAt()?->format('Y-m-d') === date('Y-m-d'))), 'confirmed' => count(array_filter($appointments, fn (Appointment $a) => $a->getStatus() === AppointmentStatus::CONFIRMED))],
        ]);
    }

    #[Route('/new', name: 'app_appointment_new', methods: ['GET', 'POST'])]
    public function new(Request $request, CustomerRepository $customers, VehicleRepository $vehicles, EntityManagerInterface $em): Response
    {
        $appointment = new Appointment();
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('appointment-form', $request->request->getString('_token'))) {
            if ($error = $this->hydrate($appointment, $request, $em)) $this->addFlash('error', $error);
            else { $em->persist($appointment); $em->flush(); $this->addFlash('success', 'Rendez-vous créé avec succès.'); return $this->redirectToRoute('app_appointments'); }
        }
        return $this->render('appointment/new.html.twig', $this->formData($appointment, $customers, $vehicles));
    }

    #[Route('/{id}/edit', name: 'app_appointment_edit', requirements: ['id' => '\\d+'], methods: ['GET', 'POST'])]
    public function edit(Appointment $appointment, Request $request, CustomerRepository $customers, VehicleRepository $vehicles, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('appointment-form-'.$appointment->getId(), $request->request->getString('_token'))) {
            if ($error = $this->hydrate($appointment, $request, $em)) $this->addFlash('error', $error);
            else { $em->flush(); $this->addFlash('success', 'Rendez-vous mis à jour.'); return $this->redirectToRoute('app_appointments'); }
        }
        return $this->render('appointment/edit.html.twig', $this->formData($appointment, $customers, $vehicles));
    }

    #[Route('/{id}/status', name: 'app_appointment_status', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function status(Appointment $appointment, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('appointment-status-'.$appointment->getId(), $request->request->getString('_token'))) throw $this->createAccessDeniedException();
        try { $appointment->setStatus(AppointmentStatus::from($request->request->getString('status'))); }
        catch (\ValueError) { $this->addFlash('error', 'Statut invalide.'); return $this->redirectToRoute('app_appointments'); }
        $em->flush(); $this->addFlash('success', 'Statut du rendez-vous mis à jour.');
        return $this->redirectToRoute('app_appointments');
    }

    private function hydrate(Appointment $appointment, Request $request, EntityManagerInterface $em): ?string
    {
        $customer = $em->find(Customer::class, $request->request->getInt('customerId'));
        $vehicle = $em->find(Vehicle::class, $request->request->getInt('vehicleId'));
        if (!$customer || !$vehicle) return 'Client ou véhicule introuvable.';
        if ($vehicle->getCustomer()?->getId() !== $customer->getId()) return 'Le véhicule sélectionné n’appartient pas à ce client.';
        try { $scheduledAt = new \DateTimeImmutable($request->request->getString('scheduledAt')); }
        catch (\Throwable) { return 'Date et heure invalides.'; }
        if ($scheduledAt <= new \DateTimeImmutable() && $appointment->getId() === null) return 'Le rendez-vous doit être planifié dans le futur.';
        $reason = trim($request->request->getString('reason'));
        if ($reason === '') return 'Le motif du rendez-vous est obligatoire.';
        try { $status = AppointmentStatus::from($request->request->getString('status', AppointmentStatus::SCHEDULED->value)); }
        catch (\ValueError) { return 'Statut invalide.'; }
        $appointment->setCustomer($customer)->setVehicle($vehicle)->setScheduledAt($scheduledAt)->setReason($reason)
            ->setComment(trim($request->request->getString('comment')) ?: null)->setStatus($status);
        return null;
    }

    private function formData(Appointment $appointment, CustomerRepository $customers, VehicleRepository $vehicles): array
    {
        return ['appointment' => $appointment, 'customers' => $customers->findBy(['archivedAt' => null], ['firstname' => 'ASC']), 'vehicles' => $vehicles->findBy(['archivedAt' => null], ['number' => 'ASC']), 'statuses' => AppointmentStatus::cases()];
    }
}
