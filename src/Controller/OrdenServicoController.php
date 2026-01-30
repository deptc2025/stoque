<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrdenServicoController extends AbstractController
{
    #[Route('/orden_servico', name: 'app_orden_servico')]
    public function index(): Response
    {
        return $this->render('orden_servico/index.html.twig', [
            'controller_name' => 'OrdenServicoController',
        ]);
    }
}
