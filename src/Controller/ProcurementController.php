<?php

namespace App\Controller;

use App\Entity\Part;
use App\Entity\PurchaseOrder;
use App\Entity\PurchaseOrderItem;
use App\Entity\Supplier;
use App\Entity\Warehouse;
use App\Enum\PurchaseOrderStatus;
use App\Service\StockService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/procurement')]
final class ProcurementController extends AbstractController
{
    #[Route('/suppliers', methods: ['GET'])]
    public function suppliers(EntityManagerInterface $em): JsonResponse
    {
        return $this->json(['data' => array_map(fn (Supplier $s) => ['id' => $s->getId(), 'companyName' => $s->getCompanyName(), 'contactName' => $s->getContactName(), 'phone' => $s->getPhone(), 'email' => $s->getEmail()], $em->getRepository(Supplier::class)->findBy([], ['companyName' => 'ASC']))]);
    }

    #[Route('/suppliers', methods: ['POST'])]
    public function createSupplier(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        if (empty($d['companyName'])) return $this->json(['error' => 'La raison sociale est obligatoire.'], 422);
        $supplier = (new Supplier())->setCompanyName($d['companyName'])->setContactName($d['contactName'] ?? null)
            ->setPhone($d['phone'] ?? null)->setEmail($d['email'] ?? null)->setAddress($d['address'] ?? null)
            ->setTaxNumber($d['taxNumber'] ?? null)->setStatNumber($d['statNumber'] ?? null);
        $em->persist($supplier); $em->flush();
        return $this->json(['id' => $supplier->getId()], 201);
    }

    #[Route('/warehouses', methods: ['GET'])]
    public function warehouses(EntityManagerInterface $em): JsonResponse
    {
        return $this->json(['data' => array_map(fn (Warehouse $w) => ['id' => $w->getId(), 'code' => $w->getCode(), 'name' => $w->getName(), 'location' => $w->getLocation()], $em->getRepository(Warehouse::class)->findAll())]);
    }

    #[Route('/warehouses', methods: ['POST'])]
    public function createWarehouse(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        if (empty($d['code']) || empty($d['name'])) return $this->json(['error' => 'Code et nom obligatoires.'], 422);
        $warehouse = (new Warehouse())->setCode($d['code'])->setName($d['name'])->setLocation($d['location'] ?? null);
        $em->persist($warehouse); $em->flush();
        return $this->json(['id' => $warehouse->getId()], 201);
    }

    #[Route('/purchase-orders', methods: ['POST'])]
    public function createPurchaseOrder(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $d = $request->toArray();
        $supplier = $em->find(Supplier::class, (int) ($d['supplierId'] ?? 0));
        if (!$supplier) return $this->json(['error' => 'Fournisseur introuvable.'], 404);
        if (empty($d['items']) || !is_array($d['items'])) return $this->json(['error' => 'La commande doit contenir des lignes.'], 422);
        $order = (new PurchaseOrder())->setNumber($d['number'] ?? ('PO-'.date('YmdHis')))->setSupplier($supplier);
        if (!empty($d['expectedAt'])) $order->setExpectedAt(new \DateTimeImmutable($d['expectedAt']));
        foreach ($d['items'] as $row) {
            $part = $em->find(Part::class, (int) ($row['partId'] ?? 0));
            if (!$part) return $this->json(['error' => 'Une pièce commandée est introuvable.'], 404);
            $order->addItem((new PurchaseOrderItem())->setPart($part)->setQuantity((string) ($row['quantity'] ?? 0))->setUnitPrice((string) ($row['unitPrice'] ?? 0)));
        }
        $order->recalculate(); $em->persist($order); $em->flush();
        return $this->json(['id' => $order->getId(), 'number' => $order->getNumber(), 'total' => $order->getTotal()], 201);
    }

    #[Route('/purchase-orders/{id}/receive', methods: ['POST'])]
    public function receive(PurchaseOrder $order, Request $request, EntityManagerInterface $em, StockService $stockService): JsonResponse
    {
        $d = $request->toArray();
        $warehouse = $em->find(Warehouse::class, (int) ($d['warehouseId'] ?? 0));
        if (!$warehouse) return $this->json(['error' => 'Magasin introuvable.'], 404);
        $quantities = $d['items'] ?? [];
        foreach ($order->getItems() as $item) {
            $received = (float) ($quantities[(string) $item->getId()] ?? $quantities[$item->getId()] ?? 0);
            if ($received <= 0) continue;
            try { $item->setReceivedQuantity(number_format((float) $item->getReceivedQuantity() + $received, 2, '.', '')); }
            catch (\DomainException $e) { return $this->json(['error' => $e->getMessage()], 422); }
            $stockService->handleMovement($item->getPart(), 'in', $received, 'Réception '.$order->getNumber(), $warehouse);
        }
        $complete = true; foreach ($order->getItems() as $item) if ((float) $item->getReceivedQuantity() < (float) $item->getQuantity()) $complete = false;
        $order->setStatus($complete ? PurchaseOrderStatus::RECEIVED : PurchaseOrderStatus::PARTIALLY_RECEIVED);
        $em->flush();
        return $this->json(['id' => $order->getId(), 'status' => $order->getStatus()->value]);
    }
}
