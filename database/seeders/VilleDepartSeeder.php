<?php

namespace Database\Seeders;

use App\Models\VilleDepart;
use Illuminate\Database\Seeder;

class VilleDepartSeeder extends Seeder
{
    public function run(): void
    {
        $villes = [
            ['name' => 'Sidi Bouzid', 'slug' => 'sidi-bouzid', 'region' => 'Centre'],
            ['name' => 'Tunis', 'slug' => 'tunis', 'region' => 'Nord'],
            ['name' => 'Sfax', 'slug' => 'sfax', 'region' => 'Sud'],
            ['name' => 'Sousse', 'slug' => 'sousse', 'region' => 'Sahel'],
            ['name' => 'Kairouan', 'slug' => 'kairouan', 'region' => 'Centre'],
        ];

        foreach ($villes as $ville) {
            VilleDepart::create($ville);
        }
    }
}
