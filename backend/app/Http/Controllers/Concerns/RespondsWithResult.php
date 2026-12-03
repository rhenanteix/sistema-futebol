<?php

namespace App\Http\Controllers\Concerns;

use App\Support\ServiceResult;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

trait RespondsWithResult
{
    protected function respond(ServiceResult $result, string $resource): AnonymousResourceCollection
    {
        return $resource::collection($result->data)->additional(['meta' => $result->meta()]);
    }
}