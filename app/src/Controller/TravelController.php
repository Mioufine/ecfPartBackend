<?php

namespace App\Controller;

use App\Entity\Car;
use App\Entity\User;
use DateTimeImmutable;
use App\Entity\Carshare;
use App\Form\CarshareType;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

#[Route('/mes-voyages')]
final class TravelController extends AbstractController
{
    #[Route('/{id}', name: 'travels',requirements:['id' => Requirement::DIGITS],methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function show(int $id, EntityManagerInterface $em): Response
    {
        $car = $em->getRepository(Car::class)->find($id);
        
        
        if(!$car){
            throw $this -> createNotFoundExection( 'Aucun article trouvé avec' . $carId);
        }

        if ($car->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Cette voiture ne vous appartient pas.');
        }

        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('login');
        }
        
        $travels = $car->getCarshare();
        $newTravel = new Carshare();
        $form = $this->createForm(CarshareType::class, $newTravel);

        return $this->render('travel/show.html.twig', [
            'user' => $user,
            'travels' => $travels,
            'car'=>$car,
            'formCarshare' => $form
        ]);
    }

    #[Route('/{id}/new', name: 'travel_new',requirements:['id' => Requirement::DIGITS], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function newTravel(int $id, Request $request, EntityManagerInterface $em): Response
    {
        // Récupérer la voiture
        $car = $em->getRepository(Car::class)->find($id);
        
        if (!$car) {
            throw $this->createNotFoundException('Voiture non trouvée avec l\'ID : ' . $id);
        }

        // Vérifier que la voiture appartient à l'utilisateur
        if ($car->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Cette voiture ne vous appartient pas.');
        }
        
        $travel = new Carshare();
        $form = $this->createForm(CarshareType::class, $travel);
        $form->handleRequest($request);
        
        if ($form->isSubmitted()) {
            
            if (!$form->isValid()) {
                dump('Erreurs:', $form->getErrors(true));
            }
            
            if ($form->isValid()) {
                $travel->setCar($car);
                $travel->setUserCreator($this->getUser());
                $travel-> setCreateAt(new DateTimeImmutable());
                // Le voyage n'a pas commencé = false
                $travel->setStatut(false);

                $em->persist($travel);
                $em->flush();

                $this->addFlash('success', 'Voyage créé avec succès !');
                return $this->redirectToRoute('travels', ['id' => $car->getId()]);
            }
        }
        
        $user = $this->getUser();
        $travels = $car->getCarshare();
        
        foreach ($form->getErrors(true) as $error) {
            $this->addFlash('error', $error->getMessage());
        }
        
        return $this->render('travel/show.html.twig', [
            'user' => $user,
            'travel' => $travel,
            'car' => $car,
            'formCarshare' => $form
        ]);
    }
    
    #[Route('/{id}/complete/{travelId}', name: 'travel_complete', requirements: ['id' => Requirement::DIGITS, 'travelId' => Requirement::DIGITS], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function completeTravel(int $id, int $travelId, EntityManagerInterface $em): Response
    {
        $car = $em->getRepository(Car::class)->find($id);
        
        if (!$car || $car->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Accès refusé.');
        }

        $travel = $em->getRepository(Carshare::class)->find($travelId);
        
        if (!$travel || $travel->getCar() !== $car) {
            throw $this->createNotFoundException('Voyage non trouvé.');
        }
        
        // le voyage est terminé = true
        $travel->setStatut(true);
        $em->flush();
        
        $this->addFlash('success', 'Voyage terminé avec succès !');
        
        return $this->redirectToRoute('travels', ['id' => $car->getId()]);
    }
}
