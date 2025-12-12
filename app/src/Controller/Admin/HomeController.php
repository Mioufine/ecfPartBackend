<?php

namespace App\Controller\Admin;


use App\Entity\User;
use App\Entity\Carshare;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/admin', name:'admin')]

final class HomeController extends AbstractController
{
    #[Route('/', name:'_home', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function board(EntityManagerInterface $em, Request $request): Response
    {
        $users= $em->getRepository(User::class)->findAll();
        $carshares= $em->getRepository(Carshare::class)->findAll();
        
        $totalUsers = count($users);
        $totalCarshares = count($carshares);
 
        $totalCommissions = 0;
        foreach ($carshares as $carshare) {
            $reservations = $carshare->getUser()->count(); 
            $totalCommissions += $reservations; 
        }

        $totalCommissionsEuros = $totalCommissions * 5;
        $commissionsByMonth = $this->getCommissionsByMonth($em);
        dump($commissionsByMonth);

        return $this->render('admin/index.html.twig', [
            'totalUsers' => $totalUsers,
            'totalCarshares' => $totalCarshares,
            'totalCommissions' => $totalCommissions,
            'totalCommissionsEuros' => $totalCommissionsEuros,
            'commissionsByMonth' => $commissionsByMonth,
            'users' => $users,
            'carshares' => $carshares
            
        ]);
    }

    #[Route('/users', name: '_users', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function listUsers(EntityManagerInterface $em, Request $request): Response
    {
        $users= $em->getRepository(User::class)->findAll();

        return $this->render('admin/partials/_users.html.twig', [
            'users' => $users
            
        ]);
    }

    #[Route('/carshares', name:'_carshares', methods: ['GET'])]
    #[IsGranted('ROLE_ADMIN')]
    public function listCarshares(EntityManagerInterface $em, Request $request): Response
    {
        $carshares= $em->getRepository(Carshare::class)->findAll();
        
        return $this->render('admin/partials/_carshares.html.twig', [
            'carshares' => $carshares
            
        ]);
    }
    private function getCommissionsByMonth(EntityManagerInterface $em): array
    {
        $query = $em->createQuery(
            'SELECT SUBSTRING(c.createAt, 1, 7) as month, SUM(c.price +5) as totalCommission
            FROM App\Entity\Carshare c
            GROUP BY month
            ORDER BY month'
        );
        $results = $query->getResult();

        $commissions = [];
        foreach ($results as $result) {
            $commissions[$result['month']] = $result['totalCommission'];
        }

        // Remplir les mois manquants avec 0
        $allMonths = $this->getAllMonthsInRange('2025-01', date('Y-m')); // À adapter selon tes besoins
        foreach ($allMonths as $month) {
            if (!isset($commissions[$month])) {
                $commissions[$month] = 0;
            }
        }

        ksort($commissions); // Trier par mois

        return [
            'labels' => array_keys($commissions),
            'data' => array_values($commissions),
        ];
    }

    /**
     * Génère une liste de tous les mois entre deux dates.
     */
    private function getAllMonthsInRange(string $start, string $end): array
    {
        $startDate = new \DateTime($start . '-01');
        $endDate = new \DateTime($end . '-01');

        $interval = new \DateInterval('P1M');
        $period = new \DatePeriod($startDate, $interval, $endDate->modify('+1 month'));

        $months = [];
        foreach ($period as $date) {
            $months[] = $date->format('Y-m');
        }

        return $months;
    }
}