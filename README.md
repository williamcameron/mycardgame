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

## Roadmap

| Priority | Milestone | Done when |
| --- | --- | --- |
| 1 | Make game setup and turns deterministic | Tests can provide deck order and player names, the game enforces two players, and a complete sequence of phases rotates the active player. |
| 2 | Enforce card and mana rules | A land moves from hand to battlefield before it can produce mana, a tapped land cannot produce mana again until untapped, and a failed play leaves the hand, battlefield, and mana pool unchanged. |
| 3 | Complete a small two-player match | Players can draw, play cards, attack, block, take damage, and finish a match by reaching a win condition. An end-to-end test covers one full match. |
| 4 | Add a local play interface | A CLI can start a match with original starter decks, show the current state, and replay a saved sequence of moves. |

Build each milestone on the engine and add tests for legal moves, rejected moves, and their effects on game state. Review Composer updates and run `composer audit --locked` as part of dependency maintenance.
