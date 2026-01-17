<?php

namespace App\Controller;

use App\Repository\TableRestaurantRepository;
use App\Repository\CommandeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'admin')]
    public function index(
        \App\Repository\MenuRepository $menuRepo,
        \App\Repository\TableRestaurantRepository $tableRepo,
        \App\Repository\CommandeRepository $commandeRepo
    ): Response
    {
        return $this->render('admin/index.html.twig', [
            'menuCount' => $menuRepo->count([]),
            'tableCount' => $tableRepo->count([]),
            'commandeCount' => $commandeRepo->count([]),
        ]);
    }

    #[Route('/admin/menu', name: 'admin_menu')]
    public function menu(): Response
    {
        return $this->render('admin/menu/index.html.twig');
    }

    #[Route('/admin/tables', name: 'admin_tables')]
public function tables(TableRestaurantRepository $tableRepo): Response
{
    return $this->render('admin/tables/index.html.twig', [
        'tables' => $tableRepo->findAll()
    ]);
}

      #[Route('/admin/commandes', name: 'admin_commandes')]
    public function commandes(CommandeRepository $commandeRepo): Response
    {
        return $this->render('admin/commandes/index.html.twig', [
            'commandes' => $commandeRepo->findBy([], ['createdAt' => 'DESC']),
        ]);
    }
}
