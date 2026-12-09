<?php

use PHPUnit\Framework\Attributes\Test;

use PHPUnit\Framework\TestCase;
use William\Turn;

class TurnTest extends TestCase
{
    public function testPhpUnitWorks()
    {
        $this->assertTrue(true);
    }

    #[Test]
    public function turn_starts_with_untap_phase()
    {
        $turn = new Turn();
        $this->assertEquals(Turn::PHASE_UNTAP, $turn->phase());
    }

    #[Test]
    public function end_untap_moves_to_upkeep_phase()
    {
        $turn = new Turn();
        $turn->endPhase();
        $this->assertEquals(Turn::PHASE_UPKEEP, $turn->phase());
    }
}
