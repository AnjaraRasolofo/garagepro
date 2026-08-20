<?php

namespace App\Service;

use App\Entity\Invoice;
use App\Entity\InvoiceItem;
use App\Entity\Repair;
use App\Enum\InvoiceStatus;
use Doctrine\ORM\EntityManagerInterface;

class InvoiceService
{
    public function __construct(
        private EntityManagerInterface $em
    ) {}

    // invoice created from Repair - Création de facture à partir de la réparation
    public function createFromRepair(Repair $repair): Invoice
    {
        if ($repair->getInvoice()) {
            throw new \DomainException('Une facture existe déjà pour cette réparation.');
        }

        $invoice = new Invoice();

        $invoice->setRepair($repair);
        $invoice->setCustomer($repair->getVehicle()->getCustomer());
        $invoice->setInvoiceDate(new \DateTime());
        $invoice->setDueDate((new \DateTime())->modify('+15 days'));
        $invoice->setStatus(InvoiceStatus::ISSUED);

        // numéro facture simple
        $invoice->setInvoiceNumber('INV-' . time());

        $total = 0;

        $invoice->setRepair($repair);
        $repair->setInvoice($invoice);

        foreach ($repair->getRepairLines() as $repairItem) {
            $item = new InvoiceItem();
            $item->setInvoice($invoice);
            $item->setDescription($repairItem->getCustomTitle() ?? 'Intervention');
            $item->setQuantity(1);
            $item->setUnitPrice($repairItem->getTotal());

            //$lineTotal = $repairItem->getQuantity() * $repairItem->getPrice();
            $item->setTotal($repairItem->getTotal());

            $total += $repairItem->getTotal();

            $invoice->addInvoiceItem($item);
            $this->em->persist($item);
        }

        $invoice->setTotal($total);

        $this->em->persist($invoice);
        $this->em->flush();

        return $invoice;
    }

    // invoice created from parts - Création de la facture à partir d'une vente directe de pièces de rechange
}
