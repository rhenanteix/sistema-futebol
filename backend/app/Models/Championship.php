<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Championship extends Model
{
    protected $fillable = ['external_id', 'code', 'name', 'country', 'emblem_url', 'last_synced_at'];

    protected $casts = ['last_synced_at' => 'datetime'];

    public function matches(): HasMany
    {
        return $this->hasMany(FootballMatch::class);
    }
}

