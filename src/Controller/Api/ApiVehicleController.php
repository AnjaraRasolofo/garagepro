<?php

namespace App\Controller\Api;

use App\Entity\Vehicle;
use App\Repository\CustomerRepository;
use App\Repository\VehicleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/vehicles')]
final class ApiVehicleController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(Request $request, VehicleRepository $repository): JsonResponse
    {
        $page = max(1, $request->query->getInt('page', 1));
        $limit = min(100, max(1, $request->query->getInt('limit', 20)));
        $result = $repository->findPaginatedWithSearch($page, $limit, trim($request->query->getString('search')));
        return $this->json([
            'data' => array_map(fn (Vehicle $v) => $this->normalize($v), $result['data']),
            'pagination' => ['page' => $page, 'limit' => $limit, 'total' => $result['total'], 'pages' => max(1, (int) ceil($result['total'] / $limit))],
        ]);
    }

    #[Route('/customer/{id}', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function byCustomer(int $id, VehicleRepository $repository): JsonResponse
    {
        return $this->json(array_map(fn (Vehicle $v) => $this->normalize($v), $repository->findActiveByCustomer($id)));
    }

    #[Route('/{id}', methods: ['GET'], requirements: ['id' => '\\d+'])]
    public function show(int $id, VehicleRepository $repository): JsonResponse
    {
        $vehicle = $repository->find($id);
        if (!$vehicle) { return $this->json(['error' => 'Véhicule introuvable.'], Response::HTTP_NOT_FOUND); }
        $data = $this->normalize($vehicle);
        $data['repairs'] = array_map(static fn ($r) => ['id' => $r->getId(), 'reference' => method_exists($r, 'getReference') ? $r->getReference() : null, 'status' => $r->getStatus(), 'date' => $r->getDate()?->format('Y-m-d')], $vehicle->getRepairs()->toArray());
        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(Request $request, CustomerRepository $customers, ValidatorInterface $validator, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) { return $this->json(['error' => 'Corps JSON invalide.'], Response::HTTP_BAD_REQUEST); }
        $vehicle = new Vehicle();
        $error = $this->hydrate($vehicle, $data, $customers);
        if ($error) { return $error; }
        if ($response = $this->validationResponse($vehicle, $validator)) { return $response; }
        $em->persist($vehicle); $em->flush();
        return $this->json($this->normalize($vehicle), Response::HTTP_CREATED);
    }

    #[Route('/{id}', methods: ['PUT', 'PATCH'], requirements: ['id' => '\\d+'])]
    public function edit(int $id, Request $request, VehicleRepository $vehicles, CustomerRepository $customers, ValidatorInterface $validator, EntityManagerInterface $em): JsonResponse
    {
        $vehicle = $vehicles->find($id);
        if (!$vehicle) { return $this->json(['error' => 'Véhicule introuvable.'], Response::HTTP_NOT_FOUND); }
        if ($vehicle->isArchived()) { return $this->json(['error' => 'Un véhicule archivé doit être restauré avant modification.'], Response::HTTP_CONFLICT); }
        $data = json_decode($request->getContent(), true);
        if (!is_array($data)) { return $this->json(['error' => 'Corps JSON invalide.'], Response::HTTP_BAD_REQUEST); }
        $error = $this->hydrate($vehicle, $data, $customers, $request->isMethod('PATCH'));
        if ($error) { return $error; }
        if ($response = $this->validationResponse($vehicle, $validator)) { return $response; }
        $em->flush();
        return $this->json($this->normalize($vehicle));
    }

    #[Route('/{id}', methods: ['DELETE'], requirements: ['id' => '\\d+'])]
    public function archive(int $id, VehicleRepository $repository, EntityManagerInterface $em): JsonResponse
    {
        $vehicle = $repository->find($id);
        if (!$vehicle) { return $this->json(['error' => 'Véhicule introuvable.'], Response::HTTP_NOT_FOUND); }
        if (!$vehicle->isArchived()) { $vehicle->archive(); $em->flush(); }
        return $this->json(['message' => 'Le véhicule a été archivé sans suppression définitive.']);
    }

    #[Route('/{id}/restore', methods: ['PATCH'], requirements: ['id' => '\\d+'])]
    public function restore(int $id, VehicleRepository $repository, EntityManagerInterface $em): JsonResponse
    {
        $vehicle = $repository->find($id);
        if (!$vehicle) { return $this->json(['error' => 'Véhicule introuvable.'], Response::HTTP_NOT_FOUND); }
        $vehicle->restore(); $em->flush();
        return $this->json($this->normalize($vehicle));
    }

    private function hydrate(Vehicle $v, array $d, CustomerRepository $customers, bool $partial = false): ?JsonResponse
    {
        foreach (['brand', 'model', 'number', 'year', 'customerId'] as $field) {
            if (!$partial && (!isset($d[$field]) || $d[$field] === '')) { return $this->json(['error' => "Le champ $field est obligatoire."], Response::HTTP_BAD_REQUEST); }
        }
        if (array_key_exists('customerId', $d)) {
            $customer = $customers->find((int) $d['customerId']);
            if (!$customer || $customer->isArchived()) { return $this->json(['error' => 'Client actif introuvable.'], Response::HTTP_NOT_FOUND); }
            $v->setCustomer($customer);
        }
        if (array_key_exists('brand', $d)) $v->setBrand((string) $d['brand']);
        if (array_key_exists('model', $d)) $v->setModel((string) $d['model']);
        if (array_key_exists('number', $d)) $v->setNumber((string) $d['number']);
        if (array_key_exists('year', $d)) $v->setYear((int) $d['year']);
        if (array_key_exists('color', $d)) $v->setColor($d['color']);
        if (array_key_exists('fuelType', $d)) $v->setFuelType($d['fuelType']);
        if (array_key_exists('mileage', $d)) $v->setMileage(null === $d['mileage'] ? null : (int) $d['mileage']);
        if (array_key_exists('vin', $d)) $v->setVin($d['vin']);
        if (array_key_exists('engineNumber', $d)) $v->setEngineNumber($d['engineNumber']);
        if (array_key_exists('status', $d)) $v->setStatus($d['status']);
        try {
            if (array_key_exists('insuranceExpiryDate', $d)) $v->setInsuranceExpiryDate($d['insuranceExpiryDate'] ? new \DateTime($d['insuranceExpiryDate']) : null);
            if (array_key_exists('lastServiceDate', $d)) $v->setLastServiceDate($d['lastServiceDate'] ? new \DateTime($d['lastServiceDate']) : null);
        } catch (\Exception) { return $this->json(['error' => 'Format de date invalide, utilisez YYYY-MM-DD.'], Response::HTTP_BAD_REQUEST); }
        return null;
    }

    private function validationResponse(Vehicle $vehicle, ValidatorInterface $validator): ?JsonResponse
    {
        $violations = $validator->validate($vehicle);
        if (count($violations) === 0) return null;
        $errors = []; foreach ($violations as $violation) $errors[$violation->getPropertyPath()][] = $violation->getMessage();
        return $this->json(['error' => 'Données invalides.', 'violations' => $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    private function normalize(Vehicle $v): array
    {
        return ['id' => $v->getId(), 'brand' => $v->getBrand(), 'model' => $v->getModel(), 'number' => $v->getNumber(), 'year' => $v->getYear(), 'color' => $v->getColor(), 'fuelType' => $v->getFuelType(), 'mileage' => $v->getMileage(), 'vin' => $v->getVin(), 'engineNumber' => $v->getEngineNumber(), 'insuranceExpiryDate' => $v->getInsuranceExpiryDate()?->format('Y-m-d'), 'lastServiceDate' => $v->getLastServiceDate()?->format('Y-m-d'), 'status' => $v->getStatus(), 'archivedAt' => $v->getArchivedAt()?->format(DATE_ATOM), 'customer' => $v->getCustomer() ? ['id' => $v->getCustomer()->getId(), 'firstname' => $v->getCustomer()->getFirstname(), 'lastname' => $v->getCustomer()->getLastname()] : null];
    }
}
