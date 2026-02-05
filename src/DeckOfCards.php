<?php

namespace Php\Package;

require_once '../vendor/autoload.php';

class DeckOfCards
{
    public $deck;

    public function __construct($array)
    {
        $this->deck = collect($array)
        ->map(function ($card, $key)
        {
            return array_fill(0, 4, $card);
        })
        ->flatten();
    }

    public function getShuffled(): array
    {
        return $this->deck
        ->shuffle()
        ->all();
    }
}

$col = new DeckOfCards([8, 9, 'king', 'ace']);

print_r($col->getShuffled());