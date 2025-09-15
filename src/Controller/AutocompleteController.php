<?php

namespace App\Controller;

use App\Repository\UserRepository;
use App\Repository\ServiceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/autocomplete/service')]
class AutocompleteController extends AbstractController
{
    private UserRepository $userRepository;
    private ServiceRepository $serviceRepository;

    public function __construct(UserRepository $userRepository, ServiceRepository $serviceRepository)
    {
        $this->userRepository = $userRepository;
        $this->serviceRepository = $serviceRepository;
    }

    #[Route('/{serviceId}/default-user', name: 'autocomplete_default_user', methods: ['GET'])]
    public function getDefaultUser(int $serviceId): JsonResponse
    {
        $service = $this->serviceRepository->find($serviceId);
        if (!$service) {
            return new JsonResponse(['success' => false, 'message' => 'Service non trouvé'], 404);
        }

        $user = $this->userRepository->findOneActiveUserByService($service);
        if (!$user) {
            return new JsonResponse(['success' => false, 'message' => 'Aucun utilisateur actif trouvé pour ce service']);
        }

        return new JsonResponse([
            'success' => true,
            'user' => [
                'id' => $user->getId(),
                'nom_complet' => $user->getNomComplet(),
                'service' => $service->getNom(),
            ],
        ]);
    }
}
