<?php

namespace App\Http\Requests\Api;

class UpdateTrajetRequest extends TrajetFormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('trajet'));
    }
}
