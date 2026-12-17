<?php

namespace App\Card;

class DeckWithJokers extends Deck
{
    public function __construct()
    {
        parent::__construct();

        $this->cards[] = new Card('Clubs', 'Joker');
        $this->cards[] = new Card('Spades', 'Joker');
    }
}