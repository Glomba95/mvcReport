<?php

namespace App\Controller;

use App\Card\Deck;
use App\Card\Hand;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
// use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class PlayingCardsController extends AbstractController
{
    #[Route("/card", name: "card")]
    public function cardlanding(): Response
    {
        return $this->render('cards/card.html.twig');
    }

    #[Route("/card/deck", name: "card_deck")]
    public function deck(SessionInterface $session): Response
    {
        $deck = $session->get('deck');

        if (!$deck) {
            $deck = new Deck();
            $session->set('deck', $deck);
        }

        $cards = $deck->getCards();

        return $this->render('cards/deck.html.twig', [
            'cards' => $cards
        ]);
    }

    #[Route("/card/deck/shuffle", name: "card_deck_shuffle")]
    public function shuffleDeck(SessionInterface $session): Response
    {
        $deck = new Deck();
        $deck->shuffle();

        $session->set('deck', $deck);

        $cards = $deck->getCards();

        return $this->render('cards/deck.html.twig', [
            'cards' => $cards
        ]);
    }

    #[Route("/card/deck/draw", name: "card_deck_draw")]
    public function drawCard(SessionInterface $session): Response
    {
        $deck = $session->get('deck');

        if (!$deck) {
            $deck = new Deck();
            $session->set('deck', $deck);
        }

        $card = $deck->draw();

        $session->set('deck', $deck);

        return $this->render('cards/draw.html.twig', [
            'card' => $card,
            'remaining' => $deck->getDeckSize()
        ]);
    }

    #[Route("/card/deck/draw/{number<\d+>}", name: "card_deck_draw_num")]
    public function drawCards(int $number, SessionInterface $session): Response
    {
        $deck = $session->get('deck');

        if (!$deck) {
            $deck = new Deck();
        }

        $deckSize = $deck->getDeckSize();

        if ($number > $deckSize) {
            throw new \Exception("Can not draw more cards than remaining in deck");
        }


        $hand = new Hand();

        for ($i = 1; $i <= $number; $i++) {
            $card = $deck->draw();

            if ($card === null) {
                break;
            }

            $hand->add($card);
        }

        $session->set('deck', $deck);

        $data = [
            'hand' => $hand,
            'remaining' => $deckSize
        ];

        return $this->render('cards/draw_many.html.twig', $data);
    }
}