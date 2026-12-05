<?php

namespace App\Controller;

use App\Entity\Sacrement;
use App\Form\SacrementType;
use App\Repository\SacrementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/sacrement')]
final class SacrementController extends AbstractController
{
    #[Route(name: 'app_sacrement_index', methods: ['GET'])]
    public function index(Request $request, SacrementRepository $sacrementRepository): Response
    {   

    $raw = (string) $request->query->get('s');
    $parts = explode(',', $raw);
    $ids = array_map('intval', $parts);
     
      
        return $this->render('sacrement/index.html.twig', [
            'sacrements' => $sacrementRepository->findBy(['id' => $ids]),
            
        ]);
    }

    #[Route('/new', name: 'app_sacrement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $sacrement = new Sacrement();
        $form = $this->createForm(SacrementType::class, $sacrement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($sacrement);
            $entityManager->flush();

            return $this->redirectToRoute('app_sacrement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sacrement/new.html.twig', [
            'sacrement' => $sacrement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sacrement_show', methods: ['GET'])]
    public function show(Sacrement $sacrement): Response
    {
        return $this->render('sacrement/index.html.twig', [
            'sacrement' => $sacrement,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_sacrement_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Sacrement $sacrement, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(SacrementType::class, $sacrement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_sacrement_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('sacrement/edit.html.twig', [
            'sacrement' => $sacrement,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_sacrement_delete', methods: ['POST'])]
    public function delete(Request $request, Sacrement $sacrement, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$sacrement->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($sacrement);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_sacrement_index', [], Response::HTTP_SEE_OTHER);
    }
}
