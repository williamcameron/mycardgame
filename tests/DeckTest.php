<?php

use PHPUnit\Framework\Attributes\Test;
use William\CardCollection;
use William\Cards\Card;
use William\Deck;
use William\Exceptions\NoCardsLeftException;

class DeckTest extends TestCase
{
    #[Test]
    public function deck_is_a_deck()
    {
        $deck = new Deck();
        $this->assertInstanceOf(Deck::class, $deck);
    }

    #[Test]
    public function deck_is_a_card_collection()
    {
        $this->assertInstanceOf(CardCollection::class, new Deck());
    }

    #[Test]
    public function deck_has_60_cards_by_default()
    {
        $deck = new Deck();
        $this->assertCount(60, $deck->cards());
    }

    #[Test]
    public function drawing_from_deck_gives_a_card()
    {
        $deck = new Deck();
        $card = $deck->drawCard();
        $this->assertInstanceOf(Card::class, $card);
    }

    #[Test]
    public function drawing_more_than_one_adjusts_deck_accordingly()
    {
        $deck = new Deck();
        $deck->draw(5);

        $this->assertCount(55, $deck->cards());
    }

    #[Test]
    public function drawing_from_deck_reduces_count()
    {
        $deck = new Deck();
        $deck->draw();
        $this->assertCount(59, $deck->cards());
    }

    #[Test]
    public function drawing_more_than_deck_size_throws_no_cards_left_exception()
    {
        $deck = new Deck();
        $deck->draw(60);

        $this->expectException(NoCardsLeftException::class);
        $deck->drawCard();
    }
}
