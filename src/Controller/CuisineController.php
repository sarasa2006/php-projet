<?php

namespace App\Controller;

use App\Entity\Commande;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CuisineController extends AbstractController
{
    #[Route('/cuisine', name: 'cuisine')]
    public function index(\App\Repository\CommandeRepository $commandeRepo): Response
    {
        // Fetch orders that are NOT finished (so en_cours, en_prepa, prete)
        $commandes = $commandeRepo->createQueryBuilder('c')
            ->where('c.statut != :terminee')
            ->setParameter('terminee', 'terminee')
            ->orderBy('c.createdAt', 'ASC')
            ->getQuery()
            ->getResult();

        return $this->render('cuisine/index.html.twig', [
            'commandes' => $commandes
        ]);
    }

    #[Route('/cuisine/update/{id}/{etat}', name: 'cuisine_update_statut')]
    public function updateStatut(Commande $commande, string $etat, EntityManagerInterface $em): Response
    {
        // Validation des états autorisés
        $etatsAutorises = ['en_prepa', 'prete'];
        
        if (in_array($etat, $etatsAutorises)) {
            $commande->setStatut($etat);
            $em->flush();
        }

        return $this->redirectToRoute('cuisine');
    }




}
