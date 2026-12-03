<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('external_id')->unique(); // ← evita duplicidade
        $table->foreignId('championship_id')->constrained()->cascadeOnDelete();
        $table->foreignId('home_team_id')->constrained('teams');
        $table->foreignId('away_team_id')->constrained('teams');
        $table->timestampTz('utc_date');                     // sempre em UTC
        $table->string('status', 20)->index();               // FINISHED, SCHEDULED...
        $table->unsignedSmallInteger('matchday')->nullable();
        $table->string('venue')->nullable();                 // nem sempre disponível
        $table->unsignedTinyInteger('home_score')->nullable();
        $table->unsignedTinyInteger('away_score')->nullable();
        $table->timestampTz('last_synced_at')->nullable();
        $table->timestamps();

        $table->index(['championship_id', 'status', 'utc_date']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
