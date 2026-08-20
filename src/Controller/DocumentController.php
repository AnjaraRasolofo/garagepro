<?php

namespace App\Controller;

use App\Entity\Customer;
use App\Entity\Document;
use App\Entity\Repair;
use App\Entity\User;
use App\Entity\Vehicle;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

#[Route('/api/documents')]
final class DocumentController extends AbstractController
{
    private const ALLOWED_MIME_TYPES = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];

    #[Route('', methods: ['POST'])]
    public function upload(Request $request, EntityManagerInterface $em, SluggerInterface $slugger): JsonResponse
    {
        $file = $request->files->get('file');
        if (!$file) return $this->json(['error' => 'Le fichier est obligatoire.'], 422);
        if (!in_array($file->getMimeType(), self::ALLOWED_MIME_TYPES, true)) return $this->json(['error' => 'Format de fichier non autorisé.'], 422);
        if ($file->getSize() > 10 * 1024 * 1024) return $this->json(['error' => 'Le fichier dépasse 10 Mo.'], 422);
        $originalName = $file->getClientOriginalName();
        $mimeType = $file->getMimeType();
        $size = $file->getSize();
        $baseName = (string) $slugger->slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $fileName = $baseName.'-'.bin2hex(random_bytes(8)).'.'.($file->guessExtension() ?: 'bin');
        $directory = $this->getParameter('kernel.project_dir').'/var/uploads';
        $file->move($directory, $fileName);

        $document = (new Document())->setName($originalName)
            ->setDocumentType((string) $request->request->get('documentType', 'OTHER'))
            ->setPath('var/uploads/'.$fileName)->setMimeType($mimeType)->setSize($size)
            ->setDescription($request->request->get('description'));
        if ($id = $request->request->getInt('customerId')) $document->setCustomer($em->find(Customer::class, $id));
        if ($id = $request->request->getInt('vehicleId')) $document->setVehicle($em->find(Vehicle::class, $id));
        if ($id = $request->request->getInt('repairId')) $document->setRepair($em->find(Repair::class, $id));
        $user = $this->getUser(); if ($user instanceof User) $document->setUploadedBy($user);
        $em->persist($document); $em->flush();
        return $this->json(['id' => $document->getId(), 'name' => $document->getName(), 'type' => $document->getDocumentType()], 201);
    }
}
