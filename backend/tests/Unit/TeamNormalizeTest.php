<?php

namespace Tests\Unit;

use App\Models\Team;
use PHPUnit\Framework\TestCase;

class TeamNormalizeTest extends TestCase
{
    public function test_normalize_removes_accents_and_lowercases(): void
    {
        $this->assertSame('gremio', Team::normalize('Grêmio'));
        $this->assertSame('atletico mineiro', Team::normalize('ATLÉTICO Mineiro'));
    }
}