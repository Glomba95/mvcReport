<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PlayingCardsController extends AbstractController
{
    #[Route("/card", name: "card")]
    public function cardlanding(): Response
    {
        return $this->render('card.html.twig');
    }
}