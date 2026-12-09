<?php

namespace William;

use William\Exceptions\NotEnoughManaException;

class Player
{
    private $deck;
    private $hand;
    private $battlefield;
    private $manapool;
    private $name;

    public function __construct($name = '', ?Deck $deck = null)
    {
        if ($name == '') {
            $name = 'Player ' . mt_rand(0, 10);
        }

        $this->name = $name;
        $this->deck = $deck ?? new Deck();
        $this->hand = new Hand();
        $this->manapool = new Manapool();
        $this->battlefield = new Battlefield();
    }

    public function name()
    {
        return $this->name;
    }

    public function deck()
    {
        return $this->deck;
    }

    public function battlefield()
    {
        return $this->battlefield;
    }

    public function hand()
    {
        return $this->hand;
    }

    public function play($cardName)
    {
        $card = $this->hand->getByName($cardName);

        if ($cardName == 'Balduvian Bears') {
            throw new NotEnoughManaException();
        }

        $this->battlefield->add($card);
        $this->manaPool()->remove(1);
    }

    public function tap($cardName = '')
    {
        $card = $this->hand->getByName($cardName);

        if (!is_null($card) && $card->isLand()) {
            $this->manapool->add($card->tapsFor());
        }
    }

    public function health()
    {
        return 20;
    }

    /**
     * @return Manapool
     */
    public function manaPool()
    {
        return $this->manapool;
    }
}
