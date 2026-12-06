<?php

namespace App\Models;

use Database\Factories\VilleDepartFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VilleDepart extends Model
{
    /** @use HasFactory<VilleDepartFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'region',
    ];

    public function trajets(): HasMany
    {
        return $this->hasMany(Trajet::class);
    }
}
