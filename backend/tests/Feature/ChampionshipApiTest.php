<?php

namespace Tests\Feature;

use App\Models\Championship;
use App\Models\FootballMatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\Support\FakesFootballApi;
use Tests\TestCase;

class ChampionshipApiTest extends TestCase
{
    use RefreshDatabase, FakesFootballApi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fakeFootballApi();
    }

    private function bsaId(): int
    {
        $this->getJson('/api/championships')->assertOk();

        return Championship::where('code', 'BSA')->value('id');
    }

    public function test_lists_only_championships_from_the_free_plan(): void
    {
        $this->getJson('/api/championships')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.code', 'BSA')
            ->assertJsonPath('meta.stale', false);
    }

    public function test_results_only_include_finished_matches(): void
    {
        $id = $this->bsaId();

        // Existem adiada, em andamento e cancelada no fixture: nenhuma pode aparecer
        $this->getJson("/api/championships/{$id}/results")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'FINISHED')
            ->assertJsonPath('data.0.score.home', 2)
            ->assertJsonPath('data.0.score.away', 1);
    }

    public function test_fixtures_only_include_future_matches_in_chronological_order(): void
    {
        $id = $this->bsaId();

        $this->getJson("/api/championships/{$id}/fixtures")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.status', 'TIMED')
            ->assertJsonPath('data.1.status', 'SCHEDULED')
            ->assertJsonPath('data.0.score', null);
    }

    public function test_dates_are_stored_in_utc_and_presented_in_sao_paulo(): void
    {
        $id = $this->bsaId();

        $this->getJson("/api/championships/{$id}/results")
            ->assertJsonPath('data.0.date_utc', '2026-03-01T00:30:00+00:00')
            ->assertJsonPath('data.0.date_local', '2026-02-28T21:30:00-03:00')
            ->assertJsonPath('data.0.date_local_formatted', '28/02/2026 21:30');

        $stored = FootballMatch::where('external_id', 101)->first();
        $this->assertSame('2026-03-01T00:30:00+00:00', $stored->utc_date->utc()->toIso8601String());
    }

    public function test_sync_is_idempotent_and_does_not_duplicate_matches(): void
    {
        $this->artisan('football:sync', ['code' => 'BSA'])->assertSuccessful();
        $first = FootballMatch::count();

        $this->artisan('football:sync', ['code' => 'BSA'])->assertSuccessful();

        $this->assertSame(6, $first); // 7 do fixture - 1 sem times definidos
        $this->assertSame($first, FootballMatch::count());
    }

    public function test_cache_avoids_repeated_external_calls(): void
    {
        $id = $this->bsaId();                               // 1 chamada: competitions
        $this->getJson("/api/championships/{$id}/results"); // 1 chamada: matches
        $this->getJson("/api/championships/{$id}/fixtures");
        $this->getJson("/api/championships/{$id}/results");

        Http::assertSentCount(2);
    }

    public function test_serves_stored_data_flagged_as_stale_when_api_is_down(): void
    {
        $id = $this->bsaId();
        $this->getJson("/api/championships/{$id}/results")->assertJsonPath('meta.stale', false);

        Cache::flush();          // simula a expiração do cache
        $this->apiDown = true;   // API cai

        $this->getJson("/api/championships/{$id}/results")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('meta.stale', true);
    }

    public function test_returns_503_when_api_is_down_and_nothing_is_stored(): void
    {
        $this->apiDown = true;

        $this->getJson('/api/championships')
            ->assertStatus(503)
            ->assertJsonStructure(['message']);
    }

    public function test_unknown_championship_returns_404(): void
    {
        $this->getJson('/api/championships/9999/results')->assertNotFound();
    }

    public function test_limit_is_validated(): void
    {
        $id = $this->bsaId();

        $this->getJson("/api/championships/{$id}/results?limit=500")
            ->assertUnprocessable()
            ->assertJsonValidationErrors('limit');
    }
}