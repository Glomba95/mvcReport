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
        $quotes = [
            '"Not all those who wander are lost." — J.R.R. Tolkien',
            '"A day without sunshine is like, you know, night." — Steve Martin',
            '"Outside of a dog, a book is man\'s best friend. Inside of a dog it\'s too dark to read." — Groucho Marx',
            '"I intend to live forever—so far, so good." — Steven Wright'
        ];

        $quote = $quotes[array_rand($quotes)];

        $data = [
            'quote' => $quote,
            'date' => date('Y-m-d'),
            'timestamp' => time()
        ];

        $response = new JsonResponse($data);
        $response->setEncodingOptions(
            JSON_PRETTY_PRINT
            | JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
        );
        
        return $response;
    }
}
