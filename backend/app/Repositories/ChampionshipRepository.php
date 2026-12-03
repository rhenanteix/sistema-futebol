<?php

namespace App\Repositories;

use App\Models\Championship;
use App\Models\FootballMatch;
use Illuminate\Database\Eloquent\Collection;

class ChampionshipRepository
{
    public function upsert(int $externalId, array $attributes): Championship
    {
        return Championship::updateOrCreate(['external_id' => $externalId], $attributes);
    }

    public function all(): Collection
    {
        return Championship::orderBy('name')->get();
    }

    public function find(int $id): ?Championship
    {
        return Championship::find($id);
    }

    public function findOrFail(int $id): Championship
    {
        return Championship::findOrFail($id);
    }

    public function findByCode(string $code): ?Championship
    {
        return Championship::where('code', $code)->first();
    }

    public function forTeam(int $teamId): Collection
    {
        return Championship::whereIn('id', FootballMatch::query()
            ->where(fn ($q) => $q->where('home_team_id', $teamId)->orWhere('away_team_id', $teamId))
            ->select('championship_id'))
            ->get();
    }
}