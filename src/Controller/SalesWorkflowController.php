<?php

namespace App\Controller;

use App\Entity\Invoice;
use App\Entity\Part;
use App\Entity\Payment;
use App\Entity\PaymentMethod;
use App\Entity\Quote;
use App\Entity\QuoteItem;
use App\Entity\Repair;
use App\Entity\ServiceCatalog;
use App\Enum\PaymentStatus;
use App\Enum\QuoteStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/sales')]
final class SalesWorkflowController extends AbstractController
{
    #[Route('/services', methods: ['GET'])]
    public function services(EntityManagerInterface $em): JsonResponse
    {
        return $this->json(['data' => array_map(fn (ServiceCatalog $s) => [
            'id' => $s->getId(), 'code' => $s->getCode(), 'name' => $s->getName(),
            'category' => $s->getCategory(), 'referencePrice' => $s->getReferencePrice(), 'active' => $s->isActive(),
        ], $em->getRepository(ServiceCatalog::class)->findBy([], ['name' => 'ASC']))]);
    }

    #[Route('/services', methods: ['POST'])]
    public function createService(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        if (empty($d['code']) || empty($d['name'])) return $this->json(['error' => 'Code et désignation obligatoires.'], 422);
        $service = (new ServiceCatalog())->setCode($d['code'])->setName($d['name'])->setCategory($d['category'] ?? null)
            ->setReferencePrice((string) ($d['referencePrice'] ?? '0'))->setEstimatedMinutes(isset($d['estimatedMinutes']) ? (int) $d['estimatedMinutes'] : null);
        $em->persist($service); $em->flush();
        return $this->json(['id' => $service->getId()], 201);
    }

    #[Route('/quotes', methods: ['POST'])]
    public function createQuote(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        $repair = $em->find(Repair::class, (int) ($d['repairId'] ?? 0));
        if (!$repair) return $this->json(['error' => 'Ordre de réparation introuvable.'], 404);
        if (empty($d['items']) || !is_array($d['items'])) return $this->json(['error' => 'Le devis doit contenir au moins une ligne.'], 422);
        $quote = (new Quote())->setNumber($d['number'] ?? ('DEV-'.date('YmdHis')))->setRepair($repair);
        if (!empty($d['validUntil'])) $quote->setValidUntil(new \DateTimeImmutable($d['validUntil']));
        foreach ($d['items'] as $row) {
            $item = (new QuoteItem())->setType((string) ($row['type'] ?? 'SERVICE'))
                ->setDescription((string) ($row['description'] ?? ''))->setQuantity((string) ($row['quantity'] ?? 1))
                ->setUnitPrice((string) ($row['unitPrice'] ?? 0));
            if (!empty($row['partId'])) $item->setPart($em->find(Part::class, (int) $row['partId']));
            if (!empty($row['serviceId'])) $item->setService($em->find(ServiceCatalog::class, (int) $row['serviceId']));
            $quote->addItem($item);
        }
        $quote->recalculate((float) ($d['taxRate'] ?? 0), (float) ($d['discount'] ?? 0));
        $em->persist($quote); $em->flush();
        return $this->json(['id' => $quote->getId(), 'number' => $quote->getNumber(), 'total' => $quote->getTotal()], 201);
    }

    #[Route('/quotes/{id}/status', methods: ['PATCH'])]
    public function quoteStatus(Quote $quote, Request $request, EntityManagerInterface $em): JsonResponse
    {
        try { $status = QuoteStatus::from(strtoupper((string) ($request->toArray()['status'] ?? ''))); }
        catch (\ValueError) { return $this->json(['error' => 'Statut de devis invalide.'], 422); }
        if ($quote->getStatus() === QuoteStatus::ACCEPTED && $status !== QuoteStatus::ACCEPTED) return $this->json(['error' => 'Un devis accepté ne peut plus changer de statut.'], 409);
        $quote->setStatus($status); $em->flush();
        return $this->json(['id' => $quote->getId(), 'status' => $status->value]);
    }

    #[Route('/payment-methods', methods: ['GET'])]
    public function paymentMethods(EntityManagerInterface $em): JsonResponse
    {
        return $this->json(['data' => array_map(fn (PaymentMethod $m) => ['id' => $m->getId(), 'code' => $m->getCode(), 'label' => $m->getLabel()], $em->getRepository(PaymentMethod::class)->findBy(['active' => true]))]);
    }

    #[Route('/payment-methods', methods: ['POST'])]
    public function createPaymentMethod(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        if (empty($d['code']) || empty($d['label'])) return $this->json(['error' => 'Code et libellé obligatoires.'], 422);
        $method = (new PaymentMethod())->setCode($d['code'])->setLabel($d['label']);
        $em->persist($method); $em->flush();
        return $this->json(['id' => $method->getId()], 201);
    }

    #[Route('/invoices/{id}/payments', methods: ['POST'])]
    public function pay(Invoice $invoice, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        $method = $em->find(PaymentMethod::class, (int) ($d['methodId'] ?? 0));
        if (!$method || !$method->isActive()) return $this->json(['error' => 'Mode de paiement invalide.'], 422);
        try {
            $payment = (new Payment())->setNumber($d['number'] ?? ('PAY-'.date('YmdHis')))->setInvoice($invoice)
                ->setMethod($method)->setAmount((string) ($d['amount'] ?? 0))->setTransactionReference($d['transactionReference'] ?? null)
                ->setStatus(PaymentStatus::VALIDATED);
            $invoice->registerPayment($payment);
        } catch (\DomainException $e) { return $this->json(['error' => $e->getMessage()], 422); }
        $em->persist($payment); $em->flush();
        return $this->json(['id' => $payment->getId(), 'invoiceStatus' => $invoice->getStatus()->value, 'balanceDue' => $invoice->getBalanceDue()], 201);
    }
}
