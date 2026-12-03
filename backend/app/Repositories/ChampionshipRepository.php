<?php

namespace App\Repositories;

use App\Models\Championship;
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

      public function findByCode(string $code): ?Championship
    {
        return Championship::where('code', $code)->first();
    }
    
}