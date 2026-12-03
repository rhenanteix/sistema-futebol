<?php

namespace App\Repositories;

use App\Models\Team;
use Illuminate\Database\Eloquent\Collection;

class TeamRepository
{
    public function upsert(int $externalId, array $attributes): Team
    {
        return Team::updateOrCreate(['external_id' => $externalId], $attributes);
    }

    public function find(int $id): ?Team
    {
        return Team::find($id);
    }

    public function search(string $term, int $limit = 20): Collection
    {
        $normalized = Team::normalize(trim($term));

        $escaped = addcslashes($normalized, '%_\\');

        return Team::where('name_search', 'like', "%{$escaped}%")
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    public function findOrFail(int $id): Team
    {
        return Team::findOrFail($id);
    }
}