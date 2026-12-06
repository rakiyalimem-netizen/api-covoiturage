<?php

namespace App\Models;

use Database\Factories\TrajetFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Trajet extends Model
{
    /** @use HasFactory<TrajetFactory> */
    use HasFactory;

    protected $fillable = [
        'ville_depart_id',
        'titre',
        'destination',
        'description',
        'date_depart',
        'places_disponibles',
        'prix_par_place',
        'est_actif',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_depart' => 'datetime',
            'places_disponibles' => 'integer',
            'prix_par_place' => 'float',
            'est_actif' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function villeDepart(): BelongsTo
    {
        return $this->belongsTo(VilleDepart::class);
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class)->withTimestamps();
    }

    public function scopeDisponible(Builder $query): void
    {
        $query->where('est_actif', true)
            ->where('places_disponibles', '>', 0);
    }
}
