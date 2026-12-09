<?php

use PHPUnit\Framework\Attributes\Test;

use William\Battlefield;
use William\CardCollection;

class BattlefieldTest extends TestCase
{
    #[Test]
    public function php_unit_works()
    {
        $this->assertTrue(true);
    }

    #[Test]
    public function battlefield_is_a_card_collection()
    {
        $battlefield = new Battlefield();
        $this->assertInstanceOf(CardCollection::class, $battlefield);
    }
}
