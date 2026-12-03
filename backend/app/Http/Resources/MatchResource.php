<?php

namespace App\Http\Resources;

use App\Models\FootballMatch;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MatchResource extends JsonResource
{
    private const DISPLAY_TIMEZONE = 'America/Sao_Paulo';

    public function toArray(Request $request): array
    {
        $local = $this->utc_date->copy()->setTimezone(self::DISPLAY_TIMEZONE);
        $finished = in_array($this->status, FootballMatch::FINISHED_STATUSES, true);

        return [
            'id'                   => $this->id,
            'competition'          => $this->whenLoaded('championship', fn () => $this->championship->name),
            'home_team'            => TeamResource::make($this->homeTeam),
            'away_team'            => TeamResource::make($this->awayTeam),
            'status'               => $this->status,
            'matchday'             => $this->matchday,
            'venue'                => $this->venue,
            'date_utc'             => $this->utc_date->copy()->utc()->toIso8601String(),
            'date_local'           => $local->toIso8601String(),
            'date_local_formatted' => $local->format('d/m/Y H:i'),
            'timezone'             => self::DISPLAY_TIMEZONE,
            'score'                => $finished
                ? ['home' => $this->home_score, 'away' => $this->away_score]
                : null,
        ];
    }
}