<?php

namespace App\Controller\App;

use App\Entity\Customer;
use App\Entity\Vehicle;
use App\Form\VehicleType;
use App\Repository\VehicleRepository;
use App\Service\ReportingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app')]
final class AppVehicleController extends AbstractController
{
    #[Route('/vehicles', name: 'app_vehicles', methods: ['GET'])]
    public function index(Request $request, VehicleRepository $repository): Response
    {
        $search = trim((string) $request->query->get('search', ''));
        return $this->render('vehicle/index.html.twig', ['vehicles' => $repository->findActiveWithCounters($search), 'search' => $search]);
    }

    #[Route('/vehicles/new', name: 'app_vehicle_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $vehicle = new Vehicle();
        if ($customerId = $request->query->getInt('customer')) {
            $customer = $em->getRepository(Customer::class)->find($customerId);
            if ($customer && !$customer->isArchived()) { $vehicle->setCustomer($customer); }
        }
        $form = $this->createForm(VehicleType::class, $vehicle);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($vehicle); $em->flush();
            $this->addFlash('success', 'Le véhicule a été enregistré avec succès.');
            return $this->redirectToRoute('app_vehicles');
        }
        return $this->render('vehicle/new.html.twig', ['vehicleForm' => $form, 'vehicle' => $vehicle]);
    }

    #[Route('/vehicles/archives', name: 'app_vehicle_archives', methods: ['GET'])]
    public function archives(VehicleRepository $repository): Response
    {
        return $this->render('vehicle/archives.html.twig', ['vehicles' => $repository->findArchived()]);
    }

    #[Route('/vehicles/{id}/edit', name: 'app_vehicle_edit', requirements: ['id' => '\\d+'], methods: ['GET', 'POST'])]
    public function edit(Vehicle $vehicle, Request $request, EntityManagerInterface $em): Response
    {
        if ($vehicle->isArchived()) { throw $this->createNotFoundException('Ce véhicule est archivé.'); }
        $form = $this->createForm(VehicleType::class, $vehicle); $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); $this->addFlash('success', 'Le véhicule a été mis à jour.');
            return $this->redirectToRoute('app_vehicles');
        }
        return $this->render('vehicle/edit.html.twig', ['vehicle' => $vehicle, 'vehicleForm' => $form]);
    }

    #[Route('/vehicles/{id}/archive', name: 'app_vehicle_archive', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function archive(Vehicle $vehicle, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('archive-vehicle-'.$vehicle->getId(), (string) $request->request->get('_token'))) { throw $this->createAccessDeniedException('Jeton de sécurité invalide.'); }
        $vehicle->archive(); $em->flush();
        $this->addFlash('success', 'Le véhicule a été archivé et conservé dans la base.');
        return $this->redirectToRoute('app_vehicles');
    }

    #[Route('/vehicles/{id}/restore', name: 'app_vehicle_restore', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function restore(Vehicle $vehicle, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('restore-vehicle-'.$vehicle->getId(), (string) $request->request->get('_token'))) { throw $this->createAccessDeniedException('Jeton de sécurité invalide.'); }
        $vehicle->restore(); $em->flush();
        $this->addFlash('success', 'Le véhicule a été restauré.');
        return $this->redirectToRoute('app_vehicle_archives');
    }

    #[Route('/vehicles/{id}', name: 'app_vehicle_history', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function history(Vehicle $vehicle, ReportingService $reporting): Response
    {
        $data = $reporting->vehicleHistory((int) $vehicle->getId());
        if (!$data) { throw $this->createNotFoundException('Historique du véhicule introuvable.'); }
        $data['vehicleEntity'] = $vehicle;
        return $this->render('vehicle/history.html.twig', $data);
    }
}
