<?php

namespace App\Services;

use App\Repositories\ChampionshipRepository;
use App\Repositories\MatchRepository;
use App\Repositories\TeamRepository;
use App\Support\ServiceResult;
use Closure;


class TeamQueryService
{
    public function __construct(
        private TeamRepository $teams,
        private ChampionshipRepository $championships,
        private MatchRepository $matches,
        private DataFreshnessService $freshness,
    ) {}


    public function search(string $term): ServiceResult
    {
        return new ServiceResult($this->teams->search($term));
    }

    public function fixtures(int $teamId, int $limit): ServiceResult
    {
        return $this->forTeam($teamId, fn () => $this->matches->upcomingByTeam($teamId, $limit));
    }

      public function results(int $teamId, int $limit): ServiceResult
    {
        return $this->forTeam($teamId, fn () => $this->matches->resultsByTeam($teamId, $limit));
    }

      private function forTeam(int $teamId, Closure $query): ServiceResult
    {

        $team = $this->teams->findOrFail($teamId);
        $championships = $this->championship->forTeam($team->id);

        $stale = false;
        foreach ($championships as $championship) {
           if (! $this->$freshness->ensureMatchesFresh($championship)) {
            $stale = true;
           }
        }

        return new ServiceResult(
            $query(),
            stale: $stale,
            lastSyncedAt: $championships->pluck('last_synced_at')->filter()->min(),
        );

    }
}