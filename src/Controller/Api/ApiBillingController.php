<?php

namespace App\Controller\Api;

use App\Entity\Invoice;
use App\Entity\Payment;
use App\Entity\PaymentMethod;
use App\Entity\Repair;
use App\Enum\PaymentStatus;
use App\Repository\InvoiceRepository;
use App\Service\InvoiceService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/billing')]
final class ApiBillingController extends AbstractController
{
    #[Route('/invoices', methods: ['GET'])]
    public function index(InvoiceRepository $repository): JsonResponse { return $this->json(['data' => array_map($this->normalize(...), $repository->findBy([], ['invoiceDate' => 'DESC']))]); }

    #[Route('/invoices/{id}', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function show(Invoice $invoice): JsonResponse { return $this->json($this->normalize($invoice)); }

    #[Route('/repairs/{id}/invoice', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function generate(Repair $repair, InvoiceService $service): JsonResponse
    {
        try { return $this->json($this->normalize($service->createFromRepair($repair)), 201); }
        catch (\DomainException $e) { return $this->json(['error' => $e->getMessage()], 409); }
    }

    #[Route('/invoices/{id}/payments', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function payment(Invoice $invoice, Request $request, EntityManagerInterface $em): JsonResponse
    {
        try { $d = $request->toArray(); } catch (\Throwable) { return $this->json(['error' => 'JSON invalide.'], 400); }
        $method = $em->find(PaymentMethod::class, (int)($d['methodId'] ?? 0));
        if (!$method || !$method->isActive()) return $this->json(['error' => 'Mode de paiement invalide.'], 422);
        try {
            $payment = (new Payment())->setNumber((string)($d['number'] ?? '') ?: 'REG-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3))))->setInvoice($invoice)->setMethod($method)->setAmount((string)($d['amount'] ?? 0))->setTransactionReference($d['transactionReference'] ?? null)->setStatus(PaymentStatus::VALIDATED);
            $invoice->registerPayment($payment); $em->persist($payment); $em->flush();
            return $this->json(['payment' => ['id' => $payment->getId(), 'number' => $payment->getNumber(), 'amount' => $payment->getAmount()], 'invoice' => $this->normalize($invoice)], 201);
        } catch (\DomainException $e) { return $this->json(['error' => $e->getMessage()], 422); }
    }

    #[Route('/payment-methods', methods: ['GET'])]
    public function methods(EntityManagerInterface $em): JsonResponse { return $this->json(['data' => array_map(fn(PaymentMethod $m) => ['id' => $m->getId(), 'code' => $m->getCode(), 'label' => $m->getLabel()], $em->getRepository(PaymentMethod::class)->findBy(['active' => true], ['label' => 'ASC']))]); }

    private function normalize(Invoice $i): array
    {
        return ['id' => $i->getId(), 'number' => $i->getInvoiceNumber(), 'date' => $i->getInvoiceDate()?->format('Y-m-d'), 'dueDate' => $i->getDueDate()?->format('Y-m-d'), 'status' => $i->getStatus()->value, 'total' => $i->getTotal(), 'paidAmount' => $i->getPaidAmount(), 'balanceDue' => $i->getBalanceDue(), 'customer' => ['id' => $i->getCustomer()?->getId(), 'name' => trim($i->getCustomer()?->getFirstname().' '.$i->getCustomer()?->getLastname())], 'repair' => ['id' => $i->getRepair()?->getId(), 'reference' => $i->getRepair()?->getReference(), 'vehicle' => $i->getRepair()?->getVehicle()?->getNumber()], 'items' => array_map(fn($x) => ['id' => $x->getId(), 'description' => $x->getDescription(), 'quantity' => $x->getQuantity(), 'unitPrice' => $x->getUnitPrice(), 'total' => $x->getTotal()], $i->getInvoiceItems()->toArray()), 'payments' => array_map(fn(Payment $p) => ['id' => $p->getId(), 'number' => $p->getNumber(), 'amount' => $p->getAmount(), 'method' => $p->getMethod()?->getLabel(), 'status' => $p->getStatus()->value, 'paidAt' => $p->getPaidAt()->format(DATE_ATOM)], $i->getPayments()->toArray())];
    }
}
