<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VilleDepartResource;
use App\Models\VilleDepart;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VilleDepartController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $villes = VilleDepart::withCount('trajets')
            ->orderBy('name')
            ->get();

        return VilleDepartResource::collection($villes);
    }

    public function show(VilleDepart $villeDepart): VilleDepartResource
    {
        return new VilleDepartResource($villeDepart->loadCount('trajets'));
    }
}
