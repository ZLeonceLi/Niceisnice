<?php

namespace App\Controller;

use App\Entity\Carnet;
use App\Entity\Lieu;
use App\Entity\Member;
use App\Form\CarnetType;
use App\Repository\CarnetRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;

#[Route('/carnet')]
final class CarnetController extends AbstractController
{
    /**
     * Check if the current user can access the given carnet.
     * Rules:
     * - Public carnets: accessible by everyone
     * - Private carnets: accessible only by owner and admins
     */
    private function canAccessCarnet(Carnet $carnet): bool
    {
        // Public carnets are accessible by everyone
        if ($carnet->isPublic()) {
            return true;
        }

        // Get current user
        $user = $this->getUser();

        // Anonymous users cannot access private carnets
        if (!$user instanceof Member) {
            return false;
        }

        // Admins can access everything
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        // Owner can access their own private carnets
        return $carnet->getAuteur() === $user;
    }

    /**
     * Check if the current user can modify the given carnet.
     * Only the owner and admins can modify a carnet.
     */
    private function canModifyCarnet(Carnet $carnet): bool
    {
        $user = $this->getUser();

        // Must be authenticated
        if (!$user instanceof Member) {
            return false;
        }

        // Admins can modify everything
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        // Owner can modify their own carnets
        return $carnet->getAuteur() === $user;
    }

    #[Route(name: 'app_carnet_index', methods: ['GET'])]
    public function index(CarnetRepository $carnetRepository): Response
    {
        $user = $this->getUser();
        $member = $user instanceof Member ? $user : null;

        return $this->render('carnet/index.html.twig', [
            'carnets' => $carnetRepository->findAccessibleCarnets($member),
        ]);
    }

    #[Route('/new/{id}', name: 'app_carnet_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, Member $member): Response
    {
        $carnet = new Carnet();
        $carnet->setAuteur($member);
        $form = $this->createForm(CarnetType::class, $carnet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($carnet);
            $entityManager->flush();

            return $this->redirectToRoute('app_member_show', ['id' => $member->getId()], Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet/new.html.twig', [
            'carnet' => $carnet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_show', methods: ['GET'])]
    public function show(Carnet $carnet): Response
    {
        // Check if user can access this carnet
        if (!$this->canAccessCarnet($carnet)) {
            throw $this->createAccessDeniedException(
                'You cannot access this carnet.'
            );
        }

        return $this->render('carnet/show.html.twig', [
            'carnet' => $carnet,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_carnet_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Carnet $carnet, EntityManagerInterface $entityManager): Response
    {
        // Check if user can modify this carnet
        if (!$this->canModifyCarnet($carnet)) {
            throw $this->createAccessDeniedException(
                'You cannot edit this carnet.'
            );
        }

        $form = $this->createForm(CarnetType::class, $carnet);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_member_show',
                ['id' => $carnet->getAuteur()->getId()],
                Response::HTTP_SEE_OTHER);
        }

        return $this->render('carnet/edit.html.twig', [
            'carnet' => $carnet,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_carnet_delete', methods: ['POST'])]
    public function delete(Request $request, Carnet $carnet, EntityManagerInterface $entityManager): Response
    {
        // Check if user can modify this carnet
        if (!$this->canModifyCarnet($carnet)) {
            throw $this->createAccessDeniedException(
                'You cannot delete this carnet.'
            );
        }

        $memberId = $carnet->getAuteur()->getId();

        if ($this->isCsrfTokenValid('delete'.$carnet->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($carnet);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_member_show', ['id' => $memberId], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{carnet_id}/lieu/{lieu_id}',
           methods: ['GET'],
           name: 'app_carnet_lieu_show')]
    public function lieuShow(
       #[MapEntity(id: 'carnet_id')]
       Carnet $carnet,
       #[MapEntity(id: 'lieu_id')]
       Lieu $lieu
    ): Response
   {
        // Step 19.4: Check if the lieu belongs to this carnet
        if (!$carnet->getLieux()->contains($lieu)) {
            throw $this->createNotFoundException(
                "Couldn't find such a lieu in this carnet!"
            );
        }

        // Step 19.4: Check access rights to the carnet
        $hasAccess = false;
        if ($this->isGranted('ROLE_ADMIN') || $carnet->isPublic()) {
            $hasAccess = true;
        }
        else {
            $member = $this->getUser();
            if ($member && ($member == $carnet->getAuteur())) {
                $hasAccess = true;
            }
        }
        if (!$hasAccess) {
            throw $this->createAccessDeniedException(
                "You cannot access the requested resource!"
            );
        }

        return $this->render('carnet/lieu_show.html.twig', [
            'lieu' => $lieu,
            'carnet' => $carnet,
        ]);
   }

}
