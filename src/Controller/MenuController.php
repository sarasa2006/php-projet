<?php

namespace App\Controller;

use App\Entity\Menu;
use App\Repository\MenuRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/menu')]
class MenuController extends AbstractController
{
    #[Route('/', name: 'menu_index')]
    public function index(MenuRepository $menuRepo): Response
    {
        return $this->render('admin/menu/index.html.twig', [
            'menus' => $menuRepo->findAll(),
        ]);
    }

    #[Route('/add', name: 'menu_add')]
    public function add(): Response
    {
        return $this->render('admin/menu/add.html.twig');
    }

    #[Route('/{id}/edit', name: 'menu_edit')]
    public function edit(Menu $menu): Response
    {
        return $this->render('admin/menu/edit.html.twig', [
            'menu' => $menu,
        ]);
    }

    #[Route('/{id}/delete', name: 'menu_delete')]
    public function delete(Menu $menu): Response
    {
        // delete logic later
        return $this->redirectToRoute('menu_index');
    }
}
