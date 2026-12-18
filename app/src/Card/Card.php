<?php

namespace App\Card;

class Card
{
    private string $suit;
    private string $value;

    private const UNICODE_START = [
        'Spades' => 0x1F0A1,
        'Hearts' => 0x1F0B1,
        'Diamonds' => 0x1F0C1,
        'Clubs' => 0x1F0D1,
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

    public function __construct(string $suit, string $value)
    {
        $this->suit = $suit;
        $this->value = $value;
    }

    public function getSuit(): string
    {
        return $this->suit;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function getUnicodeSymbol(): string
    {
        if ($this->value === 'Joker') {
            return mb_chr(0x1F0CF, 'UTF-8');
        }

        $start = self::UNICODE_START[$this->suit];
        $offset = array_search($this->value, self::VALUES);

        // skip offset 11 which is the unused Knight card in the Unicode representation
        if ($offset >= 11) {
            $offset++;
        }

        return mb_chr($start + $offset, 'UTF-8');
    }
}