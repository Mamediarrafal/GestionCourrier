<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BannetteController extends AbstractController
{
    #[Route('/bannette/circuit-avis', name: 'app_bannette_circuit_avis')]
    public function circuitAvis(): Response
    {
        // For now, render a simple template with placeholder content
        return $this->render('bannette/circuit_avis.html.twig');
    }
}
