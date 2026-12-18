<?php

namespace App\Card;

use App\Card\Card;

class Deck
{
    protected array $cards = [];

    private const SUITS = [
        'Spades',
        'Hearts',
        'Diamonds',
        'Clubs',
    ];

    private const VALUES = [
        'Ace',
        '2',
        '3',
        '4',
        '5',
        '6',
        '7',
        '8',
        '9',
        '10',
        'Jack',
        'Queen',
        'King',
    ];

    public function __construct()
    {
        foreach (self::SUITS as $suit) {
            foreach (self::VALUES as $value) {
                $this->cards[] = new Card($suit, $value);
            }
        }
    }

    public function getCards(): array
    {
        return $this->cards;
    }

    public function getDeckSize(): int
    {
        return count($this->cards);
    }

    public function shuffle(): void
    {
        shuffle($this->cards);
    }

    public function draw(): ?Card
    {
        return array_pop($this->cards);
    }
}