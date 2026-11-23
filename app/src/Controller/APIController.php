<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class APIController extends AbstractController
{
    #[Route('/api', name: 'api_index')]
    public function apiindex(): Response
    {
        return $this->render('api.html.twig');
    }

    #[Route('/api/quote', name: 'json_quote')]
    public function quote(): JsonResponse
    {
        // TODO Fixa citat
        $quotes = [
            'Citat 1',
            'Citat 2',
            'Citat 3'
        ];

        $quote = $quotes[array_rand($quotes)];

        $data = [
            'quote' => $quote,
            'date' => date('Y-m-d'),
            'timestamp' => time()
        ];

        $response = new JsonResponse($data);
        $response->setEncodingOptions(
            $response->getEncodingOptions() | JSON_PRETTY_PRINT
        );
        return $response;
    }
}
