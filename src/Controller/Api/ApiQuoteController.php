<?php

namespace App\Controller\Api;

use App\Entity\Part;
use App\Entity\Quote;
use App\Entity\QuoteItem;
use App\Entity\Repair;
use App\Entity\ServiceCatalog;
use App\Enum\QuoteStatus;
use App\Repository\QuoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/quotes')]
final class ApiQuoteController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(Request $request, QuoteRepository $repository): JsonResponse { return $this->json(['data' => array_map($this->normalize(...), $repository->search(trim($request->query->getString('search')), $request->query->getString('status')))]); }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function show(Quote $quote): JsonResponse { return $this->json($this->normalize($quote)); }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        try { $d = $request->toArray(); } catch (\Throwable) { return $this->json(['error' => 'JSON invalide.'], 400); }
        $repair = $em->find(Repair::class, (int)($d['repairId'] ?? 0));
        if (!$repair) return $this->json(['error' => 'Ordre de réparation introuvable.'], 404);
        if (empty($d['items']) || !is_array($d['items'])) return $this->json(['error' => 'Une ligne au minimum est obligatoire.'], 422);
        $quote = (new Quote())->setRepair($repair)->setNumber(trim((string)($d['number'] ?? '')) ?: 'DEV-'.date('Ymd-His'));
        try { if (!empty($d['validUntil'])) $quote->setValidUntil(new \DateTimeImmutable((string)$d['validUntil'])); } catch (\Throwable) { return $this->json(['error' => 'Date de validité invalide.'], 422); }
        foreach ($d['items'] as $row) {
            $description = trim((string)($row['description'] ?? '')); if ($description === '') return $this->json(['error' => 'Chaque ligne doit avoir une description.'], 422);
            $item = (new QuoteItem())->setType((string)($row['type'] ?? 'SERVICE'))->setDescription($description)->setQuantity((string)max(.01, (float)($row['quantity'] ?? 1)))->setUnitPrice((string)max(0, (float)($row['unitPrice'] ?? 0)));
            if (!empty($row['partId'])) $item->setPart($em->find(Part::class, (int)$row['partId']));
            if (!empty($row['serviceId'])) $item->setService($em->find(ServiceCatalog::class, (int)$row['serviceId']));
            $quote->addItem($item);
        }
        $quote->recalculate(max(0, (float)($d['taxRate'] ?? 0)) / 100, max(0, (float)($d['discount'] ?? 0)));
        $em->persist($quote); $em->flush(); return $this->json($this->normalize($quote), 201);
    }

    #[Route('/{id}/status', requirements: ['id' => '\\d+'], methods: ['PATCH'])]
    public function status(Quote $quote, Request $request, EntityManagerInterface $em): JsonResponse
    {
        try { $status = QuoteStatus::from(strtoupper((string)($request->toArray()['status'] ?? ''))); }
        catch (\Throwable) { return $this->json(['error' => 'Statut invalide.'], 422); }
        if ($quote->getStatus() === QuoteStatus::ACCEPTED && $status !== QuoteStatus::ACCEPTED) return $this->json(['error' => 'Un devis accepté ne peut plus être modifié.'], 409);
        $quote->setStatus($status); $em->flush(); return $this->json($this->normalize($quote));
    }

    #[Route('/{id}', requirements: ['id' => '\\d+'], methods: ['DELETE'])]
    public function delete(Quote $quote, EntityManagerInterface $em): JsonResponse
    {
        if ($quote->getStatus() !== QuoteStatus::DRAFT) return $this->json(['error' => 'Seul un brouillon peut être supprimé.'], 409);
        $em->remove($quote); $em->flush(); return $this->json(null, 204);
    }

    private function normalize(Quote $q): array
    {
        return ['id' => $q->getId(), 'number' => $q->getNumber(), 'status' => $q->getStatus()->value, 'createdAt' => $q->getCreatedAt()->format(DATE_ATOM), 'validUntil' => $q->getValidUntil()?->format('Y-m-d'), 'acceptedAt' => $q->getAcceptedAt()?->format(DATE_ATOM), 'repair' => ['id' => $q->getRepair()?->getId(), 'reference' => $q->getRepair()?->getReference(), 'vehicle' => $q->getRepair()?->getVehicle()?->getNumber()], 'subtotal' => $q->getSubtotal(), 'discount' => $q->getDiscount(), 'tax' => $q->getTax(), 'total' => $q->getTotal(), 'items' => array_map(fn(QuoteItem $i) => ['id' => $i->getId(), 'type' => $i->getType(), 'description' => $i->getDescription(), 'quantity' => $i->getQuantity(), 'unitPrice' => $i->getUnitPrice(), 'total' => $i->getTotal(), 'partId' => $i->getPart()?->getId(), 'serviceId' => $i->getService()?->getId()], $q->getItems()->toArray())];
    }
}
