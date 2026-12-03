<?php

namespace Tests\Support;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

trait FakesFootballApi
{
    protected bool $apiDown = false;

    protected function fakeFootballApi(): void
    {
        Http::preventStrayRequests(); // qualquer chamada real falha o teste

        Http::fake(function (Request $request) {
            if ($this->apiDown) {
                return Http::response(['message' => 'down'], 500);
            }

            $path = parse_url($request->url(), PHP_URL_PATH);

            return match (true) {
                str_ends_with($path, '/competitions/BSA/matches') => Http::response(['matches' => $this->sampleMatches()]),
                str_ends_with($path, '/competitions')             => Http::response(['competitions' => $this->sampleCompetitions()]),
                default                                           => Http::response(['message' => 'not found'], 404),
            };
        });
    }

    private function sampleCompetitions(): array
    {
        return [
            ['id' => 2013, 'code' => 'BSA', 'name' => 'Campeonato Brasileiro Série A', 'plan' => 'TIER_ONE', 'area' => ['name' => 'Brazil'], 'emblem' => null],
            ['id' => 9999, 'code' => 'XYZ', 'name' => 'Liga Fora do Plano', 'plan' => 'TIER_THREE', 'area' => ['name' => 'Nowhere'], 'emblem' => null],
        ];
    }

    private function sampleMatches(): array
    {
        $fla = $this->team(1, 'CR Flamengo', 'FLA');
        $gre = $this->team(2, 'Grêmio FBPA', 'GRE');
        $pal = $this->team(3, 'SE Palmeiras', 'PAL');
        $cam = $this->team(4, 'Atlético Mineiro', 'CAM');
        $acg = $this->team(5, 'Atlético Goianiense', 'ACG');
        $tbd = ['id' => null, 'name' => null];

        $past   = '2026-03-01T00:30:00Z'; // 21:30 de 28/02 em São Paulo
        $in3    = now()->addDays(3)->utc()->format('Y-m-d\TH:i:s\Z');
        $in5    = now()->addDays(5)->utc()->format('Y-m-d\TH:i:s\Z');

        return [
            $this->fixture(101, $fla, $gre, 'FINISHED', $past, 2, 1),
            $this->fixture(102, $pal, $fla, 'POSTPONED', $past),
            $this->fixture(103, $gre, $pal, 'IN_PLAY', $past, 0, 0),
            $this->fixture(104, $cam, $acg, 'CANCELLED', $past),
            $this->fixture(105, $fla, $cam, 'TIMED', $in3),
            $this->fixture(106, $pal, $gre, 'SCHEDULED', $in5),
            $this->fixture(107, $tbd, $fla, 'TIMED', $in5), // times indefinidos: deve ser ignorada
        ];
    }

    private function team(int $id, string $name, string $tla): array
    {
        return ['id' => $id, 'name' => $name, 'shortName' => $name, 'tla' => $tla, 'crest' => null];
    }

    private function fixture(int $id, array $home, array $away, string $status, string $utcDate, ?int $h = null, ?int $a = null): array
    {
        return [
            'id' => $id, 'utcDate' => $utcDate, 'status' => $status, 'matchday' => 1,
            'homeTeam' => $home, 'awayTeam' => $away,
            'score' => ['fullTime' => ['home' => $h, 'away' => $a]],
        ];
    }
}