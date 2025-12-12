<?php

namespace App\Controller;

use App\Form\SearchCarshareType;
use App\Repository\CarshareRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(Request $request, CarshareRepository $carshareRepo): Response
    {
        $form = $this->createForm(SearchCarshareType::class);
        $form->handleRequest($request);

        // Récupérer les critères de recherche
        $departureCity = null;
        $arrivalCity = null;
        $date = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $departureCity = $data['departureCity'] ?? null;
            $arrivalCity = $data['arrivalCity'] ?? null;
            $date = $data['date'] ?? null;

            return $this->redirectToRoute('covoiturage');
        }

        // Rechercher les trajets avec les filtres
        $carshares = $carshareRepo->searchTravels($departureCity, $arrivalCity, $date);

        return $this->render('home/index.html.twig', [
            'carshares' => $carshares,
            'searchForm' => $form
        ]);
    }
}
