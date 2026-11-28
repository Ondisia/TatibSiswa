<?php

namespace Tests\Unit;

use App\Support\SanctionRule;
use PHPUnit\Framework\TestCase;

class SanctionRuleTest extends TestCase
{
    public function test_points_thresholds(): void
    {
        $this->assertSame(0, SanctionRule::forPoints(0)['min_points']);
        $this->assertSame(0, SanctionRule::forPoints(29)['min_points']);
        $this->assertSame(30, SanctionRule::forPoints(30)['min_points']);
        $this->assertSame(30, SanctionRule::forPoints(49)['min_points']);
        $this->assertSame(50, SanctionRule::forPoints(50)['min_points']);
        $this->assertSame(50, SanctionRule::forPoints(74)['min_points']);
        $this->assertSame(75, SanctionRule::forPoints(75)['min_points']);
        $this->assertSame(75, SanctionRule::forPoints(99)['min_points']);
        $this->assertSame(100, SanctionRule::forPoints(100)['min_points']);
        $this->assertSame(100, SanctionRule::forPoints(250)['min_points']);
    }

    public function test_suggestion_matches_tier(): void
    {
        $this->assertStringContainsString('orang tua', SanctionRule::suggestion(30));
        $this->assertStringContainsString('peringatan 1', SanctionRule::suggestion(50));
        $this->assertStringContainsString('skorsing', SanctionRule::suggestion(75));
        $this->assertStringContainsString('peringatan 3', SanctionRule::suggestion(100));
    }
}
