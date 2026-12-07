<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TrajetResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'destination' => $this->destination,
            'description' => $this->description,
            'date_depart' => $this->date_depart?->toIso8601String(),
            'places_disponibles' => $this->places_disponibles,
            'prix_par_place' => $this->prix_par_place,
            'est_actif' => $this->est_actif,
            'conducteur' => new UserResource($this->whenLoaded('user')),
            'ville_depart' => new VilleDepartResource($this->whenLoaded('villeDepart')),
            'options' => OptionResource::collection($this->whenLoaded('options')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
