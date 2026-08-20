<?php

namespace App\Controller\App;

use App\Entity\Part;
use App\Entity\Quote;
use App\Entity\QuoteItem;
use App\Entity\Repair;
use App\Entity\ServiceCatalog;
use App\Enum\QuoteStatus;
use App\Repository\QuoteRepository;
use App\Repository\RepairRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app/quotes')]
final class AppQuoteController extends AbstractController
{
    #[Route('', name: 'app_quotes', methods: ['GET'])]
    public function index(Request $request, QuoteRepository $repository): Response
    {
        $search = trim($request->query->getString('search')); $status = $request->query->getString('status');
        $quotes = $repository->search($search, $status);
        return $this->render('quote/index.html.twig', ['quotes' => $quotes, 'search' => $search, 'status' => $status, 'statuses' => QuoteStatus::cases(), 'stats' => ['total' => count($quotes), 'draft' => count(array_filter($quotes, fn(Quote $q) => $q->getStatus() === QuoteStatus::DRAFT)), 'accepted' => count(array_filter($quotes, fn(Quote $q) => $q->getStatus() === QuoteStatus::ACCEPTED)), 'amount' => array_sum(array_map(fn(Quote $q) => (float)$q->getTotal(), $quotes))]]);
    }

    #[Route('/new', name: 'app_quote_new', methods: ['GET', 'POST'])]
    public function new(Request $request, RepairRepository $repairs, EntityManagerInterface $em): Response
    {
        $quote = new Quote();
        if ($request->isMethod('POST') && $this->isCsrfTokenValid('quote-form', $request->request->getString('_token'))) {
            if ($error = $this->hydrate($quote, $request, $em)) $this->addFlash('error', $error);
            else { $em->persist($quote); $em->flush(); $this->addFlash('success', 'Devis créé avec succès.'); return $this->redirectToRoute('app_quote_show', ['id' => $quote->getId()]); }
        }
        return $this->render('quote/new.html.twig', ['quote' => $quote, 'repairs' => $repairs->findBy([], ['date' => 'DESC'], 250)]);
    }

    #[Route('/{id}', name: 'app_quote_show', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function show(Quote $quote): Response { return $this->render('quote/show.html.twig', ['quote' => $quote, 'statuses' => QuoteStatus::cases()]); }

    #[Route('/{id}/status', name: 'app_quote_status', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function status(Quote $quote, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('quote-status-'.$quote->getId(), $request->request->getString('_token'))) throw $this->createAccessDeniedException();
        try { $status = QuoteStatus::from($request->request->getString('status')); }
        catch (\ValueError) { $this->addFlash('error', 'Statut invalide.'); return $this->redirectToRoute('app_quote_show', ['id' => $quote->getId()]); }
        if ($quote->getStatus() === QuoteStatus::ACCEPTED && $status !== QuoteStatus::ACCEPTED) $this->addFlash('error', 'Un devis accepté ne peut plus être rétrogradé.');
        else { $quote->setStatus($status); $em->flush(); $this->addFlash('success', 'Statut du devis mis à jour.'); }
        return $this->redirectToRoute('app_quote_show', ['id' => $quote->getId()]);
    }

    private function hydrate(Quote $quote, Request $request, EntityManagerInterface $em): ?string
    {
        $repair = $em->find(Repair::class, $request->request->getInt('repairId'));
        if (!$repair) return 'Ordre de réparation introuvable.';
        $quote->setRepair($repair)->setNumber(trim($request->request->getString('number')) ?: 'DEV-'.date('Ymd-His'));
        $valid = $request->request->getString('validUntil');
        if ($valid !== '') { try { $quote->setValidUntil(new \DateTimeImmutable($valid)); } catch (\Throwable) { return 'Date de validité invalide.'; } }
        $data = $request->request->all(); $descriptions = $data['description'] ?? []; $types = $data['type'] ?? []; $quantities = $data['quantity'] ?? []; $prices = $data['unitPrice'] ?? [];
        foreach ($descriptions as $i => $description) {
            $description = trim((string)$description); if ($description === '') continue;
            $quantity = max(.01, (float)($quantities[$i] ?? 1)); $price = max(0, (float)($prices[$i] ?? 0));
            $item = (new QuoteItem())->setType((string)($types[$i] ?? 'SERVICE'))->setDescription($description)->setQuantity((string)$quantity)->setUnitPrice((string)$price);
            $quote->addItem($item);
        }
        if ($quote->getItems()->isEmpty()) return 'Ajoutez au moins une ligne au devis.';
        $quote->recalculate(max(0, (float)$request->request->get('taxRate', 0)) / 100, max(0, (float)$request->request->get('discount', 0)));
        return null;
    }
}
