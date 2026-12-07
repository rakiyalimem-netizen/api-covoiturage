<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTrajetRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TrajetController extends Controller
{
    public function index(IndexTrajetRequest $request): AnonymousResourceCollection
    {
        $perPage = (int) ($request->validated('per_page') ?? 10);

        $trajets = Trajet::with(['user', 'villeDepart', 'options'])
            ->when(
                $request->validated('ville_depart'),
                fn (Builder $query, string $slug) => $query->whereRelation('villeDepart', 'slug', $slug)
            )
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return TrajetResource::collection($trajets);
    }

    public function show(Trajet $trajet): TrajetResource
    {
        return new TrajetResource($trajet->load(['user', 'villeDepart', 'options']));
    }
}
