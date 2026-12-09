<?php

use William\Cards\BasicLand;
use William\Cards\Creature;
use William\Game;
use William\Player;

class TestCase extends \PHPUnit\Framework\TestCase
{
    protected function basicLandCard(): BasicLand
    {
        return BasicLand::make('Forest');
    }

    protected function basicCreatureCard($specificCardName = 'Balduvian Bears'): Creature
    {
        return Creature::make($specificCardName);
    }

    protected function startTestGame(): Game
    {
        $game = new Game();
        $game->addPlayer(new Player());
        $game->addPlayer(new Player());
        $game->start();

        return $game;
    }
}
