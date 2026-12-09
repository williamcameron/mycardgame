<?php

use PHPUnit\Framework\Attributes\Test;
use William\Deck;
use William\Player;

class PlayerTest extends TestCase
{
    #[Test]
    public function player_is_a_player()
    {
        $player = new Player();
        $this->assertInstanceOf(Player::class, $player);
    }

    #[Test]
    public function player_has_a_deck()
    {
        $player = new Player();
        $this->assertInstanceOf(Deck::class, $player->deck());
    }

    #[Test]
    public function player_starts_with_an_empty_battlefield()
    {
        $player = new Player();
        $this->assertEquals(0, $player->battlefield()->size());
    }
}
