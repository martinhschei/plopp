<?php

namespace App\Http\Controllers\Api;

use App\Models\Plopp;
use App\Http\Controllers\Controller;
use App\Http\Resources\PlopResource;

class PlopController extends Controller
{
    public function show($id)
    {
        $plopp = Plopp::active()->findOrFail($id);

        return new PlopResource($plop);
    }

    public function nearby($lat, $lng)
    {
        $plops = Plopp::whereBetween('lat', [$lat - 0.1, $lat + 0.1])
            ->whereBetween('lng', [$lng - 0.1, $lng + 0.1])
            ->get();

        return PlopResource::collection($plops);
    }

    public function store()
    {
        request()->validate([
            'meta' => ['nullable', 'array'],
            'name' => ['required', 'string'],
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
        ]);
        
        $plop = Plopp::create(request()->only(['meta', 'name', 'lat', 'lng']));

        return new PlopResource($plop);
    }
}
