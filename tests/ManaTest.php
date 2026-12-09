<?php

use PHPUnit\Framework\Attributes\Test;
use William\Exceptions\ManaTypeNotFoundException;
use William\Mana;

class ManaTest extends TestCase
{
    public function testOne()
    {
        $this->assertTrue(true);
    }

    #[Test]
    public function tapping_forest_produces_green_mana()
    {
        $game = $this->startTestGame();
        $game->drawOpeningHands();
        $game->activePlayer()->play('Forest');
        $game->activePlayer()->tap('Forest');

        $this->assertEquals(Mana::GREEN, $game->activePlayer()->manaPool()->first()->type());
    }

    #[Test]
    public function tapping_mountain_produces_red_mana()
    {
        $game = $this->startTestGame();
        $game->drawOpeningHands();
        $game->activePlayer()->play('Mountain');
        $game->activePlayer()->tap('Mountain');

        $this->assertEquals(Mana::RED, $game->activePlayer()->manaPool()->first()->type());
    }

    #[Test]
    public function trying_to_find_invalid_mana_type_throws_exception()
    {
        $this->expectException(ManaTypeNotFoundException::class);
        Mana::findByName('invalid_name');
    }
}
