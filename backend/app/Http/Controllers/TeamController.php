<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RespondsWithResult;
use App\Http\Requests\MatchListRequest;
use App\Http\Requests\TeamSearchRequest;
use App\Http\Resources\MatchResource;
use App\Http\Resources\TeamResource;
use App\Services\TeamQueryService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;


class TeamController extends Controller
{
    use RespondsWithResult;

    public function __construct(private TeamQueryService $service) {}

    public function search(TeamSearchRequest $request): AnonymousResourceCollection 
    {
        return $this->respond($this->service->search($request->validated('q')), TeamResource::class);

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