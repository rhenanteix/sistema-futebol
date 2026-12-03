<?php

namespace Tests\Feature;

use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\FakesFootballApi;
use Tests\TestCase;

class TeamApiTest extends TestCase
{
    use RefreshDatabase, FakesFootballApi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fakeFootballApi();
        $this->artisan('football:sync', ['code' => 'BSA'])->assertSuccessful();
    }

    public function test_search_accepts_partial_names_ignoring_case_and_accents(): void
    {
        foreach (['gremio', 'GRÊMIO', 'grem'] as $term) {
            $this->getJson('/api/teams/search?q='.rawurlencode($term))
                ->assertOk()
                ->assertJsonCount(1, 'data')
                ->assertJsonPath('data.0.name', 'Grêmio FBPA');
        }
    }

    public function test_search_returns_all_options_when_name_is_ambiguous(): void
    {
        $this->getJson('/api/teams/search?q=atletico')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_search_with_no_match_returns_empty_list(): void
    {
        $this->getJson('/api/teams/search?q=inexistente')
            ->assertOk()
            ->assertJsonCount(0, 'data');
    }

    public function test_search_requires_a_valid_term(): void
    {
        $this->getJson('/api/teams/search')->assertUnprocessable()->assertJsonValidationErrors('q');
        $this->getJson('/api/teams/search?q=a')->assertUnprocessable()->assertJsonValidationErrors('q');
    }

    public function test_team_results_only_include_its_finished_matches(): void
    {
        $id = Team::where('tla', 'FLA')->value('id');

        $this->getJson("/api/teams/{$id}/results")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'FINISHED');
    }

    public function test_team_fixtures_only_include_its_upcoming_matches(): void
    {
        $id = Team::where('tla', 'FLA')->value('id');

        $this->getJson("/api/teams/{$id}/fixtures")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.status', 'TIMED');
    }

    public function test_unknown_team_returns_404(): void
    {
        $this->getJson('/api/teams/9999/results')->assertNotFound();
    }
}