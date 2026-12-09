<?php

use PHPUnit\Framework\Attributes\Test;

    class DeckTest extends TestCase
    {
        private function defaultDeck()
        {
            return new William\Deck();
        }

        #[Test]
        public function deck_is_a_deck()
        {
            $deck = $this->defaultDeck();
            $this->assertInstanceOf("William\Deck", $deck);
        }

        #[Test]
        public function deck_is_a_card_collection()
        {
            $this->assertInstanceOf("William\CardCollection", $this->defaultDeck());
        }

        #[Test]
        public function deck_has_60_cards_by_default()
        {
            $deck = new William\Deck();
            $this->assertCount(60, $deck->cards());
        }

        #[Test]
        public function drawing_from_deck_gives_a_card()
        {
            $deck = new William\Deck();
            $card = $deck->drawCard();
            $this->assertInstanceOf("William\Cards\Card", $card);
        }

        #[Test]
        public function drawing_more_than_one_adjusts_deck_accordingly()
        {
            $deck = new William\Deck();
            $deck->draw(5);

            $this->assertCount(55, $deck->cards());
        }

        #[Test]
        public function drawing_from_deck_reduces_count()
        {
            $deck = new William\Deck();
            $deck->draw();
            $this->assertCount(59, $deck->cards());
        }

        #[Test]
        public function drawing_more_than_deck_size_throws_no_cards_left_exception()
        {
            $deck = new William\Deck();
            $deck->draw(60);

            $this->expectException(\William\Exceptions\NoCardsLeftException::class);
            $deck->drawCard();        }
    }
