<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IndexTrajetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
            'ville_depart' => ['nullable', 'string', 'exists:ville_departs,slug'],
            'option' => ['nullable', 'string', 'exists:options,slug'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'per_page.integer' => 'Le champ nombre par page doit être un entier.',
            'per_page.min' => 'Le champ nombre par page doit être au moins de :min.',
            'per_page.max' => 'Le champ nombre par page ne peut pas dépasser :max.',
            'ville_depart.exists' => 'La ville de départ sélectionnée est invalide.',
            'option.exists' => "L'option sélectionnée est invalide.",
        ];
    }
}
