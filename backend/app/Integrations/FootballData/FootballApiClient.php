<?php

namespace App\Integrations\FootballData;

use App\Exceptions\FootballApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class FootballApiClient
{
    public function competitions(): array
    {
        return $this->get('/competitions')['competitions'] ?? [];
    }

    public function competitionMatches(string $code): array
    {
        return $this->get("/competitions/{$code}/matches")['matches'] ?? [];
    }

    private function get(string $path, array $query = []): array
    {
        try {
            $response = $this->request()->get($path, $query);
        } catch (ConnectionException $e) {
            throw FootballApiException::unavailable($e);
        } catch (RequestException $e) {
            $response = $e->response;
        }

        return $this->handle($response);
    }

     private function handle(Response $response): array
    {
     
        if ($response->successful()) {
            return $response->json() ?? [];
        }

        if ($response->serverError()) {
           throw FootballApiException::unavailable();
        }

        throw FootballApiException::fromStatus($response->status());

    }

     private function request(): PendingRequest
    {
     
       return Http::baseUrl(config('services.football.base_url'))
        ->withHeaders(['X-Auth-Token' => (string) config('services.football.token')])
        ->acceptJson()
        ->connectTimeout(5)
        ->timeout(10)
        ->retry(
                2,
                500,
                fn ($exception) => $exception instanceof ConnectionException
                    || ($exception instanceof RequestException && $exception->response->serverError()),
                throw: false,
            );

    }


}