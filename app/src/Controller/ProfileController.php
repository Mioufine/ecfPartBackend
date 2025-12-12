<?php

namespace App\Controller;

use App\Entity\Car;
use App\Entity\User;
use App\Form\CarType;
use App\Form\ProfileType;
use App\Security\Voter\CarVoter;
use App\Security\Voter\ProfileVoter;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


#[Route('/profile')]
final class ProfileController extends AbstractController
{
    #[Route('/', name: 'profile', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function showMe(): Response
    {
        $user = $this->getUser();
        
        if (!$user) {
            return $this->redirectToRoute('login');
        }
        
        $cars = $user->getCars();
        $newCar = new Car();
        $formCar = $this->createForm(CarType::class, $newCar);
        
        return $this->render('profile/show.html.twig', [
            'user' => $user,
            'cars' => $cars,
            'formCar' => $formCar
        ]);
    }
    
    #[Route('/car/new', name: 'profile_new_car', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function newCar(Request $request, EntityManagerInterface $em): Response
    {

        
        $car = new Car();
        $formCar = $this->createForm(CarType::class, $car);
        $formCar->handleRequest($request);
        
        if ($formCar->isSubmitted()) {
            
            if ($formCar->isValid()) {
                $car->setUser($this->getUser());
                
                $em->persist($car);
                $em->flush();
                
                dump('SUCCÈS - ID:', $car->getId());

                $this->addFlash('success', 'Voiture créée avec succès !');
                return $this->redirectToRoute('profile');
            }
        }
        
        $user = $this->getUser();
        $cars = $user->getCars();
        
        foreach ($formCar->getErrors(true) as $error) {
            $this->addFlash('error', $error->getMessage());
        }
        
        return $this->render('profile/show.html.twig', [
            'user' => $user,
            'cars' => $cars,
            'formCar' => $formCar
        ]);
    }

    #[Route('car/delete/{id}', name: 'delete_car', requirements:['id'=>'\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function deleteCar(Car $car, EntityManagerInterface $em)
    {
        dump($car);
        dump($car->getUser());
        $this->denyAccessUnlessGranted(CarVoter::DELETE, $car, 'Vous ne pouvez pas supprimer cette voiture.');
        foreach ($car->getCarshare() as $carshare) {
            if ($carshare->getStatut() === 0) {
                $this->addFlash('error', 'Cette voiture contient des trajets en cours.');
                return $this->redirectToRoute('profile');
            } else if ($carshare->getStatut() === 1 ) {
                $em->remove($carshare);
                $em->remove($car);
                $em->flush();
                $this->addFlash('success', 'La voiture a bien été supprimée.');

            }
        }
        
        return $this->redirectToRoute('profile');

    }

    #[Route('/edit', name: 'profile_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function editUser(Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user) {
            return $this->redirectToRoute('login');
        }
        $this->denyAccessUnlessGranted(ProfileVoter::EDIT, $user, 'Vous ne pouvez pas éditer ce profil.');

        $formUser = $this->createForm(ProfileType::class, $user);
        $formUser->handleRequest($request);

        if ($formUser->isSubmitted() && $formUser->isValid()) {   
            $pictureFile = $formUser->get('picture')->getData();
        
            if ($pictureFile) {
                $pictureData = file_get_contents($pictureFile->getPathname());
                if ($pictureData === false) {
                    $this->addFlash('error', 'Erreur lors de la lecture de l\'image');
                    return $this->redirectToRoute('profile_edit',['id' => $user->getId()]);
                }
                $user->setPicture($pictureData);
            }
            
            $em->flush();
            $this->addFlash('success', 'Le profil a bien été modifié');
            return $this->redirectToRoute('profile');
        }

        return $this->render('profile/edit.html.twig', [
            'user' => $user,
            'profileForm' => $formUser,
            'title' => 'Modifier: '
        ]);
    }
}
