<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LuckyController extends AbstractController
{
    #[Route("/lucky", name: "lucky")]
    public function lucky(): Response
    {
        $prophecies = [
            'Undvik ankor framöver.',
            'Oraklet har stängt pga VAB. Återkom senare.',
            'Torsdagar är signifikanta, men oklart hur.',
            'Du bör investera i fler skedar.',
            'Akta dig för ovanligt självsäkra människor.',
            'Undvik ögonkontakt med medelstora djur under de kommande två veckorna.',
        ];

        $prophecy = $prophecies[array_rand($prophecies)];

        $data = [
            'prophecy' => $prophecy,
        ];

        return $this->render('lucky.html.twig', $data);
    }
}
