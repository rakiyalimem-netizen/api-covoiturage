<?php

namespace Database\Seeders;

use App\Models\Option;
use App\Models\Trajet;
use App\Models\User;
use App\Models\VilleDepart;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'Rakia Limem',
            'email' => 'rakia@covoiturage.tn',
        ]);

        User::factory()->create([
            'name' => 'Ahmed Ben Ali',
            'email' => 'ahmed@covoiturage.tn',
        ]);

        User::factory()->create([
            'name' => 'Salma Trabelsi',
            'email' => 'salma@covoiturage.tn',
        ]);

        $this->call([
            VilleDepartSeeder::class,
            OptionSeeder::class,
        ]);

        $users = User::all();
        $villes = VilleDepart::all();
        $options = Option::all();

        $ownerAndVille = fn () => [
            'user_id' => $users->random()->id,
            'ville_depart_id' => $villes->random()->id,
        ];

        Trajet::factory(20)->disponible()->state($ownerAndVille)->create();
        Trajet::factory(4)->state($ownerAndVille)->create();

        Trajet::all()->each(function (Trajet $trajet) use ($options): void {
            $trajet->options()->attach($options->random(2)->modelKeys());
        });
    }
}
