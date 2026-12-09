# My Card Game

[![Tests](https://github.com/williamcameron/mycardgame/actions/workflows/tests.yml/badge.svg)](https://github.com/williamcameron/mycardgame/actions/workflows/tests.yml)

Based on MTG - [Basic Rules](http://media.wizards.com/images/magic/resources/rules/EN_MTGM14_PrintedRulebook_LR.pdf), [Comprehensive Rules](http://media.wizards.com/images/magic/tcg/resources/rules/MagicCompRules_21031101.pdf) and Card Library from [The Gatherer](http://gatherer.wizards.com/Pages/Search/Default.aspx).

All rules, names, logic, images, mechanics and anything that isn't mine copyright and trademark Wizards.   This is purely a hobby project and not intended to upset anyone :) (Just saying).

Building up using BDD and TDD methodologies to work from cards in decks and slowly introduce mechanics and rules as we go along.

## Development

Use PHP 8.4.1 or newer in the PHP 8 series, Composer 2, and the PHP extensions required by PHPUnit and the development tools. Install from the committed lock file and run the suite.

```sh
composer install
composer check-platform-reqs
composer test
```

PHP source and tests use PSR-12. Run the formatter or check the style without editing files.

```sh
vendor/bin/php-cs-fixer fix --sequential
vendor/bin/php-cs-fixer check --sequential
```

## Developer reference

The library runs in memory and uses the `William` namespace. Load Composer's autoloader, add two players, start the game, and deal their opening hands.

```php
require __DIR__ . '/vendor/autoload.php';

use William\Cards\BasicLand;
use William\Deck;
use William\Game;
use William\Player;

// Create separate card objects for each player.
$makeDeck = static fn (): Deck => new Deck([
    BasicLand::make('Forest'),
    BasicLand::make('Mountain'),
    BasicLand::make('Forest'),
    BasicLand::make('Mountain'),
    BasicLand::make('Forest'),
    BasicLand::make('Mountain'),
    BasicLand::make('Forest'),
    BasicLand::make('Mountain'), // Top of the deck, drawn first.
]);

$game = new Game();
$game->addPlayer(new Player('Alice', $makeDeck()));
$game->addPlayer(new Player('Bob', $makeDeck()));
$game->start();
$game->drawOpeningHands();

echo $game->activePlayer()->name(); // Alice
$game->endTurn();
echo $game->activePlayer()->name(); // Bob
```

| Feature | Current behavior |
| --- | --- |
| Game setup | `start()` requires exactly two registered players and starts turn 1 with the first player. Zero players, one player, and more than two players raise `NoPlayersException`, `NotEnoughPlayersException`, and `DomainException`, respectively. Call `drawOpeningHands()` separately to draw seven cards per player. |
| Decks | `new Deck()` creates 60 alternating Forest and Mountain cards. `new Deck($cards)` uses the supplied card objects, with the final array element on top. `drawCard()` returns one card, `draw($number)` returns a collection in draw order, and `cards()` and `size()` expose what remains. Drawing past the end throws `NoCardsLeftException` after any available cards have been drawn. |
| Players and zones | `Player` accepts an optional name and deck. It exposes `name()`, `deck()`, `hand()`, `battlefield()`, and `manaPool()`. `health()` returns the starting value of 20. |
| Turns | `turn()` returns the turn number, and `endTurn()` switches the active player by advancing it. The standalone `Turn` object starts at untap and advances to upkeep with `endPhase()`. Integrating phase progression with `Game` is upcoming. |
| Cards | The built-in definitions are Forest, Mountain, Balduvian Bears, and Norwood Ranger. Cards expose names, type checks, costs, and tapped state. Creatures expose power and toughness, and basic lands expose the mana color they produce. |
| Prototype play and mana | `play($name)` looks up a card by name in the hand. The current prototype moves cards to the battlefield and spends one mana if available, with a hard-coded rejection for Balduvian Bears. `tap($name)` currently removes a matching land from the hand and adds green or red mana. Battlefield tapping and general cost validation are planned. |

Run the focused setup specs with `composer test -- --group deterministic-setup`.

## Roadmap

| Priority | Milestone | Done when |
| --- | --- | --- |
| 1 | Complete turn phase sequencing | Deterministic two-player setup is implemented. Next, a complete sequence of phases should rotate the active player and reset the phase for the incoming turn. |
| 2 | Enforce card and mana rules | A land moves from hand to battlefield before it can produce mana, a tapped land cannot produce mana again until untapped, and a failed play leaves the hand, battlefield, and mana pool unchanged. |
| 3 | Complete a small two-player match | Players can draw, play cards, attack, block, take damage, and finish a match by reaching a win condition. An end-to-end test covers one full match. |
| 4 | Add a local play interface | A CLI can start a match with original starter decks, show the current state, and replay a saved sequence of moves. |

Build each milestone on the engine and add tests for legal moves, rejected moves, and their effects on game state. Review Composer updates and run `composer audit --locked` as part of dependency maintenance.
