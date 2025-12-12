<?php

namespace App\Controller;

use App\Entity\Admin;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class AdminController extends AbstractController
{
    #[Route('/admin-{id}', name: 'show_admin', requirements:['id'=> Requirement::DIGITS], methods: ['GET'])]
    public function index(int $id, EntityManagerInterface $em, Request $request): Response
    {
        $adminUser = $em-> getRepository(Admin::class)-> findOneBy([
            'id' => $id
        ]);
        if(!$adminUser){
            throw $this -> createNotFoundExection('Aucun utilisateur trouvé avec' . $id );
        }
        return $this->render('admin/index.html.twig', [
            'adminUser' => $adminUser
        ]);
    }

    
}
