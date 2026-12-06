<?php

namespace Database\Factories;

use App\Models\Trajet;
use App\Models\User;
use App\Models\VilleDepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trajet>
 */
class TrajetFactory extends Factory
{
    public function definition(): array
    {
        $destination = fake()->randomElement(['Tunis', 'Sfax', 'Sousse', 'Kairouan', 'Monastir', 'Gabès']);

        return [
            'user_id' => User::factory(),
            'ville_depart_id' => VilleDepart::factory(),
            'titre' => 'Trajet vers '.$destination.' - '.fake()->words(3, true),
            'destination' => $destination,
            'description' => fake()->sentence(12),
            'date_depart' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'places_disponibles' => fake()->numberBetween(1, 4),
            'prix_par_place' => fake()->randomFloat(2, 8, 35),
            'est_actif' => fake()->boolean(85),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'est_actif' => true,
            'places_disponibles' => fake()->numberBetween(1, 4),
            'date_depart' => fake()->dateTimeBetween('+1 day', '+15 days'),
        ]);
    }
}
