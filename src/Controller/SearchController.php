<?php

namespace App\Controller;

use App\Repository\CourrierRepository;
use App\Repository\HistoriqueRepository;
use App\Repository\TacheRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/search')]
class SearchController extends AbstractController
{
    #[Route('/', name: 'app_search_index', methods: ['GET', 'POST'])]
    public function index(
        Request $request,
        CourrierRepository $courrierRepository,
        HistoriqueRepository $historiqueRepository,
        TacheRepository $tacheRepository
    ): Response {
        $query = $request->query->get('q', '');
        $type = $request->query->get('type', 'all');
        $dateFrom = $request->query->get('date_from', '');
        $dateTo = $request->query->get('date_to', '');
        $status = $request->query->get('status', '');
        $typeCourrier = $request->query->get('typeCourrier', '');

        $results = [
            'courriers' => [],
            'historiques' => [],
            'taches' => []
        ];

        $totalResults = 0;

        if (!empty($query) || !empty($dateFrom) || !empty($dateTo) || !empty($status)) {
            // Search in Courriers
            if ($type === 'all' || $type === 'courriers') {
                $courrierQuery = $courrierRepository->createQueryBuilder('c')
                    ->leftJoin('c.service', 's')
                    ->leftJoin('c.categorie', 'cat')
                    ->leftJoin('c.assigneA', 'u');

                if (!empty($query)) {
$courrierQuery->andWhere('c.reference LIKE :query OR s.nom LIKE :query OR cat.nom LIKE :query')
                        ->setParameter('query', '%' . $query . '%');
                }
                if (!empty($dateFrom)) {
                    $courrierQuery->andWhere('c.date >= :dateFrom')
                        ->setParameter('dateFrom', new \DateTime($dateFrom));
                }
                if (!empty($dateTo)) {
                    $courrierQuery->andWhere('c.date <= :dateTo')
                        ->setParameter('dateTo', new \DateTime($dateTo . ' 23:59:59'));
                }
                if (!empty($typeCourrier)) {
                    $courrierQuery->andWhere('c.typeCourrier = :typeCourrier')
                        ->setParameter('typeCourrier', $typeCourrier);
                }

                if (!empty($dateFrom)) {
                    $courrierQuery->andWhere('c.date >= :dateFrom')
                        ->setParameter('dateFrom', new \DateTime($dateFrom));
                }

                if (!empty($dateTo)) {
                    $courrierQuery->andWhere('c.date <= :dateTo')
                        ->setParameter('dateTo', new \DateTime($dateTo . ' 23:59:59'));
                }

                if (!empty($status)) {
                    $courrierQuery->andWhere('c.statut = :status')
                        ->setParameter('status', $status);
                }

                $results['courriers'] = $courrierQuery->getQuery()->getResult();
                $totalResults += count($results['courriers']);
            }

            // Search in Historiques
            if ($type === 'all' || $type === 'historiques') {
                $historiqueQuery = $historiqueRepository->createQueryBuilder('h')
                    ->leftJoin('h.courrier', 'c')
                    ->leftJoin('h.utilisateur', 'u');

                if (!empty($query)) {
$historiqueQuery->andWhere('h.action LIKE :query OR c.reference LIKE :query OR u.prenom LIKE :query OR u.nom LIKE :query')
                        ->setParameter('query', '%' . $query . '%');
                }

                if (!empty($dateFrom)) {
                    $historiqueQuery->andWhere('h.date >= :dateFrom')
                        ->setParameter('dateFrom', new \DateTime($dateFrom));
                }

                if (!empty($dateTo)) {
                    $historiqueQuery->andWhere('h.date <= :dateTo')
                        ->setParameter('dateTo', new \DateTime($dateTo . ' 23:59:59'));
                }

                $results['historiques'] = $historiqueQuery->getQuery()->getResult();
                $totalResults += count($results['historiques']);
            }

            // Search in Taches
            if ($type === 'all' || $type === 'taches') {
                $tacheQuery = $tacheRepository->createQueryBuilder('t')
                    ->leftJoin('t.courrier', 'c')
                    ->leftJoin('t.assigneA', 'u');

                if (!empty($query)) {
$tacheQuery->andWhere('t.titre LIKE :query OR t.description LIKE :query OR c.reference LIKE :query OR u.prenom LIKE :query OR u.nom LIKE :query')
                        ->setParameter('query', '%' . $query . '%');
                }

                if (!empty($dateFrom)) {
                    $tacheQuery->andWhere('t.dateCreation >= :dateFrom')
                        ->setParameter('dateFrom', new \DateTime($dateFrom));
                }

                if (!empty($dateTo)) {
                    $tacheQuery->andWhere('t.dateCreation <= :dateTo')
                        ->setParameter('dateTo', new \DateTime($dateTo . ' 23:59:59'));
                }

                if (!empty($status)) {
                    $tacheQuery->andWhere('t.statut = :status')
                        ->setParameter('status', $status);
                }

                $results['taches'] = $tacheQuery->getQuery()->getResult();
                $totalResults += count($results['taches']);
            }
        }

        return $this->render('search/index.html.twig', [
            'query' => $query,
            'type' => $type,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'status' => $status,
            'results' => $results,
            'totalResults' => $totalResults,
        ]);
    }

    #[Route('/advanced', name: 'app_search_advanced', methods: ['GET', 'POST'])]
    public function advanced(
        Request $request,
        CourrierRepository $courrierRepository,
        HistoriqueRepository $historiqueRepository,
        TacheRepository $tacheRepository
    ): Response {
        // Advanced search with more filters
        $criteria = [
            'reference' => $request->query->get('reference', ''),
            'titre' => $request->query->get('titre', ''),
            'service' => $request->query->get('service', ''),
            'categorie' => $request->query->get('categorie', ''),
            'statut' => $request->query->get('statut', ''),
            'dateFrom' => $request->query->get('date_from', ''),
            'dateTo' => $request->query->get('date_to', ''),
            'utilisateur' => $request->query->get('utilisateur', ''),
        ];

        $results = [];

        if ($request->isMethod('POST') || $request->query->count() > 0) {
            $query = $courrierRepository->createQueryBuilder('c')
                ->leftJoin('c.service', 's')
                ->leftJoin('c.categorie', 'cat')
                ->leftJoin('c.assigneA', 'u');

            if (!empty($criteria['reference'])) {
                $query->andWhere('c.reference LIKE :reference')
                    ->setParameter('reference', '%' . $criteria['reference'] . '%');
            }

if (!empty($criteria['titre'])) {
                // Le champ titre n'existe pas dans Courrier, on remplace par le champ reference
                $query->andWhere('c.reference LIKE :titre')
                    ->setParameter('titre', '%' . $criteria['titre'] . '%');
            }

            if (!empty($criteria['service'])) {
                $query->andWhere('s.id = :service')
                    ->setParameter('service', $criteria['service']);
            }

            if (!empty($criteria['categorie'])) {
                $query->andWhere('cat.id = :categorie')
                    ->setParameter('categorie', $criteria['categorie']);
            }

            if (!empty($criteria['statut'])) {
                $query->andWhere('c.statut = :statut')
                    ->setParameter('statut', $criteria['statut']);
            }

            if (!empty($criteria['dateFrom'])) {
                $query->andWhere('c.date >= :dateFrom')
                    ->setParameter('dateFrom', new \DateTime($criteria['dateFrom']));
            }

            if (!empty($criteria['dateTo'])) {
                $query->andWhere('c.date <= :dateTo')
                    ->setParameter('dateTo', new \DateTime($criteria['dateTo'] . ' 23:59:59'));
            }

            if (!empty($criteria['utilisateur'])) {
                $query->andWhere('u.id = :utilisateur')
                    ->setParameter('utilisateur', $criteria['utilisateur']);
            }

            $results = $query->getQuery()->getResult();
        }

        return $this->render('search/advanced.html.twig', [
            'criteria' => $criteria,
            'results' => $results,
        ]);
    }
}
