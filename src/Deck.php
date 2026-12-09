<?php

namespace William;

use Illuminate\Support\Collection;
use William\Cards\BasicLand;
use William\Exceptions\NoCardsLeftException;

class Deck extends CardCollection
{
    private $cards;
    private $drawn;

    public function __construct(?array $cards = null)
    {
        if ($cards === null) {
            $cards = [];
            for ($pair = 0; $pair < 30; $pair++) {
                $cards[] = BasicLand::make('Forest');
                $cards[] = BasicLand::make('Mountain');
            }
        }

        $this->cards = new Collection($cards);
        $this->drawn = new Collection();
    }

    public function cards()
    {
        return $this->cards;
    }

    public function drawCard()
    {
        return $this->draw(1)->first();
    }

    public function draw($number = 1)
    {
        $drawnCards = new Collection();

        while ($number > 0) {
            if ($this->cards->count() <= 0) {
                throw new NoCardsLeftException();
            }

            $number--;
            $card = $this->cards->pop();
            $this->drawn->push($card);
            $drawnCards->push($card);
        }

        return $drawnCards;
    }

    public function size()
    {
        return count($this->cards);
    }
}
