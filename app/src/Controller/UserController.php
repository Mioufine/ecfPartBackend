<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class UserController extends AbstractController
{
    #[Route('/user-{id}', name: 'show_user', requirements:['id'=> Requirement::DIGITS], methods: ['GET'])]
    public function index(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $user = $em-> getRepository(User::class)-> findOneBy([
            'id' => $id
        ]);

        if(!$user){
            throw $this -> createNotFoundExection('Aucun utilisateur trouvé avec' . $id );
        }
        return $this->render('user/show.html.twig', [
            'user' => $user
        ]);
    }
}
