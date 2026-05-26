<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;

abstract class Controller
{
    protected function paginateResource(
        Builder $query,
        Request $request,
        string $resourceClass,
    ) {
        $perPage = $request->input('per_page', 20);
        $paginated = $query->paginate($perPage);

        return response()->json(
            $resourceClass::collection($paginated)
                ->response()
                ->getData(true),
            Response::HTTP_OK
        );
    }

    protected function resetCache(string $key)
    {
        $lang = App::getLocale();

        cache()->forget("$key.$lang");
    }

    protected function rememberCache(string $key, \Closure $callback)
    {
        $lang = App::getLocale();

        return cache()->rememberForever("$key.$lang", $callback);
    }
}
