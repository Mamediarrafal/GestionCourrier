<?php

namespace App\Controller;

use App\Repository\CourrierRepository;
use App\Repository\DossierRepository;
use App\Repository\TacheRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): RedirectResponse
    {
        // Rediriger vers la page de connexion si l'utilisateur n'est pas authentifié
        if (!$this->getUser()) {
            return $this->redirectToRoute('app_login');
        }

        // Sinon, rediriger vers le tableau de bord
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/dashboard', name: 'app_dashboard')]
    public function dashboard(CourrierRepository $courrierRepository, DossierRepository $dossierRepository, TacheRepository $tacheRepository): Response
    {
        $user = $this->getUser();

        // Statistiques générales
        $totalCourriers = $courrierRepository->count([]);
        $totalDossiers = $dossierRepository->count([]);
        $totalTaches = $tacheRepository->count([]);

        // Courriers traités aujourd'hui
        $today = new \DateTime('today');
        $courriersToday = $courrierRepository->createQueryBuilder('c')
            ->where('c.date >= :today')
            ->setParameter('today', $today)
            ->getQuery()
            ->getResult();
        $courriersTodayCount = count($courriersToday);

        // Tâches en attente
        $tachesEnAttente = $tacheRepository->createQueryBuilder('t')
            ->where('t.statut = :statut')
            ->setParameter('statut', 'en_attente')
            ->getQuery()
            ->getResult();
        $tachesEnAttenteCount = count($tachesEnAttente);

        // Tâches en cours
        $tachesEnCours = $tacheRepository->createQueryBuilder('t')
            ->where('t.statut = :statut')
            ->setParameter('statut', 'en_cours')
            ->getQuery()
            ->getResult();
        $tachesEnCoursCount = count($tachesEnCours);

        // Courriers récents (5 derniers)
        $recentCourriers = $courrierRepository->createQueryBuilder('c')
            ->orderBy('c.date', 'DESC')
            ->setMaxResults(5)
            ->getQuery()
            ->getResult();

        return $this->render('home/dashboard.html.twig', [
            'user' => $user,
            'totalCourriers' => $totalCourriers,
            'totalDossiers' => $totalDossiers,
            'totalTaches' => $totalTaches,
            'courriersToday' => $courriersTodayCount,
            'tachesEnAttente' => $tachesEnAttenteCount,
            'tachesEnCours' => $tachesEnCoursCount,
            'recentCourriers' => $recentCourriers,
        ]);
    }
}
