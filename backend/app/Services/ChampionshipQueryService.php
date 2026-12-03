<?php

namespace App\Services;

use App\Exceptions\FootballApiException;
use App\Repositories\ChampionshipRepository;
use App\Repositories\MatchRepository;
use App\Support\ServiceResult;
use Closure;

class ChampionshipQueryService
{
    public function __construct(
        private ChampionshipRepository $championships,
        private MatchRepository $matches,
        private DataFreshnessService $freshness,
    ) {}

    public function list(): ServiceResult
    {
        $fresh = $this->freshness->ensureChampionshipsFresh();
        $items = $this->championships->all();

        if (! $fresh && $items->isEmpty()) {
            throw FootballApiException::unavailable();
        }

        return new ServiceResult($items, stale: ! $fresh);
    }

    public function fixtures(int $id, int $limit): ServiceResult
    {
        return $this->forChampionship($id, fn () => $this->matches->upcomingByChampionship($id, $limit));
    }

    public function results(int $id, int $limit): ServiceResult
    {
        return $this->forChampionship($id, fn () => $this->matches->resultsByChampionship($id, $limit));
    }

    private function forChampionship(int $id, Closure $query): ServiceResult
    {

        $championship = $this->championships->findOrFail($id);
        $fresh = $this->freshness->ensureMatchesFresh($championship);

        if (! $fresh && $championship->last_synced_at === null) {
            throw FootballApiException::unavailable();
        }

        return new ServiceResult($query(), stale: ! $fresh, lastSyncedAt: $championship->last_synced_at);
    }
}