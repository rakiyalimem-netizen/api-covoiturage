<?php

namespace Database\Factories;

use App\Models\VilleDepart;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<VilleDepart>
 */
class VilleDepartFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->city();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 9999),
            'region' => fake()->randomElement(['Centre', 'Nord', 'Sahel', 'Sud']),
        ];
    }
}
