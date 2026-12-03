<?php 

namespace App\Support;

use Carbon\CarbonInterface;

final class ServiceResult
{
    public function __construct(
        public readonly iterable $data,
        public readonly bool $stale = false,
        public readonly ?CarbonInterface $lastSyncedAt = null,
    ) {}

    public function meta(): array
    {
        return [
            'stale'          => $this->stale,
            'last_synced_at' => $this->lastSyncedAt?->copy()->utc()->toIso8601String(),
            'message'        => $this->stale
                ? 'A API externa está indisponível. Exibindo os últimos dados armazenados, que podem estar desatualizados.'
                : null,
        ];
    }
}