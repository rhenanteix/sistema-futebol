<?php

namespace App\Repositories;

use App\Models\FootballMatch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class MatchRepository
{
    private const WITH = ['homeTeam', 'awayTeam', 'championship'];

    public function upsert(int $externalId, array $attributes): FootballMatch
    {
        return FootballMatch::updateOrCreate(['external_id' => $externalId], $attributes);
    }

    public function upcomingByChampionship(int $championshipId, int $limit = 20): Collection
    {
        return $this->upcoming(FootballMatch::where('championship_id', $championshipId), $limit);
    }

     public function resultsByChampionship(int $championshipId, int $limit = 20): Collection
    {
        return $this->results(FootballMatch::where('championship_id', $championshipId), $limit);
    }

     public function upcomingByTeam(int $teamId, int $limit = 20): Collection
    {
        return $this->upcoming($this->forTeam($teamId), $limit);
    }

      public function resultsByTeam(int $teamId, int $limit = 20): Collection
    {
        return $this->results($this->forTeam($teamId), $limit);
    }

      private function upcoming(Builder $query, int $limit): Collection
    {
        return $query->upcoming()->with(self::WITH)->orderBy('utc_date')->limit($limit)->get();
    }

       private function results(Builder $query, int $limit): Collection
    {
        return $query->finished()->with(self::WITH)->orderByDesc('utc_date')->limit($limit)->get();
    }

    private function forTeam(int $teamId): Builder
    {
        return FootballMatch::where(fn ($q) => $q)
        ->where('home_team_id', $teamId)
        ->orWhere('away_team_id', $teamId);
    }


}