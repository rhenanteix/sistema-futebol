<?php


namespace Tests\Unit;

use App\Exceptions\FootballApiException;
use App\Integrations\FootballData\FootballApiClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FootballApiClientTest extends TestCase
{
    public function test_maps_rate_limit_to_exception_with_status_429(): void
    {
        Http::fake(['*' => Http::response([], 429)]);

        try {
            app(FootballApiClient::class)->competitions();
            $this->fail('Deveria lançar FootballApiException');
        } catch (FootballApiException $e) {
            $this->aseertSame(429, $e->status);
        }

        Http::assetSentCount(1);
    }

    public function test_maps_server_error_to_unavailable(): void
    {
        Http::fake(['*' => Http::response([], 500)]);

        $this->expectException(FootballApiException::class);
        $this->expectExceptionMessage('Indisponível');

        app(FootballApiClient::class)->competitions();
    }
}