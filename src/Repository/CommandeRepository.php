<?php

namespace App\Repository;

use App\Entity\Commande;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CommandeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Commande::class);
    }

    // 📅 Aujourd’hui
    public function statsToday(): array
    {
        $start = new \DateTime('today');
        $end = new \DateTime('tomorrow');

        return $this->createQueryBuilder('c')
            ->select('COUNT(c.id) as orders, SUM(c.total) as income')
            ->where('c.createdAt BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getOneOrNullResult() ?? ['orders' => 0, 'income' => 0];
    }

    // 📆 Cette semaine
    public function statsWeek(): array
    {
        $start = new \DateTime('monday this week');
        $end = new \DateTime('sunday this week 23:59:59');

        return $this->createQueryBuilder('c')
            ->select('COUNT(c.id) as orders, SUM(c.total) as income')
            ->where('c.createdAt BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getOneOrNullResult() ?? ['orders' => 0, 'income' => 0];
    }

    // 🗓️ Ce mois
    public function statsMonth(): array
    {
        $start = new \DateTime('first day of this month');
        $end = new \DateTime('last day of this month 23:59:59');

        return $this->createQueryBuilder('c')
            ->select('COUNT(c.id) as orders, SUM(c.total) as income')
            ->where('c.createdAt BETWEEN :start AND :end')
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->getQuery()
            ->getOneOrNullResult() ?? ['orders' => 0, 'income' => 0];
    }

    // ⭐ Plat le plus vendu
    public function bestPlat()
    {
        return $this->createQueryBuilder('c')
            ->select('m.nom, COUNT(cp.id) as total')
            ->join('c.commandePlats', 'cp')
            ->join('cp.menu', 'm')
            ->groupBy('m.id')
            ->orderBy('total', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
