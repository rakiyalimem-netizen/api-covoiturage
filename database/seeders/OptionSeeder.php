<?php

namespace Database\Seeders;

use App\Models\Option;
use Illuminate\Database\Seeder;

class OptionSeeder extends Seeder
{
    public function run(): void
    {
        $options = [
            ['name' => 'Climatisation', 'slug' => 'climatisation'],
            ['name' => 'Bagages acceptés', 'slug' => 'bagages-acceptes'],
            ['name' => 'Non-fumeur', 'slug' => 'non-fumeur'],
            ['name' => 'Musique', 'slug' => 'musique'],
            ['name' => 'Femmes uniquement', 'slug' => 'femmes-uniquement'],
            ['name' => 'Pause café', 'slug' => 'pause-cafe'],
        ];

        foreach ($options as $option) {
            Option::create($option);
        }
    }
}
