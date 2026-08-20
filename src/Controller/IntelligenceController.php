<?php

namespace App\Controller;

use App\Service\ReportingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/intelligence')]
final class IntelligenceController extends AbstractController
{
    public function __construct(private readonly ReportingService $reporting) {}

    #[Route('/search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        return $this->json(['query' => $request->query->getString('q'), 'results' => $this->reporting->globalSearch($request->query->getString('q'))]);
    }

    #[Route('/customers/{id}/history', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function customer(int $id): JsonResponse { return $this->historyResponse($this->reporting->customerHistory($id)); }

    #[Route('/vehicles/{id}/history', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function vehicle(int $id): JsonResponse { return $this->historyResponse($this->reporting->vehicleHistory($id)); }

    #[Route('/employees/{id}/history', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function employee(int $id, Request $request): JsonResponse
    {
        return $this->historyResponse($this->reporting->employeeHistory($id, $request->query->get('dateFrom'), $request->query->get('dateTo')));
    }

    #[Route('/repairs/{id}/timeline', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function repair(int $id): JsonResponse { return $this->historyResponse($this->reporting->repairTimeline($id)); }

    #[Route('/stock/history', methods: ['GET'])]
    public function stock(Request $request): JsonResponse { return $this->json(['data' => $this->reporting->stockHistory($request->query->all())]); }

    #[Route('/dashboard', methods: ['GET'])]
    public function dashboard(Request $request): JsonResponse
    {
        return $this->json($this->reporting->dashboard($request->query->get('dateFrom'), $request->query->get('dateTo')));
    }

    private function historyResponse(array $data): JsonResponse
    {
        return $data ? $this->json($data) : $this->json(['error' => 'Ressource introuvable.'], 404);
    }
}
