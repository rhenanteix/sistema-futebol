<?php

namespace App\Services;

use App\Exceptions\FootballApiException;
use App\Models\Championship;
use Closure;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class DataFreshnessService
{
    public function __construct(
        private ChampionshipSyncService $championshipSync,
        private MatchSyncService $matchSync,
    ) {}

    public function ensureChampionshipsFresh(): bool
    {
        return $this->refresh(
            'championships',
            fn () => $this->championshipSync->sync(),
            (int) config('services.football.championships_cache_ttl'),
        );
    }

    public function ensureMatchesFresh(Championship $championship): bool
    {
        return $this->refresh(
            "matches:{$championship->code}",
            fn () => $this->matchSync->sync($championship),
            (int) config('services.football.cache_ttl'),
        );

    }

     private function refresh(string $name, Closure $sync, int $ttl): bool
    {
        $fresh  = "football:fresh:{$name}";
        $failed = "football:failed:{$name}";

        if (Cache::has($fresh)) {
            return true;
        }

        // API caiu há pouco: não insiste a cada requisição
        if (Cache::has($failed)) {
            return false;
        }

        try {
            Cache::lock("football:lock:{$name}", 30)->block(10, function () use ($fresh, $sync, $ttl) {
                // outra requisição pode ter sincronizado enquanto esperávamos o lock
                if (! Cache::has($fresh)) {
                    $sync();
                    Cache::put($fresh, true, $ttl);
                }
            });

            return true;
        } catch (LockTimeoutException) {
            return Cache::has($fresh);
        } catch (FootballApiException $e) {
            Log::warning("Falha ao sincronizar [{$name}]: {$e->getMessage()}");
            Cache::put($failed, true, (int) config('services.football.failure_backoff'));

            return false;
        }
    }
}