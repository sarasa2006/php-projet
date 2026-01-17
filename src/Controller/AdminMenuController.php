<?php

namespace App\Controller;

use App\Entity\Menu;
use App\Repository\MenuRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/menu')]
class AdminMenuController extends AbstractController
{
    #[Route('/', name: 'admin_menu')]
    public function index(MenuRepository $menuRepo): Response
    {
        return $this->render('admin/menu/index.html.twig', [
            'menus' => $menuRepo->findAll()
        ]);
    }

    #[Route('/add', name: 'admin_menu_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $menu = new Menu();
            $menu->setNom($request->request->get('nom'));
            $menu->setPrix($request->request->get('prix'));
            $menu->setCategorie($request->request->get('categorie'));

            // photo (optionnel)
            if ($request->files->get('photo')) {
                $file = $request->files->get('photo');
                $filename = uniqid().'.'.$file->guessExtension();
                $file->move($this->getParameter('kernel.project_dir').'/public/uploads', $filename);
                $menu->setPhoto($filename);
            }

            $em->persist($menu);
            $em->flush();

            return $this->redirectToRoute('admin_menu');
        }

        return $this->render('admin/menu/add.html.twig');
    }

    #[Route('/edit/{id}', name: 'admin_menu_edit')]
    public function edit(Menu $menu, Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $menu->setNom($request->request->get('nom'));
            $menu->setPrix($request->request->get('prix'));
            $menu->setCategorie($request->request->get('categorie'));

            if ($request->files->get('photo')) {
                $file = $request->files->get('photo');
                $filename = uniqid().'.'.$file->guessExtension();
                $file->move($this->getParameter('kernel.project_dir').'/public/uploads', $filename);
                $menu->setPhoto($filename);
            }

            $em->flush();
            return $this->redirectToRoute('admin_menu');
        }

        return $this->render('admin/menu/edit.html.twig', [
            'menu' => $menu
        ]);
    }

    #[Route('/delete/{id}', name: 'admin_menu_delete')]
    public function delete(Menu $menu, EntityManagerInterface $em): Response
    {
        try {
            $em->remove($menu);
            $em->flush();
            $this->addFlash('success', 'Menu supprimé avec succès !');
        } catch (\Exception $e) {
            $this->addFlash('error', 'Impossible de supprimer ce menu (il est probablement utilisé dans des commandes).');
        }

        return $this->redirectToRoute('admin_menu');
    }
}
