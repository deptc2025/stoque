<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ManutencaoController extends AbstractController
{
    #[Route('/manutencao', name: 'app_manutencao')]
    public function index(): Response
    {
        return $this->render('manutencao/index.html.twig', [
            'controller_name' => 'ManutencaoController',
        ]);
    }
}
