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
            $this->assertSame(429, $e->status);
        }

        Http::assertSentCount(1);
    }

    public function test_maps_server_error_to_unavailable(): void
    {
        Http::fake(['*' => Http::response([], 500)]);

        $this->expectException(FootballApiException::class);
        $this->expectExceptionMessage('indisponível');

        app(FootballApiClient::class)->competitions();
    }
}