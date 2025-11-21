<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\catalogueRepository;
use App\Entity\Catalogue;
use App\Entity\Lieu;
use App\Entity\Carnet;
use App\Entity\Member;
use Doctrine\Persistence\ManagerRegistry;


class CatalogueController extends AbstractController
{
    /**
     * Check if the current user can access the given catalogue.
     * A catalogue is accessible if it belongs to the user or if user is admin.
     */
    private function canAccessCatalogue(Catalogue $catalogue): bool
    {
        $user = $this->getUser();

        if (!$user instanceof Member) {
            return false;
        }

        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        return $catalogue->getMember() === $user;
    }

    #[Route('/catalogue/', name: 'catalogue_list', methods: ['GET'])]
    public function listAction(ManagerRegistry $doctrine): Response
    {
        $entityManager = $doctrine->getManager();

        if ($this->isGranted('ROLE_ADMIN')) {
            $catalogues = $entityManager->getRepository(Catalogue::class)->findAll();
        } else {
            $member = $this->getUser();

            if (!$member instanceof Member) {
                $catalogues = [];
            } else {
                $catalogue = $member->getCatalogue();
                $catalogues = $catalogue ? [$catalogue] : [];
            }
        }

        return $this->render('catalogue/index.html.twig',
                              [ 'catalogues' => $catalogues ]
                        );
    }


    /**
     * Show a catalogue
     *
     * @param Integer $id (note that the id must be an integer)
     */
    #[Route('/catalogue/{id}', name: 'app_catalogue_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showAction(ManagerRegistry $doctrine, int $id): Response
    {
        $entityManager = $doctrine->getManager();
        $catalogue = $entityManager->getRepository(Catalogue::class)->find($id);

        if (!$catalogue) {
            throw $this->createNotFoundException('The catalogue does not exist');
        }

        if (!$this->canAccessCatalogue($catalogue)) {
            throw $this->createAccessDeniedException(
                'You cannot access this catalogue.'
            );
        }

        return $this->render(
            'catalogue/show.html.twig',
            ['catalogue' => $catalogue]
        );
    }

    #[Route('/catalogue/lieu/{id}', name: 'app_catalogue_lieu_show', methods: ['GET'])]
    public function lieuShow(Lieu $lieu): Response
    {
        if ($lieu->getCatalogue() && !$this->canAccessCatalogue($lieu->getCatalogue())) {
            throw $this->createAccessDeniedException(
                'You cannot access this lieu.'
            );
        }

        return $this->render('catalogue/lieushow.html.twig', [
            'lieu' => $lieu,
        ]);
    }

}


