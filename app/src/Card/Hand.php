<?php

namespace App\Card;

class Hand
{
    private array $cards = [];

    public function add(Card $card): void
    {
        $this->cards[] = $card;
    }

    public function getHand(): array
    {
        return $this->cards;
    }

    public function getHandSize(): int
    {
        return count($this->cards);
    }
}