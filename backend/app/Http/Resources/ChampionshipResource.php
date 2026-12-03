<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class ChampionshipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
             'id'             => $this->id,
            'code'           => $this->code,
            'name'           => $this->name,
            'country'        => $this->country,
            'emblem_url'     => $this->emblem_url,
            'last_synced_at' => $this->last_synced_at?->copy()->utc()->toIso8601String(),
        ];
    }
}