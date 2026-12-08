<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OptionResource;
use App\Models\Option;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OptionController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $options = Option::withCount('trajets')
            ->orderBy('name')
            ->get();

        return OptionResource::collection($options);
    }

    public function show(Option $option): OptionResource
    {
        return new OptionResource($option->loadCount('trajets'));
    }
}
