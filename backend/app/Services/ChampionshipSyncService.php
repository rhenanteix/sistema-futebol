<?php

namespace App\Services;

use App\Integrations\FootballData\FootballApiClient;
use App\Repositories\ChampionshipRepository;

class ChampionshipSyncService
{
    public function __construct(
        private FootballApiClient $api,
        private ChampionshipRepository $championships,
    ) {}


    public function sync(): int 
    {
        $count = 0;

        foreach ($this->api->competitions() as $item) {
            if (($item['plan'] ?? null) !== 'TIER_ONE') {
                continue;
            }

            $this->championships->upsert($item['id'], [
                'code'           => $item['code'],
                'name'           => $item['name'],
                'country'        => data_get($item, 'area.name'),
                'emblem_url'     => $item['emblem'] ?? null,
                'last_synced_at' => now(),
            ]);
            $count++;
        }

        return $count;
    }
}