<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class FootballMatch extends Model
{
    protected $table = 'matches';

    public const FINISHED_STATUSES = ['FINISHED'];

    public const UPCOMING_STATUSES = ['SCHEDULED', 'TIMED'];

    protected $fillable = ['external_id', 'championship_id', 'home_team_id', 'away_team_id',
        'utc_date', 'status', 'matchday', 'venue',
        'home_score', 'away_score', 'last_synced_at'];
    
     protected $casts = [
        'utc_date' => 'datetime',
        'last_synced_at' => 'datetime'
     ];
     
     public function championship(): BelongsTo
     {
        return $this->belongsTo(Championship::class);
     }

     public function homeTeam(): BelongsTo
     {
        return $this->belongsTo(Team::class, 'home_team_id');
     }


     public function awayTeam(): BelongsTo
     {
        return $this->belongsTo(Team::class, 'away_team_id');
     }

     public function scopeFinished($query)
     {
        return $query->whereIn('status', self::FINISHED_STATUSES);
     }

       public function scopeUpcoming($query)
     {
        return $query->whereIn('status', self::UPCOMING_STATUSES)
                     ->where('utc_date', '>=', now());
     }

     
}
