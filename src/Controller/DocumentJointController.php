<?php

namespace App\Controller;

use App\Entity\DocumentJoint;
use App\Form\DocumentJointType;
use App\Repository\DocumentJointRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/document-joint')]
class DocumentJointController extends AbstractController
{
    #[Route('/', name: 'app_document_joint_index', methods: ['GET'])]
    public function index(DocumentJointRepository $documentJointRepository): Response
    {
        return $this->render('document_joint/index.html.twig', [
            'document_joints' => $documentJointRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_document_joint_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $documentJoint = new DocumentJoint();
        $form = $this->createForm(DocumentJointType::class, $documentJoint);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($documentJoint);
            $entityManager->flush();

            return $this->redirectToRoute('app_document_joint_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('document_joint/new.html.twig', [
            'document_joint' => $documentJoint,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_document_joint_show', methods: ['GET'])]
    public function show(DocumentJoint $documentJoint): Response
    {
        return $this->render('document_joint/show.html.twig', [
            'document_joint' => $documentJoint,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_document_joint_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, DocumentJoint $documentJoint, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(DocumentJointType::class, $documentJoint);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_document_joint_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('document_joint/edit.html.twig', [
            'document_joint' => $documentJoint,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_document_joint_delete', methods: ['POST'])]
    public function delete(Request $request, DocumentJoint $documentJoint, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$documentJoint->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($documentJoint);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_document_joint_index', [], Response::HTTP_SEE_OTHER);
    }
}
