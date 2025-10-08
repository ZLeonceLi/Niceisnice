<?php

namespace App\Controller;

use App\Entity\Carnet;
use App\Form\CarnetType;
use App\Repository\CarnetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/carnet')]
final class CarnetController extends AbstractController
{
    #[Route(name: 'app_carnet_index', methods: ['GET'])]
    public function index(CarnetRepository $carnetRepository): Response
    {
        return $this->render('carnet/index.html.twig', [
            'carnets' => $carnetRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_carnet_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $carnet = new Carnet();
        $form = $this->createForm(CarnetType::class, $carnet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($carnet);
            $entityManager->flush();

            return $this->redirectToRoute('app_carnet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet/new.html.twig', [
            'carnet' => $carnet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_show', methods: ['GET'])]
    public function show(Carnet $carnet): Response
    {
        return $this->render('carnet/show.html.twig', [
            'carnet' => $carnet,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_carnet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Carnet $carnet, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CarnetType::class, $carnet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_carnet_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet/edit.html.twig', [
            'carnet' => $carnet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_delete', methods: ['POST'])]
    public function delete(Request $request, Carnet $carnet, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$carnet->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($carnet);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_carnet_index', [], Response::HTTP_SEE_OTHER);
    }
}
