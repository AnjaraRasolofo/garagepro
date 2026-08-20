<?php

namespace App\Controller\App;

use App\Entity\Invoice;
use App\Entity\Payment;
use App\Entity\PaymentMethod;
use App\Entity\Repair;
use App\Enum\InvoiceStatus;
use App\Enum\PaymentStatus;
use App\Repository\InvoiceRepository;
use App\Service\InvoiceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app/billing')]
final class AppBillingController extends AbstractController
{
    #[Route('', name: 'app_billing', methods: ['GET'])]
    public function index(Request $request, InvoiceRepository $repository, EntityManagerInterface $em): Response
    {
        $search = trim($request->query->getString('search')); $status = $request->query->getString('status');
        $qb = $repository->createQueryBuilder('i')->addSelect('c', 'r', 'v')->join('i.customer', 'c')->join('i.repair', 'r')->join('r.vehicle', 'v');
        if ($search !== '') $qb->andWhere('LOWER(CONCAT(i.invoiceNumber, \' \', c.firstname, \' \', COALESCE(c.lastname, \'\'), \' \', r.reference, \' \', v.number)) LIKE :q')->setParameter('q', '%'.mb_strtolower($search).'%');
        if ($status !== '') $qb->andWhere('i.status = :status')->setParameter('status', $status);
        $invoices = $qb->orderBy('i.invoiceDate', 'DESC')->getQuery()->getResult();
        $payments = $em->getRepository(Payment::class)->findBy([], ['paidAt' => 'DESC'], 20);
        return $this->render('billing/index.html.twig', ['invoices' => $invoices, 'payments' => $payments, 'search' => $search, 'status' => $status, 'statuses' => InvoiceStatus::cases(), 'stats' => ['total' => array_sum(array_map(fn(Invoice $i) => (float)$i->getTotal(), $invoices)), 'paid' => array_sum(array_map(fn(Invoice $i) => (float)$i->getPaidAmount(), $invoices)), 'due' => array_sum(array_map(fn(Invoice $i) => (float)$i->getBalanceDue(), $invoices)), 'overdue' => count(array_filter($invoices, fn(Invoice $i) => $i->getDueDate() && $i->getDueDate() < new \DateTime() && $i->getBalanceDue() > 0))]]);
    }

    #[Route('/generate/{id}', name: 'app_billing_generate', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function generate(Repair $repair, Request $request, InvoiceService $service): Response
    {
        if (!$this->isCsrfTokenValid('invoice-generate-'.$repair->getId(), $request->request->getString('_token'))) throw $this->createAccessDeniedException();
        try { $invoice = $service->createFromRepair($repair); $this->addFlash('success', 'Facture générée avec succès.'); return $this->redirectToRoute('app_billing_show', ['id' => $invoice->getId()]); }
        catch (\DomainException $e) { $this->addFlash('error', $e->getMessage()); return $this->redirectToRoute('app_repair_timeline', ['id' => $repair->getId()]); }
    }

    #[Route('/{id}', name: 'app_billing_show', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function show(Invoice $invoice, EntityManagerInterface $em): Response
    {
        return $this->render('billing/show.html.twig', ['invoice' => $invoice, 'methods' => $em->getRepository(PaymentMethod::class)->findBy(['active' => true], ['label' => 'ASC'])]);
    }

    #[Route('/{id}/payment', name: 'app_billing_payment', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function payment(Invoice $invoice, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('invoice-payment-'.$invoice->getId(), $request->request->getString('_token'))) throw $this->createAccessDeniedException();
        $method = $em->find(PaymentMethod::class, $request->request->getInt('methodId'));
        if (!$method || !$method->isActive()) { $this->addFlash('error', 'Mode de paiement invalide.'); return $this->redirectToRoute('app_billing_show', ['id' => $invoice->getId()]); }
        try {
            $payment = (new Payment())->setNumber('REG-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))))->setInvoice($invoice)->setMethod($method)->setAmount($request->request->getString('amount'))->setTransactionReference(trim($request->request->getString('reference')) ?: null)->setStatus(PaymentStatus::VALIDATED);
            $invoice->registerPayment($payment); $em->persist($payment); $em->flush(); $this->addFlash('success', 'Paiement enregistré avec succès.');
        } catch (\DomainException $e) { $this->addFlash('error', $e->getMessage()); }
        return $this->redirectToRoute('app_billing_show', ['id' => $invoice->getId()]);
    }
}
