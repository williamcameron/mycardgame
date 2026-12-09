<?php

namespace William;

use Illuminate\Support\Collection;

class CardCollection extends Collection
{
    public function getByName($name)
    {
        foreach ($this->items as $key => $card) {
            if ($card->name() == $name) {
                $this->pull($key);

                return $card;
            }
        }
    }

    public function add($value)
    {
        $this->push($value);
    }

    public function size()
    {
        return $this->count();
    }

    public function remove($cards)
    {
        $this->pop($cards);
    }
}
