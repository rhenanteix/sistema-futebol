<?php

namespace App\Console\Commands;

use App\Exceptions\FootballApiException;
use App\Repositories\ChampionshipRepository;
use App\Services\ChampionshipSyncService;
use App\Services\MatchSyncService;
use Illuminate\Console\Command;

#[Signature('app:sync-football-data')]
#[Description('Command description')]
class SyncFootballData extends Command
{
    
    protected $signature = 'football:sync {code=BSA : Código do campeonato (ex: BSA, PL)}';

    protected $description = 'Sincroniza campeonatos, times e partidas da API externa para o banco';

    public function handle(
        ChampionshipSyncService $championshipSync,
        MatchSyncService $matchSync,
        ChampionshipRepository $championships,
    ): int {
        try {
            $this->info('Sincronizando campeonatos...');
            $this->info($championshipSync->sync() . ' campeonatos salvos.');

            $code = strtoupper($this->argument('code'));
            $championship = $championships->findByCode($code);

            if (! $championship) {
                $this->error("Campeonato {$code} não encontrado (não disponível no seu plano?).");
                return self::FAILURE;
            }

            $this->info("Sincronizando partidas de {$championship->name}...");
            $this->info($matchSync->sync($championship) . ' partidas salvas.');
        } catch (FootballApiException $e) {
            $this->error($e->getMessage());
            return self::FAILURE;
        }

        return self::SUCCESS;
        
    }
}
