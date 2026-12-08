<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexTrajetRequest;
use App\Http\Requests\Api\StoreTrajetRequest;
use App\Http\Requests\Api\UpdateTrajetRequest;
use App\Http\Resources\TrajetResource;
use App\Models\Trajet;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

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
            ->when(
                $request->validated('option'),
                fn (Builder $query, string $slug) => $query->whereRelation('options', 'slug', $slug)
            )
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return TrajetResource::collection($trajets);
    }

    public function store(StoreTrajetRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['est_actif'] = $request->has('est_actif') ? $request->boolean('est_actif') : true;

        $trajet = $request->user()->trajets()->create(Arr::except($validated, ['options']));
        $trajet->options()->sync($validated['options'] ?? []);

        return (new TrajetResource($trajet->load(['user', 'villeDepart', 'options'])))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Trajet $trajet): TrajetResource
    {
        return new TrajetResource($trajet->load(['user', 'villeDepart', 'options']));
    }

    public function update(UpdateTrajetRequest $request, Trajet $trajet): TrajetResource
    {
        $validated = $request->validated();

        if ($request->has('est_actif')) {
            $validated['est_actif'] = $request->boolean('est_actif');
        }

        $trajet->update(Arr::except($validated, ['options']));

        if (array_key_exists('options', $validated)) {
            $trajet->options()->sync($validated['options'] ?? []);
        }

        return new TrajetResource($trajet->load(['user', 'villeDepart', 'options']));
    }

    public function destroy(Trajet $trajet): Response
    {
        Gate::authorize('delete', $trajet);

        $trajet->delete();

        return response()->noContent();
    }
}
