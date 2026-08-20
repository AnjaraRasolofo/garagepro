<?php

namespace App\Controller\App;

use App\Entity\Customer;
use App\Form\CustomerType;
use App\Repository\CustomerRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app')]
final class AppCustomerController extends AbstractController
{
    #[Route('/customers', name: 'app_customers', methods: ['GET'])]
    public function index(Request $request, CustomerRepository $repository): Response
    {
        $search = trim((string) $request->query->get('search', ''));

        return $this->render('customer/index.html.twig', [
            'customers' => $repository->findActiveWithCounters($search),
            'search' => $search,
        ]);
    }

    #[Route('/customers/new', name: 'app_customer_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $customer = new Customer();
        $form = $this->createForm(CustomerType::class, $customer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($customer);
            $em->flush();
            $this->addFlash('success', 'Le client a été créé avec succès.');

            // Adaptez app_vehicle_new si le nom de votre route véhicule diffère.
            if ($request->request->has('saveAndVehicle')) {
                return $this->redirectToRoute('app_vehicle_new', ['customer' => $customer->getId()]);
            }

            return $this->redirectToRoute('app_customers');
        }

        return $this->render('customer/new.html.twig', ['customerForm' => $form]);
    }

    #[Route('/customers/{id}/edit', name: 'app_customer_edit', methods: ['GET', 'POST'], requirements: ['id' => '\\d+'])]
    public function edit(Customer $customer, Request $request, EntityManagerInterface $em): Response
    {
        if ($customer->isArchived()) {
            throw $this->createNotFoundException('Ce client est archivé.');
        }

        $form = $this->createForm(CustomerType::class, $customer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Les informations du client ont été mises à jour.');

            return $this->redirectToRoute('app_customers');
        }

        return $this->render('customer/edit.html.twig', [
            'customer' => $customer,
            'customerForm' => $form,
        ]);
    }

    #[Route('/customers/{id}/archive', name: 'app_customer_archive', methods: ['POST'], requirements: ['id' => '\\d+'])]
    public function archive(Customer $customer, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('archive-customer-'.$customer->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        $customer->archive();
        $em->flush();
        $this->addFlash('success', 'Le client a été retiré de la liste et conservé dans l’historique.');

        return $this->redirectToRoute('app_customers');
    }

    #[Route('/customers/archives', name: 'app_customer_archives', methods: ['GET'])]
    public function archives(CustomerRepository $repository): Response
    {
        return $this->render('customer/archives.html.twig', [
            'customers' => $repository->findArchived(),
        ]);
    }

    #[Route('/customers/{id}/restore', name: 'app_customer_restore', methods: ['POST'], requirements: ['id' => '\\d+'])]
    public function restore(Customer $customer, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('restore-customer-'.$customer->getId(), (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        $customer->restore();
        $em->flush();
        $this->addFlash('success', 'Le client a été restauré.');

        return $this->redirectToRoute('app_customer_archives');
    }

    #[Route('/customers/{id}', name: 'app_customer_history', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function history(Customer $customer): Response
    {
        $vehicles = $customer->getVehicles();
        $invoices = $customer->getInvoices();

        // À adapter si Repair et Payment ne sont pas accessibles depuis Customer.
        return $this->render('customer/history.html.twig', [
            'customer' => $customer,
            'vehicles' => $vehicles,
            'repairs' => [],
            'invoices' => $invoices,
            'payments' => [],
        ]);
    }
}