<?php

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use William\Cards\BasicLand;
use William\Deck;
use William\Game;
use William\Player;

#[Group('deterministic-setup')]
class GameSetupTest extends TestCase
{
    #[Test]
    public function a_deck_draws_supplied_cards_from_the_top(): void
    {
        $bottomCard = BasicLand::make('Forest');
        $topCard = BasicLand::make('Mountain');
        $deck = new Deck([$bottomCard, $topCard]);

        $this->assertSame($topCard, $deck->drawCard());
        $this->assertSame($bottomCard, $deck->drawCard());
        $this->assertSame(0, $deck->size());
    }

    #[Test]
    public function a_player_exposes_their_supplied_name_and_deck(): void
    {
        $deck = new Deck();
        $player = new Player('Alice', $deck);

        $this->assertSame('Alice', $player->name());
        $this->assertSame($deck, $player->deck());
    }

    #[Test]
    public function opening_hands_follow_each_players_deck_order(): void
    {
        $aliceDeck = array_map(
            static fn (string $name) => BasicLand::make($name),
            ['Forest', 'Mountain', 'Forest', 'Forest', 'Mountain', 'Forest', 'Mountain', 'Mountain'],
        );
        $bobDeck = array_map(
            static fn (string $name) => BasicLand::make($name),
            ['Mountain', 'Forest', 'Mountain', 'Mountain', 'Forest', 'Mountain', 'Forest', 'Forest'],
        );
        $alice = new Player('Alice', new Deck($aliceDeck));
        $bob = new Player('Bob', new Deck($bobDeck));

        $game = new Game();
        $game->addPlayer($alice);
        $game->addPlayer($bob);
        $game->start();
        $game->drawOpeningHands();

        $this->assertSame(array_reverse(array_slice($aliceDeck, 1)), $alice->hand()->all());
        $this->assertSame(array_reverse(array_slice($bobDeck, 1)), $bob->hand()->all());
        $this->assertSame([$aliceDeck[0]], $alice->deck()->cards()->all());
        $this->assertSame([$bobDeck[0]], $bob->deck()->cards()->all());
    }

    #[Test]
    public function starting_with_three_players_is_rejected_without_starting_a_turn(): void
    {
        $game = new Game();
        $game->addPlayer(new Player('Alice'));
        $game->addPlayer(new Player('Bob'));
        $game->addPlayer(new Player('Charlie'));

        $this->expectException(DomainException::class);

        try {
            $game->start();
        } finally {
            $this->assertFalse($game->started());
            $this->assertSame(0, $game->turn());
        }
    }
}
