<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

abstract class TrajetFormRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ville_depart_id' => ['required', 'integer', 'exists:ville_departs,id'],
            'titre' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'date_depart' => ['required', 'date'],
            'places_disponibles' => ['required', 'integer', 'min:1', 'max:8'],
            'prix_par_place' => ['required', 'numeric', 'min:1', 'max:500'],
            'est_actif' => ['nullable', 'boolean'],
            'options' => ['nullable', 'array'],
            'options.*' => ['integer', 'exists:options,id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ville_depart_id.required' => 'Le champ ville de départ est obligatoire.',
            'ville_depart_id.integer' => 'La ville de départ doit être un identifiant valide.',
            'ville_depart_id.exists' => 'La ville de départ sélectionnée est invalide.',
            'titre.required' => 'Le champ titre est obligatoire.',
            'titre.max' => 'Le champ titre ne peut pas dépasser :max caractères.',
            'destination.required' => 'Le champ destination est obligatoire.',
            'destination.max' => 'Le champ destination ne peut pas dépasser :max caractères.',
            'date_depart.required' => 'Le champ date de départ est obligatoire.',
            'date_depart.date' => 'Le champ date de départ doit être une date valide.',
            'places_disponibles.required' => 'Le champ places disponibles est obligatoire.',
            'places_disponibles.integer' => 'Le champ places disponibles doit être un entier.',
            'places_disponibles.min' => 'Le champ places disponibles doit être au moins de :min.',
            'places_disponibles.max' => 'Le champ places disponibles ne peut pas dépasser :max.',
            'prix_par_place.required' => 'Le champ prix par place est obligatoire.',
            'prix_par_place.numeric' => 'Le champ prix par place doit être un nombre.',
            'prix_par_place.min' => 'Le champ prix par place doit être au moins de :min.',
            'prix_par_place.max' => 'Le champ prix par place ne peut pas dépasser :max.',
            'est_actif.boolean' => 'Le champ actif doit être vrai ou faux.',
            'options.array' => 'Le champ options doit être une liste.',
            'options.*.integer' => 'Chaque option doit être un identifiant valide.',
            'options.*.exists' => 'Une des options sélectionnées est invalide.',
        ];
    }
}
