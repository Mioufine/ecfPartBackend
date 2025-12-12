<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Carshare;
use App\Form\SearchCarshareType;
use App\Repository\UserRepository;
use App\Repository\CarshareRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class CarshareController extends AbstractController
{
     #[Route('/covoiturage', name: 'covoiturage', methods: ['GET'])]
     #[IsGranted('ROLE_USER')]
    public function show(Request $request, CarshareRepository $carshareRepo): Response
    {
        $form = $this->createForm(SearchCarshareType::class);
        $form->handleRequest($request);

        $departureCity = null;
        $arrivalCity = null;
        $date = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $departureCity = $data['departureCity'] ?? null;
            $arrivalCity = $data['arrivalCity'] ?? null;
            $date = $data['date'] ?? null;
        }

        $carshares = $carshareRepo->searchTravels($departureCity, $arrivalCity, $date);

        return $this->render('carshare/show.html.twig', [
            'carshares' => $carshares,
            'searchForm' => $form
        ]);
    }

    #[Route('/covoiturage/{id}/reserver', name: 'carshare_book', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function bookTravel(int $id, Request $request, EntityManagerInterface $em): Response
    {
        $submittedToken = $request->request->get('_token');
        if (!$this->isCsrfTokenValid('book-carshare-' . $id, $submittedToken)) {
            throw $this->createAccessDeniedException('Token CSRF invalide.');
        }

        $user = $this->getUser();
        
        $carshare = $em->getRepository(Carshare::class)->find($id);
        
        if (!$carshare) {
            throw $this->createNotFoundException('Trajet non trouvé.');
        }

        if ($carshare->getSeat() <= 0) {
            $this->addFlash('error', 'Ce trajet n\'a plus de places disponibles.');
            return $this->redirectToRoute('covoiturage');
        }

        if ($carshare->getUserCreator() === $user) {
            $this->addFlash('error', 'Vous ne pouvez pas réserver votre propre trajet.');
            return $this->redirectToRoute('covoiturage');
        }

        if ($carshare->getUser()->contains($user)) {
            $this->addFlash('error', 'Vous avez déjà réservé ce trajet.');
            return $this->redirectToRoute('covoiturage');
        }

        $price = (float) $carshare->getPrice();
        $creditsNeeded = (int) ceil($price / 5); 
        $totalCredits = $creditsNeeded + 1; // +1 crédit de commission

        if ($user->getCredit() < $totalCredits) {
            $this->addFlash('error', sprintf(
                'Crédits insuffisants. Vous avez %d crédits, il en faut %d (%d pour le trajet + 1 de commission).',
                $user->getCredit(),
                $totalCredits,
                $creditsNeeded
            ));
            return $this->redirectToRoute('covoiturage');
        }

        try {
            // Débiter les crédits 
            $user->setCredit($user->getCredit() - $totalCredits);
            
            // Créditer le conducteur 
            $creator = $carshare->getUserCreator();
            $creator->setCredit($creator->getCredit() + $creditsNeeded);
            
            // Ajouter l'utilisateur 
            $carshare->addUser($user);
            
            // Rétirer les places prise
            $carshare->setSeat($carshare->getSeat() - 1);
            
            $em->flush();

            $this->addFlash('success', sprintf(
                'Réservation confirmée ! %d crédits débités (dont 1 crédit de commission).',
                $totalCredits
            ));
            
            return $this->redirectToRoute('covoiturage');

        } catch (\Exception $e) {
            $this->addFlash('error', 'Erreur lors de la réservation : ' . $e->getMessage());
            return $this->redirectToRoute('covoiturage');
        }
    }

    
}
