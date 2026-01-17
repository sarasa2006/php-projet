<?php

namespace App\Controller;

use App\Repository\CommandeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProprietaireController extends AbstractController
{
   #[Route('/proprietaire', name: 'proprietaire')]
public function index(CommandeRepository $commandeRepo)
{
    $today = $commandeRepo->statsToday();
$week = $commandeRepo->statsWeek();
    $month = $commandeRepo->statsMonth();
    $bestPlat = $commandeRepo->bestPlat();
    return $this->render('proprietaire/index.html.twig', [
        'day_orders' => $today['orders'] ?? 0,
        'day_income' => $today['income'] ?? 0,

        'week_orders' => $week['orders'] ?? 0,
        'week_income' => $week['income'] ?? 0,

        'month_orders' => $month['orders'] ?? 0,
        'month_income' => $month['income'] ?? 0,
          'bestPlat' => $bestPlat 
    ]);
}


}

