<?php

namespace App\Http\Requests\Api;

class StoreTrajetRequest extends TrajetFormRequest
{
    public function authorize(): bool
    {
        return true;
    }
}
