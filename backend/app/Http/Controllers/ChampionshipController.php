<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RespondsWithResult;
use App\Http\Requests\MatchListRequest;
use App\Http\Resources\ChampionshipResource;
use App\Http\Resources\MatchResource;
use App\Services\ChampionshipQueryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class  ChampionshipController extends Controller
{
    use RespondsWithResult;

    public function __construct(private ChampionshipQueryService $service) {}

    public function index(): AnonymousResourceCollection
    {
        return $this->respond($this->service->list(), ChampionshipResource::class);
    }

    public function fixtures(MatchListRequest $request, int $id): AnonymousResourceCollection
    {
        return $this->respond($this->service->fixtures($id, $request->limit()), MatchResource::class);
    }

     public function results(MatchListRequest $request, int $id): AnonymousResourceCollection
    {
        return $this->respond($this->service->results($id, $request->limit()), MatchResource::class);
    }
}