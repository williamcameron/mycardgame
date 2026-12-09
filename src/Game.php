<?php

namespace William;

use DomainException;
use Illuminate\Support\Collection;
use William\Exceptions\NoPlayersException;
use William\Exceptions\NotEnoughPlayersException;

class Game
{
    private $players;
    private $started;
    private $turn;

    public function __construct()
    {
        $this->players = new Collection();
        $this->started = false;
        $this->turn = 0;
    }

    public function activePlayer()
    {
        $playerIndex = ($this->turn + 1) % 2;

        return $this->players->all()[$playerIndex];
    }

    public function start()
    {
        $playerCount = $this->players->count();

        if ($playerCount == 0) {
            throw new NoPlayersException();
        }

        if ($playerCount == 1) {
            throw new NotEnoughPlayersException();
        }

        if ($playerCount > 2) {
            throw new DomainException('A game can start with at most two players.');
        }

        $this->started = true;
        $this->turn = 1;
    }

    public function drawOpeningHands()
    {
        foreach ($this->players as $player) {
            for ($cardsDrawn = 0; $cardsDrawn < 7; $cardsDrawn++) {
                $player->hand()->add($player->deck()->drawCard());
            }
        }
    }

    public function players()
    {
        return $this->players;
    }

    public function addPlayer(Player $player)
    {
        $this->players->push($player);
    }

    public function started()
    {
        return $this->started;
    }

    public function turn()
    {
        return $this->turn;
    }

    public function endTurn()
    {
        $this->turn++;
    }
}
