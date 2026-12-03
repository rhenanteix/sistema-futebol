<?php

namespace App\Services;

use App\Integrations\FootballData\FootballApiClient;
use App\Models\Championship;
use App\Repositories\MatchRepository;
use App\Repositories\TeamRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class MatchSyncService
{
    public function __construct(
        private FootballApiClient $api,
        private TeamRepository $teams,
        private MatchRepository $matches,
    ) {}

    public function sync (Championship $championship): int
    {
           $payload = $this->api->competitionMatches($championship->code);

        return DB::transaction(function () use ($payload, $championship) {
            $teamIds = $this->syncTeams($payload);
            $count = 0;

            foreach ($payload as $item) {
                $homeId = $teamIds[data_get($item, 'homeTeam.id')] ?? null;
                $awayId = $teamIds[data_get($item, 'awayTeam.id')] ?? null;

                // Jogos de mata-mata ainda sem times definidos não têm como ser salvos
                if (! $homeId || ! $awayId) {
                    continue;
                }

                $this->matches->upsert($item['id'], [
                    'championship_id' => $championship->id,
                    'home_team_id'    => $homeId,
                    'away_team_id'    => $awayId,
                    // A API manda ISO 8601 em UTC ("...Z"); garantimos UTC ao salvar
                    'utc_date'        => Carbon::parse($item['utcDate'])->utc(),
                    'status'          => $item['status'],
                    'matchday'        => $item['matchday'] ?? null,
                    'venue'           => $item['venue'] ?? null, // normalmente não vem nesta rota
                    'home_score'      => data_get($item, 'score.fullTime.home'),
                    'away_score'      => data_get($item, 'score.fullTime.away'),
                    'last_synced_at'  => now(),
                ]);
                $count++;
            }

            $championship->update(['last_synced_at' => now()]);

            return $count;
        });
    }

    private function syncteams(array $payload): array
    {
         $map = [];

        $uniqueTeams = collect($payload)
            ->flatMap(fn ($m) => [$m['homeTeam'] ?? null, $m['awayTeam'] ?? null])
            ->filter(fn ($t) => ! empty($t['id']))
            ->unique('id');

        foreach ($uniqueTeams as $t) {
            $team = $this->teams->upsert($t['id'], [
                'name'       => $t['name'],
                'short_name' => $t['shortName'] ?? null,
                'tla'        => $t['tla'] ?? null,
                'crest_url'  => $t['crest'] ?? null,
            ]);
            $map[$t['id']] = $team->id;
        }

        return $map;
    
    }
}