<?php

namespace App\Controller;

use App\Entity\Courrier;
use App\Entity\User;
use App\Entity\Service;
use App\Form\CourrierType;
use App\Repository\CourrierRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Workflow\WorkflowInterface;
use Symfony\Component\Workflow\Registry;

#[Route('/courrier')]

class CourrierController extends AbstractController
{
    private WorkflowInterface $courrierStateMachine;

    public function __construct(Registry $workflowRegistry)
    {
        // Correction : récupérer le workflow par son nom 'courrier_validation'
        // L'objet Courrier sera passé dans les méthodes, pas ici
        $this->courrierStateMachine = $workflowRegistry->get(new Courrier(), 'courrier_validation');
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/', name: 'app_courrier_index', methods: ['GET'])]
    public function index(CourrierRepository $courrierRepository): Response
    {
        // Garder la méthode index pour la liste générale des courriers
        $courriers = $courrierRepository->findAll();

        return $this->render('courrier/index.html.twig', [
            'courriers' => $courriers,
        ]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/circuit-avis', name: 'app_courrier_circuit_avis', methods: ['GET'])]
    public function circuitAvis(CourrierRepository $courrierRepository): Response
    {
        // Récupérer les courriers qui existent déjà pour la bannette de circuit d'avis
        // Ici, on suppose que la logique métier est de récupérer les courriers en validation ou autre critère
        $courriersCircuitAvis = $courrierRepository->findBy(['statut' => 'en_validation']);

        return $this->render('bannette/circuit_avis.html.twig', [
            'courriers' => $courriersCircuitAvis,
        ]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/new', name: 'app_courrier_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, UserRepository $userRepository): Response
    {
        $courrier = new Courrier();
        $form = $this->createForm(CourrierType::class, $courrier);
        $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                // Get service entity directly from form data
                $service = $form->get('service')->getData();
                if ($service) {
                    $courrier->setService($service);

                    // Assign user based on hidden field assignedUserId if set
                    $assignedUserId = $form->get('assignedUserId')->getData();
                    if ($assignedUserId) {
                        $user = $userRepository->find($assignedUserId);
                        if ($user) {
                            $courrier->setAssigneA($user);
                        }
                    } else {
                        // fallback to assign one active user by service
                        $user = $userRepository->findOneActiveUserByService($service);
                        if ($user) {
                            $courrier->setAssigneA($user);
                        }
                    }
                }

                // Set default objet if empty to avoid DB constraint error
                if (empty($courrier->getObjet())) {
                    $courrier->setObjet('N/A');
                }

                // Gestion de l'upload du fichier
                $file = $request->files->get('courrier')['fichier'];
                    if ($file instanceof UploadedFile) {
                        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                        // Replace transliterator_transliterate with iconv for safer filename sanitization
                        $safeFilename = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $originalFilename);
                        $safeFilename = preg_replace('/[^A-Za-z0-9_]/', '', strtolower($safeFilename));
                        $newFilename = $safeFilename.'-'.uniqid().'.'.$file->guessExtension();

                        try {
                            $file->move(
                                $this->getParameter('kernel.project_dir').'/public/uploads',
                                $newFilename
                            );
                            $courrier->setFichierPDF($newFilename);
                        } catch (\Exception $e) {
                            $this->addFlash('danger', 'Erreur lors de l\'upload du fichier.');
                        }
                    }

                $entityManager->persist($courrier);
                $entityManager->flush();

            // Appliquer la transition 'enregistrer' après création
            if ($this->courrierStateMachine->can($courrier, 'enregistrer')) {
                $this->courrierStateMachine->apply($courrier, 'enregistrer');
                $entityManager->flush();
            }

            return $this->redirectToRoute('app_courrier_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('courrier/new.html.twig', [
            'courrier' => $courrier,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}', name: 'app_courrier_show', methods: ['GET'])]
    public function show(Courrier $courrier): Response
    {
        return $this->render('courrier/show.html.twig', [
            'courrier' => $courrier,
        ]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}/edit', name: 'app_courrier_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Courrier $courrier, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CourrierType::class, $courrier);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_courrier_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('courrier/edit.html.twig', [
            'courrier' => $courrier,
            'form' => $form,
        ]);
    }

    #[IsGranted('ROLE_ADMIN')]
    #[Route('/{id}', name: 'app_courrier_delete', methods: ['POST'])]
    public function delete(Request $request, Courrier $courrier, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$courrier->getId(), $request->request->get('_token'))) {
            $entityManager->remove($courrier);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_courrier_index', [], Response::HTTP_SEE_OTHER);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}/workflow/{transition}', name: 'app_courrier_workflow', methods: ['POST'])]
    public function workflowTransition(
        Request $request,
        Courrier $courrier,
        string $transition,
        EntityManagerInterface $entityManager
    ): RedirectResponse {
        if (!$this->courrierStateMachine->can($courrier, $transition)) {
            $this->addFlash('danger', 'Transition invalide ou non autorisée.');
            return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
        }

        try {
            $this->courrierStateMachine->apply($courrier, $transition);
            $entityManager->flush();
            $this->addFlash('success', 'Transition "' . $transition . '" appliquée avec succès.');
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Erreur lors de l\'application de la transition.');
        }

        return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}/assigner', name: 'app_courrier_assigner_form', methods: ['GET'])]
    public function assignerForm(Courrier $courrier): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Removed service check to allow assignation of any courrier by chef de service
        // if ($courrier->getService() !== $currentUser->getService()) {
        //     throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Vous ne pouvez assigner que les courriers de votre service.');
        // }

        $users = $courrier->getService()->getUsers();

        return $this->render('courrier/assigner.html.twig', [
            'courrier' => $courrier,
            'users' => $users,
        ]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}/assigner', name: 'app_courrier_assigner', methods: ['POST'])]
    public function assigner(
        Request $request,
        Courrier $courrier,
        EntityManagerInterface $entityManager
    ): RedirectResponse {
        $currentUser = $this->getUser();
        if (!$currentUser->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Removed service check to allow assignation of any courrier by chef de service
        // if ($courrier->getService() !== $currentUser->getService()) {
        //     throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Vous ne pouvez assigner que les courriers de votre service.');
        // }

        $userId = $request->request->get('userId');
        $user = $entityManager->getRepository(User::class)->find($userId);
        if (!$user) {
            $this->addFlash('danger', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
        }

        if (!$this->courrierStateMachine->can($courrier, 'assigner')) {
            $this->addFlash('danger', 'Assignation non autorisée pour ce statut.');
            return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
        }

        try {
            $courrier->setAssigneA($user);
            $this->courrierStateMachine->apply($courrier, 'assigner');
            $entityManager->flush();
            $this->addFlash('success', 'Courrier assigné avec succès.');
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Erreur lors de l\'assignation.');
        }

        return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}/reaffecter', name: 'app_courrier_reaffecter_form', methods: ['GET'])]
    public function reaffecterForm(Courrier $courrier): Response
    {
        $currentUser = $this->getUser();
        if (!$currentUser->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Removed service check to allow reaffectation of any courrier by chef de service
        // if ($courrier->getService() !== $currentUser->getService()) {
        //     throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Vous ne pouvez réaffecter que les courriers de votre service.');
        // }

        $users = $courrier->getService()->getUsers();

        return $this->render('courrier/reaffecter.html.twig', [
            'courrier' => $courrier,
            'users' => $users,
        ]);
    }

    #[IsGranted('ROLE_UTILISATEUR')]
    #[Route('/{id}/reaffecter', name: 'app_courrier_reaffecter', methods: ['POST'])]
    public function reaffecter(
        Request $request,
        Courrier $courrier,
        EntityManagerInterface $entityManager
    ): RedirectResponse {
        $currentUser = $this->getUser();
        if (!$currentUser->isIsChefService()) {
            throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Accès réservé aux chefs de service.');
        }

        // Removed service check to allow reaffectation of any courrier by chef de service
        // if ($courrier->getService() !== $currentUser->getService()) {
        //     throw new \Symfony\Component\Security\Core\Exception\AccessDeniedException('Vous ne pouvez réaffecter que les courriers de votre service.');
        // }

        $userId = $request->request->get('userId');
        $user = $entityManager->getRepository(User::class)->find($userId);
        if (!$user) {
            $this->addFlash('danger', 'Utilisateur non trouvé.');
            return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
        }

        try {
            $courrier->setAssigneA($user);
            $entityManager->flush();
            $this->addFlash('success', 'Courrier réaffecté avec succès.');
        } catch (\Exception $e) {
            $this->addFlash('danger', 'Erreur lors de la réaffectation.');
        }

        return $this->redirectToRoute('app_courrier_show', ['id' => $courrier->getId()]);
    }
}
