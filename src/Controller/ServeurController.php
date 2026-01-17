<?php

namespace App\Controller;

use App\Repository\MenuRepository;
use App\Repository\TableRestaurantRepository;
use App\Repository\CommandeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Commande;
use App\Entity\CommandePlat;
use App\Entity\TableRestaurant;

class ServeurController extends AbstractController
{
    #[Route('/serveur', name: 'serveur')]
    public function index(): Response
    {
        return $this->render('serveur/index.html.twig');
    }

    #[Route('/serveur/menu', name: 'serveur_menu')]
    public function menu(MenuRepository $menuRepo): Response
    {
        return $this->render('serveur/menu.html.twig', [
            'menus' => $menuRepo->findAll(),
        ]);
    }

    #[Route('/serveur/commande', name: 'serveur_commande')]
    public function commande(Request $request, SessionInterface $session, MenuRepository $menuRepo, TableRestaurantRepository $tableRepo, EntityManagerInterface $em): Response
    {
        $panier = $session->get('panier', []);
        
        // Handle adding to cart
        if ($request->isMethod('POST')) {
            $menuId = $request->request->get('menu_id');
            $quantite = $request->request->get('quantite');
            $tableNumero = $request->request->get('table_numero');

            if ($tableNumero) {
                 $tableNumeroInt = (int)$tableNumero;
                 $tableExists = $tableRepo->findOneBy(['numero' => $tableNumeroInt]);
                 
                 // Auto-create table if it doesn't exist
                 if (!$tableExists) {
                     $newTable = new TableRestaurant();
                     $newTable->setNumero($tableNumeroInt);
                     $newTable->setEtat('libre');
                     // $em is already injected now
                     $em->persist($newTable);
                     $em->flush();
                 }
            }

            if ($menuId && $quantite && $tableNumero) {
                // If table number changes, update it
                $panier['table'] = $tableNumero; 
                
                // Initialize items array if not exists
                if (!isset($panier['items'])) {
                    $panier['items'] = [];
                }

                // Add or update item
                if (isset($panier['items'][$menuId])) {
                    $panier['items'][$menuId] += $quantite;
                } else {
                    $panier['items'][$menuId] = $quantite;
                }

                $session->set('panier', $panier);
                return $this->redirectToRoute('serveur_commande');
            }
        }

        // Prepare cart data for view
        $cartData = [];
        $total = 0;
        if (isset($panier['items'])) {
            foreach ($panier['items'] as $id => $quantity) {
                $menu = $menuRepo->find($id);
                if ($menu) {
                    $cartData[] = [
                        'menu' => $menu,
                        'quantite' => $quantity,
                        'total' => $menu->getPrix() * $quantity
                    ];
                    $total += $menu->getPrix() * $quantity;
                }
            }
        }

        return $this->render('serveur/commande.html.twig', [
            'menus' => $menuRepo->findAll(),
            'cartItems' => $cartData,
            'cartTotal' => $total,
            'tableNumero' => $panier['table'] ?? ''
        ]);
    }

    #[Route('/serveur/panier/remove/{id}', name: 'serveur_panier_remove')]
    public function removePlat($id, SessionInterface $session): Response
    {
        $panier = $session->get('panier', []);
        if (isset($panier['items'][$id])) {
            unset($panier['items'][$id]);
            $session->set('panier', $panier);
        }
        return $this->redirectToRoute('serveur_commande');
    }

    #[Route('/serveur/commande/valider', name: 'serveur_commande_valider')]
    public function validerCommande(SessionInterface $session, EntityManagerInterface $em, MenuRepository $menuRepo, TableRestaurantRepository $tableRepo): Response
    {
        $panier = $session->get('panier', []);
        
        if (empty($panier['items']) || empty($panier['table'])) {
            $this->addFlash('error', 'Panier vide ou numéro de table manquant');
            return $this->redirectToRoute('serveur_commande');
        }

        $tableNumero = (int) $panier['table'];
        $table = $tableRepo->findOneBy(['numero' => $tableNumero]);
        
        // Auto-create table if missing (safety check)
        if (!$table) {
            $table = new TableRestaurant();
            $table->setNumero($tableNumero);
            $table->setEtat('libre'); // Will be set to occupée below
            $em->persist($table);
            $em->flush();
        }

        if ($table->getEtat() === 'occupée') {
             $this->addFlash('error', 'Cette table est déjà occupée');
             return $this->redirectToRoute('serveur_commande');
        }

        // Create Order
        $commande = new Commande();
        $commande->setTableRestaurant($table);
        $commande->setCreatedAt(new \DateTime());
        $commande->setStatut('en_cours');
        
        $totalCommande = 0;

        foreach ($panier['items'] as $id => $quantity) {
            $menu = $menuRepo->find($id);
            if ($menu) {
                $commandePlat = new CommandePlat();
                $commandePlat->setCommande($commande);
                $commandePlat->setMenu($menu);
                $commandePlat->setQuantite($quantity);
                
                $em->persist($commandePlat);
                
                $totalCommande += $menu->getPrix() * $quantity;
            }
        }

        $commande->setTotal($totalCommande);
        $table->setEtat('occupée');

        $em->persist($commande);
        $em->persist($table);
        $em->flush();

        // Clear cart
        $session->remove('panier');

        $this->addFlash('success', 'Commande validée avec succès !');
        return $this->redirectToRoute('serveur_commande');
    }

    #[Route('/serveur/table', name: 'serveur_table')]
    public function table(TableRestaurantRepository $tableRepo, CommandeRepository $commandeRepo): Response
    {
        $tables = $tableRepo->findAll();
        $tablesData = [];

        foreach ($tables as $table) {
            $currentTotal = 0;
            $currentStatus = null; // New variable for status

            if ($table->getEtat() === 'occupée') {
                // Find active order (flexible status)
                $commande = $commandeRepo->createQueryBuilder('c')
                    ->where('c.tableRestaurant = :table')
                    ->andWhere('c.statut != :terminee')
                    ->setParameter('table', $table)
                    ->setParameter('terminee', 'terminee')
                    ->orderBy('c.createdAt', 'DESC')
                    ->setMaxResults(1)
                    ->getQuery()
                    ->getOneOrNullResult();
                
                if ($commande) {
                    $currentTotal = $commande->getTotal();
                    $currentStatus = $commande->getStatut();
                }
            }
            
            $tablesData[] = [
                'entity' => $table,
                'total' => $currentTotal,
                'statutCommande' => $currentStatus // Pass status to view
            ];
        }

        return $this->render('serveur/table.html.twig', [
            'tablesData' => $tablesData,
        ]);
    }

    #[Route('/serveur/table/liberer/{id}', name: 'serveur_table_liberer')]
    public function libererTable(TableRestaurant $table, EntityManagerInterface $em, CommandeRepository $commandeRepo): Response
    {
        // Find current active order (any status not terminee)
        $commande = $commandeRepo->createQueryBuilder('c')
            ->where('c.tableRestaurant = :table')
            ->andWhere('c.statut != :terminee')
            ->setParameter('table', $table)
            ->setParameter('terminee', 'terminee')
            ->orderBy('c.createdAt', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        if ($commande) {
            $commande->setStatut('terminee');
            $em->persist($commande);
        }

        $table->setEtat('libre');
        $em->persist($table);
        $em->flush();

        $this->addFlash('success', 'Table libérée avec succès !');

        return $this->redirectToRoute('serveur_table');
    }
}
