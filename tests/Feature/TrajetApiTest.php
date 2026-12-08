<?php

use App\Models\Option;
use App\Models\Trajet;
use App\Models\User;
use App\Models\VilleDepart;
use Laravel\Sanctum\Sanctum;

function validTrajetPayload(VilleDepart $villeDepart, array $overrides = []): array
{
    return array_merge([
        'ville_depart_id' => $villeDepart->id,
        'titre' => 'Sidi Bouzid vers Tunis matin',
        'destination' => 'Tunis',
        'description' => 'Départ devant la gare routière, voiture climatisée.',
        'date_depart' => now()->addDays(3)->toIso8601String(),
        'places_disponibles' => 3,
        'prix_par_place' => 22.5,
        'est_actif' => true,
    ], $overrides);
}

it('lists trajets with pagination and expected JSON structure', function () {
    $ville = VilleDepart::factory()->create();
    $option = Option::factory()->create();
    $trajets = Trajet::factory()->count(2)->create(['ville_depart_id' => $ville->id]);
    $trajets->each(fn (Trajet $trajet) => $trajet->options()->attach($option));

    $this->getJson('/api/trajets')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'titre',
                    'destination',
                    'description',
                    'date_depart',
                    'places_disponibles',
                    'prix_par_place',
                    'est_actif',
                    'conducteur' => ['id', 'name'],
                    'ville_depart' => ['id', 'name', 'slug', 'region'],
                    'options' => [
                        '*' => ['id', 'name', 'slug'],
                    ],
                    'created_at',
                    'updated_at',
                ],
            ],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
});

it('filters trajets by ville_depart slug', function () {
    $sidiBouzid = VilleDepart::factory()->create([
        'name' => 'Sidi Bouzid',
        'slug' => 'sidi-bouzid',
    ]);
    $tunis = VilleDepart::factory()->create([
        'name' => 'Tunis',
        'slug' => 'tunis',
    ]);

    $matching = Trajet::factory()->create([
        'ville_depart_id' => $sidiBouzid->id,
        'titre' => 'Départ Sidi Bouzid',
    ]);
    Trajet::factory()->create([
        'ville_depart_id' => $tunis->id,
        'titre' => 'Départ Tunis',
    ]);

    $this->getJson('/api/trajets?ville_depart=sidi-bouzid')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $matching->id)
        ->assertJsonPath('data.0.ville_depart.slug', 'sidi-bouzid');
});

it('filters trajets by option slug', function () {
    $climatisation = Option::factory()->create([
        'name' => 'Climatisation',
        'slug' => 'climatisation',
    ]);

    $withOption = Trajet::factory()->create(['titre' => 'Trajet climatisé']);
    $withOption->options()->attach($climatisation);

    Trajet::factory()->create(['titre' => 'Trajet standard']);

    $this->getJson('/api/trajets?option=climatisation')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $withOption->id)
        ->assertJsonPath('data.0.titre', 'Trajet climatisé');
});

it('lists and shows villes de depart with trajets count and returns 404 when unknown', function () {
    $ville = VilleDepart::factory()->create(['name' => 'Sfax', 'slug' => 'sfax']);
    Trajet::factory()->count(2)->create(['ville_depart_id' => $ville->id]);

    $this->getJson('/api/villes-depart')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'sfax')
        ->assertJsonPath('data.0.trajets_count', 2);

    $this->getJson('/api/villes-depart/'.$ville->id)
        ->assertOk()
        ->assertJsonPath('data.trajets_count', 2);

    $this->getJson('/api/villes-depart/99999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('lists and shows options with trajets count', function () {
    $option = Option::factory()->create(['name' => 'Non-fumeur', 'slug' => 'non-fumeur']);
    $trajet = Trajet::factory()->create();
    $trajet->options()->attach($option);

    $this->getJson('/api/options')
        ->assertOk()
        ->assertJsonPath('data.0.slug', 'non-fumeur')
        ->assertJsonPath('data.0.trajets_count', 1);

    $this->getJson('/api/options/'.$option->id)
        ->assertOk()
        ->assertJsonPath('data.trajets_count', 1);
});

it('refuses creating a trajet without a token', function () {
    $ville = VilleDepart::factory()->create();

    $this->postJson('/api/trajets', validTrajetPayload($ville))
        ->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');

    $this->assertDatabaseCount('trajets', 0);
});

it('forbids updating another user trajet before validation', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $trajet = Trajet::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs($otherUser);

    $this->putJson('/api/trajets/'.$trajet->id, ['titre' => ''])
        ->assertForbidden();
});

it('rejects an invalid trajet with French validation messages', function () {
    $ville = VilleDepart::factory()->create();
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/trajets', validTrajetPayload($ville, [
        'titre' => '',
        'places_disponibles' => 0,
    ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['titre', 'places_disponibles'])
        ->assertJsonPath('errors.titre.0', 'Le champ titre est obligatoire.')
        ->assertJsonPath('errors.places_disponibles.0', 'Le champ places disponibles doit être au moins de 1.');
});

it('creates a trajet and attaches options in database', function () {
    $driver = User::factory()->create();
    $ville = VilleDepart::factory()->create();
    $options = Option::factory()->count(2)->create();

    Sanctum::actingAs($driver);

    $response = $this->postJson('/api/trajets', validTrajetPayload($ville, [
        'options' => $options->modelKeys(),
    ]))
        ->assertCreated()
        ->assertJsonPath('data.conducteur.id', $driver->id)
        ->assertJsonPath('data.ville_depart.id', $ville->id)
        ->assertJsonCount(2, 'data.options');

    $trajetId = $response->json('data.id');

    $this->assertDatabaseHas('trajets', [
        'id' => $trajetId,
        'user_id' => $driver->id,
        'ville_depart_id' => $ville->id,
        'titre' => 'Sidi Bouzid vers Tunis matin',
    ]);

    foreach ($options as $option) {
        $this->assertDatabaseHas('option_trajet', [
            'trajet_id' => $trajetId,
            'option_id' => $option->id,
        ]);
    }
});

it('allows the owner to update and delete their own trajet', function () {
    $driver = User::factory()->create();
    $ville = VilleDepart::factory()->create();
    $trajet = Trajet::factory()->create([
        'user_id' => $driver->id,
        'ville_depart_id' => $ville->id,
    ]);

    Sanctum::actingAs($driver);

    $this->putJson('/api/trajets/'.$trajet->id, validTrajetPayload($ville, [
        'titre' => 'Trajet mis à jour',
    ]))
        ->assertOk()
        ->assertJsonPath('data.titre', 'Trajet mis à jour');

    $this->deleteJson('/api/trajets/'.$trajet->id)
        ->assertNoContent();

    $this->assertDatabaseMissing('trajets', ['id' => $trajet->id]);
});

it('authenticates via login, registers via register, and revokes token on logout', function () {
    $registerResponse = $this->postJson('/api/register', [
        'name' => 'Nouveau Conducteur',
        'email' => 'nouveau@covoiturage.tn',
        'password' => 'secret1234',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'name']]);

    $this->assertDatabaseHas('users', ['email' => 'nouveau@covoiturage.tn']);

    $this->postJson('/api/register', [
        'name' => 'Doublon',
        'email' => 'nouveau@covoiturage.tn',
        'password' => 'secret1234',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Cette adresse e-mail est déjà utilisée.');

    $this->postJson('/api/login', [
        'email' => 'nouveau@covoiturage.tn',
        'password' => 'mauvais',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Ces identifiants ne correspondent à aucun compte.');

    $token = $this->postJson('/api/login', [
        'email' => 'nouveau@covoiturage.tn',
        'password' => 'secret1234',
    ])
        ->assertCreated()
        ->json('token');

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertNoContent();

    $this->assertDatabaseMissing('personal_access_tokens', [
        'id' => (int) explode('|', $token)[0],
    ]);

    app('auth')->forgetGuards();

    $ville = VilleDepart::factory()->create();
    $this->withToken($token)
        ->postJson('/api/trajets', validTrajetPayload($ville))
        ->assertUnauthorized();
});

it('returns 404 JSON for an unknown trajet', function () {
    $this->getJson('/api/trajets/99999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
