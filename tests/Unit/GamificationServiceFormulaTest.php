<?php

namespace Tests\Unit;

use App\Services\BadgeService;
use App\Services\GamificationService;
use PHPUnit\Framework\TestCase;

class GamificationServiceFormulaTest extends TestCase
{
    private GamificationService $svc;

    protected function setUp(): void
    {
        parent::setUp();
        $this->svc = new GamificationService(new BadgeService);
    }

    public function test_xp_required_for_level_matches_spec(): void
    {
        $this->assertSame(0, $this->svc->xpRequiredForLevel(1));
        $this->assertSame(50, $this->svc->xpRequiredForLevel(2));
        $this->assertSame(150, $this->svc->xpRequiredForLevel(3));
        $this->assertSame(300, $this->svc->xpRequiredForLevel(4));
        $this->assertSame(500, $this->svc->xpRequiredForLevel(5));
        $this->assertSame(750, $this->svc->xpRequiredForLevel(6));
    }

    public function test_level_from_representative_xp_values(): void
    {
        $this->assertSame(1, $this->svc->calculateLevelFromXp(0));
        $this->assertSame(1, $this->svc->calculateLevelFromXp(49));
        $this->assertSame(2, $this->svc->calculateLevelFromXp(50));
        $this->assertSame(2, $this->svc->calculateLevelFromXp(149));
        $this->assertSame(3, $this->svc->calculateLevelFromXp(150));
        $this->assertSame(4, $this->svc->calculateLevelFromXp(300));
    }

    public function test_progress_within_level_at_level_boundary(): void
    {
        $this->assertSame(0.0, $this->svc->progressPercentage(50));
        $this->assertEqualsWithDelta(99.0, $this->svc->progressPercentage(149), 0.0001);
    }

    public function test_xp_into_and_needed_for_next(): void
    {
        $this->assertSame(40, $this->svc->xpIntoCurrentLevel(90));
        $this->assertSame(60, $this->svc->xpNeededForNextLevel(90));
    }
}
