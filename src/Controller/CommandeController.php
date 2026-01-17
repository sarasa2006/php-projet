<?php

namespace App\Controller;

use App\Repository\MenuRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CommandeController extends AbstractController
{
    #[Route('/commande', name: 'commande_index')]
    public function index(MenuRepository $menuRepo): Response
    {
        return $this->render('commande/index.html.twig', [
            'menus' => $menuRepo->findAll()
        ]);
    }

    #[Route('/commande/add', name: 'commande_add')]
    public function add(): Response
    {
        return $this->render('commande/add.html.twig');
    }
}
