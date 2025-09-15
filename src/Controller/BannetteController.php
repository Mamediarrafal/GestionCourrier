<?php

namespace App\Controller;

use App\Repository\CourrierRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Workflow\Registry;

class BannetteController extends AbstractController
{
    private $workflowRegistry;

    public function __construct(Registry $workflowRegistry)
    {
        $this->workflowRegistry = $workflowRegistry;
    }

    #[Route('/bannette/circuit-avis', name: 'app_bannette_circuit_avis')]
    public function circuitAvis(CourrierRepository $courrierRepository): Response
    {
        // Récupérer les courriers qui existent déjà pour la bannette de circuit d'avis
        // Exemple : filtrer par un statut ou autre critère métier
        // Ici on peut filtrer par un statut qui correspond à la validation en cours
        $courriersCircuitAvis = $courrierRepository->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', 'en validation')
            ->getQuery()
            ->getResult();

        // Pour chaque courrier, récupérer les transitions possibles
        $courriersWithTransitions = [];
        foreach ($courriersCircuitAvis as $courrier) {
            $workflow = $this->workflowRegistry->get($courrier, 'courrier_validation');
            $transitions = $workflow->getEnabledTransitions($courrier);
            $courriersWithTransitions[] = [
                'courrier' => $courrier,
                'transitions' => $transitions,
            ];
        }

        return $this->render('bannette/circuit_avis.html.twig', [
            'courriersWithTransitions' => $courriersWithTransitions,
        ]);
    }
}
