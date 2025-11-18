<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\catalogueRepository;
use App\Entity\Catalogue;
use App\Entity\Lieu;
use App\Entity\Carnet;
use Doctrine\Persistence\ManagerRegistry;


class CatalogueController extends AbstractController
{
    
    #[Route('/catalogue/', name: 'catalogue_list', methods: ['GET'])]
    public function listAction(ManagerRegistry $doctrine): Response
    {
        

        $entityManager = $doctrine->getManager();
        $catalogues = $entityManager->getRepository(Catalogue::class)->findAll();

        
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


        return $this->render(
            'catalogue/show.html.twig',
            ['catalogue' => $catalogue]
        );
    }

    #[Route('/catalogue/lieu/{id}', name: 'app_catalogue_lieu_show', methods: ['GET'])]
    public function lieuShow(Lieu $lieu): Response
    {
        return $this->render('catalogue/lieushow.html.twig', [
            'lieu' => $lieu,
        ]);
    }

}


