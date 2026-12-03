<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Team extends Model
{
        protected $fillable = ['external_id', 'name', 'short_name', 'tla', 'crest_url', 'name_search'];

        protected static function booted(): void
        {

            static::saving(function (Team $team) {
                $team->name_search = static::normalize(trim("{$team->name} {$team->short_name} {$team->tla}")
                );
            });
        }

        public static function normalize(string $value): string
        {
            return Str::lower(Str::ascii($value));
        }
}
