<?php

namespace App\Controller;

use App\Repository\CourrierRepository;
use App\Repository\TacheRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/chef-service')]
#[IsGranted('ROLE_UTILISATEUR')]
class ChefServiceController extends AbstractController

{
    #[Route('/', name: 'app_chef_service_dashboard', methods: ['GET'])]
    public function dashboard(
        CourrierRepository $courrierRepository,
        TacheRepository $tacheRepository,
        UserRepository $userRepository
    ): Response
    {
        $user = $this->getUser();
        if (!$user->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }
        $service = $user ? $user->getService() : null;

        // Récupérer tous les courriers
        $allCourriers = $courrierRepository->findAll();

        // Récupérer les courriers assignés à l'équipe du chef de service
        $courriersEquipe = $service ? $courrierRepository->findBy(['service' => $service]) : [];

        // Récupérer les membres de l'équipe
        $membresEquipe = $service ? $userRepository->findBy(['service' => $service]) : [];

        // Récupérer les tâches de l'équipe (assigneA in membresEquipe)
        $tachesEquipe = [];
        if ($membresEquipe) {
            $tachesEquipe = $tacheRepository->createQueryBuilder('t')
                ->where('t.assigneA IN (:membres)')
                ->setParameter('membres', $membresEquipe)
                ->getQuery()
                ->getResult();
        } else {
            $tachesEquipe = [];
        }

        return $this->render('chef_service/dashboard.html.twig', [
            'user' => $user,
            'all_courriers' => $allCourriers,
            'courriers_equipe' => $courriersEquipe,
            'taches_equipe' => $tachesEquipe,
            'membres_equipe' => $membresEquipe,
        ]);
    }

    #[Route('/imputation', name: 'app_chef_service_imputation', methods: ['GET', 'POST'])]
    public function imputation(
        Request $request,
        CourrierRepository $courrierRepository,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager
    ): Response
    {
        if (!$this->getUser()->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Courriers non assignés dans le service
        $courriersNonAssignes = $courrierRepository->findBy([
            'service' => $this->getUser()->getService(),
            'assigneA' => null
        ]);

        // Membres de l'équipe pour l'assignation
        $membresEquipe = $userRepository->findBy(['service' => $this->getUser()->getService()]);

        if ($request->isMethod('POST')) {
            $assignments = $request->request->all('assignments') ?? [];

            $assignedCount = 0;
            foreach ($assignments as $courrierId => $userId) {
                if (!empty($userId)) {
                    $courrier = $courrierRepository->find($courrierId);
                    $user = $userRepository->find($userId);

                    if ($courrier && $user && $user->getService() === $this->getUser()->getService()) {
                        $courrier->setAssigneA($user);
                        $entityManager->persist($courrier);
                        $assignedCount++;
                    }
                }
            }

            if ($assignedCount > 0) {
                $entityManager->flush();
                $this->addFlash('success', "$assignedCount courrier(s) assigné(s) avec succès.");
            } else {
                $this->addFlash('warning', 'Aucun courrier n\'a été assigné.');
            }

            return $this->redirectToRoute('app_chef_service_imputation');
        }

        return $this->render('chef_service/imputation.html.twig', [
            'courriers_non_assignes' => $courriersNonAssignes,
            'membres_equipe' => $membresEquipe,
        ]);
    }

    #[Route('/rapports', name: 'app_chef_service_rapports', methods: ['GET'])]
    public function rapports(): Response
    {
        if (!$this->getUser()->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Placeholder pour les rapports
        return $this->render('chef_service/rapports.html.twig');
    }

    #[Route('/valider/{id}', name: 'app_chef_service_valider', methods: ['POST'])]
    public function valider(
        Courrier $courrier,
        EntityManagerInterface $entityManager
    ): Response
    {
        if (!$this->getUser()->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Vérifier que le courrier appartient au service du chef
        if ($courrier->getService() !== $this->getUser()->getService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Vous ne pouvez valider que les courriers de votre service.');
        }

        // Appliquer la transition 'terminer' si possible
        if ($courrier->getStatut() === 'en_cours') {
            $courrier->setStatut('termine');
            $entityManager->flush();
            $this->addFlash('success', 'Courrier validé et clôturé avec succès.');
        } else {
            $this->addFlash('warning', 'Le courrier ne peut pas être validé dans son état actuel.');
        }

        return $this->redirectToRoute('app_chef_service_dashboard');
    }
}
