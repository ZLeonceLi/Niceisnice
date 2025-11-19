<?php

namespace App\Controller;

use App\Entity\Lieu;
use App\Entity\Catalogue;
use App\Entity\Member;
use App\Form\LieuType;
use App\Repository\LieuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/lieu')]
final class LieuController extends AbstractController
{
    /**
     * Check if the current user can access the given lieu.
     * A lieu is accessible if its catalogue belongs to the user or if user is admin.
     */
    private function canAccessLieu(Lieu $lieu): bool
    {
        $user = $this->getUser();

        // Anonymous users cannot access lieux
        if (!$user instanceof Member) {
            return false;
        }

        // Admins can access everything
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        // Owner can access lieux from their catalogue
        return $lieu->getCatalogue()?->getMember() === $user;
    }

    /**
     * Check if the current user can modify the given lieu.
     * Only the owner and admins can modify a lieu.
     */
    private function canModifyLieu(Lieu $lieu): bool
    {
        return $this->canAccessLieu($lieu);
    }

    #[Route('/', name: 'app_lieu_index', methods: ['GET'])]
    public function index(LieuRepository $lieuRepository): Response
    {
        $member = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
            // Admin can see all lieux
            $lieux = $lieuRepository->findAll();
        } elseif ($member instanceof Member) {
            // Authenticated user sees their own lieux
            $lieux = $lieuRepository->findMemberLieux($member);
        } else {
            // For debugging: show all lieux if not authenticated
            // TODO: Change this to [] in production to hide from anonymous users
            $lieux = $lieuRepository->findAll();
        }

        return $this->render('lieu/index.html.twig', [
            'lieux' => $lieux,
        ]);
    }

    #[Route('/new/{id}', name: 'app_lieu_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, Catalogue $catalogue, LieuRepository $lieuRepository): Response
    {
        $lieu = new Lieu();
        $lieu->setCatalogue($catalogue);
        
        $form = $this->createForm(LieuType::class, $lieu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($lieu);
            $entityManager->flush();

            // Redirection unique vers le catalogue
            return $this->redirectToRoute('app_catalogue_show', [
                'id' => $catalogue->getId()
            ], Response::HTTP_SEE_OTHER);
        }

        return $this->render('lieu/new.html.twig', [
            'lieu' => $lieu,
            'form' => $form,
            'catalogue' => $catalogue, // Ajout du catalogue au template
        ]);
    }

    #[Route('/{id}', name: 'app_lieu_show', methods: ['GET'])]
    public function show(Lieu $lieu): Response
    {
        // Check if user can access this lieu
        if (!$this->canAccessLieu($lieu)) {
            throw $this->createAccessDeniedException(
                'You cannot access this lieu.'
            );
        }

        return $this->render('lieu/show.html.twig', [
            'lieu' => $lieu,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_lieu_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Lieu $lieu, EntityManagerInterface $entityManager): Response
    {
        // Check if user can modify this lieu
        if (!$this->canModifyLieu($lieu)) {
            throw $this->createAccessDeniedException(
                'You cannot edit this lieu.'
            );
        }

        $form = $this->createForm(LieuType::class, $lieu);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_catalogue_show',
                ['id' => $lieu->getCatalogue()->getId()],
                Response::HTTP_SEE_OTHER);
        }

        return $this->render('lieu/edit.html.twig', [
            'lieu' => $lieu,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_lieu_delete', methods: ['POST'])]
    public function delete(Request $request, Lieu $lieu, EntityManagerInterface $entityManager): Response
    {
        // Check if user can modify this lieu
        if (!$this->canModifyLieu($lieu)) {
            throw $this->createAccessDeniedException(
                'You cannot delete this lieu.'
            );
        }

        $catalogueId = $lieu->getCatalogue()->getId();

        if ($this->isCsrfTokenValid('delete'.$lieu->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($lieu);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_catalogue_show', ['id' => $catalogueId], Response::HTTP_SEE_OTHER);
    }
}